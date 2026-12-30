<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediCare Delivery</title>
  <link rel="stylesheet" href="d_rider-style.css?v=back-navigation">
</head>
<body>
<div class="container">
<?php if ($page === 'details' && $order): ?>
  <div class="top-header">
    <div class="row"><div class="left-col"><span class="header-subtitle">ORDER #<?= h($order['order_code']) ?></span></div><div class="right-col"><a href="d_rider.php" class="back-btn" aria-label="Back to queue">← Back</a></div></div>
    <h2 class="header-title"><?= h(strtoupper($order['customer_name'])) ?></h2>
  </div>
  <div class="page-body">
    <?php if ($message): ?><div class="msg-success"><?= h($message) ?></div><?php endif; ?>
    <a href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= rawurlencode($order['address']) ?>" target="_blank" rel="noopener noreferrer" class="map-box"><div class="pin-icon">📍</div><span class="map-hint">Get Directions</span></a>
    <div class="card">
      <?php foreach (['Address' => 'address', 'Phone' => 'phone', 'Items' => 'items'] as $label => $field): ?>
      <div class="info-row"><div class="info-left"><?= $label ?></div><div class="info-right"><?= h($order[$field]) ?></div></div>
      <?php endforeach; ?>
    </div>
    <div class="status-heading">STATUS</div>
    <span class="badge <?= $order['status'] === 'Delivered' ? 'badge-delivered' : 'badge-shipping' ?>"><?= h($order['status']) ?></span>
    <?php if ($order['status'] === 'Shipping'): ?><a class="btn-green" href="d_rider.php?page=confirm&amp;id=<?= $id ?>" style="margin-top:16px">Confirm Delivery →</a><?php endif; ?>
    <a class="btn-outline" href="tel:<?= h(str_replace(' ', '', $order['phone'])) ?>">Call Customer</a>
  </div>
<?php elseif ($page === 'confirm' && $order): ?>
  <div class="top-header">
    <div class="row"><div class="left-col"><span class="header-subtitle">ORDER #<?= h($order['order_code']) ?></span></div><div class="right-col"><a aria-label="Back to order details" class="back-btn" href="d_rider.php?page=details&amp;id=<?= $id ?>">← Back</a></div></div>
    <h2 class="header-title-serif">Confirm Handoff</h2>
  </div>
  <div class="page-body">
    <?php if ($order['status'] === 'Delivered'): ?><div class="msg-success">This order is already delivered.</div><a class="btn-green" href="d_rider.php">Back to Today's Queue</a>
    <?php else: ?>
    <div class="otp-notice">Enter the 4-digit customer OTP to confirm delivery.</div>
    <form id="otpForm" method="post" action="d_rider.php">
      <input type="hidden" name="token" value="<?= h($token) ?>"><input type="hidden" name="action" value="confirm"><input type="hidden" name="id" value="<?= $id ?>">
      <div class="card">
        <div class="slip-title">ORDER PICKUP SLIP</div>
        <div class="slip-order">#<?= h($order['order_code']) ?> · <?= h($order['customer_name']) ?></div>
        <div class="dashed-line"></div><div class="slip-title">ENTER 4-DIGIT OTP</div>
        <div class="otp-inputs-row"><input type="text" name="otp" class="otp-box" inputmode="numeric" maxlength="4" pattern="[0-9]{4}" required autocomplete="one-time-code"></div>
        <span class="error" id="otpError" role="alert"></span>
      </div>
      <button type="submit" class="btn-green">Confirm OTP</button>
    </form>
    <?php endif; ?>
  </div>
<?php else: ?>
  <div class="top-header">
    <div class="row"><div class="left-col"><span class="header-subtitle">GOOD MORNING</span></div><div class="right-col"><span class="assigned-pill"><?= count($orders) ?> assigned</span></div></div>
    <div class="row header-second-row"><div class="left-col"><h2 class="header-title"><?= h($user['name']) ?></h2></div></div>
    <?php if ($user['role'] === 'admin'): ?><a href="a_app.php?page=overview" class="back-btn">← Back to dashboard</a>
    <?php else: ?>
    <form method="post" action="d_rider.php"><input type="hidden" name="token" value="<?= h($token) ?>"><input type="hidden" name="action" value="logout"><button class="back-btn rider-back" type="submit">← Back to login</button></form>
    <?php endif; ?>
  </div>
  <div class="page-body">
    <?php if ($message): ?><div class="msg-success"><?= h($message) ?></div><?php endif; ?>
    <div class="queue-label">TODAY'S QUEUE</div>
    <?php foreach ($orders as $item): ?>
    <div class="card">
      <div class="row"><div class="left-col"><div class="order-code">#<?= h($item['order_code']) ?></div><div class="customer-name"><?= h($item['customer_name']) ?></div></div>
      <div class="right-col"><span class="badge <?= $item['status'] === 'Delivered' ? 'badge-delivered' : 'badge-shipping' ?>"><?= h($item['status']) ?></span></div></div>
      <div class="address-text"><?= h($item['address']) ?></div><div class="dashed-line"></div>
      <div class="row"><div class="left-col"><span class="time-text"><?= $item['status'] === 'Delivered' ? 'Delivered' : 'Ready for drop-off' ?></span></div>
      <div class="right-col"><a class="view-link" href="d_rider.php?page=details&amp;id=<?= (int) $item['id'] ?>">View →</a></div></div>
    </div>
    <?php endforeach; ?>
    <?php if (!$orders): ?><p>No orders found.</p><?php endif; ?>
  </div>
<?php endif; ?>
  <form method="post" action="d_rider.php" style="padding:0 18px">
    <input type="hidden" name="token" value="<?= h($token) ?>"><input type="hidden" name="action" value="logout">
    <button class="btn-outline" type="submit">Logout</button>
  </form>
  <div class="bottom-strip"></div>
</div>
<script src="delivery/d_app.js?v=1" defer></script>
</body>
</html>
