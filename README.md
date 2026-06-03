# Perpustakaan Laravel

## Deskripsi Project

Project ini merupakan tugas mata kuliah Pemrograman Web 2 menggunakan framework Laravel.
Aplikasi dibuat untuk mengelola data anggota perpustakaan dan kategori buku menggunakan konsep MVC (Model View Controller), routing, controller, dan blade template.

---

## Fitur Project

### 1. Manajemen Anggota

* Menampilkan daftar anggota perpustakaan
* Menampilkan detail anggota
* Status anggota aktif/nonaktif
* Menggunakan Bootstrap 5

### 2. Manajemen Kategori Buku

* Menampilkan daftar kategori buku
* Menampilkan detail kategori
* Menampilkan daftar buku berdasarkan kategori
* Fitur pencarian kategori
* Menampilkan stok buku

### 3. tambahan

* Master layout Blade
* Navbar Bootstrap
* Named Route
* Responsive Design

---

## Struktur Folder

```bash id="11vthf"
app/
 └── Http/
      └── Controllers/
           └── KategoriController.php

resources/
 └── views/
      ├── layouts/
      │     └── app.blade.php
      ├── anggota/
      │     ├── index.blade.php
      │     └── show.blade.php
      └── kategori/
            ├── index.blade.php
            ├── show.blade.php
            └── search.blade.php

routes/
 └── web.php
```

---

## Tampilan Halaman

### 1. Halaman Daftar Anggota

Menampilkan:

* No
* Kode Anggota
* Nama
* Email
* Status
* Tombol Detail

![Daftar Anggota](screenshot/daftar_anggota.png)

---

### 2. Halaman Detail Anggota

Menampilkan:

* Kode Anggota
* Nama Lengkap
* Email
* Telepon
* Alamat
* Status

![Detail Anggota](screenshot/detail_anggota.png)

---

### 3. Halaman Daftar Kategori

Menampilkan:

* Nama kategori
* Deskripsi
* Jumlah buku
* Tombol detail

![Kategori](screenshot/daftar_kategori.png)

---

### 4. Halaman Detail Kategori

Menampilkan:

* Informasi kategori
* Tabel daftar buku
* Stok buku
* Breadcrumb navigation

![Detail Kategori](screenshot/detail_kategori.png)

---

### 5. Halaman Search Kategori

Menampilkan hasil pencarian kategori berdasarkan keyword.

![Search Kategori](screenshot/halaman_search.png)

---

## Author

Nama : Rahmawati Azizah Afriliani
NIM : 60324025
Mata Kuliah : Pemrograman Web 2
