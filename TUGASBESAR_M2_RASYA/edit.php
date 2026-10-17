<?php
require_once 'header.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$data = $id ? ambil_data($id) : null;
if (!$data) { http_response_code(404); echo '<h1>Data tidak ditemukan</h1><a href="' . e(url_modul()) . '">Kembali</a>'; require 'footer.php'; exit; }
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST    ') { cek_csrf(); $errors = proses_simpan($id); }
?>
<div class="heading"><div><span class="eyebrow">FORM PERUBAHAN</span><h1>Edit <?= e($cfg['judul']) ?></h1><p>Perbarui informasi data yang dipilih.</p></div></div>
<div class="panel form-panel"><h2>Edit Data #<?= (int)$id ?></h2><?php tampil_form($data, $errors); ?></div>
<?php require 'footer.php'; ?>
