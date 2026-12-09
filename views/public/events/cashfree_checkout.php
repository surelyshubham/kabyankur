<section class="section">
  <div class="container" style="max-width:520px;">
    <div class="surface-card" style="text-align:center;">
      <h2>Redirecting to Cashfree Checkout...</h2>
      <p style="color:var(--ink-muted); margin:12px 0;">Please do not close this window.</p>
    </div>
  </div>
</section>
<script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
<script>
  const cashfree = Cashfree({ mode: "<?= $isProd ? 'production' : 'sandbox' ?>" });
  cashfree.checkout({ paymentSessionId: "<?= e($paymentSessionId) ?>", redirectTarget: "_self" });
</script>
