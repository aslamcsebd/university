<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class SweetAlertTest extends TestCase
{
    public function test_component_can_render_without_shared_validation_errors(): void
    {
        $this->assertSame([], $this->messages(Blade::render('<x-sweet-alert />')));
    }

    public function test_shared_alerts_are_rendered_once_and_escape_message_content(): void
    {
        $message = 'Saved "student" <script>alert(1)</script> & details.';
        session()->flash('success', $message);
        session()->flash('warning', 'Please check the selected batch.');

        $html = Blade::render('<x-sweet-alert :errors="$errors" /><x-sweet-alert :errors="$errors" />', ['errors' => new ViewErrorBag]);

        $this->assertSame(1, substr_count($html, 'x-data="sweetAlert"'));
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertSame([
            ['icon' => 'success', 'text' => $message],
            ['icon' => 'warning', 'text' => 'Please check the selected batch.'],
        ], $this->messages($html));
    }

    public function test_named_validation_bags_and_profile_status_use_shared_alerts(): void
    {
        session()->flash('status', 'password-updated');
        $errors = (new ViewErrorBag)
            ->put('default', new MessageBag(['email' => 'The email field is required.']))
            ->put('updatePassword', new MessageBag(['password' => 'The password is too short.']));

        $html = Blade::render('<x-sweet-alert :errors="$errors" />', ['errors' => $errors]);

        $this->assertSame([
            ['icon' => 'success', 'text' => 'Password updated successfully.'],
            ['icon' => 'error', 'title' => 'Please check your input', 'text' => "The email field is required.\nThe password is too short."],
        ], $this->messages($html));
    }

    private function messages(string $html): array
    {
        preg_match('/data-alerts="([^"]*)"/', $html, $matches);

        return json_decode(html_entity_decode($matches[1], ENT_QUOTES), true, flags: JSON_THROW_ON_ERROR);
    }
}
