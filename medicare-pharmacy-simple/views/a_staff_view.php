<div class="page-view" id="page-staff">
          <div class="page-heading"><div><span class="eyebrow">YOUR TEAM</span><h1>Staff enrollment</h1><p class="muted">Invite the people who help your pharmacy run smoothly.</p></div><span class="heading-decoration">♧</span></div>
  <div class="staff-layout">
    <section class="panel staff-form-panel">
      <div class="section-heading"><div>
        <h2><?= $editing ? 'Edit team member' : 'Enroll a new team member' ?></h2>
        <p class="muted">Save staff details in your pharmacy workspace.</p>
      </div></div>
      <form id="staffForm" class="form-grid" method="post" action="a_app.php?page=staff">
        <?= postFields($token, 'staff-save') ?>
        <input type="hidden" name="id" value="<?= $editing ? (int) $editing['id'] : '' ?>">
        <label>Full name<input name="name" placeholder="e.g. Ayesha Rahman" value="<?= e($staffValues['name'] ?? '') ?>" required><?= fieldError($errors, 'name') ?></label>
        <label>Role<select name="role">
          <?php foreach (['Salesperson', 'Pharmacist'] as $option): ?>
            <option<?= ($staffValues['role'] ?? '') === $option ? ' selected' : '' ?>><?= e($option) ?></option>
          <?php endforeach; ?>
        </select><?= fieldError($errors, 'role') ?></label>
        <label>Branch<input name="branch" placeholder="e.g. Dhanmondi Branch" value="<?= e($staffValues['branch'] ?? '') ?>" required><?= fieldError($errors, 'branch') ?></label>
        <label>Mobile number<input name="mobile" type="tel" placeholder="+880 1XXX-XXXXXX" value="<?= e($staffValues['mobile'] ?? '') ?>" required><?= fieldError($errors, 'mobile') ?></label>
        <label class="wide-field">Email address<input name="email" type="email" placeholder="name@example.com" value="<?= e($staffValues['email'] ?? '') ?>" required><?= fieldError($errors, 'email') ?></label>
        <div class="wide-field form-end">
          <?php if ($editing): ?><a class="text-button" href="a_app.php?page=staff">Cancel editing</a>
          <?php else: ?><span class="muted tiny">New invitations are recorded locally.</span><?php endif; ?>
          <button class="button button-primary" type="submit"><?= $editing ? 'Save changes' : 'Send invite' ?> <span>→</span></button>
        </div>
      </form>
    </section>
    <section class="panel team-panel">
      <div class="section-heading"><div><h2>Team overview</h2><p class="muted">Your active pharmacy staff</p></div></div>
      <div class="team-stat"><span class="team-stat-icon">♧</span><span><small>Salespeople</small><b><?= (int) $counts['salespeople'] ?> <em>active</em></b></span></div>
      <div class="team-stat"><span class="team-stat-icon">✚</span><span><small>Pharmacists</small><b><?= (int) $counts['pharmacists'] ?> <em>active</em></b></span></div>
      <div class="team-note"><span>✦</span><p>Manage enrolled staff and invitations below.</p></div>
    </section>
  </div>
  <section class="panel table-panel">
    <div class="section-heading">
      <div><h2>Recently enrolled</h2><p class="muted">Latest team invitations</p></div>
      <form method="get" action="a_app.php" class="get-filter">
        <input type="hidden" name="page" value="staff">
        <select class="button button-outline small-button" id="staffFilter" name="role" aria-label="Filter team" data-submit-on-change>
          <option value="">All team</option>
          <?php foreach (['Salesperson', 'Pharmacist'] as $option): ?>
            <option<?= $role === $option ? ' selected' : '' ?>><?= e($option) ?></option>
          <?php endforeach; ?>
        </select>
        <noscript><button class="text-button">Filter</button></noscript>
      </form>
    </div>
    <div class="table-wrap">
      <table><thead><tr><th>TEAM MEMBER</th><th>ROLE</th><th>BRANCH</th><th>STATUS</th><th></th></tr></thead>
        <tbody id="staffRows">
          <?php foreach ($staff as $row): ?>
            <tr>
              <td><span class="table-person"><i><?= e(initials($row['name'])) ?></i><span><b><?= e($row['name']) ?></b><small><?= e($row['email']) ?></small></span></span></td>
              <td><?= e($row['role']) ?></td><td><?= e($row['branch']) ?></td>
              <td><span class="status-pill <?= statusClass($row['status']) ?>"><?= e($row['status']) ?></span></td>
              <td><details class="record-menu"><summary class="row-menu" aria-label="Manage <?= e($row['name']) ?>">···</summary><div class="record-actions">
                <a class="text-button" href="a_app.php?page=staff&amp;edit=<?= (int) $row['id'] ?>">Edit</a>
                <?php if ($row['status'] === 'Invited'): ?>
                  <form method="post" action="a_app.php?page=staff" data-confirm="Remove this invitation?">
                    <?= postFields($token, 'staff-delete') ?>
                    <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                    <button class="text-button" type="submit">Remove</button>
                  </form>
                <?php endif; ?>
              </div></details></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$staff): ?><tr><td colspan="5">No staff match this role.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>
