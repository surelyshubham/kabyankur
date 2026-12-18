<div class="p-card">
  <h3 style="margin-bottom:12px;">T-Shirt Size Counts (Batch Procurement Summary)</h3>
  <div style="display:flex; gap:12px; flex-wrap:wrap;">
    <?php foreach ($summary as $s): ?>
      <span class="badge badge-info" style="font-size:14px; padding:6px 14px;"><?= e($s['tshirt_size']) ?>: <?= (int)$s['cnt'] ?></span>
    <?php endforeach; ?>
  </div>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;">Student Welcome Kit Fulfillment</h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>Student</th><th>Sizes</th><th>Address</th><th>Status & Tracking</th></tr></thead>
      <tbody>
        <?php foreach ($kits as $k): ?>
          <tr>
            <td><strong><?= e($k['student_code']) ?></strong><br><?= e($k['name_bn']) ?></td>
            <td>T-Shirt: <strong><?= e($k['tshirt_size']) ?></strong><br>Uttoriyo: <?= e($k['uttoriyo_size']) ?></td>
            <td style="font-size:12.5px; max-width:200px;"><?= e($k['address']) ?><br><?= e($k['phone_whatsapp']) ?></td>
            <td>
              <form method="POST" action="<?= e(base_url('admin/welcome-kits/update')) ?>" style="display:flex; gap:6px; flex-wrap:wrap;">
                <?= csrf_field() ?>
                <input type="hidden" name="kit_id" value="<?= (int)$k['id'] ?>">
                <select name="status" class="form-control" style="width:120px; padding:4px;">
                  <option value="pending" <?= $k['status']==='pending'?'selected':'' ?>>Pending</option>
                  <option value="dispatched" <?= $k['status']==='dispatched'?'selected':'' ?>>Dispatched</option>
                  <option value="delivered" <?= $k['status']==='delivered'?'selected':'' ?>>Delivered</option>
                </select>
                <input type="text" name="courier_name" value="<?= e($k['courier_name']) ?>" placeholder="Courier" class="form-control" style="width:100px; padding:4px;">
                <input type="text" name="tracking_number" value="<?= e($k['tracking_number']) ?>" placeholder="Tracking #" class="form-control" style="width:120px; padding:4px;">
                <input type="url" name="tracking_url" value="<?= e($k['tracking_url'] ?? '') ?>" placeholder="Tracking URL (https://...)" class="form-control" style="width:180px; padding:4px;">
                <button type="submit" class="btn btn-gold" style="padding:4px 10px; font-size:12px;">Save</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
