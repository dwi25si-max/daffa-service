<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_register_and_forgot_password_pages_are_accessible(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('Login')->assertSee('Register');
        $this->get('/login')->assertStatus(200)->assertSee('Halaman Login');
        $this->get('/auth')->assertStatus(200)->assertSee('Halaman Login');
        $this->get('/register')->assertStatus(200)->assertSee('Halaman Register');
        $this->get('/lupa-password')->assertStatus(200)->assertSee('Lupa Password');
    }

    public function test_register_assigns_pelanggan_role_automatically(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Budi Pelanggan',
            'email'                 => 'budi@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role'  => 'pelanggan',
        ]);
    }

    public function test_forgot_password_resets_password_and_allows_login(): void
    {
        User::create([
            'name'     => 'Siti',
            'email'    => 'siti@example.com',
            'password' => Hash::make('oldpass123'),
            'role'     => 'pelanggan',
        ]);

        $response = $this->post('/lupa-password', [
            'email'                 => 'siti@example.com',
            'password'              => 'newpass123',
            'password_confirmation' => 'newpass123',
        ]);

        $response->assertRedirect(route('login'));

        // Login dengan password baru
        $login = $this->post('/login', [
            'email'    => 'siti@example.com',
            'password' => 'newpass123',
        ]);

        $login->assertRedirect(route('pelanggan.home'));
        $this->assertAuthenticated();
    }

    public function test_admin_login_reads_role_and_displays_admin_role_in_header_and_sidebar(): void
    {
        User::create([
            'name'     => 'Admin Utama',
            'email'    => 'admin@daffaservice.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
        ]);

        $response = $this->post('/login', [
            'email'    => 'admin@daffaservice.com',
            'password' => 'admin123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        $dashboard = $this->get(route('admin.dashboard'));
        $dashboard->assertStatus(200)
            ->assertSee('Admin Utama')
            ->assertSee('Admin');
    }

    public function test_pelanggan_login_reads_role_displays_in_layout_and_blocks_admin_routes(): void
    {
        User::create([
            'name'     => 'Andi Customer',
            'email'    => 'andi@example.com',
            'password' => Hash::make('cust1234'),
            'role'     => 'pelanggan',
        ]);

        $response = $this->post('/login', [
            'email'    => 'andi@example.com',
            'password' => 'cust1234',
        ]);

        $response->assertRedirect(route('pelanggan.home'));

        $home = $this->get(route('pelanggan.home'));
        $home->assertStatus(200)
            ->assertSee('Andi Customer')
            ->assertSee('Pelanggan');

        $this->get(route('admin.dashboard'))->assertStatus(403);
    }
}
