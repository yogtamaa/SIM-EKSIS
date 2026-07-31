<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_root_redirects_guest_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    public function test_root_redirects_authenticated_user_to_role_dashboard(): void
    {
        $user = User::create([
            'name' => 'Pembina User',
            'email' => 'pembina-root@example.test',
            'password' => bcrypt('password'),
            'role' => 'pembina',
            'must_change_password' => false,
        ]);

        $response = $this->actingAs($user)->get('/');

        $response->assertRedirect(route('dashboard'));
        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertRedirect(route('pembina.dashboard'));
    }
}
