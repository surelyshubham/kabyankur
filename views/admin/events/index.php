<?php $lang = Language::current(); ?>
<div class="p-card">
  <h3 style="margin-bottom:14px;">🎉 <?= $lang === 'en' ? 'Create New Event (Online / Offline)' : 'নতুন অনুষ্ঠান তৈরি করুন' ?></h3>
  <form method="POST" action="<?= e(base_url('admin/events/create')) ?>">
    <?= csrf_field() ?>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Title (Bangla) *</label><input class="form-control" type="text" name="title_bn" required></div>
      <div class="form-group"><label class="form-label">Title (English)</label><input class="form-control" type="text" name="title_en"></div>
    </div>
    <div class="p-grid-2">
      <div class="form-group"><label class="form-label">Description (Bangla) *</label><textarea class="form-control" name="description_bn" rows="3" required></textarea></div>
      <div class="form-group"><label class="form-label">Description (English)</label><textarea class="form-control" name="description_en" rows="3"></textarea></div>
    </div>
    <div class="p-grid-3">
      <div class="form-group">
        <label class="form-label">Event Mode *</label>
        <select class="form-control" name="event_mode">
          <option value="online">Online (Meet Link)</option>
          <option value="offline">Offline (Venue + Google Maps)</option>
        </select>
      </div>
      <div class="form-group"><label class="form-label">Banner Image URL</label><input class="form-control" type="url" name="banner_url" placeholder="https://..."></div>
      <div class="form-group"><label class="form-label">Max Seats (blank = unlimited)</label><input class="form-control" type="number" name="max_seats" min="1"></div>
    </div>
    <div class="p-grid-3">
      <div class="form-group"><label class="form-label">Online Meet Link (hidden until registered)</label><input class="form-control" type="url" name="meet_link"></div>
      <div class="form-group"><label class="form-label">Offline Venue Address</label><input class="form-control" type="text" name="venue_address"></div>
      <div class="form-group"><label class="form-label">Google Maps URL</label><input class="form-control" type="url" name="google_maps_url" placeholder="https://maps.google.com/..."></div>
    </div>
    <div class="p-grid-3">
      <div class="form-group"><label class="form-label">Start Date & Time *</label><input class="form-control" type="datetime-local" name="start_datetime" required></div>
      <div class="form-group"><label class="form-label">End Date & Time *</label><input class="form-control" type="datetime-local" name="end_datetime" required></div>
      <div class="form-group"><label class="form-label">Registration Deadline <small style="color:var(--ink-muted);">(blank = Past/Archive)</small></label><input class="form-control" type="datetime-local" name="registration_deadline"></div>
    </div>
    <div class="p-grid-3" style="background:var(--gold-soft); padding:12px; border-radius:8px; margin-bottom:14px;">
      <div class="form-group" style="display:flex; align-items:center;"><label><input type="checkbox" name="is_paid"> <strong>Paid Event (Cashfree)</strong></label></div>
      <div class="form-group"><label class="form-label">Guest / Regular Fee (₹)</label><input class="form-control" type="number" name="guest_fee" value="0"></div>
      <div class="form-group"><label class="form-label">Enrolled Student Discounted Fee (₹)</label><input class="form-control" type="number" name="student_fee" value="0"></div>
    </div>

    <!-- Multiple Partners -->
    <div style="border:1px solid var(--border); padding:14px; border-radius:10px; margin-bottom:14px;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
        <strong>🤝 Event Partners (Optional — Add Multiple)</strong>
        <button type="button" class="btn btn-outline" style="padding:4px 10px; font-size:12px;" onclick="addPartnerRow()">+ Add Partner</button>
      </div>
      <div id="partners-container">
        <div class="p-grid-3" style="margin-bottom:8px;">
          <input class="form-control" type="text" name="partner_name[]" placeholder="Partner Name">
          <input class="form-control" type="text" name="partner_role[]" placeholder="Role (e.g. Co-Host)">
          <input class="form-control" type="url" name="partner_url[]" placeholder="Website URL">
        </div>
      </div>
    </div>

    <button type="submit" class="btn btn-gold">+ Publish Event</button>
  </form>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;">Published Events & Shareable Links</h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>Event</th><th>Mode / Fee</th><th>Dates</th><th>Confirmed</th><th>Shareable URL</th></tr></thead>
      <tbody>
        <?php foreach ($events as $ev): ?>
          <tr>
            <td><strong><?= e(Language::field($ev, 'title')) ?></strong></td>
            <td><?= strtoupper(e($ev['event_mode'])) ?> / <?= $ev['is_paid'] ? ('₹' . (int)$ev['guest_fee'] . ' (Stu: ₹' . (int)$ev['student_fee'] . ')') : 'FREE' ?></td>
            <td class="font-en" style="font-size:12.5px;"><?= e($ev['start_datetime']) ?></td>
            <td><?= (int)$ev['confirmed_count'] ?><?= $ev['max_seats'] ? (' / ' . (int)$ev['max_seats']) : '' ?></td>
            <td><a href="<?= e(base_url('events/' . $ev['slug'])) ?>" target="_blank" class="btn btn-outline" style="padding:4px 10px; font-size:12px;">Open / Share ↗</a></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="p-card">
  <h3 style="margin-bottom:14px;">Event Registrations</h3>
  <div class="table-wrap">
    <table class="p-table">
      <thead><tr><th>Code</th><th>Event</th><th>Attendee</th><th>Type / Fee</th><th>Payment Status</th></tr></thead>
      <tbody>
        <?php foreach ($registrations as $r): ?>
          <tr>
            <td class="font-en"><strong><?= e($r['registration_code']) ?></strong></td>
            <td><?= e($r['event_title_bn']) ?></td>
            <td><?= e($r['attendee_name']) ?><br><small class="font-en"><?= e($r['attendee_email']) ?> | <?= e($r['attendee_phone']) ?></small></td>
            <td><span class="badge badge-info"><?= strtoupper(e($r['attendee_type'])) ?></span> ₹<?= (int)$r['fee_applicable'] ?></td>
            <td>
              <span class="badge badge-<?= in_array($r['payment_status'],['free','paid'])?'success':'warning' ?>"><?= strtoupper(e($r['payment_status'])) ?></span>
              <?php if ($r['payment_status'] === 'pending'): ?>
                <form method="POST" action="<?= e(base_url('admin/events/mark-paid')) ?>" style="display:inline;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="registration_id" value="<?= (int)$r['id'] ?>">
                  <button type="submit" class="btn btn-gold" style="padding:3px 8px; font-size:11px;">Mark Paid</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
function addPartnerRow() {
  const div = document.createElement('div');
  div.className = 'p-grid-3';
  div.style.marginBottom = '8px';
  div.innerHTML = '<input class="form-control" type="text" name="partner_name[]" placeholder="Partner Name">'
                + '<input class="form-control" type="text" name="partner_role[]" placeholder="Role (e.g. Sponsor)">'
                + '<input class="form-control" type="url" name="partner_url[]" placeholder="Website URL">';
  document.getElementById('partners-container').appendChild(div);
}
</script>
