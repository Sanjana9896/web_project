<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5faf7">
  <title>Medicare — Salesperson portal</title>
  <link rel="stylesheet" href="./s_styles.css">
</head>
<body>
<div class="app">
  <aside class="sidebar">
    <div class="brand">
      <div class="brandmark">
        M+
      </div>
      <div>
        <strong>
          Medicare
        </strong>
        <small>
          Salesperson portal
        </small>
      </div>
    </div>
    <nav class="nav" id="nav">
      <div class="nav-label">
        OVERVIEW
      </div>
      <a class="active" href="#dashboard" onclick="go('dashboard');return false">
        <span class="icon">
          ▦
        </span>
        Dashboard
      </a>
      <div class="nav-label" style="margin-top:8px">
        WORKSPACE
      </div>
      <a href="#inventory" onclick="go('inventory');return false">
        <span class="icon">
          ◉
        </span>
        Medicine inventory
      </a>
      <a href="#pending" onclick="go('pending');return false">
        <span class="icon">
          ☷
        </span>
        Paid pending orders
        <span class="badge">
          7
        </span>
      </a>
      <a href="#process" onclick="go('process');return false">
        <span class="icon">
          ☑
        </span>
        Process order
      </a>
      <a href="#delivery" onclick="go('delivery');return false">
        <span class="icon">
          ♧
        </span>
        Delivery handoff
        <span class="badge">
          3
        </span>
      </a>
    </nav>
    <div class="user">
      <div class="avatar">SP</div>
      <div>
        <strong>
          <?= e($user['name']) ?>
        </strong>
        <small>
          Salesperson portal
        </small>
      </div>
    </div>
  </aside>
  <main class="main">
    <header class="topbar">
      <div class="crumb">
        <small id="crumbLabel">
          Overview
        </small>
        <strong id="crumbTitle">
          Dashboard
        </strong>
      </div>
      <label class="search">
        <span>
          ⌕
        </span>
        <input id="search" placeholder="Search medicine or order..." aria-label="Search medicine or order">
      </label>
      <button type="button" class="topbtn" id="salesBack" onclick="goBack()" hidden>Back</button>
      <form id="salesLogout" method="post" action="s_process.php"><input type="hidden" name="action" value="logout"><input type="hidden" name="token" value="<?= e($_SESSION['token']) ?>"><button class="topbtn" type="submit">Log out</button></form>
      <button class="topbtn" title="Notifications" onclick="toast('You are all caught up')">
        ♧
        <i class="dot">
        </i>
      </button>
      <div class="avatar">SP</div>
    </header>
    <section class="content" id="content">
    </section>
  </main>
</div>
<div id="toastHost">
</div>
  <script id="salesData" type="application/json"><?= json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
  <script src="./s_app.js" defer></script>
</body>
</html>
