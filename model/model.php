<?php
include_once("model/pdo.php");

class model_list
{
    public static function get_all_from_db()
    {
        $sql = "SELECT posts.*,
            categories.id AS category_id,
            categories.category_name
            FROM posts
            INNER JOIN categories
            ON posts.category_id = categories.id
            WHERE posts.post_status = 'published'";
        return pdo_query($sql);
    }

    public static function get_one_post_by_id($view_id)
    {
        $sql = "SELECT posts.*,
            categories.id AS category_id,
            categories.category_name,
            users.id AS user_id,
            users.username, users.display_name
            FROM posts
            INNER JOIN categories
            ON posts.category_id = categories.id
            INNER JOIN users
            ON posts.author_id = users.id
            WHERE posts.id = ? AND posts.post_status = 'published'";
        return pdo_query_one($sql, $view_id);
    }

    // Vũ Văn Đạt — Lưu yêu cầu bằng chính bản ghi bài viết Admin sẽ duyệt.
    public static function submit_for_review($authorId, $categoryId, $title, $content)
    {
        $sql = "INSERT INTO posts (author_id, category_id, post_title, post_content, post_image, post_status)
                SELECT id, ?, ?, ?, '', 'pending' FROM users WHERE id = ? AND role = 'writer'";
        return pdo_execute($sql, $categoryId, $title, $content, $authorId);
    }

    public static function get_all_posts_from_user($id)
    {
        return pdo_query("SELECT posts.id, post_title, post_content, post_image, published_at, category_name
                          FROM posts JOIN categories ON categories.id = posts.category_id
                          WHERE author_id = ? AND post_status = 'published'
                          ORDER BY published_at DESC, posts.id DESC", $id);
    }

    public static function get_admin_list()
    {
        $sql = "SELECT posts.id, posts.post_title, posts.post_content, posts.post_status,
                       categories.category_name, users.display_name, users.username
                FROM posts
                LEFT JOIN categories ON posts.category_id = categories.id
                LEFT JOIN users ON posts.author_id = users.id
                ORDER BY (posts.post_status = 'pending') DESC, posts.id DESC";
        return pdo_query($sql);
    }

    public static function review_pending_post($id, $status, $adminId)
    {
        $sql = "UPDATE posts
                SET post_status = ?, reviewed_by = ?,
                    published_at = CASE WHEN ? = 'published' THEN CURRENT_TIMESTAMP ELSE NULL END
                WHERE id = ? AND post_status = 'pending'";
        return pdo_execute($sql, $status, $adminId, $status, $id);
    }

    public static function get_latest($limit)
    {
        $limit = max(0, (int)$limit);
        $sql = "SELECT posts.*,
            categories.id AS category_id,
            categories.category_name
            FROM posts
            INNER JOIN categories
            ON posts.category_id = categories.id
            WHERE post_status = 'published'
            ORDER BY published_at DESC
            LIMIT $limit";
        return pdo_query($sql);
    }

    public static function get_latest_filtered($limit, $display_category_id = null)
    {
        $limit = max(0, (int)$limit);
        $sql = "SELECT posts.*,
            categories.id AS category_id,
            categories.category_name
            FROM posts
            INNER JOIN categories
            ON posts.category_id = categories.id
            WHERE post_status = 'published'";
        if ($display_category_id !== null) {
            $category_id = (int)$display_category_id;
            $sql .= " AND posts.category_id = $category_id";
        }
        $sql .= " ORDER BY published_at DESC
            LIMIT $limit";
        return pdo_query($sql);
    }

    public static function login_request($username_or_email){
        $sql = "SELECT * from users WHERE username = ? OR email = ?";
        return pdo_query_one($sql, $username_or_email, $username_or_email);
    }
}
