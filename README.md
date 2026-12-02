
## Hasil Percobaan Minggu 12

### Percobaan 1 (W12-01): Pengujian Data Normal
- Tujuan: Menguji apakah sistem dapat menerima data yang valid.
- Input: Nama Rani, email rani@example.com, pesan Halo kampus.
- Harapan: Data berhasil diterima dan ditampilkan tanpa pesan kesalahan.
- Hasil aktual: Isi sesuai hasil pengujian.
- Status: Belum diuji.

### Percobaan 2 (W12-02): Validasi Nama Kosong
- Tujuan: Menguji apakah sistem menolak nama yang hanya berisi spasi.
- Input: Nama berupa spasi, sedangkan email dan pesan diisi dengan benar.
- Harapan: Sistem menampilkan pesan kesalahan nama dan status 422.
- Hasil aktual: Isi sesuai hasil pengujian.
- Status: Belum diuji.

### Percobaan 3 (W12-03): Validasi Format Email
- Tujuan: Menguji apakah sistem dapat menolak format email yang tidak valid.
- Input: Email rani@, sedangkan kolom lainnya diisi dengan benar.
- Harapan: Sistem menampilkan pesan kesalahan email dan status 422.
- Hasil aktual: Isi sesuai hasil pengujian.
- Status: Belum diuji.

### Percobaan 4 (W12-04): Validasi Pesan Kosong
- Tujuan: Menguji apakah sistem menolak pesan yang kosong atau hanya berisi spasi.
- Input: Pesan kosong atau spasi, sedangkan kolom lainnya diisi dengan benar.
- Harapan: Sistem menampilkan pesan kesalahan pesan dan status 422.
- Hasil aktual: Isi sesuai hasil pengujian.
- Status: Belum diuji.

### Percobaan 5 (W12-05): Batas Panjang Nama
- Tujuan: Menguji batas maksimal panjang nama sebanyak 80 karakter.
- Input: Nama 80 karakter dan 81 karakter.
- Harapan: Nama 80 karakter diterima, sedangkan 81 karakter ditolak.
- Hasil aktual: Isi sesuai hasil pengujian.
- Status: Belum diuji.

### Percobaan 6 (W12-06): Batas Panjang Pesan
- Tujuan: Menguji batas maksimal panjang pesan sebanyak 500 karakter.
- Input: Pesan 500 karakter dan 501 karakter.
- Harapan: Pesan 500 karakter diterima, sedangkan 501 karakter ditolak.
- Hasil aktual: Isi sesuai hasil pengujian.
- Status: Belum diuji.

### Percobaan 7 (W12-07): Batas Panjang Email
- Tujuan: Menguji batas maksimal panjang email sebanyak 120 karakter.
- Input: Email valid dengan panjang 120 karakter dan 121 karakter.
- Harapan: Email 120 karakter diterima dari sisi batas panjang, sedangkan 121 karakter ditolak.
- Hasil aktual: Isi sesuai hasil pengujian.
- Status: Belum diuji.

### Percobaan 8 (W12-08): Pengamanan Output HTML
- Tujuan: Menguji apakah sistem dapat menampilkan teks yang menyerupai tag HTML sebagai teks biasa.
- Input: Pesan <b>Halo</b>.
- Harapan: Tag HTML ditampilkan sebagai teks dan tidak membuat tulisan menjadi tebal.
- Hasil aktual: Isi sesuai hasil pengujian.
- Status: Belum diuji.

### Percobaan 9 (W12-09): Pengujian Metode GET
- Tujuan: Menguji apakah sistem menolak akses langsung ke proses.php menggunakan metode GET.
- Input: Membuka proses.php langsung melalui alamat browser.
- Harapan: Permintaan ditolak dengan pesan "Gunakan form untuk mengirim data." dan status 405.
- Hasil aktual: Isi sesuai hasil pengujian.
- Status: Belum diuji.
