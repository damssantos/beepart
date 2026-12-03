<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tentang Kami - BePart</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        bepart: {
                            50: '#FDF2F3',
                            100: '#FCE7E9',
                            200: '#F9D1D5',
                            300: '#F3A3AC',
                            400: '#E86E7C',
                            500: '#D53D4E',
                            600: '#B82234',
                            700: '#941424',
                            800: '#750E1B',
                            900: '#580813',
                            950: '#40030A',
                        },
                        maroon: {
                            primary: '#5B0713',
                            hover: '#46040D',
                            card: '#52020A',
                            text: '#550714',
                            footer: '#4A0108',
                        }
                    },
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        serif: ['"Playfair Display"', 'ui-serif', 'Georgia', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #1f2937;
            background-color: #FFFFFF;
        }
        .font-serif-title {
            font-family: 'Playfair Display', Georgia, serif;
        }
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #d4a3aa;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #941424;
        }
    </style>
</head>
<body class="bg-white text-gray-800 antialiased selection:bg-[#5B0713] selection:text-white">

    <!-- Top Navigation Bar -->
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="/" class="flex items-center gap-2 group py-1">
                <img src="{{ asset('images/logo.png') }}" alt="BePart" class="h-11 sm:h-12 md:h-14 w-auto object-contain transition-transform group-hover:scale-105">
            </a>

            <!-- Center Navigation Capsule -->
            <nav class="hidden md:flex items-center bg-[#FAFAFA] border border-gray-200/90 rounded-full p-1 shadow-xs">
                <a href="/" class="px-4 py-2 rounded-full text-xs lg:text-sm font-medium text-gray-600 hover:text-gray-900 transition">Beranda</a>
                <a href="/cari-kegiatan" class="px-4 py-2 rounded-full text-xs lg:text-sm font-medium text-gray-600 hover:text-gray-900 transition">Cari Kegiatan</a>
                <a href="/cari-pengalaman" class="px-4 py-2 rounded-full text-xs lg:text-sm font-medium text-gray-600 hover:text-gray-900 transition">Cari Pengalaman</a>
                <a href="/tentang-kami" class="px-5 py-2 rounded-full text-xs lg:text-sm font-semibold bg-[#5B0713] text-white shadow-xs transition">Tentang Kami</a>
            </nav>

            <!-- Right Action Buttons -->
            <div class="flex items-center gap-4 sm:gap-6">
                <a href="/#bantuan" class="hidden sm:flex items-center gap-1.5 text-xs lg:text-sm font-medium text-gray-600 hover:text-[#5B0713] transition">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/>
                    </svg>
                    <span>Bantuan</span>
                </a>
                <button type="button" onclick="openSubmitEventModal()" class="flex items-center gap-1.5 bg-[#5B0713] hover:bg-[#46040D] text-white text-xs lg:text-sm font-semibold px-4 sm:px-5 py-2.5 rounded-full shadow-xs transition transform hover:scale-[1.02] cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span>Submit Event</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-24">

        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs text-gray-500 mb-8">
            <a href="/" class="inline-flex items-center gap-1 hover:text-[#5B0713] transition">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                </svg>
                <span>Beranda</span>
            </a>
            <span class="text-gray-300">›</span>
            <span class="text-gray-900 font-bold">Tentang Kami</span>
        </div>

        <!-- ================= HERO SECTION ================= -->
        <section class="relative text-center max-w-4xl mx-auto pt-4 pb-14">
            <div class="absolute -top-10 left-1/2 -translate-x-1/2 w-[500px] h-[260px] bg-gradient-to-b from-rose-100/50 to-transparent rounded-full blur-3xl -z-10 pointer-events-none"></div>

            <div class="inline-flex items-center gap-1.5 bg-[#FEE2E2] text-[#991B1B] text-[11px] font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-4">
                <span>TENTANG BEPART INDONESIA</span>
            </div>

            <h1 class="font-serif-title text-4xl sm:text-5xl lg:text-[54px] font-bold text-[#550714] tracking-tight leading-[1.15]">
                Menghubungkan Anak Muda dengan<br>
                <span class="italic font-normal">Pengalaman Bermakna.</span>
            </h1>

            <p class="text-xs sm:text-sm text-gray-500 mt-5 max-w-2xl mx-auto leading-relaxed">
                BePart adalah platform kurasi event, workshop kreatif, dan peluang kepanitiaan/volunteer yang dirancang khusus untuk membantu generasi muda menemukan ruang bertumbuh, berkolaborasi, dan membangun portofolio nyata.
            </p>

            <!-- 4 Stats Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-12">
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#5B0713]">1.400+</div>
                    <div class="text-xs text-gray-500 font-medium mt-1">Event Terpublikasi</div>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#5B0713]">12.000+</div>
                    <div class="text-xs text-gray-500 font-medium mt-1">Relawan & Panitia</div>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#5B0713]">48k+</div>
                    <div class="text-xs text-gray-500 font-medium mt-1">Anak Muda Bergabung</div>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-xs text-center">
                    <div class="text-2xl sm:text-3xl font-extrabold text-[#5B0713]">34+</div>
                    <div class="text-xs text-gray-500 font-medium mt-1">Kota di Indonesia</div>
                </div>
            </div>
        </section>

        <!-- ================= VISI & MISI SECTION ================= -->
        <section class="my-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Visi Kami -->
                <div class="relative bg-[#540209] rounded-3xl p-8 sm:p-10 text-white overflow-hidden shadow-lg">
                    <div class="absolute -right-12 -bottom-12 w-60 h-60 rounded-full bg-[#6A0A13] opacity-60 pointer-events-none"></div>
                    <div class="relative z-10">
                        <div class="w-11 h-11 rounded-xl bg-[#6E0B16] flex items-center justify-center text-rose-200 mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-rose-200/80 mb-1">VISI KAMI</div>
                        <h2 class="font-serif-title text-2xl sm:text-3xl font-bold text-white mb-4">Ekosistem Komunitas Muda Terpercaya</h2>
                        <p class="text-xs sm:text-sm text-rose-100/90 leading-relaxed">
                            Menjadi jembatan utama di Indonesia yang mempertemukan penyelenggara acara kreatif dengan anak muda yang haus akan pengalaman, koneksi, serta kontribusi nyata di masyarakat.
                        </p>
                    </div>
                </div>

                <!-- Misi Kami -->
                <div class="relative bg-[#FFF5F6] border border-[#FCE7E9] rounded-3xl p-8 sm:p-10 text-[#52020A] overflow-hidden shadow-xs">
                    <div class="relative z-10">
                        <div class="w-11 h-11 rounded-xl bg-white flex items-center justify-center text-[#5B0713] shadow-2xs mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                            </svg>
                        </div>
                        <div class="text-[11px] font-bold uppercase tracking-wider text-[#991B1B] mb-1">MISI KAMI</div>
                        <h2 class="font-serif-title text-2xl sm:text-3xl font-bold text-[#52020A] mb-4">Mendorong Partisipasi Aktif</h2>
                        <ul class="space-y-3 text-xs sm:text-sm text-[#52020A]/85">
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-[#5B0713] text-white text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">1</span>
                                <span>Menghadirkan kurasi event, workshop, dan kompetisi yang terverifikasi serta mudah diakses.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-[#5B0713] text-white text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">2</span>
                                <span>Membuka peluang kepanitiaan dan volunteer yang transparan bagi pelajar maupun mahasiswa.</span>
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="w-5 h-5 rounded-full bg-[#5B0713] text-white text-[10px] font-bold flex items-center justify-center shrink-0 mt-0.5">3</span>
                                <span>Membantu penyelenggara menjangkau talenta muda terbaik di seluruh Indonesia.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= NILAI UTAMA SECTION ================= -->
        <section class="my-20">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <div class="inline-flex items-center bg-[#FEE2E2] text-[#991B1B] text-[11px] font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-3">
                    NILAI UTAMA
                </div>
                <h2 class="font-serif-title text-3xl sm:text-4xl font-bold text-[#550714] tracking-tight">Mengapa Memilih BePart?</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-2.5">Komitmen kami dalam menjaga kualitas informasi dan pengalaman pengguna di setiap kegiatan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-3xl p-7 border border-gray-100 shadow-xs hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#FFF4EC] text-[#EA580C] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">100% Terverifikasi</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Setiap event dan lowongan kepanitiaan yang masuk ditinjau langsung oleh tim kurasi kami untuk memastikan keaslian dan keamanan peserta.
                    </p>
                </div>

                <div class="bg-white rounded-3xl p-7 border border-gray-100 shadow-xs hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#FFE4E8] text-[#E11D48] flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Kolaborasi Komunitas</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Kami bekerja sama dengan ratusan komunitas seni, musik, edukasi, olahraga, dan sosial untuk menghadirkan agenda terbaik setiap minggu.
                    </p>
                </div>

                <div class="bg-white rounded-3xl p-7 border border-gray-100 shadow-xs hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-2xl bg-[#5B0713] text-white flex items-center justify-center mb-5">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.004-9.375a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM12 11.25a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 mb-2">Portofolio Nyata</h3>
                    <p class="text-xs text-gray-500 leading-relaxed">
                        Setiap keterlibatan sebagai panitia atau volunteer membantu membangun rekam jejak kepemimpinan dan e-sertifikat resmi untuk kariermu.
                    </p>
                </div>
            </div>
        </section>

        <!-- ================= CTA BANNER ================= -->
        <section class="mt-16">
            <div class="relative bg-[#480209] rounded-3xl p-8 sm:p-12 text-center text-white overflow-hidden shadow-xl">
                <div class="absolute -left-16 -top-16 w-64 h-64 rounded-full bg-[#750E1B] opacity-40 blur-3xl pointer-events-none"></div>
                <div class="absolute -right-16 -bottom-16 w-64 h-64 rounded-full bg-[#991B1B] opacity-30 blur-3xl pointer-events-none"></div>

                <div class="relative z-10 max-w-2xl mx-auto">
                    <h2 class="font-serif-title text-2xl sm:text-4xl font-bold text-white leading-tight">
                        Siap Menjadi Bagian dari Cerita Berikutnya?
                    </h2>
                    <p class="text-xs sm:text-sm text-rose-100/80 mt-3 leading-relaxed">
                        Temukan kegiatan favoritmu akhir pekan ini atau bergabunglah di balik layar sebagai tim panitia festival impianmu.
                    </p>
                    <div class="flex flex-wrap items-center justify-center gap-3 mt-7">
                        <a href="/cari-kegiatan" class="bg-white hover:bg-rose-50 text-[#480209] font-bold text-xs sm:text-sm px-6 py-3 rounded-full transition shadow-sm">
                            Jelajahi Kegiatan →
                        </a>
                        <a href="/cari-pengalaman" class="bg-[#6E0B16] hover:bg-[#82101C] text-white border border-white/20 font-bold text-xs sm:text-sm px-6 py-3 rounded-full transition">
                            Cari Pengalaman
                        </a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-[#4D0108] text-white pt-16 pb-8 border-t border-[#60020B]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-8 pb-12">
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('images/logo-white.png') }}" alt="BePart" class="h-10 sm:h-12 w-auto object-contain">
                    </div>
                    <p class="text-xs text-rose-100/80 mt-4 max-w-sm leading-relaxed">
                        Setiap event punya cerita. Ayo jadi bagian dari ceritanya.
                    </p>
                    <div class="flex items-center gap-2.5 mt-6">
                        <a href="#instagram" class="w-8 h-8 rounded-full border border-white/20 bg-white/5 hover:bg-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </a>
                        <a href="#tiktok" class="w-8 h-8 rounded-full border border-white/20 bg-white/5 hover:bg-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                        </a>
                        <a href="#linkedin" class="w-8 h-8 rounded-full border border-white/20 bg-white/5 hover:bg-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                        </a>
                        <a href="#twitter" class="w-8 h-8 rounded-full border border-white/20 bg-white/5 hover:bg-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </a>
                        <a href="#discord" class="w-8 h-8 rounded-full border border-white/20 bg-white/5 hover:bg-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.929 1.793 8.18 1.793 12.061 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.894.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.028zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
                        </a>
                    </div>
                    <div class="text-[11px] text-white/50 mt-5">© 2026 BePart Indonesia. Seluruh hak cipta dilindungi.</div>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-white mb-4">Fitur Utama</h4>
                    <ul class="space-y-2.5 text-xs text-rose-100/70">
                        <li><a href="/cari-kegiatan" class="hover:text-white transition">Cari Kegiatan</a></li>
                        <li><a href="/cari-pengalaman" class="hover:text-white transition">Cari Pengalaman</a></li>
                        <li><a href="/#buat-event" class="hover:text-white transition">Buat Event</a></li>
                        <li><a href="/#pasang-lowongan" class="hover:text-white transition">Pasang Lowongan</a></li>
                        <li><a href="/#volunteer" class="hover:text-white transition">Volunteer</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-white mb-4">Bantuan & Info</h4>
                    <ul class="space-y-2.5 text-xs text-rose-100/70">
                        <li><a href="/tentang-kami" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="/#cara-kerja" class="hover:text-white transition">Cara Kerja</a></li>
                        <li><a href="/#panduan" class="hover:text-white transition">Panduan Panitia</a></li>
                        <li><a href="/#faq" class="hover:text-white transition">FAQ</a></li>
                        <li><a href="/#kontak" class="hover:text-white transition">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-white mb-4">Komunitas & Media</h4>
                    <ul class="space-y-2.5 text-xs text-rose-100/70">
                        <li><a href="#instagram" class="hover:text-white transition">Instagram</a></li>
                        <li><a href="#tiktok" class="hover:text-white transition">TikTok</a></li>
                        <li><a href="#linkedin" class="hover:text-white transition">LinkedIn</a></li>
                        <li><a href="#twitter" class="hover:text-white transition">Twitter</a></li>
                        <li><a href="#discord" class="hover:text-white transition">Komunitas Discord</a></li>
                    </ul>
                </div>
            </div>
            <div class="pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-rose-100/50">
                <div>Hak Cipta Dilindungi © 2026 BePart.</div>
                <div class="flex items-center gap-4">
                    <a href="#privasi" class="hover:text-white transition">Privasi</a>
                    <span>•</span>
                    <a href="#syarat" class="hover:text-white transition">Syarat & Ketentuan</a>
                </div>
            </div>
        </div>
    </footer>

    @include('partials.submit-event-modal')

</body>
</html>
