# AGENTS.md, thư mục .claude và context cho mỗi PR

- **Nhánh**: `chore/agents-setup`
- **PR**: https://github.com/hoangvh-voyager/laravel-admin-base/pull/3
- **Trạng thái**: đã merge

## Mục tiêu

Dựng `.claude` và `AGENTS.md` để làm việc với AI agent hiệu quả, và một nơi lưu context của mỗi PR.

## Quyết định

- `AGENTS.md` là nguồn chính, dùng chung cho mọi agent (Claude Code, Codex, Cursor...). `CLAUDE.md` chỉ import `@AGENTS.md` và thêm phần riêng của Claude Code, để không phải giữ hai bản nội dung.
- `.claude/skills/` có 3 skill: `new-module`, `pr-context`, `pre-push-check`. Dùng skill thay cho slash command vì Claude tự gọi được khi đúng việc.
- `.claude/agents/reviewer.md`: subagent chỉ đọc, review diff theo quy ước trước khi mở PR.
- `.claude/settings.json`: cho phép sẵn các lệnh kiểm tra không thay đổi dữ liệu thật (test, Pint, PHPStan, build, git status/diff/log) và chặn đọc `.env`.
- Context mỗi PR ở `context/prs/YYYY-MM-DD-<tên-nhánh>.md`, đặt theo tên nhánh vì lúc bắt đầu chưa có số PR. File đi cùng PR nên lịch sử quyết định nằm ngay trong repo.
- Bỏ `/.claude`, `/AGENTS.md`, `/CLAUDE.md` khỏi `.gitignore` (starter kit để sẵn) để commit được; vẫn ignore `.claude/settings.local.json` và `CLAUDE.local.md`.
- Thêm `.github/pull_request_template.md` nhắc mở đầu bằng Before/After và link file context.

## Đã cân nhắc và loại

- Hook tự chạy Pint sau mỗi lần sửa file: tiện nhưng chạy lệnh ngầm trên máy từng người; để skill `pre-push-check` làm khi cần.
- Đặt context ngoài repo (wiki, Notion): dễ lệch với code, agent khó đọc.
- Đặt tên file context theo số PR: lúc bắt đầu nhánh chưa có số.

## Thay đổi chính

- `AGENTS.md`, `CLAUDE.md`
- `.claude/settings.json`, `.claude/skills/*/SKILL.md`, `.claude/agents/reviewer.md`
- `context/README.md`, `context/_template.md`, `context/prs/`
- `.github/pull_request_template.md`, `.gitignore`, `README.md`

## Kiểm tra

- Không đổi code chạy; `npm run check`, `pint --test`, `php artisan test` vẫn qua.

## Còn dở / việc tiếp theo

- Bổ sung skill khi có quy trình lặp lại mới (ví dụ deploy).
