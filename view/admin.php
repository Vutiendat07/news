<?php
/* Bố cục tham chiếu trang quản trị NovaTech của Vũ Văn Đạt. */
$activeSection = $section ?? 'overview';
$sectionNames = $sections ?? [];
$sectionTitle = $sectionNames[$activeSection] ?? 'Tổng quan';
$sectionIcons = ['overview' => 'fa-table-cells-large', 'posts' => 'fa-newspaper', 'users' => 'fa-users'];
$statusLabels = ['draft' => 'Bản nháp', 'pending' => 'Chờ duyệt', 'published' => 'Đã đăng', 'rejected' => 'Từ chối'];
$roleLabels = ['reader' => 'Độc giả', 'writer' => 'Tác giả', 'admin' => 'Quản trị viên'];
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($sectionTitle); ?> | BLOCK Admin</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin.css">
    <script src="https://kit.fontawesome.com/17e95093e3.js" crossorigin="anonymous"></script>
</head>
<body class="admin-page">
    <a class="admin-skip" href="#main-content">Đi đến nội dung</a>

    <aside class="admin-sidebar" aria-label="Điều hướng quản trị">
        <a class="admin-brand" href="?action=admin" aria-label="Tổng quan BLOCK">
            <span class="admin-brand-mark" aria-hidden="true">b.</span>
            <span>
                <strong>BLOCK</strong>
                <small>Không gian quản trị</small>
            </span>
        </a>

        <nav class="admin-nav" aria-label="Các mục quản trị">
            <?php foreach ($sectionNames as $key => $label) { ?>
                <a href="?action=admin&amp;section=<?= htmlspecialchars($key); ?>" <?= $activeSection === $key ? 'aria-current="page"' : ''; ?>>
                    <i class="fa-solid <?= htmlspecialchars($sectionIcons[$key]); ?>" aria-hidden="true"></i>
                    <span><?= htmlspecialchars($label); ?></span>
                </a>
            <?php } ?>
        </nav>
    </aside>

    <div class="admin-workspace">
        <header class="admin-topbar">
            <div class="admin-breadcrumb"><strong>BLOCK</strong><span aria-hidden="true">/</span><span><?= htmlspecialchars($sectionTitle); ?></span></div>
            <nav class="admin-top-actions" aria-label="Website và tài khoản">
                <a href="?action=home">Xem website</a>
                <a href="?action=run_logout">Đăng xuất</a>
            </nav>
        </header>

        <main class="admin-content" id="main-content" tabindex="-1">
            <div class="admin-intro">
                <h1><?= htmlspecialchars($sectionTitle); ?></h1>
                <?php if ($activeSection === 'overview') { ?>
                    <p>Theo dõi bài viết và người dùng của BLOCK.</p>
                <?php } ?>
            </div>

            <?php if (!empty($notice)) { ?>
                <p class="admin-notice" role="status"><?= htmlspecialchars($notice); ?></p>
            <?php } ?>

            <?php if ($activeSection === 'overview') {
                $allPosts = $posts ?? [];
                $pendingPosts = array_filter($allPosts, fn($post) => $post['post_status'] === 'pending');
                $publishedPosts = array_filter($allPosts, fn($post) => $post['post_status'] === 'published');
                $summaryCards = [
                    ['Tổng bài viết', count($allPosts), 'fa-newspaper'],
                    ['Chờ duyệt', count($pendingPosts), 'fa-clock'],
                    ['Đã đăng', count($publishedPosts), 'fa-circle-check'],
                    ['Người dùng', count($users ?? []), 'fa-users'],
                ];
            ?>
                <dl class="admin-summary">
                    <?php foreach ($summaryCards as [$label, $count, $icon]) { ?>
                        <div class="admin-metric">
                            <dt><?= htmlspecialchars($label); ?><i class="fa-solid <?= htmlspecialchars($icon); ?>" aria-hidden="true"></i></dt>
                            <dd><?= $count; ?></dd>
                        </div>
                    <?php } ?>
                </dl>

                <section class="admin-panel" aria-labelledby="pending-title">
                    <div class="admin-panel-header admin-panel-split">
                        <div>
                            <h2 id="pending-title">Bài chờ duyệt</h2>
                            <?php if (!$pendingPosts) { ?>
                                <p>Không có bài viết nào chờ duyệt.</p>
                            <?php } ?>
                        </div>
                        <a class="admin-link" href="?action=admin&amp;section=posts">Xem bài viết</a>
                    </div>
                    <?php if ($pendingPosts) { ?>
                        <ul class="admin-pending-list">
                            <?php foreach (array_slice($pendingPosts, 0, 5) as $post) { ?>
                                <li><a class="admin-link" href="?action=admin&amp;section=posts#post-<?= (int) $post['id']; ?>"><?= htmlspecialchars($post['post_title']); ?></a></li>
                            <?php } ?>
                        </ul>
                    <?php } ?>
                </section>
            <?php } elseif ($activeSection === 'posts') { ?>
                <section class="admin-panel" id="posts" aria-labelledby="posts-title">
                    <div class="admin-panel-header">
                        <h2 id="posts-title">Danh sách bài viết</h2>
                        <p>Bài chờ duyệt được đưa lên đầu danh sách.</p>
                    </div>
                    <div class="admin-table-wrap" role="region" aria-labelledby="posts-title" tabindex="0">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th scope="col">Bài viết</th>
                                    <th scope="col">Tác giả</th>
                                    <th scope="col">Trạng thái</th>
                                    <th scope="col">Kiểm duyệt</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($posts ?? []) as $post) { ?>
                                    <tr id="post-<?= (int) $post['id']; ?>">
                                        <th scope="row">
                                            <?php if ($post['post_status'] === 'published') { ?>
                                                <a class="admin-article" href="?action=view_post&amp;id=<?= (int) $post['id']; ?>">
                                                    <?= htmlspecialchars($post['post_title']); ?>
                                                </a>
                                            <?php } else { ?>
                                                <span class="admin-article"><?= htmlspecialchars($post['post_title']); ?></span>
                                            <?php } ?>
                                            <small><?= htmlspecialchars($post['category_name'] ?? 'Chưa phân loại'); ?></small>
                                            <?php if ($post['post_status'] === 'pending') { ?>
                                                <details class="admin-preview">
                                                    <summary>Đọc nội dung</summary>
                                                    <p><?= htmlspecialchars($post['post_content']); ?></p>
                                                </details>
                                            <?php } ?>
                                        </th>
                                        <td><?= htmlspecialchars($post['display_name'] ?? $post['username'] ?? '—'); ?></td>
                                        <td>
                                            <span class="admin-status admin-status-<?= htmlspecialchars($post['post_status']); ?>">
                                                <?= htmlspecialchars(($statusLabels[$post['post_status']] ?? $post['post_status'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($post['post_status'] === 'pending') { ?>
                                                <form class="admin-actions" method="post" action="?action=admin&amp;section=posts">
                                                    <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? ''); ?>">
                                                    <input type="hidden" name="operation" value="review_post">
                                                    <input type="hidden" name="id" value="<?= (int) $post['id']; ?>">
                                                    <button name="decision" value="approve">Duyệt</button>
                                                    <button class="admin-secondary" name="decision" value="reject">Từ chối</button>
                                                </form>
                                            <?php } else { ?>
                                                <span class="admin-muted">—</span>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                                <?php if (empty($posts)) { ?>
                                    <tr><td colspan="4">Chưa có bài viết.</td></tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php } elseif ($activeSection === 'users') { ?>
                <section class="admin-panel" id="users" aria-labelledby="users-title">
                    <div class="admin-panel-header">
                        <h2 id="users-title">Danh sách người dùng</h2>
                        <p>Đổi vai trò giữa Độc giả và Tác giả.</p>
                    </div>
                    <div class="admin-table-wrap" role="region" aria-labelledby="users-title" tabindex="0">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th scope="col">Tài khoản</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Vai trò</th>
                                    <th scope="col">Đổi vai trò</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($users ?? []) as $user) { ?>
                                    <tr>
                                        <th scope="row">
                                            <?= htmlspecialchars($user['display_name'] ?? $user['username'] ?? 'Người dùng #' . $user['id']); ?>
                                            <?php if (!empty($user['username'])) { ?>
                                                <small>@<?= htmlspecialchars($user['username']); ?></small>
                                            <?php } ?>
                                        </th>
                                        <td><?= htmlspecialchars($user['email'] ?? '—'); ?></td>
                                        <td><?= htmlspecialchars(($roleLabels[$user['role'] ?? ''] ?? '—')); ?></td>
                                        <td>
                                            <?php if (in_array($user['role'], ['reader', 'writer'], true)) { ?>
                                                <form class="admin-actions" method="post" action="?action=admin&amp;section=users">
                                                    <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? ''); ?>">
                                                    <input type="hidden" name="operation" value="change_role">
                                                    <input type="hidden" name="id" value="<?= (int) $user['id']; ?>">
                                                    <select name="role" aria-label="Vai trò của <?= htmlspecialchars($user['username'] ?? 'người dùng ' . $user['id']); ?>">
                                                        <option value="reader" <?= $user['role'] === 'reader' ? 'selected' : ''; ?>>Độc giả</option>
                                                        <option value="writer" <?= $user['role'] === 'writer' ? 'selected' : ''; ?>>Tác giả</option>
                                                    </select>
                                                    <button>Lưu</button>
                                                </form>
                                            <?php } else { ?>
                                                <span class="admin-muted">—</span>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php } ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php } ?>
        </main>
    </div>
</body>
</html>
