<?php require VIEW_PATH . '/shared/head.php'; ?>

<div class="login-wrapper d-flex align-items-center justify-content-center min-vh-100">

    <div class="login-card card shadow-lg border-0">

        <!-- Logo / Branding -->
        <div class="card-header text-center py-4 border-0 bg-primary text-white rounded-top">
            <div class="login-logo mb-2">
                <i class="bi bi-mortarboard-fill fs-1"></i>
            </div>
            <h4 class="fw-bold mb-0"><?= e(APP_NAME) ?></h4>
            <p class="mb-0 opacity-75 small"><?= __('login_title') ?></p>
        </div>

        <div class="card-body p-4">

            <!-- Flash Messages -->
            <?php foreach ($flash as $msg): ?>
            <div class="alert alert-<?= $msg['type'] === 'error' ? 'danger' : e($msg['type']) ?> alert-dismissible fade show py-2" role="alert">
                <i class="bi bi-<?= $msg['type'] === 'success' ? 'check-circle' : 'exclamation-triangle' ?>-fill me-1"></i>
                <?= e($msg['message']) ?>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
            </div>
            <?php endforeach; ?>

            <!-- Login Form -->
            <form method="POST" action="<?= APP_URL ?>/login" novalidate>
                <input type="hidden" name="_token" value="<?= e($csrf) ?>">

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-medium">
                        <i class="bi bi-envelope me-1"></i><?= __('email') ?>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control form-control-lg"
                        placeholder="you@school.edu"
                        value="<?= e($_POST['email'] ?? '') ?>"
                        autocomplete="email"
                        required
                        autofocus>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-medium">
                        <i class="bi bi-lock me-1"></i><?= __('password') ?>
                    </label>
                    <div class="input-group">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-control form-control-lg"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword"
                                aria-label="Toggle password visibility">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember & Forgot -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember" name="remember">
                        <label class="form-check-label small" for="remember">
                            <?= __('remember_me') ?>
                        </label>
                    </div>
                    <a href="#" class="small text-decoration-none"><?= __('forgot_password') ?></a>
                </div>

                <!-- Submit -->
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-2"></i><?= __('login') ?>
                    </button>
                </div>
            </form>
        </div>

        <!-- Language selector -->
        <div class="card-footer text-center border-0 bg-transparent pb-4">
            <div class="d-inline-flex gap-2 align-items-center">
                <i class="bi bi-globe2 text-muted small"></i>
                <?php foreach (['en' => 'English', 'ar' => 'العربية'] as $code => $label): ?>
                <a href="?lang=<?= $code ?>"
                   class="small text-decoration-none <?= LANG === $code ? 'fw-bold text-primary' : 'text-muted' ?>">
                    <?= $label ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

    </div><!-- /login-card -->
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Password visibility toggle
    document.getElementById('togglePassword').addEventListener('click', function() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('eyeIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });
</script>
</body>
</html>
