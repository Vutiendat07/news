<?php
include_once('model/pdo.php');
class user_model{
    // Vũ Văn Đạt — Thêm tài khoản mới vào MySQL.
    public static function create($username, $email, $displayName, $passwordHash){
        $sql = "INSERT INTO users (username, email, display_name, password, profile_picture, role)
                VALUES (?, ?, ?, ?, 'default_picture_greyed.jpg', 'reader')";
        pdo_execute($sql, $username, $email, $displayName, $passwordHash);
    }

    // Vũ Văn Đạt — Đọc thông tin Profile theo ID người dùng.
    public static function find_profile($id){
        $sql = "SELECT username, email, display_name, profile_picture, role
                FROM users WHERE id = ?";
        return pdo_query_one($sql, $id);
    }

    public static function get_public_profile($id){
        return pdo_query_one("SELECT id, username, display_name, profile_picture, bio, location, created_at
                              FROM users WHERE id = ?", $id);
    }

    public static function get_admin_list(){
        return pdo_query("SELECT id, username, display_name, email, role FROM users ORDER BY id");
    }

    public static function update_reader_writer_role($id, $role){
        $sql = "UPDATE users SET role = ?
                WHERE id = ? AND role IN ('reader', 'writer') AND role <> ?";
        return pdo_execute($sql, $role, $id, $role);
    }

    public static function get_all_from_db(){
        $sql = "SELECT * FROM users";
        return pdo_query($sql);
    }
}
?>