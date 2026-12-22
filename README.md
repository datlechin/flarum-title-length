# Title Length

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE.md) [![Latest Stable Version](https://img.shields.io/packagist/v/datlechin/flarum-title-length.svg)](https://packagist.org/packages/datlechin/flarum-title-length) [![Total Downloads](https://img.shields.io/packagist/dt/datlechin/flarum-title-length.svg)](https://packagist.org/packages/datlechin/flarum-title-length) [![Sponsor](https://img.shields.io/github/sponsors/datlechin?logo=githubsponsors&label=Sponsor)](https://github.com/sponsors/datlechin)

A [Flarum](https://flarum.org) extension. Set the minimum and maximum length of discussion titles.

![Settings](screenshots/admin.png)

## Features

- Set the minimum and maximum title length, up to 1000 characters.
- Applies when starting and when renaming a discussion.
- Checked in the composer and the rename dialog, and again by the server.

## Installation

Requires Flarum 2.0 and PHP 8.3.

```sh
composer require datlechin/flarum-title-length:"*"
```

## Updating

```sh
composer update datlechin/flarum-title-length:"*"
php flarum migrate
php flarum cache:clear
```

## Settings

| Setting | Default | Description |
| --- | --- | --- |
| Use custom title lengths | On | If off, Flarum's default of 3 to 80 characters is used. |
| Minimum length | 3 | From 1 to 1000. |
| Maximum length | 80 | From 1 to 1000. Must not be less than the minimum. |

## Sponsors

If this extension is useful to you, you can sponsor the work via [GitHub Sponsors](https://github.com/sponsors/datlechin) or [Buy Me a Coffee](https://buymeacoffee.com/ngoquocdat).

## Links

- [Packagist](https://packagist.org/packages/datlechin/flarum-title-length)
- [GitHub](https://github.com/datlechin/flarum-title-length)
- [Discuss](https://discuss.flarum.org/d/29924)
