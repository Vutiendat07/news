<?php

class admin_controller
{
    public static function index()
    {
        $adminId = $_SESSION['user']['id'] ?? null;
        if ($adminId === null) {
            header('Location: ?action=view_login');
            exit;
        }

        $admin = user_model::find_profile($adminId);
        if (($admin['role'] ?? null) !== 'admin') {
            http_response_code(403);
            exit('Bạn cần tài khoản quản trị để mở trang này.');
        }

        $sections = ['overview' => 'Tổng quan', 'posts' => 'Bài viết', 'users' => 'Người dùng'];
        $section = filter_input(INPUT_GET, 'section') ?? 'overview';
        if (!isset($sections[$section])) {
            $section = 'overview';
        }

        $_SESSION['admin_token'] ??= bin2hex(random_bytes(32));
        $token = $_SESSION['admin_token'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $submittedToken = (string) filter_input(INPUT_POST, 'token');
            if (!hash_equals($token, $submittedToken)) {
                http_response_code(403);
                exit('Biểu mẫu đã hết hạn. Hãy tải lại trang quản trị và thử lại.');
            }

            $_SESSION['admin_notice'] = self::save_change($adminId);
            header('Location: ?action=admin&section=' . $section, true, 303);
            exit;
        }

        $notice = $_SESSION['admin_notice'] ?? '';
        unset($_SESSION['admin_notice']);
        $users = $section !== 'posts' ? user_model::get_admin_list() : [];
        $posts = $section !== 'users' ? model_list::get_admin_list() : [];
        include('view/admin.php');
    }

    private static function save_change($adminId)
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $operation = filter_input(INPUT_POST, 'operation');
        if (!$id) {
            return 'Người dùng hoặc bài viết không hợp lệ.';
        }

        try {
            if ($operation === 'change_role') {
                $role = filter_input(INPUT_POST, 'role');
                if (!in_array($role, ['reader', 'writer'], true)) {
                    return 'Hãy chọn Độc giả hoặc Tác giả.';
                }

                return user_model::update_reader_writer_role($id, $role)
                    ? 'Đã cập nhật vai trò người dùng.'
                    : 'Vai trò của tài khoản này chưa thay đổi.';
            }

            if ($operation === 'review_post') {
                $decisions = ['approve' => 'published', 'reject' => 'rejected'];
                $decision = (string) filter_input(INPUT_POST, 'decision');
                if (!isset($decisions[$decision])) {
                    return 'Hãy chọn Duyệt hoặc Từ chối.';
                }

                if (!model_list::review_pending_post($id, $decisions[$decision], $adminId)) {
                    return 'Bài viết này đã được xử lý hoặc không còn chờ duyệt.';
                }

                return $decision === 'approve' ? 'Đã duyệt và đăng bài viết.' : 'Đã từ chối bài viết.';
            }
        } catch (PDOException $error) {
            error_log('Admin update failed (SQLSTATE ' . $error->getCode() . ').');
            return 'Chưa lưu được thay đổi. Vui lòng thử lại.';
        }

        return 'Thao tác không hợp lệ.';
    }
}
