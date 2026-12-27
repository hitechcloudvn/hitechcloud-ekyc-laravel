# HiTechCloud eKYC API cho Laravel

[English](README.md)

Gói tích hợp Laravel cho [SDK PHP HiTechCloud eKYC API](https://github.com/hitechcloudvn/hitechcloud-ekyc-sdk) (`hitechcloud/ekyc-sdk`), xây trên [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core).

Yêu cầu: PHP 8.2+, Laravel 10, 11 hoặc 12 (khuyên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép).

## Cài đặt

Khi gói chưa lên Packagist, thêm repositories vào `composer.json` của ứng dụng:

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

Service provider và facade `HiTechCloudEkyc` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_EKYC_URL` | Địa chỉ API (mặc định `https://ekyc-api.hitechcloud.vn/v1`) |
| `HITECHCLOUD_EKYC_KEY` | Khoá API |
| `HITECHCLOUD_EKYC_SECRET` | Secret ký request |
| `HITECHCLOUD_EKYC_TIMEOUT`, `HITECHCLOUD_EKYC_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

## Sử dụng

```php
use HiTechCloud\Laravel\Ekyc\Facades\Ekyc;

$result = Ekyc::client()->usage->getUsage();
```

Lỗi là lớp con của `HiTechCloud\Ekyc\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Lệnh Artisan

```bash
php artisan hitechcloud:ekyc:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:ekyc:endpoints   # liệt kê 6 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

## Giấy phép

MIT, xem [LICENSE](LICENSE).
