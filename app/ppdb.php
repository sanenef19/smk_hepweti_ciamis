<?php
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $q=$pdo->prepare('INSERT INTO applicants(name,nisn,gender,origin_school,phone,major_choice,status) VALUES(?,?,?,?,?,?,?)');
    $q->execute([post_string('name'),post_string('nisn'),post_string('gender'),post_string('origin_school'),post_string('phone'),post_string('major_choice'),'Menunggu']);
    flash('Pendaftaran berhasil dikirim. Panitia PPDB akan menghubungi calon siswa.'); header('Location: '.url('ppdb')); exit;
}
if (current_user()) {
    require_role(['admin']); page_title('PPDB Online');
    $rows=$pdo->query('SELECT * FROM applicants ORDER BY id DESC')->fetchAll();
    ?><div class="panel"><div class="panel-heading"><div><h5>Pendaftar Baru</h5><small>Data calon peserta didik baru.</small></div><span class="count-badge"><?=count($rows)?> pendaftar</span></div>
    <div class="table-responsive"><table class="table"><thead><tr><th>Nama</th><th>NISN</th><th>Asal Sekolah</th><th>HP</th><th>Pilihan Jurusan</th><th>Status</th></tr></thead><tbody><?php foreach($rows as $r): ?><tr><td><?=e($r['name'])?></td><td><?=e($r['nisn'])?></td><td><?=e($r['origin_school'])?></td><td><?=e($r['phone'])?></td><td><?=e($r['major_choice'])?></td><td><?=e($r['status'])?></td></tr><?php endforeach; ?></tbody></table></div></div><?php layout_footer();
} else {
    layout_header('PPDB Online');
    $majors = $pdo->query('SELECT code, name FROM majors ORDER BY name ASC')->fetchAll();
    ?><div class="login-screen"><div class="login-card ppdb-card"><div class="login-logo"><i class="bi bi-mortarboard-fill"></i></div><div class="eyebrow text-center">PENERIMAAN PESERTA DIDIK BARU</div><h2 class="text-center">Daftar Sekarang</h2><p class="text-center text-muted">SMK HEPWETI CIAMIS</p>
    <form method="post"><input type="hidden" name="_csrf" value="<?=e(csrf_token())?>"><div class="row g-3">
    <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input class="form-control" name="name" required></div><div class="col-md-6"><label class="form-label">NISN/NIS</label><input class="form-control" name="nisn" required></div>
    <div class="col-md-6"><label class="form-label">Jenis Kelamin</label><select class="form-select" name="gender"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div><div class="col-md-6"><label class="form-label">Asal Sekolah</label><input class="form-control" name="origin_school" required></div>
    <div class="col-md-6"><label class="form-label">Nomor HP / WhatsApp</label><input class="form-control" name="phone" required></div><div class="col-md-6"><label class="form-label">Pilihan Jurusan</label><select class="form-select" name="major_choice" required><option value="" disabled selected>Pilih jurusan</option><?php foreach ($majors as $major): ?><option value="<?=e($major['name'])?>"><?=e($major['name'])?><?=e($major['code'] ? ' ('.$major['code'].')' : '')?></option><?php endforeach; ?></select></div>
    </div><button class="btn btn-primary w-100 mt-4">Kirim Pendaftaran</button></form><div class="text-center mt-3"><a href="<?=e(url('login'))?>">Login Admin</a></div></div></div><?php layout_footer();
}
