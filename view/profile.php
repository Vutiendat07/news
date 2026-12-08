<?php /* Vũ Văn Đạt — Giao diện trang Profile. */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My profile | BLOCK</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/account.css">
    <script src="https://kit.fontawesome.com/17e95093e3.js" crossorigin="anonymous"></script>
</head>
<body class="account-page">
    <?php include('component/header.php'); ?>

    <main class="account-layout container">
        <div class="account-intro">
            <h1>My profile</h1>
            <div class="profile-identity">
                <img class="profile-avatar" width="64" height="64"
                     src="users_profile_picture/<?= rawurlencode($avatar ?? 'default_picture_greyed.jpg'); ?>"
                     alt="Profile picture">
                <div class="profile-name">
                    <strong><?= htmlspecialchars($profile['display_name'] ?? ''); ?></strong>
                    <p class="profile-handle">@<?= htmlspecialchars($profile['username'] ?? ''); ?></p>
                </div>
            </div>
        </div>

        <section class="account-panel profile-panel" aria-labelledby="profile-details-title">
            <h2 id="profile-details-title">Account details</h2>
            <dl class="profile-details">
                <div class="profile-detail">
                    <dt>Email</dt>
                    <dd><?= htmlspecialchars($profile['email'] ?? ''); ?></dd>
                </div>
                <div class="profile-detail">
                    <dt>Role</dt>
                    <dd><?= htmlspecialchars(ucfirst($profile['role'] ?? '')); ?></dd>
                </div>
            </dl>
            <p><a class="account-link" href="?action=view_profile&amp;id=<?= (int) $_SESSION['user']['id'] ?>">View public profile and posts</a></p>
        </section>
    </main>

    <?php include('component/footer.php'); ?>
</body>
</html>
