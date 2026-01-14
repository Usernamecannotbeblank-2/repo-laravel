<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LoginTest extends TestCase
{
    /**
     * Test da admin korisnik može da se prijavi i bude preusmeren na admin panel
     */
    public function test_admin_can_login_and_is_redirected_to_admin_users(): void
    {
        // Kreiraj admin korisnika
        $admin = User::factory()->create([
            'email' => 'admin@test.com',
            'role' => 'admin',
            'password' => bcrypt('password123'),
        ]);

        // Pokušaj login
        $response = $this->post('/login', [
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        // Proveri da je preusmeren na admin_users rutu
        $response->assertRedirect('/admin/users');
        
        // Proveri da je korisnik ulogovan
        $this->assertAuthenticated();
    }

    /**
     * Test da kupac korisnik može da se prijavi i bude preusmeren na početnu stranicu
     */
    public function test_kupac_can_login_and_is_redirected_to_home(): void
    {
        // Kreiraj kupac korisnika
        $kupac = User::factory()->create([
            'email' => 'kupac@test.com',
            'role' => 'kupac',
            'password' => bcrypt('password123'),
        ]);

        // Pokušaj login
        $response = $this->post('/login', [
            'email' => 'kupac@test.com',
            'password' => 'password123',
        ]);

        // Proveri da je preusmeren na home
        $response->assertRedirect('/');
        
        // Proveri da je korisnik ulogovan
        $this->assertAuthenticated();
    }

    /**
     * Test da vozač korisnik može da se prijavi
     */
    public function test_vozac_can_login(): void
    {
        // Kreiraj vozač korisnika
        $vozac = User::factory()->create([
            'email' => 'vozac@test.com',
            'role' => 'vozac',
            'password' => bcrypt('password123'),
        ]);

        // Pokušaj login
        $response = $this->post('/login', [
            'email' => 'vozac@test.com',
            'password' => 'password123',
        ]);

        // Proveri da je preusmeren na porudzbine_vozaca rutu
        $response->assertRedirect('/porudzbine/vozaca');
    }

    /**
     * Test da login sa pogrešnom lozinkom neće uspeti
     */
    public function test_login_with_invalid_password_fails(): void
    {
        // Kreiraj korisnika
        User::factory()->create([
            'email' => 'test@test.com',
            'password' => bcrypt('password123'),
        ]);

        // Pokušaj login sa pogrešnom lozinkom
        $response = $this->post('/login', [
            'email' => 'test@test.com',
            'password' => 'wrong-password',
        ]);

        // Proveri da nije ulogovan
        $this->assertGuest();
        
        // Proveri da postoji validacijska greška
        $response->assertSessionHasErrors('email');
    }

    /**
     * Test logout
     */
    public function test_user_can_logout(): void
    {
        // Kreiraj i login korisnika
        $user = User::factory()->create();
        $this->actingAs($user);

        // Verificiraj da je ulogovan
        $this->assertAuthenticated();

        // Logout
        $response = $this->post('/logout');

        // Proveri da je odjavljlen
        $this->assertGuest();
        
        // Proveri da je preusmeren na home
        $response->assertRedirect('/');
    }
}
