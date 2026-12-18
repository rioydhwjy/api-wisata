<?php
/** @var string|null $error */
/** @var bool $passwordConfigured */
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tapak Wisata | Operator</title>
    <style>
        :root { color-scheme: light; font-family: "Trebuchet MS", "Segoe UI", sans-serif; color: #233531; background: #f3f0e7; }
        * { box-sizing: border-box; }
        body { display: grid; min-height: 100vh; margin: 0; place-items: center; padding: 22px; }
        main { width: min(100%, 430px); padding: 32px; border: 1px solid #d7d2c6; background: #fffdf8; }
        .mark { color: #16756f; font-family: Georgia, serif; font-size: 1.3rem; font-weight: 700; }
        h1 { margin: 34px 0 8px; font-family: Georgia, serif; font-size: 2.1rem; font-weight: 500; }
        p { color: #687871; line-height: 1.55; }
        label { display: block; margin: 24px 0 7px; font-size: .83rem; font-weight: 700; }
        input, button { width: 100%; min-height: 46px; padding: 10px 12px; border: 1px solid #cbcfc5; border-radius: 3px; font: inherit; }
        button { margin-top: 15px; border-color: #dc684a; background: #dc684a; color: white; font-weight: 750; cursor: pointer; }
        .error { padding: 10px; border-left: 3px solid #dc684a; background: #fae9e2; color: #8c3d2c; }
        @media (max-width: 480px) { main { padding: 24px; } }
    </style>
</head>
<body>
<main>
    <span class="mark">tapak / wisata index</span>
    <h1>Ruang kerja wisata</h1>
    <p>Masuk untuk mengelola tempat, pengunjung, dan rating.</p>
    <?php if (! $passwordConfigured): ?>
        <p class="error">Atur APP_ADMIN_PASSWORD minimal 16 karakter pada environment server.</p>
    <?php elseif (is_string($error) && $error !== ''): ?>
        <p class="error" role="alert"><?= esc($error) ?></p>
    <?php endif ?>
    <form method="post" action="<?= esc(site_url('login'), 'attr') ?>">
        <?= csrf_field() ?>
        <label for="password">Kata sandi operator</label>
        <input id="password" name="password" type="password" autocomplete="current-password" required>
        <button type="submit">Masuk ke Tapak</button>
    </form>
</main>
</body>
</html>