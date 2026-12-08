<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Canteen;
use App\Models\Floor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CanteenRelocationTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role): User
    {
        $user = User::create([
            'name' => ucfirst($role).' Test',
            'username' => $role.'_test',
            'email' => $role.'-test@example.com',
            'password' => 'password123',
            'role' => $role,
        ]);

        $user->is_active = true;
        $user->is_protected = false;
        $user->save();

        return $user->refresh();
    }

    private function createCanteen(): Canteen
    {
        return Canteen::create([
            'code' => 'KNT1',
            'name' => 'Kantin Test',
            'description' => 'Kantin untuk pengujian',
            'is_active' => true,
        ]);
    }

    private function createLocation(string $buildingCode, string $floorCode): array
    {
        $building = Building::create([
            'code' => $buildingCode,
            'name' => 'Gedung '.$buildingCode,
            'description' => 'Gedung untuk pengujian',
            'is_active' => true,
        ]);

        $floor = Floor::create([
            'building_id' => $building->id,
            'code' => $floorCode,
            'name' => 'Lantai '.$floorCode,
            'description' => 'Lantai untuk pengujian',
            'is_active' => true,
        ]);

        return compact('building', 'floor');
    }

    public function test_administrator_can_relocate_canteen_and_history_is_saved(): void
    {
        $admin = $this->createUser('administrator');
        $canteen = $this->createCanteen();

        $oldLocation = $this->createLocation('GA', 'L1');
        $newLocation = $this->createLocation('GB', 'L2');

        $canteen->update([
            'building_id' => $oldLocation['building']->id,
            'floor_id' => $oldLocation['floor']->id,
        ]);

        $response = $this->actingAs($admin)
            ->withSession([
                'canteens.selected_canteen_id' => $canteen->id,
            ])
            ->put(route('canteens.update-relocation'), [
                'building_id' => $newLocation['building']->id,
                'floor_id' => $newLocation['floor']->id,
            ]);

        $response->assertRedirect(route('canteens.show'));

        $this->assertDatabaseHas('canteens', [
            'id' => $canteen->id,
            'code' => 'KNT1',
            'name' => 'Kantin Test',
            'building_id' => $newLocation['building']->id,
            'floor_id' => $newLocation['floor']->id,
        ]);

        $this->assertDatabaseHas('canteen_relocations', [
            'canteen_id' => $canteen->id,
            'canteen_code' => 'KNT1',
            'canteen_name' => 'Kantin Test',

            'old_building_id' => $oldLocation['building']->id,
            'old_building_name' => $oldLocation['building']->name,
            'old_floor_id' => $oldLocation['floor']->id,
            'old_floor_name' => $oldLocation['floor']->name,

            'new_building_id' => $newLocation['building']->id,
            'new_building_name' => $newLocation['building']->name,
            'new_floor_id' => $newLocation['floor']->id,
            'new_floor_name' => $newLocation['floor']->name,

            'relocated_by' => $admin->id,
            'relocated_by_name' => $admin->name,
        ]);
    }

    public function test_administrator_cannot_relocate_canteen_to_same_location(): void
    {
        $admin = $this->createUser('administrator');
        $canteen = $this->createCanteen();

        $location = $this->createLocation('GA', 'L1');

        $canteen->update([
            'building_id' => $location['building']->id,
            'floor_id' => $location['floor']->id,
        ]);

        $response = $this->actingAs($admin)
            ->withSession([
                'canteens.selected_canteen_id' => $canteen->id,
            ])
            ->put(route('canteens.update-relocation'), [
                'building_id' => $location['building']->id,
                'floor_id' => $location['floor']->id,
            ]);

        $response->assertSessionHasErrors('building_id');

        $this->assertDatabaseCount('canteen_relocations', 0);

        $this->assertDatabaseHas('canteens', [
            'id' => $canteen->id,
            'building_id' => $location['building']->id,
            'floor_id' => $location['floor']->id,
        ]);
    }

    public function test_relocation_history_remains_readable_after_old_location_is_force_deleted(): void
    {
        $admin = $this->createUser('administrator');
        $canteen = $this->createCanteen();

        $oldLocation = $this->createLocation('GA', 'L1');
        $newLocation = $this->createLocation('GB', 'L2');

        $canteen->update([
            'building_id' => $oldLocation['building']->id,
            'floor_id' => $oldLocation['floor']->id,
        ]);

        $this->actingAs($admin)
            ->withSession([
                'canteens.selected_canteen_id' => $canteen->id,
            ])
            ->put(route('canteens.update-relocation'), [
                'building_id' => $newLocation['building']->id,
                'floor_id' => $newLocation['floor']->id,
            ])
            ->assertRedirect(route('canteens.show'));

        $relocation = \App\Models\CanteenRelocation::query()->firstOrFail();

        // Hapus permanen lokasi lama.
        $oldLocation['floor']->forceDelete();
        $oldLocation['building']->forceDelete();

        $relocation->refresh();

        // Relasi ID menjadi null, tetapi snapshot nama tetap tersedia.
        $this->assertNull($relocation->old_building_id);
        $this->assertNull($relocation->old_floor_id);

        $this->assertSame('Gedung GA', $relocation->old_building_name);
        $this->assertSame('Lantai L1', $relocation->old_floor_name);

        // Lokasi baru tetap tercatat.
        $this->assertSame(
            $newLocation['building']->id,
            $relocation->new_building_id
        );

        $this->assertSame(
            $newLocation['floor']->id,
            $relocation->new_floor_id
        );
    }

    public function test_failed_relocation_does_not_create_history(): void
    {
        $admin = $this->createUser('administrator');
        $canteen = $this->createCanteen();

        $oldLocation = $this->createLocation('GA', 'L1');
        $newLocation = $this->createLocation('GB', 'L2');

        $canteen->update([
            'building_id' => $oldLocation['building']->id,
            'floor_id' => $oldLocation['floor']->id,
        ]);

        $response = $this->actingAs($admin)
            ->withSession([
                'canteens.selected_canteen_id' => $canteen->id,
            ])
            ->put(route('canteens.update-relocation'), [
                // Gedung baru dipasangkan dengan Lantai dari Gedung lama.
                'building_id' => $newLocation['building']->id,
                'floor_id' => $oldLocation['floor']->id,
            ]);

        $response->assertSessionHasErrors('floor_id');

        $this->assertDatabaseCount('canteen_relocations', 0);

        $this->assertDatabaseHas('canteens', [
            'id' => $canteen->id,
            'building_id' => $oldLocation['building']->id,
            'floor_id' => $oldLocation['floor']->id,
        ]);
    }
}
