<?php $lang = Language::current(); ?>
<div class="p-card">
  <form method="GET" action="<?= e(base_url('admin/fees')) ?>" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
    <strong><?= $lang === 'en' ? 'Billing Period:' : 'মাস ও বছর:' ?></strong>
    <input type="number" name="month" min="1" max="12" value="<?= (int)$month ?>" class="form-control" style="width:90px;">
    <input type="number" name="year" min="2025" max="2035" value="<?= (int)$year ?>" class="form-control" style="width:100px;">
    <button type="submit" class="btn btn-outline">Filter</button>
  </form>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Student Fee Tracker & Manual Entry' : 'শিক্ষার্থী ফি ট্র্যাকার' ?></h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>ID</th><th>Student</th><th>Status</th><th>Log Offline Payment</th><th>Grace</th></tr></thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td class="font-en"><strong><?= e($r['student_id']) ?></strong></td>
            <td><?= e(Language::field($r, 'name')) ?></td>
            <td>
              <?php if ($r['fee_status'] === 'paid'): ?>
                <span class="badge badge-success">Paid</span>
              <?php elseif (!empty($r['grace_id'])): ?>
                <span class="badge badge-info">Grace Active</span>
              <?php else: ?>
                <span class="badge badge-danger"><?= e($r['fee_status'] ?? 'unpaid') ?></span>
              <?php endif; ?>
            </td>
            <td>
              <form method="POST" action="<?= e(base_url('admin/fees/manual-pay')) ?>" style="display:inline-flex; gap:4px; flex-wrap:wrap;">
                <?= csrf_field() ?>
                <input type="hidden" name="student_pk" value="<?= (int)$r['student_pk'] ?>">
                <input type="hidden" name="month" value="<?= (int)$month ?>">
                <input type="hidden" name="year" value="<?= (int)$year ?>">
                <input type="number" name="amount" value="<?= (int)($r['monthly_fee'] ?? 800) ?>" class="form-control" style="width:85px; padding:4px;">
                <select name="payment_method" class="form-control" style="width:100px; padding:4px;">
                  <option value="upi">Direct UPI</option>
                  <option value="cash">Cash</option>
                  <option value="bank_transfer">Bank</option>
                </select>
                <input type="text" name="transaction_ref" placeholder="Ref/Note" class="form-control" style="width:100px; padding:4px;">
                <button type="submit" class="btn btn-gold" style="padding:4px 10px; font-size:12px;">Mark Paid</button>
              </form>
            </td>
            <td>
              <?php if ($r['fee_status'] !== 'paid' && empty($r['grace_id'])): ?>
                <form method="POST" action="<?= e(base_url('admin/fees/grace')) ?>">
                  <?= csrf_field() ?>
                  <input type="hidden" name="student_pk" value="<?= (int)$r['student_pk'] ?>">
                  <input type="hidden" name="month" value="<?= (int)$month ?>">
                  <input type="hidden" name="year" value="<?= (int)$year ?>">
                  <button type="submit" class="btn btn-outline" style="padding:4px 8px; font-size:12px;">Grant Grace</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
