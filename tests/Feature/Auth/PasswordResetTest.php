<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_student_reset_email_uses_the_canonical_production_url_and_hides_account_existence(): void
    {
        Notification::fake();
        config(['app.url' => 'https://university.example']);
        $student = User::factory()->create();
        $student->assignRole('student');
        $inactive = User::factory()->create(['is_active' => false]);

        foreach ([$student->email, $inactive->email, 'unknown@example.test'] as $email) {
            $this->from('/forgot-password')->post('http://other.example/forgot-password', ['email' => $email])
                ->assertRedirect()->assertSessionHas('status', 'If an active account uses this email address, you will receive a password reset link.');
        }

        Notification::assertNotSentTo($inactive, ResetPassword::class);
        Notification::assertSentTo($student, ResetPassword::class, function (ResetPassword $notification) use ($student) {
            $this->app['env'] = 'production';
            $this->assertStringStartsWith('https://university.example/reset-password/', $notification->toMail($student)->actionUrl);

            return true;
        });
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
            $response = $this->get('/reset-password/'.$notification->token);

            $response->assertStatus(200);

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            return true;
        });
    }
}
