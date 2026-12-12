<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthNotificationPopupTest extends TestCase
{
    public function test_auth_layout_renders_one_notification_dialog(): void
    {
        $response = $this->get('/login');

        $response->assertOk()
            ->assertSee('id="auth-notification-dialog"', false)
            ->assertSee('data-auth-dialog-close', false)
            ->assertDontSee('class="auth-message', false);
    }

    public function test_dialog_script_opens_only_when_a_message_exists(): void
    {
        $response = $this->get('/login');

        $response->assertOk()
            ->assertSee('showModal()', false)
            ->assertSee('data-message', false);
    }
}
