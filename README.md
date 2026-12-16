# Arsip Digital Dinas Pemda · Kelompok 7 (Kasus No. 7)

Sistem informasi kearsipan digital untuk memindai, menyimpan, dan mencari dokumen SK, surat, dan peta pada Dinas Kearsipan Kabupaten.

## Anggota

| NIM         | Nama               | Peran (Tabel 0)           |
| ----------- | ------------------ | ------------------------- |
| 24161562003 | Pixel Yoga Pratama | Penulis ADR / Koordinator |
| 24161562026 | Dafan Andriansyah  | Analis Kebutuhan          |
| 24161562029 | Bagus Permadi      | Analis Solusi & Biaya     |
| 24161562022 | M. Nur Ismoyo      | Perancang Diagram         |

## Aplikasi dasar

Menggunakan aplikasi buku tamu PHP sederhana (repo P7) dengan `Dockerfile`, `docker-compose.yml`, dan manifest Kubernetes `k8s/app.yaml` (P8), dipilih karena ringan dan siap dijalankan untuk pengukuran awal sebelum pengembangan fitur kasus secara bertahap.

## Cara menjalankan

- Docker compose (P7): `docker compose up -d --build`, buka `http://localhost:8080`
- Kubernetes (P8): manifest di `k8s/app.yaml`

## Dokumen desain

- [Kebutuhan](docs/kebutuhan.md) · [Keputusan](docs/keputusan.md)
- [Arsitektur](docs/arsitektur.md) · [ADR](docs/adr/)
