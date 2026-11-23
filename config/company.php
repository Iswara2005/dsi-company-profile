<?php

// Data identitas perusahaan yang dipakai di banyak tempat (navbar, footer, kontak).
// Cukup ubah di sini agar semua halaman ikut berubah (DRY).
$whatsappNumber = '6285100429026';

// Langkah konsultasi IoT: dipakai di panel beranda dan di halaman detail kegiatan IoT.
$iotSteps = [
    ['number' => '01', 'title' => 'Konsultasi Kebutuhan', 'description' => 'Memahami masalah dan tujuan bisnis Anda.'],
    ['number' => '02', 'title' => 'Perancangan Sistem', 'description' => 'Merancang arsitektur perangkat dan alur data IoT.'],
    ['number' => '03', 'title' => 'Pemilihan Perangkat', 'description' => 'Menentukan perangkat dan piranti lunak yang sesuai.'],
];

return [
    'name' => 'PT. Dwi Srikandi Indonesia',

    'description' => 'PT. Dwi Srikandi Indonesia, perusahaan perdagangan besar komputer, elektronik, telekomunikasi, peralatan rumah tangga, dan perlengkapan lainnya, serta konsultasi dan perancangan IoT.',

    'tagline' => 'Perusahaan perdagangan besar komputer, elektronik, telekomunikasi, peralatan rumah tangga, dan perlengkapan lainnya, serta konsultasi dan perancangan Internet of Things (IoT).',

    'address' => 'Golden Boulevard, Jalan Raya Serpong Blok P No. 20, Kel. Jombang, Kec. Ciputat, Kota Tangerang Selatan, Banten',

    // Link Google Maps dibuat dari teks alamat. Jika ingin titik yang lebih tepat, ganti dengan link "Bagikan" dari Google Maps.
    'maps_url' => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode('Golden Boulevard Jalan Raya Serpong Blok P No. 20 Ciputat Tangerang Selatan'),

    // Peta yang ditampilkan di halaman Kontak (iframe). Untuk titik yang lebih tepat, ganti dengan link
    // dari Google Maps: Bagikan > Sematkan peta > salin isi src="..." pada kode iframe.
    'maps_embed_url' => 'https://www.google.com/maps?q='.rawurlencode('Golden Boulevard Jalan Raya Serpong Blok P No. 20 Ciputat Tangerang Selatan').'&output=embed',

    'phone' => '0851-0042-9026',
    'phone_link' => '+6285100429026',

    // Alamat email perusahaan. Isi null jika belum ada; baris email di footer otomatis disembunyikan.
    'email' => 'dwisrikandiindonesia@gmail.com',

    'whatsapp' => [
        'number' => $whatsappNumber,
    ],

    // Kalimat ringkas layanan IoT: dipakai di panel beranda dan di bagian "Cara Kami Membantu" pada detail kegiatan IoT.
    'iot_summary' => 'Kami membantu Anda merancang sistem IoT yang menghubungkan perangkat, sensor, dan data agar proses kerja lebih efisien, terpantau, dan terukur.',

    // Foto latar panel "Konsultasi & Perancangan IoT" di beranda (opsional). Selama null, panel hitam polos.
    'iot_image' => 'https://images.unsplash.com/photo-1610034534785-4706b86dd6a5?auto=format&fit=crop&w=1600&q=75',

    // Hero tiap halaman (format seragam; yang berbeda hanya foto dan teks).
    // Halaman detail kegiatan usaha membuat hero-nya sendiri dari data kegiatan.
    // 'image' = link foto (Unsplash atau foto sendiri); selama null, latar hitam.
    // 'button' bersifat opsional (isi null jika tanpa tombol); 'route' = nama route di routes/web.php.
    'heroes' => [
        'home' => [
            'image' => 'https://images.unsplash.com/photo-1608196948101-286ba040a5ea?auto=format&fit=crop&w=1920&q=75',
            'title' => 'Mitra Perdagangan Besar dan [[Solusi Teknologi]] untuk Bisnis Anda',
            'description' => 'PT. Dwi Srikandi Indonesia bergerak di bidang perdagangan besar komputer, elektronik, telekomunikasi, peralatan rumah tangga, dan perlengkapan lainnya, serta konsultasi dan perancangan IoT.',
            'button' => ['label' => 'Lihat Bidang Usaha', 'route' => 'business-lines'],
        ],
        'about' => [
            'image' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1920&q=75',
            'title' => 'Mengenal [[PT. Dwi Srikandi Indonesia]]',
            'description' => 'Satu perusahaan untuk kebutuhan barang dan solusi teknologi bisnis Anda, mulai dari perdagangan besar sampai perancangan sistem IoT.',
            'button' => null,
        ],
        'business-lines' => [
            'image' => 'https://images.unsplash.com/photo-1761195696590-3490ea770aa1?auto=format&fit=crop&w=1920&q=75',
            'title' => '[[Satu Mitra]] untuk Banyak Kebutuhan Bisnis',
            'description' => 'Kami melayani perdagangan besar berbagai kategori barang, dilengkapi layanan konsultasi dan perancangan IoT untuk bisnis Anda.',
            'button' => ['label' => 'Hubungi Kami', 'route' => 'contact'],
        ],
        'gallery' => [
            'image' => 'https://images.unsplash.com/photo-1762715461167-69eaae9758d6?auto=format&fit=crop&w=1920&q=75',
            'title' => 'Galeri',
            'description' => 'Foto kantor, produk, dan kegiatan PT. Dwi Srikandi Indonesia.',
            'button' => null,
        ],
        'contact' => [
            'image' => 'https://images.unsplash.com/photo-1542744095-fcf48d80b0fd?auto=format&fit=crop&w=1920&q=75',
            'title' => 'Kontak [[Kami]]',
            'description' => 'Hubungi kami lewat telepon, WhatsApp, atau email.',
            'button' => null,
        ],
    ],

    // Menu utama. 'route' = nama route tujuan. 'dropdown' => true berarti isi dropdown diambil dari business_groups.
    // Halaman Kontak tidak ada di menu karena sudah dijangkau lewat tombol "Kontak" di navbar.
    'menu' => [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Tentang Kami', 'route' => 'about'],
        ['label' => 'Layanan', 'route' => 'business-lines', 'dropdown' => true],
        ['label' => 'Galeri', 'route' => 'gallery'],
    ],

    // Daftar "Tautan Cepat" di footer (berbeda dari menu utama: memuat Kontak).
    'footer_menu' => [
        ['label' => 'Beranda', 'route' => 'home'],
        ['label' => 'Tentang Kami', 'route' => 'about'],
        ['label' => 'Layanan', 'route' => 'business-lines'],
        ['label' => 'Galeri', 'route' => 'gallery'],
        ['label' => 'Kontak', 'route' => 'contact'],
    ],

    // Kalimat pengantar bagian "Mengapa Memilih Kami" di beranda (isi awal; selanjutnya diubah lewat CMS menu Beranda). ← BARU
    'highlights_intro' => 'Perdagangan besar berbagai kategori barang dan layanan konsultasi IoT, dilayani oleh satu perusahaan di Tangerang Selatan.',

    // Poin keunggulan di beranda ("Mengapa Memilih Kami"). Teks sementara, mohon dikonfirmasi ke perusahaan.
    // 'icon' mengacu ke nama icon di resources/views/components/ui/icon.blade.php
    // 'image' = link foto latar kartu (Unsplash). Selama null, kartu tampil hitam polos.
    'highlights' => [
        [
            'icon' => 'squares',
            'image' => 'https://images.unsplash.com/photo-1571126817476-92bf7da319c3?auto=format&fit=crop&w=800&q=75',
            'title' => 'Beragam Kategori Produk',
            'description' => 'Komputer, elektronik, telekomunikasi, peralatan rumah tangga, hingga barang percetakan dan fotografi tersedia dalam satu perusahaan.',
        ],
        [
            'icon' => 'check-circle',
            'image' => 'https://images.unsplash.com/photo-1587293852726-70cdb56c2866?auto=format&fit=crop&w=800&q=75',
            'title' => 'Satu Mitra untuk Banyak Kebutuhan',
            'description' => 'Berbagai kategori barang perdagangan besar dapat ditanyakan dan dipenuhi lewat satu perusahaan.',
        ],
        [
            'icon' => 'bolt',
            'image' => 'https://images.unsplash.com/photo-1555664424-778a1e5e1b48?auto=format&fit=crop&w=800&q=75',
            'title' => 'Konsultasi dan Perancangan IoT',
            'description' => 'Pendampingan merancang sistem yang menghubungkan perangkat, sensor, dan data untuk kebutuhan bisnis.',
        ],
        [
            'icon' => 'phone',
            'image' => 'https://images.unsplash.com/photo-1766066014237-00645c74e9c6?auto=format&fit=crop&w=800&q=75',
            'title' => 'Mudah Dihubungi',
            'description' => 'Tanyakan produk dan layanan langsung lewat telepon, WhatsApp, atau email.',
        ],
    ],

    // Isi awal halaman Tentang Kami (dipakai AboutPageSeeder dan sebagai cadangan jika tabel about_pages masih kosong).
    // Setelah di-seed, isi halaman diubah lewat CMS (menu Tentang Kami), bukan dari file ini.
    // Teks sementara, mohon dikonfirmasi ke perusahaan sebelum dipublikasikan.
    // 'image' = link foto profil perusahaan (Unsplash atau foto kantor). Selama null, tampil panel hitam.
    'about' => [
        'image' => 'https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=1200&q=75',

        'profile' => [
            'PT. Dwi Srikandi Indonesia adalah perusahaan yang bergerak di bidang perdagangan besar dan berlokasi di Golden Boulevard, Tangerang Selatan. Kami melayani kebutuhan berbagai kategori barang, mulai dari komputer dan perlengkapannya, piranti lunak, suku cadang elektronik, dan peralatan telekomunikasi, hingga peralatan dapur, perlengkapan rumah tangga, barang percetakan, serta alat fotografi dan optik.',
            'Selain perdagangan, kami juga menyediakan layanan konsultasi dan perancangan Internet of Things (IoT) bagi bisnis yang ingin menghubungkan perangkat, sensor, dan data. Dengan menggabungkan penyediaan barang dan layanan konsultasi, kami berupaya menjadi mitra yang membantu pelanggan memenuhi kebutuhan usahanya dengan lebih mudah.',
        ],

        'vision' => 'Menjadi perusahaan perdagangan besar dan mitra solusi teknologi yang dipercaya oleh pelanggan bisnis di Indonesia.',

        'missions' => [
            'Menyediakan beragam produk perdagangan besar yang sesuai dengan kebutuhan usaha pelanggan.',
            'Memberikan layanan konsultasi dan perancangan IoT yang membantu bisnis bekerja lebih efisien.',
            'Melayani pelanggan dengan komunikasi yang cepat, jelas, dan bertanggung jawab.',
            'Menjaga hubungan kerja sama jangka panjang yang saling menguntungkan dengan pelanggan dan mitra.',
        ],

        'advantages_intro' => 'Kami berupaya menjadi satu pintu untuk kebutuhan barang dan solusi teknologi usaha Anda. Berikut hal-hal yang menjadi pegangan kami dalam bekerja.',

        // Foto latar bagian Keunggulan (opsional, pilih foto gelap). Selama null, latar hitam polos.
        'advantages_image' => 'https://images.unsplash.com/photo-1542744095-fcf48d80b0fd?auto=format&fit=crop&w=1600&q=75',

        // 'icon' mengacu ke nama icon di resources/views/components/ui/icon.blade.php
        'advantages' => [
            [
                'icon' => 'squares',
                'title' => 'Beragam Kategori dalam Satu Perusahaan',
                'description' => 'Komputer, elektronik, telekomunikasi, peralatan rumah tangga, hingga barang percetakan dan fotografi dapat ditanyakan melalui satu perusahaan, sehingga kebutuhan usaha Anda tidak perlu dicari di banyak tempat.',
            ],
            [
                'icon' => 'bolt',
                'title' => 'Layanan Konsultasi IoT',
                'description' => 'Selain menyediakan barang, kami mendampingi bisnis yang ingin merancang sistem IoT, mulai dari memahami kebutuhan, merancang sistem, hingga memilih perangkat yang sesuai.',
            ],
            [
                'icon' => 'code',
                'title' => 'Perangkat Keras dan Piranti Lunak',
                'description' => 'Selain komputer dan perlengkapannya, kami juga menyediakan piranti lunak, sehingga kebutuhan perangkat dan aplikasi dapat ditanyakan di satu tempat.',
            ],
            [
                'icon' => 'chat',
                'title' => 'Komunikasi yang Mudah',
                'description' => 'Anda dapat menghubungi kami langsung lewat telepon, WhatsApp, atau email untuk menanyakan produk dan layanan, tanpa proses yang berbelit.',
            ],
            [
                'icon' => 'map-pin',
                'title' => 'Berlokasi di Tangerang Selatan',
                'description' => 'Kantor kami berada di kawasan Golden Boulevard, Serpong, Tangerang Selatan, dan dapat dihubungi maupun dikunjungi untuk membicarakan kebutuhan Anda.',
            ],
        ],
    ],

    // Kelompok bidang usaha (4 kelompok perdagangan + Konsultasi IoT).
    // 'slug' = penanda di alamat halaman (?kelompok=slug), jangan diubah sembarangan.
    // 'icon' mengacu ke nama icon di resources/views/components/ui/icon.blade.php
    // 'image' = link foto kartu (Unsplash). Selama null, kartu tampil dengan panel hitam.
    'business_groups' => [
        [
            'slug' => 'komputer-piranti-lunak',
            'icon' => 'computer',
            'image' => 'https://images.unsplash.com/photo-1762983870490-63e5ba07105b?auto=format&fit=crop&w=800&q=75',
            'title' => 'Komputer & Piranti Lunak',
            'summary' => 'Perangkat komputer dan piranti lunak',
        ],
        [
            'slug' => 'elektronik-telekomunikasi',
            'icon' => 'device-phone',
            'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=75',
            'title' => 'Elektronik & Telekomunikasi',
            'summary' => 'Suku cadang elektronik dan perangkat telekomunikasi',
        ],
        [
            'slug' => 'rumah-tangga-dapur',
            'icon' => 'home',
            'image' => 'https://images.unsplash.com/photo-1657040899610-9fb97b135d4d?auto=format&fit=crop&w=800&q=75',
            'title' => 'Rumah Tangga & Dapur',
            'summary' => 'Peralatan dapur dan perlengkapan rumah tangga',
        ],
        [
            'slug' => 'percetakan-fotografi-optik',
            'icon' => 'camera',
            'image' => 'https://images.unsplash.com/photo-1706895040634-62055892cbbb?auto=format&fit=crop&w=800&q=75',
            'title' => 'Percetakan, Fotografi & Optik',
            'summary' => 'Barang percetakan, alat fotografi, dan optik',
        ],
        [
            'slug' => 'konsultasi-iot',
            'icon' => 'bolt',
            'image' => 'https://images.unsplash.com/photo-1610034534785-4706b86dd6a5?auto=format&fit=crop&w=800&q=75',
            'title' => 'Konsultasi IoT',
            'summary' => 'Konsultasi dan perancangan sistem IoT',
        ],
    ],

    // 9 kegiatan usaha dari perusahaan. Teks 'short', 'description', 'scope', dan 'items' masih sementara,
    // mohon dikonfirmasi ke perusahaan sebelum dipublikasikan.
    // 'slug' = alamat halaman detail (/bidang-usaha/slug); 'group' = slug kelompok di atas.
    // 'image' = foto khusus kegiatan (opsional); jika null, memakai foto kelompoknya.
    // 'scope' = cakupan kegiatan, tampil sebagai daftar bernomor di halaman detail.
    //   Tiap cakupan: 'title', 'description', dan 'items' (rincian spesifik, opsional).
    // 'steps' (opsional) = langkah-langkah yang ditampilkan di halaman detail.
    'business_activities' => [
        [
            'slug' => 'komputer-dan-perlengkapan-komputer',
            'group' => 'komputer-piranti-lunak',
            'image' => 'https://images.unsplash.com/photo-1762983870490-63e5ba07105b?auto=format&fit=crop&w=800&q=75',
            'title' => 'Perdagangan Besar Komputer dan Perlengkapan Komputer',
            'short' => 'Penyediaan komputer dan perlengkapannya dalam jumlah besar untuk kebutuhan usaha.',
            'description' => [
                'Kegiatan ini mencakup perdagangan besar komputer beserta perlengkapannya untuk kebutuhan perkantoran, usaha, dan institusi.',
                'Hubungi kami untuk menanyakan ketersediaan barang dan jumlah yang Anda perlukan.',
            ],
            'scope' => [
                [
                    'title' => 'Komputer dan Laptop',
                    'description' => 'Perangkat komputer untuk kebutuhan kerja di kantor, usaha, dan institusi.',
                    'items' => ['Komputer desktop', 'Laptop dan notebook', 'All-in-one PC', 'Mini PC'],
                ],
                [
                    'title' => 'Monitor, Keyboard, dan Mouse',
                    'description' => 'Perangkat tampilan dan masukan yang melengkapi kebutuhan komputer.',
                    'items' => ['Monitor', 'Keyboard', 'Mouse', 'Speaker dan headset'],
                ],
                [
                    'title' => 'Perlengkapan dan Aksesori Komputer',
                    'description' => 'Berbagai perlengkapan pendukung agar perangkat komputer dapat digunakan dengan lengkap.',
                    'items' => ['Penyimpanan data (SSD, hard disk, flashdisk)', 'Printer dan scanner', 'Kabel, adaptor, dan charger', 'Tas laptop dan aksesori'],
                ],
            ],
        ],
        [
            'slug' => 'piranti-lunak',
            'group' => 'komputer-piranti-lunak',
            'image' => 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=500&auto=format&fit=crop&q',
            'title' => 'Perdagangan Besar Piranti Lunak',
            'short' => 'Penyediaan piranti lunak untuk kebutuhan perangkat dan aplikasi usaha.',
            'description' => [
                'Kegiatan ini mencakup perdagangan besar piranti lunak (software) untuk mendukung pekerjaan di perusahaan dan institusi.',
                'Hubungi kami untuk menanyakan jenis piranti lunak yang sesuai dengan kebutuhan usaha Anda.',
            ],
            'scope' => [
                [
                    'title' => 'Sistem Operasi dan Aplikasi Perkantoran',
                    'description' => 'Piranti lunak dasar untuk menjalankan perangkat dan mendukung pekerjaan sehari-hari.',
                    'items' => ['Sistem operasi', 'Aplikasi pengolah dokumen dan lembar kerja', 'Aplikasi presentasi dan surel', 'Lisensi untuk banyak perangkat'],
                ],
                [
                    'title' => 'Piranti Lunak Keamanan',
                    'description' => 'Piranti lunak untuk membantu menjaga perangkat dan data usaha.',
                    'items' => ['Antivirus dan anti-malware', 'Perlindungan jaringan', 'Pencadangan data (backup)'],
                ],
                [
                    'title' => 'Piranti Lunak Pendukung Usaha',
                    'description' => 'Aplikasi yang membantu proses kerja dan pengelolaan usaha.',
                    'items' => ['Aplikasi akuntansi dan keuangan', 'Aplikasi desain dan multimedia', 'Aplikasi pengelolaan usaha'],
                ],
            ],
        ],
        [
            'slug' => 'suku-cadang-elektronik',
            'group' => 'elektronik-telekomunikasi',
            'image' => 'https://images.unsplash.com/photo-1555664424-778a1e5e1b48?w=500&auto=format&fit=crop&q',
            'title' => 'Perdagangan Besar Suku Cadang Elektronik',
            'short' => 'Penyediaan suku cadang dan komponen elektronik dalam jumlah besar.',
            'description' => [
                'Kegiatan ini mencakup perdagangan besar suku cadang elektronik untuk kebutuhan perakitan, perbaikan, dan pengembangan perangkat.',
                'Hubungi kami untuk menanyakan komponen yang Anda butuhkan.',
            ],
            'scope' => [
                [
                    'title' => 'Komponen Elektronik',
                    'description' => 'Komponen untuk kebutuhan perakitan, perbaikan, dan pengembangan perangkat.',
                    'items' => ['Resistor, kapasitor, dan dioda', 'Transistor dan IC', 'Relay dan saklar', 'LED dan komponen penerangan'],
                ],
                [
                    'title' => 'Papan Sirkuit dan Modul',
                    'description' => 'Papan sirkuit dan modul untuk berbagai kebutuhan rangkaian elektronik.',
                    'items' => ['Papan sirkuit (PCB)', 'Modul mikrokontroler', 'Modul sensor', 'Modul catu daya'],
                ],
                [
                    'title' => 'Kabel dan Konektor',
                    'description' => 'Kabel dan konektor penghubung antarperangkat dan komponen.',
                    'items' => ['Kabel jumper dan kabel data', 'Konektor dan soket', 'Terminal dan header'],
                ],
            ],
        ],
        [
            'slug' => 'peralatan-telekomunikasi',
            'group' => 'elektronik-telekomunikasi',
            'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=800&q=75',
            'title' => 'Perdagangan Besar Peralatan Telekomunikasi',
            'short' => 'Penyediaan peralatan telekomunikasi untuk kebutuhan komunikasi usaha.',
            'description' => [
                'Kegiatan ini mencakup perdagangan besar peralatan telekomunikasi untuk mendukung komunikasi dan jaringan di perusahaan dan institusi.',
                'Hubungi kami untuk menanyakan perangkat yang sesuai dengan kebutuhan Anda.',
            ],
            'scope' => [
                [
                    'title' => 'Perangkat Jaringan',
                    'description' => 'Perangkat untuk membangun dan mengelola jaringan komunikasi usaha.',
                    'items' => ['Router dan access point', 'Switch jaringan', 'Modem'],
                ],
                [
                    'title' => 'Perangkat Komunikasi',
                    'description' => 'Perangkat yang mendukung komunikasi antarpegawai dan dengan pelanggan.',
                    'items' => ['Telepon dan perangkat suara', 'Ponsel dan perangkat seluler', 'Perangkat interkom'],
                ],
                [
                    'title' => 'Kabel dan Perlengkapan Pendukung',
                    'description' => 'Kabel dan perlengkapan pendukung pemasangan perangkat telekomunikasi.',
                    'items' => ['Kabel LAN dan serat optik', 'Konektor dan patch panel', 'Rak dan perlengkapan pemasangan'],
                ],
            ],
        ],
        [
            'slug' => 'peralatan-masak-dapur-elektronik-rumah-tangga',
            'group' => 'rumah-tangga-dapur',
            'image' => 'https://images.unsplash.com/photo-1657040899610-9fb97b135d4d?auto=format&fit=crop&w=800&q=75',
            'title' => 'Perdagangan Besar Peralatan Masak, Peralatan Dapur, dan Elektronik Rumah Tangga',
            'short' => 'Penyediaan peralatan masak, peralatan dapur, dan elektronik rumah tangga.',
            'description' => [
                'Kegiatan ini mencakup perdagangan besar peralatan masak, peralatan dapur, dan elektronik rumah tangga dalam jumlah besar.',
                'Hubungi kami untuk menanyakan ketersediaan barang dan jumlah yang Anda perlukan.',
            ],
            'scope' => [
                [
                    'title' => 'Peralatan Masak dan Dapur',
                    'description' => 'Peralatan untuk kebutuhan memasak dan pengolahan makanan.',
                    'items' => ['Panci, wajan, dan penggorengan', 'Pisau dan alat potong', 'Peralatan makan dan penyajian'],
                ],
                [
                    'title' => 'Elektronik Rumah Tangga',
                    'description' => 'Perangkat elektronik untuk kebutuhan rumah tangga sehari-hari.',
                    'items' => ['Penanak nasi dan oven listrik', 'Blender dan pengolah makanan', 'Kipas angin dan setrika'],
                ],
                [
                    'title' => 'Perlengkapan Pendukung Dapur',
                    'description' => 'Perlengkapan tambahan yang melengkapi kebutuhan dapur.',
                    'items' => ['Wadah dan tempat penyimpanan', 'Rak dan penata dapur', 'Alat bantu dapur'],
                ],
            ],
        ],
        [
            'slug' => 'perlengkapan-rumah-tangga-lainnya',
            'group' => 'rumah-tangga-dapur',
            'image' => 'https://images.unsplash.com/photo-1626806819282-2c1dc01a5e0c?w=500&auto=format&fit=crop&q',
            'title' => 'Perdagangan Besar Berbagai Barang dan Perlengkapan Rumah Tangga Lainnya',
            'short' => 'Penyediaan berbagai barang dan perlengkapan rumah tangga.',
            'description' => [
                'Kegiatan ini mencakup perdagangan besar berbagai barang dan perlengkapan rumah tangga lainnya di luar kategori yang sudah disebutkan.',
                'Hubungi kami untuk menanyakan barang yang Anda cari.',
            ],
            'scope' => [
                [
                    'title' => 'Perlengkapan Rumah Tangga Umum',
                    'description' => 'Barang-barang umum yang dibutuhkan untuk keperluan rumah tangga.',
                    'items' => ['Peralatan kebersihan', 'Perlengkapan laundry', 'Tempat penyimpanan'],
                ],
                [
                    'title' => 'Barang Kebutuhan Rumah Tangga',
                    'description' => 'Barang kebutuhan sehari-hari untuk menunjang kegiatan di rumah.',
                    'items' => ['Perlengkapan kamar mandi', 'Perlengkapan tidur dan linen', 'Perlengkapan makan harian'],
                ],
                [
                    'title' => 'Barang Rumah Tangga Lainnya',
                    'description' => 'Berbagai barang rumah tangga lain di luar kategori yang sudah disebutkan.',
                    'items' => ['Barang rumah tangga di luar kategori lain', 'Perlengkapan sesuai permintaan Anda'],
                ],
            ],
        ],
        [
            'slug' => 'barang-percetakan-dan-penerbitan',
            'group' => 'percetakan-fotografi-optik',
            'image' => 'https://images.unsplash.com/photo-1706895040634-62055892cbbb?auto=format&fit=crop&w=800&q=75',
            'title' => 'Perdagangan Besar Barang Percetakan dan Penerbitan Dalam Berbagai Bentuk',
            'short' => 'Penyediaan barang percetakan dan penerbitan dalam berbagai bentuk.',
            'description' => [
                'Kegiatan ini mencakup perdagangan besar barang percetakan dan penerbitan dalam berbagai bentuk untuk kebutuhan usaha dan institusi.',
                'Hubungi kami untuk menanyakan jenis barang dan jumlah yang Anda butuhkan.',
            ],
            'scope' => [
                [
                    'title' => 'Barang Cetakan',
                    'description' => 'Barang hasil percetakan untuk kebutuhan usaha dan institusi.',
                    'items' => ['Brosur dan katalog', 'Formulir dan kalender', 'Buku dan majalah'],
                ],
                [
                    'title' => 'Bahan dan Perlengkapan Percetakan',
                    'description' => 'Bahan dan perlengkapan yang dibutuhkan dalam proses percetakan.',
                    'items' => ['Kertas dan bahan cetak', 'Tinta dan toner', 'Perlengkapan finishing'],
                ],
                [
                    'title' => 'Barang Penerbitan dalam Berbagai Bentuk',
                    'description' => 'Barang penerbitan dalam berbagai bentuk untuk beragam kebutuhan.',
                    'items' => ['Buku dan terbitan berkala', 'Materi edukasi cetak', 'Terbitan dalam format lain'],
                ],
            ],
        ],
        [
            'slug' => 'alat-fotografi-dan-barang-optik',
            'group' => 'percetakan-fotografi-optik',
            'image' => 'https://images.unsplash.com/photo-1431068799455-80bae0caf685?w=500&auto=format&fit=crop&q',
            'title' => 'Perdagangan Besar Alat Fotografi dan Barang Optik',
            'short' => 'Penyediaan alat fotografi dan barang optik dalam jumlah besar.',
            'description' => [
                'Kegiatan ini mencakup perdagangan besar alat fotografi dan barang optik untuk kebutuhan usaha dan profesional.',
                'Hubungi kami untuk menanyakan perangkat yang Anda perlukan.',
            ],
            'scope' => [
                [
                    'title' => 'Kamera dan Perlengkapan Fotografi',
                    'description' => 'Kamera dan perlengkapan untuk kebutuhan pengambilan gambar.',
                    'items' => ['Kamera digital', 'Tripod dan penyangga', 'Perlengkapan pencahayaan', 'Kartu memori dan baterai'],
                ],
                [
                    'title' => 'Lensa dan Barang Optik',
                    'description' => 'Lensa dan barang optik untuk kebutuhan fotografi dan optik.',
                    'items' => ['Lensa kamera', 'Kacamata dan lensa kacamata', 'Binokular dan perangkat optik'],
                ],
                [
                    'title' => 'Aksesori Pendukung',
                    'description' => 'Aksesori yang melengkapi penggunaan alat fotografi dan barang optik.',
                    'items' => ['Tas kamera', 'Filter lensa dan pelindung', 'Perlengkapan pembersih lensa'],
                ],
            ],
        ],
        [
            'slug' => 'konsultasi-perancangan-iot',
            'group' => 'konsultasi-iot',
            'image' => null,
            'title' => 'Aktivitas Konsultasi dan Perancangan Internet of Things (IoT)',
            'short' => 'Pendampingan merancang sistem IoT yang menghubungkan perangkat, sensor, dan data.',
            'description' => [
                'Kami membantu bisnis yang ingin menghubungkan perangkat, sensor, dan data agar proses kerja lebih efisien, terpantau, dan terukur.',
                'Pendampingan dimulai dari memahami kebutuhan Anda, merancang sistem, hingga menentukan perangkat dan piranti lunak yang sesuai.',
            ],
            'scope' => [
                [
                    'title' => 'Konsultasi Kebutuhan Bisnis',
                    'description' => 'Memahami masalah dan tujuan bisnis Anda sebagai dasar merancang solusi IoT.',
                    'items' => ['Pemetaan masalah dan tujuan bisnis', 'Penentuan data yang perlu dipantau', 'Gambaran solusi awal'],
                ],
                [
                    'title' => 'Perancangan Sistem IoT',
                    'description' => 'Merancang sistem yang menghubungkan perangkat, sensor, dan data.',
                    'items' => ['Alur perangkat, sensor, dan data', 'Rancangan koneksi dan jaringan', 'Rancangan tampilan pemantauan'],
                ],
                [
                    'title' => 'Pemilihan Perangkat dan Piranti Lunak',
                    'description' => 'Menentukan perangkat dan piranti lunak yang sesuai dengan sistem yang dirancang.',
                    'items' => ['Rekomendasi sensor dan perangkat', 'Rekomendasi platform dan aplikasi', 'Penyesuaian dengan kebutuhan dan anggaran'],
                ],
            ],
            'steps' => $iotSteps,
        ],
    ],

    // Foto galeri awal (dipakai seeder). 'image' = link foto langsung (Unsplash atau hosting lain).
    // Foto di bawah ini masih sementara, ganti dengan foto asli perusahaan.
    // Urutan di sini = urutan awal; setelah itu urutan diatur dari CMS (Foto Galeri > Atur Urutan).
    'gallery_items' => [
        ['title' => 'Gedung kantor', 'image' => 'https://images.unsplash.com/photo-1462396240927-52058a6a84ec?auto=format&fit=crop&w=1200&q=75'],
        ['title' => 'Ruang Meeting', 'image' => 'https://images.unsplash.com/photo-1542744095-fcf48d80b0fd?auto=format&fit=crop&w=1200&q=75'],
        ['title' => 'Ruang Kerja', 'image' => 'https://images.unsplash.com/photo-1706689656095-168768dc20a5?auto=format&fit=crop&w=1200&q=75'],
        ['title' => 'Perangkat Komputer', 'image' => 'https://images.unsplash.com/photo-1762983870490-63e5ba07105b?auto=format&fit=crop&w=1200&q=75'],
        ['title' => 'peralatan telekomunikasi', 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=1200&q=75'],
        ['title' => 'Perlengkapan Rumah Tangga ', 'image' => 'https://images.unsplash.com/photo-1657040899610-9fb97b135d4d?auto=format&fit=crop&w=1200&q=75'],
        ['title' => 'Meeting', 'image' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=75'],
        ['title' => 'Diskusi', 'image' => 'https://images.unsplash.com/photo-1758691737543-09a1b2b715fa?auto=format&fit=crop&w=1200&q=75'],
        ['title' => 'Foto Kegiatan ', 'image' => 'https://images.unsplash.com/photo-1706895040634-62055892cbbb?auto=format&fit=crop&w=1200&q=75'],
    ],

    'iot_steps' => $iotSteps,
];
