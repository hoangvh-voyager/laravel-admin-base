---
name: pre-push-check
description: Chạy toàn bộ kiểm tra giống CI (build, Pint, vp check, TypeScript, PHPStan, PHPUnit) và sửa lỗi trước khi commit hoặc đẩy code. Dùng trước mỗi lần đẩy hoặc mở PR.
---

# Kiểm tra trước khi đẩy

Chạy lần lượt, sửa lỗi ở bước nào thì chạy lại từ bước đó:

```bash
php artisan migrate
php artisan wayfinder:generate --with-form
npm run build
vendor/bin/pint            # tự sửa format PHP
npm run check:fix          # tự sửa lint/format frontend
npm run types:check
vendor/bin/phpstan analyse
php artisan test --compact
```

Luật:

- Không thêm `@phpstan-ignore`, baseline, `@ts-ignore`, hay `markTestSkipped` để cho qua. Sửa kiểu cho đúng.
- Không sửa test chỉ để khớp với code sai; nếu hành vi thay đổi có chủ đích, ghi lý do vào file context.
- Test không được ghi vào `modules/statuses.json` thật. Sau khi chạy, `git status` không được thấy file này đổi nếu không có chủ đích.
- Xong thì báo ngắn: bước nào qua, đã sửa gì.
