# Keputusan Solusi · Arsip Digital Dinas Pemda

## 1. Cek Regulasi

| Pertanyaan | Kasus Kami | Regulasi dan Perlakuan |
|---|---|---|
| Ada data pribadi? | Ya | UU PDP 27/2022 dan PP 33/2026 menjadi pertimbangan kepatuhan. |
| Instansi pemerintah? | Ya | PP 71/2019: mengikuti ketentuan lokasi penyimpanan sistem elektronik lingkup publik di Indonesia. |
| Kesehatan atau bank? | Tidak | Tidak termasuk kategori tersebut. |
| Dibuka secara online? | Ya | Memerlukan pemenuhan kewajiban PSE Publik. |

## 2. Alternatif Solusi dan Estimasi Biaya

| Alternatif | Provider dan Layanan | Biaya per Bulan | Status |
|---|---|---:|---|
| ALT 1 – VM / IaaS | AWS EC2, EBS, RDS, S3 / GCP Compute Engine, Cloud SQL, Cloud Storage | AWS $274,83 / GCP $231,50 | Lolos |
| ALT 2 – Kubernetes | AWS EKS, EC2, RDS, S3 / GCP GKE, Cloud SQL, Cloud Storage | AWS $410,85 / GCP $374,17 | Lolos |
| ALT 3 – PaaS | AWS Fargate, RDS, S3 / GCP Cloud Run, Cloud SQL, Cloud Storage | AWS $611,04 / GCP $224,23 | Lolos |
| ALT 4 – Region luar Indonesia | Region Singapura | Tidak dihitung | GUGUR berdasarkan ketentuan lokasi pada panduan |

Seluruh estimasi menggunakan kalkulator harga resmi masing-masing penyedia. Angka merupakan estimasi komponen yang dimasukkan, bukan total biaya kepemilikan (TCO) final. Biaya jaringan, backup tambahan, pajak, dan layanan lain yang belum dimasukkan dapat mengubah total.

## 3. Kriteria dan Bobot

Penilaian menggunakan enam kriteria dengan total bobot 100:

- Kepatuhan dan keamanan data: 25.
- Ketahanan dan backup penyimpanan: 25.
- Biaya bulanan: 20.
- Kemudahan pemeliharaan: 15.
- Skalabilitas: 10.
- Kontrol infrastruktur: 5.

Bobot tertinggi diberikan kepada kepatuhan dan keamanan data serta ketahanan penyimpanan karena sistem mengelola arsip pemerintah yang mengandung data pribadi, wajib disimpan minimal 10 tahun, dan tidak boleh hilang.

## 4. Matriks Keputusan

| Kriteria | Bobot | ALT 1 – VM | ALT 2 – Kubernetes | ALT 3 – PaaS |
|---|---:|---:|---:|---:|
| Kepatuhan dan keamanan data | 25 | 4 | 4 | 4 |
| Ketahanan dan backup penyimpanan | 25 | 4 | 4 | 5 |
| Biaya bulanan | 20 | 3 | 2 | 3 |
| Kemudahan pemeliharaan | 15 | 2 | 1 | 5 |
| Skalabilitas | 10 | 3 | 5 | 5 |
| Kontrol infrastruktur | 5 | 5 | 5 | 2 |
| **Nilai akhir** | **100** | **3,45** | **3,30** | **4,20** |
| **Peringkat** | | **2** | **3** | **1** |

### Alasan Penilaian

**ALT 1 – VM / IaaS**
- Kepatuhan dan keamanan mendapat skor 4 karena konfigurasi keamanan dan region dapat dikendalikan.
- Ketahanan dan backup mendapat skor 4 karena tersedia penyimpanan dan snapshot, tetapi pengelolaan backup perlu dilakukan tim.
- Biaya mendapat skor 3 karena membutuhkan biaya server, database, penyimpanan, dan pemeliharaan.
- Kemudahan pemeliharaan mendapat skor 2 karena sistem operasi dan server harus dikelola sendiri.
- Skalabilitas mendapat skor 3 karena peningkatan kapasitas membutuhkan penyesuaian VM.
- Kontrol infrastruktur mendapat skor 5 karena pengaturan server lebih leluasa.

**ALT 2 – Kubernetes**
- Kepatuhan dan keamanan mendapat skor 4 karena dapat menggunakan region Indonesia dan konfigurasi keamanan.
- Ketahanan dan backup mendapat skor 4 karena tersedia penyimpanan dan backup, tetapi perlu konfigurasi tambahan.
- Biaya mendapat skor 2 karena cluster, worker node, database, dan penyimpanan menambah biaya.
- Kemudahan pemeliharaan mendapat skor 1 karena membutuhkan keahlian Kubernetes.
- Skalabilitas mendapat skor 5 karena jumlah pod dan node dapat ditingkatkan.
- Kontrol infrastruktur mendapat skor 5 karena konfigurasi container dan cluster dapat diatur lebih luas.

**ALT 3 – PaaS**
- Kepatuhan dan keamanan mendapat skor 4 karena region dan konfigurasi keamanan perlu disesuaikan dengan ketentuan.
- Ketahanan dan backup mendapat skor 5 karena menggunakan layanan penyimpanan dan database terkelola.
- Biaya mendapat skor 3 karena biaya bergantung pada penggunaan dan pilihan provider.
- Kemudahan pemeliharaan mendapat skor 5 karena infrastruktur dikelola penyedia layanan.
- Skalabilitas mendapat skor 5 karena kapasitas layanan dapat menyesuaikan kebutuhan.
- Kontrol infrastruktur mendapat skor 2 karena pengguna tidak memiliki kendali penuh atas infrastruktur dasar.

## 5. Uji Kepekaan

Uji kepekaan dilakukan dengan mengubah bobot kepatuhan dan keamanan data serta biaya bulanan sebesar 10 poin, dengan total bobot tetap 100.

| Skenario | ALT 1 – VM | ALT 2 – Kubernetes | ALT 3 – PaaS |
|---|---:|---:|---:|
| Bobot awal | 3,45 | 3,30 | 4,20 |
| Kepatuhan naik / biaya turun | 3,55 | 3,50 | 4,30 |
| Kepatuhan turun / biaya naik | 3,35 | 3,10 | 4,10 |

Hasil uji menunjukkan ALT 3 – PaaS tetap memperoleh nilai tertinggi pada seluruh skenario. Dengan demikian, keputusan berdasarkan bobot dan skor yang digunakan cukup stabil terhadap perubahan prioritas kedua kriteria tersebut.

## 6. Keputusan Akhir

- **Alternatif terpilih:** ALT 3 – PaaS dengan Managed Database dan Object Storage.
- **Provider yang direkomendasikan:** Google Cloud Platform (GCP), berdasarkan estimasi ALT 3 sebesar US$224,23 per bulan.
- **Model deployment:** Public Cloud pada region Indonesia.
- **Region:** Jakarta, dengan kode `asia-southeast2` untuk GCP. Padanan AWS Jakarta menggunakan `ap-southeast-3`.
- **Alasan pemilihan:** pemeliharaan lebih mudah, skalabilitas tinggi, penyimpanan terkelola, dan nilai matriks keputusan tertinggi sebesar 4,20.
- **Risiko vendor lock-in:** ketergantungan terhadap layanan PaaS dan Object Storage milik penyedia cloud.
- **Exit plan:** aplikasi Laravel tetap menggunakan container Docker, database PostgreSQL dapat diekspor menggunakan `pg_dump`, dan file arsip disiapkan agar dapat dipindahkan ke penyimpanan S3-compatible atau server milik dinas.
- **Peninjauan ulang:** dilakukan apabila jumlah pengguna meningkat 10 kali lipat, volume arsip melampaui anggaran, atau terdapat kebijakan baru mengenai pusat data pemerintah.

## Kesimpulan

Berdasarkan perbandingan alternatif, estimasi biaya, matriks keputusan, dan uji kepekaan, ALT 3 – PaaS menjadi rekomendasi utama untuk sistem Arsip Digital Dinas Pemda. Rekomendasi provider GCP menggunakan Cloud Run, Cloud SQL PostgreSQL, dan Cloud Storage di region Jakarta. Keputusan ini merupakan hasil analisis awal dan perlu ditinjau kembali berdasarkan kebutuhan operasional serta hasil kajian kelompok.
