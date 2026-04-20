# 💻 SPK Pemilihan Laptop Mahasiswa (Metode SAW)

![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-563D7C?style=for-the-badge&logo=bootstrap&logoColor=white)
![HTML5/CSS3](https://img.shields.io/badge/HTML5/CSS3-E34F26?style=for-the-badge&logo=html5&logoColor=white)

Sistem Pendukung Keputusan (SPK) berbasis Web untuk membantu mahasiswa memilih laptop terbaik sesuai kebutuhan dan budget dengan menggunakan **Metode SAW (Simple Additive Weighting)**. Proyek ini dibangun untuk memenuhi tugas mata kuliah Sistem Pendukung Keputusan.

## ✨ Fitur Utama

- 🎨 **UI/UX Modern & Responsif:** Desain bergaya *Dark Glassmorphism* yang memanjakan mata, dilengkapi animasi halus dan transisi interaktif. Tersedia juga fitur **Toggle Dark/Light Mode**! 🌓
- 📊 **Database Lengkap:** Disertai 50 data alternatif laptop populer (Asus, Lenovo, HP, Acer, Dell, dll) lengkap dengan nilainya.
- ⚙️ **Kriteria Dinamis:** Mendukung pengelolaan kriteria (Cost/Benefit) dan bobot yang bisa diatur kapan saja. (Default: *Harga, RAM, Processor, Storage, Berat*)
- 🧠 **Processor Benchmark Auto-fill:** Sistem tidak meminta pengguna mengarang nilai kualitatif. Cukup pilih model processor dari dropdown, dan skor *benchmark* (skala 55–100) akan terisi otomatis. Tersedia 40+ referensi processor populer.
- 🎯 **Seleksi Laptop Pintar:** Alih-alih menghitung 50 laptop sekaligus, pengguna dapat menyeleksi (centang) beberapa laptop *shortlist* yang ingin dibandingkan sebelum melakukan perhitungan SAW.
- 🏆 **Sistem Perankingan:** Menampilkan perhitungan lengkap mulai dari matriks keputusan, normalisasi, hingga nilai preferensi akhir beserta urutan *Podium Top 3*.

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP Native
- **Database:** MariaDB / MySQL
- **Frontend:** HTML5, Vanilla CSS3 (Custom Variables), JS DOM
- **Framework UI:** Bootstrap 5.3
- **Icons:** Bootstrap Icons

---

## 🚀 Cara Instalasi & Menjalankan

1. **Clone Repository**
   ```bash
   git clone https://github.com/opikbtk/spk-laptop-saw.git
   ```
2. **Setup Server Lokal**
   - Pindahkan folder `spk-laptop-saw` (atau ekstrak zip-nya) ke folder `htdocs` (jika menggunakan XAMPP) atau direktori publik server lokal Anda.
   - Idealnya *rename* foldernya menjadi `spk-laptop`.
3. **Konfigurasi Database**
   - Buka `http://localhost/phpmyadmin`
   - Buat database baru (misalnya dengan nama `spk_laptop`)
   - Import file `database.sql` yang ada di dalam folder proyek ini.
4. **Konfigurasi Koneksi** (Opsional)
   - Jika pengaturan database Anda berbeda (password root, dsb), sesuaikan koneksinya di `config/database.php`.
5. **Jalankan Aplikasi**
   - Buka browser dan akses: `http://localhost/spk-laptop/`

---

## 📈 Konsep Metode SAW (Simple Additive Weighting)

Metode SAW sering juga dikenal istilah metode penjumlahan terbobot. Konsep dasar metode SAW adalah mencari penjumlahan terbobot dari rating kinerja pada setiap alternatif pada semua atribut.

1. **Menentukan Kriteria** yang akan dijadikan acuan dalam pengambilan keputusan, yaitu $C_j$.
2. **Menentukan Rating Kecocokan** setiap alternatif pada setiap kriteria.
3. **Membuat Matriks Keputusan ($X$)** yang dibentuk dari tabel rating kecocokan dari setiap alternatif terhadap setiap kriteria.
4. **Melakukan Normalisasi Matriks Keputusan ($r_{ij}$)** berdasarkan persamaan yang disesuaikan dengan jenis atribut (keuntungan/benefit ataupun biaya/cost) untuk memperoleh matriks ternormalisasi ($R$).
5. **Perankingan** dari matriks ternormalisasi dikalikan dengan vektor bobot untuk memperoleh nilai Preferensi ($V_i$).

---
*Dibuat untuk Tugas Kuliah Semester 6 - 2026*
