# Siteinel for InEngine (beta)

> **Not released yet.** The code comes with the first release, and the commands below work from then on.

[![Tests](https://github.com/Siteinel/siteinel-inengine/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/Siteinel/siteinel-inengine/actions/workflows/tests.yml)
[![Release](https://img.shields.io/github/v/release/Siteinel/siteinel-inengine?include_prereleases)](https://github.com/Siteinel/siteinel-inengine/releases)
[![License: GPL v2 or later](https://img.shields.io/badge/license-GPL--2.0--or--later-blue.svg)](LICENSE.txt)

Keeps AI bots out of an InEngine site. This module switches [siteinel/laravel](https://github.com/Siteinel/siteinel-laravel) on and off with Modulus; its README explains the checks, the settings and the commands.

## Install

```bash
composer require siteinel/guard:^0.1@beta siteinel/laravel:^0.1@beta
php artisan modulus:enable siteinel/guard
php artisan siteinel:status
```

Installing protects nothing yet. Enabling creates the tables and starts the checks; disabling stops them and keeps the tables, settings and account. Connect the site with `php artisan siteinel:connect BCDF-2345`.

To protect only a part of the site, such as the sign-in, the checkout and the account pages, set `only` in `config/siteinel.php`. Everything else stays open to AI:

```php
return [
    'only' => ['login', 'checkout*', 'account*'],
    'except' => ['up'], // without "login", which is in it by default
];
```

Enable the module after the config is in place, and cache config and routes again afterwards.

For a settings screen, add [`siteinel/guard-ui`](https://github.com/Siteinel/siteinel-inengine-ui).

## Support

- Help with your site or account: [help@siteinel.app](mailto:help@siteinel.app)
- A bug or an idea: [open an issue](https://github.com/Siteinel/siteinel-inengine/issues). Leave out IP addresses, keys and setup codes.
- **A security problem, or a way past the protection:** please [report it privately](https://github.com/Siteinel/siteinel-inengine/security/advisories/new), or write to [help@siteinel.app](mailto:help@siteinel.app) with "Security" in the subject.

## Contribute

Make a `bug/…` or `feature/…` branch from **`dev`** in your fork, and open a pull request into `dev`. Setup and rules: [CONTRIBUTING.md](.github/CONTRIBUTING.md).

## License

[GPL-2.0-or-later](LICENSE.txt). A service by [Excellent InGenuity LLC](https://excellentingenuity.com).
