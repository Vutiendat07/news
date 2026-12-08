<?php
require_once("initiation.php");
include_once("controller/controller.php");
$home = new controller;

$action = $_GET['action'] ?? '';

switch($action){
    default:
        $home -> index();
        break;
    case "view_post":
        $home -> view_post_by_id();
        break;
    case "view_login":
        $home -> view_login();
        break;
    case "run_login":
        controller::run_login();
        break;
    // Vũ Văn Đạt — Điều hướng đến trang Đăng ký và Profile.
    case "register":
        $home -> register();
        break;
    case "view_profile":
    case "view_user_posts":
        controller::author_profile();
        break;
    case "profile":
        $home -> profile();
        break;
    case "submit_post":
        require_once("controller/writer_controller.php");
        writer_controller::submit();
        break;
    case "admin":
        require_once("controller/admin_controller.php");
        admin_controller::index();
        break;
    case "run_logout":
        $home -> run_logout();
        break;
}

?>