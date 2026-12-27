# HiTechCloud Legal Docs for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud Legal Docs PHP SDK](https://github.com/hitechcloudvn/hitechcloud-legaldocs-sdk) (`hitechcloud/legaldocs-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-legaldocs-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-legaldocs-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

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

## Usage

```php
use HiTechCloud\Legaldocs\LegaldocsClient;
use HiTechCloud\Laravel\Legaldocs\Facades\Legaldocs;

$result = Legaldocs::client()->documents->listDocuments();

// or inject the client
public function show(LegaldocsClient $client) { return $client->documents->listDocuments(); }
```

Errors are `HiTechCloud\Legaldocs\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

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
