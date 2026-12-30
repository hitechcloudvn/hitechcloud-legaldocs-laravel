<p align="center"><img src="docs/presentation/images/banner-vi.png" alt="HiTechCloud Legal Docs cho Laravel: Ghi nhận ai đã chấp nhận bản điều khoản nào ngay trong Laravel"></p>

# HiTechCloud Legal Docs cho Laravel

[English](README.md) · **Tiếng Việt**

Gói Laravel cho HiTechCloud Legal Docs. Gói đăng ký client PHP `hitechcloud/legaldocs-sdk` vào container, kèm tệp cấu hình, facade và lệnh Artisan. Dành cho lập trình viên Laravel không muốn tự nối client bằng tay. Cần PHP 8.2 trở lên và Laravel 10, 11 hoặc 12, cùng khoá API.

**Showcase**: [tính năng, luồng xử lý, thành phần](docs/presentation/SHOWCASE.vi.md) · **Bài giới thiệu**: [PowerPoint](docs/presentation/hitechcloud-legaldocs-laravel-vi.pptx), [PDF](docs/presentation/hitechcloud-legaldocs-laravel-vi.pdf)

<p align="center"><img src="docs/presentation/images/features-vi.png" alt="Phần Laravel quanh client PHP: Danh sách văn bản; Ghi nhận chấp nhận; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan"></p>

## Cách hoạt động

<p align="center"><img src="docs/presentation/images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi"></p>

## Yêu cầu

[![CI](https://github.com/hitechcloudvn/hitechcloud-legaldocs-laravel/actions/workflows/ci.yml/badge.svg)](https://github.com/hitechcloudvn/hitechcloud-legaldocs-laravel/actions/workflows/ci.yml)
[![Packagist](https://img.shields.io/packagist/v/hitechcloud/legaldocs-laravel)](https://packagist.org/packages/hitechcloud/legaldocs-laravel)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)

- PHP 8.2 trở lên
- Laravel 10, 11 hoặc 12. Nên dùng Laravel 12: bản 10 và 11 đã hết hỗ trợ, còn cảnh báo bảo mật chưa vá nên Composer chặn cài trừ khi bạn cho phép.
- [`hitechcloud/legaldocs-sdk`](https://github.com/hitechcloudvn/hitechcloud-legaldocs-sdk/blob/main/README.vi.md) và [`hitechcloud/laravel-core`](https://github.com/hitechcloudvn/hitechcloud-laravel-core/blob/main/README.vi.md), Composer tự cài.

## Cài đặt

Gói có trên [Packagist](https://packagist.org/packages/hitechcloud/legaldocs-laravel), Laravel tự nhận (auto-discovery):

```bash
composer require hitechcloud/legaldocs-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-legaldocs-config
```

Service provider và facade `HiTechCloudLegaldocs` được đăng ký tự động.

## Cấu hình

| Biến | Ý nghĩa |
| --- | --- |
| `HITECHCLOUD_LEGALDOCS_URL` | Địa chỉ API (mặc định `https://legaldocs-public.hitechcloud.vn/v1/open`) |
| `HITECHCLOUD_LEGALDOCS_KEY` | Khoá API |
| `HITECHCLOUD_LEGALDOCS_TIMEOUT`, `HITECHCLOUD_LEGALDOCS_MAX_RETRIES` | Thời gian chờ (30 giây) và số lần thử lại (3) |

Các mục khác trong `config/hitechcloud-legaldocs.php`: `max_retry_delay` (thời gian chờ tối đa trước khi thử lại, 30 giây) và `headers` (gửi kèm mọi yêu cầu).

## Sử dụng

```php
use HiTechCloud\Legaldocs\LegaldocsClient;
use HiTechCloud\Laravel\Legaldocs\Facades\Legaldocs;

$result = Legaldocs::client()->documents->listDocuments();

// hoặc inject client
public function show(LegaldocsClient $client) { return $client->documents->listDocuments(); }
```

Lỗi là lớp con của `HiTechCloud\Legaldocs\Exception\ApiError` (`AuthenticationError`, `NotFoundError`, `RateLimitError`, ...).

## Các nhóm endpoint

| Nhóm | Số endpoint | Ví dụ |
| --- | --- | --- |
| `documents` | 1 | Văn bản đang hiệu lực và phiên bản hiện hành |
| `acceptances` | 2 | Ghi nhận chủ thể đã chấp nhận một phiên bản văn bản; Trạng thái chấp nhận của một chủ thể với từng văn bản |

Mỗi nhóm là một thuộc tính của client, ví dụ `Legaldocs::client()->documents`. `php artisan hitechcloud:legaldocs:endpoints` in mọi phương thức kèm đường dẫn. Giới hạn và mã lỗi xem trong [README của SDK](https://github.com/hitechcloudvn/hitechcloud-legaldocs-sdk/blob/main/README.vi.md).

## Lệnh Artisan

```bash
php artisan hitechcloud:legaldocs:ping        # kiểm tra cấu hình và kết nối
php artisan hitechcloud:legaldocs:endpoints   # liệt kê 3 endpoint
php artisan hitechcloud:about
```

## Kiểm thử

```bash
composer install
vendor/bin/phpunit
```

Trong kiểm thử của ứng dụng, hãy bind `HiTechCloud\Legaldocs\HttpSender` của bạn vào container để giả lập HTTP.

## Giấy phép

MIT, xem [LICENSE](LICENSE).

## Tài liệu dự án

[Giấy phép](LICENSE) · [Chính sách bảo mật](SECURITY.md) · [Đóng góp](CONTRIBUTING.md) · [Quy tắc ứng xử](CODE_OF_CONDUCT.md) · [Hỗ trợ](SUPPORT.md) · [Nhật ký thay đổi](CHANGELOG.md)
