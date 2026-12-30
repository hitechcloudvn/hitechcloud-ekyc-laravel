<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud eKYC API cho Laravel: Thêm bước đọc giấy tờ và so khớp khuôn mặt vào luồng đăng ký Laravel"></p>

# HiTechCloud eKYC API cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud eKYC API. Gói đăng ký client PHP `hitechcloud/ekyc-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng khoá API.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-ekyc-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-ekyc-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Gói thêm gì vào Laravel: Tải ảnh lên; Đọc giấy tờ; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-ekyc-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-ekyc-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/ekyc-laravel)](https://packagist.org/packages/hitechcloud/ekyc-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/ekyc-sdk`](https://github.com/hitechcloudvn/hitechcloud-ekyc-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/ekyc-laravel), Laravel tự nhận (auto-discovery):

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

Các mục khác trong `config/hitechcloud-ekyc.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Ekyc\EkycClient;
use HiTechCloud\Laravel\Ekyc\Facades\Ekyc;

$result = Ekyc::client()->usage->getUsage();

// hoặc inject client
public function show(EkycClient $client) { return $client->usage->getUsage(); }
```

Lỗi là lớp con của `HiTechCloud\Ekyc\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `sessions` | 5 | Tạo phiên xác minh; Tải một ảnh thô cho phiên; Xếp hàng xử lý; Trạng thái phiên |
| `usage` | 1 | Mức dùng tháng này |

Mỗi nhóm là một thuộc tính của client, ví dụ `Ekyc::client()->sessions`. `php artisan hitechcloud:ekyc:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-ekyc-sdk/blob/main/README.vi.md).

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

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Ekyc\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
