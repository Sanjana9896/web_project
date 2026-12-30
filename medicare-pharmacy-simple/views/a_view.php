<?php require_once __DIR__ . '/helpers.php'; ?>
<?php if (isset($errorMessage)): $message = $errorMessage; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MediCare Pharmacy</title>
  <link rel="stylesheet" href="a_styles.css?v=back-navigation">
</head>
<body>
  <main class="main-content">
    <div class="panel" style="padding: 24px">
      <h1>MediCare Pharmacy</h1>
      <p><?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
      <a class="back-link" href="a_app.php">← Back to MediCare</a>
    </div>
  </main>
</body>
</html>
<?php return; endif; ?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#123b2a">
  <title>MediCare Pharmacy — Admin Console</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="a_styles.css?v=session-ajax">
</head>
<body>
  <div class="app-shell">
<?php if ($user): ?>
    <section class="workspace" id="workspace">
      <header class="topbar">
        <a class="brand" href="a_app.php?page=overview"><span class="brand-mark">✚</span><span><b>MediCare Pharmacy</b><small>ADMINISTRATOR CONSOLE</small></span></a>
        <div class="top-actions"><span class="live-status"><i></i> All systems healthy</span><button class="profile-chip" id="profileButton"><span class="avatar"><?= e(initials($user['name'])) ?></span><span><b id="profileName"><?= e($user['name']) ?></b><small>System administrator</small></span><span class="chevron">⌄</span></button><div class="profile-menu hidden" id="profileMenu"><form action="a_app.php" method="get"><input type="hidden" name="page" value="security"><button type="submit" name="tab" value="password">Account settings</button><button type="submit" name="tab" value="profile">Profile details</button><button type="submit" name="tab" value="sessions">Active sessions</button></form><form method="post" action="a_app.php"><?= postFields($token, 'logout') ?><button type="submit">Log out</button></form></div></div>
      </header>
      <nav class="main-nav" aria-label="Main navigation">
        <a class="nav-item<?= $page === 'overview' ? ' active' : '' ?>" href="a_app.php?page=overview"<?= $page === 'overview' ? ' aria-current="page"' : '' ?>><span>⌂</span> Overview</a>
        <a class="nav-item<?= $page === 'staff' ? ' active' : '' ?>" href="a_app.php?page=staff"<?= $page === 'staff' ? ' aria-current="page"' : '' ?>><span>♧</span> Staff enrollment</a>
        <a class="nav-item<?= $page === 'prescriptions' ? ' active' : '' ?>" href="a_app.php?page=prescriptions"<?= $page === 'prescriptions' ? ' aria-current="page"' : '' ?>><span>▤</span> Prescription review <i class="nav-count"><?= (int) $counts['pending'] ?></i></a>
        <a class="nav-item<?= $page === 'customers' ? ' active' : '' ?>" href="a_app.php?page=customers"<?= $page === 'customers' ? ' aria-current="page"' : '' ?>><span>♙</span> Customer directory</a>
        <a class="nav-item<?= $page === 'riders' ? ' active' : '' ?>" href="a_app.php?page=riders"><span>♧</span> Delivery accounts</a>
        <a class="nav-item" href="d_rider.php"><span>▣</span> Delivery interface</a>
        <a class="nav-item" href="salesperson/"><span>▣</span> Salesperson interface</a>
        <a class="nav-item<?= $page === 'delivery' ? ' active' : '' ?>" href="a_app.php?page=delivery"<?= $page === 'delivery' ? ' aria-current="page"' : '' ?>><span>▣</span> Delivery orders</a>
        <a class="nav-item<?= $page === 'security' ? ' active' : '' ?>" href="a_app.php?page=security"<?= $page === 'security' ? ' aria-current="page"' : '' ?>><span>⌑</span> Account &amp; security</a>
      </nav>
      <main class="main-content">
        <div class="page-back">
          <?php if ($page === 'overview'): ?>
          <form method="post" action="a_app.php"><?= postFields($token, 'logout') ?><button class="back-link" type="submit">← Back to login (log out)</button></form>
          <?php else: ?>
          <a class="back-link" href="a_app.php?page=overview">← Back to dashboard</a>
          <?php endif; ?>
        </div>
<?php if ($page === 'overview'): ?>
<?php require __DIR__ . '/a_overview_view.php'; ?>
<?php elseif ($page === 'staff'): ?>
<?php require __DIR__ . '/a_staff_view.php'; ?>
<?php elseif ($page === 'prescriptions'): ?>
<?php require __DIR__ . '/a_prescriptions_view.php'; ?>
<?php elseif ($page === 'customers'): ?>
<?php require __DIR__ . '/a_customers_view.php'; ?>
<?php elseif ($page === 'riders'): ?>
<?php require __DIR__ . '/a_riders_view.php'; ?>
<?php elseif ($page === 'delivery'): ?>
<?php require __DIR__ . '/a_delivery_view.php'; ?>
<?php elseif ($page === 'security'): ?>
<?php require __DIR__ . '/a_security_view.php'; ?>
<?php endif; ?>
      </main>
    </section>
<?php else: ?>
<section class="auth-screen" id="authScreen" aria-label="Sign in">
      <div class="auth-art">
        <div class="art-top"><span class="brand-mark">✚</span><span>MEDICARE<br><small>PHARMACY</small></span></div>
        <div class="art-copy"><span class="eyebrow">CARE THAT CONNECTS</span><h1>Better health,<br>closer to home.</h1><p>Your pharmacy, your people, all in one place.</p></div>
        <div class="art-pills"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
        <span class="art-note">A little care goes a long way.</span>
      </div>
      <div class="auth-panel">
        <div class="auth-content">
        <div class="page-back auth-back">
          <?php if ($page === 'login'): ?>
          <button class="back-link" type="button" disabled title="First page">← Back</button>
          <?php else: ?>
          <a class="back-link" href="a_app.php?page=login">← Back to login</a>
          <?php endif; ?>
        </div>
        <div class="auth-mobile-brand"><span class="brand-mark">✚</span><b>MediCare Pharmacy</b></div>
<?php if ($page === 'login'): ?>
<?php require __DIR__ . '/a_login_view.php'; ?>
<?php elseif ($page === 'register'): ?>
<?php require __DIR__ . '/a_register_view.php'; ?>
<?php else: ?>
<?php require __DIR__ . '/a_forgot_view.php'; ?>
        <?php endif; ?>
        </div>
      </div>
    </section>
<?php endif; ?>
    <div class="toast<?= $message !== '' ? ' show' : '' ?>" id="toast" role="status" aria-live="polite"><?= e($message) ?></div>
  </div>
  <script src="a_app.js?v=admin-delivery"></script>
</body>
</html>
