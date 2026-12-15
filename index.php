<?php
declare(strict_types=1);

const PEMILIK = "Kelompok 7 - Arsip Digital Dinas Pemda";
$dataFile = __DIR__ . '/data/buku_tamu.json';

if (!is_dir(__DIR__ . '/data')) {
    mkdir(__DIR__ . '/data', 0755, true);
}

$entries = file_exists($dataFile)
    ? (json_decode(file_get_contents($dataFile) ?: '[]', true) ?? [])
    : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim((string) ($_POST['nama'] ?? ''));
    $pesan = trim((string) ($_POST['pesan'] ?? ''));
    if ($nama !== '' && $pesan !== '') {
        $entries[] = [
            'nama' => $nama,
            'pesan' => $pesan,
            'waktu' => date('Y-m-d H:i:s'),
        ];
        file_put_contents($dataFile, json_encode($entries, JSON_PRETTY_PRINT));
    }
    header('Location: /');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(PEMILIK) ?></title>
    <style>
        body { font-family: system-ui, sans-serif; max-width: 680px; margin: 40px auto; padding: 0 16px; color: #0f172a; }
        h1 { font-size: 22px; margin-bottom: 4px; }
        p.sub { color: #475569; margin-top: 0; }
        form { display: grid; gap: 10px; margin: 20px 0; padding: 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; }
        input, textarea { padding: 8px 10px; border: 1px solid #cbd5e1; border-radius: 6px; font: inherit; }
        button { padding: 10px 14px; background: #1e40af; color: #fff; border: 0; border-radius: 6px; cursor: pointer; font-weight: 600; }
        .item { border-bottom: 1px solid #e2e8f0; padding: 10px 0; }
        .meta { font-size: 12px; color: #64748b; }
    </style>
</head>
<body>
    <h1><?= htmlspecialchars(PEMILIK) ?></h1>
    <p class="sub">Aplikasi dasar (P7/P8) · Kasus 7: Arsip Digital Dinas Pemda</p>

    <form method="POST">
        <input type="text" name="nama" placeholder="Nama pegawai / penguji" required>
        <textarea name="pesan" rows="2" placeholder="Catatan arsip / pesan" required></textarea>
        <button type="submit">Simpan Catatan</button>
    </form>

    <h3>Daftar Catatan (<?= count($entries) ?>)</h3>
    <?php foreach (array_reverse($entries) as $item): ?>
        <div class="item">
            <strong><?= htmlspecialchars((string) $item['nama']) ?></strong>
            <div class="meta"><?= htmlspecialchars((string) $item['waktu']) ?></div>
            <div><?= htmlspecialchars((string) $item['pesan']) ?></div>
        </div>
    <?php endforeach; ?>
</body>
</html>
