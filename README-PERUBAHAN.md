# Perubahan pendaftaran IFEST #15

## Sandbox untuk siswa SMA

- Formulir pendaftaran dan edit menampilkan nama lengkap dari akun, tanggal lahir, nomor telepon, asal sekolah, kelas (10, 11, atau 12), dan gender. Nama diubah melalui akun.
- `institution` tetap menyimpan nama sekolah. Kolom baru `sandboxes.grade` wajib diisi saat mendaftar atau menyimpan perubahan. Data lama boleh kosong sampai diperbarui.
- Admin dan ekspor Excel menampilkan kelas. Sandbox gratis dan tidak lagi memerlukan unggahan berkas (`ktm`, `payment`, `twibbon`, `follow_story` dihapus lewat migrasi `2026_12_27_000000_drop_uploads_from_sandboxes.php`).

## CTF dan JCS

- Tim CTF dapat didaftarkan dan diverifikasi dengan 1–3 orang, termasuk ketua. Pendaftar otomatis menjadi ketua dan boleh menambahkan hingga dua anggota di dasbor. Peserta dan admin tidak bisa menambahkan orang keempat. Untuk mengganti anggota setelah verifikasi, admin perlu mengubah status ke revisi terlebih dahulu.
- IFEST menangani pendaftaran, berkas administrasi, dan informasi. Tidak ada lagi unggahan proyek CTF. Soal dan jawaban ditangani JCS. Formulir WDC tidak berubah.
- Isi `JCS_CTF_URL` dengan URL HTTPS resmi dari JCS di lingkungan aplikasi. Tanpa URL yang valid, halaman CTF dan dasbor menampilkan pemberitahuan alih-alih tautan kosong. Tombol membuka JCS di tab baru, tanpa mengirim data peserta.

## Jadwal dan aktivasi

1. Jalankan `php artisan migrate` sebelum menggunakan formulir baru. Jangan menghapus database lama.
2. Cari `TODO-JADWAL`. Placeholder `XX:XX:XX` menggantikan tanggal publik dan hitung mundur di beranda, Sandbox, CTF, dan WDC. Tanggal lahir dan waktu pencatatan data tetap asli.
3. **Placeholder tidak membuka pendaftaran.** Atur `start`, `end`, dan `timeline.*.end_date` di `config/events.php` dalam zona Asia/Jakarta. Tinjau juga urutan tahap. Setelah jadwal final, ubah `placeholder` di `config/ifest.php` menjadi `null` agar tanggal dan hitung mundur tampil kembali.
4. Jika konfigurasi Laravel di-cache, segarkan cache setelah pengaturan diubah. Jalankan `npm run build` untuk aset dan `php artisan test` untuk pengujian.
