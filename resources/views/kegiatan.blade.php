<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cari Kegiatan - BePart</title>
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
        .event-card {
            transition: all 0.25s ease-in-out;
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
                <a href="/cari-kegiatan" class="px-5 py-2 rounded-full text-xs lg:text-sm font-semibold bg-[#5B0713] text-white shadow-xs transition">Cari Kegiatan</a>
                <a href="/cari-pengalaman" class="px-4 py-2 rounded-full text-xs lg:text-sm font-medium text-gray-600 hover:text-gray-900 transition">Cari Pengalaman</a>
                <a href="/tentang-kami" class="px-4 py-2 rounded-full text-xs lg:text-sm font-medium text-gray-600 hover:text-gray-900 transition">Tentang Kami</a>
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

    <!-- Main Content Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-24">

        <!-- ================= HERO SECTION ================= -->
        <section class="text-center max-w-4xl mx-auto pt-4 pb-10">
            <!-- Top Tagline Pill -->
            <div class="inline-flex items-center gap-1.5 bg-[#FEE2E2] text-[#991B1B] text-[11px] font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-4">
                <svg class="w-3.5 h-3.5 text-[#991B1B]" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/>
                </svg>
                <span>PLATFORM EKSPLORASI EVENT & KOMUNITAS TERBESAR</span>
            </div>

            <!-- Main Heading -->
            <h1 class="font-serif-title text-4xl sm:text-5xl lg:text-[52px] font-bold text-gray-900 tracking-tight leading-[1.18]">
                Temukan Kegiatan Seru,<br>
                <span class="text-[#5B0713]">Mulai Cerita Baru.</span>
            </h1>

            <p class="text-xs sm:text-sm text-gray-500 mt-3.5 max-w-2xl mx-auto leading-relaxed">
                Jelajahi event, komunitas, dan pengalaman baru yang sesuai dengan minatmu. Daftar dalam hitungan detik dengan partner terpercaya di seluruh Indonesia.
            </p>

            <!-- Search Bar Capsule -->
            <div class="mt-8 bg-white rounded-full p-2 pl-5 border border-gray-200 shadow-[0_8px_30px_rgb(0,0,0,0.06)] flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-0 max-w-2xl mx-auto">
                <div class="flex items-center gap-3 flex-1 min-w-0 py-1">
                    <svg class="w-4 sm:w-5 h-4 sm:h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                    <input type="text" id="search-input" placeholder="Cari nama kegiatan, workshop, festival, atau komunitas..." class="w-full text-xs sm:text-sm text-gray-800 placeholder-gray-400 outline-none bg-transparent">
                </div>
                
                <div class="hidden sm:block h-6 w-px bg-gray-200 mx-3"></div>
                
                <div class="flex items-center justify-between sm:justify-start gap-2 py-1 px-1">
                    <div class="flex items-center gap-1.5 text-gray-600">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                        </svg>
                        <select id="location-filter" class="text-xs sm:text-sm font-medium text-gray-700 bg-transparent outline-none cursor-pointer">
                            <option value="semua">Semua Lokasi</option>
                            <option value="jakarta">Jakarta</option>
                            <option value="tangerang">Tangerang</option>
                            <option value="denpasar">Denpasar</option>
                            <option value="online">Online</option>
                        </select>
                    </div>
                    <button id="search-btn" class="bg-[#5B0713] hover:bg-[#46040D] text-white px-6 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition ml-2 shadow-xs shrink-0">
                        Cari Kegiatan
                    </button>
                </div>
            </div>

            <!-- Stats Mini Bar -->
            <div class="flex flex-wrap items-center justify-center gap-6 sm:gap-10 mt-6 text-xs text-gray-600 font-medium">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    <span class="font-bold text-gray-900">142+</span>
                    <span>Event Aktif</span>
                </div>
                <div class="h-3 w-px bg-gray-200 hidden sm:block"></div>
                <div class="flex items-center gap-2">
                    <svg class="w-3.5 h-3.5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>
                    </svg>
                    <span class="font-bold text-gray-900">22.000+</span>
                    <span>Tiket Terpesan</span>
                </div>
                <div class="h-3 w-px bg-gray-200 hidden sm:block"></div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    <span class="font-bold text-gray-900">4.9/5</span>
                    <span>Rating Peserta</span>
                </div>
            </div>
        </section>

        <!-- ================= CATEGORY FILTER BAR (INTERACTIVE) ================= -->
        <section class="mt-4 mb-10">
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4 pb-4 border-b border-gray-100">
                <div class="flex flex-wrap items-center gap-2" id="category-filter-bar">
                    <div class="flex items-center gap-2 mr-2">
                        <span class="w-1.5 h-4 bg-[#5B0713] rounded-full"></span>
                        <span class="text-[11px] font-bold text-gray-900 tracking-wider uppercase">PILIH JALUR MINATMU</span>
                    </div>
                    <button data-category="semua" class="category-btn bg-[#5B0713] text-white font-semibold px-4 py-1.5 rounded-full text-xs shadow-2xs transition">Semua</button>
                    <button data-category="olahraga" class="category-btn bg-gray-100/90 text-gray-600 hover:text-gray-900 hover:bg-gray-200/80 font-medium px-4 py-1.5 rounded-full text-xs transition">Olahraga</button>
                    <button data-category="edukasi" class="category-btn bg-gray-100/90 text-gray-600 hover:text-gray-900 hover:bg-gray-200/80 font-medium px-4 py-1.5 rounded-full text-xs transition">Edukasi</button>
                    <button data-category="hiburan" class="category-btn bg-gray-100/90 text-gray-600 hover:text-gray-900 hover:bg-gray-200/80 font-medium px-4 py-1.5 rounded-full text-xs transition">Hiburan</button>
                    <button data-category="sosial" class="category-btn bg-gray-100/90 text-gray-600 hover:text-gray-900 hover:bg-gray-200/80 font-medium px-4 py-1.5 rounded-full text-xs transition">Sosial</button>
                    <button data-category="lingkungan" class="category-btn bg-gray-100/90 text-gray-600 hover:text-gray-900 hover:bg-gray-200/80 font-medium px-4 py-1.5 rounded-full text-xs transition">Lingkungan</button>
                    <button data-category="kreativitas" class="category-btn bg-gray-100/90 text-gray-600 hover:text-gray-900 hover:bg-gray-200/80 font-medium px-4 py-1.5 rounded-full text-xs transition">Kreativitas</button>
                    <button data-category="kompetisi" class="category-btn bg-gray-100/90 text-gray-600 hover:text-gray-900 hover:bg-gray-200/80 font-medium px-4 py-1.5 rounded-full text-xs transition">Kompetisi</button>
                </div>
                <div class="text-xs text-gray-400 italic">
                    Filter cepat berdasarkan topik terpopuler
                </div>
            </div>
        </section>

        <!-- ================= BIG FEATURED SPOTLIGHT CARD ================= -->
        <section class="mb-16">
            <div class="relative bg-[#480209] rounded-3xl p-6 sm:p-10 text-white shadow-2xl overflow-hidden border border-[#6B0A15]">
                <div class="absolute -right-20 -bottom-20 w-96 h-96 rounded-full bg-[#750E1B] opacity-40 blur-3xl pointer-events-none"></div>
                <div class="absolute left-1/3 top-0 w-80 h-80 rounded-full bg-[#991B1B] opacity-20 blur-3xl pointer-events-none"></div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
                    
                    <!-- Left Details -->
                    <div class="lg:col-span-7 flex flex-col justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-4">
                                <span class="bg-[#FFF9E6]/15 border border-amber-300/40 text-amber-200 text-[11px] font-bold px-3 py-1 rounded-full flex items-center gap-1.5">
                                    <span>★</span>
                                    <span>EVENT SOROTAN MINGGU INI</span>
                                </span>
                                <span class="bg-white/10 text-rose-200 text-[11px] font-medium px-3 py-1 rounded-full">
                                    Tiket Tersedia
                                </span>
                            </div>

                            <h2 class="font-serif-title text-2xl sm:text-3xl lg:text-4xl font-bold text-white leading-tight">
                                Sherlock Holmes & The Ripper's Allegro Molto
                            </h2>

                            <p class="text-xs sm:text-sm text-rose-100/80 mt-3 max-w-xl leading-relaxed">
                                Sebuah pementasan musikal orkestra teater spektakuler yang memadukan misteri legendaris London Victorian dengan aransemen orkestra klasik kontemporer.
                            </p>

                            <!-- 3 Metadata Boxes -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-6">
                                <div class="bg-[#5C0A14] border border-rose-900/60 rounded-xl p-3.5">
                                    <div class="text-[9px] uppercase tracking-wider text-rose-300 font-bold">JADWAL</div>
                                    <div class="text-sm sm:text-base font-bold text-white mt-1">09-10 Jan 2027</div>
                                </div>
                                <div class="bg-[#5C0A14] border border-rose-900/60 rounded-xl p-3.5">
                                    <div class="text-[9px] uppercase tracking-wider text-rose-300 font-bold">LOKASI</div>
                                    <div class="text-sm sm:text-base font-bold text-white mt-1 truncate">Artpreneur Theatre</div>
                                </div>
                                <div class="bg-[#5C0A14] border border-rose-900/60 rounded-xl p-3.5">
                                    <div class="text-[9px] uppercase tracking-wider text-rose-300 font-bold">HARGA TIKET</div>
                                    <div class="text-sm sm:text-base font-bold text-white mt-1">Rp 95.000</div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions row -->
                        <div class="flex flex-wrap items-center gap-4 mt-8 pt-4 border-t border-rose-900/60">
                            <a href="/cari-kegiatan/sherlock-holmes-allegro-molto" class="inline-flex items-center gap-2 bg-white hover:bg-rose-50 text-[#480209] font-bold text-xs sm:text-sm px-6 py-2.5 rounded-full transition shadow-sm">
                                <span>Lihat Sorotan</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/></svg>
                            </a>
                            <div class="flex items-center gap-2 text-xs text-rose-200/80">
                                <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                <span>Diselenggarakan oleh Indonesian Musical</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Poster Artwork -->
                    <div class="lg:col-span-5 flex justify-center lg:justify-end">
                        <div class="w-full max-w-[320px] aspect-[3/4] rounded-2xl overflow-hidden bg-gradient-to-b from-[#1C0E0B] via-[#0D0504] to-black border-2 border-amber-600/50 shadow-2xl p-4 flex flex-col justify-between relative group">
                            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(217,119,6,0.25)_0,transparent_75%)]"></div>
                            
                            <div class="relative z-10 flex justify-between items-center text-[10px] text-amber-200/80 uppercase tracking-widest font-serif">
                                <span>MUSICAL PLAY</span>
                                <span>2027</span>
                            </div>

                            <div class="relative z-10 flex flex-col items-center text-center my-auto">
                                <div class="w-24 h-24 rounded-full border-2 border-amber-400/40 p-1 flex items-center justify-center bg-black/50 shadow-inner mb-3">
                                    <div class="w-full h-full rounded-full border border-amber-500/30 flex items-center justify-center text-amber-300">
                                        <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/></svg>
                                    </div>
                                </div>
                                <div class="font-serif text-amber-200 font-extrabold text-base tracking-widest">SHERLOCK HOLMES</div>
                                <div class="text-[9px] text-amber-300/90 italic tracking-wider">THE RIPPER'S ALLEGRO MOLTO</div>
                            </div>

                            <div class="relative z-10 text-center border-t border-amber-500/30 pt-2 text-[9px] text-amber-200/70">
                                <div>12-13 DECEMBER 2026 • 9-10 JANUARY 2027</div>
                                <div class="text-[8px] text-gray-400 mt-0.5 uppercase tracking-wider">CIPUTRA ARTPRENEUR THEATRE, JAKARTA</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>

        <!-- ================= SECTION: SEMUA KEGIATAN TERKINI (12 CARDS) ================= -->
        <section class="mb-16">
            <!-- Header with Total & Sort -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <div class="flex items-center gap-3">
                        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">Semua Kegiatan Terkini</h2>
                        <span class="text-xs text-gray-500 bg-gray-100 font-medium px-3 py-1 rounded-full border border-gray-200/60">
                            Menampilkan <span id="visible-count" class="font-bold text-[#5B0713]">{{ count($events) }}</span> dari 142 event
                        </span>
                    </div>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">Pilihan workshop tatap muka, kompetisi nasional, talkshow, dan konser musik.</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500">Urutkan:</span>
                    <select id="sort-select" class="border border-gray-200 rounded-lg px-3 py-1.5 text-xs text-gray-700 bg-white font-medium outline-none focus:border-[#5B0713]">
                        <option value="relevance">Paling Relevan</option>
                        <option value="lowest-price">Harga Terendah</option>
                        <option value="highest-price">Harga Tertinggi</option>
                        <option value="title">Nama (A-Z)</option>
                    </select>
                </div>
            </div>

            <!-- Empty State (Hidden by default) -->
            <div id="empty-state" class="hidden flex-col items-center justify-center p-12 bg-gray-50 border border-gray-200/80 rounded-2xl text-center my-6">
                <div class="w-14 h-14 rounded-full bg-rose-100/70 text-[#5B0713] flex items-center justify-center mb-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </div>
                <h3 class="text-base font-bold text-gray-800">Tidak ada kegiatan yang cocok</h3>
                <p class="text-xs text-gray-500 mt-1 max-w-sm">Coba pilih kategori minat lain atau ubah kata kunci pencarian Anda.</p>
                <button id="reset-filter-btn" class="mt-4 bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold px-4 py-2 rounded-full transition shadow-xs">
                    Reset Filter
                </button>
            </div>

            <!-- Events Grid (Dynamic from Database) -->
            <div id="events-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($events as $ev)
                    <div class="event-card bg-white rounded-2xl border border-gray-100 p-3 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group"
                         data-category="{{ strtolower($ev["category"]) }}"
                         data-title="{{ strtolower($ev["title"] . " " . $ev["category"] . " " . $ev["organizer"] . " " . $ev["banner_title"]) }}"
                         data-location="{{ strtolower($ev["location_full"]) }}"
                         data-price="{{ $ev["price_numeric"] ?? 0 }}"
                         data-organizer="{{ strtolower($ev["organizer"]) }}">
                        <div>
                            <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br {{ $ev["banner_gradient"] }} p-3 flex flex-col justify-between">
                                @if(!empty($ev["thumbnail"]))
                                    <img src="{{ $ev["thumbnail"] }}" alt="{{ $ev["title"] }}" class="absolute inset-0 w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/30 to-black/20"></div>
                                @endif
                                <div class="flex items-center justify-between relative z-10">
                                    <span class="bg-white/95 text-gray-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">{{ $ev["category"] }}</span>
                                    @if(strtolower($ev["price"]) === "gratis")
                                        <span class="bg-[#15803D] text-white text-[10px] font-bold px-2 py-0.5 rounded-full">Gratis</span>
                                    @else
                                        <span class="bg-black/60 text-white text-[10px] font-bold px-2 py-0.5 rounded-full backdrop-blur-xs">{{ $ev["price"] }}</span>
                                    @endif
                                </div>
                                <div class="relative z-10 text-center my-auto">
                                    <div class="text-[9px] uppercase tracking-wider text-white/80 font-semibold">{{ $ev["banner_badge"] }}</div>
                                    <div class="font-serif text-white font-bold text-xs sm:text-sm leading-tight mt-0.5 line-clamp-2">{{ $ev["banner_title"] }}</div>
                                </div>
                                <div class="text-right text-[9px] text-white/70 font-mono truncate">{{ $ev["organizer"] }}</div>
                            </div>

                            <div class="pt-3 px-1">
                                <h3 class="font-bold text-gray-900 text-sm leading-snug group-hover:text-[#5B0713] transition line-clamp-2">{{ $ev["title"] }}</h3>
                                <div class="space-y-1.5 mt-3 text-xs text-gray-600">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                        <span>{{ $ev["date"] }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <span class="truncate">{{ $ev["time"] }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                        <span class="truncate">{{ $ev["location_full"] }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between text-[11px] text-gray-400 font-medium mt-3.5 pt-2.5 border-t border-gray-100">
                                    <span>• Terbuka Umum</span>
                                    <span class="truncate max-w-[120px]">{{ $ev["organizer"] }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="px-1 pt-3">
                            <a href="/cari-kegiatan/{{ $ev["slug"] }}" class="block w-full text-center bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold py-2.5 rounded-full transition shadow-2xs">Lihat Detail →</a>
                        </div>
                    </div>
                @endforeach
            </div>
            <!-- ================= PAGINATION BAR ================= -->
            <div class="mt-14 pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
                <div>
                    Halaman 1 dari 12 • Total 142 agenda kegiatan
                </div>
                <div class="flex items-center gap-1.5 font-medium">
                    <button class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center hover:bg-gray-50 text-gray-400 cursor-not-allowed">
                        ‹
                    </button>
                    <button class="w-8 h-8 rounded-lg bg-[#5B0713] text-white flex items-center justify-center font-bold shadow-xs">
                        1
                    </button>
                    <button class="w-8 h-8 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-700 flex items-center justify-center">
                        2
                    </button>
                    <button class="w-8 h-8 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-700 flex items-center justify-center">
                        3
                    </button>
                    <span class="px-1 text-gray-400">...</span>
                    <button class="w-8 h-8 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-700 flex items-center justify-center">
                        12
                    </button>
                    <button class="w-8 h-8 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-700 flex items-center justify-center">
                        ›
                    </button>
                </div>
            </div>

        </section>

    </main>

    <!-- ================= FOOTER ================= -->
    <footer class="bg-[#4D0108] text-white pt-16 pb-8 border-t border-[#60020B]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 lg:gap-8 pb-12">
                
                <!-- Brand Info (Spans 2 columns) -->
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('images/logo-white.png') }}" alt="BePart" class="h-10 sm:h-12 w-auto object-contain">
                    </div>

                    <p class="text-xs text-rose-100/80 mt-4 max-w-sm leading-relaxed">
                        Setiap event punya cerita. Ayo jadi bagian dari ceritanya.
                    </p>

                    <!-- Social Icons -->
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

                    <div class="text-[11px] text-white/50 mt-5">
                        © 2026 BePart Indonesia. Seluruh hak cipta dilindungi.
                    </div>
                </div>

                <!-- Column 2: Fitur Utama -->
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

                <!-- Column 3: Bantuan & Info -->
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

                <!-- Column 4: Komunitas & Media -->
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

            <!-- Bottom Sub-footer -->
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

    <!-- Interactive Filtering & Sorting JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterButtons = document.querySelectorAll('.category-btn');
            const eventCards = document.querySelectorAll('.event-card');
            const searchInput = document.getElementById('search-input');
            const searchBtn = document.getElementById('search-btn');
            const locationSelect = document.getElementById('location-filter');
            const sortSelect = document.getElementById('sort-select');
            const visibleCountEl = document.getElementById('visible-count');
            const emptyState = document.getElementById('empty-state');
            const cardsGrid = document.getElementById('events-grid');
            const resetFilterBtn = document.getElementById('reset-filter-btn');

            let currentCategory = 'semua';
            let searchQuery = '';
            let selectedLocation = 'semua';

            function filterEvents() {
                let visibleCount = 0;

                eventCards.forEach(card => {
                    const cardCategory = (card.dataset.category || '').toLowerCase();
                    const cardTitle = (card.dataset.title || '').toLowerCase();
                    const cardLocation = (card.dataset.location || '').toLowerCase();
                    const cardOrganizer = (card.dataset.organizer || '').toLowerCase();

                    const matchesCategory = (currentCategory === 'semua') || (cardCategory === currentCategory);
                    const matchesSearch = !searchQuery || 
                        cardTitle.includes(searchQuery) || 
                        cardCategory.includes(searchQuery) || 
                        cardOrganizer.includes(searchQuery) ||
                        cardLocation.includes(searchQuery);
                    const matchesLocation = (selectedLocation === 'semua') || cardLocation.includes(selectedLocation);

                    if (matchesCategory && matchesSearch && matchesLocation) {
                        card.style.display = 'flex';
                        visibleCount++;
                    } else {
                        card.style.display = 'none';
                    }
                });

                // Update count
                if (visibleCountEl) {
                    visibleCountEl.textContent = visibleCount;
                }

                // Empty state handling
                if (emptyState) {
                    if (visibleCount === 0) {
                        emptyState.classList.remove('hidden');
                        emptyState.classList.add('flex');
                    } else {
                        emptyState.classList.add('hidden');
                        emptyState.classList.remove('flex');
                    }
                }
            }

            // Category button click handler
            filterButtons.forEach(btn => {
                btn.addEventListener('click', function () {
                    currentCategory = this.dataset.category.toLowerCase();

                    // Update styling for all buttons
                    filterButtons.forEach(b => {
                        b.className = 'category-btn bg-gray-100/90 text-gray-600 hover:text-gray-900 hover:bg-gray-200/80 font-medium px-4 py-1.5 rounded-full text-xs transition';
                    });
                    this.className = 'category-btn bg-[#5B0713] text-white font-semibold px-4 py-1.5 rounded-full text-xs shadow-2xs transition';

                    filterEvents();
                });
            });

            // Search input handler
            if (searchInput) {
                searchInput.addEventListener('input', function () {
                    searchQuery = this.value.trim().toLowerCase();
                    filterEvents();
                });
            }

            if (searchBtn) {
                searchBtn.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (searchInput) {
                        searchQuery = searchInput.value.trim().toLowerCase();
                    }
                    filterEvents();
                });
            }

            // Location filter handler
            if (locationSelect) {
                locationSelect.addEventListener('change', function () {
                    selectedLocation = this.value.toLowerCase();
                    filterEvents();
                });
            }

            // Sort dropdown handler
            if (sortSelect) {
                sortSelect.addEventListener('change', function () {
                    const sortVal = this.value;
                    const cardsArray = Array.from(eventCards);

                    if (sortVal === 'lowest-price') {
                        cardsArray.sort((a, b) => parseInt(a.dataset.price || 0) - parseInt(b.dataset.price || 0));
                    } else if (sortVal === 'highest-price') {
                        cardsArray.sort((a, b) => parseInt(b.dataset.price || 0) - parseInt(a.dataset.price || 0));
                    } else if (sortVal === 'title') {
                        cardsArray.sort((a, b) => (a.dataset.title || '').localeCompare(b.dataset.title || ''));
                    } else {
                        // Original order
                        cardsArray.sort((a, b) => 0);
                    }

                    cardsArray.forEach(card => cardsGrid.appendChild(card));
                });
            }

            // Reset button in empty state
            if (resetFilterBtn) {
                resetFilterBtn.addEventListener('click', function () {
                    currentCategory = 'semua';
                    searchQuery = '';
                    selectedLocation = 'semua';
                    if (searchInput) searchInput.value = '';
                    if (locationSelect) locationSelect.value = 'semua';

                    filterButtons.forEach(b => {
                        if (b.dataset.category === 'semua') {
                            b.className = 'category-btn bg-[#5B0713] text-white font-semibold px-4 py-1.5 rounded-full text-xs shadow-2xs transition';
                        } else {
                            b.className = 'category-btn bg-gray-100/90 text-gray-600 hover:text-gray-900 hover:bg-gray-200/80 font-medium px-4 py-1.5 rounded-full text-xs transition';
                        }
                    });

                    filterEvents();
                });
            }
        });
    </script>


    @include("partials.submit-event-modal")
</body>
</html>
