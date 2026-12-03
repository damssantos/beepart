<?php

namespace App\Services;

use App\Models\EventSubmission;

class EventCatalog
{
    /**
     * Get all available events with full detail metadata.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'niliving-pottery-workshop' => [
                'id' => 'KEG-01',
                'slug' => 'niliving-pottery-workshop',
                'title' => 'NiLiving Pottery Workshop',
                'banner_title' => 'Pottery Painting & Making 3D Character',
                'banner_badge' => 'Workshop',
                'banner_gradient' => 'from-[#4A050A] via-[#680D14] to-[#2B0407]',
                'category' => 'Kreativitas',
                'category_full' => 'Kreativitas & Seni',
                'sub_tag' => 'Mbloc Design Week 2026',
                'price' => 'Rp 195.000',
                'price_unit' => '/ orang',
                'includes' => 'Termasuk seluruh material, peralatan, cup keramik & voucher TEMU Coffee.',
                'date' => 'Sabtu, 31 Okt 2026',
                'time' => '11.00 - 13.00 WIB',
                'location' => 'TEMU Mbloc',
                'location_full' => '174MU Mbloc, Jakarta Selatan',
                'organizer' => 'NiLiving',
                'organizer_role' => 'Instruktur Seni Keramik Profesional',
                'collaboration' => 'TEMU Coffee, mbloc, & Mbloc Design Week',
                'about' => 'NiLiving Pottery Workshop: Pottery Painting & Making 3D Character merupakan workshop kreatif bersama NiLiving di Mbloc Design Week. Peserta dapat menghias cup keramik sekaligus membuat karakter 3D dari clay untuk diletakkan di dalam cup. Workshop ini cocok bagi peserta yang ingin mencoba aktivitas seni dan kerajinan tangan serta menghasilkan karya personal.',
                'highlights' => [
                    [
                        'title' => 'Aktivitas',
                        'desc' => 'Painting cup dan membuat karakter 3D dari clay secara langsung.',
                        'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                        'icon_color' => 'text-[#991B1B]',
                        'icon' => 'paint',
                    ],
                    [
                        'title' => 'Peralatan',
                        'desc' => 'Semua peralatan & material disediakan lengkap selama sesi berlangsung.',
                        'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                        'icon_color' => 'text-[#B45309]',
                        'icon' => 'tools',
                    ],
                    [
                        'title' => 'Hasil Karya',
                        'desc' => 'Cup keramik dan karakter 3D personal buatan peserta siap bawa pulang.',
                        'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                        'icon_color' => 'text-[#5B0713]',
                        'icon' => 'award',
                    ],
                ],
                'activities_title' => 'Aktivitas Workshop',
                'activities' => [
                    [
                        'title' => 'Membuat Satu Karakter 3D dari Clay',
                        'desc' => 'Membentuk karakter 3D khusus dari clay untuk nantinya diletakkan di dalam cup keramik.',
                    ],
                    [
                        'title' => 'Melukis Cup & Karakter 3D',
                        'desc' => 'Melukis cup keramik yang sudah disediakan beserta karakter 3D yang telah Anda buat dengan berbagai warna pilihan.',
                    ],
                ],
                'benefits' => [
                    'Satu cup tanpa gagang berukuran sekitar 150-180 ml per orang.',
                    'Clay sebanyak 75 gram per orang.',
                    'Peralatan yang dibutuhkan selama sesi workshop.',
                    'Satu kali proses pembakaran untuk hasil karya.',
                    'Voucher TEMU diskon 10% dengan minimum transaksi Rp100.000, belum termasuk pajak dan biaya layanan.',
                ],
                'note' => '*Catatan: Hasil pembakaran membutuhkan waktu sekitar 4-7 minggu.',
                'whatsapp' => '+62 812-8722-3079',
                'contact_note' => 'Pendaftaran resmi langsung melalui official website NiLiving.',
                'doc_caption_1' => 'Contoh hasil karya cup keramik & karakter 3D peserta workshop NiLiving',
                'doc_title_2' => 'Dokumentasi Kegiatan',
                'doc_caption_2' => 'Sesi workshop kreatif pembuatan karakter 3D & painting cup bersama NiLiving',
            ],
            'sherlock-holmes-allegro-molto' => [
                'id' => 'KEG-02',
                'slug' => 'sherlock-holmes-allegro-molto',
                'title' => "Sherlock Holmes & The Ripper's Allegro Molto",
                'banner_title' => "Sherlock Holmes & The Ripper's Allegro Molto",
                'banner_badge' => 'Musical Play',
                'banner_gradient' => 'from-[#1C0F0C] via-[#2F1712] to-[#0A0504]',
                'category' => 'Hiburan',
                'category_full' => 'Teater & Musikal',
                'sub_tag' => 'Indonesian Musical 2027',
                'price' => 'Rp 95.000',
                'price_unit' => '/ tiket',
                'includes' => 'Termasuk akses tempat duduk sesuai kategori & e-program booklet pertunjukan.',
                'date' => '9 - 10 Jan 2027',
                'time' => '11.00, 15.00, atau 19.00 WIB',
                'location' => 'Artpreneur Theatre',
                'location_full' => 'Ciputra Artpreneur Theatre, Jakarta',
                'organizer' => 'Indonesian Musical',
                'organizer_role' => 'Kelompok Teater & Orkestra Musikal',
                'collaboration' => 'Ciputra Artpreneur & Nusantara Art Week',
                'about' => 'Sebuah pementasan musikal orkestra teater spektakuler yang memadukan misteri legendaris London Victorian dengan aransemen orkestra klasik kontemporer. Penonton akan diajak menyelami investigasi menegangkan Sherlock Holmes dalam balutan koreografi, tata panggung megah, dan vokal live memukau.',
                'highlights' => [
                    [
                        'title' => 'Pertunjukan',
                        'desc' => 'Teater musikal penuh drama dengan iringan musik orkestra secara langsung.',
                        'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                        'icon_color' => 'text-[#991B1B]',
                        'icon' => 'paint',
                    ],
                    [
                        'title' => 'Tata Panggung',
                        'desc' => 'Set panggung era Victorian autentik dengan pencahayaan sinematik.',
                        'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                        'icon_color' => 'text-[#B45309]',
                        'icon' => 'tools',
                    ],
                    [
                        'title' => 'Pengalaman',
                        'desc' => 'Sesi meet & greet terbatas bersama pemeran utama usai pertunjukan.',
                        'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                        'icon_color' => 'text-[#5B0713]',
                        'icon' => 'award',
                    ],
                ],
                'activities_title' => 'Rangkaian Pertunjukan',
                'activities' => [
                    [
                        'title' => 'Babak I: Misteri Kabut London',
                        'desc' => 'Pembukaan orkestra megah yang memperkenalkan teka-teki kasus terbaru di Baker Street.',
                    ],
                    [
                        'title' => 'Babak II: Allegro Molto & Klimaks Investigasi',
                        'desc' => 'Konfrontasi dramatis antara Sherlock Holmes dan dalang misterius dengan iringan tempo cepat.',
                    ],
                ],
                'benefits' => [
                    'Tiket masuk pertunjukan teater musikal berdurasi 120 menit.',
                    'E-Booklet eksklusif sinopsis & profil pemeran.',
                    'Akses area photobooth bertema Victorian London di lobi teater.',
                    'E-Sertifikat apresiasi seni untuk penonton pelajar/mahasiswa.',
                ],
                'note' => '*Catatan: Pintu teater dibuka 30 menit sebelum jadwal pertunjukan dimulai.',
                'whatsapp' => '+62 811-9023-4410',
                'contact_note' => 'Tiket resmi diterbitkan langsung melalui mitra BePart & Indonesian Musical.',
                'doc_caption_1' => 'Cuplikan tata panggung megah era Victorian pada pementasan perdana',
                'doc_title_2' => 'Dokumentasi Gladi Resik',
                'doc_caption_2' => 'Penampilan ansambel musikal & orkestra Indonesian Musical',
            ],
            'less-generation-more-design' => [
                'id' => 'KEG-03',
                'slug' => 'less-generation-more-design',
                'title' => 'Less Generation, More Design',
                'banner_title' => 'Less Generation, More Design',
                'banner_badge' => 'Talkshow',
                'banner_gradient' => 'from-[#B91C1C] via-[#E11D48] to-[#881337]',
                'category' => 'Edukasi',
                'category_full' => 'Edukasi & Desain',
                'sub_tag' => 'M Bloc Design Session',
                'price' => 'Gratis',
                'price_unit' => '/ peserta',
                'includes' => 'Gratis tiket masuk, sesi tanya jawab interaktif & e-sertifikat peserta.',
                'date' => 'Minggu, 1 Nov 2026',
                'time' => '10.00 - 12.00 WIB',
                'location' => 'M Bloc Space',
                'location_full' => 'M Bloc Space, Jakarta Selatan',
                'organizer' => 'Daur Rupa Collective',
                'organizer_role' => 'Komunitas Desainer Grafis & Produk',
                'collaboration' => 'M Bloc Space & BePart Creative Hub',
                'about' => 'Diskusi mendalam bersama praktisi desain terkemuka mengenai bagaimana mempertahankan orisinalitas, empati manusia, dan kedalaman konsep desain di tengah gempuran konten generatif serba cepat. Acara ini terbuka untuk mahasiswa, desainer junior hingga senior.',
                'highlights' => [
                    [
                        'title' => 'Diskusi Panel',
                        'desc' => 'Bincang santai dan studi kasus nyata bersama dua pembicara industri kreatif.',
                        'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                        'icon_color' => 'text-[#991B1B]',
                        'icon' => 'paint',
                    ],
                    [
                        'title' => 'Bedah Portofolio',
                        'desc' => 'Sesi review karya peserta terpilih langsung di atas panggung.',
                        'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                        'icon_color' => 'text-[#B45309]',
                        'icon' => 'tools',
                    ],
                    [
                        'title' => 'Networking',
                        'desc' => 'Kesempatan membangun koneksi dengan sesama desainer & studio kreatif.',
                        'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                        'icon_color' => 'text-[#5B0713]',
                        'icon' => 'award',
                    ],
                ],
                'activities_title' => 'Susunan Acara Talkshow',
                'activities' => [
                    [
                        'title' => 'Keynote Talk: Design Thinking in Modern Era',
                        'desc' => 'Pemaparan materi tentang proses riset visual dan validasi konsep sebelum eksekusi.',
                    ],
                    [
                        'title' => 'Sesi Q&A & Portfolio Clinic',
                        'desc' => 'Tanya jawab terbuka dan bedah karya desain milik peserta secara langsung.',
                    ],
                ],
                'benefits' => [
                    'Akses penuh mengikuti talkshow selama 2 jam.',
                    'E-Sertifikat keikutsertaan resmi dari BePart & Daur Rupa.',
                    'Materi presentasi PDF dari para narasumber.',
                    'Koneksi jaringan komunitas desain Jakarta.',
                ],
                'note' => '*Catatan: Kuota tempat duduk terbatas untuk 150 pendaftar pertama.',
                'whatsapp' => '+62 813-4401-2280',
                'contact_note' => 'Konfirmasi kehadiran dikirimkan otomatis ke email setelah mendaftar.',
                'doc_caption_1' => 'Suasana diskusi interaktif dan bedah karya bersama pembicara desain',
                'doc_title_2' => 'Dokumentasi Sesi Sebelumnya',
                'doc_caption_2' => 'Antusiasme peserta komunitas desain di Creative Hall M Bloc Space',
            ],
            'lomba-angklung-nasional' => [
                'id' => 'KEG-04',
                'slug' => 'lomba-angklung-nasional',
                'title' => 'Lomba Angklung Nasional',
                'banner_title' => 'Lomba Angklung Nasional',
                'banner_badge' => 'Kompetisi',
                'banner_gradient' => 'from-[#0369A1] via-[#0EA5E9] to-[#F59E0B]',
                'category' => 'Kompetisi',
                'category_full' => 'Kompetisi Seni & Budaya',
                'sub_tag' => 'Banten Culture Festival 2026',
                'price' => 'Gratis',
                'price_unit' => '/ tim',
                'includes' => 'Gratis biaya pendaftaran tim, piagam penghargaan & total hadiah puluhan juta.',
                'date' => 'Minggu, 22 Nov 2026',
                'time' => '08.00 - 17.00 WIB',
                'location' => 'Pusat Pemerintahan',
                'location_full' => 'Pusat Pemerintahan Kota Tangerang, Banten',
                'organizer' => 'Banten Culture Festival',
                'organizer_role' => 'Penyelenggara Festival Budaya Nusantara',
                'collaboration' => 'Dinas Kebudayaan & Pariwisata Tangerang',
                'about' => 'Ajang kompetisi musik tradisional angklung tingkat nasional yang mempertemukan tim pelajar, mahasiswa, dan komunitas seni dari berbagai daerah. Peserta akan menampilkan aransemen lagu daerah dan nasional dengan harmonisasi angklung yang kreatif.',
                'highlights' => [
                    [
                        'title' => 'Kompetisi Tim',
                        'desc' => 'Kategori Pelajar SMP/SMA dan Umum/Komunitas dengan juri maestro angklung.',
                        'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                        'icon_color' => 'text-[#991B1B]',
                        'icon' => 'paint',
                    ],
                    [
                        'title' => 'Panggung Utama',
                        'desc' => 'Tata suara akustik khusus untuk instrumen bambu di panggung terbuka.',
                        'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                        'icon_color' => 'text-[#B45309]',
                        'icon' => 'tools',
                    ],
                    [
                        'title' => 'Hadiah & Trofi',
                        'desc' => 'Piala bergilir, uang pembinaan total Rp 35 juta, dan sertifikat nasional.',
                        'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                        'icon_color' => 'text-[#5B0713]',
                        'icon' => 'award',
                    ],
                ],
                'activities_title' => 'Tahapan Lomba',
                'activities' => [
                    [
                        'title' => 'Pendaftaran & Technical Meeting (15 - 18 Okt 2026)',
                        'desc' => 'Pengumpulan berkas anggota tim serta pengundian nomor urut tampil.',
                    ],
                    [
                        'title' => 'Babak Final & Pengumuman Juara (22 Nov 2026)',
                        'desc' => 'Penampilan langsung di hadapan dewan juri dan penganugerahan pemenang.',
                    ],
                ],
                'benefits' => [
                    'Bebas biaya pendaftaran untuk seluruh peserta.',
                    'Sertifikat tingkat nasional bagi seluruh anggota tim & pembina.',
                    'Konsumsi makan siang bagi peserta di hari perlombaan.',
                    'Kesempatan tampil di acara puncak Banten Culture Night.',
                ],
                'note' => '*Catatan: Setiap tim beranggotakan minimal 15 orang dan maksimal 30 orang.',
                'whatsapp' => '+62 812-1199-8832',
                'contact_note' => 'Panduan teknis lomba (Juklak/Juknis) dikirim setelah pendaftaran tim.',
                'doc_caption_1' => 'Penampilan memukau tim peserta pada Lomba Angklung tahun sebelumnya',
                'doc_title_2' => 'Dokumentasi Panggung Budaya',
                'doc_caption_2' => 'Kemeriahan festival budaya dan bazar kuliner nusantara di Tangerang',
            ],
            'high-school-fest-2026' => [
                'id' => 'KEG-05',
                'slug' => 'high-school-fest-2026',
                'title' => 'High School Fest 2026',
                'banner_title' => 'High School Fest 2026: Pensi Akbar',
                'banner_badge' => 'Festival Musik',
                'banner_gradient' => 'from-[#0284C7] via-[#0EA5E9] to-[#EAB308]',
                'category' => 'Hiburan',
                'category_full' => 'Festival & Konser Musik',
                'sub_tag' => 'OSIS Ruang Seni',
                'price' => 'Rp 145.000',
                'price_unit' => '/ tiket',
                'includes' => 'Tiket masuk 1-Day Pass, akses zona kuliner, dan panggung utama.',
                'date' => '28 - 29 Nov 2026',
                'time' => '14.00 - 21.00 WIB',
                'location' => 'Stadion Madya GBK',
                'location_full' => 'Stadion Madya GBK, Jakarta Selatan',
                'organizer' => 'OSIS Ruang Seni',
                'organizer_role' => 'Panitia Festival Pelajar & Musik',
                'collaboration' => 'Gelora Bung Karno & Youth Music Network',
                'about' => 'Festival pensi akbar pelajar terbesar tahun ini yang menghadirkan deretan musisi papan atas tanah air, kompetisi band antar sekolah, art installation, serta puluhan tenant kuliner kreatif anak muda.',
                'highlights' => [
                    [
                        'title' => 'Line-up Spesial',
                        'desc' => 'Penampilan band indie dan musisi pop favorit anak muda Indonesia.',
                        'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                        'icon_color' => 'text-[#991B1B]',
                        'icon' => 'paint',
                    ],
                    [
                        'title' => 'Art & Bazaar',
                        'desc' => 'Lebih dari 40 booth makanan, minuman, dan brand lokal kreatif.',
                        'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                        'icon_color' => 'text-[#B45309]',
                        'icon' => 'tools',
                    ],
                    [
                        'title' => 'Spot Foto',
                        'desc' => 'Instalasi seni interaktif bertema retro-futuristik di seluruh area.',
                        'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                        'icon_color' => 'text-[#5B0713]',
                        'icon' => 'award',
                    ],
                ],
                'activities_title' => 'Agenda Festival',
                'activities' => [
                    [
                        'title' => 'Open Gate & Band Audition Showcase',
                        'desc' => 'Penampilan pembuka dari band pelajar terpilih dan pembukaan area bazar.',
                    ],
                    [
                        'title' => 'Main Stage Guest Star Performance',
                        'desc' => 'Konser puncak bersama bintang tamu utama hingga penutupan acara.',
                    ],
                ],
                'benefits' => [
                    'Gelang masuk (wristband) resmi High School Fest 2026.',
                    'Akses seluruh area panggung dan zona instalasi seni.',
                    'Voucher potongan belanja di tenant sponsor.',
                ],
                'note' => '*Catatan: Dilarang membawa makanan/minuman dari luar ke dalam area stadion.',
                'whatsapp' => '+62 815-7721-9034',
                'contact_note' => 'E-Ticket akan dikirimkan ke email dan dapat ditukar di loket penukaran.',
                'doc_caption_1' => 'Kemeriahan panggung utama High School Fest bersama ribuan penonton',
                'doc_title_2' => 'Dokumentasi Festival',
                'doc_caption_2' => 'Keseruan area bazar kreatif dan instalasi seni interaktif',
            ],
            'simbiosis-bisnis-2026' => [
                'id' => 'KEG-06',
                'slug' => 'simbiosis-bisnis-2026',
                'title' => 'Simbiosis Bisnis 2026',
                'banner_title' => 'Simbiosis Bisnis 2026',
                'banner_badge' => 'National Conference',
                'banner_gradient' => 'from-[#0F172A] via-[#1E293B] to-[#334155]',
                'category' => 'Edukasi',
                'category_full' => 'Konferensi & Bisnis',
                'sub_tag' => 'AV Karisma XXI',
                'price' => 'Rp 120.000',
                'price_unit' => '/ orang',
                'includes' => 'Tiket konferensi seharian penuh, coffee break, makan siang & e-sertifikat.',
                'date' => 'Rabu, 18 Nov 2026',
                'time' => '08.30 - 17.00 WIB',
                'location' => 'Ciputra Artpreneur',
                'location_full' => 'Ciputra Artpreneur, Jakarta Selatan',
                'organizer' => 'AV Karisma XXI',
                'organizer_role' => 'Penyelenggara Konferensi Bisnis & Inovasi',
                'collaboration' => 'Asosiasi Pengusaha Muda & Venture Capital',
                'about' => 'Konferensi bisnis nasional yang mempertemukan pendiri startup, eksekutif korporasi, dan mahasiswa untuk membahas kolaborasi strategis, ekspansi pasar digital, serta model bisnis berkelanjutan di tahun 2026.',
                'highlights' => [
                    [
                        'title' => 'Keynote Speaker',
                        'desc' => 'Insight langsung dari CEO startup unicorn dan praktisi ekonomi nasional.',
                        'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                        'icon_color' => 'text-[#991B1B]',
                        'icon' => 'paint',
                    ],
                    [
                        'title' => 'Business Matching',
                        'desc' => 'Sesi networking terstruktur untuk mempertemukan ide bisnis dan investor.',
                        'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                        'icon_color' => 'text-[#B45309]',
                        'icon' => 'tools',
                    ],
                    [
                        'title' => 'Sertifikasi',
                        'desc' => 'Sertifikat resmi konferensi yang dapat ditambahkan ke profil LinkedIn.',
                        'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                        'icon_color' => 'text-[#5B0713]',
                        'icon' => 'award',
                    ],
                ],
                'activities_title' => 'Sesi Konferensi',
                'activities' => [
                    [
                        'title' => 'Plenary Session: Future of Digital Economy',
                        'desc' => 'Diskusi panel bersama pemimpin industri mengenai tren investasi 2026.',
                    ],
                    [
                        'title' => 'Executive Networking & Pitching Corner',
                        'desc' => 'Sesi perkenalan bisnis, tanya jawab langsung, dan kolaborasi antar peserta.',
                    ],
                ],
                'benefits' => [
                    'Seminar kit eksklusif (notebook, pulpen, dan totebag konferensi).',
                    '1x Makan siang dan 2x Coffee break.',
                    'E-Sertifikat konferensi tingkat nasional.',
                    'Akses grup komunitas alumni Simbiosis Bisnis.',
                ],
                'note' => '*Catatan: Disarankan mengenakan pakaian smart casual atau batik.',
                'whatsapp' => '+62 812-3344-5566',
                'contact_note' => 'Tersedia harga khusus untuk pendaftaran grup/kampus minimal 5 orang.',
                'doc_caption_1' => 'Panggung diskusi panel bersama para pemimpin industri dan startup',
                'doc_title_2' => 'Dokumentasi Konferensi',
                'doc_caption_2' => 'Sesi business networking antara peserta dan pembicara di lounge',
            ],
            'one-day-to-remember-5' => [
                'id' => 'KEG-07',
                'slug' => 'one-day-to-remember-5',
                'title' => 'One Day To Remember (ODTR) 5',
                'banner_title' => 'One Day To Remember (ODTR) 5',
                'banner_badge' => 'Open Volunteer',
                'banner_gradient' => 'from-[#115E59] via-[#0D9488] to-[#0F766E]',
                'category' => 'Lingkungan',
                'category_full' => 'Aksi Lingkungan & Volunteer',
                'sub_tag' => 'Bumi Bersahabat',
                'price' => 'Rp 75.000',
                'price_unit' => '/ volunteer',
                'includes' => 'Termasuk bibit mangrove, perlengkapan tanam, konsumsi & e-sertifikat volunteer.',
                'date' => 'Sabtu, 31 Okt 2026',
                'time' => '12.30 - Selesai',
                'location' => 'TWA Angke Kapuk',
                'location_full' => 'Taman Wisata Alam Angke Kapuk, Jakarta Utara',
                'organizer' => 'Bumi Bersahabat',
                'organizer_role' => 'Komunitas Aksi Hijau & Pelestarian Alam',
                'collaboration' => 'Pengelola Hutan Mangrove Jakarta',
                'about' => 'Program aksi sosial lingkungan tahunan berupa penanaman bibit mangrove di kawasan pesisir Jakarta Utara. Kegiatan ini mengajak generasi muda untuk berkontribusi nyata mencegah abrasi pantai sekaligus belajar ekosistem pesisir.',
                'highlights' => [
                    [
                        'title' => 'Penanaman Mangrove',
                        'desc' => 'Menanam langsung 5 bibit mangrove per peserta didampingi petugas ahli.',
                        'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                        'icon_color' => 'text-[#991B1B]',
                        'icon' => 'paint',
                    ],
                    [
                        'title' => 'Perlengkapan',
                        'desc' => 'Sepatu boots khusus lumpur, sarung tangan, dan bibit sudah disediakan.',
                        'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                        'icon_color' => 'text-[#B45309]',
                        'icon' => 'tools',
                    ],
                    [
                        'title' => 'Sertifikat Aksi',
                        'desc' => 'Mendapatkan e-sertifikat jam kontribusi volunteer lingkungan resmi.',
                        'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                        'icon_color' => 'text-[#5B0713]',
                        'icon' => 'award',
                    ],
                ],
                'activities_title' => 'Aktivitas Volunteer',
                'activities' => [
                    [
                        'title' => 'Edukasi Ekosistem Pesisir & Briefing',
                        'desc' => 'Pengenalan jenis mangrove dan teknik penanaman yang benar agar tumbuh optimal.',
                    ],
                    [
                        'title' => 'Aksi Tanam Bersama & Refleksi',
                        'desc' => 'Turun langsung ke area pesisir untuk menanam bibit bersama kelompok volunteer.',
                    ],
                ],
                'benefits' => [
                    'Tiket masuk kawasan Taman Wisata Alam Angke Kapuk.',
                    '5 bibit mangrove siap tanam atas nama peserta.',
                    'Snack box, air mineral, dan makan siang.',
                    'E-Sertifikat resmi kontribusi volunteer lingkungan.',
                ],
                'note' => '*Catatan: Gunakan pakaian yang nyaman, menyerap keringat, dan bawa baju ganti.',
                'whatsapp' => '+62 817-8822-1190',
                'contact_note' => 'Titik kumpul di gerbang utama TWA Angke Kapuk pukul 12.15 WIB.',
                'doc_caption_1' => 'Semangat para relawan muda menanam bibit mangrove di kawasan pesisir',
                'doc_title_2' => 'Dokumentasi Aksi Hijau',
                'doc_caption_2' => 'Kebersamaan tim relawan Bumi Bersahabat pada edisi ODTR sebelumnya',
            ],
            'mat-pilates-painting' => [
                'id' => 'KEG-08',
                'slug' => 'mat-pilates-painting',
                'title' => 'Mat Pilates & Painting',
                'banner_title' => 'Mat Pilates & Painting',
                'banner_badge' => 'Wellness & Art',
                'banner_gradient' => 'from-[#065F46] via-[#059669] to-[#10B981]',
                'category' => 'Olahraga',
                'category_full' => 'Olahraga & Mindfulness',
                'sub_tag' => 'By Soulmate x Mindful',
                'price' => 'Rp 189.000',
                'price_unit' => '/ orang',
                'includes' => 'Termasuk sesi mat pilates 60 menit, kanvas, cat akrilik, & healthy drink.',
                'date' => 'Sabtu, 31 Okt 2026',
                'time' => '07.00 - Selesai',
                'location' => 'Light Atrium, BXc',
                'location_full' => 'Light Atrium, Bintaro Xchange Mall',
                'organizer' => 'Soulmate x Mindful',
                'organizer_role' => 'Komunitas Wellness & Seni Kreatif',
                'collaboration' => 'Bintaro Xchange & GreenJuice Co.',
                'about' => 'Kombinasi unik antara olahraga pagi yang menenangkan tubuh (Mat Pilates) dan sesi melukis di atas kanvas untuk menyegarkan pikiran. Dipandu oleh instruktur pilates bersertifikat dan mentor seni.',
                'highlights' => [
                    [
                        'title' => 'Sesi Pilates',
                        'desc' => 'Latihan postur, pernapasan, dan kekuatan inti untuk level pemula hingga mahir.',
                        'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                        'icon_color' => 'text-[#991B1B]',
                        'icon' => 'paint',
                    ],
                    [
                        'title' => 'Painting Kit',
                        'desc' => 'Kanvas ukuran 20x20cm, kuas, palet, dan cat warna lengkap disediakan.',
                        'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                        'icon_color' => 'text-[#B45309]',
                        'icon' => 'tools',
                    ],
                    [
                        'title' => 'Healthy Bar',
                        'desc' => 'Cold-pressed juice segar gratis setelah menyelesaikan sesi olahraga.',
                        'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                        'icon_color' => 'text-[#5B0713]',
                        'icon' => 'award',
                    ],
                ],
                'activities_title' => 'Jadwal Sesi',
                'activities' => [
                    [
                        'title' => 'Morning Mat Pilates Session (07.00 - 08.00 WIB)',
                        'desc' => 'Pemanasan dan latihan peregangan tubuh dipandu oleh instruktur profesional.',
                    ],
                    [
                        'title' => 'Mindful Canvas Painting (08.15 - 09.30 WIB)',
                        'desc' => 'Melukis bebas bertema alam sambil menikmati minuman sehat dan musik akustik.',
                    ],
                ],
                'benefits' => [
                    'Sesi Mat Pilates selama 60 menit bersama instruktur bersertifikat.',
                    'Satu set perlengkapan melukis lengkap (kanvas dibawa pulang).',
                    '1 botol minuman sehat cold-pressed juice & healthy snack.',
                    'Dokumentasi foto dan video profesional selama acara.',
                ],
                'note' => '*Catatan: Peserta harap membawa matras yoga/pilates pribadi.',
                'whatsapp' => '+62 813-9900-4321',
                'contact_note' => 'Dresscode: Pakaian olahraga nuansa pastel atau sage green.',
                'doc_caption_1' => 'Sesi pagi Mat Pilates di area terbuka Light Atrium yang sejuk',
                'doc_title_2' => 'Dokumentasi Sesi Melukis',
                'doc_caption_2' => 'Peserta mengekspresikan kreativitas di atas kanvas usai berolahraga',
            ],
            'donor-darah-give-blood' => [
                'id' => 'KEG-09',
                'slug' => 'donor-darah-give-blood',
                'title' => 'Donor Darah: Give Blood, Save Lives',
                'banner_title' => 'Donor Darah: Give Blood, Save Lives',
                'banner_badge' => 'Aksi Sosial',
                'banner_gradient' => 'from-[#991B1B] via-[#DC2626] to-[#B91C1C]',
                'category' => 'Sosial',
                'category_full' => 'Sosial & Kemanusiaan',
                'sub_tag' => 'PMI Peduli',
                'price' => 'Gratis',
                'price_unit' => '/ pendonor',
                'includes' => 'Gratis cek kesehatan dasar (tensi & HB), paket gizi PMI & sertifikat.',
                'date' => 'Jumat, 13 Nov 2026',
                'time' => '09.00 WIB - Selesai',
                'location' => 'Kelapa Gading Mall',
                'location_full' => 'Kelapa Gading Park Mall, Jakarta Utara',
                'organizer' => 'PMI Jakarta Utara',
                'organizer_role' => 'Palang Merah Indonesia',
                'collaboration' => 'Kelapa Gading Park Mall & BePart Care',
                'about' => 'Aksi kemanusiaan donor darah terbuka untuk umum guna membantu memenuhi ketersediaan stok darah bagi pasien yang membutuhkan di rumah sakit wilayah Jabodetabek. Satu tetes darah Anda sangat berarti bagi kehidupan sesama.',
                'highlights' => [
                    [
                        'title' => 'Cek Kesehatan',
                        'desc' => 'Pemeriksaan tekanan darah, kadar hemoglobin, dan golongan darah gratis.',
                        'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                        'icon_color' => 'text-[#991B1B]',
                        'icon' => 'paint',
                    ],
                    [
                        'title' => 'Tenaga Medis',
                        'desc' => 'Ditangani langsung oleh dokter dan perawat resmi Palang Merah Indonesia.',
                        'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                        'icon_color' => 'text-[#B45309]',
                        'icon' => 'tools',
                    ],
                    [
                        'title' => 'Paket Pemulihan',
                        'desc' => 'Susu, vitamin, dan makanan bergizi gratis bagi setiap pendonor yang lolos.',
                        'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                        'icon_color' => 'text-[#5B0713]',
                        'icon' => 'award',
                    ],
                ],
                'activities_title' => 'Alur Donor Darah',
                'activities' => [
                    [
                        'title' => 'Registrasi & Skrining Kesehatan',
                        'desc' => 'Mengisi formulir donor darah serta pengecekan tensi dan kadar Hb oleh tim medis.',
                    ],
                    [
                        'title' => 'Proses Pengambilan Darah & Istirahat',
                        'desc' => 'Proses donor berlangsung sekitar 10-15 menit dilanjutkan konsumsi paket pemulihan.',
                    ],
                ],
                'benefits' => [
                    'Pemeriksaan kesehatan gratis sebelum donor.',
                    'Paket makanan ringan, susu, dan suplemen penambah darah.',
                    'Kartu / riwayat donor resmi tercatat di aplikasi PMI.',
                    'Goodie bag apresiasi untuk 100 pendonor pertama.',
                ],
                'note' => '*Catatan: Minimal usia 17 tahun, berat badan min. 45 kg, dan cukup tidur malam sebelumnya.',
                'whatsapp' => '+62 811-2233-9900',
                'contact_note' => 'Membawa kartu identitas (KTP/SIM) saat registrasi di lokasi.',
                'doc_caption_1' => 'Tim medis PMI melayani pemeriksaan kesehatan peserta donor darah',
                'doc_title_2' => 'Dokumentasi Aksi Sosial',
                'doc_caption_2' => 'Partisipasi aktif anak muda dalam kegiatan donor darah rutin',
            ],
            'pottery-handbuild-art' => [
                'id' => 'KEG-10',
                'slug' => 'pottery-handbuild-art',
                'title' => 'Pottery Handbuild Art',
                'banner_title' => 'Pottery Handbuild Art',
                'banner_badge' => 'Studio Class',
                'banner_gradient' => 'from-[#78350F] via-[#92400E] to-[#451A03]',
                'category' => 'Kreativitas',
                'category_full' => 'Kreativitas & Kerajinan',
                'sub_tag' => 'Canvas Art Studio',
                'price' => 'Rp 210.000',
                'price_unit' => '/ orang',
                'includes' => 'Termasuk 500gr tanah liat stoneware, alat ukir, pembakaran & glasir bening.',
                'date' => 'Minggu, 25 Okt 2026',
                'time' => '13.00 - 16.00 WIB',
                'location' => 'Grandkemang',
                'location_full' => 'Grandkemang Hotel, Jakarta Selatan',
                'organizer' => 'Canvas Art Studio',
                'organizer_role' => 'Studio Seni Rupa & Keramik',
                'collaboration' => 'Grandkemang Jakarta',
                'about' => 'Kelas intensif membentuk gerabah keramik menggunakan teknik tangan (pinching, coiling, dan slab building) tanpa mesin putar. Cocok untuk pemula yang ingin membuat piring saji, vas bunga mini, atau wadah perhiasan estetik.',
                'highlights' => [
                    [
                        'title' => 'Teknik Handbuild',
                        'desc' => 'Belajar teknik dasar membentuk clay secara manual dengan hasil presisi.',
                        'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                        'icon_color' => 'text-[#991B1B]',
                        'icon' => 'paint',
                    ],
                    [
                        'title' => 'Bahan Premium',
                        'desc' => 'Menggunakan tanah liat stoneware food-grade yang aman untuk peralatan makan.',
                        'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                        'icon_color' => 'text-[#B45309]',
                        'icon' => 'tools',
                    ],
                    [
                        'title' => 'Kiln Firing',
                        'desc' => 'Sudah termasuk proses pembakaran suhu tinggi dan pelapisan glasir.',
                        'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                        'icon_color' => 'text-[#5B0713]',
                        'icon' => 'award',
                    ],
                ],
                'activities_title' => 'Tahapan Kelas',
                'activities' => [
                    [
                        'title' => 'Pengenalan Clay & Teknik Slab/Coil',
                        'desc' => 'Instruktur mendemonstrasikan cara mengolah tanah liat agar tidak mudah retak.',
                    ],
                    [
                        'title' => 'Pembentukan & Pewarnaan Underglaze',
                        'desc' => 'Membentuk 1-2 karya personal dan memberi warna dasar sesuai selera.',
                    ],
                ],
                'benefits' => [
                    '500 gram tanah liat stoneware berkualitas tinggi.',
                    'Peminjaman apron dan seluruh peralatan ukir keramik.',
                    'Proses bisque firing & clear glaze oleh tim studio.',
                    'Refreshment sore (teh/kopi & pastry).',
                ],
                'note' => '*Catatan: Karya yang sudah matang dapat diambil di studio atau dikirim via kurir.',
                'whatsapp' => '+62 812-8877-6655',
                'contact_note' => 'Maksimal 20 peserta per sesi agar pembimbingan lebih maksimal.',
                'doc_caption_1' => 'Proses membentuk piring dan cangkir dengan teknik handbuild oleh peserta',
                'doc_title_2' => 'Dokumentasi Studio',
                'doc_caption_2' => 'Hasil karya keramik yang telah melalui proses pembakaran dan glasir',
            ],
            'kompetisi-poster-nasional-2' => [
                'id' => 'KEG-11',
                'slug' => 'kompetisi-poster-nasional-2',
                'title' => 'Kompetisi Poster Nasional #2',
                'banner_title' => 'Kompetisi Poster Nasional #2',
                'banner_badge' => 'Desain Grafis',
                'banner_gradient' => 'from-[#6B21A8] via-[#7E22CE] to-[#4C1D95]',
                'category' => 'Kompetisi',
                'category_full' => 'Kompetisi Desain Visual',
                'sub_tag' => 'Kreartika Indonesia',
                'price' => 'Rp 40.000',
                'price_unit' => '/ karya',
                'includes' => 'Termasuk biaya penjurian, e-sertifikat peserta nasional & akses webinar desain.',
                'date' => '6 Sep - 15 Nov 2026',
                'time' => 'Pengumpulan Karya Online',
                'location' => 'Online',
                'location_full' => 'Daring / Seluruh Indonesia',
                'organizer' => 'Kreartika',
                'organizer_role' => 'Platform Kompetisi Kreatif Mahasiswa & Umum',
                'collaboration' => 'Asosiasi Desainer Komunikasi Visual',
                'about' => 'Kompetisi desain poster tingkat nasional edisi ke-2 bertema "Harmoni Teknologi & Budaya Nusantara". Terbuka bagi pelajar, mahasiswa, maupun desainer umum untuk menunjukkan kemampuan komunikasi visual terbaiknya.',
                'highlights' => [
                    [
                        'title' => 'Total Hadiah',
                        'desc' => 'Uang pembinaan jutaan rupiah, trofi eksklusif, dan merchandise.',
                        'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                        'icon_color' => 'text-[#991B1B]',
                        'icon' => 'paint',
                    ],
                    [
                        'title' => 'Juri Profesional',
                        'desc' => 'Dinilai oleh Creative Director dan dosen DKV ternama.',
                        'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                        'icon_color' => 'text-[#B45309]',
                        'icon' => 'tools',
                    ],
                    [
                        'title' => 'Pameran Virtual',
                        'desc' => '30 karya terbaik akan dipamerkan di galeri virtual Kreartika.',
                        'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                        'icon_color' => 'text-[#5B0713]',
                        'icon' => 'award',
                    ],
                ],
                'activities_title' => 'Linimasa Kompetisi',
                'activities' => [
                    [
                        'title' => 'Pendaftaran & Submit Karya (5 Sep - 2 Nov 2026)',
                        'desc' => 'Unggah file poster resolusi tinggi beserta deskripsi konsep karya.',
                    ],
                    [
                        'title' => 'Penjurian & Pengumuman Pemenang (15 Nov 2026)',
                        'desc' => 'Penilaian orisinalitas, estetika visual, dan kesesuaian tema oleh dewan juri.',
                    ],
                ],
                'benefits' => [
                    'E-Sertifikat peserta tingkat nasional untuk seluruh pengirim karya.',
                    'Gratis akses webinar "Visual Storytelling" bersama dewan juri.',
                    'Kesempatan publikasi karya di media partner nasional.',
                    'Hadiah uang tunai & sertifikat juara untuk Juara 1, 2, 3, dan Favorit.',
                ],
                'note' => '*Catatan: Karya harus asli buatan sendiri dan belum pernah menjuarai lomba serupa.',
                'whatsapp' => '+62 856-9011-2345',
                'contact_note' => 'Panduan ukuran poster (A3, 300 DPI) dikirimkan setelah pembayaran.',
                'doc_caption_1' => 'Contoh poster pemenang edisi pertama dengan konsep tipografi modern',
                'doc_title_2' => 'Galeri Pemenang',
                'doc_caption_2' => 'Pameran virtual karya finalis Kompetisi Poster Nasional Kreartika',
            ],
            'tmd-run-2026' => [
                'id' => 'KEG-12',
                'slug' => 'tmd-run-2026',
                'title' => 'TMD Run 2026',
                'banner_title' => 'TMD Run 2026: Bali Charity Marathon',
                'banner_badge' => 'Fun Run 5K & 10K',
                'banner_gradient' => 'from-[#831843] via-[#BE185D] to-[#9D174D]',
                'category' => 'Olahraga',
                'category_full' => 'Olahraga & Lari',
                'sub_tag' => 'Lari ID Bali',
                'price' => 'Rp 175.000',
                'price_unit' => '/ pelari',
                'includes' => 'Termasuk Race Pack (Jersey eksklusif, BIB number, medali finisher & refreshment).',
                'date' => 'Minggu, 20 Des 2026',
                'time' => '05.30 - 10.00 WITA',
                'location' => 'Lapangan Niti Mandala',
                'location_full' => 'Lapangan Niti Mandala Renon, Denpasar, Bali',
                'organizer' => 'Lari ID',
                'organizer_role' => 'Komunitas Lari & Penyelenggara Event Olahraga',
                'collaboration' => 'Pemerintah Kota Denpasar & Bali Runners',
                'about' => 'Ajang lari pagi akhir tahun di jantung kota Denpasar dengan pilihan kategori 5K Fun Run dan 10K Race. Selain berolahraga bersama ribuan pelari, sebagian hasil pendaftaran akan didonasikan untuk program pendidikan anak di Bali.',
                'highlights' => [
                    [
                        'title' => 'Rute Steril',
                        'desc' => 'Jalur lari datar dan nyaman mengelilingi kawasan ikonik Renon, Denpasar.',
                        'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                        'icon_color' => 'text-[#991B1B]',
                        'icon' => 'paint',
                    ],
                    [
                        'title' => 'Race Pack',
                        'desc' => 'Jersey dry-fit resmi, nomor dada (BIB), dan tas serut eksklusif.',
                        'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                        'icon_color' => 'text-[#B45309]',
                        'icon' => 'tools',
                    ],
                    [
                        'title' => 'Medali Finisher',
                        'desc' => 'Seluruh pelari yang mencapai garis finis berhak mendapatkan medali logam.',
                        'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                        'icon_color' => 'text-[#5B0713]',
                        'icon' => 'award',
                    ],
                ],
                'activities_title' => 'Jadwal Lomba',
                'activities' => [
                    [
                        'title' => 'Flag Off 10K & 5K (05.45 - 06.00 WITA)',
                        'desc' => 'Pemanasan massal dilanjutkan pelepasan pelari kategori 10K dan 5K.',
                    ],
                    [
                        'title' => 'Finisher Celebration & Doorprize',
                        'desc' => 'Pembagian medali, hiburan musik panggung, dan pengundian doorprize utama.',
                    ],
                ],
                'benefits' => [
                    'Jersey lari resmi bahan breathable dry-fit.',
                    'Medali finisher untuk semua kategori yang selesai sebelum cut-off time.',
                    'Water station & pos buah segar di sepanjang rute.',
                    'Asuransi perlindungan peserta selama acara berlangsung.',
                ],
                'note' => '*Catatan: Pengambilan Race Pack (RPC) dilakukan H-2 hingga H-1 di area Renon.',
                'whatsapp' => '+62 819-3600-8877',
                'contact_note' => 'Tersedia kategori 5K (Rp 175.000) dan 10K (Rp 245.000).',
                'doc_caption_1' => 'Ribuan pelari memadati garis start TMD Run di Lapangan Niti Mandala',
                'doc_title_2' => 'Dokumentasi Finisher',
                'doc_caption_2' => 'Senyum bangga para pelari bersama medali finisher TMD Run',
            ],
        ];
    }

    /**
     * Build a structured event array from a database submission merged with optional template metadata.
     *
     * @param  array<string, mixed>|null  $template
     * @return array<string, mixed>
     */
    private static function formatFromSubmission(EventSubmission $submission, ?array $template = null): array
    {
        $numericPrice = (int) preg_replace('/[^0-9]/', '', $submission->price);

        $base = $template ?? [
            'id' => 'KEG-SUB-'.$submission->id,
            'banner_badge' => $submission->category,
            'banner_gradient' => 'from-[#5B0713] via-[#750E1B] to-[#3B040B]',
            'category_full' => $submission->category,
            'sub_tag' => 'Terverifikasi Admin BePart',
            'price_unit' => '/ orang',
            'includes' => 'Kegiatan terverifikasi oleh tim admin BePart.',
            'organizer_role' => 'Penyelenggara Resmi',
            'collaboration' => 'BePart Community Partner',
            'highlights' => [
                [
                    'title' => 'Aktivitas Utama',
                    'desc' => 'Sesi utama diselenggarakan langsung oleh '.$submission->organizer.'.',
                    'bg' => 'bg-[#FFF5F6] border-[#FCE7E9]',
                    'icon_color' => 'text-[#991B1B]',
                    'icon' => 'paint',
                ],
                [
                    'title' => 'Lokasi Acara',
                    'desc' => 'Bertempat di '.$submission->location.'.',
                    'bg' => 'bg-[#FDFBF0] border-[#F5EED2]',
                    'icon_color' => 'text-[#B45309]',
                    'icon' => 'tools',
                ],
                [
                    'title' => 'Pengalaman',
                    'desc' => 'Terbuka untuk membangun koneksi dan pengalaman baru.',
                    'bg' => 'bg-[#FBF5F3] border-[#F0E1DD]',
                    'icon_color' => 'text-[#5B0713]',
                    'icon' => 'award',
                ],
            ],
            'activities_title' => 'Rangkaian Kegiatan',
            'activities' => [
                [
                    'title' => 'Registrasi & Pembukaan',
                    'desc' => 'Peserta melakukan registrasi ulang di lokasi '.$submission->location.'.',
                ],
                [
                    'title' => 'Sesi Utama '.$submission->title,
                    'desc' => $submission->description,
                ],
            ],
            'benefits' => [
                'Akses penuh mengikuti rangkaian acara '.$submission->title.'.',
                'Kesempatan memperluas jejaring komunitas bersama '.$submission->organizer.'.',
                'Informasi & konfirmasi resmi melalui BePart.',
            ],
            'note' => '*Catatan: Hubungi penyelenggara untuk informasi teknis lebih lanjut.',
            'contact_note' => 'Kontak resmi penyelenggara: '.$submission->contact,
            'doc_caption_1' => 'Publikasi resmi '.$submission->title.' di BePart',
            'doc_title_2' => 'Dokumentasi Penyelenggara',
            'doc_caption_2' => 'Diselenggarakan oleh '.$submission->organizer,
        ];

        $base['slug'] = $submission->slug;
        $base['title'] = $submission->title;
        $base['banner_title'] = $template['banner_title'] ?? $submission->title;
        $base['category'] = $submission->category;
        $base['price'] = $submission->price;
        $base['price_numeric'] = $numericPrice;
        $base['date'] = $submission->event_date;
        $base['time'] = $submission->event_time;
        $base['location'] = $template['location'] ?? $submission->location;
        $base['location_full'] = $submission->location;
        $base['organizer'] = $submission->organizer;
        $base['about'] = $submission->description;
        $base['whatsapp'] = $submission->contact;
        $base['thumbnail'] = self::resolveThumbnail($submission->thumbnail);

        return $base;
    }

    /**
     * Resolve a thumbnail path or URL to a public asset URL.
     */
    private static function resolveThumbnail(?string $thumbnail): ?string
    {
        if (empty($thumbnail)) {
            return null;
        }

        if (str_starts_with($thumbnail, 'http://') || str_starts_with($thumbnail, 'https://')) {
            return $thumbnail;
        }

        return asset($thumbnail);
    }

    /**
     * Get all approved events from the database for the listing page.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function forListing(): array
    {
        $templates = self::all();

        return EventSubmission::query()
            ->where('type', 'event')
            ->where('status', 'approved')
            ->orderByDesc('id')
            ->get()
            ->map(function (EventSubmission $submission) use ($templates): array {
                return self::formatFromSubmission($submission, $templates[$submission->slug] ?? null);
            })
            ->all();
    }

    /**
     * Find an event by its slug from approved database records.
     *
     * @return array<string, mixed>|null
     */
    public static function findBySlug(string $slug): ?array
    {
        $submission = EventSubmission::query()
            ->where('slug', $slug)
            ->where('type', 'event')
            ->where('status', 'approved')
            ->first();

        if ($submission === null) {
            return null;
        }

        $templates = self::all();

        return self::formatFromSubmission($submission, $templates[$slug] ?? null);
    }

    /**
     * Get related events excluding the current slug.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function related(string $excludeSlug, int $limit = 4): array
    {
        $items = array_filter(self::forListing(), function (array $item) use ($excludeSlug): bool {
            return $item['slug'] !== $excludeSlug;
        });

        return array_slice(array_values($items), 0, $limit);
    }
}
