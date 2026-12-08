<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($author['display_name']) ?> | BLOCK</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/profile.css">
    <link rel="stylesheet" href="css/profile_post.css">
</head>
<body>
<?php include('component/header.php'); ?>
<main class="container profile-page">
    <div class="profile-banner"><img class="banner-img" src="https://picsum.photos/id/1018/1600/400" alt=""></div>
    <div class="profile-info">
        <img class="profile-avatar" src="users_profile_picture/<?= rawurlencode($avatar) ?>" alt="">
        <h1 class="profile-display"><?= htmlspecialchars($author['display_name']) ?></h1>
        <div class="profile-username">@<?= htmlspecialchars($author['username']) ?></div>
        <?php if (!empty($author['bio'])) { ?><p class="profile-bio"><?= htmlspecialchars($author['bio']) ?></p><?php } ?>
        <div class="profile-stats">
            <?php if (!empty($author['location'])) { ?><span><?= htmlspecialchars($author['location']) ?></span><?php } ?>
            <?php if (!empty($author['created_at'])) { ?><span>Joined <?= htmlspecialchars(substr($author['created_at'], 0, 10)) ?></span><?php } ?>
        </div>
    </div>
    <nav class="profile-tabs" aria-label="Public profile">
        <a class="profile-tab active" href="?action=view_user_posts&amp;id=<?= (int) $author['id'] ?>&amp;tab=posts" aria-current="page">Posts (<?= count($posts) ?>)</a>
    </nav>
    <section class="profile-content" aria-label="Published posts">
        <?php include __DIR__ . '/profile/posts.php'; ?>
    </section>
</main>
<?php include('component/footer.php'); ?>
</body>
</html>
