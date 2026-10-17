CREATE DATABASE IF NOT EXISTS cafeku CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cafeku;

CREATE TABLE IF NOT EXISTS menu (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(150) NOT NULL,
    kategori ENUM('Makanan','Minuman') NOT NULL,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    deskripsi TEXT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS meja (
    
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nomor_meja VARCHAR(25) NOT NULL UNIQUE,
    kapasitas ENUM('2','4','8') NOT NULL,
    zona ENUM('Indoor','VIP') NOT NULL,
    status ENUM('Tersedia','Terisi','Reservasi','Nonaktif') NOT NULL DEFAULT 'Tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS staff (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(150) NOT NULL,
    jabatan ENUM('Chef','Waiter','Kasir','Manajer','Lainnya') NOT NULL,
    no_kontak VARCHAR(30) NOT NULL,
    tanggal_bergabung DATE NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS supplier (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_supplier VARCHAR(150) NOT NULL,
    alamat TEXT NOT NULL,
    no_kontak VARCHAR(30) NOT NULL,
    jenis_pasokan ENUM('Segar','Kering','Segar dan Kering') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
