<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud Legal Docs for Laravel: Record who accepted which terms from Laravel registration and checkout"></p>

# HiTechCloud Legal Docs for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud Legal Docs. It registers the PHP client `hitechcloud/legaldocs-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus an API key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-legaldocs-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-legaldocs-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="Laravel pieces around the PHP client: List documents; Record acceptance; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-legaldocs-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-legaldocs-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/legaldocs-laravel)](https://packagist.org/packages/hitechcloud/legaldocs-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/legaldocs-sdk`](https://github.com/hitechcloudvn/hitechcloud-legaldocs-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/legaldocs-laravel) and is discovered automatically by Laravel:

```bash
composer require hitechcloud/legaldocs-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-legaldocs-config
```

The service provider and the `HiTechCloudLegaldocs` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_LEGALDOCS_URL` | API base URL (default `https://legaldocs-public.hitechcloud.vn/v1/open`) |
| `HITECHCLOUD_LEGALDOCS_KEY` | API key |
| `HITECHCLOUD_LEGALDOCS_TIMEOUT`, `HITECHCLOUD_LEGALDOCS_MAX_RETRIES` | Timeout (30 s) and retries (3) |

Other keys in `config/hitechcloud-legaldocs.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Legaldocs\LegaldocsClient;
use HiTechCloud\Laravel\Legaldocs\Facades\Legaldocs;

$result = Legaldocs::client()->documents->listDocuments();

// or inject the client
public function show(LegaldocsClient $client) { return $client->documents->listDocuments(); }
```

Errors are `HiTechCloud\Legaldocs\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `documents` | 1 | Active documents with their current version |
| `acceptances` | 2 | Record that a subject accepted a document version; Acceptance status of one subject for every active document |

Each group is a property of the client, for example `Legaldocs::client()->documents`. `php artisan hitechcloud:legaldocs:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-legaldocs-sdk#readme).

## Artisan

```bash
php artisan hitechcloud:legaldocs:ping        # check configuration and connectivity
php artisan hitechcloud:legaldocs:endpoints   # list the 3 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Legaldocs\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
