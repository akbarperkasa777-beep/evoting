<?php
declare(strict_types=1);
require_once __DIR__ . '/laporan_data.php';
$report = load_laporan_data($pdo);
$filename = 'laporan-evoting-smk-pgri-2-ponorogo-' . laporan_tanggal_file($report['dicetak_pada']) . '.csv';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: no-store, no-cache, must-revalidate');

$output = fopen('php://output', 'wb');
if ($output === false) {
    http_response_code(500);
    exit('File ekspor tidak dapat dibuat.');
}
fwrite($output, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel compatibility.

$writeRow = static function (array $cells) use ($output): void {
    $safeCells = array_map(static function ($value): string {
        $cell = (string) $value;
        // Prevent spreadsheet formula execution for values originating in DB/session data.
        return preg_match('/^[\s]*[=+\-@]/u', $cell) === 1 ? "'" . $cell : $cell;
    }, $cells);
    fputcsv($output, $safeCells, ',', '"', '\\');
};

$writeRow(['LAPORAN E-VOTING SMK PGRI 2 PONOROGO']);
$writeRow(['Pemilihan Ketua Organisasi']);
$writeRow(['Tanggal cetak (WIB)', laporan_tanggal($report['dicetak_pada'])]);
$writeRow(['Status pemilihan', strtoupper((string) $report['status'])]);
$writeRow(['Total pemilih', (string) $report['total_pemilih']]);
$writeRow(['Sudah memilih', (string) $report['sudah_memilih']]);
$writeRow(['Belum memilih', (string) $report['belum_memilih']]);
$writeRow(['Total suara masuk', (string) $report['total_suara']]);
$writeRow(['Partisipasi (%)', number_format((float) $report['partisipasi'], 1, '.', '')]);
$writeRow([]);
$writeRow(['REKAPITULASI KANDIDAT']);
$writeRow(['Nomor Urut', 'Nama Kandidat', 'Kelas', 'Jumlah Suara', 'Persentase (%)']);
foreach ($report['kandidat'] as $candidate) {
    $writeRow([$candidate['nomor_urut'], $candidate['nama'], $candidate['kelas'], $candidate['suara'], number_format((float) $candidate['persentase'], 1, '.', '')]);
}
$writeRow(['', 'TOTAL', '', $report['total_suara'], $report['total_suara'] > 0 ? '100.0' : '0.0']);
$writeRow([]);
$writeRow(['PARTISIPASI PEMILIH']);
$writeRow(['Nama Pemilih', 'Kelas', 'Status', 'Waktu Memilih (WIB)']);
foreach ($report['pemilih'] as $participant) {
    $time = $participant['waktu_memilih']
        ? laporan_tanggal(new DateTimeImmutable((string) $participant['waktu_memilih'], new DateTimeZone('Asia/Jakarta')))
        : '';
    $writeRow([$participant['nama'], $participant['kelas'], (int) $participant['status_memilih'] === 1 ? 'Sudah Memilih' : 'Belum Memilih', $time]);
}
fclose($output);
