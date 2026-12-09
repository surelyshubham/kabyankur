<?php $lang = Language::current(); ?>
<div class="card" style="max-width:560px; margin:24px auto; text-align:center;">
  <h2><?= $lang === 'en' ? 'Complete Merchandise Payment' : 'মার্চেন্ডাইজ পেমেন্ট সম্পন্ন করুন' ?></h2>
  <p style="margin:12px 0; color:var(--ink-muted);">
    Order: <strong class="font-en"><?= e($order['order_no']) ?></strong> | Amount: <strong>₹<?= number_format((float)$order['total_amount'], 0) ?></strong>
  </p>
  <button id="pay-now-btn" class="btn btn-gold" style="padding:12px 28px; font-size:16px;">
    <?= $lang === 'en' ? 'Pay Now via Cashfree' : 'Cashfree-এর মাধ্যমে পেমেন্ট করুন' ?>
  </button>
</div>
<script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
<script>
  const cashfree = Cashfree({ mode: "<?= $isProduction ? 'production' : 'sandbox' ?>" });
  document.getElementById('pay-now-btn').addEventListener('click', function() {
    cashfree.checkout({
      paymentSessionId: "<?= e($paymentSessionId) ?>",
      redirectTarget: "_self"
    });
  });
</script>
