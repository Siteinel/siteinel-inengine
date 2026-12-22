# Changelog

## 0.1.1-beta.1

- The install command in the README names Modulus. Without it, Composer refused the command in a project that did not have Modulus yet.

## 0.1.0-beta.3

- First public release, licensed under GPL-2.0-or-later.

## 0.1.0-beta.2

- Needs siteinel/laravel 0.1.0-beta.3: the block after five wrong captchas, the page for blocked visitors, and `only` to protect some paths. Also blocking countries, user agents that always get a captcha, numbers of all visits, and serving llms.txt and the catalog of an MCP server.
- A site that is checked may also run without its tables: visitors then get the pages.

Run `php artisan migrate` after the update.

## 0.1.0-beta.1

First beta: the checks of siteinel/laravel as a Modulus module.
