# Laravel Admin Base

Bộ khung admin dùng làm điểm xuất phát cho các dự án Laravel mới: đăng nhập, phân quyền theo role và permission, quản lý users, giao diện sáng/tối.

## Stack

| Phần             | Dùng gì                                                                 |
| ---------------- | ----------------------------------------------------------------------- |
| Backend          | Laravel 13 (PHP 8.3+)                                                   |
| Frontend         | React 19 + Inertia 3 + TypeScript, Tailwind CSS 4, shadcn/ui            |
| Đăng nhập        | Laravel Fortify: đăng nhập, quên mật khẩu, xác thực email, 2FA, passkey |
| Phân quyền       | spatie/laravel-permission 8 + Policy của Laravel                        |
| Route ở frontend | Laravel Wayfinder (gọi route/controller có kiểu, không gõ URL tay)      |
| Font             | Be Vietnam Pro (tự host qua npm, hiển thị tiếng Việt chuẩn)             |

Khung gốc là starter kit React chính thức của Laravel 13, đã thêm phần admin bên dưới.

## Có gì sẵn

- **Đăng nhập** với form 2 cột: form bên trái, bản xem trước giao diện admin bên phải. Có “ghi nhớ đăng nhập”, quên mật khẩu, passkey, 2FA.
- **Đăng ký công khai tắt mặc định** (admin tạo tài khoản ở trang Users). Bật lại bằng `ADMIN_REGISTRATION=true`.
- **3 role hệ thống**:
    - `super-admin`: qua mọi kiểm tra (`Gate::before`), quản lý cả role và các admin khác.
    - `admin`: xem, tạo, sửa, xóa users; xem role nhưng không sửa.
    - `user`: chỉ đăng nhập và dùng app, không vào trang admin.
- **Users CRUD**: tìm theo tên/email, lọc theo role, sắp xếp, phân trang, thêm/sửa/xóa, gán nhiều role, đánh dấu email đã xác thực.
- **Roles & permissions**: tạo role mới, tick permission theo module, xóa role tự tạo.
- **Dashboard**: số users, users mới 7 ngày, email chưa xác thực, users mới nhất.
- **Settings** cho từng người: hồ sơ, mật khẩu, 2FA, passkey, giao diện sáng/tối.
- **69 test** (PHPUnit) cho đăng nhập, phân quyền, users và roles (2 test đăng ký tự bỏ qua khi đăng ký đang tắt).

### Các luật bảo vệ

- Chỉ super admin mới gán được role `super-admin`, và chỉ super admin sửa/xóa được super admin.
- Không ai tự đổi role của chính mình hay tự xóa mình ở trang Users, nên không tự khóa mình được.
- Không xóa được super admin cuối cùng.
- Role hệ thống không xóa được và giữ nguyên tên; role `super-admin` không sửa được.
- Frontend chỉ ẩn/hiện nút theo quyền. Mọi request vẫn được kiểm tra lại ở server (Policy + FormRequest).

## Cài đặt

Cần PHP 8.3+, Composer 2, Node 22+.

```bash
git clone <repo-của-bạn> my-project && cd my-project
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite     # hoặc đổi DB_* trong .env sang MySQL/PostgreSQL
php artisan migrate --seed
npm install
composer dev                        # chạy server, queue, log và Vite cùng lúc
```

Mở http://localhost:8000 và đăng nhập:

- Email: `admin@example.com`
- Mật khẩu: `password`

Đổi tài khoản này trong `.env` (`ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`) trước khi seed, và đổi mật khẩu ngay sau lần đăng nhập đầu trên môi trường thật. Ở môi trường `local`, seeder tạo thêm 24 user mẫu.

Build cho production:

```bash
npm run build
php artisan optimize
```

## Biến môi trường

| Biến                                          | Mặc định                                   | Ý nghĩa                            |
| --------------------------------------------- | ------------------------------------------ | ---------------------------------- |
| `ADMIN_REGISTRATION`                          | `false`                                    | Bật trang đăng ký công khai        |
| `ADMIN_DEFAULT_ROLE`                          | `user`                                     | Role gán cho người tự đăng ký      |
| `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD` | Super Admin / admin@example.com / password | Super admin đầu tiên do seeder tạo |

## Thêm một module mới (ví dụ Posts)

1. Khai báo permission trong `app/Support/Authorization.php`:

    ```php
    'posts' => ['posts.view', 'posts.create', 'posts.update', 'posts.delete'],
    ```

    và thêm vào `DEFAULT_ROLE_PERMISSIONS` nếu role `admin` cần có sẵn.

2. Đồng bộ vào database (chạy lại bao nhiêu lần cũng được):

    ```bash
    php artisan db:seed --class=RolesAndPermissionsSeeder
    ```

3. Tạo `PostPolicy` kiểm tra `$actor->can('posts.view')`..., controller dùng `Gate::authorize(...)`. Xem mẫu ở `app/Policies/UserPolicy.php` và `app/Http/Controllers/Admin/UserController.php`.

4. Thêm route vào nhóm `admin` trong `routes/web.php`, rồi tạo trang trong `resources/js/pages/admin/posts/`. Copy từ `pages/admin/users` là nhanh nhất.

5. Thêm mục menu trong `resources/js/components/app-sidebar.tsx`, bọc bằng `can('posts.view')`.

Ở frontend, dùng hook `useCan()` để ẩn/hiện nút:

```tsx
const { can, hasRole } = useCan();
{
    can('posts.create') && <Button>Add post</Button>;
}
```

## Đổi giao diện cho từng dự án

- **Màu thương hiệu**: sửa 4 biến `--brand*` ở đầu `resources/css/app.css` (cả khối `:root` và `.dark`). Nút chính, link và viền focus đổi theo.
- **Logo**: thay `resources/js/components/app-logo-icon.tsx`.
- **Tên app**: `APP_NAME` trong `.env`.
- **Hình bên phải trang đăng nhập**: hàm `AdminPreview` trong `resources/js/layouts/auth/auth-split-layout.tsx`. Có thể thay bằng ảnh hoặc nội dung của dự án.

Nguyên tắc thiết kế đang dùng: giao diện gần như trung tính (xám ấm, chữ gần đen), chỉ một màu nhấn; một kiểu nút, một thang bo góc; nhãn luôn hiện phía trên ô nhập, lỗi hiện ngay dưới ô; hover có phản hồi nhỏ (nút nhích 1px, nhấn thu nhỏ nhẹ); hiệu ứng vào trang chạy một lần khi tải, không có hiệu ứng khi cuộn; tắt chuyển động khi hệ điều hành bật “giảm chuyển động”.

## Lệnh hay dùng

```bash
composer dev          # server + queue + log + Vite
php artisan test      # chạy test
composer lint         # Pint (PHP)
npm run check:fix     # lint + format frontend
npm run types:check   # kiểm tra TypeScript
composer types:check  # PHPStan / Larastan
```

## Cấu trúc thêm vào so với starter kit

```
app/Support/Authorization.php           # danh sách role & permission
app/Policies/UserPolicy.php, RolePolicy.php
app/Http/Controllers/Admin/             # UserController, RoleController
app/Http/Controllers/DashboardController.php
app/Http/Requests/Admin/                # validate users & roles
config/admin.php                        # cấu hình admin base
database/seeders/RolesAndPermissionsSeeder.php
resources/js/pages/admin/users/         # index.tsx, form.tsx
resources/js/pages/admin/roles/         # index.tsx, form.tsx
resources/js/components/admin/          # page-header, pagination, role-badge, confirm-delete
resources/js/hooks/use-can.ts
resources/js/layouts/auth/auth-split-layout.tsx
tests/Feature/Admin/                    # test users, roles, quyền
```

## Giấy phép

MIT, giống starter kit gốc của Laravel.
