<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengelolaRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengelola_registration_waits_for_admin_approval(): void
    {
        $response = $this->post(route('register.pengelola.process'), [
            'nama' => 'Pengelola Uji',
            'username' => 'pengelolauji',
            'email' => 'pengelola@example.test',
            'no_whatsapp' => '081234567890',
            'nama_titik_kumpul' => 'Titik Kumpul Uji',
            'lokasi' => 'Majene',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseHas('pengguna', [
            'username' => 'pengelolauji',
            'role' => 'pengelola',
            'status_akun' => 'menunggu_persetujuan',
        ]);
    }

    public function test_pengelola_pending_approval_cannot_login(): void
    {
        Pengguna::create([
            'nama' => 'Pengelola Pending',
            'username' => 'pending',
            'email' => 'pending@example.test',
            'no_whatsapp' => '081234567890',
            'nama_titik_kumpul' => 'Titik Uji',
            'lokasi' => 'Majene',
            'password' => 'password123',
            'role' => 'pengelola',
            'status_akun' => 'menunggu_persetujuan',
        ]);

        $response = $this->post(route('login.process'), [
            'email_or_username' => 'pending',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email_or_username');
        $this->assertGuest();
    }
}
