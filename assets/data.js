window.TENDAINAJA_DATA = {
  // Ganti nomor WhatsApp (format 628xxx tanpa + atau spasi) dan email bisnis asli sebelum tayang.
  company: {
    name: 'tendainaja',
    serviceArea: 'Kota Tangerang',
    address: 'Kota Tangerang, Banten',
    whatsapp: '6281234567890',
    email: 'halo@tendainaja.id',
    introduction:
      'tendainaja menyewakan perlengkapan satuan dan paket untuk acara di Kota Tangerang.',
    description:
      'Kami melayani penyewaan perlengkapan event untuk acara keluarga, hajatan, seminar, hingga kegiatan kantor di wilayah Kota Tangerang.\n\nKonsultasi ketersediaan barang dilakukan langsung melalui WhatsApp berdasarkan tanggal acara dan jumlah unit atau paket yang dibutuhkan.',
    heroImages: [
      {
        src: 'assets/images/tenda-1440.webp',
        srcset: 'assets/images/tenda-768.webp 768w, assets/images/tenda-1440.webp 1440w',
        alt: 'Tenda putih dan kursi yang sudah ditata untuk acara',
      },
      {
        src: 'assets/images/image1.png',
        alt: 'Dokumentasi pemasangan perlengkapan event tendainaja',
      },
      {
        src: 'assets/images/image2.png',
        alt: 'Perlengkapan acara siap pakai di Kota Tangerang',
      },
    ],
  },

  categories: [
    { slug: 'pendingin', name: 'Pendingin' },
    { slug: 'tenda-kursi', name: 'Tenda & Kursi' },
    { slug: 'paket-event', name: 'Paket Event' },
  ],

  // Catatan: tarif & minimum sewa di bawah adalah data contoh. Sesuaikan dengan daftar harga resmi tendainaja.
  products: [
    {
      slug: 'kipas-blower',
      name: 'Kipas Blower',
      categorySlug: 'pendingin',
      type: 'unit',
      price: 300000,
      minimumQuantity: 2,
      image: 'assets/images/image1.png',
      description:
        'Kipas blower berdaya hembus kuat dengan tangki air untuk menjaga kenyamanan tamu di area tenda maupun ruang terbuka.',
      items: [],
    },
    {
      slug: 'ac-standing',
      name: 'AC Standing 5 PK',
      categorySlug: 'pendingin',
      type: 'unit',
      price: 750000,
      minimumQuantity: 1,
      image: 'assets/images/image2.png',
      description:
        'Pendingin ruangan kapasitas 5 PK untuk acara indoor maupun tenda tertutup di Kota Tangerang.',
      items: [],
    },
    {
      slug: 'kursi-kotak',
      name: 'Kursi Kotak',
      categorySlug: 'tenda-kursi',
      type: 'unit',
      price: 15000,
      minimumQuantity: 20,
      image: 'assets/images/image3.png',
      description:
        'Kursi lipat/kotak bersih dan kokoh untuk tamu undangan acara keluarga, pengajian, atau rapat.',
      items: [],
    },
    {
      slug: 'paket-acara-keluarga',
      name: 'Paket Acara Keluarga',
      categorySlug: 'paket-event',
      type: 'package',
      price: 1850000,
      minimumQuantity: 1,
      image: 'assets/images/image4.png',
      description:
        'Paket praktis untuk acara keluarga sehari di Kota Tangerang, sudah termasuk kursi tamu dan pendingin area.',
      items: [
        { name: 'Kursi Kotak', quantity: 30 },
        { name: 'Kipas Blower', quantity: 2 },
      ],
    },
  ],

  projects: [
    {
      name: 'Acara Keluarga di Karawaci',
      image: 'assets/images/tenda-1440.webp',
      description:
        'Pemasangan tenda putih, penataan kursi tamu, dan pendingin area untuk acara keluarga akhir pekan di Karawaci, Kota Tangerang.',
    },
    {
      name: 'Kegiatan Komunitas di Cipondoh',
      image: 'assets/images/image1.png',
      description:
        'Penyediaan kipas blower dan kursi kotak untuk acara pertemuan warga di Cipondoh.',
    },
    {
      name: 'Acara Kantor di Cikokol',
      image: 'assets/images/image2.png',
      description:
        'Dukungan pendingin ruangan dan tata kursi untuk kegiatan internal kantor di kawasan Cikokol.',
    },
    {
      name: 'Syukuran Rumah di Ciledug',
      image: 'assets/images/image3.png',
      description:
        'Pengiriman dan penataan paket perlengkapan acara sehari di Ciledug, Kota Tangerang.',
    },
  ],

  testimonials: [
    {
      name: 'Ibu Sari — Karawaci',
      rating: 5,
      message:
        'Barang datang tepat waktu, kursi bersih, dan kipas blower sangat membantu saat acara siang hari.',
    },
    {
      name: 'Pak Hendra — Cipondoh',
      rating: 5,
      message:
        'Komunikasi lewat WhatsApp cepat dan jelas. Tim langsung bantu cek ketersediaan sesuai tanggal acara kami.',
    },
    {
      name: 'Rina — Ciledug',
      rating: null,
      message:
        'Pemasangan rapi dan pembongkaran setelah acara juga lancar tanpa merepotkan tuan rumah.',
    },
  ],
};
