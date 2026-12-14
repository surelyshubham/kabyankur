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
  <h3 style="margin-bottom:8px;">⭐ Google Review Screenshots &amp; Testimonials Slider</h3>
  <p style="font-size:13px; color:var(--ink-muted); margin-bottom:14px;">
    Upload screenshots of real Google reviews from your <a href="https://share.google/5yJU0sNFP3eoFJnZ4" target="_blank" style="color:var(--gold-deep); font-weight:700;">Kabyankur Google Listing →</a> (multiple images allowed) to display in the homepage slider.
  </p>
  <form method="POST" action="<?= e(base_url('admin/cms/reviews/add')) ?>" enctype="multipart/form-data" style="border:1px solid var(--border); border-radius:10px; padding:16px; margin-bottom:16px; background:var(--paper);">
    <?= csrf_field() ?>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Upload Review Screenshots (Multiple JPG/PNG/WebP)</label><input type="file" name="screenshots[]" accept="image/jpeg,image/png,image/webp" multiple class="form-control"></div>
      <div class="form-group"><label class="form-label">Reviewer Name / Caption (Optional)</label><input type="text" name="reviewer_name" class="form-control" placeholder="e.g. Google Review"></div>
    </div>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Role / Location (Optional)</label><input type="text" name="reviewer_role" class="form-control" value="Verified Google Review"></div>
      <div class="form-group"><label class="form-label">Rating (1–5)</label><input type="number" name="rating" min="1" max="5" value="5" class="form-control"></div>
    </div>
    <div class="form-group"><label class="form-label">Or Text Review (Optional if uploading screenshots)</label><textarea name="review_text" rows="2" class="form-control"></textarea></div>
    <button type="submit" class="btn btn-gold" style="padding:7px 14px; font-size:13px;">+ Add to Review Slider</button>
  </form>

  <?php if (!empty($reviews)): ?>
    <div class="table-wrap">
      <table class="p-table">
        <thead><tr><th>Screenshot / Preview</th><th>Reviewer</th><th>Rating</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($reviews as $rv): ?>
            <tr>
              <td>
                <?php if (!empty($rv['screenshot_url'])): ?>
                  <a href="<?= e($rv['screenshot_url']) ?>" target="_blank"><img src="<?= e($rv['screenshot_url']) ?>" alt="" style="max-width:140px; max-height:90px; object-fit:cover; border-radius:6px; border:1px solid var(--border);"></a>
                <?php else: ?>
                  <small><?= e($rv['review_text'] ?? '') ?></small>
                <?php endif; ?>
              </td>
              <td><strong><?= e($rv['reviewer_name'] ?: 'Google Review') ?></strong><br><small><?= e($rv['reviewer_role'] ?? '') ?></small></td>
              <td><?= (int)$rv['rating'] ?>★</td>
              <td><a href="<?= e(base_url('admin/cms/reviews/delete/' . $rv['id'])) ?>" class="btn btn-outline" style="padding:4px 8px; font-size:12px; color:var(--danger);">Delete</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<div class="p-card">
  <h3 style="margin-bottom:8px;">🎙️ Homepage Tutor Voice Samples</h3>
  <p style="font-size:13px; color:var(--ink-muted); margin-bottom:14px;">
    Upload recitation audio clips (MP3, WAV, M4A, OGG) or paste an audio URL to showcase in the homepage audio preview card.
  </p>
  <form method="POST" action="<?= e(base_url('admin/cms/samples/add')) ?>" enctype="multipart/form-data" style="border:1px solid var(--border); border-radius:10px; padding:16px; margin-bottom:16px; background:var(--paper);">
    <?= csrf_field() ?>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Title (Bangla) *</label><input type="text" name="title_bn" class="form-control" placeholder="যেমন: রবীন্দ্রনাথ ঠাকুর — 'নির্ঝরের স্বপ্নভঙ্গ'" required></div>
      <div class="form-group"><label class="form-label">Title (English)</label><input type="text" name="title_en" class="form-control" placeholder="e.g. Rabindranath Tagore — 'Nirjharer Swapnabhanga'"></div>
      <div class="form-group"><label class="form-label">Subtitle / Duration (Bangla)</label><input type="text" name="subtitle_bn" class="form-control" placeholder="স্বরক্ষেপণ ও আবেগের উত্থান-পতন • ০৩:২০"></div>
      <div class="form-group"><label class="form-label">Subtitle / Duration (English)</label><input type="text" name="subtitle_en" class="form-control" placeholder="Vocal Modulation & Crescendo • 03:20"></div>
      <div class="form-group"><label class="form-label">Upload Audio File (MP3/WAV/M4A/OGG)</label><input type="file" name="audio_file" accept=".mp3,.wav,.m4a,.ogg,.webm" class="form-control"></div>
      <div class="form-group"><label class="form-label">Or Audio URL</label><input type="url" name="audio_url" class="form-control" placeholder="https://..."></div>
    </div>
    <button type="submit" class="btn btn-gold" style="padding:7px 14px; font-size:13px;">+ Add Voice Sample</button>
  </form>

  <?php if (!empty($voiceSamples)): ?>
    <div class="table-wrap">
      <table class="p-table">
        <thead><tr><th>Title</th><th>Audio Preview</th><th>Action</th></tr></thead>
        <tbody>
          <?php foreach ($voiceSamples as $vs): ?>
            <tr>
              <td><strong><?= e(Language::field($vs, 'title')) ?></strong><br><small style="color:var(--ink-muted);"><?= e(Language::field($vs, 'subtitle')) ?></small></td>
              <td><audio controls src="<?= e($vs['audio_url']) ?>" style="height:34px; max-width:260px;"></audio></td>
              <td><a href="<?= e(base_url('admin/cms/samples/delete/' . $vs['id'])) ?>" class="btn btn-outline" style="padding:4px 8px; font-size:12px; color:var(--danger);">Delete</a></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
