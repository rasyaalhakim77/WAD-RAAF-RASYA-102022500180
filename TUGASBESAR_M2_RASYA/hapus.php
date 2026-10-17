<?php
session_start();
if (empty($_SESSION['csrf'])) { http_response_code(403); exit('Sesi tidak valid'); }
require_once 'fungsi.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Metode tidak diizinkan'); }
cek_csrf();
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit('ID tidak valid'); }
$stmt = $koneksi->prepare("DELETE FROM `{$cfg['tabel']}` WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
header('Location: ' . url_modul('index.php', ['pesan' => 'dihapus']));
exit;
