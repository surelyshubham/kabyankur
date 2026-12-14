<?php $lang = Language::current(); ?>
<div class="p-card" style="max-width:560px; margin:24px auto; text-align:center;">
  <h2>💳 <?= $lang === 'en' ? 'Pay Monthly Tuition Fee' : 'মাসিক ফি পরিশোধ করুন' ?></h2>
  <p style="margin:12px 0; color:var(--ink-muted);">
    <?= e($student['student_id']) ?> | <?= e(sprintf('%02d/%04d', $month, $year)) ?> | <strong>₹<?= number_format((float)$amount, 0) ?></strong>
  </p>
  <button id="pay-fee-btn" class="btn btn-gold" style="padding:12px 28px; font-size:16px;">
    <?= $lang === 'en' ? 'Pay Now via Cashfree' : 'Cashfree-এর মাধ্যমে পেমেন্ট করুন' ?>
  </button>
</div>
<script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
<script>
  const cashfree = Cashfree({ mode: "<?= $isProduction ? 'production' : 'sandbox' ?>" });
  document.getElementById('pay-fee-btn').addEventListener('click', function() {
    cashfree.checkout({
      paymentSessionId: "<?= e($paymentSessionId) ?>",
      redirectTarget: "_self"
    });
  });
</script>
