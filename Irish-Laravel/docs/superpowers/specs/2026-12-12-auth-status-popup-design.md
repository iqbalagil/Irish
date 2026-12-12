# Auth Status Notification Popup — Design

Date: 2026-12-12

## Intent
Login/register status messages (login failure, validation errors, successful
registration) currently render as inline `<p class="auth-message">` text inside
the forms. Replace them with a single popup triggered on page load, styled from
the global design system in `public/css/style.css`.

## Goals
- All auth statuses appear in one consistent popup on both login and register.
- Popup uses global tokens (`--red`, `--ink`, `--line`, `--radius-lg`,
  `--shadow-md`, `--font-head`, `.btn`) — no hardcoded one-off colors.
- Accessible: real `<dialog>`, dismiss via OK button, backdrop click, or Esc.
- Keep server-side validation and redirect-based flash behavior unchanged.

## Non-goals / anti-goals
- No client-side validation rewrite; Laravel remains the source of truth.
- No revival of the old `.auth-toast` (bottom toast, hardcoded `#333`).
- No restyling of the overall login/register page layout.

## Constraints
- Laravel 12 app with Blade views; status arrives via session flash, the
  `$errors` bag, or the `?registered=1` query flag.
- Existing popup convention in the app is `<dialog class="shop-dialog">` in
  `public/css/home.css`; this new popup should follow that pattern but live in
  `auth.css` so auth pages don't need `home.css`.

## Approaches considered
- **A (chosen):** One server-rendered `<dialog>` in `layouts/auth.blade.php`;
  Blade sets the message and type (error/success); a small script calls
  `showModal()` on load. Removes the inline messages. Mirrors the existing
  dialog pattern, works with flash/redirects, accessible, minimal code.
- **B (rejected):** Floating `.auth-toast` — not a popup; ignores global design.
- **C (rejected):** Client-side validation rewrite — unnecessary in a
  server-validated Laravel app.

## How it will be built
1. In `layouts/auth.blade.php`, add the dialog directly after `</main>`:
   `<dialog id="auth-notification-dialog" class="auth-dialog">`. No stack is
   needed because the dialog is shared by both auth pages.
2. The dialog contains a heading (Poppins, red accent), a message element with
   `role="alert"`/`role="status"`, and a `.btn .btn-primary` OK button.
3. Blade determines the message/type using the exact conditions currently used
   in `auth/login.blade.php` and `auth/register.blade.php`, placing them in
   `data-message` and `data-type` attributes on the dialog.
4. A small inline script in the auth layout opens the dialog with
   `showModal()` when `data-message` is non-empty; OK/backdrop/Esc close it.
   Backdrop click closes by comparing click target to the dialog element.
5. In `public/css/auth.css`, add `.auth-dialog` styles using global tokens:
   `width: min(92vw, 420px)`, `border-radius: var(--radius-lg)`,
   `box-shadow: var(--shadow-md)`, `border: 1px solid var(--line)`,
   Poppins heading, `.btn` for the dismiss button, error/success text colors.
   Remove the dead `.auth-message` / `.auth-toast` rules.
6. Remove the inline `@if` message blocks from both auth views.

## Left to the builder
- Exact display strings and wording — reuse the existing Indonesian strings
  verbatim from the current views/controller.
- Whether to keep `aria-live` on the message element — recommended: use
  `role="alert"` for errors and `role="status"` for success.
