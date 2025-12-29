# Copilot / Agent Instructions for Astro (Laravel)

This file contains concise, actionable guidance to help an AI coding agent be immediately productive in this repository.

## Quick Start (how to run & test) ✅
- Start local dev: `composer run dev` (runs `php artisan serve`, `php artisan queue:listen`, `php artisan pail`, and `npm run dev` via `concurrently`).
- Build frontend assets: `npm run build` (uses Vite).
- Run tests: `composer test` (runs `php artisan test` / Pest). Unit/Feature tests in `tests/Unit` and `tests/Feature`. `tests/Pest.php` config uses `RefreshDatabase` for Feature tests.
- Migrations: `php artisan migrate`. The project also creates a sqlite DB during `post-create-project-cmd` if needed.

## Big-picture architecture 🏗️
- Framework: Laravel 12 (PHP 8.2). Backend follows standard Laravel app structure (controllers, providers, models, services).
- UI: Livewire v3 (server-driven components). UI components are in `app/Livewire/*` organized by domain (e.g., `CustomersManagement`, `InvoiceManagement`, `Settings`, `UserManagement`).
- Volt: Livewire Volt is mounted in `app/Providers/VoltServiceProvider.php` to manage Livewire views (`resource_path('views/livewire')`) and `resource_path('views/pages')`.
- Services: Business logic that interacts with external APIs lives in `app/Services/*` (e.g., `PayPalService.php`). These are plain PHP service classes used by Livewire components and controllers.
- Integrations: PayPal (API/webhooks), Spatie packages (`laravel-permission`, `laravel-database-mail-templates`) are important integration points.

## Key files and patterns to inspect 🔎
- Livewire components: `app/Livewire/*` (eg. `app/Livewire/InvoiceManagement/CreateInvoice.php`)
- PayPal integration: `app/Services/PayPalService.php`, `app/Http/Controllers/PayPalWebhookController.php`, config in `config/services.php` and env vars (`PAYPAL_*`).
- Mail templates: `app/Models/MailTemplate.php` extends `Spatie\MailTemplates` model; templates administered in Livewire (`app/Livewire/MailTemplates/*`).
- Reusable traits:
  - `app/Traits/WithTinyMCE.php` — shows how TinyMCE JS is loaded and integrated with Livewire. Use `{!! $this->tinyMceHelpers() !!}` and add `data-editor` and `data-wire-prop` attributes on the textarea.
  - `app/Traits/WithSweetAlert.php` — simple helper to emit SweetAlert toasts via `$this->js("Swal.fire(...)");`.
- Routes: Livewire routes in `routes/web.php` (components are referenced directly via class name). API webhook route in `routes/api.php`.
- Tests: `tests/Pest.php` and `phpunit.xml` (testing environment uses sqlite in-memory and sets queue/mail/session drivers for faster running).

## Project-specific conventions & tips 🧭
- Livewire v3 idioms: components use `$this->dispatch('eventName')` for browser events; JS code sometimes calls `Livewire.dispatch('deleteConfirmed')`. Use `Livewire\n\Attributes\On` for listeners in v3 where present.
- Pagination: Many Livewire lists use `use Livewire\WithPagination`.
- Service usage: Services are currently used via both DI (e.g., `function saveSubscription(PayPalService $paypal)`) and by instantiating `new PayPalService()`. Prefer DI for testability and consistency.
- PayPal config: see `config/services.php`. Both live and sandbox credentials are expected; webhook verification uses `PAYPAL_SANDBOX_WEBHOOK_ID` / `PAYPAL_LIVE_WEBHOOK_ID`.
- Logging & errors: External API failures are logged before throwing (see `PayPalService::token()`), so follow existing logging style when adding error cases.
- Blade / View organization: Livewire views live under `resources/views/livewire` (Volt mounted path). Page-level views under `resources/views/pages`.

## Common tasks & examples ⚙️
- Add a new Livewire page: create `app/Livewire/<Domain>/NewPage.php` and `resources/views/livewire/<domain>/new-page.blade.php`, then register a route in `routes/web.php` that returns the component class.
- TinyMCE field example (copy from trait comments):
  - In component view: `<textarea id="editor" data-editor="editor" data-wire-prop="content"></textarea>` and include `{!! $this->tinyMceHelpers() !!}` in the component render.
- Adding a PayPal-backed feature: Use `PayPalService` or DI, ensure env vars are set for sandbox when testing, and verify webhooks via `routes/api.php`.

## Tests & CI notes ✅
- `composer test` runs Laravel's test suite (Pest + PHPUnit). `phpunit.xml` sets environment variables to use sqlite in-memory and disables some telemetry (Telescope/Pulse/Nightwatch).
- If you add integration tests that hit external APIs, mock HTTP via `Http::fake()` and test webhook verification logic by sending headers that `PayPalService::verifyWebhook()` expects.

## Safety & boundaries ⚠️
- Do not add or leak secrets (env vars) into the repo. When running local tests that require PayPal, prefer sandbox credentials or use `Http::fake()`.
- Webhook endpoints are live under `routes/api.php`; be cautious when replaying real events.

## What to check / follow-up for clarity 🔍
- Confirm whether the project prefers constructor DI for services vs. manual instantiation (there are mixed usages).
- Verify if there are unstated conventions for Livewire event naming / JS integration that should be standardized across components.

---
If any of the example locations, patterns, or conventions above are unclear or you want them tuned (e.g., stricter rules on DI, testing conventions for webhooks), tell me which area to refine and I’ll update this file. 👇

*Generated by GitHub Copilot guidance script.*
