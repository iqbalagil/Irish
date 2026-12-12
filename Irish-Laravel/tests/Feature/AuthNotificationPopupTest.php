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

    public function test_login_error_is_shown_in_the_popup(): void
    {
        $response = $this->withSession([
            'error' => 'Login gagal. Email atau kata sandi tidak sesuai.',
        ])->get('/login');

        $response->assertOk()
            ->assertSee('data-type="error"', false)
            ->assertSee('data-message="Login gagal. Email atau kata sandi tidak sesuai."', false)
            ->assertDontSee('class="auth-message', false);
    }

    public function test_registration_success_is_shown_in_the_popup(): void
    {
        $response = $this->get('/login?registered=1');

        $response->assertOk()
            ->assertSee('data-type="success"', false)
            ->assertSee('data-message="Pendaftaran berhasil! Silakan masuk."', false);
    }

    public function test_register_validation_error_is_shown_in_the_popup(): void
    {
        $response = $this->followingRedirects()
            ->from('/register')
            ->post('/register', [
                'nama' => '',
                'email' => '',
                'password' => '',
                'password2' => '',
            ]);

        $response->assertOk()
            ->assertSee('data-type="error"', false)
            ->assertSee('data-message="Semua kolom wajib diisi."', false)
            ->assertDontSee('class="auth-message', false);
    }

    public function test_no_status_leaves_the_popup_empty(): void
    {
        $response = $this->get('/register');

        $response->assertOk()
            ->assertSee('data-message=""', false);
    }

    public function test_message_is_escaped(): void
    {
        $response = $this->withSession([
            'error' => '<script>alert(1)</script>',
        ])->get('/login');

        $response->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_auth_dialog_css_uses_global_tokens(): void
    {
        $css = file_get_contents(resource_path('../public/css/auth.css'));

        $this->assertStringContainsString('.auth-dialog', $css);
        $this->assertStringContainsString('var(--radius-lg)', $css);
        $this->assertStringContainsString('var(--shadow-md)', $css);
        $this->assertStringContainsString('var(--line)', $css);
        $this->assertStringNotContainsString('.auth-toast', $css);
    }
}
