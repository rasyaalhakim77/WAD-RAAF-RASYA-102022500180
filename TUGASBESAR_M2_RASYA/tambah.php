
<?php
require_once 'header.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    cek_csrf();

    $errors = proses_simpan();

    if (!is_array($errors)) {
        $errors = [];
    }
}
?>

<div class="heading">
    <div>
        <span class="eyebrow">FORM INPUT</span>

        <h1>
            Tambah <?= e($cfg['judul']) ?>
        </h1>

        <p>
            Masukkan informasi sesuai kolom yang tersedia.
        </p>
    </div>

    <a
        href="<?= e(url_modul('index.php')) ?>"
        class="btn plain"
    >
        Kembali
    </a>
</div>

<div class="panel form-panel">
    <h2>Data Baru</h2>

    <p>
        Lengkapi formulir berikut untuk menambahkan data
        <?= e(strtolower($cfg['judul'])) ?>.
    </p>

    <?php tampil_form([], $errors); ?>
</div>

<?php
require_once 'footer.php';
?>
