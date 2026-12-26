<?php
require_role(['admin','guru','siswa']);
global $pdo;
$pdo->exec("CREATE TABLE IF NOT EXISTS events_hfc (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  event_date DATE NOT NULL,
  location VARCHAR(150) NOT NULL DEFAULT '',
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

if ($_SERVER['REQUEST_METHOD']==='POST' && can_manage()) {
  if (($_POST['action']??'')==='delete') {
    $pdo->prepare("DELETE FROM events_hfc WHERE id=?")->execute([(int)($_POST['id']??0)]);
    flash('Event berhasil dihapus.');
  } else {
    $title=post_string('title'); $date=post_string('event_date');
    if ($title && $date) {
      $pdo->prepare("INSERT INTO events_hfc(title,event_date,location,description) VALUES(?,?,?,?)")
          ->execute([$title,$date,post_string('location'),post_string('description')]);
      flash('Event berhasil ditambahkan.');
    } else flash('Nama event dan tanggal wajib diisi.','danger');
  }
  header('Location: '.url('event-hfc')); exit;
}
$events=$pdo->query("SELECT * FROM events_hfc ORDER BY event_date DESC")->fetchAll();
page_title('Event HFC');
?>
<?php if (can_manage()): ?>
<div class="panel">
  <div class="panel-heading"><div><h5>Tambah Event</h5><small>Isi data kegiatan SMK Hepweti Ciamis.</small></div></div>
  <form method="post" class="record-form">
    <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
    <div class="row g-3">
      <div class="col-md-5"><label class="form-label">Nama Event</label><input name="title" class="form-control" required></div>
      <div class="col-md-3"><label class="form-label">Tanggal</label><input type="date" name="event_date" class="form-control" required></div>
      <div class="col-md-4"><label class="form-label">Lokasi</label><input name="location" class="form-control"></div>
      <div class="col-12"><label class="form-label">Deskripsi</label><textarea name="description" class="form-control" rows="3"></textarea></div>
      <div class="col-12"><button class="btn btn-primary">Simpan Event</button></div>
    </div>
  </form>
</div>
<?php endif; ?>
<div class="panel">
  <div class="panel-heading"><div><h5>Daftar Event</h5><small><?=count($events)?> event tercatat.</small></div></div>
  <?php if (!$events): ?><p class="text-muted mb-0">Belum ada event.</p><?php endif; ?>
  <?php foreach ($events as $ev): ?>
  <div class="d-flex justify-content-between align-items-start border-bottom py-3">
    <div>
      <strong><?=e($ev['title'])?></strong>
      <div class="text-muted small"><?=e(date('d M Y',strtotime($ev['event_date'])))?><?= $ev['location'] ? ' · '.e($ev['location']) : '' ?></div>
      <?php if ($ev['description']): ?><p class="mb-0 mt-1"><?=nl2br(e($ev['description']))?></p><?php endif; ?>
    </div>
    <?php if (can_manage()): ?>
    <form method="post" onsubmit="return confirm('Hapus event ini?')">
      <input type="hidden" name="_csrf" value="<?=e(csrf_token())?>">
      <input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$ev['id']?>">
      <button class="btn btn-sm btn-outline-danger">Hapus</button>
    </form>
    <?php endif; ?>
  </div>
  <?php endforeach; ?>
</div>
<?php layout_footer();
