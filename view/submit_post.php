<?php /* Vũ Văn Đạt — Giao diện gửi bài chờ kiểm duyệt. */ ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gửi bài | BLOCK</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/account.css">
</head>
<body class="account-page">
<?php include('component/header.php'); ?>
<main class="account-layout container">
    <div class="account-intro">
        <h1>Gửi bài viết</h1>
        <p>Bài của bạn sẽ xuất hiện trên BLOCK sau khi quản trị viên duyệt.</p>
    </div>
    <section class="account-panel" aria-label="Soạn bài viết">
        <?php if ($sent) { ?><p role="status">Đã gửi bài cho quản trị viên. Bài đang chờ duyệt.</p><?php } ?>
        <?php if ($errors) { ?>
            <ul class="account-errors" role="alert">
                <?php foreach ($errors as $error) { ?><li><?= htmlspecialchars($error) ?></li><?php } ?>
            </ul>
        <?php } ?>
        <form method="post" class="account-form">
            <input type="hidden" name="token" value="<?= htmlspecialchars($_SESSION['writer_token']) ?>">
            <div class="account-field account-field-wide">
                <label for="title">Tiêu đề</label>
                <input id="title" name="title" maxlength="100" required value="<?= htmlspecialchars($title) ?>">
            </div>
            <div class="account-field account-field-wide">
                <label for="category">Chuyên mục</label>
                <select id="category" name="category_id" required>
                    <option value="">Chọn chuyên mục</option>
                    <?php foreach ($categories_db as $category) { ?>
                        <option value="<?= (int) $category['id'] ?>" <?= $categoryId === (int) $category['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['category_name']) ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <div class="account-field account-field-wide">
                <label for="content">Nội dung</label>
                <textarea id="content" name="content" rows="10" required><?= htmlspecialchars($content) ?></textarea>
            </div>
            <button class="account-submit">Gửi cho Admin duyệt</button>
        </form>
    </section>
</main>
<?php include('component/footer.php'); ?>
</body>
</html>
