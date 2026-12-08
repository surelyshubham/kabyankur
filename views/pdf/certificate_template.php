<!DOCTYPE html>
<html lang="bn">
<head>
<meta charset="UTF-8">
<title><?= e($cert['certificate_no']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Tiro+Bangla&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
<style>
  @page { size: A4 landscape; margin: 12mm; }
  body { font-family: 'Tiro Bangla', 'Plus Jakarta Sans', serif; background: #FBF9F5; color: #141517; margin: 0; padding: 20px; }
  .cert-frame {
    max-width: 1000px; margin: 0 auto; background: #FFFFFF;
    border: 6px double #D48806; outline: 3px solid #141517; outline-offset: -14px;
    padding: 44px 56px; text-align: center; position: relative;
  }
  .cert-title-bn { font-size: 32px; color: #141517; margin-bottom: 4px; }
  .cert-title-en { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 14px; letter-spacing: 2px; text-transform: uppercase; color: #D48806; margin-bottom: 24px; }
  .cert-name { font-size: 30px; color: #D48806; border-bottom: 1.5px solid #E6E0D4; display: inline-block; padding: 4px 28px; margin: 12px 0; }
  .cert-footer { display: flex; justify-content: space-between; align-items: flex-end; margin-top: 38px; text-align: left; font-size: 13px; }
  .print-btn { background: #F5A623; border: 1.5px solid #141517; padding: 8px 18px; border-radius: 6px; font-weight: 700; cursor: pointer; }
  @media print { .no-print { display: none; } body { padding: 0; background: #FFF; } }
</style>
</head>
<body>
  <div class="no-print" style="text-align:center; margin-bottom:14px;">
    <button class="print-btn" onclick="window.print()">🖨️ Print / Save Landscape PDF</button>
  </div>
  <div class="cert-frame">
    <div class="cert-title-bn">কাব্যাঙ্কুর আবৃত্তি একাডেমি</div>
    <div class="cert-title-en">Kabyankur Academy of Recitation & Elocution</div>
    <p style="font-size:17px;">This is proudly presented to / এই সনদপত্র প্রদান করা হচ্ছে</p>
    <div class="cert-name"><?= e($cert['name_bn']) ?> (<?= e($cert['name_en']) ?>)</div>
    <p style="font-size:15px; margin-top:8px;">
      Student ID: <strong><?= e($cert['student_code']) ?></strong> |
      Guardian: <strong><?= e($cert['guardian_name_bn'] ?: $cert['guardian_name_en']) ?></strong> |
      Hometown: <strong><?= e($cert['hometown_city']) ?></strong>
    </p>
    <p style="font-size:16px; margin-top:16px;">
      for successfully completing <strong><?= e($cert['title_bn']) ?></strong>
      <?php if (!empty($cert['grade'])): ?> with Grade <strong><?= e($cert['grade']) ?></strong><?php endif; ?>.
    </p>
    <div class="cert-footer">
      <div>
        <strong>Verification ID:</strong> <?= e($cert['certificate_no']) ?><br>
        <strong>Issue Date:</strong> <?= e($cert['issue_date']) ?><br>
        <small>Verify at: <?= e(base_url('verify-certificate/' . $cert['certificate_no'])) ?></small>
      </div>
      <div style="text-align:right;">
        <div style="border-top:1.5px solid #141517; padding-top:6px; min-width:180px;">
          <strong>Susmita Raychaudhuri</strong><br>
          <small>Founder & Principal Tutor</small>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
