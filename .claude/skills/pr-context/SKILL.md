---
name: pr-context
description: Tạo hoặc cập nhật file ghi chép context của nhánh hiện tại trong context/prs/. Dùng khi bắt đầu một nhánh, sau một quyết định quan trọng, trước khi mở PR, hoặc khi được hỏi vì sao một phần code được viết như vậy.
---

# Context của PR

1. Lấy tên nhánh: `git branch --show-current`. Tên file là `context/prs/YYYY-MM-DD-<tên-nhánh>.md` (ngày tạo nhánh, `/` đổi thành `-`). Tìm file có sẵn trước: `ls context/prs/ | grep <tên-nhánh>`.
2. Chưa có thì copy `context/_template.md` sang tên file đó.
3. Cập nhật các mục:
    - **Mục tiêu**: yêu cầu gốc, viết lại ngắn gọn.
    - **Quyết định**: mỗi quyết định một dòng, kèm lý do.
    - **Đã cân nhắc và loại**: phương án và lý do loại.
    - **Thay đổi chính**: file hoặc thư mục quan trọng, mỗi dòng một ý.
    - **Kiểm tra**: lệnh đã chạy và kết quả.
    - **Còn dở / việc tiếp theo**.
    - **PR**: link khi đã mở.
4. Viết ngắn, đủ để người hoặc agent khác đọc trong 2 phút hiểu được. Không chép log dài.
5. Không ghi mật khẩu, token, dữ liệu khách hàng hay nội dung `.env`.

Khi được hỏi về lịch sử một phần code, tìm trước: `grep -ril "<từ khóa>" context/`.
