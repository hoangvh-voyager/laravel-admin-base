# Module bật/tắt được, Service và Repository

- **Nhánh**: `feature/modules`
- **PR**: https://github.com/hoangvh-voyager/laravel-admin-base/pull/2
- **Trạng thái**: đã merge

## Mục tiêu

Thêm tầng Service và Repository, và chuyển sang kiến trúc module để bật/tắt từng tính năng chủ động.

## Quyết định

- Tự viết hệ thống module trong `app/Modules` thay vì dùng package: gọn (khoảng 10 file), không phải chờ package cập nhật khi lên Laravel mới, khớp sẵn với Inertia, Wayfinder và spatie/permission.
- Trạng thái bật/tắt lưu ở `modules/statuses.json` và được commit: bật/tắt đi cùng lần deploy. `MODULES_DISABLED` trong `.env` để tắt riêng một server.
- Route của mọi module luôn được khai báo, module tắt thì middleware trả 404: Wayfinder sinh kiểu ổn định, frontend không lỗi build khi bật/tắt.
- Permission và menu khai báo trong `module.json`; menu gửi xuống frontend qua shared prop `navigation`.
- Trang Inertia của module đặt tên `Module::đường-dẫn`, frontend tìm bằng `resources/js/lib/resolve-page.ts`, Blade lấy entry Vite qua `ModuleManager::pageEntry()`.
- Repository có interface riêng mỗi module, gắn trong `$singletons` của provider; Service ném exception riêng (`UserActionNotAllowed`, `RoleActionNotAllowed`).

## Đã cân nhắc và loại

- nwidart/laravel-modules: mạnh nhưng nặng, phụ thuộc lịch cập nhật của package, phải tự nối với Inertia/Wayfinder.
- Chỉ đăng ký route của module đang bật: Wayfinder sẽ sinh kiểu khác nhau tùy trạng thái, build frontend dễ gãy.
- Lưu trạng thái module trong database: cần DB trước khi boot provider, khó deploy đồng bộ.

## Thay đổi chính

- `app/Modules/`: ModuleManager, lệnh `module:list|enable|disable|make`, middleware 404, stub.
- `app/Core/Repositories/`: interface và `EloquentRepository` dùng chung.
- `modules/Users`, `modules/Roles`: chuyển từ `app/` sang, thêm Service/Repository.
- `resources/js/components/app-sidebar.tsx`: menu lấy từ module đang bật.
- `tests/Feature/Modules/ModuleSystemTest.php`: test bật/tắt, lệnh artisan, `module:make`.

## Kiểm tra

- `php artisan test`: 77 test, 75 qua, 2 bỏ qua (đăng ký đang tắt).
- CI trên PR: test PHP 8.3, 8.4, 8.5, lint, PHPStan đều xanh.
- Thử `module:make Demo`, bật, migrate, build, chạy test của module: qua, rồi xóa.

## Còn dở / việc tiếp theo

- Stub của `module:make` mới tạo trang danh sách; trang form tạo/sửa vẫn copy từ `modules/Users`.
