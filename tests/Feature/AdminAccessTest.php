<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_login_with_correct_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@email.com',
            'password' => bcrypt('12345'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@email.com',
            'password' => '12345',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'guest']);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_can_create_photo(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->post('/admin/photos', [
                'title' => 'Test Photo',
                'description' => 'Test Description',
                'category' => 'wedding',
            ])
            ->assertRedirect('/admin/photos');
    }

    public function test_guest_cannot_delete_photo(): void
    {
        $guest = User::factory()->create(['role' => 'guest']);

        $this->actingAs($guest)
            ->delete('/admin/photos/1')
            ->assertForbidden();
    }
}