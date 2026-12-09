<?php $lang = Language::current(); ?>

<div class="card" style="margin-bottom:24px;">
  <h2 style="margin-bottom:14px;">🛍️ <?= $lang === 'en' ? 'Add / Edit Merchandise Product' : 'নতুন মার্চেন্ডাইজ পণ্য যোগ / আপডেট করুন' ?></h2>
  <form method="POST" action="<?= e(base_url('admin/merchandise/product/save')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" id="prod_id" value="0">
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(220px, 1fr)); gap:14px;">
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Product Name (Bangla) *' : 'পণ্যের নাম (বাংলা) *' ?></label>
        <input type="text" name="name_bn" id="prod_name_bn" class="form-control" required>
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Product Name (English)' : 'পণ্যের নাম (ইংরেজি)' ?></label>
        <input type="text" name="name_en" id="prod_name_en" class="form-control">
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Category' : 'ক্যাটাগরি' ?></label>
        <select name="category" id="prod_category" class="form-control">
          <option value="tshirt">T-Shirt</option>
          <option value="uttoriyo">Uttoriyo</option>
          <option value="bundle">Bundle</option>
          <option value="other">Other</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Price (₹) *' : 'মূল্য (₹) *' ?></label>
        <input type="number" step="0.01" name="price" id="prod_price" class="form-control" value="380" required>
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Delivery Charge (₹)' : 'ডেলিভারি চার্জ (₹)' ?></label>
        <input type="number" step="0.01" name="delivery_charge" id="prod_delivery" class="form-control" value="60">
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Sizes (comma-separated)' : 'সাইজ (কমা দিয়ে)' ?></label>
        <input type="text" name="sizes_csv" id="prod_sizes" class="form-control" value="XS,S,M,L,XL">
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Product Image Upload' : 'পণ্যের ছবি আপলোড' ?></label>
        <input type="file" name="image_file" class="form-control" accept="image/jpeg,image/png,image/webp">
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Or Image URL' : 'অথবা ছবির লিংক' ?></label>
        <input type="url" name="image_url" id="prod_image_url" class="form-control" placeholder="https://...">
      </div>
    </div>
    <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Description (Bangla)' : 'বিবরণ (বাংলা)' ?></label>
        <textarea name="description_bn" id="prod_desc_bn" class="form-control" rows="2"></textarea>
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Description (English)' : 'বিবরণ (ইংরেজি)' ?></label>
        <textarea name="description_en" id="prod_desc_en" class="form-control" rows="2"></textarea>
      </div>
    </div>
    <button type="submit" class="btn btn-gold"><?= $lang === 'en' ? 'Save Product' : 'পণ্য সংরক্ষণ করুন' ?></button>
    <button type="button" onclick="resetProdForm()" class="btn btn-outline"><?= $lang === 'en' ? 'Reset' : 'রিসেট' ?></button>
  </form>
</div>

<div class="card" style="margin-bottom:24px;">
  <h3 style="margin-bottom:12px;"><?= $lang === 'en' ? 'Merchandise Catalog' : 'মার্চেন্ডাইজ তালিকা' ?></h3>
  <div style="overflow-x:auto;">
    <table class="portal-table">
      <thead>
        <tr>
          <th><?= $lang === 'en' ? 'Image' : 'ছবি' ?></th>
          <th><?= $lang === 'en' ? 'Product' : 'পণ্য' ?></th>
          <th><?= $lang === 'en' ? 'Price / Delivery' : 'মূল্য / ডেলিভারি' ?></th>
          <th><?= $lang === 'en' ? 'Sizes' : 'সাইজ' ?></th>
          <th><?= $lang === 'en' ? 'Status' : 'অবস্থা' ?></th>
          <th><?= $lang === 'en' ? 'Action' : 'পদক্ষেপ' ?></th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($products as $p): ?>
          <tr>
            <td>
              <?php if (!empty($p['image_url'])): ?>
                <img src="<?= e($p['image_url']) ?>" alt="" style="width:48px; height:48px; object-fit:cover; border-radius:8px;">
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
            <td><strong><?= e(Language::field($p, 'name')) ?></strong><br><small style="color:var(--ink-muted);"><?= e($p['category']) ?></small></td>
            <td class="font-en">₹<?= number_format((float)$p['price'], 0) ?> <small>(+₹<?= number_format((float)$p['delivery_charge'], 0) ?> del)</small></td>
            <td class="font-en"><small><?= e(implode(', ', json_decode((string)($p['sizes_json'] ?? '[]'), true) ?: [])) ?></small></td>
            <td><span class="badge badge-<?= (int)$p['is_active'] ? 'success' : 'danger' ?>"><?= (int)$p['is_active'] ? 'Active' : 'Hidden' ?></span></td>
            <td style="white-space:nowrap;">
              <button type="button" class="btn btn-outline" style="padding:4px 10px; font-size:12px;"
                onclick='editProd(<?= json_encode($p, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
              <a href="<?= e(base_url('admin/merchandise/product/toggle/' . $p['id'])) ?>" class="btn btn-outline" style="padding:4px 10px; font-size:12px;">
                <?= (int)$p['is_active'] ? 'Hide' : 'Show' ?>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <h3 style="margin-bottom:12px;">📦 <?= $lang === 'en' ? 'Merchandise Orders & Fulfillment' : 'মার্চেন্ডাইজ অর্ডার ও ডেলিভারি' ?></h3>
  <?php if (empty($orders)): ?>
    <p style="color:var(--ink-muted);"><?= $lang === 'en' ? 'No orders yet.' : 'এখনো কোনো অর্ডার নেই।' ?></p>
  <?php else: ?>
    <div style="overflow-x:auto;">
      <table class="portal-table">
        <thead>
          <tr>
            <th>Order</th>
            <th>Student</th>
            <th>Items</th>
            <th>Total</th>
            <th>Fulfillment Update</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($orders as $ord): ?>
            <tr>
              <td class="font-en">
                <strong><?= e($ord['order_no']) ?></strong><br>
                <small><?= e($ord['order_source']) ?> | <?= e(substr((string)$ord['created_at'], 0, 10)) ?></small>
              </td>
              <td>
                <strong><?= e($ord['student_name_en'] ?: $ord['student_name_bn'] ?: 'Admission Guest') ?></strong><br>
                <small class="font-en"><?= e($ord['student_code'] ?? '') ?> | <?= e($ord['phone_whatsapp'] ?? '') ?></small><br>
                <small style="color:var(--ink-muted);"><?= e($ord['shipping_address'] ?? '') ?></small>
              </td>
              <td>
                <?php foreach ($ord['items'] as $it): ?>
                  <div><?= e(Language::field($it, 'product_name')) ?> (<?= e($it['size_label']) ?> × <?= (int)$it['quantity'] ?>)</div>
                <?php endforeach; ?>
              </td>
              <td class="font-en">₹<?= number_format((float)$ord['total_amount'], 0) ?></td>
              <td>
                <form method="POST" action="<?= e(base_url('admin/merchandise/order/update')) ?>" style="display:flex; flex-wrap:wrap; gap:6px; align-items:center;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="order_id" value="<?= (int)$ord['id'] ?>">
                  <select name="payment_status" class="form-control" style="width:auto; padding:4px 8px; font-size:12px;">
                    <?php foreach (['pending', 'paid', 'failed'] as $ps): ?>
                      <option value="<?= $ps ?>" <?= $ord['payment_status'] === $ps ? 'selected' : '' ?>>Pay: <?= ucfirst($ps) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <select name="order_status" class="form-control" style="width:auto; padding:4px 8px; font-size:12px;">
                    <?php foreach (['pending', 'confirmed', 'dispatched', 'delivered', 'cancelled'] as $os): ?>
                      <option value="<?= $os ?>" <?= $ord['order_status'] === $os ? 'selected' : '' ?>><?= ucfirst($os) ?></option>
                    <?php endforeach; ?>
                  </select>
                  <input type="text" name="courier_name" value="<?= e($ord['courier_name'] ?? '') ?>" placeholder="Courier" class="form-control" style="width:100px; padding:4px 8px; font-size:12px;">
                  <input type="text" name="tracking_number" value="<?= e($ord['tracking_number'] ?? '') ?>" placeholder="Tracking #" class="form-control" style="width:110px; padding:4px 8px; font-size:12px;">
                  <button type="submit" class="btn btn-gold" style="padding:4px 10px; font-size:12px;">Save</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<script>
function editProd(p) {
  document.getElementById('prod_id').value = p.id || 0;
  document.getElementById('prod_name_bn').value = p.name_bn || '';
  document.getElementById('prod_name_en').value = p.name_en || '';
  document.getElementById('prod_category').value = p.category || 'tshirt';
  document.getElementById('prod_price').value = p.price || 0;
  document.getElementById('prod_delivery').value = p.delivery_charge || 0;
  try {
    const arr = JSON.parse(p.sizes_json || '["Standard"]');
    document.getElementById('prod_sizes').value = Array.isArray(arr) ? arr.join(',') : 'Standard';
  } catch (e) { document.getElementById('prod_sizes').value = 'Standard'; }
  document.getElementById('prod_image_url').value = p.image_url || '';
  document.getElementById('prod_desc_bn').value = p.description_bn || '';
  document.getElementById('prod_desc_en').value = p.description_en || '';
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
function resetProdForm() {
  document.getElementById('prod_id').value = 0;
  document.querySelector('form[action*="merchandise/product/save"]').reset();
}
</script>
