# CLAUDE.md

@AGENTS.md

## Riêng cho Claude Code

- Skill trong `.claude/skills/`:
    - `new-module`: tạo và hoàn thiện một module mới theo đúng kiến trúc.
    - `pr-context`: tạo hoặc cập nhật file context của nhánh hiện tại.
    - `pre-push-check`: chạy toàn bộ kiểm tra như CI và sửa lỗi trước khi đẩy.
- Subagent `reviewer` trong `.claude/agents/`: review diff theo quy ước trong AGENTS.md. Gọi trước khi mở PR.
- Quyền chạy lệnh dùng chung nằm ở `.claude/settings.json`. Thiết lập riêng của từng máy để ở `.claude/settings.local.json` (đã gitignore).
- Ghi chú riêng của từng người để ở `CLAUDE.local.md` (đã gitignore).
