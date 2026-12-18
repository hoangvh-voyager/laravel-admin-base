# Nền tảng cho sản phẩm đặt lịch spa, salon: tiệm, chi nhánh, dịch vụ, nhân viên

- **Nhánh**: `feature/salon-foundation`
- **PR**: chưa mở
- **Trạng thái**: chờ review

## Mục tiêu

Biến admin base thành nền cho sản phẩm đặt lịch spa, salon kèm quản lý nhân viên (một sản phẩm). Bước đầu: mỗi tiệm là một tenant có chi nhánh, danh mục dịch vụ và hồ sơ nhân viên; dữ liệu của tiệm nào chỉ tiệm đó thấy.

## Quyết định

- Ba module riêng `Salons`, `Catalog`, `Staff` thay vì một module lớn: bật/tắt và phát triển riêng; `Catalog` cần `Salons`, `Staff` cần cả hai (khai báo trong `requires`).
- Tenant nằm trong module `Salons`, không đặt vào lõi `app/`: lõi không được phụ thuộc module. Module khác lấy tiệm hiện tại qua contract `Modules\Salons\Contracts\CurrentSalon`, không gọi class của `Salons`.
- Một tài khoản làm ở một tiệm (`salon_user.user_id` unique): đơn giản cho MVP, tiệm hiện tại suy ra từ tài khoản, không cần chọn. Super admin không thuộc tiệm nào, chọn tiệm để làm việc (lưu trong session).
- Quyền: `salons.*` chỉ cho super admin (nền tảng quản lý tiệm). Role `admin` có `branches.*`, `services.*`, `staff.*` và bị giới hạn trong tiệm của mình bằng Policy (so `salon_id` với tiệm hiện tại).
- Tạo tiệm thì tạo luôn chi nhánh đầu tiên; không xóa được chi nhánh cuối cùng của tiệm.
- Tên module dịch vụ là `Catalog` (model `Service`, class nghiệp vụ `CatalogService`) để tránh `Modules\Services\Services\ServiceService`.
- Giá lưu số nguyên VND (`unsignedInteger`), không có phần thập phân.
- Nhân viên là hồ sơ riêng (`staff_members`), chưa gắn tài khoản đăng nhập: nhiều thợ không cần đăng nhập; gắn tài khoản để chấm công sẽ làm sau.
- Bảng nối `staff_member_service` thuộc module `Staff`; tên dịch vụ lấy qua contract `Modules\Catalog\Contracts\ServiceDirectory`, tên chi nhánh qua `CurrentSalon::branchOptions()`.
- `SessionCurrentSalon` không cache gì trên object vì là singleton và người đăng nhập có thể đổi giữa các request trong cùng process (test).
- Giao diện vẫn bằng tiếng Anh như phần còn lại của admin base; dịch tiếng Việt làm một lượt sau.

## Đã cân nhắc và loại

- Package multi-tenancy (stancl/tenancy, spatie/laravel-multitenancy) với database riêng mỗi tiệm: nặng cho MVP, khó vận hành; cột `salon_id` + Policy đủ cho giai đoạn này.
- Bật teams của spatie/permission để role theo tiệm: đổi lõi phân quyền đang chạy; để lại khi cần role mẫu theo tiệm (chủ tiệm, quản lý, lễ tân, kỹ thuật viên).
- Global scope tự lọc `salon_id` trên model: tiện nhưng ẩn, dễ rò khi chạy console/queue; repository nhận `salonId` rõ ràng thay vào đó.
- Một tài khoản thuộc nhiều tiệm: chưa cần, làm phức tạp việc chọn tiệm.

## Thay đổi chính

- `modules/Salons/`: tiệm, chi nhánh, thành viên tiệm, contract `CurrentSalon`, chọn tiệm cho super admin, trang React `salons/*`, `branches/*`.
- `modules/Catalog/`: dịch vụ theo tiệm (nhóm, thời gian, giá, ẩn/hiện), contract `ServiceDirectory`, trang `services/*`.
- `modules/Staff/`: nhân viên theo tiệm (chức vụ, chi nhánh, ngày vào làm, dịch vụ làm được), trang `staff/*`.
- `modules/statuses.json`: bật 3 module mới.
- `resources/js/components/app-sidebar.tsx`: thêm icon `store`, `map-pin`, `scissors`, `user-cog`.
- `tests/Feature/Modules/ModuleSystemTest.php`: cập nhật danh sách module và menu mong đợi khi có 3 module mới.
- `README.md`: mô tả 3 module mới.

## Kiểm tra

- Test feature mới: `SalonManagementTest`, `BranchManagementTest`, `ServiceManagementTest`, `StaffManagementTest` (quyền, CRUD, cách ly giữa các tiệm, luật nghiệp vụ, module tắt thì 404).
- GitHub Actions, workflow CI chạy tay trên nhánh (commit 274fe9f): xanh cả 4 job. Pint, `vp check` (format + lint), `tsc`, PHPStan level 7 đều sạch; test 110 qua, 2 bỏ qua (test đăng ký khi đăng ký tắt) trên PHP 8.3, 8.4, 8.5.

## Còn dở / việc tiếp theo

- Role mẫu theo tiệm (chủ tiệm, quản lý, lễ tân, kỹ thuật viên) và audit log.
- Ca làm, lịch hẹn, khách hàng (tháng 2 của lộ trình), rồi thanh toán tại quầy, hoa hồng, chấm công QR.
- Dịch giao diện sang tiếng Việt.
- Admin base dùng chung cho dự án khác: cân nhắc tách sản phẩm spa sang repo riêng (fork) để base giữ gọn.
