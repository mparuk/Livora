<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_layout_shows_admin_navigation(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Penghuni');
        $response->assertSee('Kamar');
        $response->assertSee('Keluhan');
        $response->assertSee('Keluar');
    }

    public function test_penghuni_layout_shows_resident_navigation(): void
    {
        $resident = User::factory()->create();

        $response = $this->actingAs($resident)->get(route('penghuni.dashboard'));

        $response->assertOk();
        $response->assertSee('Tagihan');
        $response->assertSee('Keluhan');
        $response->assertSee('Pengumuman');
        $response->assertSee('Keluar');
    }

    public function test_module_resource_routes_are_available(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin);

        $this->get(route('admin.tenants.index'))->assertOk();
        $this->get(route('admin.rooms.index'))->assertOk();
        $this->get(route('admin.leases.index'))->assertOk();
        $this->get(route('admin.invoices.index'))->assertOk();
    }

    public function test_roles_cannot_open_other_role_routes(): void
    {
        $admin = User::factory()->admin()->create();
        $resident = User::factory()->create();

        $this->actingAs($resident)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($admin)->get(route('penghuni.dashboard'))->assertForbidden();
    }
}
