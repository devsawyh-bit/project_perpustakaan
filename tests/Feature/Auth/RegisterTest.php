<?php

namespace Tests\Feature\Auth;

use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_can_be_rendered_and_linked_from_login(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Daftar Gratis')
            ->assertSee(route('register'));

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Daftar Akun Anggota')
            ->assertSee('Nama Lengkap')
            ->assertSee('Alamat Surel')
            ->assertSee('Nomor Telepon')
            ->assertSee('Alamat Lengkap')
            ->assertSee('Daftar Sekarang');
    }

    public function test_register_validation_messages_are_in_indonesian(): void
    {
        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => '',
            'email' => 'tidak-valid',
            'phone' => '',
            'address' => '',
            'password' => '123',
            'password_confirmation' => '456',
        ]);

        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'name' => 'Nama lengkap wajib diisi.',
                'email' => 'Format alamat surel tidak valid.',
                'phone' => 'Nomor telepon wajib diisi.',
                'address' => 'Alamat lengkap wajib diisi.',
                'password',
            ]);
    }

    public function test_guest_can_register_as_anggota_and_receives_active_member_card(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Siti Rahma',
            'email' => 'Siti.Rahma@Example.ID',
            'phone' => '081298765432',
            'address' => 'Jl. Merdeka No. 10, Bandung',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
            'role_id' => 1,
        ]);

        $response->assertRedirect(route('member.dashboard'))
            ->assertSessionHas('status');

        $user = User::query()->where('email', 'siti.rahma@example.id')->first();

        $this->assertNotNull($user);
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->is_active);
        $this->assertFalse($user->must_change_password);
        $this->assertSame(Role::ANGGOTA, $user->role->slug);

        $member = $user->member;
        $this->assertNotNull($member);
        $this->assertSame(Member::STATUS_ACTIVE, $member->status);
        $this->assertSame('081298765432', $member->phone);
        $this->assertSame('Jl. Merdeka No. 10, Bandung', $member->address);
        $this->assertStringStartsWith('ANG-', $member->member_code);

        $this->get(route('member.dashboard'))
            ->assertOk()
            ->assertSee($member->member_code);
    }

    public function test_duplicate_email_cannot_register_again(): void
    {
        User::factory()->anggota()->create([
            'email' => 'terdaftar@perpustakaan.id',
        ]);

        $response = $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'TERDAFTAR@perpustakaan.id',
            'phone' => '08123456789',
            'address' => 'Jl. Contoh No. 2',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $this->assertGuest();
        $response->assertRedirect(route('register'))
            ->assertSessionHasErrors([
                'email' => 'Alamat surel sudah terdaftar. Silakan gunakan surel lain atau masuk.',
            ]);
    }

    public function test_authenticated_user_visiting_register_is_redirected_to_dashboard(): void
    {
        $anggota = User::factory()->anggota()->create();

        $this->actingAs($anggota)
            ->get(route('register'))
            ->assertRedirect(route('member.dashboard'));
    }

    public function test_seeder_creates_member_profile_for_demo_anggota(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('members', [
            'member_code' => 'ANG-DEMO-0001',
            'status' => Member::STATUS_ACTIVE,
        ]);
    }
}
