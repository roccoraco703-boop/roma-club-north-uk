<div class="auth-shell">
    <form method="post" action="/login" class="form-panel">
        <h1 class="h3 mb-3">Accesso</h1>
        <?php if (!empty($error)): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <div class="mb-3">
            <label class="form-label" for="login">Email o username</label>
            <input class="form-control" id="login" name="login" autocomplete="username" required>
        </div>
        <div class="mb-3">
            <label class="form-label" for="password">Password</label>
            <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <button class="btn btn-primary w-100">Entra</button>
        <p class="text-muted small mt-3 mb-0">Admin iniziale: admin / admin123</p>
    </form>
</div>
