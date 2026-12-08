<?php $lang = Language::current(); ?>
<div class="p-card">
  <h3 style="margin-bottom:6px;">🗣️ <?= $lang === 'en' ? 'Tongue Twisters Practice & Voice Recording' : 'জিভের ব্যায়াম ও ভয়েস রেকর্ডিং অনুশীলন' ?></h3>
  <p style="font-size:14px; color:var(--ink-muted);">
    <?= $lang === 'en' ? 'Listen to your tutor’s reference voice, read the text aloud, and record your voice directly to earn your score!' : 'শিক্ষিকার রেফারেন্স ভয়েস শুনুন, লেখাটি পড়ুন এবং আপনার নিজের কণ্ঠ রেকর্ড করে জমা দিন।' ?>
  </p>
</div>

<?php if (empty($items)): ?>
  <div class="p-card"><p style="color:var(--ink-muted);"><?= $lang === 'en' ? 'No tongue twisters assigned to your batch yet.' : 'আপনার ব্যাচের জন্য এখনও কোনো টাং টুইস্টার দেওয়া হয়নি।' ?></p></div>
<?php else: ?>
  <div class="p-grid-2">
    <?php foreach ($items as $it): ?>
      <?php $sub = $it['latest_submission']; $id = (int)$it['id']; ?>
      <div class="p-card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; margin-bottom:10px; flex-wrap:wrap;">
          <h4><?= e(Language::field($it, 'title')) ?></h4>
          <span class="badge badge-info"><?= strtoupper(e($it['language'])) ?></span>
        </div>

        <?php if (($it['language'] === 'bn' || $it['language'] === 'both') && !empty($it['text_bn'])): ?>
          <div style="background:var(--paper); border:1px solid var(--border); border-radius:10px; padding:14px; margin-bottom:10px; font-size:17px; line-height:1.8;">
            <?= nl2br(e($it['text_bn'])) ?>
          </div>
        <?php endif; ?>

        <?php if (($it['language'] === 'en' || $it['language'] === 'both') && !empty($it['text_en'])): ?>
          <div style="background:var(--paper); border:1px solid var(--border); border-radius:10px; padding:14px; margin-bottom:10px; font-size:15.5px;" class="font-en">
            <?= nl2br(e($it['text_en'])) ?>
          </div>
        <?php endif; ?>

        <?php if (!empty($it['tutor_audio_path'])): ?>
          <div style="margin:12px 0;">
            <small style="color:var(--ink-muted); display:block; margin-bottom:4px;">🎧 <?= $lang === 'en' ? 'Tutor Reference Voice:' : 'শিক্ষিকার রেফারেন্স ভয়েস:' ?></small>
            <audio controls src="<?= e(base_url($it['tutor_audio_path'])) ?>" style="width:100%; height:38px;"></audio>
          </div>
        <?php endif; ?>

        <!-- In-Browser Voice Recorder -->
        <div style="background:var(--gold-soft); border:1px dashed var(--gold-deep); border-radius:10px; padding:14px; margin-top:12px;">
          <strong style="display:block; margin-bottom:8px; font-size:14px;">🎙️ <?= $lang === 'en' ? 'Record Your Practice' : 'আপনার ভয়েস রেকর্ড করুন' ?></strong>
          <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
            <button type="button" class="btn btn-gold" id="rec-start-<?= $id ?>" onclick="startRecording(<?= $id ?>)">🎙️ Start</button>
            <button type="button" class="btn btn-danger" id="rec-stop-<?= $id ?>" onclick="stopRecording(<?= $id ?>)" style="display:none;">⏹️ Stop</button>
            <span id="rec-status-<?= $id ?>" style="font-size:13px; color:var(--ink-muted);" class="font-en"></span>
          </div>
          <audio id="rec-preview-<?= $id ?>" controls style="display:none; width:100%; height:36px; margin-top:10px;"></audio>
          <button type="button" class="btn btn-success" id="rec-submit-<?= $id ?>" onclick="submitRecording(<?= $id ?>)" style="display:none; margin-top:10px; width:100%;">
            📤 <?= $lang === 'en' ? 'Submit Recording to Tutor' : 'রেকর্ডিং জমা দিন' ?>
          </button>
        </div>

        <!-- Latest Submission & Score -->
        <?php if ($sub): ?>
          <div style="margin-top:14px; padding-top:12px; border-top:1px solid var(--border);">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
              <small style="color:var(--ink-muted);"><?= $lang === 'en' ? 'Your Latest Submission:' : 'আপনার সর্বশেষ রেকর্ডিং:' ?></small>
              <?php if ($sub['status'] === 'reviewed'): ?>
                <span class="badge badge-success" style="font-size:13.5px;">⭐ Score: <?= format_num_lang($sub['score']) ?> / <?= format_num_lang($sub['max_score']) ?></span>
              <?php else: ?>
                <span class="badge badge-warning"><?= $lang === 'en' ? 'Awaiting Tutor Score' : 'মূল্যায়ন অপেক্ষমান' ?></span>
              <?php endif; ?>
            </div>
            <audio controls src="<?= e(base_url($sub['audio_path'])) ?>" style="width:100%; height:36px; margin-top:8px;"></audio>
            <?php if (!empty($sub['tutor_feedback'])): ?>
              <p style="margin-top:6px; font-size:13.5px; color:var(--ink-secondary);"><strong><?= $lang === 'en' ? 'Tutor Feedback:' : 'শিক্ষিকার মন্তব্য:' ?></strong> <?= e($sub['tutor_feedback']) ?></p>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<script>
const csrfToken = <?= json_encode(csrf_token()) ?>;
const submitUrl = <?= json_encode(base_url('student/tongue-twisters/submit')) ?>;
const recorders = {};
const recordedBlobs = {};

async function startRecording(id) {
  try {
    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
    const mr = new MediaRecorder(stream);
    const chunks = [];
    mr.ondataavailable = e => { if (e.data.size > 0) chunks.push(e.data); };
    mr.onstop = () => {
      stream.getTracks().forEach(t => t.stop());
      const blob = new Blob(chunks, { type: mr.mimeType || 'audio/webm' });
      recordedBlobs[id] = blob;
      const preview = document.getElementById('rec-preview-' + id);
      preview.src = URL.createObjectURL(blob);
      preview.style.display = 'block';
      document.getElementById('rec-submit-' + id).style.display = 'inline-flex';
      document.getElementById('rec-status-' + id).innerText = 'Ready to submit';
    };
    mr.start();
    recorders[id] = mr;
    document.getElementById('rec-start-' + id).style.display = 'none';
    document.getElementById('rec-stop-' + id).style.display = 'inline-flex';
    document.getElementById('rec-status-' + id).innerText = 'Recording...';
  } catch (err) {
    alert('Microphone permission is required to record your voice.');
  }
}

function stopRecording(id) {
  if (recorders[id] && recorders[id].state !== 'inactive') {
    recorders[id].stop();
    document.getElementById('rec-start-' + id).style.display = 'inline-flex';
    document.getElementById('rec-stop-' + id).style.display = 'none';
  }
}

async function submitRecording(id) {
  const blob = recordedBlobs[id];
  if (!blob) return;
  const btn = document.getElementById('rec-submit-' + id);
  btn.disabled = true;
  btn.innerText = 'Uploading...';

  const fd = new FormData();
  fd.append('csrf_token', csrfToken);
  fd.append('tongue_twister_id', id);
  fd.append('audio', blob, 'recording_' + id + '.webm');

  const res = await fetch(submitUrl, { method: 'POST', body: fd });
  const data = await res.json();
  if (data.ok) {
    window.location.reload();
  } else {
    alert(data.error || 'Upload failed');
    btn.disabled = false;
    btn.innerText = 'Submit Recording';
  }
}
</script>
