<div class="p-card">
  <h3 style="margin-bottom:14px;">Bilingual Website CMS Editor (Bangla First + English)</h3>
  <?php foreach ($sections as $sec): ?>
    <form method="POST" action="<?= e(base_url('admin/cms/save')) ?>" style="border:1px solid var(--border); border-radius:10px; padding:16px; margin-bottom:14px; background:var(--paper);">
      <?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= (int)$sec['id'] ?>">
      <strong class="font-en" style="display:block; margin-bottom:10px;"><?= strtoupper(e($sec['page_key'])) ?> → <?= e($sec['section_key']) ?></strong>
      <div class="p-grid-2">
        <div class="form-group"><label class="form-label">Bangla Content</label><textarea class="form-control" name="content_bn" rows="3"><?= e($sec['content_bn']) ?></textarea></div>
        <div class="form-group"><label class="form-label">English Content (optional fallback to Bangla)</label><textarea class="form-control" name="content_en" rows="3"><?= e($sec['content_en']) ?></textarea></div>
      </div>
      <button type="submit" class="btn btn-gold" style="padding:6px 14px; font-size:13px;">Save Section</button>
    </form>
  <?php endforeach; ?>
</div>
