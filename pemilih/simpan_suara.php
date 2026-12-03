<?php
declare(strict_types=1);
require_once __DIR__ . '/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}
if (!csrf_verify()) {
    set_flash('error', 'Sesi formulir tidak valid. Silakan coba kembali.');
    header('Location: dashboard.php');
    exit;
}

$candidateId = filter_var($_POST['candidate_id'] ?? null, FILTER_VALIDATE_INT);
$voterId = (int) $currentVoter['id'];
try {
    $pdo->beginTransaction();
    $setting = $pdo->query('SELECT status_pemilihan FROM settings ORDER BY id LIMIT 1 FOR UPDATE')->fetchColumn();
    if ($setting !== 'dibuka') {
        throw new RuntimeException('Pemilihan sudah ditutup.');
    }

    $voterQuery = $pdo->prepare('SELECT id, status_memilih FROM voters WHERE id = :id FOR UPDATE');
    $voterQuery->execute(['id' => $voterId]);
    $voter = $voterQuery->fetch();
    if (!$voter) {
        throw new RuntimeException('Data pemilih tidak ditemukan.');
    }
    if ((int) $voter['status_memilih'] === 1) {
        throw new RuntimeException('Anda sudah memberikan suara.');
    }
    if ($candidateId === false || $candidateId < 1) {
        throw new RuntimeException('Kandidat yang dipilih tidak valid.');
    }
    $candidateQuery = $pdo->prepare('SELECT id FROM candidates WHERE id = :id');
    $candidateQuery->execute(['id' => $candidateId]);
    if (!$candidateQuery->fetch()) {
        throw new RuntimeException('Kandidat yang dipilih tidak ditemukan.');
    }

    $insert = $pdo->prepare('INSERT INTO votes (voter_id, candidate_id, created_at) VALUES (:voter, :candidate, NOW())');
    $insert->execute(['voter' => $voterId, 'candidate' => $candidateId]);
    $update = $pdo->prepare('UPDATE voters SET status_memilih = 1 WHERE id = :id');
    $update->execute(['id' => $voterId]);
    $pdo->commit();
    session_regenerate_id(true);
    set_flash('success', 'Suara berhasil disimpan. Terima kasih telah menggunakan hak pilih.');
    header('Location: dashboard.php');
    exit;
} catch (PDOException $error) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    error_log('Gagal menyimpan suara pemilih ' . $voterId . ': ' . $error->getMessage());
    set_flash('error', 'Terjadi kesalahan saat menyimpan suara. Silakan coba kembali.');
    header('Location: dashboard.php');
    exit;
} catch (RuntimeException $error) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    set_flash('error', $error->getMessage());
    header('Location: dashboard.php');
    exit;
}
