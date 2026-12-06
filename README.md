# PRAKTIKUM 10 – PHP OOP DAN FRAMEWORK MODULAR

## Identitas Mahasiswa

- **Nama:** Abid Hazel Zaki
- **NIM:** 312510018
- **Kelas:** I.25.3A
- **Mata Kuliah:** Pemrograman Web

##  Deskripsi Praktikum

Praktikum 10 membahas Object-Oriented Programming (OOP) menggunakan PHP dan penerapan framework modular. Materi meliputi class, object, constructor, method, class library Form dan Database, koneksi database, routing, serta integrasi CRUD.

##  Tujuan Praktikum

1. Memahami konsep OOP pada PHP.
2. Membuat class dan object.
3. Menggunakan constructor dan method.
4. Membuat class Form dan Database.
5. Mengelola database MySQL.
6. Memahami framework modular dan routing.
7. Mengintegrasikan aplikasi CRUD.

##  Perangkat yang Digunakan

- XAMPP
- PHP
- MySQL / MariaDB
- Visual Studio Code
- phpMyAdmin
- Google Chrome
- Git dan GitHub



##  Hasil Praktikum dan Latihan

### A. Class dan Object Mobil

Membuat class Mobil dengan property warna, merek, dan harga serta method constructor, `gantiWarna()`, dan `tampilkanInfo()`.

![Class Mobil](img/mobil.png)

### B. Latihan 1 – Class Mahasiswa

Membuat class Mahasiswa dengan property NIM, nama, dan program studi. Menggunakan constructor serta method `tampilkanData()` dan `ubahProgramStudi()`. Dibuat tiga object mahasiswa dengan data berbeda.

![Class Mahasiswa](img/mahasiswa.png)

### C. Latihan 2 – Pengembangan Form

Membuat form dinamis menggunakan class Form dengan input text, password, textarea, select, radio, checkbox, dan date.

![Hasil Form Input](img/form%20input.png)

### D. Latihan 3 – Class Database

Membuat database `latihan_oop` dan tabel `users`, kemudian menguji koneksi database serta operasi penyimpanan dan pengambilan data menggunakan class Database.

![Hasil Class Database](img/database.png)

### E. Integrasi Form dan Database

Menghubungkan class Form dengan class Database untuk menerima dan menyimpan data pengguna melalui metode POST.

![Integrasi Form dan Database](img/Integrasi%20form%20database.png)

### F. Framework Modular dan Routing

Membuat aplikasi dengan struktur direktori `class`, `module`, dan `template`. File `index.php` digunakan sebagai front controller, sedangkan `.htaccess` digunakan untuk URL Rewrite.

Template terdiri dari header, sidebar, dan footer yang digunakan bersama oleh halaman aplikasi.

##  Integrasi CRUD Data Barang

Mengintegrasikan aplikasi CRUD dari praktikum sebelumnya menggunakan database `latihan1` dengan tabel `data_barang`.

Fitur CRUD meliputi:

- **Create:** menambahkan data barang.
- **Read:** menampilkan data barang.
- **Update:** mengubah data barang.
- **Delete:** menghapus data barang.

### Hasil Pengujian CRUD

**Read – Menampilkan Data**

![CRUD Read](img/CRUD%20Read.png)

**Create – Menambahkan Data**

![CRUD Create](img/CRUD%20Create.png)

**Update – Mengubah Data**

![CRUD Update](img/CRUD%20Update.png)

**Delete – Menghapus Data**

![CRUD Delete](img/CRUD%20Delete.png)

##  Konfigurasi Database

Database yang digunakan:

- `latihan_oop` untuk latihan class Database dengan tabel `users`.
- `latihan1` untuk integrasi CRUD dengan tabel `data_barang`.

Konfigurasi koneksi database dilakukan melalui file `config.php` sesuai database yang sedang digunakan.

##  Daftar Routing

| URL | Fungsi |
|---|---|
| `/barang/index` | Menampilkan data barang |
| `/barang/tambah` | Menambahkan barang |
| `/barang/ubah?id=1` | Mengubah barang |
| `/barang/hapus` | Menghapus barang melalui POST |

Routing menggunakan whitelist agar aplikasi hanya memuat halaman yang telah didaftarkan.

##  Pertanyaan Pemahaman dan Jawaban

**1. Jelaskan perbedaan class dan object dengan contoh.**

Class merupakan cetak biru untuk membuat object, sedangkan object merupakan hasil dari class. Contohnya, `Mobil` adalah class dan `$mobilA = new Mobil()` adalah object.

**2. Apa fungsi constructor dan kapan `__construct()` dijalankan?**

Constructor berfungsi memberikan nilai awal pada property. `__construct()` dijalankan secara otomatis ketika object dibuat menggunakan operator `new`.

**3. Jelaskan perbedaan public, private, dan protected.**

- `public`: dapat diakses dari luar maupun dalam class.
- `private`: hanya dapat diakses dari dalam class itu sendiri.
- `protected`: dapat diakses oleh class itu sendiri dan class turunannya.

**4. Apa fungsi `$this` di dalam method class?**

`$this` digunakan untuk mengakses property dan method milik object yang sedang digunakan.

**5. Mengapa class library tidak langsung menghasilkan halaman ketika file class dibuka?**

Karena class library hanya berisi definisi class, property, dan method. Untuk menggunakannya, file perlu dimuat dan object dibuat terlebih dahulu.

**6. Jelaskan alur penggunaan class Form dari membuat object hingga menampilkan form.**

File Form dimuat menggunakan `require_once`, kemudian dibuat object dengan `new Form()`. Field ditambahkan menggunakan `addField()`, lalu ditampilkan menggunakan `displayForm()`.

**7. Apa tanggung jawab class Database?**

Mengelola koneksi database dan menyediakan operasi untuk membaca, menambahkan, mengubah, serta menghapus data.

**8. Mengapa konfigurasi koneksi dipisahkan dari class Database?**

Agar konfigurasi database lebih terorganisasi dan mudah diubah tanpa harus mengubah kode utama class Database.

**9. Apa perbedaan module dan template?**

Module berisi fitur atau halaman aplikasi, sedangkan template berisi komponen tampilan bersama seperti header, sidebar, dan footer.

**10. Apa fungsi `index.php` sebagai front controller?**

Sebagai gerbang utama aplikasi yang menerima request, membaca URL, menentukan route, dan memuat halaman yang sesuai.

**11. Bagaimana `.htaccess` meneruskan URL ke `index.php`?**

Dengan menggunakan fitur URL Rewrite pada Apache sehingga permintaan URL diteruskan ke `index.php`.

**12. Mengapa router perlu whitelist route?**

Untuk membatasi halaman yang dapat diakses sehingga router hanya memuat file yang sudah didaftarkan.

**13. Apa risiko SQL injection dan bagaimana prepared statement membantu menguranginya?**

SQL injection merupakan serangan yang menyisipkan perintah SQL berbahaya melalui input pengguna. Prepared statement mengurangi risikonya dengan memisahkan perintah SQL dari nilai input.

**14. Jelaskan alur request browser hingga konten modul ditampilkan.**

Browser mengirim request ke Apache. `.htaccess` meneruskan request ke `index.php`. Router membaca URL dan mencocokkannya dengan whitelist, kemudian memuat template header, halaman module, dan template footer. Hasil akhirnya dikirim kembali ke browser.

## Kesimpulan

Melalui Praktikum 10, konsep OOP dapat diterapkan untuk membuat program PHP yang lebih terstruktur dan dapat digunakan kembali.

Penggunaan class Form dan Database membantu mengelola input serta penyimpanan data. Framework modular memisahkan class library, module, template, dan routing. Integrasi CRUD juga menunjukkan penerapan konsep tersebut dalam pengelolaan data barang melalui proses tambah, tampil, ubah, dan hapus.

---

**Praktikum Pemrograman Web – Praktikum 10**  
**PHP OOP dan Framework Modular**