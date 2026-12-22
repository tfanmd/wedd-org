# tendainaja | Kebutuhan Produk

**Versi awal — 6 Desember 2026**

## Tujuan produk

tendainaja menyediakan perlengkapan event di Kota Tangerang. Website membantu calon pelanggan mengenali perusahaan, melihat perlengkapan yang disewakan, menilai hasil pekerjaan, dan menghubungi tim melalui WhatsApp.

Website memiliki dua sisi dalam satu aplikasi Laravel:

- **Situs publik:** pengunjung dapat melihat profil dan katalog tanpa login.
- **Dashboard admin:** admin yang sudah login dapat mengelola konten yang tampil di situs publik.

## Perjalanan pelanggan

Seorang pelanggan membuka situs dari HP untuk mencari kipas atau sofa bagi acara sehari. Ia membaca profil singkat, memilih kategori perlengkapan, lalu melihat tarif harian dan minimum sewa. Sebelum menghubungi tim, ia bisa melihat dokumentasi pekerjaan dan membaca komentar pelanggan terdahulu. Tombol pada produk membuka WhatsApp dengan nama barang yang sudah terisi. Pelanggan melengkapi tanggal acara dan jumlah unit sebelum mengirim pesan.

## Struktur dan arah desain

- Beranda mengutamakan profil singkat, area layanan Kota Tangerang, foto pekerjaan asli, dan akses langsung ke katalog.
- Menu publik mengarahkan pengunjung ke profil, katalog per kategori, proyek, testimoni, dan kontak. Profil, testimoni, dan kontak dapat menjadi bagian beranda yang dituju melalui menu.
- Katalog dan detail produk memiliki alamat yang dapat dibagikan langsung.
- Pada layar kecil, nama produk, tarif, minimum sewa, dan tombol WhatsApp harus bisa dibaca atau diakses tanpa menggulir halaman ke samping.
- Gunakan NS Tenda sebagai referensi untuk kemudahan menjelajah kategori dan kesan ramah. Gunakan identitas, foto, daftar produk, dan kontak milik tendainaja.

## Fitur dan kriteria penerimaan

| Fitur | Kriteria penerimaan |
| --- | --- |
| Profil dan layanan | Dari HP, pengunjung dapat membaca siapa tendainaja, jasa yang ditawarkan, serta wilayah layanan, lalu menuju katalog. |
| Katalog per kategori | Saat pengunjung memilih kategori, katalog menampilkan produk aktif yang sesuai. Produk satuan menampilkan nama, tarif dalam rupiah per unit per hari, minimum sewa dalam unit, dan tombol WhatsApp untuk menanyakan detail atau ketersediaan. Paket tampil di kategori Paket Event dengan tarif per paket per hari, minimum 1 paket, dan daftar produk beserta jumlah masing-masing per paket. |
| Konsultasi barang | Tombol pada produk membuka WhatsApp ke nomor bisnis yang disetujui. Draf pesan menyebut nama barang atau paket dan meminta pelanggan mengisi tanggal acara serta jumlah yang dibutuhkan dalam unit atau paket, sesuai pilihannya. Pengunjung dapat mengedit pesan sebelum mengirim. |
| Dokumentasi proyek | Dari beranda, pengunjung dapat membuka contoh pekerjaan dan melihat foto asli beserta keterangan singkat pekerjaan yang ditangani. |
| Testimoni | Pelanggan dapat mengirim nama, pesan, dan rating bulat 1–5 dari halaman Testimoni. Kiriman baru tampil setelah admin memublikasikannya. Testimoni dengan rating menampilkan jumlah bintang sesuai nilainya, sedangkan testimoni lama tanpa rating tampil tanpa bintang. Jika belum ada testimoni yang dipublikasikan, tampilkan pesan kosong. |
| Dashboard admin | Admin yang sudah login dapat membuat, menyunting, dan menghapus kategori kosong, serta membuat, menyunting, menonaktifkan, dan menghapus produk. Penghapusan produk bersifat permanen dan memerlukan konfirmasi. Saat menyimpan barang satuan atau paket, baik aktif maupun nonaktif, admin wajib mengisi tarif harian dalam rupiah bulat minimal Rp1, deskripsi, dan satu foto. Minimum sewa untuk barang satuan wajib diisi dalam bilangan bulat minimal 1 unit. Paket memiliki minimum tetap 1 paket dan setiap jumlah produk penyusunnya harus berupa bilangan bulat positif. Server menolak penyimpanan jika salah satu isian wajib tidak ada atau tidak valid. Perubahan tetap tersimpan setelah halaman dimuat ulang dan tercermin pada katalog publik. Pengunjung umum tidak dapat mengubah data melalui halaman maupun permintaan langsung. |

**Contoh untuk menguji tampilan:** Kipas Blower · Rp300.000/unit/hari · minimum 2 unit. Tarif berasal dari contoh brief dan minimum sewa adalah angka uji; keduanya bukan data yang sudah disetujui. Konfirmasikan tarif dan minimum sewa sebenarnya sebelum publikasi.

## Keputusan yang disetujui

1. **Ketersediaan barang dikonfirmasi lewat WhatsApp.** Katalog menunjukkan perlengkapan yang ditawarkan. Pelanggan menanyakan ketersediaan berdasarkan tanggal acara dan jumlah unit atau paket. Tim mengonfirmasi stok secara langsung.
2. **Publikasi testimoni dikelola oleh admin.** Pelanggan dapat mengirim testimoni sendiri, dan admin juga dapat memasukkan pesan asli pelanggan yang diizinkan untuk tayang. Kiriman pelanggan disimpan dalam keadaan belum dipublikasikan. Admin dapat menyunting pesan dan rating, memublikasikan, atau menyembunyikan testimoni.
3. **Setiap produk wajib berada di tepat satu kategori.** Satu kategori dapat memuat banyak produk. Contohnya, kategori Pendingin dapat memuat Kipas Blower dan AC.
4. **Status aktif hanya berlaku per produk.** Kategori mengelompokkan produk dan tidak memiliki status aktif atau nonaktif. Menu publik hanya menampilkan kategori yang memiliki setidaknya satu produk aktif; semua kategori tetap dapat dikelola di admin. Menonaktifkan satu produk menyembunyikannya dari katalog dan halaman detail publik tanpa memengaruhi produk lain dalam kategori yang sama.
5. **Setiap produk memiliki satu foto.** Foto yang sama digunakan pada kartu katalog dan halaman detail; versi pertama tidak menyediakan galeri foto produk.
6. **Produk baru tersembunyi secara bawaan.** Di form Tambah Produk, checkbox **Sembunyikan dari katalog** sudah dicentang. Jika tetap dicentang saat disimpan, produk tidak tampil di situs publik. Jika centang dilepas sebelum disimpan, produk langsung tampil.
7. **Kategori hanya dapat dihapus jika tidak memiliki produk.** Produk nonaktif tetap dihitung. Admin perlu memindahkan atau menghapus produk terlebih dahulu; menghapus kategori tidak pernah ikut menghapus produk. Penghapusan produk bersifat permanen setelah konfirmasi, berbeda dari menonaktifkan produk.
8. **Paket Event adalah bagian dari katalog.** Admin memilih produk satuan yang sudah terdaftar dan mengisi jumlahnya per paket, misalnya 3 Kursi Kotak dan 2 AC. Admin menetapkan tarif per paket per hari; tarif tidak dihitung dari tarif produk penyusunnya. Minimum sewa selalu 1 paket.
9. **Status tampil paket terpisah dari produk penyusunnya.** Menyembunyikan barang satuan tidak menyembunyikan paket yang memakainya. Barang satuan yang masih dipakai dalam paket tidak boleh dihapus permanen. Admin harus mengganti atau mengeluarkannya dari semua paket terkait sebelum menghapus barang itu.
10. **Versi pertama memiliki satu profil usaha tanpa pengelolaan cabang.** Admin menyunting nama usaha, pengenalan singkat untuk beranda, deskripsi usaha dan layanan, serta area layanan. Admin juga bisa mengganti satu foto utama beranda secara terpisah dari galeri proyek.

Dashboard versi pertama mencakup kategori, produk, foto pekerjaan/proyek, testimoni, profil perusahaan, dan kontak bisnis.

## Peta halaman dan pengelolaan

| Area publik | Konten dan tindakan | Pengelolaan admin |
| --- | --- | --- |
| Beranda | Foto utama, pengenalan usaha, ringkasan layanan, produk dan proyek pilihan, serta akses kontak. | Menyunting profil singkat, mengganti foto utama, dan memilih konten aktif. |
| Profil perusahaan | Cerita usaha dan wilayah layanan. | Menyunting profil dan wilayah layanan. |
| Katalog | Menjelajah produk aktif berdasarkan kategori. | Membuat, menyunting, dan mengurutkan kategori serta produk; menghapus kategori kosong atau produk. Status aktif dikelola per produk. |
| Detail produk | Satu foto, deskripsi, tarif harian, minimum sewa, dan tombol tanya lewat WhatsApp. Detail paket juga menampilkan daftar isi dan jumlah tiap barang. | Menyunting informasi, satu foto, dan isi paket jika berlaku. |
| Proyek | Foto pekerjaan dengan keterangan. | Menambah, menyunting, memublikasikan, dan menyembunyikan dokumentasi proyek. |
| Testimoni | Mengirim nama, pesan, dan rating 1–5. Membaca testimoni yang dipublikasikan. | Meninjau kiriman, menambah atau menyunting testimoni dan rating, memublikasikan, dan menyembunyikan testimoni. |
| Kontak | WhatsApp menjadi jalur konsultasi pelanggan. Alamat Gmail bisnis ditampilkan sebagai informasi kontak, bukan tombol konsultasi utama. | Menyunting nomor WhatsApp yang digunakan di seluruh situs dan alamat Gmail bisnis. |

## Urutan implementasi

1. Siapkan fondasi Laravel, login admin, dan struktur navigasi publik serta admin.
2. Bangun pengelolaan profil dan kontak sampai perubahannya tampil di situs publik.
3. Bangun pengelolaan kategori dan produk sampai katalog, detail produk, dan tombol WhatsApp dapat dicoba.
4. Bangun pengelolaan proyek sampai dokumentasinya tampil di situs publik.
5. Bangun pengelolaan testimoni sampai aturan publikasinya berjalan.
6. Periksa tampilan HP dan desktop serta jalankan seluruh uji penerimaan.

Setelah setiap fitur, pemilik menerima hasil yang dapat dicoba beserta status pengujiannya sebelum pengerjaan dilanjutkan.

## Bahan untuk peluncuran

Pemilik menyatakan daftar layanan, kontak bisnis, dan foto pekerjaan sudah tersedia. Sebelum situs tayang:

- [ ] Masukkan daftar layanan dan foto pekerjaan asli milik tendainaja.
- [ ] Verifikasi nomor WhatsApp tujuan.
- [ ] Konfirmasikan tarif dan minimum sewa setiap produk.
- [ ] Siapkan dan publikasikan setidaknya satu pesan pelanggan yang diizinkan untuk tayang agar uji penerimaan testimoni dapat dilakukan.

## Uji penerimaan dari HP

- [ ] Buka beranda, kenali jasa dan wilayah layanan, pilih kategori, lalu baca informasi satu produk tanpa menggulir ke samping.
- [ ] Buka contoh proyek dan periksa foto serta keterangannya. Buka testimoni dan baca satu pesan pelanggan yang dipublikasikan.
- [ ] Dari produk, ketuk tombol WhatsApp. Cocokkan nomor tujuan dengan kontak bisnis, pastikan nama barang atau paket sesuai, dan periksa bahwa draf meminta tanggal acara serta jumlah unit atau paket yang sesuai dan dapat diedit.
- [ ] Sebagai admin, ubah tarif satu produk uji. Muat ulang katalog sebagai pengunjung dan cocokkan tarifnya. Nonaktifkan produk uji. Pastikan produk itu hilang dari katalog dan link detailnya tidak bisa dibuka, sementara produk aktif lain dalam kategori yang sama tetap tampil. Nonaktifkan produk aktif terakhir dalam kategori dan pastikan kategorinya hilang dari menu publik. Aktifkan kembali satu produk dan pastikan kategorinya muncul lagi.
- [ ] Coba hapus kategori yang masih berisi produk nonaktif. Pastikan permintaan ditolak dan produknya tetap tersimpan. Pindahkan produk, lalu hapus kategori yang sudah kosong.
- [ ] Coba hapus permanen satu produk uji. Batalkan konfirmasi dan pastikan produk tetap ada. Ulangi dan konfirmasi penghapusan, lalu pastikan produk hilang dari admin, katalog, dan halaman detail.
- [ ] Buat paket uji dengan tarif tersendiri dan beberapa barang penyusun. Periksa tarif per paket per hari, minimum 1 paket, dan jumlah tiap barang. Ubah tarif salah satu barang dan pastikan tarif paket tidak ikut berubah.
- [ ] Nonaktifkan barang penyusun dan pastikan paket aktif tetap tampil. Coba hapus barang tersebut dan pastikan server menolak selama barang masih dipakai di paket. Keluarkan atau ganti barang itu, lalu pastikan penghapusan dapat dilakukan tanpa mengubah paket lain.
- [ ] Sebagai pelanggan, kirim testimoni dengan rating 1–5. Pastikan pesan belum tampil. Publikasikan dari admin, lalu cocokkan jumlah bintang pada Beranda dan Testimoni. Pastikan testimoni lama tanpa rating tetap tampil tanpa bintang. Sembunyikan kiriman dan pastikan pesan hilang dari tampilan publik.
- [ ] Ubah profil, foto utama beranda, nomor WhatsApp, dan alamat Gmail lewat admin. Pastikan profil dan foto baru tampil, semua tombol WhatsApp memakai nomor terbaru, dan alamat Gmail baru tampil sebagai informasi kontak.
- [ ] Tambahkan proyek beserta foto dan keterangannya. Publikasikan dan periksa dari HP, lalu sembunyikan dan pastikan proyek hilang dari situs publik.

Selain pengecekan dari HP, verifikasi bahwa pengunjung yang belum login tidak dapat mengubah data, baik lewat halaman admin maupun lewat permintaan langsung.
