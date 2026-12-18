<?php $lang = Language::current(); ?>

<div class="p-card">
  <h2 style="margin-bottom:14px;">🛍️ <?= $lang === 'en' ? 'Add / Edit Merchandise Product' : 'নতুন মার্চেন্ডাইজ পণ্য যোগ / আপডেট করুন' ?></h2>
  <form method="POST" action="<?= e(base_url('admin/merchandise/product/save')) ?>" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <input type="hidden" name="id" id="prod_id" value="0">
    <div class="p-grid-3">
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
        <label class="form-label"><?= $lang === 'en' ? 'Base / Starting Price (₹) *' : 'বেস / শুরুর মূল্য (₹) *' ?></label>
        <input type="number" step="0.01" name="price" id="prod_price" class="form-control" value="350" required>
      </div>
      <div class="form-group">
        <label class="form-label"><?= $lang === 'en' ? 'Product Image Upload' : 'পণ্যের ছবি আপলোড' ?></label>
        <input type="file" name="image_file" class="form-control" accept="image/jpeg,image/png,image/webp">
      </div>
    </div>

    <div style="background:var(--paper); border:1px solid var(--border); border-radius:10px; padding:14px; margin-bottom:16px;">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
        <div>
          <strong style="font-size:14px;">📏 <?= $lang === 'en' ? 'Size / Inch Variations & Prices (Add as many as needed)' : 'সাইজ / ইঞ্চি ভ্যারিয়েশন ও মূল্য (যত খুশি যোগ করুন)' ?></strong>
          <div style="font-size:12px; color:var(--ink-muted);">
            <?= $lang === 'en' ? 'Set different prices per size in inches (e.g. 24", 26", 28" = ₹350 and 30", 32", 34" = ₹400). Range updates automatically.' : 'প্রতিটি সাইজের (ইঞ্চিতে) আলাদা দাম দিন, যেমন 24", 26" = ₹৩৫০ এবং 30", 32" = ₹৪০০।' ?>
          </div>
        </div>
        <button type="button" onclick="addVarRow('', document.getElementById('prod_price').value || '350')" class="btn btn-outline" style="padding:5px 12px; font-size:12.5px;">
          + <?= $lang === 'en' ? 'Add Variation' : 'নতুন সাইজ যোগ করুন' ?>
        </button>
      </div>
      <div id="prod_vars_container" style="display:grid; grid-template-columns:repeat(auto-fill, minmax(230px, 1fr)); gap:8px;"></div>
    </div>
    <div class="form-group">
      <label class="form-label"><?= $lang === 'en' ? 'Or Image URL' : 'অথবা ছবির লিংক' ?></label>
      <input type="url" name="image_url" id="prod_image_url" class="form-control" placeholder="https://...">
    </div>
    <div class="p-grid-2">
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

<div class="p-card">
  <h3 style="margin-bottom:12px;"><?= $lang === 'en' ? 'Merchandise Catalog' : 'মার্চেন্ডাইজ তালিকা' ?></h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead>
        <tr>
          <th><?= $lang === 'en' ? 'Image' : 'ছবি' ?></th>
          <th><?= $lang === 'en' ? 'Product' : 'পণ্য' ?></th>
          <th><?= $lang === 'en' ? 'Price' : 'মূল্য' ?></th>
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
            <td class="font-en"><strong><?= e(Merchandise::formatPriceDisplay($p)) ?></strong></td>
            <td class="font-en"><small>
              <?php
                $vMap = Merchandise::getVariationPrices($p);
                $vParts = [];
                foreach ($vMap as $vLabel => $vPrice) {
                    $vParts[] = $vLabel . ' (₹' . number_format($vPrice, 0) . ')';
                }
                echo e(implode(', ', $vParts));
              ?>
            </small></td>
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

<div class="p-card">
  <h3 style="margin-bottom:12px;">📦 <?= $lang === 'en' ? 'Merchandise Orders & Fulfillment' : 'মার্চেন্ডাইজ অর্ডার ও ডেলিভারি' ?></h3>
  <?php if (empty($orders)): ?>
    <p style="color:var(--ink-muted);"><?= $lang === 'en' ? 'No orders yet.' : 'এখনো কোনো অর্ডার নেই।' ?></p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="p-table">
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
                  <input type="url" name="tracking_url" value="<?= e($ord['tracking_url'] ?? '') ?>" placeholder="Tracking URL (https://...)" class="form-control" style="width:180px; padding:4px 8px; font-size:12px;">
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
const DEFAULT_INCH_VARS = [
  ['24"', '350'], ['26"', '350'], ['28"', '350'],
  ['30"', '400'], ['32"', '400'], ['34"', '400']
];

function addVarRow(labelVal = '', priceVal = '350') {
  const wrap = document.getElementById('prod_vars_container');
  const row = document.createElement('div');
  row.className = 'var-row';
  row.style.cssText = 'display:flex; gap:6px; align-items:center; background:#fff; border:1px solid var(--border); border-radius:8px; padding:6px 8px;';
  row.innerHTML = `
    <input type="text" name="size_labels[]" class="form-control" placeholder='e.g. 24" or Standard' style="padding:5px 8px; font-size:12.5px; flex:1; min-width:70px;">
    <input type="number" step="0.01" name="size_prices[]" class="form-control" placeholder="₹ Price" style="padding:5px 8px; font-size:12.5px; width:82px;">
    <button type="button" onclick="this.closest('.var-row').remove()" title="Remove" style="border:none; background:transparent; color:var(--danger); cursor:pointer; font-weight:700; font-size:14px; padding:2px 4px;">✕</button>
  `;
  const inputs = row.querySelectorAll('input');
  inputs[0].value = labelVal;
  inputs[1].value = priceVal;
  wrap.appendChild(row);
}

function loadVarRows(rows) {
  const wrap = document.getElementById('prod_vars_container');
  wrap.innerHTML = '';
  rows.forEach(([lbl, pr]) => addVarRow(lbl, pr));
}

function editProd(p) {
  document.getElementById('prod_id').value = p.id || 0;
  document.getElementById('prod_name_bn').value = p.name_bn || '';
  document.getElementById('prod_name_en').value = p.name_en || '';
  document.getElementById('prod_category').value = p.category || 'tshirt';
  document.getElementById('prod_price').value = p.price || 0;

  let rows = [];
  try {
    const sizes = JSON.parse(p.sizes_json || '[]');
    const pmap = JSON.parse(p.size_prices_json || '{}');
    if (Array.isArray(sizes) && sizes.length > 0) {
      rows = sizes.map(sz => [sz, (pmap && pmap[sz] !== undefined) ? pmap[sz] : (p.price || 0)]);
    }
  } catch (e) {}
  if (!rows.length) rows = [['Standard', p.price || 0]];
  loadVarRows(rows);

  document.getElementById('prod_image_url').value = p.image_url || '';
  document.getElementById('prod_desc_bn').value = p.description_bn || '';
  document.getElementById('prod_desc_en').value = p.description_en || '';
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetProdForm() {
  document.getElementById('prod_id').value = 0;
  document.querySelector('form[action*="merchandise/product/save"]').reset();
  loadVarRows(DEFAULT_INCH_VARS);
}

loadVarRows(DEFAULT_INCH_VARS);
</script>
