<div class="page-view" id="page-prescriptions">
          <div class="page-heading"><div><span class="eyebrow">SAFE DISPENSING</span><h1>Prescription review</h1><p class="muted">Check each prescription before it reaches your customers.</p></div><span class="heading-decoration">▤</span></div>
  <div class="prescription-layout">
    <section class="panel review-panel">
      <div class="section-heading">
        <div><h2>Review queue <span class="count-badge"><?= (int) $counts['pending'] ?> pending</span></h2><p class="muted">Recently submitted prescriptions</p></div>
        <form method="get" action="a_app.php" class="filter-wrap get-filter">
          <input type="hidden" name="page" value="prescriptions">
          <select id="prescriptionFilter" name="status" aria-label="Filter prescriptions" data-submit-on-change>
            <option value="">All prescriptions</option>
            <?php foreach (['Pending', 'Approved', 'Rejected'] as $option): ?>
              <option<?= $status === $option ? ' selected' : '' ?>><?= e($option) ?></option>
            <?php endforeach; ?>
          </select>
          <noscript><button class="text-button">Filter</button></noscript>
        </form>
      </div>
      <div class="table-wrap">
        <table><thead><tr><th>PRESCRIPTION</th><th>CUSTOMER</th><th>SUBMITTED</th><th>STATUS</th><th></th></tr></thead>
          <tbody id="prescriptionRows">
            <?php foreach ($prescriptions as $row): ?>
              <?php $href = 'a_app.php?' . http_build_query(['page' => 'prescriptions', 'rx' => $row['id'], 'status' => $status]); ?>
              <tr<?= $row['id'] === $selected['id'] ? ' class="selected-row"' : '' ?>>
                <td><a class="rx-link" href="<?= e($href) ?>">▤ &nbsp; <?= e($row['reference']) ?></a></td>
                <td><?= e($row['name']) ?></td><td><?= e(date('d M Y', strtotime($row['submitted_at']))) ?></td>
                <td><span class="status-pill <?= statusClass($row['status']) ?>"><?= e($row['status']) ?></span></td>
                <td><a class="row-menu" href="<?= e($href) ?>" aria-label="View <?= e($row['reference']) ?>">···</a></td>
              </tr>
            <?php endforeach; ?>
            <?php if (!$prescriptions): ?><tr><td colspan="5">No prescriptions match this filter.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
      <div class="table-foot"><span>Showing <b id="rxShowing"><?= count($prescriptions) ?></b> prescriptions</span>
        <?php tablePagination($tablePage, $tablePages, ['page' => 'prescriptions', 'status' => $status]); ?>
      </div>
    </section>
    <?php if ($selected): ?>
      <aside class="prescription-side">
        <section class="panel selected-rx">
          <span class="eyebrow">SELECTED PRESCRIPTION</span><h2 id="selectedRxTitle"><?= e($selected['reference']) ?></h2>
          <p class="muted">Submitted <?= e(date('d M Y', strtotime($selected['submitted_at']))) ?></p>
          <div class="rx-detail"><span>Customer</span><b id="selectedRxCustomer"><?= e($selected['name']) ?></b></div>
          <div class="rx-detail"><span>Review status</span><span class="status-pill <?= statusClass($selected['status']) ?>" id="selectedRxStatus"><?= e($selected['status']) ?></span></div>
          <div class="rx-preview">
            <span class="rx-paper">✚<br><small>Prescription<br>preview</small></span>
            <?php if ($selected['file_name']): ?>
              <a class="text-button attachment-link" href="a_app.php?attachment=<?= (int) $selected['id'] ?>"><?= e($selected['file_name']) ?> ↓</a>
            <?php else: ?><p>Prescription image preview</p><small>No attachment</small><?php endif; ?>
          </div>
          <?php if ($selected['status'] === 'Pending'): ?>
            <form class="rx-actions" method="post" action="a_app.php?page=prescriptions">
              <?= postFields($token, 'review') ?>
              <input type="hidden" name="id" value="<?= (int) $selected['id'] ?>">
              <button class="button button-primary" name="status" value="Approved" type="submit">Approve</button>
              <button class="button button-danger" name="status" value="Rejected" type="submit">Reject</button>
            </form>
            <?= fieldError($errors, 'status') ?>
          <?php endif; ?>
        </section>
        <?php if ($selected['status'] === 'Pending'): ?>
          <section class="upload-card">
            <span class="upload-icon">↑</span><h3>Upload a prescription</h3><p>JPG, PNG or PDF · up to 10 MB</p>
            <form id="uploadForm" method="post" action="a_app.php?page=prescriptions" enctype="multipart/form-data">
              <?= postFields($token, 'upload') ?>
              <input type="hidden" name="id" value="<?= (int) $selected['id'] ?>">
              <label class="button button-light" for="prescriptionFile">Choose a file</label>
              <input class="visually-hidden" id="prescriptionFile" name="prescription" type="file" accept="image/png,image/jpeg,application/pdf" required>
              <div class="upload-filename" id="uploadFilename" aria-live="polite">or drag and drop here</div>
              <?= fieldError($errors, 'prescription') ?>
              <noscript><button class="button button-light" type="submit">Save attachment</button></noscript>
            </form>
          </section>
        <?php endif; ?>
      </aside>
    <?php endif; ?>
  </div>
</div>
