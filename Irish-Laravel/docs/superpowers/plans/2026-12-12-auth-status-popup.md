# Auth Status Notification Popup Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Replace inline login/register status text with one accessible `<dialog>` popup styled from the global CSS design system.

**Architecture:** The shared auth layout renders a single `<dialog id="auth-notification-dialog">` and a small inline script. Blade computes the message and its type (error/success) from the same conditions the views use today and writes them onto the dialog as `data-message` / `data-type`. The script calls `showModal()` on load when a message exists; OK, backdrop click, and Esc dismiss it. The two auth views lose their inline message blocks, and `auth.css` gains token-based dialog styles.

**Tech Stack:** Laravel 12 Blade, PHP 8.4, plain JS, CSS custom properties, PHPUnit 12.5 (no Pest).

**Spec:** `docs/superpowers/specs/2026-12-12-auth-status-popup-design.md`

## Global Constraints

- Style only with tokens from `public/css/style.css`: `--red`, `--ink`, `--line`, `--radius-lg`, `--shadow-md`, `--font-head`, `--white`; use `.btn` / `.btn-primary` for the dismiss button.
- Auth pages must not depend on `public/css/home.css`.
- Keep the existing Indonesian status strings verbatim from `AuthController.php` and the current Blade views.
- Do not change server-side validation or the `?registered=1` redirect.
- Tests use PHPUnit + `Tests\TestCase`; `tests/` does not exist yet and must be created.
- Every user-supplied string rendered into the dialog must go through Blade's `{{ }}` escaping.

## Review Focus

- Login failure with a wrong password → popup shows `Login gagal. Email atau kata sandi tidak sesuai.` with error semantics. Test in Task 2.
- Successful registration via `?registered=1` → popup shows `Pendaftaran berhasil! Silakan masuk.` with success semantics. Test in Task 2.
- Register validation failure → first validation message appears in the popup, and no inline `.auth-message` element remains. Test in Task 2.
- No status present → popup stays closed (`data-message=""`), so the page loads clean. Test in Task 2.
- Esc / OK / backdrop dismissal and message escaping → dialog closes and message text is escaped, not raw HTML. Covered by Task 1 (script assertions in the rendered markup) and Task 2 (escaping assertion).

---

### Task 1: Shared popup component in the auth layout

**Files:**
- Modify: `resources/views/layouts/auth.blade.php`
- Create: `tests/TestCase.php`
- Test: `tests/Feature/AuthNotificationPopupTest.php`

**Interfaces:**
- Consumes: nothing (first task).
- Produces: `<dialog id="auth-notification-dialog" class="auth-dialog" data-message="…" data-type="error|success">` with a `[data-auth-dialog-message]` text node and a `[data-auth-dialog-close]` button; an inline script that opens the dialog on load and binds close handlers.

- [ ] **Step 1: Create the PHPUnit base test case**

`tests/TestCase.php` must define `Tests\TestCase extends Illuminate\Foundation\Testing\TestCase` with `createApplication()` loading `bootstrap/app.php` (standard Laravel 12 skeleton).

- [ ] **Step 2: Write the failing feature test**

In `tests/Feature/AuthNotificationPopupTest.php`, add:
- `test_auth_layout_renders_one_notification_dialog()`: `get('/login')`; assert status 200; `assertSee('id="auth-notification-dialog"', false)`; `assertSee('data-auth-dialog-close', false)`; `assertDontSee('class="auth-message', false)`.
- `test_dialog_script_opens_only_when_a_message_exists()`: `get('/login')`; assert the rendered response contains `showModal()` and `data-message` (literal strings, escaping disabled).

- [ ] **Step 3: Run the tests to verify they fail**

Run: `php artisan test --filter=AuthNotificationPopupTest`
Expected: FAIL — `#auth-notification-dialog` not present / tests directory missing.

- [ ] **Step 4: Add the dialog markup and trigger script to `layouts/auth.blade.php`**

After `</main>`, add the `<dialog>` with heading `Informasi`, a close `&times;` button marked `data-auth-dialog-close`, and a message paragraph marked `data-auth-dialog-message` plus a `.btn.btn-primary` OK button marked `data-auth-dialog-close`. Expose the computed status on the dialog using the conditions currently in the two auth views:
- type `error` when `session('error')` or `$errors->any()`, message = `session('error')` else `$errors->first()`;
- type `success` when `request()->has('registered')` on the login route, message = `Pendaftaran berhasil! Silakan masuk.`;
- empty string when none apply.
Use `{{ }}` for every message value. Before `</body>`, add an inline script that: reads the dialog, returns early if `data-message` is empty, sets the message element's `textContent`, calls `showModal()`, and closes on `data-auth-dialog-close` clicks, backdrop clicks (`event.target === dialog`), and `cancel` (Esc).

- [ ] **Step 5: Run the tests to verify they pass**

Run: `php artisan test --filter=AuthNotificationPopupTest`
Expected: PASS (2 tests).

- [ ] **Step 6: Commit**

```bash
git add tests/TestCase.php tests/Feature/AuthNotificationPopupTest.php resources/views/layouts/auth.blade.php
git commit -m "feat: add shared auth notification dialog"
```

### Task 2: Wire auth statuses into the popup and remove inline messages

**Files:**
- Modify: `resources/views/auth/login.blade.php`
- Modify: `resources/views/auth/register.blade.php`
- Test: `tests/Feature/AuthNotificationPopupTest.php`

**Interfaces:**
- Consumes: the dialog contract from Task 1 — the layout itself derives message/type from session, `$errors`, and `?registered`, so the views no longer need to render either.
- Produces: auth views with no `@if` message blocks and no `id="login-message"` / `id="register-message"` elements.

- [ ] **Step 1: Extend the failing tests for each status**

Add to `tests/Feature/AuthNotificationPopupTest.php`:
- `test_login_error_is_shown_in_the_popup()`: `withSession(['error' => 'Login gagal. Email atau kata sandi tidak sesuai.'])->get('/login')`; assert `data-type="error"` and the escaped message.
- `test_registration_success_is_shown_in_the_popup()`: `get('/login?registered=1')`; assert `data-type="success"` and `Pendaftaran berhasil! Silakan masuk.`.
- `test_register_validation_error_is_shown_in_the_popup()`: `from('/register')->post('/register', ['nama' => '', 'email' => '', 'password' => '', 'password2' => ''])`; follow redirect, assert `data-type="error"` and `Semua kolom wajib diisi.`.
- `test_no_status_leaves_the_popup_empty()`: `get('/register')`; assert `data-message=""`.
- `test_message_is_escaped()`: `withSession(['error' => '<script>alert(1)</script>'])->get('/login')`; assert `assertDontSee('<script>alert(1)</script>', false)`.

- [ ] **Step 2: Run the tests to verify they fail**

Run: `php artisan test --filter=AuthNotificationPopupTest`
Expected: FAIL — `data-type` / `data-message` not derived yet.

- [ ] **Step 3: Remove inline message blocks from both auth views**

Delete the entire `@if … @endif` / `@elseif` / `@endif` message block in `login.blade.php` and the `@if ($errors->any()) … @endif` block in `register.blade.php`. Leave form fields and submit buttons untouched. The layout from Task 1 owns all status rendering.

- [ ] **Step 4: Run the tests to verify they pass**

Run: `php artisan test --filter=AuthNotificationPopupTest`
Expected: PASS (7 tests).

- [ ] **Step 5: Commit**

```bash
git add resources/views/auth/login.blade.php resources/views/auth/register.blade.php tests/Feature/AuthNotificationPopupTest.php
git commit -m "feat: route auth statuses through notification popup"
```

### Task 3: Style the popup from the global design tokens

**Files:**
- Modify: `public/css/auth.css`
- Test: `tests/Feature/AuthNotificationPopupTest.php`

**Interfaces:**
- Consumes: `.auth-dialog`, `[data-auth-dialog-message]`, `[data-auth-dialog-close]` from Task 1.
- Produces: final token-based styling; no dead `.auth-message` / `.auth-toast` rules.

- [ ] **Step 1: Add a source-level assertion for the token-based styles**

Add `test_auth_dialog_css_uses_global_tokens()`: read `public/css/auth.css`; assert it contains `.auth-dialog`, `var(--radius-lg)`, `var(--shadow-md)`, `var(--line)`, and does not contain `.auth-toast`.

- [ ] **Step 2: Run the test to verify it fails**

Run: `php artisan test --filter=AuthNotificationPopupTest`
Expected: FAIL — `.auth-dialog` not in CSS yet.

- [ ] **Step 3: Replace the dead message styles in `auth.css`**

Replace the trailing indented `.auth-message`, `.auth-message.error`, `.auth-message.success`, `.auth-toast` rules with `.auth-dialog` rules that use only global tokens:
- dialog: `width: min(92vw, 420px); padding: 28px; border: 1px solid var(--line); border-radius: var(--radius-lg); box-shadow: var(--shadow-md); color: var(--ink); font-family: var(--font-body);` and `text-align: left`.
- `::backdrop`: translucent dark overlay.
- heading: Poppins, ~20px, `color: var(--red)`.
- message: ~14px, `margin: 14px 0 24px`, `line-height: 1.6`.
- `[data-type="error"] [data-auth-dialog-message]` in red; `[data-type="success"] …` in a green consistent with the app's existing success color.
- OK button uses the existing `.btn .btn-primary` classes (no new button styling needed); close `×` is a plain unstyled button with `font-size: 26px; cursor: pointer;`.
- Small-screen rule keeps the dialog within the viewport.

- [ ] **Step 4: Run the tests to verify they pass**

Run: `php artisan test --filter=AuthNotificationPopupTest`
Expected: PASS (8 tests).

- [ ] **Step 5: Verify rendered markup**

Run: `php artisan view:cache && php artisan view:clear`
Expected: no Blade compile errors.

- [ ] **Step 6: Commit**

```bash
git add public/css/auth.css tests/Feature/AuthNotificationPopupTest.php
git commit -m "style: theme auth notification dialog with global tokens"
```
