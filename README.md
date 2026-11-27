# JANJI
Saya Muhammad Syafiq A dengan NIM 2500254 mengerjakan TP 9 dalam mata kuliah Desain dan Pemrograman Berorientasi Objek untuk keberkahanNya maka saya tidak melakukan kecurangan seperti yang telah dispesifikasikan. Aamiin

## Struktur File
```
C:.
│   index.php
│   mvp_db.sql
│
├───models
│       DB.php
│       Kandidat.php
│       KontrakModel.php
│       KontrakModelLowongan.php
│       Lowongan.php
│       TabelKandidat.php
│       TabelLowongan.php
│
├───presenters
│       KontrakPresenter.php
│       KontrakPresenterLowongan.php
│       PresenterKandidat.php
│       PresenterLowongan.php
│
├───template
│       form.html
│       form_lowongan.html
│       skin.html
│       skin_lowongan.html
│
└───views
        KontrakView.php
        KontrakViewLowongan.php
        ViewKandidat.php
        ViewLowongan.php
```

## 1. Desain Program

Pada tugas praktikum ini, saya melengkapi fitur CRUD (*Create, Read, Update, Delete*) pada program starter **Daftar Kandidat** sekaligus menambahkan satu modul baru yaitu **Daftar Lowongan Pekerjaan** yang masih selaras dengan tema sistem rekrutmen dan HR. Seluruh aplikasi dibangun menggunakan **PHP Native** dan database **MySQL (`mvp_kandidat_db`)** dengan menerapkan pola arsitektur **Model–View–Presenter (MVP) Strict Passive View**.

### A. Penerapan Arsitektur MVP (Strict Passive View)

Agar pemisahan tanggung jawab antar komponen berjalan tegas sesuai aturan modul, pembagian tugas pada setiap lapisan dirancang sebagai berikut:

1. **Model (`models/`)**
   Mengelola koneksi ke database MySQL menggunakan PDO pada class `DB.php` serta mengeksekusi seluruh query SQL dengan *prepared statement* (`TabelKandidat.php` dan `TabelLowongan.php`). Setiap baris hasil query dipetakan terlebih dahulu menjadi objek entitas (`Kandidat` dan `Lowongan`) sebelum dikirimkan ke Presenter.
2. **View (`views/` & `template/`)**
   Diterapkan secara pasif sepenuhnya (*Strict Passive View*). Class di dalam folder `views/` (`ViewKandidat.php` dan `ViewLowongan.php`) tidak melakukan `require_once` terhadap Model maupun Entity, serta tidak mengandung perulangan `foreach` ataupun fungsi `count()`. Tugas View hanya membaca berkas template `.html` di folder `template/` dan mengganti token placeholder seperti `{{TABLE_ROWS}}`, `{{TOTAL_DATA}}`, serta placeholder input form dengan string siap tampil yang dikirim oleh Presenter.
3. **Presenter (`presenters/`)**
   Menjadi pusat kendali yang menjembatani komunikasi antara Model dan View (`PresenterKandidat.php` dan `PresenterLowongan.php`). Presenter meminta daftar objek entitas dari Model, menghitung total datanya, merakit elemen baris tabel HTML (`<tr>...</tr>`) melalui helper `buildRowHtml()`, memformat data awal (*prefill*) untuk form ubah data, serta meneruskan aksi perubahan data ke Model.
4. **Interface Contract**
   Seluruh komunikasi antar lapisan menggunakan kontrak interface (`KontrakModel`, `KontrakModelLowongan`, `KontrakView`, `KontrakViewLowongan`, `KontrakPresenter`, dan `KontrakPresenterLowongan`). Pendekatan ini membuat setiap lapisan saling terlepas (*decoupled*) dan tidak bergantung langsung pada class implementasi konkretnya.

### B. Desain Database (`mvp_kandidat_db`)

Database `mvp_kandidat_db` memiliki dua tabel utama yang masing-masing dikelola oleh modul terpisah:

1. **Tabel `kandidat` (Modul Utama — CRUD Lengkap)**
   - `id` (`INT`, Primary Key, Auto Increment) — ID unik setiap pelamar
   - `nama` (`VARCHAR(100)`) — Nama lengkap kandidat
   - `posisi` (`VARCHAR(100)`) — Posisi pekerjaan yang dilamar
   - `domisili` (`VARCHAR(100)`) — Kota domisili pelamar
   - `skorTes` (`INT`) — Nilai hasil tes seleksi (skala 0–100)
   - `pengalamanTahun` (`INT`) — Lama pengalaman kerja dalam satuan tahun

2. **Tabel `lowongan` (Modul Tambahan — CRUD Lengkap)**
   - `id` (`INT`, Primary Key, Auto Increment) — ID unik setiap lowongan
   - `judul_posisi` (`VARCHAR(100)`) — Nama posisi pekerjaan yang dibuka
   - `departemen` (`VARCHAR(100)`) — Divisi atau departemen yang membutuhkan
   - `lokasi` (`VARCHAR(100)`) — Kota lokasi penempatan kerja
   - `kuota` (`INT`) — Jumlah kebutuhan kandidat untuk posisi terkait
   - `status` (`VARCHAR(30)`) — Status ketersediaan lowongan (`Dibuka` atau `Ditutup`)

---

## 2. Alur Program

1. **Routing & Inisialisasi (`index.php`)**
   Saat aplikasi diakses, `index.php` membaca parameter URL `?page=kandidat` (default) atau `?page=lowongan` untuk menentukan modul yang aktif, lalu menginisialisasi pasangan objek `Model`, `View`, dan `Presenter` yang sesuai.
2. **Menampilkan Daftar Data (*Read*)**
   Pada request `GET` tanpa parameter `screen`, Presenter memanggil `getAllKandidat()` atau `getAllLowongan()` dari Model, menyusun seluruh baris data menjadi string HTML lewat `buildRowHtml()`, menghitung jumlah record, lalu mengirimkannya ke View untuk dirender ke `template/skin.html` atau `template/skin_lowongan.html`.
3. **Menambah Data Baru (*Create*)**
   Ketika pengguna menekan tombol **+ Tambah Kandidat** atau **+ Tambah Lowongan** (`?screen=tambah`), Presenter menampilkan form kosong (`template/form.html` atau `template/form_lowongan.html`) dengan `action="tambah"`. Saat form dikirim via `POST`, `index.php` meneruskan input ke Presenter untuk disimpan melalui *prepared statement* `INSERT` pada Model, lalu mengarahkan kembali pengguna ke halaman daftar.
4. **Mengubah Data (*Update*)**
   Ketika tombol **Edit** diklik (`?screen=ubah&id=...`), Presenter mengambil satu data entitas berdasarkan `id` melalui Model dan mengirimkannya ke View agar seluruh kolom form terisi otomatis (*prefill*). Setelah pengguna menyimpan perubahan melalui `POST` (`action="ubah"`), Presenter memanggil method update pada Model untuk menjalankan query `UPDATE` dan melakukan redirect ke halaman tabel.
5. **Menghapus Data (*Delete*)**
   Ketika tombol **Hapus** ditekan dan dikonfirmasi oleh pengguna, form mengirimkan request `POST` berisi `action="hapus"` dan `id` data terkait. Presenter meneruskan `id` tersebut ke Model untuk mengeksekusi query `DELETE`, lalu memperbarui tampilan daftar data.

---

## 3. Dokumentasi



https://github.com/user-attachments/assets/02756b9e-8f49-4d26-84d3-661fcfbfc048



