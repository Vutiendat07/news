-- Vũ Văn Đạt — Cấu hình MySQL để tự cấp ID cho tài khoản mới.
-- Apply once to the local BLOCK schema as a MySQL administrator.
USE news;

-- The existing foreign keys keep the same integer type and still reference users.id.
SET @previous_foreign_key_checks = @@SESSION.FOREIGN_KEY_CHECKS;
SET SESSION FOREIGN_KEY_CHECKS = 0;
ALTER TABLE users MODIFY id INT NOT NULL AUTO_INCREMENT;
SET SESSION FOREIGN_KEY_CHECKS = @previous_foreign_key_checks;
