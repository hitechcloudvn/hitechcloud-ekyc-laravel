<p align="center"><img src="images/banner-en.png" alt="HiTechCloud eKYC API for Laravel"></p>

# HiTechCloud eKYC API for Laravel: showcase

**English** · [Tiếng Việt](SHOWCASE.vi.md) · [Back to README](../../README.md)

Add document reading and face matching to a Laravel sign-up flow.

Download: [PowerPoint](hitechcloud-ekyc-laravel-en.pptx) · [PDF](hitechcloud-ekyc-laravel-en.pdf)

## Less wiring, same client

| Before | With this project |
| --- | --- |
| Uploaded ID photos are reviewed one by one in an admin screen | A job creates the session, uploads the photos and stores the result |
| The PHP client is built by hand in every place that needs it | One singleton, available by injection, facade or container |
| Nobody knows if the settings on the new server are right | hitechcloud:ekyc:ping checks configuration and connection |

## What the package adds to Laravel

<img src="images/features-en.png" alt="Upload images; Read the document; Client from the container; One config file; Typed exceptions; Artisan commands">

## From Composer to the first call

<img src="images/flow-en.png" alt="Install → Configure → Call → Handle errors">

## Packages and files involved

| Part | What it does |
| --- | --- |
| hitechcloud/ekyc-laravel | This package: provider, facade, config file and commands |
| hitechcloud/ekyc-sdk | PHP client with 6 endpoints, installed as a dependency |
| hitechcloud/laravel-core | Shared base for all HiTechCloud Laravel packages |
| config/hitechcloud-ekyc.php | Published configuration, every value can come from .env |
| tests/PackageTest.php | Package tests, run in CI on PHP 8.2 to 8.4 with Laravel 10 to 12 |

## Install and check

1. Require the package with Composer and publish the config file
2. Add the credentials to .env
3. Run the ping command
4. Inject the client where you need it

```bash
composer require hitechcloud/ekyc-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-ekyc-config

# .env
HITECHCLOUD_EKYC_KEY=...
HITECHCLOUD_EKYC_SECRET=...

php artisan hitechcloud:ekyc:ping
php artisan hitechcloud:ekyc:endpoints
```

## Keep in mind

- **Not an electronic authentication service.** It reads and compares only; it is not a service under Decree 69/2024/ND-CP
- **Consent is your duty.** Collect it before you upload; default plan is 30 requests a minute, 100 checks a month
- **Use Laravel 12.** Laravel 10 and 11 are end of life: Composer blocks them for security advisories unless you allow it

## Deck preview

[<img src="images/deck-en.png" alt="Deck preview">](hitechcloud-ekyc-laravel-en.pdf)
