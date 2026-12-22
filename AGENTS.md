# Panduan Pengerjaan tendainaja

Proyek company profile ini menyediakan situs publik dan dashboard admin untuk usaha perlengkapan event di Kota Tangerang. Baca [PRD.md](PRD.md) sebelum mengubah fitur. Gunakan kriteria penerimaan di sana untuk menentukan ruang lingkup perubahan.

## Alur bisnis yang disetujui

- Satu aplikasi mempunyai area publik untuk pelanggan tanpa login dan area admin dengan login.
- Admin mengelola profil perusahaan, kontak bisnis, kategori, produk, dokumentasi proyek, dan testimoni. Hubungkan setiap modul pengelolaan ke tampilan publiknya.
- Tim mengonfirmasi ketersediaan barang melalui WhatsApp berdasarkan tanggal acara dan jumlah unit.
- Admin memasukkan dan mengelola testimoni. Tampilan publik hanya mengambil testimoni yang dipublikasikan.

Gunakan keputusan tentang ketersediaan barang dan pengelolaan testimoni saat implementasi dan pengujian. Fokuskan pertanyaan berikutnya pada informasi yang masih belum tersedia.

## Teknologi dan struktur kode

- Gunakan Laravel 12 yang sudah terpasang dari proyek Posyandu sebagai fondasi tendainaja. Ikuti versi PHP dan dependensi pada composer.json serta composer.lock selama adaptasi. Periksa kompatibilitas hosting dan catat versi aktual di konfigurasi Composer. Rujuk dokumentasi rilis resmi Laravel.
- Utamakan Blade untuk halaman publik dan admin. Ikuti konvensi Laravel untuk route, controller, model Eloquent, migration, validasi, dan otorisasi. Pilih nama yang menjelaskan tindakan bisnis. Pisahkan komponen ketika ada penggunaan ulang yang nyata.
- Simpan tarif rupiah sebagai bilangan bulat dan minimum sewa sebagai jumlah unit positif. Format harga saat ditampilkan. Simpan kontak bisnis di satu sumber supaya semua tombol memakai tujuan yang sama.
- Lindungi route perubahan data admin, validasi input di server, dan tampilkan pesan pelanggan sebagai teks yang di-escape. Saat mengubah produk, periksa dampaknya di katalog publik.

## Penggunaan skill

Skill proyek tersedia di `.agents/skills/`.

| Skill | Kapan dipakai | Hasil yang dicari |
| --- | --- | --- |
| `grilling` | Sebelum membangun fitur yang masih punya keputusan bisnis terbuka. | Rumuskan pilihan dan konsekuensinya. Gabungkan pertanyaan yang saling terkait agar pemilik bisa menjawab sekaligus. Catat keputusan yang disepakati di `PRD.md`. |
| `design-taste-frontend` | Saat menyusun atau mengubah tampilan beranda, katalog, proyek, dan testimoni. | Gunakan dokumentasi milik usaha, hierarki harga yang mudah dipindai, dan kategori yang mudah dibuka lewat HP. Jadikan NS Tenda referensi visual. |
| `web-design-guidelines` | Setelah antarmuka sebuah fitur bisa dicoba. | Periksa keterbacaan, fokus keyboard, label kontrol, teks alternatif foto, interaksi sentuh, dan tampilan layar kecil. |

## Siklus per fitur

1. Pilih satu fitur dari `PRD.md` dan sebutkan perilaku yang akan diuji. Untuk pekerjaan yang bergantung pada aturan stok atau sumber testimoni, rujuk keputusan pemilik.
2. Implementasikan satu alur utuh. Untuk fitur pengelolaan produk, cakup perubahan di admin, penyimpanan, dan dampaknya di katalog publik.
3. Jalankan pengujian Laravel yang relevan dan periksa jalur pengguna sebenarnya. Untuk UI, coba di ukuran HP dan desktop. Untuk admin, periksa akses tamu dan penyimpanan. Untuk WhatsApp, cocokkan nomor dan isi draf tanpa mengirim pesan.
4. Setelah setiap fitur, laporkan status, bagian yang bisa dicoba, hasil pengujian, serta yang masih tertunda. Beri titik tinjau kepada pemilik sebelum beralih ke fitur berikutnya.

### Status fitur

| Status | Kapan digunakan |
| --- | --- |
| **Selesai** | Seluruh kriteria penerimaan fitur sudah diuji dan lulus. |
| **Belum selesai** | Masih ada kegagalan atau bagian yang belum dibuat. |
| **Menunggu verifikasi** | Implementasi tersedia, tetapi bukti uji, data asli, atau keputusan pemilik masih diperlukan. |

Bedakan penyelesaian implementasi dengan kesiapan tayang.
