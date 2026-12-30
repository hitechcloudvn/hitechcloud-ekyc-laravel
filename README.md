<p align="center"><img src="docs/presentation/images/banner-en.png" alt="HiTechCloud eKYC API for Laravel: Add document reading and face matching to a Laravel sign-up flow"></p>

# HiTechCloud eKYC API for Laravel

**English** · [Tiếng Việt](README.vi.md)

Laravel package for HiTechCloud eKYC API. It registers the PHP client `hitechcloud/ekyc-sdk` in the container and adds a config file, a facade and Artisan commands. For Laravel developers who do not want to wire the client by hand. Needs PHP 8.2 or newer and Laravel 10, 11 or 12, plus an API key.

**Showcase**: [features, flow, components](docs/presentation/SHOWCASE.md) · **Overview deck**: [PowerPoint](docs/presentation/hitechcloud-ekyc-laravel-en.pptx), [PDF](docs/presentation/hitechcloud-ekyc-laravel-en.pdf)

<p align="center"><img src="docs/presentation/images/features-en.png" alt="What the package adds to Laravel: Upload images; Read the document; Client from the container; One config file; Typed exceptions; Artisan commands"></p>

## How it works

<p align="center"><img src="docs/presentation/images/flow-en.png" alt="Install → Configure → Call → Handle errors"></p>

## Requirements

[![CI](https://github.com/hitechcloudvn/hitechcloud-ekyc-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-ekyc-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/ekyc-laravel)](https://packagist.org/packages/hitechcloud/ekyc-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 or newer
- Laravel 10, 11 or 12. Use Laravel 12 if you can: versions 10 and 11 are end of life and have unpatched security advisories, so Composer blocks them unless you allow it.
- [`hitechcloud/ekyc-sdk`](https://github.com/hitechcloudvn/hitechcloud-ekyc-sdk) and [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core), both installed by Composer.

## Installation

The package is on [Packagist](https://packagist.org/packages/hitechcloud/ekyc-laravel) and is discovered automatically by Laravel:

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

Other keys in `config/hitechcloud-ekyc.php`: `max_retry_delay` (longest wait before a retry, 30 s) and `headers` (sent with every request).

## Usage

```php
use HiTechCloud\Ekyc\EkycClient;
use HiTechCloud\Laravel\Ekyc\Facades\Ekyc;

$result = Ekyc::client()->usage->getUsage();

// or inject the client
public function show(EkycClient $client) { return $client->usage->getUsage(); }
```

Errors are `HiTechCloud\Ekyc\Exception\ApiError` subclasses (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Available endpoint groups

| Group | Endpoints | Examples |
| --- | --- | --- |
| `sessions` | 5 | Create a verification session; Upload one raw image for the session; Queue the check; Session status with result when verified |
| `usage` | 1 | This month's usage |

Each group is a property of the client, for example `Ekyc::client()->sessions`. `php artisan hitechcloud:ekyc:endpoints` prints every method with its path. Limits and error codes are described in the [SDK README](https://github.com/hitechcloudvn/hitechcloud-ekyc-sdk#readme).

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

## Project documents

[License](LICENSE) · [Security policy](SECURITY.md) · [Contributing](CONTRIBUTING.md) · [Code of conduct](CODE_OF_CONDUCT.md) · [Support](SUPPORT.md) · [Changelog](CHANGELOG.md)
