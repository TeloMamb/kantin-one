<?php

namespace App\Http\Controllers;

use App\DataTables\BuildingsDataTable;
use App\DataTables\BuildingsInactiveDataTable;
use App\DataTables\BuildingsRestoreDataTable;
use App\DataTables\FloorsInactiveDataTable;
use App\DataTables\FloorsRestoreDataTable;
use App\Models\Building;
use App\Models\Floor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BuildingController extends Controller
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

    private function selectedBuilding(): ?Building
    {
        $id = session('selected_building_id');

        return $id ? Building::find($id) : null;
    }

    public function index(BuildingsDataTable $dataTable)
    {
        $this->ensureAdministrator();

        return $dataTable->render('buildings.index');
    }

    public function inactive(BuildingsInactiveDataTable $dataTable, FloorsInactiveDataTable $floorsDataTable)
    {
        $this->ensureAdministrator();

        return $dataTable->render('buildings.inactive', [
            'floorsDataTable' => $floorsDataTable->html(),
            'floors' => Floor::with([
                'building' => function ($query) {
                    $query->withTrashed()->select('id', 'name');
                },
            ])
                ->where('is_active', false)
                ->get(),
        ]);
    }

    public function inactiveFloors(FloorsInactiveDataTable $dataTable)
    {
        $this->ensureAdministrator();

        return $dataTable->render('buildings.inactive');
    }

    public function restoreFloors(FloorsRestoreDataTable $dataTable)
    {
        $this->ensureSuperAdmin();

        return $dataTable->render('buildings.restore');
    }

    public function restorePage(BuildingsRestoreDataTable $dataTable, FloorsRestoreDataTable $floorsDataTable)
    {
        $this->ensureSuperAdmin();

        return $dataTable->render('buildings.restore', [
            'floorsDataTable' => $floorsDataTable->html(),
        ]);
    }

    public function restoreFloor(Request $request)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'floor_id' => ['required', 'uuid'],
        ]);

        $floor = Floor::onlyTrashed()->with(['building' => function ($query) {
            $query->withTrashed();
        }])->findOrFail($validated['floor_id']);

        if (! $floor->building || ! $floor->building->is_active || $floor->building->trashed()) {
            return redirect()
                ->route('buildings.restore')
                ->with('error', 'Lantai tidak dapat dipulihkan karena gedung induk belum aktif. Aktifkan atau pulihkan gedung terlebih dahulu.');
        }

        $floor->restore();

        return redirect()
            ->route('buildings.restore')
            ->with('success', 'Lantai berhasil dipulihkan.');
    }

    public function forceDeleteFloor(Request $request)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'floor_id' => ['required', 'uuid'],
        ]);

        $floor = Floor::onlyTrashed()
            ->findOrFail($validated['floor_id']);

        $floor->forceDelete();

        return redirect()
            ->route('buildings.restore')
            ->with('success', 'Lantai berhasil dihapus permanen.');
    }

    public function restore(Request $request)
    {
        $this->ensureSuperAdmin();

        $request->validate([
            'building_id' => ['required', 'uuid'],
        ]);

        $building = Building::onlyTrashed()
            ->findOrFail($request->building_id);

        DB::transaction(function () use ($building) {
            $building->is_active = false;
            $building->restore();

            $building->floors()
                ->onlyTrashed()
                ->where('deleted_with_building', true)
                ->get()
                ->each(function ($floor) {
                    $floor->is_active = false;
                    $floor->deleted_with_building = false;
                    $floor->restore();
                });
        });

        return redirect()
            ->route('buildings.restore')
            ->with('success', 'Gedung dan seluruh lantai yang ikut terhapus berhasil dipulihkan.');
    }

    public function create()
    {
        $this->ensureAdministrator();

        return view('buildings.create');
    }

    public function store(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:buildings,code'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],

            'floors' => ['nullable', 'array'],
            'floors.*.code' => ['required', 'string', 'max:30'],
            'floors.*.name' => ['required', 'string', 'max:255'],
            'floors.*.description' => ['nullable', 'string'],
        ]);

        $floors = $validated['floors'] ?? [];
        unset($validated['floors']);

        DB::transaction(function () use ($validated, $floors) {
            $building = new Building($validated);
            $building->is_active = true;
            $building->save();

            foreach ($floors as $floorData) {
                $building->floors()->create([
                    'code' => $floorData['code'],
                    'name' => $floorData['name'],
                    'description' => $floorData['description'] ?? null,
                    'is_active' => true,
                ]);
            }
        });

        return redirect()
            ->route('buildings.index')
            ->with('success', 'Gedung berhasil ditambahkan.');
    }

    public function storeFloor(Request $request)
    {
        $this->ensureAdministrator();

        $building = $this->selectedBuilding();

        abort_unless($building, 404);

        abort_unless(
            $building->is_active,
            403,
            'Lantai tidak dapat ditambahkan pada gedung nonaktif.'
        );

        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:30',
                Rule::unique('floors', 'code')
                    ->where('building_id', $building->id),
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $floor = new Floor($validated);
        $floor->building_id = $building->id;
        $floor->is_active = true;
        $floor->save();

        return redirect()
            ->route('buildings.show')
            ->with('success', 'Lantai berhasil ditambahkan.');
    }

    public function updateFloor(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'floor_id' => ['required', 'uuid'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $floor = Floor::findOrFail($validated['floor_id']);

        if (! $floor->building?->is_active) {
            return redirect()
                ->back()
                ->with('error', 'Lantai tidak dapat diedit karena gedung induk sedang nonaktif. Aktifkan gedung terlebih dahulu.');
        }

        $floor->update([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Data lantai berhasil diperbarui.');
    }

    public function destroyFloor(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'floor_id' => ['required', 'uuid'],
        ]);

        $floor = Floor::findOrFail($validated['floor_id']);

        if (! $floor->building?->is_active) {
            return redirect()
                ->back()
                ->with('error', 'Lantai tidak dapat dihapus karena gedung induk sedang nonaktif. Aktifkan gedung terlebih dahulu.');
        }

        if ($floor->tables()->exists()) {
            return redirect()
                ->route('buildings.show', ['id' => $floor->building_id])
                ->with('error', 'Lantai tidak dapat dihapus karena masih memiliki data meja.');
        }

        $buildingId = $floor->building_id;

        $floor->delete();

        return redirect()
            ->back()
            ->with('success', 'Status lantai berhasil diperbarui.');
    }

    public function toggleFloorStatus(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'floor_id' => ['required', 'uuid'],
        ]);

        $floor = Floor::findOrFail($validated['floor_id']);

        if (! $floor->building->is_active) {
            return redirect()
                ->back()
                ->with('error', 'Lantai tidak dapat diubah statusnya karena gedung induk sedang nonaktif. Aktifkan gedung terlebih dahulu.');
        }

        $floor->is_active = ! $floor->is_active;
        $floor->save();

        return redirect()
            ->route('buildings.show', ['id' => $floor->building_id])
            ->with('success', 'Status lantai berhasil diperbarui.');
    }

    public function selectDetail(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'building_id' => ['required', 'uuid', 'exists:buildings,id'],
        ]);

        session(['selected_building_id' => $validated['building_id']]);

        if ($request->input('open_floor_modal')) {
            session()->flash('open_floor_modal', true);
        }

        return redirect()->route('buildings.show');
    }

    public function show()
    {
        $this->ensureAdministrator();

        $building = $this->selectedBuilding();

        abort_unless($building, 404);

        $building->load([
            'floors' => fn ($query) => $query->latest(),
        ]);

        return view('buildings.show', compact('building'));
    }

    public function selectEdit(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'building_id' => ['required', 'uuid', 'exists:buildings,id'],
        ]);

        session(['selected_building_id' => $validated['building_id']]);

        return redirect()->route('buildings.edit');
    }

    public function edit()
    {
        $this->ensureAdministrator();

        $building = $this->selectedBuilding();

        abort_unless($building && $building->is_active, 404);

        return view('buildings.edit', compact('building'));
    }

    public function update(Request $request)
    {
        $this->ensureAdministrator();

        $building = $this->selectedBuilding();

        abort_unless($building && $building->is_active, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
        ]);

        $building->update($validated);

        return redirect()
            ->route('buildings.show')
            ->with('success', 'Data gedung berhasil diperbarui.');
    }

    public function toggleStatus(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'building_id' => ['required', 'uuid', 'exists:buildings,id'],
        ]);

        $building = Building::findOrFail($validated['building_id']);

        $building->is_active = ! $building->is_active;
        $building->save();
        $building->floors()->update([
            'is_active' => $building->is_active,
        ]);

        return redirect()
            ->route('buildings.index')
            ->with('success', 'Status gedung berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        $this->ensureAdministrator();

        $validated = $request->validate([
            'building_id' => ['required', 'uuid', 'exists:buildings,id'],
        ]);

        $building = Building::findOrFail($validated['building_id']);

        abort_if($building->is_active, 403, 'Gedung aktif tidak dapat dihapus.');

        DB::transaction(function () use ($building) {
            $building->floors()->update([
                'is_active' => false,
                'deleted_with_building' => true,
                'deleted_at' => now(),
            ]);

            $building->delete();
        });

        session()->forget('selected_building_id');

        return redirect()
            ->route('buildings.inactive')
            ->with('success', 'Gedung dan seluruh lantainya berhasil dihapus.');
    }

    public function forceDelete(Request $request)
    {
        $this->ensureSuperAdmin();

        $validated = $request->validate([
            'building_id' => ['required', 'uuid'],
        ]);

        $building = Building::onlyTrashed()
            ->findOrFail($validated['building_id']);

        DB::transaction(function () use ($building) {
            // Hapus permanen seluruh lantai, termasuk yang sudah Soft Delete.
            $building->floors()
                ->withTrashed()
                ->forceDelete();

            // Hapus permanen gedung induk.
            $building->forceDelete();
        });

        return redirect()
            ->route('buildings.restore')
            ->with('success', 'Gedung dan seluruh lantainya berhasil dihapus permanen.');
    }
}
