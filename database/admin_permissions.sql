-- Run as MySQL administrator for the local BLOCK database account.
GRANT UPDATE (role) ON news.users TO 'block_local'@'localhost';
GRANT UPDATE (post_status, reviewed_by, published_at) ON news.posts TO 'block_local'@'localhost';
-- Vũ Văn Đạt — Cho phép lưu bài Writer gửi lên để chờ duyệt.
GRANT INSERT (post_title, post_content, post_image, post_status, author_id, category_id)
ON news.posts TO 'block_local'@'localhost';
