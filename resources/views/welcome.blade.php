<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Arsip Digital Dinas Pemda · Kelompok 7</title>
    <style>
        body {
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            margin: 0;
            padding: 40px 16px;
        }
        .card {
            max-width: 720px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 32px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
        }
        .badge {
            display: inline-block;
            background: #dbeafe;
            color: #1e40af;
            font-size: 12px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        h1 {
            margin: 0 0 8px 0;
            font-size: 24px;
        }
        p {
            color: #475569;
            line-height: 1.6;
        }
        .meta {
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #e2e8f0;
            font-size: 14px;
            color: #334155;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="badge">Cloud Computing · Kasus No. 7</div>
        <h1>Arsip Digital Dinas Pemda · Kelompok 7</h1>
        <p>
            Sistem informasi kearsipan digital untuk Dinas Kearsipan Kabupaten:
            pemindaian, penyimpanan jangka panjang (&ge;10 tahun), dan pencarian dokumen SK, surat, dan peta.
        </p>
        <div class="meta">
            <strong>Framework:</strong> Laravel {{ app()->version() }} (PHP {{ PHP_VERSION }})<br>
            <strong>Status:</strong> Kerangka Aplikasi Dasar (Pertemuan 9)
        </div>
    </div>
</body>
</html>
