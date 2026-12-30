<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud eKYC API cho Laravel"></p>

# Showcase: HiTechCloud eKYC API cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Thêm bước đọc giấy tờ và so khớp khuôn mặt vào luồng đăng ký Laravel.

Tải về: [PowerPoint](hitechcloud-ekyc-laravel-vi.pptx) · [PDF](hitechcloud-ekyc-laravel-vi.pdf)

## Bớt nối dây, vẫn client đó

| Trước đây | Với dự án này |
| --- | --- |
| Ảnh giấy tờ được duyệt từng tấm trong trang quản trị | Job tạo phiên, tải ảnh lên và lưu kết quả |
| Nơi nào cần là lại tự khởi tạo client PHP | Một singleton dùng qua dependency injection, facade hoặc container |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:ekyc:ping kiểm tra cấu hình và kết nối |

## Gói thêm gì vào Laravel

<img src="images/features-vi.png" alt="Tải ảnh lên; Đọc giấy tờ; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Từ Composer đến lời gọi đầu tiên

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Các gói và tệp liên quan

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/ekyc-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/ekyc-sdk | Client PHP với 6 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-ekyc.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Cài đặt và kiểm tra

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/ekyc-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-ekyc-config

# .env
HITECHCLOUD_EKYC_KEY=...
HITECHCLOUD_EKYC_SECRET=...

php artisan hitechcloud:ekyc:ping
php artisan hitechcloud:ekyc:endpoints
```

## Cần lưu ý

- **Không phải dịch vụ xác thực điện tử.** Chỉ đọc và so khớp, không phải dịch vụ theo Nghị định 69/2024/NĐ-CP
- **Bạn phải xin đồng ý.** Xin đồng ý trước khi tải ảnh; gói mặc định 30 yêu cầu mỗi phút, 100 lượt kiểm tra mỗi tháng
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-ekyc-laravel-vi.pdf)
