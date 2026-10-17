
<?php
require_once __DIR__ . '/koneksi.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$modul = $_GET['modul'] ?? 'menu';

$konfigurasi = [
    'menu' => [
        'judul' => 'Buku Menu',
        'tabel' => 'menu',
        'fields' => [
            'nama_menu' => [
                'label' => 'Nama Menu',
                'type' => 'text',
                'required' => true
            ],
            'kategori' => [
                'label' => 'Kategori',
                'type' => 'select',
                'options' => ['Makanan', 'Minuman'],
                'required' => true
            ],
            'harga' => [
                'label' => 'Harga (Rp)',
                'type' => 'number',
                'min' => 0,
                'required' => true
            ],
            'stok' => [
                'label' => 'Stok',
                'type' => 'number',
                'min' => 0,
                'required' => true
            ],
            'deskripsi' => [
                'label' => 'Deskripsi',
                'type' => 'textarea'
            ]
        ]
    ],

    'meja' => [
        'judul' => 'Master Meja & Area',
        'tabel' => 'meja',
        'fields' => [
            'nomor_meja' => [
                'label' => 'Nomor Meja',
                'type' => 'text',
                'required' => true
            ],
            'kapasitas' => [
                'label' => 'Kapasitas Kursi',
                'type' => 'select',
                'options' => ['2', '4', '8'],
                'required' => true
            ],
            'zona' => [
                'label' => 'Area',
                'type' => 'select',
                'options' => ['Indoor', 'VIP'],
                'required' => true
            ],
            'status' => [
                'label' => 'Status Meja',
                'type' => 'select',
                'options' => [
                    'Tersedia',
                    'Terisi',
                    'Reservasi',
                    'Nonaktif'
                ],
                'required' => true
            ]
        ]
    ],

    'pegawai' => [
        'judul' => 'Staff & Pegawai',
        'tabel' => 'staff',
        'fields' => [
            'nama' => [
                'label' => 'Nama Pegawai',
                'type' => 'text',
                'required' => true
            ],
            'jabatan' => [
                'label' => 'Jabatan',
                'type' => 'select',
                'options' => [
                    'Chef',
                    'Waiter',
                    'Kasir',
                    'Manajer',
                    'Lainnya'
                ],
                'required' => true
            ],
            'no_kontak' => [
                'label' => 'Nomor Kontak',
                'type' => 'text',
                'required' => true
            ],
            'tanggal_bergabung' => [
                'label' => 'Tanggal Bergabung',
                'type' => 'date',
                'required' => true
            ]
        ]
    ],

    'supplier' => [
        'judul' => 'Supplier Bahan Baku',
        'tabel' => 'supplier',
        'fields' => [
            'nama_supplier' => [
                'label' => 'Nama Supplier',
                'type' => 'text',
                'required' => true
            ],
            'alamat' => [
                'label' => 'Alamat Toko / Vendor',
                'type' => 'textarea',
                'required' => true
            ],
            'no_kontak' => [
                'label' => 'Nomor Kontak',
                'type' => 'text',
                'required' => true
            ],
            'jenis_pasokan' => [
                'label' => 'Jenis Pasokan',
                'type' => 'select',
                'options' => [
                    'Segar',
                    'Kering',
                    'Segar dan Kering'
                ],
                'required' => true
            ]
        ]
    ]
];

if (!isset($konfigurasi[$modul])) {
    http_response_code(404);
    die('Modul tidak ditemukan.');
}

$cfg = $konfigurasi[$modul];

foreach ($cfg['fields'] as $namaKolom => &$infoKolom) {
    if (($infoKolom['type'] ?? '') !== 'select') {
        continue;
    }

    try {
        $namaTabel = $cfg['tabel'];

        $sqlEnum = "SHOW COLUMNS FROM `$namaTabel` LIKE ?";

        $stmtEnum = $koneksi->prepare($sqlEnum);
        $stmtEnum->bind_param('s', $namaKolom);
        $stmtEnum->execute();

        $hasilEnum = $stmtEnum->get_result()->fetch_assoc();
        $stmtEnum->close();

        $tipeKolom = $hasilEnum['Type'] ?? '';

        if (preg_match('/^enum\((.*)\)$/i', $tipeKolom, $cocok)) {
            preg_match_all(
                "/'((?:[^'\\\\]|\\\\.)*)'/",
                $cocok[1],
                $nilaiEnum
            );

            if (!empty($nilaiEnum[1])) {
                $infoKolom['options'] = array_map(
                    fn($nilai) => stripcslashes($nilai),
                    $nilaiEnum[1]
                );
            }
        }

    } catch (mysqli_sql_exception $exception) {
        error_log(
            'Gagal membaca opsi ENUM: ' .
            $exception->getMessage()
        );
    }
}

unset($infoKolom);

function e($value)
{
    return htmlspecialchars(
        (string) ($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

function url_modul($halaman = 'index.php', $tambahan = [])
{
    global $modul;

    return $halaman . '?' . http_build_query(
        array_merge(['modul' => $modul], $tambahan)
    );
}

function ambil_data($id)
{
    global $koneksi, $cfg;

    $sql = "SELECT * FROM `{$cfg['tabel']}` WHERE id = ?";

    $stmt = $koneksi->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();

    $hasil = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    return $hasil;
}

function proses_simpan($id = null)
{
    global $koneksi, $cfg;

    $values = [];
    $errors = [];

    foreach ($cfg['fields'] as $field => $info) {
        $value = trim((string) ($_POST[$field] ?? ''));

        if (!empty($info['required']) && $value === '') {
            $errors[] = $info['label'] . ' wajib diisi.';
        }

        if (
            isset($info['options']) &&
            $value !== '' &&
            !in_array($value, $info['options'], true)
        ) {
            $errors[] = $info['label'] . ' tidak valid.';
        }

        if (
            $info['type'] === 'number' &&
            $value !== '' &&
            (
                !is_numeric($value) ||
                (float) $value < ($info['min'] ?? 0)
            )
        ) {
            $errors[] = $info['label'] . ' harus angka yang valid.';
        }

        if ($info['type'] === 'date' && $value !== '') {
            $tanggal = DateTime::createFromFormat(
                '!Y-m-d',
                $value
            );

            if (
                !$tanggal ||
                $tanggal->format('Y-m-d') !== $value
            ) {
                $errors[] = 'Tanggal tidak valid.';
            }
        }

        $values[$field] = $value;
    }

    if (!empty($errors)) {
        return $errors;
    }

    $fields = array_keys($values);

    try {
        if ($id === null) {
            $columns = implode(
                ', ',
                array_map(fn($f) => "`$f`", $fields)
            );

            $marks = implode(
                ', ',
                array_fill(0, count($fields), '?')
            );

            $sql = "INSERT INTO `{$cfg['tabel']}`
                    ($columns) VALUES ($marks)";

        } else {
            $sets = implode(
                ', ',
                array_map(fn($f) => "`$f` = ?", $fields)
            );

            $sql = "UPDATE `{$cfg['tabel']}`
                    SET $sets WHERE id = ?";

            $values['id'] = (int) $id;
        }

        $stmt = $koneksi->prepare($sql);

        $params = array_values($values);

        $types = str_repeat('s', count($params));

        if ($id !== null) {
            $types = substr($types, 0, -1) . 'i';
        }

        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $stmt->close();

    } catch (mysqli_sql_exception $ex) {
        error_log(
            'Kesalahan CRUD CafeKu: ' .
            $ex->getMessage()
        );

        if ($ex->getCode() == 1062) {
            return [
                'Data sudah terdaftar. Periksa nilai yang harus unik.'
            ];
        }

        return [
            'Gagal menyimpan data. Periksa kesesuaian tabel dan kolom database.'
        ];
    }

    header(
        'Location: ' . url_modul(
            'index.php',
            ['pesan' => 'tersimpan']
        )
    );

    exit;
}

function tampil_form($data = [], $errors = [])
{
    global $cfg;

    if (!empty($errors)) {
        echo '<div class="alert error">';
        echo '<strong>Periksa kembali data:</strong><ul>';

        foreach ($errors as $err) {
            echo '<li>' . e($err) . '</li>';
        }

        echo '</ul></div>';
    }

    echo '<form method="post" class="form" autocomplete="off">';

    echo '<input type="hidden" name="csrf" value="' .
         e($_SESSION['csrf']) . '">';

    foreach ($cfg['fields'] as $field => $info) {
        $value = $_POST[$field] ?? $data[$field] ?? '';

        echo '<div class="field">';

        echo '<label for="' . e($field) . '">';
        echo e($info['label']);

        if (!empty($info['required'])) {
            echo ' <span class="required">*</span>';
        }

        echo '</label>';

        $required = !empty($info['required'])
            ? ' required'
            : '';

        if ($info['type'] === 'textarea') {
            echo '<textarea id="' . e($field) .
                 '" name="' . e($field) .
                 '"' . $required .
                 ' rows="3">' . e($value) .
                 '</textarea>';

        } elseif ($info['type'] === 'select') {
            echo '<select id="' . e($field) .
                 '" name="' . e($field) .
                 '"' . $required . '>';

            echo '<option value="">-- Pilih --</option>';

            foreach ($info['options'] as $option) {
                $selected = (string) $value === (string) $option
                    ? ' selected'
                    : '';

                echo '<option value="' . e($option) .
                     '"' . $selected . '>' .
                     e($option) . '</option>';
            }

            echo '</select>';

        } else {
            $min = isset($info['min'])
                ? ' min="' . (int) $info['min'] . '"'
                : '';

            echo '<input id="' . e($field) .
                 '" name="' . e($field) .
                 '" type="' . e($info['type']) .
                 '" value="' . e($value) .
                 '"' . $min . $required . '>';
        }

        echo '</div>';
    }

    echo '<div class="actions">';
    echo '<button class="btn primary" type="submit">';
    echo 'Simpan Data</button>';

    echo '<a class="btn plain" href="' .
         e(url_modul()) . '">Batal</a>';

    echo '</div></form>';
}

function cek_csrf()
{
    if (
        !isset($_SESSION['csrf']) ||
        !hash_equals(
            $_SESSION['csrf'],
            (string) ($_POST['csrf'] ?? '')
        )
    ) {
        http_response_code(403);
        die('Permintaan tidak valid. Refresh halaman dan coba lagi.');
    }
}
