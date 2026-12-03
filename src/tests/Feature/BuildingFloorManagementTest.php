<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\Floor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuildingFloorManagementTest extends TestCase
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

    private function createMasterData(): array
    {
        $building = Building::create([
            'code' => 'GA',
            'name' => 'Gedung A',
            'description' => 'Gedung A Kampus',
            'is_active' => true,
        ]);

        $floor = Floor::create([
            'building_id' => $building->id,
            'code' => 'L1',
            'name' => 'Lantai 1',
            'description' => 'Lantai pertama',
            'is_active' => true,
        ]);

        return [
            'building' => $building,
            'floor' => $floor,
        ];
    }

    public function test_administrator_cannot_update_floor_when_building_is_inactive(): void
    {
        $administrator = $this->createUser('administrator');
        $master = $this->createMasterData();

        $master['building']->update([
            'is_active' => false,
        ]);

        $response = $this->actingAs($administrator)
            ->put(route('buildings.floors.update'), [
                'floor_id' => $master['floor']->id,
                'name' => 'Lantai Updated',
                'description' => 'Perubahan nama lantai',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('floors', [
            'id' => $master['floor']->id,
            'name' => 'Lantai 1',
        ]);
    }

    public function test_administrator_cannot_toggle_floor_status_when_building_is_inactive(): void
    {
        $administrator = $this->createUser('administrator');
        $master = $this->createMasterData();

        $master['building']->update([
            'is_active' => false,
        ]);

        $response = $this->actingAs($administrator)
            ->post(route('buildings.floors.status'), [
                'floor_id' => $master['floor']->id,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('floors', [
            'id' => $master['floor']->id,
            'is_active' => true,
        ]);
    }

    public function test_administrator_cannot_delete_floor_when_building_is_inactive(): void
    {
        $administrator = $this->createUser('administrator');
        $master = $this->createMasterData();

        $master['building']->update([
            'is_active' => false,
        ]);

        $response = $this->actingAs($administrator)
            ->delete(route('buildings.floors.destroy'), [
                'floor_id' => $master['floor']->id,
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('floors', [
            'id' => $master['floor']->id,
            'deleted_at' => null,
        ]);
    }

    public function test_super_admin_cannot_restore_floor_when_building_is_inactive(): void
    {
        $superAdmin = $this->createUser('super_admin');
        $master = $this->createMasterData();

        $master['building']->update([
            'is_active' => false,
        ]);

        $master['floor']->delete();

        $response = $this->actingAs($superAdmin)
            ->post(route('buildings.floors.restore'), [
                'floor_id' => $master['floor']->id,
            ]);

        $response->assertRedirect(route('buildings.restore'));

        $this->assertSoftDeleted('floors', [
            'id' => $master['floor']->id,
        ]);
    }

    public function test_super_admin_cannot_restore_floor_when_building_is_deleted(): void
    {
        $superAdmin = $this->createUser('super_admin');
        $master = $this->createMasterData();

        $master['floor']->delete();
        $master['building']->delete();

        $response = $this->actingAs($superAdmin)
            ->post(route('buildings.floors.restore'), [
                'floor_id' => $master['floor']->id,
            ]);

        $response->assertRedirect(route('buildings.restore'));

        $this->assertSoftDeleted('floors', [
            'id' => $master['floor']->id,
        ]);
    }

    public function test_deleting_and_restoring_building_also_deletes_and_restores_its_floors(): void
    {
        $administrator = $this->createUser('administrator');
        $superAdmin = $this->createUser('super_admin');
        $master = $this->createMasterData();

        $master['building']->update([
            'is_active' => false,
        ]);

        // Hapus gedung.
        $response = $this->actingAs($administrator)
            ->post(route('buildings.destroy'), [
                'building_id' => $master['building']->id,
            ]);

        $response->assertRedirect(route('buildings.inactive'));

        $this->assertSoftDeleted('buildings', [
            'id' => $master['building']->id,
        ]);

        $this->assertSoftDeleted('floors', [
            'id' => $master['floor']->id,
        ]);

        $this->assertDatabaseHas('floors', [
            'id' => $master['floor']->id,
            'deleted_with_building' => true,
        ]);

        // Bersihkan session administrator sebelum beralih ke super admin.
        $this->flushSession();

        // Pulihkan gedung.
        $response = $this->actingAs($superAdmin)
            ->post(route('buildings.restore.action'), [
                'building_id' => $master['building']->id,
            ]);

        $response->assertRedirect(route('buildings.restore'));

        $this->assertDatabaseHas('buildings', [
            'id' => $master['building']->id,
            'deleted_at' => null,
            'is_active' => false,
        ]);

        $this->assertDatabaseHas('floors', [
            'id' => $master['floor']->id,
            'deleted_at' => null,
            'is_active' => false,
            'deleted_with_building' => false,
        ]);
    }

    public function test_restoring_building_does_not_restore_floors_deleted_independently(): void
    {
        $administrator = $this->createUser('administrator');
        $superAdmin = $this->createUser('super_admin');
        $master = $this->createMasterData();

        // Hapus lantai secara mandiri terlebih dahulu.
        $master['floor']->delete();

        $this->assertSoftDeleted('floors', [
            'id' => $master['floor']->id,
        ]);

        // Nonaktifkan dan hapus gedung.
        $master['building']->update([
            'is_active' => false,
        ]);

        $response = $this->actingAs($administrator)
            ->post(route('buildings.destroy'), [
                'building_id' => $master['building']->id,
            ]);

        $response->assertRedirect(route('buildings.inactive'));

        // Pastikan lantai yang dihapus mandiri tidak ditandai ikut terhapus.
        $this->assertDatabaseHas('floors', [
            'id' => $master['floor']->id,
            'deleted_with_building' => false,
        ]);

        // Bersihkan session sebelum beralih ke super admin.
        $this->flushSession();

        // Pulihkan gedung.
        $response = $this->actingAs($superAdmin)
            ->post(route('buildings.restore.action'), [
                'building_id' => $master['building']->id,
            ]);

        $response->assertRedirect(route('buildings.restore'));

        // Gedung berhasil dipulihkan.
        $this->assertDatabaseHas('buildings', [
            'id' => $master['building']->id,
            'deleted_at' => null,
            'is_active' => false,
        ]);

        // Lantai tetap terhapus secara mandiri.
        $this->assertSoftDeleted('floors', [
            'id' => $master['floor']->id,
        ]);

        $this->assertDatabaseHas('floors', [
            'id' => $master['floor']->id,
            'deleted_with_building' => false,
        ]);
    }

    public function test_super_admin_can_permanently_delete_a_soft_deleted_floor(): void
    {
        $superAdmin = $this->createUser('super_admin');
        $master = $this->createMasterData();

        // Hapus lantai secara soft delete.
        $master['floor']->delete();

        $this->assertSoftDeleted('floors', [
            'id' => $master['floor']->id,
        ]);

        // Hapus permanen lantai.
        $response = $this->actingAs($superAdmin)
            ->post(route('buildings.floors.forceDelete'), [
                'floor_id' => $master['floor']->id,
            ]);

        $response->assertRedirect(route('buildings.restore'));

        $this->assertDatabaseMissing('floors', [
            'id' => $master['floor']->id,
        ]);
    }

    public function test_super_admin_can_permanently_delete_a_building_without_floors(): void
    {
        $superAdmin = $this->createUser('super_admin');
        $master = $this->createMasterData();

        // Hapus lantai terlebih dahulu.
        $master['floor']->delete();

        // Hapus permanen lantai.
        $master['floor']->forceDelete();

        // Nonaktifkan dan hapus gedung.
        $master['building']->update([
            'is_active' => false,
        ]);

        $master['building']->delete();

        $this->assertSoftDeleted('buildings', [
            'id' => $master['building']->id,
        ]);

        // Hapus permanen gedung.
        $response = $this->actingAs($superAdmin)
            ->post(route('buildings.forceDelete'), [
                'building_id' => $master['building']->id,
            ]);

        $response->assertRedirect(route('buildings.restore'));

        $this->assertDatabaseMissing('buildings', [
            'id' => $master['building']->id,
        ]);
    }

    public function test_super_admin_can_permanently_delete_building_with_existing_floors(): void
    {
        $superAdmin = $this->createUser('super_admin');
        $master = $this->createMasterData();

        // Nonaktifkan gedung.
        $master['building']->update([
            'is_active' => false,
        ]);

        // Hapus gedung dan lantai secara soft delete.
        $master['building']->delete();
        $master['floor']->delete();

        // Hapus permanen gedung.
        $response = $this->actingAs($superAdmin)
            ->post(route('buildings.forceDelete'), [
                'building_id' => $master['building']->id,
            ]);

        $response->assertRedirect(route('buildings.restore'));

        $response->assertSessionHas(
            'success',
            'Gedung dan seluruh lantainya berhasil dihapus permanen.'
        );

        // Gedung harus benar-benar hilang.
        $this->assertDatabaseMissing('buildings', [
            'id' => $master['building']->id,
        ]);

        // Lantai juga harus benar-benar hilang.
        $this->assertDatabaseMissing('floors', [
            'id' => $master['floor']->id,
        ]);
    }
}
