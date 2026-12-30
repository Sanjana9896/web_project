<div class="auth-card" id="loginCard">
          <span class="eyebrow">ADMIN PORTAL</span><h2>Welcome back</h2><p class="muted">Sign in to manage your pharmacy.</p>
          <form id="loginForm" method="post" action="a_app.php?page=login"><?= postFields($token, 'login') ?>
            <p class="field-error ajax-message" data-login-error="form" role="alert"></p>
            <label for="loginName">Username</label><div class="field"><span>♙</span><input id="loginName" name="username" type="text" placeholder="e.g. admin" autocomplete="username" autocapitalize="none" spellcheck="false" aria-describedby="loginNameError" required value="<?= e($values['username'] ?? '') ?>"></div><small class="field-error ajax-message" id="loginNameError" data-login-error="username" role="alert"><?= e($errors['username'] ?? '') ?></small>
            <label for="loginPassword">Password</label><div class="field"><span>⌑</span><input id="loginPassword" name="password" type="password" placeholder="Enter your password" autocomplete="current-password" aria-describedby="loginPasswordError" required><button class="show-password" type="button" aria-label="Show password">◉</button></div><small class="field-error ajax-message" id="loginPasswordError" data-login-error="password" role="alert"><?= e($errors['password'] ?? '') ?></small>
            <div class="form-meta"><label class="check-label"><input type="checkbox" name="remember" value="1" <?= !empty($values['remember']) ? 'checked' : '' ?>> Remember me for 30 days</label><a class="text-button" type="button" href="a_app.php?page=forgot">Forgot password?</a></div>
            <button class="button button-primary full" type="submit">Sign in <span>→</span></button>
          </form>
          <p class="auth-switch">New to MediCare? <a class="text-button" type="button" href="a_app.php?page=register">Create an account</a></p>
          <p class="secure-note"><span>✦</span> Your workspace is private and secure</p>
        </div>
