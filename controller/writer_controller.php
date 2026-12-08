<?php
// Vũ Văn Đạt — Nhận bài từ Writer và chuyển vào danh sách chờ duyệt.
class writer_controller
{
    public static function submit()
    {
        $authorId = $_SESSION['user']['id'] ?? null;
        if (!$authorId) {
            header('Location: ?action=view_login');
            exit;
        }
        $author = user_model::find_profile($authorId);
        if (($author['role'] ?? '') !== 'writer') {
            http_response_code(403);
            exit('Chỉ tài khoản Writer mới có quyền gửi bài.');
        }

        $categories_db = category_model::get_all_from_db();
        $title = $content = '';
        $categoryId = null;
        $errors = [];
        $sent = $_SESSION['writer_sent'] ?? false;
        unset($_SESSION['writer_sent']);
        $_SESSION['writer_token'] ??= bin2hex(random_bytes(32));

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!hash_equals($_SESSION['writer_token'], (string) filter_input(INPUT_POST, 'token'))) {
                http_response_code(403);
                exit('Biểu mẫu đã hết hạn. Hãy mở lại trang gửi bài.');
            }
            $title = trim((string) filter_input(INPUT_POST, 'title'));
            $content = trim((string) filter_input(INPUT_POST, 'content'));
            $categoryId = filter_input(INPUT_POST, 'category_id', FILTER_VALIDATE_INT);
            if ($title === '' || mb_strlen($title) > 100) {
                $errors[] = 'Hãy nhập tiêu đề từ 1 đến 100 ký tự.';
            }
            if ($content === '' || strlen($content) > 65535) {
                $errors[] = 'Hãy nhập nội dung trong giới hạn 65.535 byte.';
            }
            if (!in_array($categoryId, array_map('intval', array_column($categories_db, 'id')), true)) {
                $errors[] = 'Hãy chọn một chuyên mục trong danh sách.';
            }

            if (!$errors) {
                try {
                    if (model_list::submit_for_review($authorId, $categoryId, $title, $content)) {
                        unset($_SESSION['writer_token']);
                        $_SESSION['writer_sent'] = true;
                        header('Location: ?action=submit_post', true, 303);
                        exit;
                    }
                    $errors[] = 'Tài khoản của bạn hiện không có quyền gửi bài.';
                } catch (PDOException $error) {
                    error_log('Writer submission failed (SQLSTATE ' . $error->getCode() . ').');
                    $errors[] = 'Chưa lưu được bài. Hãy kiểm tra chuyên mục và thử lại.';
                }
            }
        }
        include('view/submit_post.php');
    }
}
