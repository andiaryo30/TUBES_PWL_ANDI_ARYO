# Sistem Informasi Akademik Sederhana (SIAKAD)

Sistem Informasi Akademik (SIAKAD) ini adalah aplikasi berbasis web yang dikembangkan menggunakan framework Laravel. Sistem informasi ini dirancang untuk mensimulasikan proses pengelolaan data akademik secara efisien, meliputi pendataan entitas kampus hingga proses pengambilan rencana studi. Aplikasi ini mengimplementasikan konsep MVC (Model-View-Controller), ORM Eloquent, serta pembagian hak akses (Role-Based Access Control) untuk Admin dan Mahasiswa.

## Penjelasan Halaman & Fungsi

Aplikasi ini memiliki beberapa halaman utama dengan pembagian fungsi berdasarkan hak akses pengguna:

### 1. Autentikasi (Global)
* **Halaman Login:** Pintu masuk aplikasi di mana pengguna (Admin/Mahasiswa) memasukkan kredensial mereka untuk mendapatkan akses ke dalam sistem.
* **Fungsi Logout:** Mengakhiri sesi pengguna dengan aman.

### 2. Panel Admin
* **Dashboard:** Halaman utama setelah login yang memberikan ringkasan atau ucapan selamat datang.
* **Manajemen Data Dosen:** Halaman untuk melihat daftar dosen, serta melakukan operasi CRUD (Tambah, Edit, Hapus) data dosen termasuk NIDN dan kontak.
* **Manajemen Data Mahasiswa:** Halaman untuk mengelola data mahasiswa (CRUD), termasuk NPM, angkatan, kelas, dan email.
* **Manajemen Data Mata Kuliah:** Halaman untuk menambah, mengedit, menghapus, dan melihat daftar mata kuliah beserta kode dan bobot SKS.
* **Manajemen Jadwal:** Halaman yang memetakan relasi antara Dosen dan Mata Kuliah. Admin dapat menentukan hari, jam, kelas, dan ruang perkuliahan.

### 3. Panel Mahasiswa
* **Dashboard Mahasiswa:** Halaman utama yang menampilkan informasi profil singkat mahasiswa setelah login.
* **Lihat Jadwal:** Halaman interaktif bagi mahasiswa untuk mencari dan melihat daftar jadwal perkuliahan yang tersedia beserta dosen pengajarnya.
* **Kartu Rencana Studi (KRS):** Halaman transaksional akademik di mana mahasiswa dapat mengambil (*tambah*) jadwal mata kuliah yang tersedia dan membatalkan (*drop*) mata kuliah yang sudah diambil. Halaman ini juga menampilkan rekap mata kuliah yang sukses didaftarkan.

## Tangkapan Layar (Screenshots)

Seluruh tangkapan layar antarmuka aplikasi (UI/UX) untuk setiap halaman telah didokumentasikan dan dapat dilihat di dalam direktori `screenshots/` pada repository ini.


---
*Repository ini dibuat untuk memenuhi Tugas Besar Mata Kuliah Web II IF53413.*
