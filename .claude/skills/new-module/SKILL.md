---
name: new-module
description: Tạo một module mới trong modules/ (model, migration, repository, service, controller, route, trang React, test) và hoàn thiện nó theo kiến trúc của repo. Dùng khi được yêu cầu thêm một tính năng hoặc module mới.
---

# Tạo module mới

1. Hỏi hoặc suy ra tên module (StudlyCase, số nhiều nếu là danh sách, ví dụ `Invoices`) và model chính (số ít, ví dụ `Invoice`).
2. Tạo khung:

    ```bash
    php artisan module:make Invoices --model=Invoice
    php artisan module:enable Invoices
    ```

3. Hoàn thiện theo thứ tự, mỗi bước theo mẫu ở `modules/Users`:
    - Migration: thêm cột. Model: `#[Fillable([...])]`, casts, quan hệ.
    - `module.json`: permissions (`invoices.view/create/update/delete`), `role_permissions` cho `admin`, mục `navigation` (icon có trong `moduleIcons` của `app-sidebar.tsx`, thiếu thì thêm).
    - Repository contract + bản Eloquent: chỉ query (tìm kiếm, lọc, sắp xếp, phân trang).
    - Service: luật nghiệp vụ, transaction, exception riêng trong `Exceptions/`.
    - Policy trong `Policies/`, khai báo ở `$policies` của provider.
    - FormRequest cho store/update.
    - Controller mỏng: `Gate::authorize`, gọi service/repository, `Inertia::render('Invoices::invoices/index')`.
    - Route resource trong `routes/web.php` của module.
    - Trang React `index.tsx` và `form.tsx` trong `resources/js/pages/invoices/`, copy cấu trúc từ `modules/Users/resources/js/pages/users/`.
    - Test feature: quyền (super admin, admin, member, khách), CRUD, luật nghiệp vụ, và module tắt thì 404.
4. Chạy `php artisan migrate`, `php artisan module:enable Invoices` (để tạo permission mới), rồi skill `pre-push-check`.
5. Ghi quyết định chính vào file context của nhánh (skill `pr-context`).

Không sửa `app-sidebar.tsx` hay `Authorization.php` để thêm menu/permission cứng; mọi thứ đi qua `module.json`.
