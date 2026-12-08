<?php

namespace App\Http\Controllers;

use App\DataTables\TableDataTable;
use App\Models\Building;
use App\Models\Canteen;
use App\Models\Floor;
use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\DataTables\TableInactiveDataTable;

class TableController extends Controller
{
    /* -------------------------------------------------------------------------- */
    /* Authorization */
    /* -------------------------------------------------------------------------- */

    private function ensureAdministrator(): void
    {
        $user = auth()->user();

        abort_unless(
            $user && (
                $user->isSuperAdmin() ||
                $user->isAdministrator()
            ),
            403,
            'Anda tidak memiliki akses untuk mengelola meja.'
        );
    }

    private function ensureMonitorAccess(): void
    {
        abort_unless(
            auth()->user()?->role === 'canteen_manager',
            403,
            'Anda tidak memiliki akses monitoring meja.'
        );
    }

    /* -------------------------------------------------------------------------- */
    /* Helper */
    /* -------------------------------------------------------------------------- */

    private function generateQrToken(): string
    {
        do {
            $token = bin2hex(random_bytes(32));
        } while (Table::withTrashed()->where('qr_token', $token)->exists());

        return $token;
    }

    private function selectTable(Request $request): Table
    {
        $validated = $request->validate([
            'table_id' => [
                'required',
                'uuid',
                'exists:tables,id',
            ],
        ]);

        return Table::query()->findOrFail($validated['table_id']);
    }

    private function selectedTable(): Table
    {
        $tableId = session('tables.selected_table_id');

        abort_unless($tableId, 404, 'Meja belum dipilih.');

        return Table::query()
            ->with([
                'canteen',
                'floor' => function ($query) {
                    $query->withTrashed()
                        ->with([
                            'building' => function ($query) {
                                $query->withTrashed();
                            },
                        ]);
                },
            ])
            ->findOrFail($tableId);
    }

    /* -------------------------------------------------------------------------- */
    /* Index, Search & Pagination */
    /* -------------------------------------------------------------------------- */

    public function index(TableDataTable $dataTable)
    {
        $this->ensureAdministrator();

        return $dataTable->render('tables.index');
    }

    public function inactive(TableInactiveDataTable $dataTable)
    {
        $this->ensureAdministrator();

        return $dataTable->render('tables.inactive');
    }

    /* -------------------------------------------------------------------------- */
    /* Create Table */
    /* -------------------------------------------------------------------------- */

    public function create()
    {
        $this->ensureAdministrator();

        $canteens = Canteen::query()
            ->where('is_active', true)
            ->whereHas('building', function ($query) {
                $query->where('is_active', true);
            })
            ->whereHas('floor', function ($query) {
                $query->where('is_active', true);
            })
            ->orderBy('name')
            ->get();

        return view('tables.create', compact('canteens'));
    }
    
    public function store(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'canteen_id' => [
                'required',
                'uuid',
                'exists:canteens,id',
            ],
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'capacity' => [
                'required',
                'integer',
                'min:1',
                'max:32767',
            ],
        ]);

        DB::transaction(function () use ($validated) {
            // Kunci Kantin untuk menjaga penomoran meja.
            $canteen = Canteen::query()
                ->whereKey($validated['canteen_id'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->firstOrFail();

            // Ambil Gedung berdasarkan lokasi Kantin.
            $building = Building::query()
                ->whereKey($canteen->building_id)
                ->where('is_active', true)
                ->firstOrFail();

            // Ambil Lantai berdasarkan lokasi Kantin.
            $floor = Floor::query()
                ->whereKey($canteen->floor_id)
                ->where('building_id', $building->id)
                ->where('is_active', true)
                ->firstOrFail();

            // Ambil nomor meja terakhir, termasuk data terhapus.
            $existingNumbers = Table::withTrashed()
                ->where('canteen_id', $canteen->id)
                ->pluck('table_number');

            $lastNumber = 0;

            foreach ($existingNumbers as $existingNumber) {
                if (preg_match('/^TB(\d+)$/', $existingNumber, $matches)) {
                    $lastNumber = max(
                        $lastNumber,
                        (int) $matches[1]
                    );
                }
            }

            // Buat nomor meja berikutnya.
            $tableNumber = 'TB'.str_pad(
                (string) ($lastNumber + 1),
                3,
                '0',
                STR_PAD_LEFT
            );

            $table = new Table([
                'canteen_id' => $canteen->id,
                'floor_id' => $floor->id,
                'table_number' => $tableNumber,
                'name' => $validated['name'],
                'capacity' => $validated['capacity'],
                'is_active' => true,
            ]);

            $table->qr_token = $this->generateQrToken();

            $table->save();
        });

        return redirect()
            ->route('tables.index')
            ->with('success', 'Meja berhasil ditambahkan.');
    }

    public function getFloors(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'building_id' => ['required', 'uuid', 'exists:buildings,id'],
        ]);

        $floors = Floor::query()
            ->where('building_id', $validated['building_id'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'code', 'name']);

        return response()->json($floors);
    }

    /* -------------------------------------------------------------------------- */
    /* Table Detail */
    /* -------------------------------------------------------------------------- */

    public function selectDetail(Request $request)
    {
        $this->ensureAdministrator();

        $table = $this->selectTable($request);

        session()->put('tables.selected_table_id', $table->id);

        return redirect()->route('tables.show');
    }

    public function show()
    {
        $this->ensureAdministrator();

        $table = $this->selectedTable()
            ->load([
                'canteen',
                'floor.building',
            ]);

        return view('tables.show', compact('table'));
    }

    /* -------------------------------------------------------------------------- */
    /* Edit Table */
    /* -------------------------------------------------------------------------- */

    public function selectEdit(Request $request)
    {
        $this->ensureAdministrator();

        $table = $this->selectTable($request);

        session()->put('tables.selected_table_id', $table->id);

        return redirect()->route('tables.edit');
    }

    public function edit()
    {
        $this->ensureAdministrator();

        $table = $this->selectedTable();

        return view('tables.edit', compact('table'));
    }

    public function update(Request $request)
    {
        $this->ensureAdministrator();

        $table = $this->selectedTable();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'capacity' => [
                'required',
                'integer',
                'min:1',
                'max:32767',
            ],
        ]);

        $table->update([
            'name' => $validated['name'],
            'capacity' => $validated['capacity'],
        ]);

        return redirect()
            ->route('tables.index')
            ->with('success', 'Data meja berhasil diperbarui.');
    }

    /* -------------------------------------------------------------------------- */
    /* Table Status */
    /* -------------------------------------------------------------------------- */

    public function toggleStatus(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'table_id' => ['required', 'uuid'],
        ]);

        $table = Table::query()
            ->findOrFail($validated['table_id']);

        // Jika meja sedang nonaktif dan akan diaktifkan,
        // periksa ketersediaan lokasi terlebih dahulu.
        if (! $table->is_active) {
            $canteenIsAvailable = Canteen::query()
                ->whereKey($table->canteen_id)
                ->where('is_active', true)
                ->exists();

            $floorIsAvailable = Floor::query()
                ->whereKey($table->floor_id)
                ->where('is_active', true)
                ->whereHas('building', function ($query) {
                    $query->where('is_active', true);
                })
                ->exists();

            if (! $canteenIsAvailable || ! $floorIsAvailable) {
                return redirect()
                    ->back()
                    ->with(
                        'error',
                        'Meja tidak dapat diaktifkan karena Kantin, Gedung, atau Lantai tidak aktif atau sudah dihapus.'
                    );
            }
        }

        $table->update([
            'is_active' => ! $table->is_active,
        ]);

        return redirect()
            ->route('tables.index')
            ->with(
                'success',
                $table->is_active
                    ? 'Meja berhasil diaktifkan.'
                    : 'Meja berhasil dinonaktifkan.'
            );
    }

    /* -------------------------------------------------------------------------- */
    /* Soft Delete */
    /* -------------------------------------------------------------------------- */

    public function destroy(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'table_id' => ['required', 'uuid'],
        ]);

        $table = Table::query()
            ->findOrFail($validated['table_id']);

        $table->delete();

        if (session('tables.selected_table_id') === $table->id) {
            session()->forget('tables.selected_table_id');
        }

        return redirect()
            ->route('tables.index')
            ->with('success', 'Meja berhasil dihapus.');
    }

    /* -------------------------------------------------------------------------- */
    /* Trash */
    /* -------------------------------------------------------------------------- */

    public function trash()
    {
        $this->ensureAdministrator();

        $tables = Table::onlyTrashed()
            ->when(request()->filled('search'), function ($query) {
                $search = request('search');

                $query->where(function ($q) use ($search) {
                    $q->where('table_number', 'ILIKE', "%{$search}%")
                        ->orWhere('name', 'ILIKE', "%{$search}%");
                });
            })
            ->latest('deleted_at')
            ->paginate(10)
            ->withQueryString();

        return view('tables.trash', compact('tables'));
    }

    public function restore(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'table_id' => ['required', 'uuid'],
        ]);

        $table = Table::onlyTrashed()
            ->findOrFail($validated['table_id']);

        $table->restore();

        return redirect()
            ->route('tables.trash')
            ->with('success', 'Meja berhasil dipulihkan.');
    }

    public function forceDelete(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'table_id' => ['required', 'uuid'],
        ]);

        $table = Table::onlyTrashed()
            ->findOrFail($validated['table_id']);

        $hasOrders = DB::table('orders')
            ->where('table_id', $table->id)
            ->exists();

        if ($hasOrders) {
            return redirect()
                ->route('tables.trash')
                ->with(
                    'error',
                    'Meja tidak dapat dihapus permanen karena sudah memiliki riwayat pesanan.'
                );
        }

        $table->forceDelete();

        return redirect()
            ->route('tables.trash')
            ->with('success', 'Meja berhasil dihapus permanen.');
    }

    /* -------------------------------------------------------------------------- */
    /* Monitoring - Kepala Pengelola Tenant */
    /* -------------------------------------------------------------------------- */

    public function monitor()
    {
        $this->ensureMonitorAccess();

        $tables = Table::query()
            ->orderBy('code')
            ->paginate(15);

        return view('tables.monitor', compact('tables'));
    }
}
