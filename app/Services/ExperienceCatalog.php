<?php

namespace App\Services;

use App\Models\EventSubmission;

class ExperienceCatalog
{
    /**
     * Get all available volunteer/committee experiences.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function all(): array
    {
        return [
            'cerita-nada-festival-vol-3' => [
                'id' => 'BEP-EXP-01',
                'slug' => 'cerita-nada-festival-vol-3',
                'title' => 'Cerita Nada Festival Vol.3',
                'breadcrumb_title' => 'Volunteer & Crew: Cerita Nada Festival Vol.3',
                'subtitle' => 'Program pengalaman langsung di balik layar festival musik dan seni untuk mahasiswa serta talenta muda yang ingin mengasah skill operasional event.',
                'banner_title' => 'CERITA NADA',
                'banner_subtitle' => 'Festival Konser Musik',
                'banner_gradient' => 'from-[#450A0A] via-[#78180E] to-[#1F0404]',
                'badge_left' => 'Volunteer & Crew',
                'badge_right' => 'Kreasi Nusantara Live',
                'organizer' => 'Kreasi Nusantara Live & BePart Community',
                'organizer_short' => 'Volunteering.id',
                'compensation_label' => 'Sertifikat + Uang Saku',
                'compensation_badge' => 'Unpaid',
                'compensation_type' => 'unpaid',
                'fee_title' => 'GRATIS',
                'fee_desc' => 'Tidak dipungut biaya pendaftaran. Peserta terpilih mendapatkan sertifikat + kontribusi pengalaman nyata.',
                'status_badge' => 'Pendaftaran Dibuka • 4 Divisi',
                'date' => '28 November 2026',
                'time' => '09.00 - 22.00 WIB',
                'location' => 'Tuban Sport Center, Tuban',
                'location_full' => 'Jl. Sunan Kalijaga, Tuban Sport Center, Tuban',
                'quota' => '16 Volunteer',
                'deadline' => 'Batas Daftar: 20 November 2026',
                'announcement' => 'Pengumuman seleksi: 23 November 2026',
                'about' => 'Program Volunteer & Crew Cerita Nada Festival Vol.3 membuka kesempatan bagi mahasiswa dan talenta kreatif untuk terlibat langsung dalam pengelolaan festival musik berskala nasional. Kamu akan bekerja berdampingan dengan tim produksi profesional mulai dari persiapan hari-H hingga penutupan acara.',
                'divisions' => [
                    [
                        'name' => 'Liaison Officer (LO)',
                        'quota' => 'Sisa 2 kuota',
                        'desc' => 'Mendampingi artis, pembicara, dan tamu VIP mulai dari kedatangan, ruang tunggu, hingga jadwal naik panggung.',
                        'shift' => 'Shift: 08.00 - 17.00 WIB',
                        'icon' => 'user',
                    ],
                    [
                        'name' => 'Stage & Produksi',
                        'quota' => 'Sisa 3 kuota',
                        'desc' => 'Mengatur alur pergantian penampil, kelengkapan properti panggung, dan koordinasi teknis bersama stage manager.',
                        'shift' => 'Shift: 13.00 - 22.00 WIB',
                        'icon' => 'stage',
                    ],
                    [
                        'name' => 'Dokumentasi & Media',
                        'quota' => 'Sisa 4 kuota',
                        'desc' => 'Mengabadikan momen panggung, konten reels harian, serta wawancara singkat bersama pengunjung festival.',
                        'shift' => 'Wajib bawa kamera / HP',
                        'icon' => 'camera',
                    ],
                    [
                        'name' => 'Registrasi & Ticketing',
                        'quota' => 'Sisa 3 kuota',
                        'desc' => 'Melakukan pemindaian tiket QR pengunjung, penukaran gelang masuk, serta membantu informasi arah di gate utama.',
                        'shift' => 'Shift: 09.00 - 18.00 WIB',
                        'icon' => 'ticket',
                    ],
                ],
                'requirements' => [
                    'Usia 18 - 26 tahun (terbuka untuk mahasiswa aktif, fresh graduate, maupun umum).',
                    'Bersedia bertugas penuh selama hari acara (28 November 2026) di Tuban Sport Center.',
                    'Wajib mengikuti sesi Technical Meeting & Briefing Divisi secara daring pada 24 November 2026.',
                    'Memiliki kemampuan komunikasi yang baik, sigap bekerja dalam tim, dan kondisi fisik prima.',
                    'Melampirkan CV singkat (PDF maks. 2 MB) dan tautan portofolio khusus untuk divisi Dokumentasi & Media.',
                ],
                'benefits' => [
                    'E-Sertifikat Pengalaman Resmi & Surat Keterangan Volunteer.',
                    'Konsumsi 2x sehari, air mineral, serta seragam resmi kru festival.',
                    'Akses area festival di luar jam shift dan jejaring bersama praktisi industri kreatif.',
                ],
                'whatsapp' => '+62 812-7890-4560',
                'contact_note' => 'Butuh info seputar divisi atau jadwal shift? Hubungi koordinator volunteer sebelum 20 November 2026.',
            ],
            'turuntangan-jakarta' => [
                'id' => 'BEP-EXP-02',
                'slug' => 'turuntangan-jakarta',
                'title' => 'TurunTangan Jakarta',
                'breadcrumb_title' => 'Recruitment Koordinator: TurunTangan Jakarta',
                'subtitle' => 'Bergabung menjadi penggerak sosial dan koordinator proyek kerelawanan anak muda di wilayah DKI Jakarta.',
                'banner_title' => 'RECRUITMENT KOORDINATOR',
                'banner_subtitle' => 'TurunTangan Jakarta 2026-2027',
                'banner_gradient' => 'from-[#B91C1C] via-[#EA580C] to-[#F59E0B]',
                'badge_left' => 'Koordinator',
                'badge_right' => 'TurunTangan Jakarta',
                'organizer' => 'TurunTangan Jakarta',
                'organizer_short' => 'TurunTangan Jakarta',
                'compensation_label' => 'Fee + E-Sertifikat',
                'compensation_badge' => 'Paid',
                'compensation_type' => 'paid',
                'fee_title' => 'GRATIS',
                'fee_desc' => 'Gratis pendaftaran. Koordinator terpilih mendapatkan insentif program, sertifikat, dan mentoring kepemimpinan.',
                'status_badge' => 'Pendaftaran Dibuka • 2 Divisi',
                'date' => '12 - 18 Oktober 2026',
                'time' => 'Fleksibel (Hybrid)',
                'location' => 'Jakarta',
                'location_full' => 'Sekretariat TurunTangan, Jakarta Selatan',
                'quota' => '10 Koordinator',
                'deadline' => 'Batas Daftar: 18 Oktober 2026',
                'announcement' => 'Wawancara & pengumuman: 21 Oktober 2026',
                'about' => 'TurunTangan Jakarta membuka rekrutmen Koordinator Umum untuk memimpin berbagai gerakan sosial, edukasi literasi, dan aksi lingkungan bersama ratusan relawan muda di DKI Jakarta selama periode kepengurusan 2026-2027.',
                'divisions' => [
                    [
                        'name' => 'Koordinator Umum',
                        'quota' => 'Sisa 3 kuota',
                        'desc' => 'Mengorkestrasi jalannya program kerja bulanan, memimpin rapat koordinasi relawan, dan menjaga relasi mitra.',
                        'shift' => 'Hybrid (Weekend aktif)',
                        'icon' => 'user',
                    ],
                    [
                        'name' => 'Koordinator Program Sosial',
                        'quota' => 'Sisa 4 kuota',
                        'desc' => 'Merancang konsep kegiatan pengabdian masyarakat, penggalangan donasi, dan edukasi anak.',
                        'shift' => 'Hybrid (Sabtu / Minggu)',
                        'icon' => 'stage',
                    ],
                ],
                'requirements' => [
                    'Berdomisili di Jabodetabek dan berusia 19 - 27 tahun.',
                    'Memiliki pengalaman berorganisasi atau menjadi panitia kegiatan sosial minimal 1 kali.',
                    'Berkomitmen aktif selama periode kepengurusan 6 bulan.',
                    'Memiliki jiwa kepemimpinan, inisiatif tinggi, dan mampu mengelola tim.',
                ],
                'benefits' => [
                    'E-Sertifikat Kepemimpinan & Surat Rekomendasi resmi.',
                    'Uang transportasi / insentif operasional setiap proyek.',
                    'Akses pelatihan kepemimpinan bersama tokoh penggerak sosial.',
                ],
                'whatsapp' => '+62 813-8899-1122',
                'contact_note' => 'Pertanyaan seputar alur seleksi wawancara dapat menghubungi admin TurunTangan.',
            ],
            'event-crew-prasasti-selaras' => [
                'id' => 'BEP-EXP-03',
                'slug' => 'event-crew-prasasti-selaras',
                'title' => 'Event Crew & Volunteer',
                'breadcrumb_title' => 'Event Crew & Volunteer - Prasasti Selaras',
                'subtitle' => 'Kesempatan menjadi bagian dari tim inti operasional berbagai pameran, konser, dan acara korporat di Jabodetabek.',
                'banner_title' => 'Prasasti',
                'banner_subtitle' => 'truly serve you',
                'banner_gradient' => 'from-[#1E3A8A] via-[#3B82F6] to-[#1D4ED8]',
                'badge_left' => 'Event Crew',
                'badge_right' => 'Prasasti Selaras',
                'organizer' => 'Prasasti Selaras',
                'organizer_short' => 'Prasasti Selaras',
                'compensation_label' => 'Sertifikat + Konsumsi',
                'compensation_badge' => 'Unpaid',
                'compensation_type' => 'unpaid',
                'fee_title' => 'GRATIS',
                'fee_desc' => 'Tidak ada biaya pendaftaran. Cocok untuk menambah jam terbang event organizer profesional.',
                'status_badge' => 'Pendaftaran Dibuka • 4 Divisi',
                'date' => 'Project / Event Based',
                'time' => 'Sesuai Jadwal Event',
                'location' => 'Jabodetabek',
                'location_full' => 'Jakarta, Bogor, Depok, Tangerang, Bekasi',
                'quota' => '25 Crew',
                'deadline' => 'Rekrutmen Terbuka Sepanjang Bulan',
                'announcement' => 'Panggilan briefing dikirim H-5 setiap proyek',
                'about' => 'Prasasti Selaras mengajak generasi muda yang energik dan cekatan untuk bergabung dalam talent pool Event Crew & Volunteer. Kamu berkesempatan menangani berbagai acara mulai dari corporate gathering, seminar nasional, hingga festival komunitas.',
                'divisions' => [
                    [
                        'name' => 'Event Crew',
                        'quota' => 'Sisa 8 kuota',
                        'desc' => 'Membantu kelancaran teknis lapangan, persiapan venue, serta koordinasi kebutuhan pengisi acara.',
                        'shift' => 'Full Day Shift',
                        'icon' => 'stage',
                    ],
                    [
                        'name' => 'Registration / Usher',
                        'quota' => 'Sisa 6 kuota',
                        'desc' => 'Menyambut tamu undangan, melakukan check-in peserta, dan mengarahkan tamu ke area acara.',
                        'shift' => 'Morning / Afternoon Shift',
                        'icon' => 'ticket',
                    ],
                    [
                        'name' => 'Runner',
                        'quota' => 'Sisa 6 kuota',
                        'desc' => 'Memastikan distribusi logistik, perlengkapan, dan komunikasi cepat antar divisi di lapangan.',
                        'shift' => 'Full Day Shift',
                        'icon' => 'user',
                    ],
                    [
                        'name' => 'Liaison Officer (LO)',
                        'quota' => 'Sisa 5 kuota',
                        'desc' => 'Mendampingi VIP, pembicara, atau klien selama acara berlangsung.',
                        'shift' => 'Sesuai rundown acara',
                        'icon' => 'camera',
                    ],
                ],
                'requirements' => [
                    'Usia 18 - 25 tahun, berdomisili di area Jabodetabek.',
                    'Berpenampilan rapi, ramah, dan komunikatif.',
                    'Mampu bekerja di bawah tekanan dan cepat beradaptasi dengan situasi lapangan.',
                    'Bersedia bekerja di akhir pekan (Sabtu / Minggu) sesuai jadwal proyek.',
                ],
                'benefits' => [
                    'Sertifikat pengalaman kerja event resmi dari Prasasti Selaras.',
                    'Konsumsi lengkap selama bertugas di lapangan.',
                    'Prioritas dipanggil untuk proyek event berbayar berikutnya.',
                ],
                'whatsapp' => '+62 815-4433-2211',
                'contact_note' => 'Cantumkan jadwal ketersediaan waktu kamu pada formulir pendaftaran.',
            ],
            'volunteer-crew-jakarta-x-beauty-2026' => [
                'id' => 'BEP-EXP-04',
                'slug' => 'volunteer-crew-jakarta-x-beauty-2026',
                'title' => 'Volunteer Crew Jakarta X Beauty 2026',
                'breadcrumb_title' => 'Volunteer Crew Jakarta X Beauty 2026',
                'subtitle' => 'Jadilah bagian dari festival kecantikan terbesar di Asia Tenggara bersama Female Daily Network di JICC Jakarta.',
                'banner_title' => 'Calling All Volunteers',
                'banner_subtitle' => 'Jakarta X Beauty 2026',
                'banner_gradient' => 'from-[#6B21A8] via-[#9333EA] to-[#C084FC]',
                'badge_left' => 'Volunteer Crew',
                'badge_right' => 'Female Daily Network',
                'organizer' => 'Female Daily Network',
                'organizer_short' => 'Female Daily Network',
                'compensation_label' => 'Fee + E-Sertifikat + Goodie Bag',
                'compensation_badge' => 'Paid',
                'compensation_type' => 'paid',
                'fee_title' => 'GRATIS',
                'fee_desc' => 'Gratis pendaftaran. Mendapatkan honor harian, konsumsi, seragam, dan e-sertifikat resmi.',
                'status_badge' => 'Pendaftaran Dibuka • 4 Divisi',
                'date' => '3 - 6 Desember 2026',
                'time' => '09.00 - 21.00 WIB (2 Shift)',
                'location' => 'JICC, Jakarta',
                'location_full' => 'Jakarta International Convention Center (JICC), Senayan',
                'quota' => '40 Volunteer',
                'deadline' => 'Batas Daftar: 20 November 2026',
                'announcement' => 'Pengumuman seleksi: 25 November 2026',
                'about' => 'Jakarta X Beauty 2026 kembali hadir dengan ratusan brand kecantikan lokal dan internasional. Female Daily Network mengundang para beauty enthusiast dan mahasiswa untuk merasakan pengalaman mengelola pameran berskala raksasa.',
                'divisions' => [
                    [
                        'name' => 'Sponsorship & Partnership',
                        'quota' => 'Sisa 4 kuota',
                        'desc' => 'Berkoordinasi dengan pihak sponsor dan memastikan seluruh aktivasi booth berjalan sesuai kesepakatan.',
                        'shift' => 'Shift: 09.00 - 18.00 WIB',
                        'icon' => 'user',
                    ],
                    [
                        'name' => 'Ticketing & Redemption',
                        'quota' => 'Sisa 8 kuota',
                        'desc' => 'Mengelola antrean pintu masuk, validasi tiket pengunjung, serta penukaran goodie bag.',
                        'shift' => 'Shift: 09.00 - 18.00 WIB',
                        'icon' => 'ticket',
                    ],
                    [
                        'name' => 'Marketing & Crowd',
                        'quota' => 'Sisa 6 kuota',
                        'desc' => 'Membantu pengarahan arus pengunjung di area pameran dan aktivasi media sosial acara.',
                        'shift' => 'Shift: 12.00 - 21.00 WIB',
                        'icon' => 'camera',
                    ],
                    [
                        'name' => 'Stage & VIP Guest',
                        'quota' => 'Sisa 4 kuota',
                        'desc' => 'Mendampingi influencer, beauty creator, dan narasumber talkshow di area panggung utama.',
                        'shift' => 'Shift: 10.00 - 19.00 WIB',
                        'icon' => 'stage',
                    ],
                ],
                'requirements' => [
                    'Mahasiswa aktif atau fresh graduate berusia 18 - 25 tahun.',
                    'Tertarik pada industri kecantikan, media, atau event management.',
                    'Bersedia bertugas penuh selama 4 hari berturut-turut (3 - 6 Desember 2026).',
                    'Energik, ramah, dan mampu menghadapi keramaian pengunjung dengan sabar.',
                ],
                'benefits' => [
                    'Honorarium / Fee harian untuk setiap hari bertugas.',
                    'T-shirt resmi Volunteer Jakarta X Beauty 2026 & ID Card.',
                    'Makan siang / malam selama jam bertugas serta E-Sertifikat.',
                    'Beauty Goodie Bag eksklusif dari Female Daily.',
                ],
                'whatsapp' => '+62 811-8800-7766',
                'contact_note' => 'Seleksi tahap akhir dilakukan melalui wawancara singkat secara online.',
            ],
            'pestasic-2027' => [
                'id' => 'BEP-EXP-05',
                'slug' => 'pestasic-2027',
                'title' => 'PESTASIC 2027',
                'breadcrumb_title' => 'Volunteer & Panitia PESTASIC 2027',
                'subtitle' => 'Ajang festival musik dan kuliner terbesar di Cirebon membuka peluang bagi anak muda untuk terjun langsung menjadi panitia inti.',
                'banner_title' => 'pestasic',
                'banner_subtitle' => 'CIREBON',
                'banner_gradient' => 'from-[#0284C7] via-[#0EA5E9] to-[#0369A1]',
                'badge_left' => 'Panitia Event',
                'badge_right' => 'Pestasic Cirebon',
                'organizer' => 'Pestasic Creative',
                'organizer_short' => 'Pestasic',
                'compensation_label' => 'Fee + Sertifikat & Konsumsi',
                'compensation_badge' => 'Paid',
                'compensation_type' => 'paid',
                'fee_title' => 'GRATIS',
                'fee_desc' => 'Tidak dipungut biaya. Panitia terpilih mendapat honorarium, sertifikat, konsumsi, dan seragam.',
                'status_badge' => 'Pendaftaran Dibuka • 4 Divisi',
                'date' => '12 Desember 2026',
                'time' => '10.00 - 23.00 WIB',
                'location' => 'Stadion Bima, Cirebon',
                'location_full' => 'Area Stadion Bima, Kota Cirebon, Jawa Barat',
                'quota' => '30 Panitia',
                'deadline' => 'Registrasi: 22 - 31 Oktober 2026',
                'announcement' => 'Briefing perdana: 15 November 2026',
                'about' => 'PESTASIC hadir memeriahkan Cirebon dengan konser musik lintas genre, bazar kuliner UMKM, dan ruang ekspresi pemuda. Kami membutuhkan panitia lapangan yang solid untuk memastikan keamanan, kenyamanan penonton, serta dokumentasi acara berjalan lancar.',
                'divisions' => [
                    [
                        'name' => 'Dokumentasi & Sosmed',
                        'quota' => 'Sisa 4 kuota',
                        'desc' => 'Memproduksi konten foto, video live report, dan update story Instagram selama festival berlangsung.',
                        'shift' => 'Shift: 13.00 - 23.00 WIB',
                        'icon' => 'camera',
                    ],
                    [
                        'name' => 'Ticketing & Usher',
                        'quota' => 'Sisa 8 kuota',
                        'desc' => 'Melayani penukaran tiket online ke gelang wristband dan pengecekan akses masuk area konser.',
                        'shift' => 'Shift: 11.00 - 21.00 WIB',
                        'icon' => 'ticket',
                    ],
                    [
                        'name' => 'Crowd Control',
                        'quota' => 'Sisa 10 kuota',
                        'desc' => 'Menjaga ketertiban antrean pengunjung, area FOH, serta jalur evakuasi bersama tim keamanan.',
                        'shift' => 'Shift: 14.00 - 23.00 WIB',
                        'icon' => 'stage',
                    ],
                    [
                        'name' => 'Liaison Officer (LO)',
                        'quota' => 'Sisa 4 kuota',
                        'desc' => 'Mendampingi band tamu, manajemen artis, dan tamu VIP di area backstage.',
                        'shift' => 'Sesuai jadwal artis',
                        'icon' => 'user',
                    ],
                ],
                'requirements' => [
                    'Berdomisili di Cirebon, Indramayu, Majalengka, Kuningan (Ciayumajakuning).',
                    'Usia minimal 18 tahun dan maksimal 26 tahun.',
                    'Mampu bekerja sama dalam tim besar dan tahan bekerja di luar ruangan.',
                    'Mengikuti seluruh rangkaian technical meeting sebelum hari pelaksanaan.',
                ],
                'benefits' => [
                    'Insentif / Fee panitia sesuai posisi divisi.',
                    'Konsumsi lengkap (makan siang, makan malam, dan snack).',
                    'Kaos panitia resmi PESTASIC & E-Sertifikat.',
                ],
                'whatsapp' => '+62 812-2334-9988',
                'contact_note' => 'Pendaftaran ditutup sewaktu-waktu apabila kuota seluruh divisi telah terpenuhi.',
            ],
            'anthems-of-our-youth' => [
                'id' => 'BEP-EXP-06',
                'slug' => 'anthems-of-our-youth',
                'title' => 'ANTHEMS OF OUR YOUTH',
                'breadcrumb_title' => 'Volunteer: ANTHEMS OF OUR YOUTH',
                'subtitle' => 'Gigs musik indie & pop punk Halloween Edition di Tangerang Selatan membuka rekrutmen kru lapangan yang sigap.',
                'banner_title' => 'ANTHEMS OF OUR YOUTH',
                'banner_subtitle' => 'Halloween Edition',
                'banner_gradient' => 'from-[#18181B] via-[#3F3F46] to-[#991B1B]',
                'badge_left' => 'Gigs Crew',
                'badge_right' => 'Diselestial.Gomiles',
                'organizer' => 'Diselestial.Gomiles',
                'organizer_short' => 'Diselestial.Gomiles',
                'compensation_label' => 'Sertifikat & Konsumsi',
                'compensation_badge' => 'Unpaid',
                'compensation_type' => 'unpaid',
                'fee_title' => 'GRATIS',
                'fee_desc' => 'Gratis pendaftaran. Dapatkan pengalaman langsung mengelola gigs musik komunitas.',
                'status_badge' => 'Segera Ditutup • 4 Divisi',
                'date' => '31 Oktober 2026',
                'time' => '15.00 - 23.00 WIB',
                'location' => 'Kopi Solusinya, Pamulang',
                'location_full' => 'Kopi Solusinya Space, Pamulang, Tangerang Selatan',
                'quota' => '14 Crew',
                'deadline' => 'Batas Daftar: 27 Oktober 2026',
                'announcement' => 'Technical meeting: 29 Oktober 2026',
                'about' => 'Anthems of Our Youth: Halloween Edition adalah malam perayaan musik pop punk, emo, dan indie rock lokal. Kami membutuhkan kru yang bersemangat di bidang musik untuk menjaga kelancaran acara dari soundcheck hingga akhir.',
                'divisions' => [
                    [
                        'name' => 'Registrasi & Ticketing',
                        'quota' => 'Sisa 3 kuota',
                        'desc' => 'Menyambut penonton, memverifikasi tiket masuk, dan membagikan gelang acara.',
                        'shift' => 'Shift: 15.00 - 21.00 WIB',
                        'icon' => 'ticket',
                    ],
                    [
                        'name' => 'Logistik & Keamanan',
                        'quota' => 'Sisa 4 kuota',
                        'desc' => 'Mengatur tata letak perlengkapan venue serta menjaga ketertiban area panggung.',
                        'shift' => 'Shift: 14.00 - 23.00 WIB',
                        'icon' => 'stage',
                    ],
                    [
                        'name' => 'Liaison Officer (LO)',
                        'quota' => 'Sisa 3 kuota',
                        'desc' => 'Mengurus kebutuhan band penampil saat soundcheck hingga selesai tampil.',
                        'shift' => 'Shift: 14.00 - 23.00 WIB',
                        'icon' => 'user',
                    ],
                    [
                        'name' => 'Konsumsi & Runner',
                        'quota' => 'Sisa 4 kuota',
                        'desc' => 'Menyiapkan distribusi konsumsi untuk band, kru, dan pengisi acara.',
                        'shift' => 'Shift: 15.00 - 22.00 WIB',
                        'icon' => 'camera',
                    ],
                ],
                'requirements' => [
                    'Berdomisili di Tangerang Selatan, Depok, atau Jakarta Selatan.',
                    'Menyukai skena musik lokal / gigs komunitas.',
                    'Bertanggung jawab, tepat waktu, dan komunikatif.',
                ],
                'benefits' => [
                    'E-Sertifikat kepanitiaan resmi.',
                    'Makan malam & minuman kopi gratis.',
                    'Gratis menonton seluruh band penampil saat di luar jam tugas.',
                ],
                'whatsapp' => '+62 857-1122-3344',
                'contact_note' => 'Dresscode kru saat hari-H: Kaos hitam / nuansa gelap.',
            ],
            'jogja-cultural-wellness-festival-2026' => [
                'id' => 'BEP-EXP-07',
                'slug' => 'jogja-cultural-wellness-festival-2026',
                'title' => 'Jogja Cultural Wellness Festival 2026',
                'breadcrumb_title' => 'Volunteer: Jogja Cultural Wellness Festival 2026',
                'subtitle' => 'Festival kebugaran, seni budaya, dan mindfulness di Yogyakarta mengajak mahasiswa berkolaborasi sebagai volunteer.',
                'banner_title' => 'JOGJA FESTIVAL CREW',
                'banner_subtitle' => 'Cultural Wellness Festival 2026',
                'banner_gradient' => 'from-[#1E293B] via-[#334155] to-[#0F172A]',
                'badge_left' => 'Volunteer',
                'badge_right' => 'Jogja Wellness',
                'organizer' => 'Jogja Cultural Wellness Festival',
                'organizer_short' => 'Jogja Cultural Wellness',
                'compensation_label' => 'Konsumsi, Akses, Sertifikat',
                'compensation_badge' => 'Unpaid',
                'compensation_type' => 'unpaid',
                'fee_title' => 'GRATIS',
                'fee_desc' => 'Gratis pendaftaran. Dapatkan akses kelas wellness dan sertifikat resmi.',
                'status_badge' => 'Pendaftaran Dibuka • 4 Divisi',
                'date' => '6 - 8 November 2026',
                'time' => '07.00 - 17.00 WIB',
                'location' => 'Loman Park Hotel, Yogyakarta',
                'location_full' => 'Loman Park Hotel, Sleman, Yogyakarta',
                'quota' => '24 Volunteer',
                'deadline' => 'Batas Daftar: 30 Oktober 2026',
                'announcement' => 'Briefing relawan: 3 November 2026',
                'about' => 'Jogja Cultural Wellness Festival menggabungkan praktik yoga, meditasi, jamu tradisional, dan seni pertunjukan Jawa. Kami mencari mahasiswa dan relawan yang hangat serta ramah untuk mendampingi peserta domestik maupun mancanegara.',
                'divisions' => [
                    [
                        'name' => 'Liaison Officer (LO)',
                        'quota' => 'Sisa 6 kuota',
                        'desc' => 'Mendampingi instruktur yoga, pembicara internasional, dan tamu undangan.',
                        'shift' => 'Shift: 07.00 - 15.00 WIB',
                        'icon' => 'user',
                    ],
                    [
                        'name' => 'Dokumentasi',
                        'quota' => 'Sisa 4 kuota',
                        'desc' => 'Mendokumentasikan suasana tenang dan estetik dari setiap kelas wellness.',
                        'shift' => 'Shift: 07.00 - 16.00 WIB',
                        'icon' => 'camera',
                    ],
                    [
                        'name' => 'Tenant & Bazaar',
                        'quota' => 'Sisa 6 kuota',
                        'desc' => 'Membantu koordinasi UMKM produk kesehatan, kuliner organik, dan kerajinan.',
                        'shift' => 'Shift: 08.00 - 17.00 WIB',
                        'icon' => 'stage',
                    ],
                    [
                        'name' => 'Registrasi & Usher',
                        'quota' => 'Sisa 8 kuota',
                        'desc' => 'Mengecek pendaftaran peserta kelas dan mengarahkan ke ruang sesi masing-masing.',
                        'shift' => 'Shift: 06.30 - 14.30 WIB',
                        'icon' => 'ticket',
                    ],
                ],
                'requirements' => [
                    'Berdomisili di D.I. Yogyakarta dan sekitarnya.',
                    'Mampu berkomunikasi dengan bahasa Indonesia yang santun (bahasa Inggris menjadi nilai plus).',
                    'Bersedia hadir minimal 2 dari 3 hari pelaksanaan festival.',
                ],
                'benefits' => [
                    'E-Sertifikat Volunteer tingkat nasional.',
                    'Makan siang sehat & jamu tradisional gratis selama bertugas.',
                    'Akses mengikuti kelas yoga / mindfulness pilihan di luar jam shift.',
                ],
                'whatsapp' => '+62 818-0411-2233',
                'contact_note' => 'Tersedia sertifikat fisik bagi peserta yang hadir penuh 3 hari.',
            ],
            'volunteer-gsi-youth-fest-2026' => [
                'id' => 'BEP-EXP-08',
                'slug' => 'volunteer-gsi-youth-fest-2026',
                'title' => 'Volunteer GSI Youth Fest 2026',
                'breadcrumb_title' => 'Volunteer GSI Youth Fest 2026',
                'subtitle' => 'Bergabung bersama Gerakan Satu Indonesia dalam festival kepemudaan dan inspirasi terbesar di Kota Solo.',
                'banner_title' => 'GSI YOUTH FEST',
                'banner_subtitle' => 'MEMBANGUN NEGERI',
                'banner_gradient' => 'from-[#0284C7] via-[#38BDF8] to-[#EAB308]',
                'badge_left' => 'Youth Volunteer',
                'badge_right' => 'Gerakan Satu Indonesia',
                'organizer' => 'Gerakan Satu Indonesia',
                'organizer_short' => 'Gerakan Satu Indonesia',
                'compensation_label' => 'Uang Saku + E-Sertifikat',
                'compensation_badge' => 'Paid',
                'compensation_type' => 'paid',
                'fee_title' => 'GRATIS',
                'fee_desc' => 'Gratis pendaftaran. Mendapatkan uang saku, konsumsi, dan sertifikat nasional.',
                'status_badge' => 'Pendaftaran Dibuka • 2 Divisi',
                'date' => '8 November 2026',
                'time' => '07.00 - 17.00 WIB',
                'location' => 'GOR Manahan, Solo',
                'location_full' => 'GOR Manahan, Surakarta, Jawa Tengah',
                'quota' => '20 Volunteer',
                'deadline' => 'Batas Daftar: 1 November 2026',
                'announcement' => 'Pengumuman seleksi: 4 November 2026',
                'about' => 'GSI Youth Fest 2026 menghadirkan seminar kepemimpinan, pameran inovasi pemuda, dan konser inspirasi di GOR Manahan Solo. Kami mengajak mahasiswa Soloraya untuk bergabung sebagai panitia pelaksana.',
                'divisions' => [
                    [
                        'name' => 'Crew Event',
                        'quota' => 'Sisa 12 kuota',
                        'desc' => 'Mengelola alur acara seminar, registrasi ribuan peserta, serta dukungan teknis panggung.',
                        'shift' => 'Shift: 07.00 - 17.00 WIB',
                        'icon' => 'stage',
                    ],
                    [
                        'name' => 'Dokumentasi',
                        'quota' => 'Sisa 8 kuota',
                        'desc' => 'Meliput seluruh rangkaian acara dan wawancara singkat bersama pembicara inspiratif.',
                        'shift' => 'Shift: 07.00 - 17.00 WIB',
                        'icon' => 'camera',
                    ],
                ],
                'requirements' => [
                    'Mahasiswa atau pelajar SMA/SMK sederajat di wilayah Solo Raya.',
                    'Antusias dalam kegiatan kepemudaan dan pengembangan diri.',
                    'Mampu bekerja sama dengan baik dan penuh tanggung jawab.',
                ],
                'benefits' => [
                    'Uang saku harian & E-Sertifikat resmi.',
                    'Makan siang, snack, dan ID Card panitia.',
                    'Networking langsung bersama pembicara nasional.',
                ],
                'whatsapp' => '+62 812-2600-9911',
                'contact_note' => 'Wajib mengikuti briefing lapangan H-1 di GOR Manahan.',
            ],
            'open-volunteer-special-mega-damkar' => [
                'id' => 'BEP-EXP-09',
                'slug' => 'open-volunteer-special-mega-damkar',
                'title' => 'Open Volunteer Special Mega Damkar',
                'breadcrumb_title' => 'Open Volunteer Special Mega Damkar',
                'subtitle' => 'Pengalaman edukasi & aksi sosial bersama petugas pemadam kebakaran di Jakarta Timur untuk umum dan mahasiswa.',
                'banner_title' => 'MEGA DAMKAR VOLUNTEER',
                'banner_subtitle' => 'Tersisa 15 Kuota',
                'banner_gradient' => 'from-[#0F766E] via-[#0EA5E9] to-[#F59E0B]',
                'badge_left' => 'Social Volunteer',
                'badge_right' => 'Bramanthea Focus',
                'organizer' => 'Bramanthea Focus',
                'organizer_short' => 'Bramanthea Focus',
                'compensation_label' => 'E-Sertifikat + Makan Siang',
                'compensation_badge' => 'Contribution Fee',
                'compensation_type' => 'contribution',
                'fee_title' => 'CONTRIBUTION FEE',
                'fee_desc' => 'Kontribusi program Rp 50.000 untuk perlengkapan keselamatan, makan siang, donasi & sertifikat.',
                'status_badge' => 'Tersisa 15 Kuota • 4 Divisi',
                'date' => '25 Oktober 2026',
                'time' => '07.30 - 15.00 WIB',
                'location' => 'SUDIN Damkar Jakarta Timur',
                'location_full' => 'Kantor Sudin Penanggulangan Kebakaran Jakarta Timur',
                'quota' => '15 Kuota Tersisa',
                'deadline' => 'Batas Daftar: 22 Oktober 2026',
                'announcement' => 'Grup koordinasi dibuka 23 Oktober 2026',
                'about' => 'Program spesial relawan edukasi keselamatan dan simulasi tanggap darurat bersama tim Damkar Jakarta Timur. Relawan akan membantu mendampingi peserta anak-anak dan masyarakat selama simulasi berlangsung.',
                'divisions' => [
                    [
                        'name' => 'Event Crew',
                        'quota' => 'Sisa 4 kuota',
                        'desc' => 'Membantu penyiapan area simulasi edukasi dan koordinasi jadwal antar pos.',
                        'shift' => 'Shift: 07.30 - 15.00 WIB',
                        'icon' => 'stage',
                    ],
                    [
                        'name' => 'Registrasi & Liaison Officer',
                        'quota' => 'Sisa 4 kuota',
                        'desc' => 'Mengatur registrasi peserta umum dan mendampingi kelompok anak-anak.',
                        'shift' => 'Shift: 07.30 - 15.00 WIB',
                        'icon' => 'user',
                    ],
                    [
                        'name' => 'Konsumsi & Logistik',
                        'quota' => 'Sisa 4 kuota',
                        'desc' => 'Memastikan ketersediaan air minum, snack, dan alat peraga di setiap pos.',
                        'shift' => 'Shift: 07.30 - 15.00 WIB',
                        'icon' => 'ticket',
                    ],
                    [
                        'name' => 'Keamanan & Dokumentasi',
                        'quota' => 'Sisa 3 kuota',
                        'desc' => 'Menjaga ketertiban area latihan serta mendokumentasikan keseruan acara.',
                        'shift' => 'Shift: 07.30 - 15.00 WIB',
                        'icon' => 'camera',
                    ],
                ],
                'requirements' => [
                    'Berusia 17 - 28 tahun dan dalam kondisi kesehatan fisik yang baik.',
                    'Menyukai aktivitas sosial, edukasi anak, dan kegiatan luar ruangan.',
                    'Mengikuti arahan keselamatan dari instruktur Damkar selama acara.',
                ],
                'benefits' => [
                    'E-Sertifikat Relawan & Pengalaman Simulasi Damkar Langsung.',
                    'Makan siang, air mineral, dan kaos kegiatan.',
                    'Dokumentasi foto profesional bersama tim Damkar.',
                ],
                'whatsapp' => '+62 813-5566-7788',
                'contact_note' => 'Gunakan sepatu olahraga tertutup dan pakaian yang nyaman.',
            ],
        ];
    }

    /**
     * Find an experience by slug from approved database records.
     *
     * @return array<string, mixed>|null
     */
    public static function findBySlug(string $slug): ?array
    {
        $submission = EventSubmission::query()
            ->where('slug', $slug)
            ->where('type', 'volunteer')
            ->where('status', 'approved')
            ->first();

        if ($submission === null) {
            return null;
        }

        $templates = self::all();
        $template = $templates[$slug] ?? null;

        $compLower = strtolower($submission->price);
        $compType = str_contains($compLower, 'paid') && ! str_contains($compLower, 'unpaid')
            ? 'paid'
            : (str_contains($compLower, 'contribution') ? 'contribution' : 'unpaid');

        $base = $template ?? [
            'id' => 'BEP-EXP-SUB-'.$submission->id,
            'breadcrumb_title' => 'Volunteer & Crew: '.$submission->title,
            'subtitle' => $submission->description,
            'banner_title' => strtoupper($submission->title),
            'banner_subtitle' => $submission->organizer,
            'banner_gradient' => 'from-[#5B0713] via-[#750E1B] to-[#3B040B]',
            'badge_left' => 'Volunteer & Crew',
            'badge_right' => $submission->organizer,
            'compensation_label' => $submission->price,
            'compensation_badge' => $compType === 'paid' ? 'Paid' : ($compType === 'contribution' ? 'Contribution Fee' : 'Unpaid'),
            'compensation_type' => $compType,
            'fee_title' => 'GRATIS',
            'fee_desc' => 'Tidak dipungut biaya pendaftaran. Pengajuan telah diverifikasi Admin BePart.',
            'status_badge' => 'Pendaftaran Dibuka • 2 Divisi',
            'quota' => '20 Volunteer',
            'deadline' => 'Rekrutmen Terbuka',
            'announcement' => 'Konfirmasi via kontak penyelenggara',
            'divisions' => [
                [
                    'name' => 'Event Crew & Operasional',
                    'quota' => 'Sisa 10 kuota',
                    'desc' => 'Membantu kelancaran operasional lapangan dan koordinasi teknis acara.',
                    'shift' => 'Shift: '.$submission->event_time,
                    'icon' => 'stage',
                ],
                [
                    'name' => 'Liaison Officer & Registrasi',
                    'quota' => 'Sisa 10 kuota',
                    'desc' => 'Mendampingi tamu, pembicara, serta membantu alur registrasi peserta.',
                    'shift' => 'Shift: '.$submission->event_time,
                    'icon' => 'user',
                ],
            ],
            'requirements' => [
                'Usia minimal 18 tahun (terbuka untuk mahasiswa dan umum).',
                'Bersedia hadir pada tanggal '.$submission->event_date.' di '.$submission->location.'.',
                'Komunikatif, bertanggung jawab, dan mampu bekerja dalam tim.',
            ],
            'benefits' => [
                'E-Sertifikat resmi pengalaman kepanitiaan / volunteer.',
                'Kompensasi / benefit: '.$submission->price.'.',
                'Menambah portofolio dan jejaring bersama '.$submission->organizer.'.',
            ],
            'contact_note' => 'Hubungi penyelenggara di '.$submission->contact.' untuk informasi lebih lanjut.',
        ];

        $base['slug'] = $submission->slug;
        $base['title'] = $submission->title;
        $base['organizer'] = $submission->organizer;
        $base['organizer_short'] = $submission->organizer;
        $base['date'] = $submission->event_date;
        $base['time'] = $submission->event_time;
        $base['location'] = $template['location'] ?? $submission->location;
        $base['location_full'] = $submission->location;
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
     * Get all approved experiences from the database for listings.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function forListing(): array
    {
        $templates = self::all();

        return EventSubmission::query()
            ->where('type', 'volunteer')
            ->where('status', 'approved')
            ->orderByDesc('id')
            ->get()
            ->map(function (EventSubmission $submission) use ($templates): array {
                return self::findBySlug($submission->slug) ?? ($templates[$submission->slug] ?? [
                    'slug' => $submission->slug,
                    'title' => $submission->title,
                    'organizer_short' => $submission->organizer,
                    'date' => $submission->event_date,
                    'location' => $submission->location,
                    'banner_title' => $submission->title,
                    'banner_subtitle' => $submission->organizer,
                    'banner_gradient' => 'from-[#5B0713] via-[#750E1B] to-[#3B040B]',
                    'compensation_type' => 'unpaid',
                    'compensation_badge' => $submission->price,
                    'divisions' => [],
                    'thumbnail' => self::resolveThumbnail($submission->thumbnail),
                ]);
            })
            ->all();
    }

    /**
     * Get related experiences excluding the current slug.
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
