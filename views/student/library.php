<?php $lang = Language::current(); ?>
<div class="p-card" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
  <button class="btn btn-gold" onclick="filterLib('all')"><?= $lang === 'en' ? 'All' : 'সকল' ?></button>
  <button class="btn btn-outline" onclick="filterLib('youtube')">🎬 <?= $lang === 'en' ? 'Tutorial Videos' : 'টিউটোরিয়াল ভিডিও' ?></button>
  <button class="btn btn-outline" onclick="filterLib('drive_audio')">🎧 <?= $lang === 'en' ? 'Audio Clips' : 'অডিও পাঠ' ?></button>
  <button class="btn btn-outline" onclick="filterLib('lyrics_text')">📖 <?= $lang === 'en' ? 'Poem Lyrics' : 'কবিতার লিরিক্স' ?></button>
  <button class="btn btn-outline" onclick="filterLib('drive_pdf')">📄 <?= $lang === 'en' ? 'Drive PDFs' : 'পিডিএফ' ?></button>
</div>

<?php if (empty($items)): ?>
  <div class="p-card"><p style="color:var(--ink-muted);"><?= $lang === 'en' ? 'No study materials published for your batch yet.' : 'আপনার ব্যাচের জন্য এখনও কোনো পাঠ্য উপকরণ প্রকাশিত হয়নি।' ?></p></div>
<?php else: ?>
  <div class="p-grid-2">
    <?php foreach ($items as $item): ?>
      <div class="p-card lib-card" data-type="<?= e($item['media_type']) ?>">
        <span class="badge badge-info" style="margin-bottom:8px;"><?= e($item['media_type']) ?></span>
        <h3 style="margin-bottom:12px;"><?= e(Language::field($item, 'title')) ?></h3>

        <?php if ($item['media_type'] === 'youtube' && !empty($item['media_url'])): ?>
          <?php $ytId = LibraryItem::extractYoutubeId($item['media_url']); ?>
          <div style="position:relative; padding-bottom:56.25%; height:0; overflow:hidden; border-radius:10px;">
            <iframe src="https://www.youtube-nocookie.com/embed/<?= e($ytId) ?>" allowfullscreen style="position:absolute; top:0; left:0; width:100%; height:100%; border:0;"></iframe>
          </div>
        <?php elseif ($item['media_type'] === 'drive_audio' && !empty($item['media_url'])): ?>
          <?php $did = LibraryItem::extractDriveId($item['media_url']); ?>
          <iframe src="https://drive.google.com/file/d/<?= e($did) ?>/preview" style="width:100%; height:90px; border:1px solid var(--border); border-radius:8px;"></iframe>
        <?php elseif ($item['media_type'] === 'drive_pdf' && !empty($item['media_url'])): ?>
          <?php $did = LibraryItem::extractDriveId($item['media_url']); ?>
          <a href="https://drive.google.com/file/d/<?= e($did) ?>/view" target="_blank" class="btn btn-gold">📄 <?= $lang === 'en' ? 'Open Poem PDF' : 'পিডিএফ দেখুন' ?></a>
        <?php elseif ($item['media_type'] === 'lyrics_text'): ?>
          <div style="background:var(--paper); border:1px solid var(--border); border-radius:10px; padding:16px; line-height:1.95; white-space:pre-line;">
            <?= e(Language::field($item, 'lyrics')) ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<script>
function filterLib(type) {
  document.querySelectorAll('.lib-card').forEach(c => {
    c.style.display = (type === 'all' || c.getAttribute('data-type') === type) ? 'block' : 'none';
  });
}
</script>
