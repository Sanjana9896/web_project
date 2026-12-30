<?php
 
?>
<div class="page-view" id="page-delivery">
  <div class="page-heading"><div><span class="eyebrow">DELIVERY MANAGEMENT</span><h1>Delivery orders</h1><p class="muted">Manage the queue and confirm customer handoffs.</p></div><span class="heading-decoration">▣</span></div>
  <details class="panel delivery-editor" <?= $deliveryEdit || $errors ? 'open' : '' ?>>
    <summary class="text-button"><?= $deliveryEdit ? 'Edit order' : '＋ Add delivery order' ?></summary>
    <form class="form-grid" method="post" action="a_app.php?page=delivery">
      <?= postFields($token, 'delivery-save') ?>
      <input type="hidden" name="id" value="<?= $deliveryEdit ? (int) $deliveryEdit['id'] : '' ?>">
      <?php foreach (['order_code' => 'Order code', 'customer_name' => 'Customer name', 'address' => 'Address', 'phone' => 'Phone', 'items' => 'Items'] as $key => $label): ?>
        <label><?= e($label) ?><input name="<?= e($key) ?>" value="<?= e($deliveryValues[$key] ?? '') ?>" required><?= fieldError($errors, $key) ?></label>
      <?php endforeach; ?>
      <label><?= $deliveryEdit ? 'New OTP (optional)' : 'Handoff OTP' ?><input name="otp" inputmode="numeric" maxlength="4" pattern="[0-9]{4}" autocomplete="off" <?= $deliveryEdit ? '' : 'required' ?>><?= fieldError($errors, 'otp') ?></label>
      <div class="wide-field form-end"><a class="text-button" href="a_app.php?page=delivery">Cancel</a><button class="button button-primary" type="submit">Save order →</button></div>
    </form>
  </details>
  <section class="panel table-panel">
    <div class="section-heading"><div><h2>Today's queue</h2><p class="muted"><?= count($orders) ?> delivery orders</p></div></div>
    <div class="delivery-list">
      <?php foreach ($orders as $order): ?>
        <article class="delivery-row">
          <div><span class="eyebrow">#<?= e($order['order_code']) ?></span><h3><?= e($order['customer_name']) ?></h3><p class="muted"><?= e($order['address']) ?></p></div>
          <div><span class="status-pill <?= $order['status'] === 'Delivered' ? 'status-active' : 'status-pending' ?>"><?= e($order['status']) ?></span>
          <a class="text-button" href="a_app.php?page=delivery&amp;order=<?= (int) $order['id'] ?>">View →</a></div>
        </article>
      <?php endforeach; ?>
      <?php if (!$orders): ?><p class="muted">No delivery orders yet.</p><?php endif; ?>
    </div>
  </section>
  <?php if ($deliveryOrder): ?>
  <section class="panel delivery-editor">
    <span class="eyebrow">ORDER #<?= e($deliveryOrder['order_code']) ?></span><h2><?= e($deliveryOrder['customer_name']) ?></h2>
    <p><b>Address</b> · <?= e($deliveryOrder['address']) ?></p>
    <p><b>Phone</b> · <a class="text-button" href="tel:<?= e(str_replace(' ', '', $deliveryOrder['phone'])) ?>"><?= e($deliveryOrder['phone']) ?></a></p>
    <p><b>Items</b> · <?= e($deliveryOrder['items']) ?></p>
    <div class="delivery-actions">
      <a class="button button-outline" href="a_app.php?page=delivery&amp;edit=<?= (int) $deliveryOrder['id'] ?>">Edit</a>
      <form method="post" action="a_app.php?page=delivery" data-confirm="Delete this order?">
        <?= postFields($token, 'delivery-delete') ?><input type="hidden" name="id" value="<?= (int) $deliveryOrder['id'] ?>">
        <button class="button button-outline" type="submit">Delete</button>
      </form>
    </div>
    <?php if ($deliveryOrder['status'] === 'Shipping'): ?>
    <form class="security-form" id="deliveryConfirm" method="post" action="a_app.php?page=delivery">
      <?= postFields($token, 'delivery-confirm') ?><input type="hidden" name="id" value="<?= (int) $deliveryOrder['id'] ?>">
      <label>Customer handoff OTP<input name="otp" inputmode="numeric" maxlength="4" pattern="[0-9]{4}" required></label>
      <p class="field-error" id="deliveryOtpError" role="alert"></p>
      <button class="button button-primary" type="submit">Confirm delivery →</button>
    </form>
    <?php endif; ?>
  </section>
  <?php endif; ?>
</div>

