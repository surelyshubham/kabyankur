<?php $lang = Language::current(); ?>

<div class="card" style="margin-bottom:24px;">
  <h2 style="margin-bottom:6px;">🛍️ <?= $lang === 'en' ? 'Academy Official Merchandise' : 'অ্যাকাডেমি অফিসিয়াল মার্চেন্ডাইজ' ?></h2>
  <p style="color:var(--ink-muted); font-size:14px; margin-bottom:20px;">
    <?= $lang === 'en'
      ? 'Select the official Kabyankur T-Shirt or Uttoriyo to order directly from your portal. Delivery charge applies once per order.'
      : 'অ্যাকাডেমির অফিসিয়াল টি-শার্ট ও উত্তরীয় এখান থেকেই অর্ডার করুন। প্রতি অর্ডারে ডেলিভারি চার্জ প্রযোজ্য।' ?>
  </p>

  <form method="POST" action="<?= e(base_url('student/merchandise/order')) ?>">
    <?= csrf_field() ?>
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:18px; margin-bottom:22px;">
      <?php foreach ($products as $p): ?>
        <?php $sizes = json_decode((string)($p['sizes_json'] ?? '["Standard"]'), true) ?: ['Standard']; ?>
        <div style="border:1.5px solid var(--border); border-radius:14px; overflow:hidden; background:var(--surface); display:flex; flex-direction:column;">
          <?php if (!empty($p['image_url'])): ?>
            <img src="<?= e($p['image_url']) ?>" alt="<?= e(Language::field($p, 'name')) ?>" style="width:100%; height:170px; object-fit:cover;">
          <?php endif; ?>
          <div style="padding:16px; flex:1; display:flex; flex-direction:column;">
            <label style="display:flex; align-items:flex-start; gap:10px; cursor:pointer; margin-bottom:8px;">
              <input type="checkbox" name="product_ids[]" value="<?= (int)$p['id'] ?>" class="merch-check"
                     data-price="<?= (float)$p['price'] ?>" data-delivery="<?= (float)$p['delivery_charge'] ?>"
                     style="margin-top:4px; width:18px; height:18px; accent-color:var(--gold-deep);">
              <div>
                <strong style="font-size:16px; display:block;"><?= e(Language::field($p, 'name')) ?></strong>
                <span style="font-size:13px; color:var(--ink-muted);"><?= e(Language::field($p, 'description')) ?></span>
              </div>
            </label>

            <div style="margin-top:auto; padding-top:12px; border-top:1px dashed var(--border);">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                <span style="font-size:18px; font-weight:800; color:var(--gold-deep);">₹<?= format_num_lang((int)$p['price']) ?></span>
                <span style="font-size:12px; color:var(--ink-muted);">
                  <?= $lang === 'en' ? 'Delivery:' : 'ডেলিভারি:' ?> ₹<?= format_num_lang((int)$p['delivery_charge']) ?>
                </span>
              </div>
              <div style="display:grid; grid-template-columns:1fr 90px; gap:8px;">
                <select name="sizes[<?= (int)$p['id'] ?>]" class="form-control" style="padding:7px 10px; font-size:13px;">
                  <?php foreach ($sizes as $sz): ?>
                    <option value="<?= e($sz) ?>"><?= e($sz) ?></option>
                  <?php endforeach; ?>
                </select>
                <input type="number" name="quantities[<?= (int)$p['id'] ?>]" value="1" min="1" max="10"
                       class="form-control merch-qty" data-id="<?= (int)$p['id'] ?>" style="padding:7px 10px; font-size:13px;">
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div style="background:var(--gold-soft); border:1px solid var(--border); border-radius:12px; padding:16px; margin-bottom:16px;">
      <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:14px;">
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label"><?= $lang === 'en' ? 'Delivery Address' : 'ডেলিভারির ঠিকানা' ?></label>
          <input type="text" name="shipping_address" class="form-control" value="<?= e($student['address'] ?? '') ?>" required>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label"><?= $lang === 'en' ? 'WhatsApp / Phone' : 'হোয়াটসঅ্যাপ / ফোন' ?></label>
          <input type="text" name="phone_whatsapp" class="form-control" value="<?= e($student['phone_whatsapp'] ?? '') ?>" required>
        </div>
      </div>
      <div style="margin-top:12px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div id="merch-total-preview" style="font-weight:700; font-size:15px;">
          <?= $lang === 'en' ? 'Estimated Total: ₹0' : 'আনুমানিক মোট: ₹০' ?>
        </div>
        <button type="submit" class="btn btn-gold"><?= $lang === 'en' ? 'Place Merchandise Order' : 'মার্চেন্ডাইজ অর্ডার করুন' ?></button>
      </div>
    </div>
  </form>
</div>

<div class="card">
  <h3 style="margin-bottom:14px;">📦 <?= $lang === 'en' ? 'My Merchandise Orders' : 'আমার মার্চেন্ডাইজ অর্ডারসমূহ' ?></h3>
  <?php if (empty($orders)): ?>
    <p style="color:var(--ink-muted); font-size:14px;"><?= $lang === 'en' ? 'No merchandise orders yet.' : 'এখনো কোনো মার্চেন্ডাইজ অর্ডার করা হয়নি।' ?></p>
  <?php else: ?>
    <div style="overflow-x:auto;">
      <table class="portal-table">
        <thead>
          <tr>
            <th><?= $lang === 'en' ? 'Order No' : 'অর্ডার নং' ?></th>
            <th><?= $lang === 'en' ? 'Items' : 'পণ্য' ?></th>
            <th><?= $lang === 'en' ? 'Total' : 'মোট মূল্য' ?></th>
            <th><?= $lang === 'en' ? 'Payment' : 'পেমেন্ট' ?></th>
            <th><?= $lang === 'en' ? 'Delivery Status' : 'ডেলিভারি অবস্থা' ?></th>
            <th><?= $lang === 'en' ? 'Tracking' : 'ট্র্যাকিং' ?></th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $ord): ?>
            <tr>
              <td class="font-en"><strong><?= e($ord['order_no']) ?></strong><br><small><?= e(substr((string)$ord['created_at'], 0, 10)) ?></small></td>
              <td>
                <?php foreach ($ord['items'] as $it): ?>
                  <div><?= e(Language::field($it, 'product_name')) ?> (<?= e($it['size_label']) ?> × <?= (int)$it['quantity'] ?>)</div>
                <?php endforeach; ?>
              </td>
              <td class="font-en">₹<?= number_format((float)$ord['total_amount'], 0) ?><br><small style="color:var(--ink-muted);">+₹<?= number_format((float)$ord['delivery_charge'], 0) ?> delivery</small></td>
              <td><span class="badge badge-<?= $ord['payment_status'] === 'paid' ? 'success' : 'warning' ?>"><?= e(strtoupper($ord['payment_status'])) ?></span></td>
              <td><span class="badge badge-<?= $ord['order_status'] === 'delivered' ? 'success' : 'info' ?>"><?= e(ucfirst($ord['order_status'])) ?></span></td>
              <td class="font-en">
                <?php if (!empty($ord['tracking_number'])): ?>
                  <?= e($ord['courier_name'] ?? '') ?>: <strong><?= e($ord['tracking_number']) ?></strong>
                <?php else: ?>
                  <span style="color:var(--ink-muted);">—</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<script>
(function() {
  const checks = document.querySelectorAll('.merch-check');
  const qtys = document.querySelectorAll('.merch-qty');
  const preview = document.getElementById('merch-total-preview');
  const isEn = <?= $lang === 'en' ? 'true' : 'false' ?>;
  function recalc() {
    let sub = 0, del = 0;
    checks.forEach(c => {
      if (c.checked) {
        const pid = c.value;
        const qEl = document.querySelector('.merch-qty[data-id="' + pid + '"]');
        const q = qEl ? Math.max(1, parseInt(qEl.value || '1', 10)) : 1;
        sub += parseFloat(c.dataset.price || '0') * q;
        del = Math.max(del, parseFloat(c.dataset.delivery || '0'));
      }
    });
    const tot = sub + (sub > 0 ? del : 0);
    preview.textContent = isEn
      ? `Estimated Total: ₹${tot.toFixed(0)} (incl. ₹${(sub > 0 ? del : 0).toFixed(0)} delivery)`
      : `আনুমানিক মোট: ₹${tot.toFixed(0)} (ডেলিভারি ₹${(sub > 0 ? del : 0).toFixed(0)} সহ)`;
  }
  checks.forEach(c => c.addEventListener('change', recalc));
  qtys.forEach(q => q.addEventListener('input', recalc));
})();
</script>
