# Keputusan Solusi · Arsip Digital Dinas Pemda
## 1. Cek regulasi (syarat wajib dulu)
| Pertanyaan | Kasus kami | Regulasi -> perlakuan |
|----------------------|------------|--------------------------------|
| Ada data pribadi? | ya | UU PDP 27/2022 + PP 33/2026 -> masuk bobot kepatuhan |
| Instansi pemerintah? | ya | PP 71/2019 -> SYARAT WAJIB: Region Indonesia (luar negeri GUGUR) |
| Kesehatan atau bank? | tidak | - |
| Dibuka online? | ya | Daftar PSE Publik (Permenkomdigi 5/2025) -> langkah wajib |
## 2. Alternatif
| Alternatif | Layanan + padanan (2 provider) | Biaya/bulan | Lolos? |
|------------|--------------------------------|-------------|--------|
| ALT 1: VM / IaaS | AWS EC2 + EBS/S3 (ap-southeast-3) / GCP Compute Engine + Cloud Storage (asia
southeast2) | $[ISI] | Lolos |
| ALT 2: Container / K8s | AWS EKS (ap-southeast-3) / GCP GKE (asia-southeast2) | $[ISI] | Lolos |
| ALT 3: PaaS + Managed Storage | GCP Cloud Run + Cloud SQL + Cloud Storage (asia-southeast2) / 
Azure App Service (Indonesia Central) | $[ISI] | Lolos |
| ALT 4: Region Luar Negeri | Cloud Singapore (ap-southeast-1 / asia-southeast1) | - | GUGUR (PP 
71/2019) |
## 3. Kriteria dan bobot (total 100)- Kepatuhan & Keamanan Data (25), Durabilitas & Backup Storage (25), Biaya Bulanan (20), Kemudahan 
Perawatan Tim (15), Skalabilitas (10), Kontrol Infrastruktur (5).
Bobot tertinggi: Kepatuhan & Durabilitas Data (masing-masing 25), karena dokumen pemerintah memuat 
data pribadi dan wajib tersimpan aman minimal 10 tahun tanpa hilang.
## 4. Matriks keputusan (skor 1-5)
| Kriteria | Bobot | ALT 1 (VM) | ALT 2 (K8s) | ALT 3 (PaaS) |
|-------------------------------|-------|------------|-------------|--------------|
| Kepatuhan & Keamanan Data | 25 | [ISI] | [ISI] | [ISI] |
| Durabilitas & Backup Storage | 25 | [ISI] | [ISI] | [ISI] |
| Biaya Bulanan | 20 | [ISI] | [ISI] | [ISI] |
| Kemudahan Perawatan Tim | 15 | [ISI] | [ISI] | [ISI] |
| Skalabilitas | 10 | [ISI] | [ISI] | [ISI] |
| Kontrol Infrastruktur | 5 | [ISI] | [ISI] | [ISI] |
| Nilai total | 100 | [ISI] | [ISI] | [ISI] |
Alasan skor: [Tulis 1 kalimat alasan untuk setiap skor di atas].
## 5. Uji kepekaan
Bobot [Kriteria Tertinggi] digeser +-10 poin (kriteria lain disesuaikan agar total tetap 100) -> 
pemenang [tetap / berganti menjadi ...], artinya keputusan ini [stabil / sensitif terhadap perubahan 
bobot ...].
## 6. Keputusan- Alternatif: [Misal: PaaS + Managed Storage / Container] (1. perawatan mudah bagi tim kecil, 2. 
biaya storage terpisah lebih hemat, 3. durabilitas object storage tinggi).- Model deployment: Public Cloud (atau Sovereign/Hybrid sesuai pilihan kelompok) di wilayah 
Indonesia.- Provider & region: Google Cloud Platform (GCP) Region Jakarta (kode region: asia-southeast2) / AWS 
Jakarta (ap-southeast-3).- Risiko lock-in & exit plan: Ketergantungan pada layanan PaaS/Object Storage provider; exit plan 
menggunakan aplikasi Laravel standar dalam container Docker, database PostgreSQL standar (pg_dump), 
dan penyimpanan S3-compatible sehingga mudah dipindahkan ke provider lain atau server on-premise 
dinas.- Ditinjau ulang bila: Jumlah pegawai/pengguna naik 10x lipat, ukuran arsip melampaui anggaran 
tahunan, atau ada kebijakan wajib pusat data pemerintah (PDN)
