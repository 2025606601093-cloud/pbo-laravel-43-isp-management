Sistem Manajemen Layanan Internet & Tagihan WiFi (ISP Lokal)

1. Deskripsi Aplikasi

ISP Management adalah aplikasi berbasis web menggunakan Laravel untuk membantu penyedia layanan internet lokal mengelola pelanggan, paket bandwidth, router/ODP, langganan internet, tiket gangguan, tagihan bulanan, dan pembayaran.

Aplikasi ini dibuat sebagai Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO) menggunakan Laravel.

2. Identitas Mahasiswa

- Nama: Mahmoud Saad Fadlelmoula Abdallah
- NPM: [ISI NPM 2025606601093]
- Kelas: [ISI KELAS B ]
- Program Studi: Teknologi Informasi
- Universitas: Universitas Muhammadiyah Pringsewu (UMPRI)

3. Teknologi yang Digunakan

- PHP 8.3.36
- Laravel 12.77.0
- MySQL
- Composer
- Node.js dan NPM
- Blade Template
- HTML, CSS, JavaScript

4. Fitur Aplikasi

1. Login, Register, dan Logout.
2. Hak akses Admin dan User.
3. Dashboard statistik.
4. Manajemen data pelanggan.
5. Manajemen paket bandwidth.
6. Manajemen langganan internet.
7. Manajemen tagihan bulanan.
8. Manajemen pembayaran.
9. Manajemen Router / ODP.
10. Manajemen tiket gangguan.
11. Laporan pendapatan dan pembayaran.
12. Pembuatan tagihan bulanan secara otomatis.
13. Auto Suspend untuk langganan yang telah melewati tanggal berakhir.

5. Struktur Database

Aplikasi menggunakan tabel utama berikut:

- users
- customers
- internet_packages
- subscriptions
- invoices
- payments
- router_odps
- trouble_tickets

Relasi database menggunakan Eloquent ORM, antara lain:

- Customer memiliki banyak Subscription.
- InternetPackage memiliki banyak Subscription.
- Subscription memiliki banyak Invoice.
- Invoice memiliki banyak Payment.
- Customer memiliki banyak TroubleTicket.
- RouterOdp memiliki banyak TroubleTicket.

6. Implementasi Konsep PBO (Materi 1–14)

Berikut pemetaan class dan file yang digunakan dalam implementasi konsep PBO.

Konsep| Implementasi
Class & Object| InternetPackage, HomeFiberPlan, BusinessDedicatedPlan, CustomerProfile, CashBilling
Property & Method| app/Services/InternetPackage.php
Constructor| app/Services/InternetPackage.php
Encapsulation| Property protected pada InternetPackage
Inheritance| HomeFiberPlan dan BusinessDedicatedPlan extends InternetPackage
Polymorphism| Implementasi method berbeda pada HomeFiberPlan dan BusinessDedicatedPlan
Abstraction| app/Services/InternetPackage.php
Interface| app/Contracts/AutoSuspendInterface.php
Static / Final| Perlu dilengkapi dan diverifikasi
Trait| app/Traits/FormatsCurrency.php
Exception Handling| Perlu dilengkapi dengan Custom Exception dan try-catch
Relasi Objek & Database| app/Models/
MVC & Service Layer| app/Http/Controllers/, app/Services/, resources/views/, routes/web.php
Testing & Publication| tests/, GitHub Repository, README.md, dan video demonstrasi

Catatan: Implementasi Destructor, Getter/Setter, Static atau Final, serta Custom Exception harus dilengkapi dan diverifikasi pada source code sebelum dinyatakan selesai.

7. Instalasi dan Konfigurasi

Persyaratan

- PHP 8.3 atau lebih baru.
- Composer.
- MySQL.
- Node.js dan NPM.

Langkah Instalasi

1. Clone repository:

git clone https://github.com/2025606601093-cloud/pbo-laravel-43-isp-management.git

2. Masuk ke direktori project:

cd pbo-laravel-43-isp-management

3. Install dependencies:

composer install
npm install

4. Salin file konfigurasi:

copy .env.example .env

5. Buat database MySQL dengan nama:

isp_management

6. Konfigurasi database pada file ".env":

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=isp_management
DB_USERNAME=root
DB_PASSWORD=

7. Generate application key:

php artisan key:generate

8. Jalankan migration:

php artisan migrate

9. Build frontend:

npm run build

10. Jalankan aplikasi:

php artisan serve

11. Buka aplikasi melalui:

http://127.0.0.1:8000

8. Pengujian Aplikasi

Pengujian dilakukan menggunakan PHPUnit melalui perintah:

php artisan test

Hasil pengujian terakhir:

- Tests Passed: 25
- Assertions: 62
- Failed: 0

Pengujian tambahan dilakukan terhadap proses pembuatan tagihan bulanan dan Auto Suspend.

9. Screenshot Aplikasi

Screenshot halaman aplikasi akan ditambahkan pada folder:

docs/screenshots/

Halaman yang didokumentasikan meliputi:

- Login
- Dashboard
- Customers
- Internet Packages
- Subscriptions
- Invoices
- Payments
- Router / ODP
- Trouble Tickets
- Reports

10. GitHub Repository

Repository project:

https://github.com/2025606601093-cloud/pbo-laravel-43-isp-management

11. Video Demonstrasi

Video demonstrasi aplikasi berdurasi 15–20 menit akan diunggah ke YouTube.

Link YouTube: [Tambahkan link setelah video diunggah]

12. Kesimpulan

Aplikasi ISP Management dikembangkan untuk membantu pengelolaan layanan internet lokal dengan menerapkan konsep Pemrograman Berorientasi Objek (PBO) dan framework Laravel. Sistem ini mencakup pengelolaan pelanggan, paket internet, langganan, tagihan, pembayaran, perangkat jaringan, dan tiket gangguan.