<div class="auth-card" id="registerCard">
          <span class="eyebrow">GET STARTED</span><h2>Create your account</h2><p class="muted">Set up your pharmacy admin profile.</p>
          <form id="registerForm" method="post" action="a_app.php?page=register"><?= postFields($token, 'register') ?>
            <label for="regName">Full name</label><div class="field"><span>♙</span><input id="regName" placeholder="Your full name" required name="name" value="<?= e($values['name'] ?? '') ?>"></div><?= fieldError($errors, 'name') ?>
            <label for="regEmail">Email address</label><div class="field"><span>✉</span><input id="regEmail" type="email" placeholder="you@example.com" required name="email" value="<?= e($values['email'] ?? '') ?>"></div><?= fieldError($errors, 'email') ?>
            <label for="regUsername">Username</label><div class="field"><span>@</span><input id="regUsername" placeholder="e.g. medicare_admin" required name="username" autocomplete="username" aria-describedby="registerUsernameHint" value="<?= e($values['username'] ?? '') ?>"></div><small class="muted tiny" id="registerUsernameHint">3–40 letters, numbers or underscores.</small><?= fieldError($errors, 'username') ?>
            <label for="regPassword">Password</label><div class="field"><span>⌑</span><input id="regPassword" type="password" placeholder="Create a password" required name="password" autocomplete="new-password" aria-describedby="registerPasswordHint"></div><small class="muted tiny" id="registerPasswordHint">At least 8 characters, with letters and numbers.</small><?= fieldError($errors, 'password') ?>
            <label class="check-label terms"><input type="checkbox" name="terms" value="1" required <?= !empty($values['terms']) ? 'checked' : '' ?>> I agree to the <a href="#terms" title="Use this classroom demo with sample data.">Terms &amp; Conditions</a></label><?= fieldError($errors, 'terms') ?>
            <button class="button button-primary full" type="submit">Create account <span>→</span></button>
          </form>
        </div>
