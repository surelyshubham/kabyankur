<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title><?= e($inv['invoice_no']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Tiro+Bangla&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  body { font-family: 'Tiro Bangla', 'Plus Jakarta Sans', sans-serif; color: #141517; margin: 28px; }
  .inv-box { max-width: 720px; margin: 0 auto; border: 2px solid #141517; border-radius: 12px; padding: 28px; }
  .inv-head { display: flex; justify-content: space-between; border-bottom: 2px solid #F5A623; padding-bottom: 14px; margin-bottom: 18px; }
  .inv-table { width: 100%; border-collapse: collapse; margin: 18px 0; }
  .inv-table th, .inv-table td { border: 1px solid #E6E0D4; padding: 10px; text-align: left; }
  .inv-table th { background: #FEF6E6; }
  .print-btn { background: #F5A623; border: 1.5px solid #141517; padding: 8px 18px; border-radius: 6px; font-weight: 700; cursor: pointer; }
  @media print { .no-print { display: none; } }
</style>
</head>
<body>
  <div class="no-print" style="text-align:center; margin-bottom:14px;">
    <button class="print-btn" onclick="window.print()">🖨️ Print / Save PDF</button>
  </div>
  <div class="inv-box">
    <div class="inv-head">
      <div>
        <h2 style="margin:0;">কাব্যাঙ্কুর আবৃত্তি একাডেমি</h2>
        <div style="font-size:13px; color:#6E7582;">Kabyankur Recitation Academy</div>
      </div>
      <div style="text-align:right;">
        <strong>INVOICE: <?= e($inv['invoice_no']) ?></strong><br>
        <small>Status: <?= strtoupper(e($inv['status'])) ?></small>
      </div>
    </div>
    <p><strong>Student ID:</strong> <?= e($inv['student_code']) ?> | <strong>Name:</strong> <?= e($inv['name_bn']) ?> (<?= e($inv['name_en']) ?>)</p>
    <p><strong>Guardian:</strong> <?= e($inv['guardian_name_bn']) ?> | <strong>Course:</strong> <?= e($inv['course_title_bn'] ?? '-') ?></p>

    <table class="inv-table">
      <thead><tr><th>Description / বিবরণ</th><th>Billing Period</th><th>Amount</th></tr></thead>
      <tbody>
        <tr>
          <td>Monthly Tuition Fee / মাসিক শিক্ষণ ফি</td>
          <td><?= e(str_pad((string)$inv['billing_month'], 2, '0', STR_PAD_LEFT) . '/' . $inv['billing_year']) ?></td>
          <td><strong>₹<?= number_format((float)$inv['amount'], 2) ?></strong></td>
        </tr>
      </tbody>
    </table>

    <p style="font-size:13px; color:#6E7582;">
      Payment Method: <?= e($inv['payment_method'] ?? '-') ?> |
      Ref: <?= e($inv['transaction_ref'] ?? '-') ?> |
      Paid At: <?= e($inv['paid_at'] ?? '-') ?>
    </p>
  </div>
</body>
</html>
