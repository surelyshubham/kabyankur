<?php $lang = Language::current(); ?>
<div class="p-card">
  <h3 style="margin-bottom:10px;"><?= $lang === 'en' ? 'Current Month Fee' : 'চলতি মাসের ফি' ?> (<?= format_num_lang($feeInfo['month']) ?>/<?= format_num_lang($feeInfo['year']) ?>)</h3>
  <p style="font-size:14.5px; margin-bottom:14px;">
    <?= $lang === 'en' ? 'Amount:' : 'পরিমাণ:' ?> <strong>₹<?= format_num_lang((int)$currentInv['amount']) ?></strong> —
    <span class="badge badge-<?= $currentInv['status'] === 'paid' ? 'success' : 'danger' ?>"><?= strtoupper(e($currentInv['status'])) ?></span>
  </p>
  <?php if ($currentInv['status'] !== 'paid'): ?>
    <form method="POST" action="<?= e(base_url('student/fees/pay')) ?>" style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
      <?= csrf_field() ?>
      <input type="hidden" name="billing_month" value="<?= (int)$currentInv['billing_month'] ?>">
      <input type="hidden" name="billing_year" value="<?= (int)$currentInv['billing_year'] ?>">
      <input type="hidden" name="amount" value="<?= e($currentInv['amount']) ?>">
      <input type="text" name="transaction_ref" class="form-control" style="max-width:260px;" placeholder="<?= $lang === 'en' ? 'UPI / Card Ref (optional)' : 'UPI / পেমেন্ট রেফারেন্স (ঐচ্ছিক)' ?>">
      <button type="submit" class="btn btn-gold">💳 <?= $lang === 'en' ? 'Pay Now & Unlock Meet Link' : 'এখনই ফি পরিশোধ করুন' ?></button>
    </form>
  <?php endif; ?>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Payment History & PDF Invoices' : 'পেমেন্টের ইতিহাস ও PDF রসিদ' ?></h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>Invoice No</th><th>Period</th><th>Amount</th><th>Status</th><th>PDF</th></tr></thead>
      <tbody>
        <?php foreach ($ledger as $row): ?>
          <tr>
            <td class="font-en"><strong><?= e($row['invoice_no']) ?></strong></td>
            <td><?= format_num_lang($row['billing_month']) ?>/<?= format_num_lang($row['billing_year']) ?></td>
            <td>₹<?= format_num_lang((int)$row['amount']) ?></td>
            <td><span class="badge badge-<?= $row['status'] === 'paid' ? 'success' : ($row['status'] === 'overdue' ? 'danger' : 'warning') ?>"><?= e($row['status']) ?></span></td>
            <td><a href="<?= e(base_url('fees/invoice/' . $row['id'])) ?>" target="_blank" class="btn btn-outline" style="padding:4px 10px; font-size:12px;">📄 Invoice</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
