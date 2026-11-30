<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminUser(): User
    {
        return User::create([
            'name' => 'Ibu Sri Wahyuni',
            'email' => 'admin@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '081234567890',
            'role' => 'admin',
        ]);
    }

    public function test_guest_is_redirected_to_login_from_admin_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/admin/penghuni')->assertRedirect('/login');
        $this->get('/admin/keuangan')->assertRedirect('/login');
        $this->get('/admin/keluhan')->assertRedirect('/login');
        $this->get('/admin/profil')->assertRedirect('/login');
    }

    public function test_tenant_cannot_access_admin_dashboard(): void
    {
        $tenant = User::create([
            'name' => 'Panji Setiadarma',
            'email' => 'panji@kostay.com',
            'password' => Hash::make('password123'),
            'phone_number' => '089876543210',
            'role' => 'tenant',
        ]);

        $this->actingAs($tenant)
            ->get('/admin/dashboard')
            ->assertRedirect(route('tenant.dashboard'));
    }

    public function test_admin_can_login_and_view_owner_dashboard_without_greeting(): void
    {
        $admin = $this->createAdminUser();

        $loginResponse = $this->post('/login', [
            'email' => 'admin@kostay.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('Pemilik Kost');
        $response->assertSee('Penghuni Aktif');
        $response->assertSee('Total Kamar');
        $response->assertSee('Kamar Terisi');
        $response->assertSee('Kamar Kosong');
        $response->assertSee('Rp 22.950.000');
        $response->assertSee('Ringkasan Keluhan');
        $response->assertSee('Tagihan Belum Lunas');
        $response->assertSee('Keluhan Terbaru');
        $response->assertDontSee('Selamat malam');
        $response->assertDontSee('Selamat pagi');
        $response->assertDontSee('Selamat siang');
        $response->assertDontSee('Selamat sore');
    }

    public function test_admin_can_navigate_to_all_owner_subpages(): void
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)->get('/admin/penghuni')->assertStatus(200)->assertSee('Data Penghuni');
        $this->actingAs($admin)->get('/admin/keuangan')->assertStatus(200)->assertSee('Daftar Tagihan Penghuni');
        $this->actingAs($admin)->get('/admin/keluhan')->assertStatus(200)->assertSee('Daftar Tiket Keluhan Fasilitas');
        $this->actingAs($admin)->get('/admin/profil')->assertStatus(200)->assertSee('Informasi Properti Kost');
    }
}
