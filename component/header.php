<link rel="stylesheet" href="css/header.css">
<?php
if (!isset($categories_db)) {
  $categories_db = category_model::get_all_from_db();
}
?>
<header>
  <div class="container header-bar">
    <div class="header-left">
      <?php if(isset($_SESSION['user'])): ?>
      <?php // Vũ Văn Đạt — Liên kết đến Profile. ?>
      <a href="?action=profile" class="header-user" aria-label="My profile">
        <img class="header-avatar" src="users_profile_picture/<?= rawurlencode(basename($_SESSION['user']['profile_picture'] ?? 'default_picture_greyed.jpg')); ?>" alt="">
        <span class="header-name"><strong><?= htmlspecialchars($_SESSION['user']['display_name'] ?? ''); ?></strong> | @<?= htmlspecialchars($_SESSION['user']['username'] ?? ''); ?></span>
      </a>
      <?php if (($_SESSION['user']['role'] ?? '') === 'admin') { ?>
        <a href="?action=admin" class="btn blacken">Admin</a>
      <?php } elseif (($_SESSION['user']['role'] ?? '') === 'writer') { ?>
        <a href="?action=submit_post" class="btn blacken">Gửi bài</a>
      <?php } ?>
      <a href="?action=run_logout" class="header-logout">Log out</a>
      <?php else: ?>
        <i class="fa-regular fa-circle-user"></i>
        <a href="?action=view_login" class="btn">Login</a>
        <?php // Vũ Văn Đạt — Liên kết đến trang Đăng ký. ?>
        <a href="?action=register" class="btn blacken">Register</a>
      <?php endif; ?>

    </div>
    <a href="?action=home">
      <div class="logo">BLOCK</div>
    </a>
    <div class="header-right">
      <button class="icon-btn" aria-label="Search and menu">
        <i class="fa-brands fa-sistrix"></i>
        <i class="fa-solid fa-bars-staggered"></i>
      </button>
    </div>
  </div>
</header>
<nav class="topic-nav">
  <div class="container">
    <a href="?action=home" class="topic">Home</a>
    <?php foreach ($categories_db as $category) { ?>
      <a href="#" class="topic"><?= $category['category_name']; ?></a>
    <?php } ?>
  </div>
</nav>