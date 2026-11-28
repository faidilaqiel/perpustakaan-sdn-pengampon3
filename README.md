# Perpustakaan Digital (PustakaAI)
### Project Mata Kuliah Rekayasa Perangkat Lunak

[![Laravel CI/CD Pipeline](https://github.com/faidilaqiel/perpustakaan-sdn-pengampon3/actions/workflows/ci.yml/badge.svg)](https://github.com/faidilaqiel/perpustakaan-sdn-pengampon3/actions)
![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=flat&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat&logo=php&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind-4.0-38B2AC?style=flat&logo=tailwind-css&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat&logo=mysql&logoColor=white)

---

## 👤 Identitas Mahasiswa 
* **Nama Lengkap** : **Faidil Aqiel**
* **NIM** : **41257189**
* **Kelas** : **Reguler Sore / 1F-2025**
* **Program Studi** : Teknik Informatika
* Link Video:

---

## 📖 Deskripsi Aplikasi & Fitur Unggulan
Aplikasi **Perpustakaan Digital SDN Pengampon 3** adalah sistem informasi manajemen perpustakaan sekolah dasar berbasis web *full-stack* yang mentransformasikan pencatatan manual menjadi serba otomatis dan cerdas:

1. **Multi-Role Authentication**: Akses khusus untuk **Petugas Perpustakaan (Faidil Aqiel)**, **Siswa**, **Guru**, dan **Kepala Sekolah (H. Noni Risanto, M.Pd.I.)**.
2. **Katalog & Peminjaman Mandiri**: Siswa dapat mencari koleksi buku dan mengajukan pinjam mandiri (maksimal 2 buku, durasi 7 hari).
3. **Sirkulasi Real-Time & Scan QR Code**: Petugas dapat menyetujui peminjaman, memproses pengembalian, dan memindai Kartu Anggota berbasis QR Code menggunakan kamera laptop/HP.
4. **Kalkulasi & Pembebasan Denda (Waiver)**: Perhitungan denda otomatis (Rp 1.000/hari) saat terlambat serta fitur pembebasan denda berdasar kebijakan petugas.
5. **Kunjungan Digital (Buku Tamu)**: Pencatatan otomatis kehadiran siswa/guru saat scan kartu anggota.
6. **Eksekutif Dashboard & Laporan PDF**: Kepala Sekolah dapat memantau grafik tren literasi dan mencetak laporan resmi format PDF.

### 🤖 Fitur Kecerdasan Artifisial (AI Utama)
* **PustakaAI (Virtual Librarian RAG Engine)**: Asisten cerdas interaktif 24/7 yang diinjeksikan pengetahuan (*dynamic context retrieval*) dari database katalog buku riil, ketersediaan stok, dan tata tertib SDN Pengampon 3 dengan gaya bahasa ramah anak.
* **Automated WhatsApp Reminder Gateway (Fonnte API)**: Pengingat otomatis H-1 jatuh tempo dan peringatan keterlambatan peminjaman ke nomor WhatsApp anggota/wali murid secara instan.
