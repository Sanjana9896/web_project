<div class="auth-card" id="forgotCard">
          <span class="eyebrow">ACCOUNT RECOVERY</span><h2>Forgot password?</h2><p class="muted">Enter your email to record a recovery request in this local demo.</p>
          <form id="forgotForm" method="post" action="a_app.php?page=forgot"><?= postFields($token, 'forgot') ?><label for="forgotEmail">Email address</label><div class="field"><span>✉</span><input id="forgotEmail" type="email" placeholder="you@example.com" required name="email" value="<?= e($values['email'] ?? '') ?>"></div><?= fieldError($errors, 'email') ?><button class="button button-primary full" type="submit">Continue <span>→</span></button></form>
        </div>
