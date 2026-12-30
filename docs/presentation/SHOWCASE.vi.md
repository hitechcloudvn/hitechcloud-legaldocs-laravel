<p align="center"><img src="images/banner-vi.png" alt="HiTechCloud Legal Docs cho Laravel"></p>

# Showcase: HiTechCloud Legal Docs cho Laravel

[English](SHOWCASE.md) · **Tiếng Việt** · [Về README](../../README.vi.md)

Ghi nhận ai đã chấp nhận bản điều khoản nào ngay trong Laravel.

Tải về: [PowerPoint](hitechcloud-legaldocs-laravel-vi.pptx) · [PDF](hitechcloud-legaldocs-laravel-vi.pdf)

## Từ script rời vào trong ứng dụng

| Trước đây | Với dự án này |
| --- | --- |
| Cột accepted_terms chỉ có đúng hoặc sai | Listener khi đăng ký lưu cả phiên bản và biên nhận |
| Không biết cấu hình trên máy chủ mới đã đúng chưa | hitechcloud:legaldocs:ping kiểm tra cấu hình và kết nối |
| Kiểm thử gọi API thật hoặc bị bỏ qua | Bind HttpSender của bạn, client chạy không cần mạng |

## Phần Laravel quanh client PHP

<img src="images/features-vi.png" alt="Danh sách văn bản; Ghi nhận chấp nhận; Client lấy từ container; Một tệp cấu hình; Ngoại lệ có kiểu; Lệnh Artisan">

## Bốn bước để có client chạy được

<img src="images/flow-vi.png" alt="Cài đặt → Cấu hình → Gọi API → Xử lý lỗi">

## Những gì được cài

| Thành phần | Nhiệm vụ |
| --- | --- |
| hitechcloud/legaldocs-laravel | Gói này: provider, facade, tệp cấu hình và lệnh |
| hitechcloud/legaldocs-sdk | Client PHP với 3 endpoint, cài kèm theo dạng phụ thuộc |
| hitechcloud/laravel-core | Phần nền chung của các gói Laravel HiTechCloud |
| config/hitechcloud-legaldocs.php | Tệp cấu hình đã publish, mọi giá trị lấy được từ .env |
| tests/PackageTest.php | Kiểm thử gói, chạy CI trên PHP 8.2 đến 8.4 với Laravel 10 đến 12 |

## Thiết lập

1. Cài gói bằng Composer rồi publish tệp cấu hình
2. Thêm khoá vào .env
3. Chạy lệnh ping
4. Inject client vào nơi cần dùng

```bash
composer require hitechcloud/legaldocs-laravel:^0.1
php artisan vendor:publish --tag=hitechcloud-legaldocs-config

# .env
HITECHCLOUD_LEGALDOCS_KEY=...

php artisan hitechcloud:legaldocs:ping
php artisan hitechcloud:legaldocs:endpoints
```

## Trước khi triển khai

- **Chỉ gọi từ máy chủ.** Khoá chỉ hiện một lần và không được đưa ra trình duyệt; mỗi tài khoản tối đa 5 khoá
- **Là bản ghi, không phải tư vấn luật.** Dịch vụ lưu việc chấp nhận; nội dung văn bản do bạn chịu trách nhiệm
- **Nên dùng Laravel 12.** Laravel 10 và 11 đã hết hỗ trợ: Composer chặn vì cảnh báo bảo mật, trừ khi bạn cho phép

## Xem trước bài giới thiệu

[<img src="images/deck-vi.png" alt="Xem trước bài giới thiệu">](hitechcloud-legaldocs-laravel-vi.pdf)
