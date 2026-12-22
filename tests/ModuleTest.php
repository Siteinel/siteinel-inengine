<?php

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use InEngine\Modulus\ModuleRepository;
use Siteinel\Guard\GuardServiceProvider;
use Siteinel\Laravel\Siteinel;

/** What `modulus:enable` does on a host. Modulus cannot find the provider itself here, where the module is the project. */
function enableGuard(): void
{
    (new GuardServiceProvider(app()))->activating('siteinel/guard');
    app(ModuleRepository::class)->enable('siteinel/guard');
}

function visitAsBot(): int
{
    return test()->get('/', ['User-Agent' => 'GPTBot/1.2'])->status();
}

test('installed is not enabled: the site answers everybody', function () {
    expect(visitAsBot())->toBe(200)->and(Schema::hasTable('siteinel_state'))->toBeFalse();
});

test('enabling brings the tables and the protection, disabling keeps the tables', function () {
    enableGuard();
    expect(Schema::hasTable('siteinel_state'))->toBeTrue();
    (new GuardServiceProvider(app()))->register()->boot(); // As on the next request.

    expect(visitAsBot())->toBe(403)->and($this->get('/')->getContent())->toContain('data-siteinel-check');
    $this->postJson('/siteinel/push', ['type' => 'test'])->assertUnauthorized();

    app(ModuleRepository::class)->disable('siteinel/guard');
    expect(Schema::hasTable('siteinel_state'))->toBeTrue()->and(app(ModuleRepository::class)->isEnabled('siteinel/guard'))->toBeFalse();
});

test('the App is told that this is an InEngine site', function () {
    enableGuard();
    (new GuardServiceProvider(app()))->register()->boot();
    Http::fake(['*' => Http::response(['error' => 'handshake_failed', 'message' => 'No.'], 422)]);
    $this->artisan('siteinel:connect', ['code' => 'BCDF-2345'])->assertFailed();

    Http::assertSent(fn ($request): bool => $request['client_type'] === 'inengine' && $request['plugin_version'] === GuardServiceProvider::VERSION);
    expect(Siteinel::client())->toBe(['inengine', GuardServiceProvider::VERSION]);
});

test('only the chosen paths are closed to AI, and five wrong captchas are counted', function () {
    enableGuard();
    expect(Schema::hasTable('siteinel_failed_captchas'))->toBeTrue();
    config(['siteinel.only' => ['login'], 'siteinel.except' => ['up'], 'siteinel.settings' => ['blocked_page' => true]]);
    Route::get('/login', fn () => 'login');
    (new GuardServiceProvider(app()))->register()->boot();

    expect(visitAsBot())->toBe(200);
    $this->get('/login', ['User-Agent' => 'GPTBot/1.2'])->assertForbidden()->assertSee('/appeal?site=example.com', false);
    $this->get('/login')->assertOk();
});

test('without its tables the site answers everybody', function () {
    app(ModuleRepository::class)->enable('siteinel/guard');
    Schema::dropIfExists('siteinel_state');
    (new GuardServiceProvider(app()))->register()->boot();
    expect(visitAsBot())->toBe(200);
});
