# HiTechCloud eKYC API for Laravel

[Tiếng Việt](README.vi.md)

Laravel integration for the [HiTechCloud eKYC API PHP SDK](https://github.com/hitechcloudvn/hitechcloud-ekyc-sdk) (`hitechcloud/ekyc-sdk`), built on [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Requirements: PHP 8.2+, Laravel 10, 11 or 12 (Laravel 12 recommended: 10 and 11 are end-of-life and have unpatched security advisories, so Composer blocks them unless you allow it).

## Installation

Until the packages are published on Packagist, add the repositories to your application's `composer.json`:

```json
"repositories": [
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-ekyc-laravel"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-ekyc-sdk"},
    {"type": "vcs", "url": "https://github.com/hitechcloudvn/hitechcloud-laravel-core"}
]
```

```bash
composer require hitechcloud/ekyc-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-ekyc-config
```

The service provider and the `HiTechCloudEkyc` facade are registered automatically.

## Configuration

| Variable | Purpose |
| --- | --- |
| `HITECHCLOUD_EKYC_URL` | API base URL (default `https://ekyc-api.hitechcloud.vn/v1`) |
| `HITECHCLOUD_EKYC_KEY` | API key |
| `HITECHCLOUD_EKYC_SECRET` | API secret (request signing) |
| `HITECHCLOUD_EKYC_TIMEOUT`, `HITECHCLOUD_EKYC_MAX_RETRIES` | Timeout (30 s) and retries (3) |

## Usage

```php
use HiTechCloud\Ekyc\EkycClient;
use HiTechCloud\Laravel\Ekyc\Facades\Ekyc;

$result = Ekyc::client()->usage->getUsage();

// or inject the client
public function show(EkycClient $client) { return $client->usage->getUsage(); }
```

Errors are `HiTechCloud\Ekyc\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Artisan

```bash
php artisan hitechcloud:ekyc:ping        # check configuration and connectivity
php artisan hitechcloud:ekyc:endpoints   # list the 6 endpoints
php artisan hitechcloud:about
```

## Testing

```bash
composer install
vendor/bin/phpunit
```

Bind your own `HiTechCloud\Ekyc\HttpSender` in the container to fake HTTP in your application tests.

## License

MIT, see [LICENSE](LICENSE).
