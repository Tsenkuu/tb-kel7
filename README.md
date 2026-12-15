# Arsip Digital Dinas Pemda · Kelompok 7 (Kasus No. 7)

Sistem informasi kearsipan digital untuk memindai, menyimpan, dan mencari dokumen SK, surat, dan peta pada Dinas Kearsipan Kabupaten.

## Anggota
| NIM | Nama | Peran (Tabel 0) |
|-----|------|-----------------|
| | | Penulis ADR / Koordinator |
| | | Analis Kebutuhan |
| | | Analis Solusi & Biaya |
| | | Perancang Diagram |

## Aplikasi dasar
Menggunakan kerangka Laravel (PHP 8.2) dengan container Docker dan manifest Kubernetes, dipilih karena struktur MVC yang rapi untuk pengelolaan metadata arsip dan integrasi penyimpanan file jangka panjang.

## Cara menjalankan
- Docker compose (P7): `docker compose up -d --build`, buka `http://localhost:8080`
- Kubernetes (P8): manifest di `k8s/app.yaml` (`kubectl apply -f k8s/app.yaml`)

## Dokumen desain
- [Kebutuhan](docs/kebutuhan.md) · [Keputusan](docs/keputusan.md)
- [Arsitektur](docs/arsitektur.md) · [ADR](docs/adr/)
