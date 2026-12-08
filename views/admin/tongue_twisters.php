<?php $lang = Language::current(); ?>
<div class="p-grid-2">
  <!-- Create Tongue Twister Form -->
  <div class="p-card">
    <h3 style="margin-bottom:14px;">🗣️ <?= $lang === 'en' ? 'Create Tongue Twister' : 'নতুন টাং টুইস্টার তৈরি করুন' ?></h3>
    <form method="POST" action="<?= e(base_url('admin/tongue-twisters/create')) ?>" enctype="multipart/form-data">
      <?= csrf_field() ?>
      <div class="p-grid-2">
        <div class="form-group">
          <label class="form-label"><?= $lang === 'en' ? 'Available Language *' : 'ভাষা নির্বাচন করুন *' ?></label>
          <select class="form-control" name="language" required>
            <option value="bn">বাংলা (Bangla Only)</option>
            <option value="en">English Only</option>
            <option value="both">Both (বাংলা + English)</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label"><?= $lang === 'en' ? 'Assign to Group / Batch' : 'ব্যাচ / গ্রুপ নির্বাচন করুন' ?></label>
          <select class="form-control" name="batch_id">
            <option value=""><?= $lang === 'en' ? 'All Batches / Groups' : 'সকল ব্যাচ' ?></option>
            <?php foreach ($batches as $b): ?>
              <option value="<?= (int)$b['id'] ?>"><?= e(Language::field($b, 'name')) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="p-grid-2">
        <div class="form-group"><label class="form-label">Title (Bangla) *</label><input class="form-control" type="text" name="title_bn" required></div>
        <div class="form-group"><label class="form-label">Title (English)</label><input class="form-control" type="text" name="title_en"></div>
      </div>

      <div class="p-grid-2">
        <div class="form-group"><label class="form-label">Written Words (Bangla)</label><textarea class="form-control" name="text_bn" rows="3" placeholder="যেমন: পাখি পাকা পেঁপে খায়..."></textarea></div>
        <div class="form-group"><label class="form-label">Written Words (English)</label><textarea class="form-control" name="text_en" rows="3" placeholder="e.g. She sells seashells..."></textarea></div>
      </div>

      <div class="form-group">
        <label class="form-label">🎙️ <?= $lang === 'en' ? 'Upload Reference Voice (MP3/WAV/OGG/M4A/WEBM, Max 10MB)' : 'শিক্ষিকার রেফারেন্স ভয়েস আপলোড করুন (MP3/WAV/M4A)' ?></label>
        <input class="form-control" type="file" name="tutor_audio" accept="audio/*">
      </div>

      <button type="submit" class="btn btn-gold">+ <?= $lang === 'en' ? 'Publish Tongue Twister' : 'প্রকাশ করুন' ?></button>
    </form>
  </div>

  <!-- Published Tongue Twisters List -->
  <div class="p-card">
    <h3 style="margin-bottom:14px;"><?= $lang === 'en' ? 'Assigned Tongue Twisters' : 'প্রকাশিত টাং টুইস্টার তালিকা' ?></h3>
    <?php if (empty($items)): ?>
      <p style="color:var(--ink-muted); font-size:14px;">No tongue twisters created yet.</p>
    <?php else: ?>
      <?php foreach ($items as $it): ?>
        <div style="border:1px solid var(--border); border-radius:10px; padding:12px; margin-bottom:10px; background:var(--paper);">
          <div style="display:flex; justify-content:space-between; gap:8px; flex-wrap:wrap;">
            <strong><?= e(Language::field($it, 'title')) ?></strong>
            <div style="display:flex; gap:6px;">
              <span class="badge badge-info"><?= strtoupper(e($it['language'])) ?></span>
              <span class="badge badge-warning"><?= e($it['batch_name_bn'] ?: 'All Batches') ?></span>
            </div>
          </div>
          <?php if (!empty($it['tutor_audio_path'])): ?>
            <audio controls src="<?= e(base_url($it['tutor_audio_path'])) ?>" style="width:100%; height:36px; margin-top:8px;"></audio>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<!-- Student Voice Submissions & Scoring Queue -->
<div class="p-card">
  <h3 style="margin-bottom:14px;">🎧 <?= $lang === 'en' ? 'Student Recordings & Scoring' : 'শিক্ষার্থীদের রেকর্ডিং ও স্কোরিং' ?></h3>
  <?php if (empty($submissions)): ?>
    <p style="color:var(--ink-muted); font-size:14px;">No student recordings submitted yet.</p>
  <?php else: ?>
    <div class="table-wrap">
      <table class="p-table">
        <thead><tr><th>Student</th><th>Tongue Twister</th><th>Recording</th><th>Score & Feedback</th></tr></thead>
        <tbody>
          <?php foreach ($submissions as $sub): ?>
            <tr>
              <td>
                <strong class="font-en"><?= e($sub['student_code']) ?></strong><br>
                <?= e(Language::field($sub, 'name')) ?><br>
                <small style="color:var(--ink-muted);"><?= e($sub['batch_name_bn'] ?: 'No Batch') ?></small>
              </td>
              <td>
                <strong><?= e(Language::field($sub, 'title')) ?></strong><br>
                <span class="badge badge-<?= $sub['status']==='reviewed'?'success':'warning' ?>"><?= strtoupper(e($sub['status'])) ?></span>
              </td>
              <td>
                <audio controls src="<?= e(base_url($sub['audio_path'])) ?>" style="max-width:240px; height:38px;"></audio>
              </td>
              <td>
                <form method="POST" action="<?= e(base_url('admin/tongue-twisters/score')) ?>" style="display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="submission_id" value="<?= (int)$sub['id'] ?>">
                  <input type="number" step="0.5" min="0" max="10" name="score" value="<?= e($sub['score'] ?? '') ?>" placeholder="Score" class="form-control" style="width:75px; padding:5px;" required>
                  <input type="hidden" name="max_score" value="10">
                  <span style="font-size:12px;">/ 10</span>
                  <input type="text" name="tutor_feedback" value="<?= e($sub['tutor_feedback'] ?? '') ?>" placeholder="Feedback..." class="form-control" style="width:160px; padding:5px;">
                  <button type="submit" class="btn btn-gold" style="padding:5px 12px; font-size:12px;">Save Score</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
