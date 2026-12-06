<?php

namespace App\Http\Controllers;

use App\Models\Canteen;
use Illuminate\Http\Request;
use App\DataTables\CanteensDataTable;
use App\DataTables\CanteensInactiveDataTable;
use App\DataTables\CanteensRestoreDataTable;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Building;
use App\Models\Floor;
use Illuminate\Validation\Rule;
use App\Models\CanteenRelocation;
use Illuminate\Support\Facades\DB;
use App\DataTables\CanteenRelocationsDataTable;
use Yajra\DataTables\Facades\DataTables;
use App\DataTables\CanteenRelocationSelectionDataTable;

class CanteenController extends Controller
{
    
    private function ensureAdministrator(): void
    {
        /** @var User|null $user */
        $user = Auth::user();

        abort_unless(
            $user?->isAdministrator(),
            403,
            'Anda tidak memiliki akses ke halaman ini.'
        );
    }

    private function ensureSuperAdmin(): void
    {
        /** @var User|null $user */
        $user = Auth::user();

        abort_unless(
            $user?->isSuperAdmin(),
            403,
            'Hanya Super Admin yang dapat mengakses halaman ini.'
        );
    }

    private function selectCanteen(Request $request): Canteen
    {
        $validated = $request->validate([
            'canteen_id' => ['required', 'uuid', 'exists:canteens,id'],
        ]);

        return Canteen::findOrFail($validated['canteen_id']);
    }

    private function selectedCanteen(): Canteen
    {
        $canteenId = session('canteens.selected_canteen_id');

        abort_unless($canteenId, 404, 'Kantin belum dipilih.');

        return Canteen::findOrFail($canteenId);
    }

    public function index(CanteensDataTable $dataTable)
    {
        $this->ensureAdministrator();

        $buildings = Building::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return $dataTable->render('canteens.index', compact('buildings'));
    }

    public function create()
    {
        $this->ensureAdministrator();

        $buildings = Building::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $floors = Floor::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('canteens.create', compact('buildings', 'floors'));
    }

    public function store(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:canteens,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'building_id' => [
                'nullable',
                'uuid',
                Rule::exists('buildings', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],

            'floor_id' => [
                'nullable',
                'uuid',
                Rule::exists('floors', 'id')
                    ->where('building_id', $request->input('building_id'))
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],
        ]);

        $canteen = new Canteen($validated);
        $canteen->is_active = true;
        $canteen->save();

        return redirect()
            ->route('canteens.index')
            ->with('success', 'Master kantin berhasil ditambahkan.');
    }

    public function selectDetail(Request $request)
    {
        $this->ensureAdministrator();

        $canteen = $this->selectCanteen($request);

        session()->put('canteens.selected_canteen_id', $canteen->id);

        return redirect()->route('canteens.show');
    }

    public function show()
    {
        $this->ensureAdministrator();

        $canteen = $this->selectedCanteen();

        return view('canteens.show', compact('canteen'));
    }

    public function selectEdit(Request $request)
    {
        $this->ensureAdministrator();

        $canteen = $this->selectCanteen($request);

        session()->put('canteens.selected_canteen_id', $canteen->id);

        return redirect()->route('canteens.edit');
    }

    public function relocationIndex(CanteenRelocationSelectionDataTable $dataTable)
    {
        $this->ensureAdministrator();

        return $dataTable->render('canteens.relocation-index');
    }

    public function relocationSelectionSearch(CanteenRelocationSelectionDataTable $dataTable)
    {
        $this->ensureAdministrator();

        return $dataTable->ajax();
    }

    public function selectRelocation(Request $request)
    {
        $this->ensureAdministrator();

        $canteen = $this->selectCanteen($request);

        abort_unless($canteen->is_active, 404);

        session()->put('canteens.selected_canteen_id', $canteen->id);

        return redirect()->route('canteens.relocation');
    }

    public function relocation()
    {
        $this->ensureAdministrator();

        $canteen = $this->selectedCanteen();

        abort_unless($canteen->is_active, 404);

        $buildings = Building::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $floors = Floor::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('canteens.relocation', compact(
            'canteen',
            'buildings',
            'floors'
        ));
    }

    public function relocationHistory(CanteenRelocationsDataTable $dataTable)
    {
        $this->ensureAdministrator();

        return $dataTable->render('canteens.relocation-history');
    }

    public function relocationHistorySearch(CanteenRelocationsDataTable $dataTable)
    {
        $this->ensureAdministrator();

        return $dataTable->ajax();
    }
    
    public function updateRelocation(Request $request)
    {
        $this->ensureAdministrator();

        $canteen = $this->selectedCanteen();

        abort_unless($canteen->is_active, 404);

        $validated = $request->validate([
            'building_id' => [
                'required',
                'uuid',
                Rule::exists('buildings', 'id')
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],

            'floor_id' => [
                'required',
                'uuid',
                Rule::exists('floors', 'id')
                    ->where('building_id', $request->input('building_id'))
                    ->where('is_active', true)
                    ->whereNull('deleted_at'),
            ],
        ]);

        // Pastikan lokasi tujuan berbeda dari lokasi saat ini.
        if (
            $canteen->building_id === $validated['building_id']
            && $canteen->floor_id === $validated['floor_id']
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'building_id' => 'Lokasi tujuan sama dengan lokasi kantin saat ini.',
                ]);
        }

        $oldBuilding = $canteen->building;
        $oldFloor = $canteen->floor;

        $newBuilding = Building::findOrFail($validated['building_id']);
        $newFloor = Floor::findOrFail($validated['floor_id']);

        /** @var User|null $user */
        $user = Auth::user();

        DB::transaction(function () use (
            $canteen,
            $oldBuilding,
            $oldFloor,
            $newBuilding,
            $newFloor,
            $validated,
            $user
        ) {
            CanteenRelocation::create([
                'canteen_id' => $canteen->id,
                'canteen_code' => $canteen->code,
                'canteen_name' => $canteen->name,

                'old_building_id' => $oldBuilding?->id,
                'old_building_name' => $oldBuilding?->name,
                'old_floor_id' => $oldFloor?->id,
                'old_floor_name' => $oldFloor?->name,

                'new_building_id' => $newBuilding->id,
                'new_building_name' => $newBuilding->name,
                'new_floor_id' => $newFloor->id,
                'new_floor_name' => $newFloor->name,

                'relocated_by' => $user?->id,
                'relocated_by_name' => $user?->name ?? 'Tidak diketahui',
            ]);

            $canteen->update([
                'building_id' => $validated['building_id'],
                'floor_id' => $validated['floor_id'],
            ]);
        });

        return redirect()
            ->route('canteens.show')
            ->with('success', 'Lokasi kantin berhasil direlokasi.');
    }
    
    public function edit()
    {
        $this->ensureAdministrator();

        $canteen = $this->selectedCanteen();

        abort_unless($canteen->is_active, 404);

        return view('canteens.edit', compact('canteen'));
    }

    public function update(Request $request)
    {
        $this->ensureAdministrator();

        $canteen = $this->selectedCanteen();

        abort_unless($canteen->is_active, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $canteen->update($validated);

        return redirect()
            ->route('canteens.show')
            ->with('success', 'Data kantin berhasil diperbarui.');
    }

    public function toggleStatus(Request $request)
    {
        $this->ensureAdministrator();

        $canteen = $this->selectCanteen($request);
        $canteen->is_active = ! $canteen->is_active;
        $canteen->save();

        $message = $canteen->is_active
            ? 'Kantin berhasil diaktifkan.'
            : 'Kantin berhasil dinonaktifkan.';

        return back()->with('success', $message);
    }

    public function inactive(CanteensInactiveDataTable $dataTable)
    {
        $this->ensureAdministrator();

        $buildings = Building::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return $dataTable->render(
            'canteens.inactive',
            compact('buildings')
        );
    }

    public function restoreIndex(CanteensRestoreDataTable $dataTable)
    {
        $this->ensureSuperAdmin();

        $buildings = Building::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return $dataTable->render(
            'canteens.restore',
            compact('buildings')
        );
    }

    public function restore(Request $request)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'canteen_id' => ['required', 'uuid'],
        ]);

        $canteen = Canteen::onlyTrashed()
            ->findOrFail($validated['canteen_id']);

        // Kantin yang dipulihkan tetap berstatus nonaktif.
        $canteen->is_active = false;
        $canteen->restore();

        return redirect()
            ->route('canteens.restore')
            ->with('success', 'Kantin berhasil dipulihkan.');
    }

    public function forceDelete(Request $request)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'canteen_id' => ['required', 'uuid'],
        ]);

        $canteen = Canteen::onlyTrashed()
            ->findOrFail($validated['canteen_id']);

        // Jangan menghapus kantin jika masih digunakan oleh data meja.
        abort_if(
            \Illuminate\Support\Facades\DB::table('tables')
                ->where('canteen_id', $canteen->id)
                ->exists(),
            403,
            'Kantin tidak dapat dihapus permanen karena masih digunakan oleh meja. Relokasi atau lepaskan keterkaitan meja terlebih dahulu.'
        );

        $canteen->forceDelete();

        if (session('canteens.selected_canteen_id') === $canteen->id) {
            session()->forget('canteens.selected_canteen_id');
        }

        return redirect()
            ->route('canteens.restore')
            ->with('success', 'Kantin berhasil dihapus permanen.');
    }
    
    public function destroy(Request $request)
    {
        $this->ensureAdministrator();

        $canteen = $this->selectCanteen($request);

        abort_if(
            $canteen->is_active,
            403,
            'Kantin aktif tidak dapat dihapus. Nonaktifkan kantin terlebih dahulu.'
        );

        $canteen->delete();

        if (session('canteens.selected_canteen_id') === $canteen->id) {
            session()->forget('canteens.selected_canteen_id');
        }

        return redirect()
            ->route('canteens.inactive')
            ->with('success', 'Kantin berhasil dihapus dan dipindahkan ke Recycle Bin.');
    }
}
