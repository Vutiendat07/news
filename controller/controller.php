<?php
include_once("model/model.php");
include_once("model/category_model.php");
include_once("model/user_model.php");
class controller{
    public static function index(){
        $posts_db = model_list::get_all_from_db();
        $categories_db = category_model::get_all_from_db();    
        $latest = model_list::get_latest(3);

        $entertainment_posts = model_list::get_latest_filtered(5, 1);
        $health_posts = model_list::get_latest_filtered(5, 2);
        $social_posts = model_list::get_latest_filtered(5, 3);
        
        include_once("view/home.php");
    }

    public static function view_post_by_id(){
        $view_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $view_post = $view_id ? model_list::get_one_post_by_id($view_id) : false;
        if (!$view_post) {
            http_response_code(404);
            exit('Post not found.');
        }
        include_once("view/post_view.php");
    }

    public static function view_login(){
        // Vũ Văn Đạt — Hiện thông báo đăng ký thành công một lần.
        $registrationSuccess = $_SESSION['registration_success'] ?? false;
        unset($_SESSION['registration_success']);
        include_once("view/login.php");
    }

    // Vũ Văn Đạt — Kiểm tra dữ liệu và đăng ký tài khoản.
    public static function register(){
        if (isset($_SESSION['user'])) {
            header('Location: ?action=profile');
            exit;
        }

        $username = '';
        $email = '';
        $displayName = '';
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim((string) filter_input(INPUT_POST, 'username'));
            $email = trim((string) filter_input(INPUT_POST, 'email'));
            $displayName = trim((string) filter_input(INPUT_POST, 'display_name'));
            $password = (string) filter_input(INPUT_POST, 'password');
            $confirmation = (string) filter_input(INPUT_POST, 'password_confirmation');

            if (!preg_match('/^[a-zA-Z0-9_]{3,30}$/D', $username)) {
                $errors[] = 'Use 3 to 30 letters, numbers or underscores for your username.';
            }
            if (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errors[] = 'Enter a valid email address.';
            }
            if ($displayName === '' || mb_strlen($displayName) > 100) {
                $errors[] = 'Enter a display name of up to 100 characters.';
            }
            if (mb_strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
                $errors[] = 'Use at least 8 characters and at most 72 bytes for your password.';
            } elseif ($password !== $confirmation) {
                $errors[] = 'The passwords do not match.';
            }

            if (!$errors) {
                try {
                    user_model::create($username, $email, $displayName, password_hash($password, PASSWORD_DEFAULT));
                    $_SESSION['registration_success'] = true;
                    header('Location: ?action=view_login', true, 303);
                    exit;
                } catch (PDOException $error) {
                    if (($error->errorInfo[1] ?? null) === 1062) {
                        $errors[] = 'That username or email is already in use.';
                    } else {
                        error_log('Registration failed (SQLSTATE ' . $error->getCode() . ').');
                        $errors[] = 'We could not create your account. Please try again.';
                    }
                }
            }
        }

        include_once("view/register.php");
    }

    // Vũ Văn Đạt — Lấy thông tin tài khoản đang đăng nhập.
    public static function profile(){
        $userId = $_SESSION['user']['id'] ?? null;
        if ($userId === null) {
            header('Location: ?action=view_login');
            exit;
        }

        $profile = user_model::find_profile($userId);
        if (!$profile) {
            unset($_SESSION['user']);
            header('Location: ?action=view_login');
            exit;
        }

        $_SESSION['user']['role'] = $profile['role'];
        $avatar = basename($profile['profile_picture'] ?? '');
        if ($avatar === '' || !is_file(__DIR__ . '/../users_profile_picture/' . $avatar)) {
            $avatar = 'default_picture_greyed.jpg';
        }

        include_once("view/profile.php");
    }

    public static function author_profile(){
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $author = $id ? user_model::get_public_profile($id) : false;
        if (!$author || ($_GET['tab'] ?? 'posts') !== 'posts') {
            http_response_code(404);
            exit('Profile not found.');
        }
        $posts = model_list::get_all_posts_from_user($id);
        $avatar = basename($author['profile_picture'] ?? '');
        if (!is_file(__DIR__ . '/../users_profile_picture/' . $avatar)) {
            $avatar = 'default_picture_greyed.jpg';
        }
        include('view/author_profile.php');
    }

    public static function run_login(){
        header('Content-Type: application/json');
        $username_or_email = trim($_POST['username_or_email']);
        $password = $_POST['password'];

        $user = model_list::login_request($username_or_email);
        if($user && password_verify($password, $user['password'])){
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'display_name' => $user['display_name'],
                'profile_picture' => $user['profile_picture'],
                'role' => $user['role']
            ];

            echo json_encode([
                'success' => true
            ]);

            exit;
        }else{
            echo json_encode([
                'success' => false,
                'message' => 'Incorrect username/email or password.'
            ]);
            exit;
        }
    }

    public static function run_logout(){
        $_SESSION = [];
        session_unset();
        header('Location: index.php');
        exit;
    }
}
?>