<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_homepage_redirects_guests_to_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirectToRoute('login');
    }

    public function test_homepage_redirects_an_active_admin_to_the_admin_portal(): void
    {
        $user = (new User)->forceFill([
            'id' => 1,
            'username' => 'admin',
            'role' => 'Admin',
        ]);
        $this->actingAs($user);

        $response = $this->get('/');

        $response->assertRedirectToRoute('admin.dashboard');
        $this->assertAuthenticatedAs($user);
    }
}
