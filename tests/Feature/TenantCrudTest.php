<?php

namespace Tests\Feature;

use App\Models\Lease;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TenantCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_tenant_account_and_profile_together(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post(route('admin.tenants.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
            'phone' => '081234567890',
            'gender' => 'male',
            'identity_number' => '1234567890123456',
            'occupation' => 'Karyawan',
            'origin_address' => 'Bandung',
            'emergency_name' => 'Siti',
            'emergency_phone' => '081234567891',
        ]);

        $response->assertRedirect(route('admin.tenants.index'));
        $user = User::where('email', 'budi@example.test')->firstOrFail();
        $this->assertSame('penghuni', $user->role);
        $this->assertTrue(Hash::check('secret-password', $user->password));
        $this->assertDatabaseHas('tenants', [
            'user_id' => $user->id,
            'identity_number' => '1234567890123456',
            'gender' => 'male',
        ]);
    }

    public function test_admin_can_update_tenant_account_and_profile(): void
    {
        $admin = User::factory()->admin()->create();
        $tenant = Tenant::factory()->create();

        $response = $this->actingAs($admin)->put(route('admin.tenants.update', $tenant), [
            'name' => 'Nama Baru',
            'email' => 'nama.baru@example.test',
            'phone' => '081111111111',
            'gender' => 'female',
            'identity_number' => '987654321',
            'occupation' => 'Dokter',
            'origin_address' => 'Jakarta',
            'emergency_name' => 'Kontak Darurat',
            'emergency_phone' => '082222222222',
        ]);

        $response->assertRedirect(route('admin.tenants.index'));
        $this->assertSame('Nama Baru', $tenant->user->fresh()->name);
        $this->assertSame('nama.baru@example.test', $tenant->user->fresh()->email);
        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
            'gender' => 'female',
            'occupation' => 'Dokter',
        ]);
    }

    public function test_admin_can_view_tenant_details(): void
    {
        $admin = User::factory()->admin()->create();
        $tenant = Tenant::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.tenants.show', $tenant))
            ->assertOk()
            ->assertSee($tenant->user->name)
            ->assertSee($tenant->user->email);
    }

    public function test_tenant_with_active_lease_cannot_be_soft_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $tenant = Tenant::factory()->create();
        Lease::factory()->create([
            'tenant_id' => $tenant->id,
            'room_id' => Room::factory()->create()->id,
            'status' => 'active',
        ]);

        $response = $this->actingAs($admin)->delete(route('admin.tenants.destroy', $tenant));

        $response->assertRedirect(route('admin.tenants.index'));
        $response->assertSessionHas('error');
        $this->assertNotSoftDeleted('tenants', ['id' => $tenant->id]);
        $this->assertTrue($tenant->user->fresh()->is_active);
    }

    public function test_tenant_without_active_lease_is_soft_deleted_and_account_disabled(): void
    {
        $admin = User::factory()->admin()->create();
        $tenant = Tenant::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.tenants.destroy', $tenant));

        $response->assertRedirect(route('admin.tenants.index'));
        $this->assertSoftDeleted('tenants', ['id' => $tenant->id]);
        $this->assertFalse($tenant->user->fresh()->is_active);
    }
}
