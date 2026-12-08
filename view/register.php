<?php /* Vũ Văn Đạt — Giao diện Đăng ký tài khoản. */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an account | BLOCK</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/account.css">
    <script src="https://kit.fontawesome.com/17e95093e3.js" crossorigin="anonymous"></script>
</head>
<body class="account-page">
    <?php include('component/header.php'); ?>

    <main class="account-layout container">
        <div class="account-intro">
            <h1>Create an account</h1>
            <p>Already have an account? <a class="account-link" href="?action=view_login">Sign in</a></p>
        </div>

        <div class="account-panel">
            <?php if (!empty($errors)) { ?>
                <ul class="account-errors" role="alert">
                    <?php foreach ($errors as $error) { ?>
                        <li><?= htmlspecialchars($error); ?></li>
                    <?php } ?>
                </ul>
            <?php } ?>

            <form class="account-form" method="post" action="?action=register">
                <div class="account-field">
                    <label for="display-name">Display name</label>
                    <input id="display-name" name="display_name" type="text" autocomplete="nickname"
                           maxlength="100" value="<?= htmlspecialchars($displayName ?? ''); ?>" required>
                </div>

                <div class="account-field">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" autocomplete="username"
                           pattern="[A-Za-z0-9_]{3,30}" minlength="3" maxlength="30"
                           aria-describedby="username-hint" value="<?= htmlspecialchars($username ?? ''); ?>" required>
                    <small id="username-hint">3–30 letters, numbers or underscores.</small>
                </div>

                <div class="account-field account-field-wide">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" autocomplete="email"
                           maxlength="254" value="<?= htmlspecialchars($email ?? ''); ?>" required>
                </div>

                <div class="account-field">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password"
                           aria-describedby="password-hint" minlength="8" required>
                    <small id="password-hint">At least 8 characters.</small>
                </div>

                <div class="account-field">
                    <label for="password-confirmation">Confirm password</label>
                    <input id="password-confirmation" name="password_confirmation" type="password"
                           autocomplete="new-password" minlength="8" required>
                </div>

                <button class="account-submit" type="submit">Create account</button>
            </form>
        </div>
    </main>

    <?php include('component/footer.php'); ?>
</body>
</html>
