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

<div class="p-card">
  <h3 style="margin-bottom:8px;">⭐ Google Business Profile (GMB) Reviews</h3>
  <p style="font-size:13px; color:var(--ink-muted); margin-bottom:14px;">
    Add real student/parent reviews from your <a href="https://share.google/5yJU0sNFP3eoFJnZ4" target="_blank" style="color:var(--gold-deep); font-weight:700;">Kabyankur Google Listing →</a> to display on the homepage.
  </p>
  <form method="POST" action="<?= e(base_url('admin/cms/reviews/add')) ?>" style="border:1px solid var(--border); border-radius:10px; padding:16px; margin-bottom:16px; background:var(--paper);">
    <?= csrf_field() ?>
    <div class="p-grid-3">
      <div class="form-group"><label class="form-label">Reviewer Name *</label><input type="text" name="reviewer_name" class="form-control" required></div>
      <div class="form-group"><label class="form-label">Role / City (e.g. Parent · Kolkata)</label><input type="text" name="reviewer_role" class="form-control" value="Google Review"></div>
      <div class="form-group"><label class="form-label">Rating (1–5)</label><input type="number" name="rating" min="1" max="5" value="5" class="form-control"></div>
    </div>
    <div class="form-group"><label class="form-label">Review Text *</label><textarea name="review_text" rows="2" class="form-control" required></textarea></div>
    <button type="submit" class="btn btn-gold" style="padding:7px 14px; font-size:13px;">+ Add GMB Review</button>
  </form>

  <?php if (!empty($reviews)): ?>
    <div class="table-wrap">
      <table class="p-table">
        <thead><tr><th>Reviewer</th><th>Rating</th><th>Review</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($reviews as $rv): ?>
            <tr>
              <td><strong><?= e($rv['reviewer_name']) ?></strong><br><small><?= e($rv['reviewer_role']) ?></small></td>
              <td><?= (int)$rv['rating'] ?>★</td>
              <td><?= e($rv['review_text']) ?></td>
              <td><a href="<?= e(base_url('admin/cms/reviews/delete/' . $rv['id'])) ?>" class="btn btn-outline" style="padding:4px 8px; font-size:12px; color:var(--danger);">Delete</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
