# E-Voting Pemilihan Ketua Organisasi Sekolah

## Instalasi XAMPP

1. Ekstrak folder project sebagai `C:\xampp\htdocs\evoting`.
2. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`.
4. Pilih tab **Import**, lalu impor file `evoting_db.sql` (atau `database.sql`).
5. Buka `http://localhost/evoting/`.

## Akses dari HP Android ke PC Lokal (XAMPP)

Jika HP Android terhubung ke jaringan **Wi-Fi / hotspot yang sama** dengan PC/laptop yang menjalankan XAMPP:

1. Cek **IPv4 Address** PC/laptop melalui Command Prompt dengan perintah `ipconfig` (contoh: `192.168.1.15`).
2. Pastikan modul **Apache** dan **MySQL** di XAMPP aktif serta Windows Firewall mengizinkan koneksi lokal pada port Apache (`80`).
3. Buka browser di HP Android (Chrome/Safari) lalu akses `http://<IP_PC>/evoting/` (contoh: `http://192.168.1.15/evoting/`).

## Akun Pengujian

- Administrator:
  - Username: `admin`
  - Password: `admin123`
- Token siswa: `EVOTE001`, `EVOTE002`, `EVOTE003`, `EVOTE004`
- UID RFID: `RFID001`, `RFID002`, `RFID004`

## Pengujian Singkat

1. Login administrator dan buka Dashboard.
2. Tambah, ubah, atau hapus kandidat melalui menu **Kandidat**.
3. Tambah atau ubah pemilih melalui menu **Data Pemilih**.
4. Gunakan menu **Pengaturan** untuk membuka atau menutup pemilihan.
5. Login pemilih menggunakan token atau UID RFID. Siswa masuk ke dashboard pemilih yang terpisah dari area admin.
6. Pilih **Mulai Memilih**, tinjau kandidat, lalu konfirmasi satu pilihan.
7. Pastikan dashboard menampilkan status **Sudah Memilih** dan tidak menyediakan pilihan ulang.
8. Tutup pemilihan melalui halaman administrator, lalu buka menu **Hasil / Quick Count**.

## Catatan Keamanan

- Password administrator menggunakan `password_hash()` dan `password_verify()`.
- Database diakses menggunakan PDO dengan prepared statements.
- Suara disimpan dalam transaksi database.
- Baris pemilih dikunci dengan `SELECT ... FOR UPDATE`.
- `votes.voter_id` memiliki constraint `UNIQUE`.
- Semua formulir POST dilindungi token CSRF.
- Area siswa memiliki dashboard dan profil read-only tersendiri, dengan token/UID tersensor.
- `evoting_db.sql` mempertahankan struktur database, foreign keys, dan constraint unik anti-double-voting yang sama seperti `database.sql`.
