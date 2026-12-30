<div class="page-view" id="page-customers">
          <div class="page-heading"><div><span class="eyebrow">PEOPLE FIRST</span><h1>Customer directory</h1><p class="muted">A quick look at the people who trust your pharmacy.</p></div><span class="heading-decoration">♙</span></div>
  <section class="directory-summary">
    <div><span class="summary-icon">♙</span><span><small>REGISTERED CUSTOMERS</small><b id="customerCount"><?= (int) $counts['customers'] ?></b></span></div>
    <span class="summary-divider"></span><div class="summary-growth"><b>+8.4%</b><small>new customers this month · sample</small></div>
    <div class="summary-art">✳</div>
  </section>
  <section class="panel customers-panel">
    <div class="section-heading customer-tools">
      <div><h2>All customers</h2><p class="muted">Search by name, mobile or email</p></div>
      <form method="get" action="a_app.php" class="directory-search" id="customerSearchForm">
        <input type="hidden" name="page" value="customers">
        <div class="search-field"><button class="search-submit" type="submit" aria-label="Search customers">⌕</button><input id="customerSearch" name="q" type="search" aria-label="Search customers" placeholder="Search customers..." value="<?= e($search) ?>"><kbd>⌘ K</kbd></div>
      </form>
    </div>
    <p class="field-error ajax-message" id="customerSearchError" role="status"></p>
    <div class="table-wrap" id="customerTable">
      <table><thead><tr><th>CUSTOMER</th><th>MOBILE</th><th>EMAIL ADDRESS</th><th>TOTAL ORDERS</th><th></th></tr></thead>
        <tbody id="customerRows">
          <?php foreach ($customers as $index => $customer): ?>
            <tr>
              <td><span class="table-person"><i class="<?= ['', 'avatar-lilac', 'avatar-amber', 'avatar-rose', 'avatar-blue'][$index % 5] ?>"><?= e(initials($customer['name'])) ?></i><span><b><?= e($customer['name']) ?></b><small>Customer since <?= e(date('M Y', strtotime($customer['joined_on']))) ?></small></span></span></td>
              <td><?= e($customer['mobile']) ?></td><td><?= e($customer['email']) ?></td>
              <td><span class="order-count"><?= (int) $customer['total_orders'] ?></span></td>
              <td><details class="record-menu">
                <summary class="row-menu" aria-label="Contact <?= e($customer['name']) ?>">···</summary>
                <div class="record-actions">
                  <a class="text-button" href="mailto:<?= e($customer['email']) ?>">Email</a>
                  <a class="text-button" href="tel:<?= e(str_replace(' ', '', $customer['mobile'])) ?>">Call</a>
                </div>
              </details></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php if (!$customers): ?><div class="empty-state">No customers match your search.</div><?php endif; ?>
    </div>
    <div class="table-foot" id="customerTableFoot" aria-live="polite"><span id="customerResults">Showing <?= count($customers) ?> of <?= (int) $counts['customers'] ?> customers</span>
      <?php tablePagination($tablePage, $tablePages, ['page' => 'customers', 'q' => $search]); ?>
    </div>
  </section>
</div>
