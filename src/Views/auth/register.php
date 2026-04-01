<?php $pageTitle = 'Register — TaskFlow'; require ROOT_PATH . '/src/Views/layout.php'; ?>

<style>
.auth-wrap { max-width: 400px; margin: 4rem auto; }
.auth-logo { font-family: 'Syne', sans-serif; font-size: 2.5rem; font-weight: 800; text-align: center; margin-bottom: 0.25rem; }
.auth-logo span { color: var(--accent); }
.auth-sub { text-align: center; color: var(--muted); margin-bottom: 2.5rem; font-size: 13px; }
.auth-footer { text-align: center; margin-top: 1.5rem; color: var(--muted); font-size: 13px; }
.auth-footer a { color: var(--accent); }
</style>

<div class="auth-wrap">
    <div class="auth-logo">Task<span>Flow</span></div>
    <p class="auth-sub">Create your account</p>

    <?php if ($error): ?>
        <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="card">
        <form method="POST" action="<?= BASE_URL ?>/register">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="John Doe" required autofocus>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="min. 6 characters" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:0.5rem;">
                Create Account
            </button>
        </form>
    </div>

    <p class="auth-footer">Already have an account? <a href="<?= BASE_URL ?>/login">Sign in</a></p>
</div>

<?php require ROOT_PATH . '/src/Views/layout_end.php'; ?>
