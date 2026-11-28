<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_guests_see_the_university_homepage_and_staff_login_link(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('university')
            ->assertSee('Explore Programmes')
            ->assertSee(route('login'));
    }

    public function test_signed_in_users_see_the_university_homepage_and_dashboard_link(): void
    {
        $user = User::factory()->make(['is_active' => true]);

        $this->actingAs($user)->get('/')
            ->assertOk()
            ->assertViewIs('university')
            ->assertSee(route('dashboard'))
            ->assertDontSee(route('login'));
    }

    public function test_the_original_university_url_redirects_to_the_homepage(): void
    {
        $this->get('/university')->assertRedirect(route('university'));
    }
}
