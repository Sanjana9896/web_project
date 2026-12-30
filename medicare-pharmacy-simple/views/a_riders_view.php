<?php  ?>
<div class="page-view">
  <div class="page-heading"><div><span class="eyebrow">DELIVERY TEAM</span><h1>Delivery accounts</h1><p class="muted">Create a login for a delivery person.</p></div></div>
  <section class="panel staff-form-panel">
    <h2>Add delivery person</h2>
    <form class="form-grid" method="post" action="a_app.php?page=riders">
      <?= postFields($token, 'rider-create') ?>
      <label>Full name<input name="name" required value="<?= e($values['name'] ?? '') ?>"><?= fieldError($errors, 'name') ?></label>
      <label>Email<input name="email" type="email" required value="<?= e($values['email'] ?? '') ?>"><?= fieldError($errors, 'email') ?></label>
      <label>Username<input name="username" required autocomplete="off" value="<?= e($values['username'] ?? '') ?>"><?= fieldError($errors, 'username') ?></label>
      <label>Password<input name="password" type="password" required autocomplete="new-password"><?= fieldError($errors, 'password') ?></label>
      <div class="wide-field form-end"><span class="muted tiny">Use 8 or more characters with letters and numbers.</span><button class="button button-primary" type="submit">Create account →</button></div>
    </form>
  </section>
  <section class="panel table-panel"><h2>Delivery people</h2><div class="table-wrap"><table>
    <thead><tr><th>Name</th><th>Username</th><th>Email</th></tr></thead>
    <tbody><?php foreach ($riders as $rider): ?><tr><td><?= e($rider['name']) ?></td><td><?= e($rider['username']) ?></td><td><?= e($rider['email']) ?></td></tr><?php endforeach; ?></tbody>
  </table></div></section>
</div>
