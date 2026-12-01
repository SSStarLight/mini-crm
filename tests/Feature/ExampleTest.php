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

    public function test_homepage_ends_an_active_session_and_redirects_to_login(): void
    {
        $user = (new User())->forceFill([
            'id' => 1,
            'username' => 'admin',
            'role' => 'Admin',
        ]);
        $this->actingAs($user);

        $response = $this->get('/');

        $response->assertRedirectToRoute('login');
        $this->assertGuest();
    }
}
