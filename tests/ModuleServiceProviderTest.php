<?php

/**
 * Coverage for the Modulus handshake implemented by {@see GuardServiceProvider}.
 */

use InEngine\Modulus\ModuleServiceProvider;
use Siteinel\Guard\GuardServiceProvider;

it('extends the Modulus module service provider handshake', function () {
    expect(is_subclass_of(GuardServiceProvider::class, ModuleServiceProvider::class))
        ->toBeTrue();
});

it('declares the composer package name for Modulus registration', function () {
    $provider = app()->getProvider(GuardServiceProvider::class);
    $method = new ReflectionMethod($provider, 'modulusPackageName');

    expect($method->invoke($provider))->toBe('siteinel/guard');
});
