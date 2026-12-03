<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cari Pengalaman - BePart</title>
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
                <a href="/cari-pengalaman" class="px-5 py-2 rounded-full text-xs lg:text-sm font-semibold bg-[#5B0713] text-white shadow-xs transition">Cari Pengalaman</a>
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

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-24">

        <!-- Top Breadcrumb & Highlight Pill -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-8 text-xs">
            <div class="flex items-center gap-2 text-gray-500">
                <a href="/" class="inline-flex items-center gap-1 hover:text-[#5B0713] transition">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/>
                    </svg>
                    <span>Beranda</span>
                </a>
                <span class="text-gray-300">›</span>
                <span class="text-gray-900 font-bold">Cari Pengalaman</span>
            </div>

            <div class="inline-flex items-center gap-1.5 bg-[#FFF9E6] border border-[#F3E5AB] text-[#9A6700] text-[11px] font-bold px-3 py-1 rounded-full self-start sm:self-auto">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                <span>40+ Posisi Terbuka Minggu Ini</span>
            </div>
        </div>

        <!-- ================= HERO SECTION ================= -->
        <section class="text-center max-w-4xl mx-auto pt-2 pb-10">
            <!-- Top Badge -->
            <div class="inline-flex items-center gap-1.5 bg-[#FFF4EC] border border-[#FDE6D2] text-[#B45309] text-[10px] font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-4">
                <span>⚡</span>
                <span>PLATFORM KEPANITIAAN & VOLUNTEER</span>
            </div>

            <!-- Main Headline -->
            <h1 class="font-serif-title text-4xl sm:text-5xl lg:text-[52px] font-bold text-gray-900 tracking-tight leading-[1.18]">
                Temukan Pengalaman Berharga,<br>
                <span class="text-[#5B0713]">Bangun Cerita Nyata.</span>
            </h1>

            <p class="text-xs sm:text-sm text-gray-500 mt-4 max-w-2xl mx-auto leading-relaxed">
                Ikut terlibat di balik layar festival, konser, dan workshop kreatif. Kembangkan skill kepemimpinan dan perluas koneksimu di seluruh Indonesia.
            </p>

            <!-- 3 Stats Row -->
            <div class="flex flex-wrap items-center justify-center gap-8 sm:gap-14 mt-8">
                <div class="flex items-center gap-3 text-left">
                    <div class="w-9 h-9 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center text-[#5B0713]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-extrabold text-gray-900">350+</div>
                        <div class="text-[11px] text-gray-400">Posisi Terbuka</div>
                    </div>
                </div>

                <div class="flex items-center gap-3 text-left">
                    <div class="w-9 h-9 rounded-xl bg-rose-50 border border-rose-100 flex items-center justify-center text-[#5B0713]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-extrabold text-gray-900">12.000+</div>
                        <div class="text-[11px] text-gray-400">Relawan Terhubung</div>
                    </div>
                </div>

                <div class="flex items-center gap-3 text-left">
                    <div class="w-9 h-9 rounded-xl bg-amber-50 border border-amber-100 flex items-center justify-center text-amber-500">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="text-sm font-extrabold text-gray-900">4.9/5</div>
                        <div class="text-[11px] text-gray-400">Kepuasan Komunitas</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= SEARCH & FILTER BOX ================= -->
        <section class="mb-12">
            <div class="bg-white rounded-3xl p-5 sm:p-6 border border-gray-200/80 shadow-[0_8px_30px_rgb(0,0,0,0.05)]">
                <!-- Search Row -->
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                    <div class="flex items-center gap-3 flex-1 bg-gray-50/70 border border-gray-200/80 rounded-2xl px-4 py-3 focus-within:border-[#5B0713] focus-within:bg-white transition">
                        <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                        <input type="text" id="exp-search-input" placeholder="Cari posisi atau nama acara..." class="w-full text-xs sm:text-sm text-gray-800 placeholder-gray-400 outline-none bg-transparent">
                    </div>
                    <button id="exp-search-btn" class="bg-[#5B0713] hover:bg-[#46040D] text-white font-semibold text-xs sm:text-sm px-7 py-3 rounded-2xl transition shadow-xs flex items-center justify-center gap-2 shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                        <span>Cari</span>
                    </button>
                </div>

                <!-- 4 Filter Dropdowns -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-4">
                    <select id="filter-posisi" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-gray-700 bg-white font-medium outline-none focus:border-[#5B0713] cursor-pointer">
                        <option value="semua">Semua Posisi</option>
                        <option value="liaison officer">Liaison Officer (LO)</option>
                        <option value="event crew">Event Crew</option>
                        <option value="dokumentasi">Dokumentasi / Fotografer</option>
                        <option value="ticketing">Ticketing & Usher</option>
                        <option value="logistik">Logistik & Keamanan</option>
                        <option value="koordinator">Koordinator</option>
                    </select>

                    <select id="filter-lokasi" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-gray-700 bg-white font-medium outline-none focus:border-[#5B0713] cursor-pointer">
                        <option value="semua">Semua Lokasi</option>
                        <option value="jakarta">Jakarta & Jabodetabek</option>
                        <option value="tuban">Tuban</option>
                        <option value="cirebon">Cirebon</option>
                        <option value="pamulang">Pamulang</option>
                        <option value="yogyakarta">Yogyakarta</option>
                        <option value="solo">Solo</option>
                    </select>

                    <select id="filter-tanggal" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-gray-700 bg-white font-medium outline-none focus:border-[#5B0713] cursor-pointer">
                        <option value="semua">Semua Tanggal</option>
                        <option value="oktober">Oktober 2026</option>
                        <option value="november">November 2026</option>
                        <option value="desember">Desember 2026</option>
                        <option value="fleksibel">Project / Event Based</option>
                    </select>

                    <select id="filter-kompensasi" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-gray-700 bg-white font-medium outline-none focus:border-[#5B0713] cursor-pointer">
                        <option value="semua">Semua Kompensasi</option>
                        <option value="paid">Paid</option>
                        <option value="unpaid">Unpaid</option>
                        <option value="contribution">Contribution Fee</option>
                    </select>
                </div>

                <!-- Quick Search Pills & Reset -->
                <div class="flex flex-wrap items-center justify-between gap-3 mt-4 pt-4 border-t border-gray-100 text-xs">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="text-gray-400 text-[11px] font-medium">Pencarian Cepat:</span>
                        <button onclick="quickSearch('festival')" class="quick-pill bg-gray-100 hover:bg-[#FEE2E2] hover:text-[#991B1B] text-gray-700 text-[11px] font-medium px-3 py-1 rounded-full transition">Volunteer Festival</button>
                        <button onclick="quickSearch('liaison officer')" class="quick-pill bg-gray-100 hover:bg-[#FEE2E2] hover:text-[#991B1B] text-gray-700 text-[11px] font-medium px-3 py-1 rounded-full transition">Liaison Officer</button>
                        <button onclick="quickSearch('event crew')" class="quick-pill bg-gray-100 hover:bg-[#FEE2E2] hover:text-[#991B1B] text-gray-700 text-[11px] font-medium px-3 py-1 rounded-full transition">Event Crew</button>
                    </div>

                    <button onclick="resetAllFilters()" class="inline-flex items-center gap-1.5 text-gray-500 hover:text-[#5B0713] text-[11px] font-semibold transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
                        </svg>
                        <span>Reset Filter</span>
                    </button>
                </div>
            </div>
        </section>

        <!-- ================= SECTION: KESEMPATAN UNTUKMU ================= -->
        <section>
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-xl sm:text-2xl font-bold text-gray-900 tracking-tight">Kesempatan untukmu</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">Temukan peran yang sesuai dengan minatmu. (<span id="exp-count" class="font-bold text-[#5B0713]">9</span> posisi tampil)</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-gray-500">Urutkan:</span>
                    <select id="exp-sort" class="border border-gray-200 rounded-lg px-3 py-1.5 text-xs text-gray-700 bg-white font-medium outline-none focus:border-[#5B0713]">
                        <option value="relevance">Paling Relevan</option>
                        <option value="paid">Kompensasi: Paid Dulu</option>
                        <option value="title">Nama (A-Z)</option>
                    </select>
                </div>
            </div>

            <!-- 9 Cards Grid (3x3) -->
            <div id="exp-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach(($approvedExperiences ?? []) as $approvedExp)
                    <div class="exp-card bg-white rounded-2xl border border-gray-100 p-4 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group"
                         data-title="{{ strtolower($approvedExp->title . ' ' . $approvedExp->organizer) }}"
                         data-posisi="event crew liaison officer"
                         data-lokasi="{{ strtolower($approvedExp->location) }}"
                         data-tanggal="fleksibel"
                         data-kompensasi="{{ str_contains(strtolower($approvedExp->price), 'paid') && !str_contains(strtolower($approvedExp->price), 'unpaid') ? 'paid' : 'unpaid' }}">
                        <div>
                            <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#5B0713] via-[#750E1B] to-[#3B040B] p-3 flex flex-col justify-between">
                                @if(!empty($approvedExp->thumbnail))
                                    <img src="{{ str_starts_with($approvedExp->thumbnail, 'http') ? $approvedExp->thumbnail : asset($approvedExp->thumbnail) }}" alt="{{ $approvedExp->title }}" class="absolute inset-0 w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/30 to-black/20"></div>
                                @endif
                                <div class="flex justify-end relative z-10">
                                    <button onclick="toggleExpBookmark(this)" class="w-7 h-7 rounded-full bg-white/90 text-gray-700 flex items-center justify-center shadow-xs hover:scale-105 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                    </button>
                                </div>
                                <div class="relative z-10 text-center my-auto">
                                    <div class="font-black text-amber-300 text-base tracking-wider drop-shadow-md">{{ strtoupper($approvedExp->title) }}</div>
                                    <div class="text-[9px] text-white/80 tracking-widest uppercase">{{ $approvedExp->organizer }}</div>
                                </div>
                                <div class="relative z-10">
                                    <span class="inline-flex items-center gap-1 bg-[#ECFDF5] text-[#059669] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">{{ $approvedExp->price }}</span>
                                </div>
                            </div>
                            <div class="pt-3.5">
                                <div class="text-[11px] text-gray-400 font-medium">{{ $approvedExp->organizer }}</div>
                                <h3 class="font-bold text-gray-900 text-base leading-snug group-hover:text-[#5B0713] transition mt-0.5">{{ $approvedExp->title }}</h3>
                                <div class="space-y-1.5 mt-2.5 text-xs text-gray-600">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                        <span>{{ $approvedExp->event_date }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                        <span class="truncate">{{ $approvedExp->location }}</span>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between text-[11px] mt-3 pt-2.5 border-t border-gray-100">
                                    <span class="text-emerald-600 font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Terverifikasi Admin</span>
                                    <span class="text-gray-400">{{ $approvedExp->category }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="pt-4">
                            <a href="/cari-pengalaman/{{ $approvedExp->slug }}" class="block text-center w-full bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold py-2.5 rounded-full transition shadow-2xs">Lihat Detail →</a>
                        </div>
                    </div>
                @endforeach

                <!-- 1. Cerita Nada Festival Vol. 3 -->
                <div class="exp-card bg-white rounded-2xl border border-gray-100 p-4 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group"
                     data-title="cerita nada festival vol 3 voluntrip"
                     data-posisi="fotografer runner creative media liaison officer"
                     data-lokasi="tuban"
                     data-tanggal="november"
                     data-kompensasi="unpaid">
                    <div>
                        <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#450A0A] via-[#78180E] to-[#1F0404] p-3 flex flex-col justify-between">
                            <div class="flex justify-end relative z-10">
                                <button onclick="toggleExpBookmark(this)" class="w-7 h-7 rounded-full bg-white/90 text-gray-700 flex items-center justify-center shadow-xs hover:scale-105 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                </button>
                            </div>
                            <div class="relative z-10 text-center my-auto">
                                <div class="font-black text-amber-300 text-lg tracking-wider drop-shadow-md">CERITA NADA</div>
                                <div class="text-[9px] text-white/80 tracking-widest uppercase">Festival Konser Musik</div>
                            </div>
                            <div class="relative z-10">
                                <span class="inline-flex items-center gap-1 bg-[#F3E8FF] text-[#7E22CE] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">Unpaid</span>
                            </div>
                        </div>

                        <div class="pt-3.5">
                            <div class="text-[11px] text-gray-400 font-medium">Volunteering.id</div>
                            <h3 class="font-bold text-gray-900 text-base leading-snug group-hover:text-[#5B0713] transition mt-0.5">Cerita Nada Festival Vol. 3</h3>

                            <div class="space-y-1.5 mt-2.5 text-xs text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                    <span>28 November 2026</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                    <span class="truncate">Tuban Sport Center, Tuban</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[11px] mt-3 pt-2.5 border-t border-gray-100">
                                <span class="text-emerald-600 font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Rekrutmen Dibuka</span>
                                <span class="text-gray-400">Voluntrip</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-[9px] font-bold tracking-wider text-gray-400 uppercase mb-1.5">DIVISI DIBUKA:</div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Fotografer</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Runner</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Creative Media</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Liaison Officer (LO)</span>
                                    <span class="bg-amber-50 text-amber-800 text-[11px] px-2 py-0.5 rounded-md font-semibold">+4 lainnya</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <a href="/cari-pengalaman/cerita-nada-festival-vol-3" class="block text-center w-full bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold py-2.5 rounded-full transition shadow-2xs">Lihat Detail →</a>
                    </div>
                </div>

                <!-- 2. TurunTangan Jakarta -->
                <div class="exp-card bg-white rounded-2xl border border-gray-100 p-4 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group"
                     data-title="turuntangan jakarta koordinator umum"
                     data-posisi="koordinator umum"
                     data-lokasi="jakarta"
                     data-tanggal="oktober"
                     data-kompensasi="paid">
                    <div>
                        <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#B91C1C] via-[#EA580C] to-[#F59E0B] p-3 flex flex-col justify-between">
                            <div class="flex justify-end relative z-10">
                                <button onclick="toggleExpBookmark(this)" class="w-7 h-7 rounded-full bg-white/90 text-gray-700 flex items-center justify-center shadow-xs hover:scale-105 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                </button>
                            </div>
                            <div class="relative z-10 text-center my-auto">
                                <div class="text-[9px] text-yellow-200 font-bold tracking-widest uppercase">DIBUKA!!</div>
                                <div class="font-black text-white text-base tracking-wide drop-shadow-md">RECRUITMENT KOORDINATOR</div>
                                <div class="text-[9px] text-white/90">TurunTangan Jakarta 2026-2027</div>
                            </div>
                            <div class="relative z-10">
                                <span class="inline-flex items-center gap-1 bg-[#ECFDF5] text-[#059669] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">Paid</span>
                            </div>
                        </div>

                        <div class="pt-3.5">
                            <div class="text-[11px] text-gray-400 font-medium">TurunTangan Jakarta</div>
                            <h3 class="font-bold text-gray-900 text-base leading-snug group-hover:text-[#5B0713] transition mt-0.5">TurunTangan Jakarta</h3>

                            <div class="space-y-1.5 mt-2.5 text-xs text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                    <span>12-18 Oktober 2026</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                    <span class="truncate">Jakarta</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[11px] mt-3 pt-2.5 border-t border-gray-100">
                                <span class="text-emerald-600 font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Rekrutmen Dibuka</span>
                                <span class="text-gray-400 truncate max-w-[140px]">E-Sertifikat, Konsumsi, +1 lainnya</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-[9px] font-bold tracking-wider text-gray-400 uppercase mb-1.5">DIVISI DIBUKA:</div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Koordinator Umum</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <a href="/cari-pengalaman/turuntangan-jakarta" class="block text-center w-full bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold py-2.5 rounded-full transition shadow-2xs">Lihat Detail →</a>
                    </div>
                </div>

                <!-- 3. Event Crew & Volunteer (Prasasti Selaras) -->
                <div class="exp-card bg-white rounded-2xl border border-gray-100 p-4 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group"
                     data-title="event crew volunteer prasasti selaras"
                     data-posisi="event crew registration usher runner liaison officer"
                     data-lokasi="jakarta jabodetabek"
                     data-tanggal="fleksibel"
                     data-kompensasi="unpaid">
                    <div>
                        <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#1E3A8A] via-[#3B82F6] to-[#1D4ED8] p-3 flex flex-col justify-between">
                            <div class="flex justify-end relative z-10">
                                <button onclick="toggleExpBookmark(this)" class="w-7 h-7 rounded-full bg-white/90 text-gray-700 flex items-center justify-center shadow-xs hover:scale-105 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                </button>
                            </div>
                            <div class="relative z-10 text-center my-auto">
                                <div class="font-serif italic text-emerald-300 text-2xl font-bold drop-shadow-md">Prasasti</div>
                                <div class="text-[10px] text-white/90 tracking-wider">truly serve you</div>
                            </div>
                            <div class="relative z-10">
                                <span class="inline-flex items-center gap-1 bg-[#F3E8FF] text-[#7E22CE] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">Unpaid</span>
                            </div>
                        </div>

                        <div class="pt-3.5">
                            <div class="text-[11px] text-gray-400 font-medium">Prasasti Selaras</div>
                            <h3 class="font-bold text-gray-900 text-base leading-snug group-hover:text-[#5B0713] transition mt-0.5">Event Crew & Volunteer</h3>

                            <div class="space-y-1.5 mt-2.5 text-xs text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                    <span>Project/Event Based</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                    <span class="truncate">Jabodetabek</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[11px] mt-3 pt-2.5 border-t border-gray-100">
                                <span class="text-emerald-600 font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Rekrutmen Dibuka</span>
                                <span class="text-gray-400">Event Crew</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-[9px] font-bold tracking-wider text-gray-400 uppercase mb-1.5">DIVISI DIBUKA:</div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Event Crew</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Registration / Usher</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Runner</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Liaison Officer (LO)</span>
                                    <span class="bg-amber-50 text-amber-800 text-[11px] px-2 py-0.5 rounded-md font-semibold">+4 lainnya</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <a href="/cari-pengalaman/event-crew-prasasti-selaras" class="block text-center w-full bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold py-2.5 rounded-full transition shadow-2xs">Lihat Detail →</a>
                    </div>
                </div>

                <!-- 4. Volunteer Crew Jakarta X Beauty 2026 -->
                <div class="exp-card bg-white rounded-2xl border border-gray-100 p-4 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group"
                     data-title="volunteer crew jakarta x beauty 2026 female daily"
                     data-posisi="sponsorship ticketing partnership marketing event crew"
                     data-lokasi="jakarta"
                     data-tanggal="desember"
                     data-kompensasi="paid">
                    <div>
                        <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#6B21A8] via-[#9333EA] to-[#C084FC] p-3 flex flex-col justify-between">
                            <div class="flex justify-end relative z-10">
                                <button onclick="toggleExpBookmark(this)" class="w-7 h-7 rounded-full bg-white/90 text-gray-700 flex items-center justify-center shadow-xs hover:scale-105 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                </button>
                            </div>
                            <div class="relative z-10 text-center my-auto">
                                <div class="text-[10px] text-purple-100 italic font-serif">Calling All</div>
                                <div class="font-serif text-white text-xl font-bold tracking-wide drop-shadow-md">Volunteers</div>
                            </div>
                            <div class="relative z-10">
                                <span class="inline-flex items-center gap-1 bg-[#ECFDF5] text-[#059669] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">Paid</span>
                            </div>
                        </div>

                        <div class="pt-3.5">
                            <div class="text-[11px] text-gray-400 font-medium">Female Daily Network</div>
                            <h3 class="font-bold text-gray-900 text-base leading-snug group-hover:text-[#5B0713] transition mt-0.5">Volunteer Crew Jakarta X Beauty 2026</h3>

                            <div class="space-y-1.5 mt-2.5 text-xs text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                    <span>3-6 Desember 2026</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                    <span class="truncate">Jakarta International Convention Center (JICC), Jakarta</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[11px] mt-3 pt-2.5 border-t border-gray-100">
                                <span class="text-emerald-600 font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Rekrutmen Dibuka</span>
                                <span class="text-gray-400 truncate max-w-[140px]">Fee, E-sertifikat, Konsumsi, +1 lainnya</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-[9px] font-bold tracking-wider text-gray-400 uppercase mb-1.5">DIVISI DIBUKA:</div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Sponsorship</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Ticketing</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Partnership</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Marketing</span>
                                    <span class="bg-amber-50 text-amber-800 text-[11px] px-2 py-0.5 rounded-md font-semibold">+6 lainnya</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <a href="/cari-pengalaman/volunteer-crew-jakarta-x-beauty-2026" class="block text-center w-full bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold py-2.5 rounded-full transition shadow-2xs">Lihat Detail →</a>
                    </div>
                </div>

                <!-- 5. PESTASIC 2027 -->
                <div class="exp-card bg-white rounded-2xl border border-gray-100 p-4 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group"
                     data-title="pestasic 2027 festival musik cirebon"
                     data-posisi="dokumentasi usher ticketing crowd control liaison officer"
                     data-lokasi="cirebon"
                     data-tanggal="oktober"
                     data-kompensasi="paid">
                    <div>
                        <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#0284C7] via-[#0EA5E9] to-[#0369A1] p-3 flex flex-col justify-between">
                            <div class="flex justify-end relative z-10">
                                <button onclick="toggleExpBookmark(this)" class="w-7 h-7 rounded-full bg-white/90 text-gray-700 flex items-center justify-center shadow-xs hover:scale-105 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                </button>
                            </div>
                            <div class="relative z-10 text-center my-auto">
                                <div class="font-black text-yellow-300 text-xl tracking-wider drop-shadow-md">pestasic</div>
                                <div class="text-[10px] text-white font-semibold tracking-wider uppercase">CIREBON</div>
                            </div>
                            <div class="relative z-10">
                                <span class="inline-flex items-center gap-1 bg-[#ECFDF5] text-[#059669] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">Paid</span>
                            </div>
                        </div>

                        <div class="pt-3.5">
                            <div class="text-[11px] text-gray-400 font-medium">Pestasic</div>
                            <h3 class="font-bold text-gray-900 text-base leading-snug group-hover:text-[#5B0713] transition mt-0.5">PESTASIC 2027</h3>

                            <div class="space-y-1.5 mt-2.5 text-xs text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                    <span>Registrasi: 22-31 Oktober 2026</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                    <span class="truncate">Cirebon dan sekitarnya</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[11px] mt-3 pt-2.5 border-t border-gray-100">
                                <span class="text-emerald-600 font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Rekrutmen Dibuka</span>
                                <span class="text-gray-400 truncate max-w-[140px]">Fee, Sertifikat & Konsumsi</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-[9px] font-bold tracking-wider text-gray-400 uppercase mb-1.5">DIVISI DIBUKA:</div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Dokumentasi</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Usher</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Ticketing</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Crowd Control</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Liaison Officer (LO)</span>
                                    <span class="bg-amber-50 text-amber-800 text-[11px] px-2 py-0.5 rounded-md font-semibold">+2 lainnya</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <a href="/cari-pengalaman/pestasic-2027" class="block text-center w-full bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold py-2.5 rounded-full transition shadow-2xs">Lihat Detail →</a>
                    </div>
                </div>

                <!-- 6. ANTHEMS OF OUR YOUTH -->
                <div class="exp-card bg-white rounded-2xl border border-gray-100 p-4 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group"
                     data-title="anthems of our youth halloween edition"
                     data-posisi="registrasi logistik keamanan runner konsumsi liaison officer"
                     data-lokasi="pamulang"
                     data-tanggal="oktober"
                     data-kompensasi="unpaid">
                    <div>
                        <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#18181B] via-[#3F3F46] to-[#991B1B] p-3 flex flex-col justify-between">
                            <div class="flex justify-end relative z-10">
                                <button onclick="toggleExpBookmark(this)" class="w-7 h-7 rounded-full bg-white/90 text-gray-700 flex items-center justify-center shadow-xs hover:scale-105 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                </button>
                            </div>
                            <div class="relative z-10 text-center my-auto">
                                <div class="font-black text-red-500 text-base tracking-tight drop-shadow-md">ANTHEMS OF OUR YOUTH</div>
                                <div class="text-[9px] text-amber-200 tracking-widest uppercase mt-0.5">Halloween Edition</div>
                            </div>
                            <div class="relative z-10">
                                <span class="inline-flex items-center gap-1 bg-[#F3E8FF] text-[#7E22CE] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">Unpaid</span>
                            </div>
                        </div>

                        <div class="pt-3.5">
                            <div class="text-[11px] text-gray-400 font-medium">Diselestial.Gomiles</div>
                            <h3 class="font-bold text-gray-900 text-base leading-snug group-hover:text-[#5B0713] transition mt-0.5">ANTHEMS OF OUR YOUTH</h3>

                            <div class="space-y-1.5 mt-2.5 text-xs text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                    <span>31 Oktober 2026</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                    <span class="truncate">Kopi Solusinya, Pamulang</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[11px] mt-3 pt-2.5 border-t border-gray-100">
                                <span class="text-amber-600 font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Segera Ditutup</span>
                                <span class="text-gray-400 truncate max-w-[140px]">Sertifikat & Konsumsi</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-[9px] font-bold tracking-wider text-gray-400 uppercase mb-1.5">DIVISI DIBUKA:</div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Registrasi</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Logistik</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Keamanan</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Runner</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Konsumsi</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Liaison Officer (LO)</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <a href="/cari-pengalaman/anthems-of-our-youth" class="block text-center w-full bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold py-2.5 rounded-full transition shadow-2xs">Lihat Detail →</a>
                    </div>
                </div>

                <!-- 7. Jogja Cultural Wellness Festival 2026 -->
                <div class="exp-card bg-white rounded-2xl border border-gray-100 p-4 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group"
                     data-title="jogja cultural wellness festival 2026 yogyakarta"
                     data-posisi="liaison officer dokumentasi tenant usher registrasi"
                     data-lokasi="yogyakarta"
                     data-tanggal="november"
                     data-kompensasi="unpaid">
                    <div>
                        <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#1E293B] via-[#334155] to-[#0F172A] p-3 flex flex-col justify-between">
                            <div class="flex justify-end relative z-10">
                                <button onclick="toggleExpBookmark(this)" class="w-7 h-7 rounded-full bg-white/90 text-gray-700 flex items-center justify-center shadow-xs hover:scale-105 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                </button>
                            </div>
                            <div class="relative z-10 text-center my-auto">
                                <div class="text-[9px] text-amber-200 uppercase tracking-widest font-semibold">Cultural Wellness</div>
                                <div class="font-bold text-white text-sm tracking-wide mt-0.5">JOGJA FESTIVAL CREW</div>
                            </div>
                            <div class="relative z-10">
                                <span class="inline-flex items-center gap-1 bg-[#F3E8FF] text-[#7E22CE] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">Unpaid</span>
                            </div>
                        </div>

                        <div class="pt-3.5">
                            <div class="text-[11px] text-gray-400 font-medium">Jogja Cultural Wellness Festival</div>
                            <h3 class="font-bold text-gray-900 text-base leading-snug group-hover:text-[#5B0713] transition mt-0.5">Jogja Cultural Wellness Festival 2026</h3>

                            <div class="space-y-1.5 mt-2.5 text-xs text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                    <span>6-8 November 2026</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                    <span class="truncate">Loman Park Hotel, Yogyakarta</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[11px] mt-3 pt-2.5 border-t border-gray-100">
                                <span class="text-emerald-600 font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Rekrutmen Dibuka</span>
                                <span class="text-gray-400 truncate max-w-[140px]">Konsumsi, Akses, Sertifikat, +1 lainnya</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-[9px] font-bold tracking-wider text-gray-400 uppercase mb-1.5">DIVISI DIBUKA:</div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Liaison Officer (LO)</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Dokumentasi</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Tenant</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Usher</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Registrasi</span>
                                    <span class="bg-amber-50 text-amber-800 text-[11px] px-2 py-0.5 rounded-md font-semibold">+4 lainnya</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <a href="/cari-pengalaman/jogja-cultural-wellness-festival-2026" class="block text-center w-full bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold py-2.5 rounded-full transition shadow-2xs">Lihat Detail →</a>
                    </div>
                </div>

                <!-- 8. Volunteer GSI Youth Fest 2026 -->
                <div class="exp-card bg-white rounded-2xl border border-gray-100 p-4 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group"
                     data-title="volunteer gsi youth fest 2026 gerakan satu indonesia solo"
                     data-posisi="crew event dokumentasi event crew"
                     data-lokasi="solo"
                     data-tanggal="november"
                     data-kompensasi="paid">
                    <div>
                        <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#0284C7] via-[#38BDF8] to-[#EAB308] p-3 flex flex-col justify-between">
                            <div class="flex justify-end relative z-10">
                                <button onclick="toggleExpBookmark(this)" class="w-7 h-7 rounded-full bg-white/90 text-gray-700 flex items-center justify-center shadow-xs hover:scale-105 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                </button>
                            </div>
                            <div class="relative z-10 text-center my-auto">
                                <div class="font-black text-yellow-300 text-lg tracking-wider drop-shadow-md">GSI YOUTH FEST</div>
                                <div class="text-[9px] text-white font-bold uppercase tracking-widest">MEMBANGUN NEGERI</div>
                            </div>
                            <div class="relative z-10">
                                <span class="inline-flex items-center gap-1 bg-[#ECFDF5] text-[#059669] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">Paid</span>
                            </div>
                        </div>

                        <div class="pt-3.5">
                            <div class="text-[11px] text-gray-400 font-medium">Gerakan Satu Indonesia</div>
                            <h3 class="font-bold text-gray-900 text-base leading-snug group-hover:text-[#5B0713] transition mt-0.5">Volunteer GSI Youth Fest 2026</h3>

                            <div class="space-y-1.5 mt-2.5 text-xs text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                    <span>8 November 2026</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                    <span class="truncate">GOR Manahan, Solo</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[11px] mt-3 pt-2.5 border-t border-gray-100">
                                <span class="text-emerald-600 font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Rekrutmen Dibuka</span>
                                <span class="text-gray-400 truncate max-w-[140px]">E-Sertifikat, Konsumsi, +1 lainnya</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-[9px] font-bold tracking-wider text-gray-400 uppercase mb-1.5">DIVISI DIBUKA:</div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Crew Event</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Dokumentasi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <a href="/cari-pengalaman/volunteer-gsi-youth-fest-2026" class="block text-center w-full bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold py-2.5 rounded-full transition shadow-2xs">Lihat Detail →</a>
                    </div>
                </div>

                <!-- 9. Open Volunteer Special Mega Damkar -->
                <div class="exp-card bg-white rounded-2xl border border-gray-100 p-4 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group"
                     data-title="open volunteer special mega damkar bramanthea focus"
                     data-posisi="event crew registrasi liaison officer konsumsi logistik keamanan"
                     data-lokasi="jakarta"
                     data-tanggal="oktober"
                     data-kompensasi="contribution">
                    <div>
                        <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#0F766E] via-[#0EA5E9] to-[#F59E0B] p-3 flex flex-col justify-between">
                            <div class="flex justify-end relative z-10">
                                <button onclick="toggleExpBookmark(this)" class="w-7 h-7 rounded-full bg-white/90 text-gray-700 flex items-center justify-center shadow-xs hover:scale-105 transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/></svg>
                                </button>
                            </div>
                            <div class="relative z-10 text-center my-auto">
                                <div class="inline-block bg-rose-600 text-white text-[9px] font-bold px-2 py-0.5 rounded uppercase mb-1">Tersisa 15 Kuota</div>
                                <div class="font-bold text-white text-sm tracking-wide drop-shadow-md">MEGA DAMKAR VOLUNTEER</div>
                            </div>
                            <div class="relative z-10">
                                <span class="inline-flex items-center gap-1 bg-[#FFE4E6] text-[#BE123C] text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">Contribution Fee</span>
                            </div>
                        </div>

                        <div class="pt-3.5">
                            <div class="text-[11px] text-gray-400 font-medium">Bramanthea Focus</div>
                            <h3 class="font-bold text-gray-900 text-base leading-snug group-hover:text-[#5B0713] transition mt-0.5 line-clamp-1">Open Volunteer Special Mega Damkar...</h3>

                            <div class="space-y-1.5 mt-2.5 text-xs text-gray-600">
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                    <span>25 Oktober 2026</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/></svg>
                                    <span class="truncate">SUDIN Damkar Jakarta Timur</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between text-[11px] mt-3 pt-2.5 border-t border-gray-100">
                                <span class="text-amber-600 font-semibold flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Tersisa 15 Kuota</span>
                                <span class="text-gray-400 truncate max-w-[140px]">E-Sertifikat, Makan Siang, +2 lainnya</span>
                            </div>

                            <div class="mt-3">
                                <div class="text-[9px] font-bold tracking-wider text-gray-400 uppercase mb-1.5">DIVISI DIBUKA:</div>
                                <div class="flex flex-wrap gap-1.5">
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Event Crew</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Registrasi</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Liaison Officer (LO)</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Konsumsi</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Logistik</span>
                                    <span class="bg-gray-100 text-gray-700 text-[11px] px-2 py-0.5 rounded-md font-medium">Keamanan</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="pt-4">
                        <a href="/cari-pengalaman/open-volunteer-special-mega-damkar" class="block text-center w-full bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold py-2.5 rounded-full transition shadow-2xs">Lihat Detail →</a>
                    </div>
                </div>

            </div>

            <!-- Empty Search Callout Banner (Always visible at bottom or when empty) -->
            <div class="mt-12 bg-[#FFF5F6] border border-[#FCE7E9] rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-start sm:items-center gap-3.5">
                    <div class="w-10 h-10 rounded-full bg-white text-[#991B1B] flex items-center justify-center shrink-0 shadow-2xs border border-rose-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-xs sm:text-sm">Belum menemukan posisi yang sesuai minatmu?</h4>
                        <p class="text-[11px] sm:text-xs text-gray-500 mt-0.5">Coba atur ulang kata kunci atau filter pencarian untuk melihat seluruh lowongan kepanitiaan dan relawan lainnya.</p>
                    </div>
                </div>
                <button onclick="resetAllFilters()" class="bg-white hover:bg-gray-50 text-gray-800 border border-gray-200 font-semibold text-xs px-4 py-2.5 rounded-xl transition shadow-2xs shrink-0">
                    Reset Semua Filter
                </button>
            </div>

            <!-- Pagination Bar -->
            <div class="mt-8 pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500">
                <div>
                    Halaman 1 dari 8
                </div>
                <div class="flex items-center gap-1.5 font-medium">
                    <button class="w-8 h-8 rounded-lg border border-gray-200 flex items-center justify-center hover:bg-gray-50 text-gray-400 cursor-not-allowed">‹</button>
                    <button class="w-8 h-8 rounded-lg bg-[#5B0713] text-white flex items-center justify-center font-bold shadow-xs">1</button>
                    <button class="w-8 h-8 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-700 flex items-center justify-center">2</button>
                    <button class="w-8 h-8 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-700 flex items-center justify-center">3</button>
                    <span class="px-1 text-gray-400">...</span>
                    <button class="w-8 h-8 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-700 flex items-center justify-center">8</button>
                    <button class="w-8 h-8 rounded-lg border border-gray-200 hover:bg-gray-50 text-gray-700 flex items-center justify-center">›</button>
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

    <!-- Apply Modal -->
    <div id="apply-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative">
            <button onclick="closeApplyModal()" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <div class="text-[11px] font-bold text-[#991B1B] uppercase tracking-wider mb-1">LAMARAN KEPANITIAAN / VOLUNTEER</div>
            <h3 id="apply-modal-title" class="text-xl font-bold text-gray-900">Posisi Volunteer</h3>

            <form onsubmit="submitApplication(event)" class="mt-5 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" required placeholder="Masukkan nama lengkap Anda" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Email & WhatsApp</label>
                    <input type="text" required placeholder="nama@email.com / 0812xxx" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Divisi Pilihan</label>
                    <input type="text" required placeholder="Contoh: Liaison Officer / Event Crew" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                </div>
                <button type="submit" class="w-full bg-[#5B0713] hover:bg-[#46040D] text-white font-bold text-xs sm:text-sm py-3 rounded-full transition shadow-sm">
                    Kirim Lamaran
                </button>
            </form>
        </div>
    </div>

    <!-- Toast -->
    <div id="exp-toast" class="fixed bottom-6 right-6 z-50 hidden bg-gray-900 text-white text-xs font-medium px-4 py-3 rounded-xl shadow-lg"></div>

    <script>
        const expSearchInput = document.getElementById('exp-search-input');
        const expSearchBtn = document.getElementById('exp-search-btn');
        const filterPosisi = document.getElementById('filter-posisi');
        const filterLokasi = document.getElementById('filter-lokasi');
        const filterTanggal = document.getElementById('filter-tanggal');
        const filterKompensasi = document.getElementById('filter-kompensasi');
        const expSort = document.getElementById('exp-sort');
        const expGrid = document.getElementById('exp-grid');
        const expCards = document.querySelectorAll('.exp-card');
        const expCount = document.getElementById('exp-count');

        function applyExpFilters() {
            const q = (expSearchInput.value || '').trim().toLowerCase();
            const pos = filterPosisi.value.toLowerCase();
            const lok = filterLokasi.value.toLowerCase();
            const tgl = filterTanggal.value.toLowerCase();
            const komp = filterKompensasi.value.toLowerCase();

            let count = 0;

            expCards.forEach(card => {
                const title = (card.dataset.title || '').toLowerCase();
                const cPos = (card.dataset.posisi || '').toLowerCase();
                const cLok = (card.dataset.lokasi || '').toLowerCase();
                const cTgl = (card.dataset.tanggal || '').toLowerCase();
                const cKomp = (card.dataset.kompensasi || '').toLowerCase();

                const matchQ = !q || title.includes(q) || cPos.includes(q) || cLok.includes(q);
                const matchPos = pos === 'semua' || cPos.includes(pos);
                const matchLok = lok === 'semua' || cLok.includes(lok);
                const matchTgl = tgl === 'semua' || cTgl.includes(tgl);
                const matchKomp = komp === 'semua' || cKomp === komp;

                if (matchQ && matchPos && matchLok && matchTgl && matchKomp) {
                    card.style.display = 'flex';
                    count++;
                } else {
                    card.style.display = 'none';
                }
            });

            expCount.textContent = count;
        }

        function quickSearch(keyword) {
            expSearchInput.value = keyword;
            applyExpFilters();
        }

        function resetAllFilters() {
            expSearchInput.value = '';
            filterPosisi.value = 'semua';
            filterLokasi.value = 'semua';
            filterTanggal.value = 'semua';
            filterKompensasi.value = 'semua';
            applyExpFilters();
        }

        expSearchInput.addEventListener('input', applyExpFilters);
        expSearchBtn.addEventListener('click', applyExpFilters);
        filterPosisi.addEventListener('change', applyExpFilters);
        filterLokasi.addEventListener('change', applyExpFilters);
        filterTanggal.addEventListener('change', applyExpFilters);
        filterKompensasi.addEventListener('change', applyExpFilters);

        expSort.addEventListener('change', function () {
            const val = this.value;
            const arr = Array.from(expCards);
            if (val === 'paid') {
                arr.sort((a, b) => {
                    const aPaid = a.dataset.kompensasi === 'paid' ? 0 : 1;
                    const bPaid = b.dataset.kompensasi === 'paid' ? 0 : 1;
                    return aPaid - bPaid;
                });
            } else if (val === 'title') {
                arr.sort((a, b) => (a.dataset.title || '').localeCompare(b.dataset.title || ''));
            }
            arr.forEach(c => expGrid.appendChild(c));
        });

        function toggleExpBookmark(btn) {
            const svg = btn.querySelector('svg');
            if (svg.getAttribute('fill') === 'currentColor') {
                svg.setAttribute('fill', 'none');
                btn.classList.remove('text-[#5B0713]');
                showExpToast('Dihapus dari lowongan tersimpan');
            } else {
                svg.setAttribute('fill', 'currentColor');
                btn.classList.add('text-[#5B0713]');
                showExpToast('Lowongan disimpan!');
            }
        }

        function openApplyModal(title) {
            document.getElementById('apply-modal-title').textContent = title;
            const modal = document.getElementById('apply-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeApplyModal() {
            const modal = document.getElementById('apply-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function submitApplication(e) {
            e.preventDefault();
            closeApplyModal();
            showExpToast('Lamaran berhasil dikirim! Cek dashboard untuk info selanjutnya.');
        }

        function showExpToast(msg) {
            const t = document.getElementById('exp-toast');
            t.textContent = msg;
            t.classList.remove('hidden');
            setTimeout(() => t.classList.add('hidden'), 3000);
        }
    </script>


    @include("partials.submit-event-modal")
</body>
</html>
