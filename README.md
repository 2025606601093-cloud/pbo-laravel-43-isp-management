Sistem Manajemen Layanan Internet & Tagihan WiFi (ISP Lokal)

1. Deskripsi Aplikasi

ISP Management adalah aplikasi berbasis web menggunakan Laravel untuk membantu penyedia layanan internet lokal mengelola pelanggan, paket bandwidth, router/ODP, langganan internet, tiket gangguan, tagihan bulanan, dan pembayaran.

Aplikasi ini dibuat sebagai Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO) menggunakan Laravel.

2. Identitas Mahasiswa

- Nama: Mahmoud Saad Fadlelmoula Abdallah
- NPM: 2025606601093
- Kelas: [Kelas]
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
4. CRUD data pelanggan.
5. CRUD paket bandwidth.
6. CRUD langganan internet.
7. CRUD tagihan bulanan.
8. CRUD pembayaran.
9. Manajemen Router / ODP.
10. Manajemen tiket gangguan.
11. Laporan pendapatan dan pembayaran.
12. Pencarian dan filter data.
13. Pembuatan tagihan bulanan secara otomatis.
14. Auto Suspend untuk langganan yang telah melewati tanggal berakhir.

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

Relasi Database

Relasi database menggunakan Eloquent ORM, antara lain:

- Customer memiliki banyak Subscription.
- InternetPackage memiliki banyak Subscription.
- Subscription memiliki banyak Invoice.
- Invoice memiliki banyak Payment.
- Customer memiliki banyak TroubleTicket.
- RouterOdp memiliki banyak TroubleTicket.

6. Implementasi 14 Konsep PBO

Berikut pemetaan konsep PBO dengan class dan lokasi file implementasinya.

No.| Konsep PBO| Implementasi
1| Class| InternetPackage, HomeFiberPlan, BusinessDedicatedPlan, CustomerProfile, CashBilling
2| Object| Instansiasi object dari class domain dan service
3| Property & Method| app/Services/InternetPackage.php dan app/Services/CustomerProfile.php
4| Constructor & Destructor| "__construct()" dan "__destruct()" pada app/Services/InternetPackage.php
5| Encapsulation| Property protected, getter, dan setter pada app/Services/InternetPackage.php
6| Inheritance| HomeFiberPlan dan BusinessDedicatedPlan mewarisi InternetPackage
7| Polymorphism| Override method getPlanName() dan getFeatures() pada kedua class turunan
8| Abstraction| Abstract class InternetPackage pada app/Services/InternetPackage.php
9| Interface| AutoSuspendInterface pada app/Contracts/AutoSuspendInterface.php
10| Static & Final| formatRupiahStatic() pada FormatsCurrency dan getCurrencyCode() pada InternetPackage
11| Trait| FormatsCurrency pada app/Traits/FormatsCurrency.php, digunakan oleh BillingMethod
12| Exception Handling| InvalidPackagePriceException dan try-catch pada app/Services/InternetPackage.php
13| MVC & Service Layer| app/Models/, app/Http/Controllers/, app/Services/, resources/views/, routes/web.php
14| Testing & Publication| PHPUnit, GitHub Repository, README.md, dan video demonstrasi

Class PBO Tambahan

- HomeFiberPlan
- BusinessDedicatedPlan
- CustomerProfile
- BillingMethod
- CashBilling
- FormatsCurrency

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

11. Buka aplikasi melalui browser:

http://127.0.0.1:8000

8. Pengujian Aplikasi

Pengujian dilakukan menggunakan PHPUnit melalui perintah:

php artisan test

Hasil pengujian terakhir:

- Tests Passed: 25
- Assertions: 62
- Failed: 0

Pengujian tambahan dilakukan terhadap:

- Login dan Logout.
- Hak akses Admin dan User.
- Auto Suspend.
- Pembuatan tagihan bulanan.
- Format mata uang Rupiah menggunakan Trait dan Static Method.

9. Screenshot Aplikasi

Screenshot halaman aplikasi akan disimpan pada folder:

docs/screenshots/

Halaman yang akan didokumentasikan:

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

Aplikasi ISP Management dikembangkan untuk membantu pengelolaan layanan internet lokal dengan menerapkan konsep Pemrograman Berorientasi Objek (PBO) dan framework Laravel.

Sistem ini mencakup pengelolaan pelanggan, paket internet, langganan, tagihan, pembayaran, perangkat jaringan, dan tiket gangguan.

Pengembangan aplikasi juga menerapkan konsep OOP, relasi database menggunakan Eloquent ORM, autentikasi, otorisasi, serta pengujian aplikasi menggunakan PHPUnit.