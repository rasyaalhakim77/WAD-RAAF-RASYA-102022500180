<?php
require_once 'header.php';

$cari = trim((string) ($_GET['cari'] ?? ''));
$fields = array_keys($cfg['fields']);
$data = null;
$error = '';
$where = '';

if ($cari !== '') {
    $parts = [];

    foreach ($fields as $field) {
        $parts[] = "`$field` LIKE ?";
    }

    $where = ' WHERE ' . implode(' OR ', $parts);
}

$sql = "SELECT * FROM `{$cfg['tabel']}`"
     . $where
     . " ORDER BY id DESC";

try {
    $stmt = $koneksi->prepare($sql);

    if ($cari !== '') {
        $searchValues = array_fill(
            0,
            count($fields),
            '%' . $cari . '%'
        );

        $types = str_repeat('s', count($fields));
        $stmt->bind_param($types, ...$searchValues);
    }

    $stmt->execute();
    $data = $stmt->get_result();

} catch (mysqli_sql_exception $e) {
    error_log('Kesalahan mengambil data: ' . $e->getMessage());

    $error = 'Data belum dapat ditampilkan. Periksa nama tabel dan kolom database.';
}

$pesan = $_GET['pesan'] ?? '';
?>

<div class="heading">
    <div>
        <span class="eyebrow">PENGELOLAAN DATA</span>
        <h1><?= e($cfg['judul']) ?></h1>
        <p>
            Kelola dan perbarui data
            <?= e(strtolower($cfg['judul'])) ?>
            restoran.
        </p>
    </div>

    <a
        href="<?= e(url_modul('tambah.php')) ?>"
        class="btn primary"
    >
        + Tambah Data
    </a>
</div>

<?php if (in_array($pesan, ['tersimpan', 'dihapus'], true)): ?>
    <div class="alert success">
        Data berhasil <?= $pesan === 'dihapus' ? 'dihapus' : 'disimpan' ?>.
    </div>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <div class="alert error">
        <?= e($error) ?>
    </div>
<?php endif; ?>

<div class="panel">
    <div class="panel-head">
        <div>
            <h2>Daftar <?= e($cfg['judul']) ?></h2>
            <p>
                <?= $data ? (int) $data->num_rows : 0 ?>
                data ditemukan
            </p>
        </div>

        <form method="get" class="search">
            <input
                type="hidden"
                name="modul"
                value="<?= e($modul) ?>"
            >

            <input
                type="text"
                name="cari"
                value="<?= e($cari) ?>"
                placeholder="Cari data..."
            >

            <button class="btn plain" type="submit">
                Cari
            </button>

            <?php if ($cari !== ''): ?>
                <a
                    class="btn plain"
                    href="<?= e(url_modul()) ?>"
                >
                    Reset
                </a>
            <?php endif; ?>
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>

                    <?php foreach ($cfg['fields'] as $field => $info): ?>
                        <th><?= e($info['label']) ?></th>
                    <?php endforeach; ?>

                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $no = 1;

                if ($data):
                    while ($row = $data->fetch_assoc()):
                ?>
                    <tr>
                        <td class="muted">
                            <?= $no++ ?>
                        </td>

                            <?php foreach ($cfg['fields'] as $field => $info): ?>
                                <td>
                                    <?php
                                    $nilai = $row[$field] ?? '';

                                    if ($field === 'harga'):
                                    ?>
                                        Rp <?= number_format(
                                            (float) $nilai,
                                            0,
                                            ',',
                                            '.'
                                        ) ?>

                                    <?php elseif ($field === 'status'): ?>
                                        <span class="pill">
                                            <?= e($nilai) ?>
                                        </span>

                                    <?php else: ?>
                                        <?= e($nilai) ?>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>

                        <td>
                            <div class="row-actions">
                                <a
                                    class="edit"
                                    href="<?= e(url_modul(
                                        'edit.php',
                                        ['id' => $row['id']]
                                    )) ?>"
                                >
                                    Edit
                                </a>

                                <form
                                    method="post"
                                    action="<?= e(url_modul('hapus.php')) ?>"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?');"
                                >
                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int) $row['id'] ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="csrf"
                                        value="<?= e($_SESSION['csrf']) ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="delete"
                                    >
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php
                    endwhile;
                endif;
                ?>

                <?php if ($no === 1): ?>
                    <tr>
                        <td
                            colspan="<?= count($fields) + 2 ?>"
                            class="empty"
                        >
                            <?php if ($error !== ''): ?>
                                Data tidak dapat dimuat.
                                Silakan periksa database.
                            <?php elseif ($cari !== ''): ?>
                                Tidak ada data yang cocok dengan pencarian.
                            <?php else: ?>
                                Belum ada data. Klik "Tambah Data"
                                untuk mulai mengisi.
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
if (isset($stmt) && $stmt instanceof mysqli_stmt) {
    $stmt->close();
}

require_once 'footer.php';
?>

