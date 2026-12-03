<?php
declare(strict_types=1);
require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../config/auth.php';

if (!empty($_SESSION['admin_id'])) {
    header('Location: ../admin/dashboard.php');
    exit;
}
require_voter();

$voterQuery = $pdo->prepare('SELECT id, nama, kelas, token, rfid_uid, status_memilih FROM voters WHERE id = :id');
$voterQuery->execute(['id' => (int) $_SESSION['voter_id']]);
$currentVoter = $voterQuery->fetch();
if (!$currentVoter) {
    session_unset();
    header('Location: ../login_pemilih.php');
    exit;
}
$_SESSION['voter_name'] = $currentVoter['nama'];
$_SESSION['voter_class'] = $currentVoter['kelas'];

$electionStatus = $pdo->query('SELECT status_pemilihan FROM settings ORDER BY id LIMIT 1')->fetchColumn() ?: 'ditutup';
