<?php
$usernameError = error('username');
$passwordError = error('password');
?>
<span class="auth-kicker">
    <span class="auth-kicker-dot" aria-hidden="true"></span>
    Akses administrator
</span>
<h2 class="auth-title">Selamat datang</h2>
<p class="auth-subtitle">Masuk ke panel administrasi sekolah untuk melanjutkan.</p>

<form method="post" action="<?= e(route('login')) ?>" novalidate>
    <?= csrf_field() ?>

    <div class="auth-field">
        <label for="username" class="form-label">Username</label>
        <div class="auth-input">
            <i class="bi bi-person" aria-hidden="true"></i>
            <input
                type="text"
                class="form-control <?= e(error_class('username')) ?>"
                id="username"
                name="username"
                value="<?= e(old('username')) ?>"
                placeholder="Masukkan username"
                autocomplete="username"
                autofocus
                required
                <?php if ($usernameError !== ''): ?>aria-invalid="true" aria-describedby="username-error"<?php endif; ?>
            >
        </div>
        <?php if ($usernameError !== ''): ?>
            <div class="auth-error" id="username-error">
                <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                <span><?= e($usernameError) ?></span>
            </div>
        <?php endif; ?>
    </div>

    <div class="auth-field">
        <label for="password" class="form-label">Password</label>
        <div class="auth-input has-toggle">
            <i class="bi bi-lock" aria-hidden="true"></i>
            <input
                type="password"
                class="form-control <?= e(error_class('password')) ?>"
                id="password"
                name="password"
                placeholder="Masukkan password"
                autocomplete="current-password"
                required
                <?php if ($passwordError !== ''): ?>aria-invalid="true" aria-describedby="password-error"<?php endif; ?>
            >
            <button type="button" class="password-toggle" data-toggle-password="#password" aria-label="Tampilkan password">
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
        </div>
        <?php if ($passwordError !== ''): ?>
            <div class="auth-error" id="password-error">
                <i class="bi bi-exclamation-circle" aria-hidden="true"></i>
                <span><?= e($passwordError) ?></span>
            </div>
        <?php endif; ?>
    </div>

    <button type="submit" class="auth-submit">
        <span>Masuk ke panel</span>
        <i class="bi bi-arrow-right" aria-hidden="true"></i>
    </button>

    <?php if (APP_DEBUG): ?>
        <div class="demo-box">
            <i class="bi bi-info-circle" aria-hidden="true"></i>
            <span>Akun demo: <code>admin</code> / <code>admin123</code></span>
        </div>
    <?php endif; ?>
</form>
