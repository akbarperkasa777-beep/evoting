<?php
declare(strict_types=1);

require_once __DIR__ . '/../koneksi.php';
require_once __DIR__ . '/../config/auth.php';
require_admin();

/** Load election summary without exposing an individual voter's candidate choice. */
function load_laporan_data(PDO $pdo): array
{
    date_default_timezone_set('Asia/Jakarta');
    $status = $pdo->query('SELECT status_pemilihan FROM settings ORDER BY id LIMIT 1')->fetchColumn();
    $status = $status === 'dibuka' ? 'dibuka' : 'ditutup';
    $voterCount = (int) $pdo->query('SELECT COUNT(*) FROM voters')->fetchColumn();
    $votedCount = (int) $pdo->query('SELECT COUNT(*) FROM voters WHERE status_memilih = 1')->fetchColumn();
    $voteCount = (int) $pdo->query('SELECT COUNT(*) FROM votes')->fetchColumn();
    $candidates = $pdo->query(
        'SELECT c.id, c.nomor_urut, c.nama, c.kelas, COUNT(v.id) AS suara
         FROM candidates c LEFT JOIN votes v ON v.candidate_id = c.id
         GROUP BY c.id, c.nomor_urut, c.nama, c.kelas
         ORDER BY c.nomor_urut ASC'
    )->fetchAll();
    $participants = $pdo->query(
        'SELECT voters.nama, voters.kelas, voters.status_memilih,
                (SELECT MAX(votes.created_at) FROM votes WHERE votes.voter_id = voters.id) AS waktu_memilih
         FROM voters
         ORDER BY voters.kelas ASC, voters.nama ASC'
    )->fetchAll();

    foreach ($candidates as &$candidate) {
        $candidate['suara'] = (int) $candidate['suara'];
        $candidate['persentase'] = $voteCount > 0 ? round($candidate['suara'] * 100 / $voteCount, 1) : 0.0;
    }
    unset($candidate);

    return [
        'status' => $status,
        'total_pemilih' => $voterCount,
        'sudah_memilih' => $votedCount,
        'belum_memilih' => max(0, $voterCount - $votedCount),
        'total_suara' => $voteCount,
        'partisipasi' => $voterCount > 0 ? round($votedCount * 100 / $voterCount, 1) : 0.0,
        'kandidat' => $candidates,
        'pemilih' => $participants,
        'dicetak_pada' => new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta')),
    ];
}

function laporan_tanggal(DateTimeInterface $date): string
{
    return $date->format('d-m-Y H:i:s') . ' WIB';
}

function laporan_tanggal_file(DateTimeInterface $date): string
{
    return $date->format('Y-m-d');
}
