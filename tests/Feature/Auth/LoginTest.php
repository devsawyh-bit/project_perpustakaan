<?php

namespace Tests\Feature\Auth;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk()
            ->assertSee('Masuk ke Akun')
            ->assertSee('Alamat Surel')
            ->assertSee('Kata Sandi')
            ->assertSee('Ingat perangkat ini selama 30 hari')
            ->assertDontSee('Gagal Masuk');
    }

    public function test_login_validation_messages_are_in_indonesian(): void
    {
        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'bukan-email',
            'password' => '',
        ]);

        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Format alamat surel tidak valid.',
                'password' => 'Kata sandi wajib diisi.',
            ]);
    }

    public function test_admin_is_redirected_to_panel_dashboard_after_login(): void
    {
        $admin = User::factory()->admin()->create([
            'password' => Hash::make('rahasia123'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'rahasia123',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect(route('panel.dashboard'));
    }

    public function test_petugas_is_redirected_to_panel_dashboard_after_login(): void
    {
        $petugas = User::factory()->petugas()->create([
            'password' => Hash::make('rahasia123'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $petugas->email,
            'password' => 'rahasia123',
        ]);

        $this->assertAuthenticatedAs($petugas);
        $response->assertRedirect(route('panel.dashboard'));
    }

    public function test_anggota_is_redirected_to_member_dashboard_after_login(): void
    {
        $anggota = User::factory()->anggota()->create([
            'password' => Hash::make('rahasia123'),
        ]);

        $response = $this->post(route('login.store'), [
            'email' => $anggota->email,
            'password' => 'rahasia123',
        ]);

        $this->assertAuthenticatedAs($anggota);
        $response->assertRedirect(route('member.dashboard'));
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->anggota()->create([
            'password' => Hash::make('rahasia123'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'salah-password',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->anggota()->inactive()->create([
            'password' => Hash::make('rahasia123'),
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'rahasia123',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Akun Anda sedang dinonaktifkan. Silakan hubungi petugas perpustakaan.',
            ]);
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        $user = User::factory()->anggota()->create([
            'password' => Hash::make('rahasia123'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post(route('login.store'), [
                'email' => $user->email,
                'password' => 'salah-terus',
            ]);
        }

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'rahasia123',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            session('errors')->first('email')
        );
    }

    public function test_user_with_temporary_password_must_change_password_before_accessing_dashboard(): void
    {
        $anggota = User::factory()->anggota()->mustChangePassword()->create([
            'password' => Hash::make('sementara123'),
        ]);

        $loginResponse = $this->post(route('login.store'), [
            'email' => $anggota->email,
            'password' => 'sementara123',
        ]);

        $loginResponse->assertRedirect(route('password.force.edit'));

        $this->get(route('member.dashboard'))
            ->assertRedirect(route('password.force.edit'));

        $updateResponse = $this->put(route('password.force.update'), [
            'current_password' => 'sementara123',
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ]);

        $updateResponse->assertRedirect(route('member.dashboard'));
        $this->assertFalse($anggota->fresh()->must_change_password);
    }

    public function test_guest_is_redirected_to_login_and_anggota_gets_403_on_panel(): void
    {
        $this->get(route('panel.dashboard'))
            ->assertRedirect(route('login'));

        $this->get(route('member.dashboard'))
            ->assertRedirect(route('login'));

        $anggota = User::factory()->anggota()->create();

        $this->actingAs($anggota)
            ->get(route('panel.dashboard'))
            ->assertForbidden();
    }

    public function test_authenticated_user_visiting_login_is_redirected_to_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('login'))
            ->assertRedirect(route('panel.dashboard'));
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->anggota()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $this->assertGuest();
        $response->assertRedirect(route('login'))
            ->assertSessionHas('status');
    }

    public function test_database_seeder_creates_roles_and_demo_users(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('roles', 3);
        $this->assertDatabaseHas('roles', ['slug' => Role::ADMIN]);
        $this->assertDatabaseHas('roles', ['slug' => Role::PETUGAS]);
        $this->assertDatabaseHas('roles', ['slug' => Role::ANGGOTA]);

        $this->assertDatabaseHas('users', ['email' => 'admin@perpustakaan.id', 'is_active' => true]);
        $this->assertDatabaseHas('users', ['email' => 'petugas@perpustakaan.id', 'is_active' => true]);
        $this->assertDatabaseHas('users', ['email' => 'anggota@perpustakaan.id', 'is_active' => true]);
    }
}
