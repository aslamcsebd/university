<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertOk()->assertDontSee('data-demo-password');
    }

    public function test_demo_accounts_are_available_on_direct_local_requests(): void
    {
        $this->app['env'] = 'local';

        $response = $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])->get('http://127.0.0.1:8000/login');

        $response->assertOk()->assertSeeText('Local demo accounts');
        foreach (config('demo-accounts') as $account) {
            $response->assertSeeText($account['label'])->assertSee('data-demo-email="'.$account['email'].'"', false);
        }
    }

    public function test_demo_accounts_are_hidden_on_remote_and_forwarded_requests(): void
    {
        $this->app['env'] = 'local';

        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])->get('http://localhost/login')
            ->assertOk()->assertDontSee('data-demo-password');

        $this->withServerVariables(['REMOTE_ADDR' => '127.0.0.1'])->get('http://university.example/login')
            ->assertOk()->assertDontSee('data-demo-password');

        $this->withHeaders(['X-Forwarded-For' => '192.0.2.10'])->get('http://localhost/login')
            ->assertOk()->assertDontSee('data-demo-password');
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
