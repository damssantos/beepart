<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $event['title'] }} - Detail Kegiatan | BePart</title>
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
            background-color: #FAFAFA;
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
<body class="bg-[#FAFAFA] text-gray-800 antialiased selection:bg-[#5B0713] selection:text-white">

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

    <!-- Main Container -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-20">

        <!-- ================= BREADCRUMB & TOP ACTION BAR ================= -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-5 text-xs">
            <div class="flex flex-wrap items-center gap-2 text-gray-500">
                <a href="/cari-kegiatan" class="inline-flex items-center gap-1.5 font-semibold text-gray-700 hover:text-[#5B0713] transition mr-2">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                    </svg>
                    <span>Kembali ke Cari Kegiatan</span>
                </a>
                <span class="text-gray-300">|</span>
                <a href="/" class="hover:text-[#5B0713] transition">Beranda</a>
                <span class="text-gray-300">›</span>
                <a href="/cari-kegiatan" class="hover:text-[#5B0713] transition">Cari Kegiatan</a>
                <span class="text-gray-300">›</span>
                <span class="text-gray-900 font-semibold truncate max-w-[220px] sm:max-w-xs">{{ $event['title'] }}</span>
            </div>

            <div class="flex items-center gap-2.5">
                <button onclick="shareEvent()" class="inline-flex items-center gap-1.5 bg-white border border-gray-200 hover:border-gray-300 text-gray-700 font-medium px-3 py-1.5 rounded-full transition shadow-2xs">
                    <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314m0 0a2.25 2.25 0 103.935 2.186 2.25 2.25 0 00-3.935-2.186zm0-12.814a2.25 2.25 0 103.933-2.185 2.25 2.25 0 00-3.933 2.185z"/>
                    </svg>
                    <span>Bagikan</span>
                </button>
                <span class="bg-[#FEE2E2]/80 text-[#991B1B] font-bold text-[11px] px-3 py-1.5 rounded-full tracking-wider">
                    EVENT ID: {{ $event['id'] }}
                </span>
            </div>
        </div>

        <!-- ================= HERO BANNER & OVERLAPPING CARD ================= -->
        <section class="mb-10">
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden pb-6">
                <!-- Banner Image Area -->
                <div class="relative w-full h-64 sm:h-80 lg:h-[340px] bg-gradient-to-br {{ $event['banner_gradient'] }} p-6 sm:p-8 flex flex-col justify-between">
                    @if(!empty($event['thumbnail']))
                        <img src="{{ $event['thumbnail'] }}" alt="{{ $event['title'] }}" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-black/30"></div>
                    @endif
                    <!-- Decorative subtle pattern -->
                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.12)_0,transparent_60%)] pointer-events-none"></div>

                    <!-- Top Bar inside Banner -->
                    <div class="flex items-center justify-between relative z-10">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="bg-[#FFE4E6] text-[#991B1B] text-[11px] font-bold px-3 py-1 rounded-full shadow-xs">
                                {{ $event['category'] }}
                            </span>
                            <span class="bg-[#FEF3C7] text-[#92400E] text-[11px] font-bold px-3 py-1 rounded-full shadow-xs">
                                {{ $event['sub_tag'] }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2">
                            <button id="bookmark-btn" onclick="toggleBookmark()" title="Simpan Kegiatan" class="w-9 h-9 rounded-full bg-white/95 hover:bg-white text-gray-700 flex items-center justify-center shadow-sm transition">
                                <svg id="bookmark-icon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.593 3.322c1.1.128 1.907 1.077 1.907 2.185V21L12 17.25 4.5 21V5.507c0-1.108.806-2.057 1.907-2.185a48.507 48.507 0 0111.186 0z"/>
                                </svg>
                            </button>
                            <button onclick="shareEvent()" title="Bagikan Kegiatan" class="w-9 h-9 rounded-full bg-white/95 hover:bg-white text-gray-700 flex items-center justify-center shadow-sm transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314m0 0a2.25 2.25 0 103.935 2.186 2.25 2.25 0 00-3.935-2.186zm0-12.814a2.25 2.25 0 103.933-2.185 2.25 2.25 0 00-3.933 2.185z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Center Banner Artwork -->
                    <div class="relative z-10 my-auto max-w-2xl pb-6">
                        <span class="inline-block bg-white/15 backdrop-blur-xs border border-white/20 text-white text-xs font-semibold px-3 py-1 rounded-md mb-3">
                            {{ $event['banner_badge'] }}
                        </span>
                        <h2 class="font-serif-title italic text-2xl sm:text-4xl lg:text-[42px] text-white/95 font-bold leading-tight drop-shadow-sm">
                            {{ $event['banner_title'] }}
                        </h2>
                    </div>

                    <!-- Decorative Organizer Stamp on Right -->
                    <div class="hidden sm:flex items-center gap-3 absolute right-8 top-1/2 -translate-y-1/2 opacity-80 pointer-events-none">
                        <div class="text-right text-white/80">
                            <div class="text-xs font-serif tracking-widest uppercase">{{ $event['organizer'] }}</div>
                            <div class="text-[10px] text-white/60">{{ $event['location'] }}</div>
                        </div>
                    </div>
                </div>

                <!-- Overlapping White Info Card -->
                <div class="relative z-20 -mt-12 mx-4 sm:mx-8 bg-white rounded-2xl p-5 sm:p-7 shadow-lg border border-gray-100">
                    <div class="flex flex-col md:flex-row md:items-start justify-between gap-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2 text-xs">
                                <span class="inline-flex items-center gap-1.5 bg-[#FEE2E2] text-[#991B1B] font-bold px-3 py-1 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-[#991B1B]"></span>
                                    Diselenggarakan oleh {{ $event['organizer'] }}
                                </span>
                                <span class="text-gray-400">Kolaborasi: {{ $event['collaboration'] }}</span>
                            </div>
                            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-3 tracking-tight">
                                {{ $event['title'] }}
                            </h1>
                        </div>

                        <div class="md:text-right shrink-0">
                            <div class="text-[11px] text-gray-400 font-medium">Biaya Partisipasi</div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-[#5B0713] mt-0.5">
                                {{ $event['price'] }} <span class="text-xs font-normal text-gray-500">{{ $event['price_unit'] }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- 4 Info Pills Grid -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 mt-6">
                        <!-- Tanggal -->
                        <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50/80 border border-gray-100">
                            <div class="w-9 h-9 rounded-lg bg-[#FEE2E2] text-[#991B1B] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-[10px] text-gray-400 font-medium">Tanggal</div>
                                <div class="text-xs font-bold text-gray-800 truncate">{{ $event['date'] }}</div>
                            </div>
                        </div>

                        <!-- Waktu -->
                        <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50/80 border border-gray-100">
                            <div class="w-9 h-9 rounded-lg bg-[#FEF3C7] text-[#B45309] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-[10px] text-gray-400 font-medium">Waktu</div>
                                <div class="text-xs font-bold text-gray-800 truncate">{{ $event['time'] }}</div>
                            </div>
                        </div>

                        <!-- Lokasi -->
                        <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50/80 border border-gray-100">
                            <div class="w-9 h-9 rounded-lg bg-[#FCE7F3] text-[#BE185D] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-[10px] text-gray-400 font-medium">Lokasi</div>
                                <div class="text-xs font-bold text-gray-800 truncate">{{ $event['location'] }}</div>
                            </div>
                        </div>

                        <!-- Kategori -->
                        <div class="flex items-center gap-3 p-3 rounded-xl bg-gray-50/80 border border-gray-100">
                            <div class="w-9 h-9 rounded-lg bg-[#ECFDF5] text-[#059669] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-[10px] text-gray-400 font-medium">Kategori</div>
                                <div class="text-xs font-bold text-gray-800 truncate">{{ $event['category_full'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- ================= MAIN 2-COLUMN DETAILS AREA ================= -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start mb-20">

            <!-- Left Column (8 Cols) -->
            <div class="lg:col-span-8 space-y-6">

                <!-- Tab Navigation Bar -->
                <div class="bg-white rounded-2xl p-2 border border-gray-100 shadow-2xs flex flex-wrap items-center gap-2">
                    <a href="#tentang-acara" onclick="setActiveTab(this)" class="detail-tab px-4 py-2 rounded-xl text-xs font-semibold text-gray-600 hover:text-gray-900 transition">Ringkasan</a>
                    <a href="#tentang-acara" onclick="setActiveTab(this)" class="detail-tab px-4 py-2 rounded-xl text-xs font-semibold bg-[#5B0713] text-white shadow-2xs transition">Tentang Acara</a>
                    <a href="#aktivitas-kegiatan" onclick="setActiveTab(this)" class="detail-tab px-4 py-2 rounded-xl text-xs font-semibold text-gray-600 hover:text-gray-900 transition">Aktivitas</a>
                    <a href="#benefit-peserta" onclick="setActiveTab(this)" class="detail-tab px-4 py-2 rounded-xl text-xs font-semibold text-gray-600 hover:text-gray-900 transition">Benefit</a>
                </div>

                <!-- Card: Tentang Acara -->
                <div id="tentang-acara" class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs scroll-mt-24">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-3">Tentang Acara</h2>
                    <p class="text-xs sm:text-sm text-gray-600 leading-relaxed">
                        {{ $event['about'] }}
                    </p>

                    <!-- 3 Highlight Cards -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                        @foreach($event['highlights'] as $item)
                            <div class="rounded-2xl p-4 border {{ $item['bg'] }}">
                                <div class="w-8 h-8 rounded-lg bg-white flex items-center justify-center {{ $item['icon_color'] }} shadow-2xs mb-3">
                                    @if($item['icon'] === 'paint')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.53 16.122a3 3 0 00-5.78 1.128 2.25 2.25 0 01-2.4 2.245 4.5 4.5 0 008.4-2.245c0-.399-.078-.78-.22-1.128zm0 0a15.998 15.998 0 003.388-1.62m-5.043-.025a15.994 15.994 0 011.622-3.395m3.42 3.42a15.995 15.995 0 004.764-4.648l3.876-5.814a1.151 1.151 0 00-1.597-1.597L14.146 6.32a15.996 15.996 0 00-4.649 4.763m3.42 3.42a6.776 6.776 0 00-3.42-3.42"/>
                                        </svg>
                                    @elseif($item['icon'] === 'tools')
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17L17.25 21A2.652 2.652 0 0021 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 11-3.586-3.586l6.837-5.63m5.108-.233c.55-.164 1.163-.188 1.743-.14a4.5 4.5 0 004.486-6.336l-3.276 3.277a3.004 3.004 0 01-2.25-2.25l3.276-3.276a4.5 4.5 0 00-6.336 4.486c.091 1.076-.071 2.264-.904 2.95l-.102.085m-1.745 1.437L5.909 7.5H4.5L2.25 3.75l1.5-1.5L7.5 4.5v1.409l4.26 4.26m-1.745 1.437l1.745-1.437m6.615 8.206L15.75 15.75M4.867 19.125h.008v.008h-.008v-.008z"/>
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.004-9.375a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM12 11.25a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z"/>
                                        </svg>
                                    @endif
                                </div>
                                <h3 class="font-bold text-gray-900 text-sm mb-1">{{ $item['title'] }}</h3>
                                <p class="text-[11px] text-gray-600 leading-relaxed">{{ $item['desc'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Card: Aktivitas Workshop / Kegiatan -->
                <div id="aktivitas-kegiatan" class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs scroll-mt-24">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-5">{{ $event['activities_title'] }}</h2>
                    <div class="space-y-3.5">
                        @foreach($event['activities'] as $index => $activity)
                            <div class="flex items-start gap-4 p-4 rounded-2xl bg-[#FFF8F8] border border-rose-100/70">
                                <div class="w-7 h-7 rounded-full bg-[#FFE4E6] text-[#991B1B] font-bold text-xs flex items-center justify-center shrink-0 mt-0.5">
                                    {{ $index + 1 }}
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-900 text-xs sm:text-sm">{{ $activity['title'] }}</h4>
                                    <p class="text-xs text-gray-600 mt-1 leading-relaxed">{{ $activity['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Card: Benefit Peserta -->
                <div id="benefit-peserta" class="bg-white rounded-3xl p-6 sm:p-8 border border-gray-100 shadow-xs scroll-mt-24">
                    <h2 class="text-lg sm:text-xl font-bold text-gray-900 mb-5">Benefit Peserta</h2>
                    <div class="space-y-3">
                        @foreach($event['benefits'] as $benefit)
                            <div class="flex items-center gap-3 p-3.5 rounded-xl border border-gray-100 bg-gray-50/40">
                                <div class="w-5 h-5 rounded-full bg-[#FEE2E2] text-[#991B1B] flex items-center justify-center shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                    </svg>
                                </div>
                                <span class="text-xs sm:text-sm text-gray-700">{{ $benefit }}</span>
                            </div>
                        @endforeach
                    </div>
                    @if(!empty($event['note']))
                        <p class="text-[11px] text-gray-400 italic mt-4">
                            {{ $event['note'] }}
                        </p>
                    @endif
                </div>

            </div>

            <!-- Right Column (4 Cols - Sticky Sidebar) -->
            <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">

                <!-- Price & CTA Registration Card -->
                <div class="bg-white rounded-3xl p-6 border border-gray-100 shadow-sm">
                    <div class="text-[10px] font-bold tracking-wider uppercase text-gray-400">BIAYA PARTISIPASI</div>
                    <div class="flex items-baseline gap-1 mt-1">
                        <span class="text-3xl font-extrabold text-[#5B0713]">{{ $event['price'] }}</span>
                        <span class="text-xs text-gray-500 font-medium">{{ $event['price_unit'] }}</span>
                    </div>
                    <p class="text-[11px] text-gray-500 mt-1.5 leading-relaxed">
                        {{ $event['includes'] }}
                    </p>

                    <div class="space-y-3.5 my-5 py-5 border-y border-gray-100 text-xs">
                        <div class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-[#991B1B] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                            </svg>
                            <div>
                                <div class="font-bold text-gray-900">{{ $event['date'] }}</div>
                                <div class="text-gray-500 text-[11px]">{{ $event['time'] }}</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-[#991B1B] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                            </svg>
                            <div>
                                <div class="font-bold text-gray-900">{{ $event['location'] }}</div>
                                <div class="text-gray-500 text-[11px]">{{ $event['location_full'] }}</div>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <svg class="w-4 h-4 text-[#991B1B] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                            <div>
                                <div class="font-bold text-gray-900">{{ $event['organizer'] }}</div>
                                <div class="text-gray-500 text-[11px]">{{ $event['organizer_role'] }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Buttons -->
                    <div class="space-y-2.5">
                        <button onclick="openRegisterModal()" class="w-full bg-[#5B0713] hover:bg-[#46040D] text-white font-bold text-xs sm:text-sm py-3 rounded-full transition shadow-sm flex items-center justify-center gap-2">
                            <span>Daftar Kegiatan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </button>

                        <button onclick="shareEvent()" class="w-full bg-white hover:bg-gray-50 text-gray-700 font-semibold text-xs py-2.5 rounded-full border border-gray-200 transition flex items-center justify-center gap-2">
                            <svg class="w-3.5 h-3.5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.283.696.283 1.093s-.103.77-.283 1.093m0-2.186l9.566-5.314m-9.566 7.5l9.566 5.314m0 0a2.25 2.25 0 103.935 2.186 2.25 2.25 0 00-3.935-2.186zm0-12.814a2.25 2.25 0 103.933-2.185 2.25 2.25 0 00-3.933 2.185z"/>
                            </svg>
                            <span>Bagikan Kegiatan</span>
                        </button>
                    </div>

                    <!-- Contact Box -->
                    <div class="mt-4 p-3.5 rounded-2xl bg-[#FFF8F8] border border-rose-100/80 text-[11px]">
                        <div class="font-bold text-[#991B1B] flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                            </svg>
                            <span>WhatsApp: {{ $event['whatsapp'] }}</span>
                        </div>
                        <p class="text-gray-500 mt-1">{{ $event['contact_note'] }}</p>
                    </div>
                </div>

                <!-- Documentation Preview Card 1 -->
                <div class="bg-white rounded-3xl p-4 border border-gray-100 shadow-xs">
                    <div class="w-full aspect-[16/10] rounded-2xl overflow-hidden bg-gradient-to-br {{ $event['banner_gradient'] }} p-4 flex flex-col items-center justify-center text-center relative">
                        <div class="absolute inset-0 bg-black/20"></div>
                        <div class="relative z-10 w-12 h-12 rounded-full bg-white/15 backdrop-blur-xs flex items-center justify-center text-white mb-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                            </svg>
                        </div>
                        <span class="relative z-10 text-xs font-bold text-white/95">{{ $event['category'] }} Highlight</span>
                    </div>
                    <p class="text-[11px] text-gray-500 text-center mt-3 leading-relaxed">
                        {{ $event['doc_caption_1'] }}
                    </p>
                </div>

                <!-- Documentation Preview Card 2 -->
                <div class="bg-white rounded-3xl p-4 border border-gray-100 shadow-xs">
                    <div class="w-full aspect-[16/10] rounded-2xl overflow-hidden bg-gradient-to-tr from-[#3B0A10] via-[#680D14] to-[#991B1B] p-4 flex flex-col items-center justify-center text-center relative">
                        <div class="relative z-10 w-12 h-12 rounded-full bg-white/15 backdrop-blur-xs flex items-center justify-center text-white mb-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z"/>
                            </svg>
                        </div>
                        <span class="relative z-10 text-xs font-bold text-white/95">{{ $event['organizer'] }} Gallery</span>
                    </div>
                    <div class="text-center mt-3">
                        <div class="text-xs font-bold text-gray-900">{{ $event['doc_title_2'] }}</div>
                        <p class="text-[11px] text-gray-500 mt-1 leading-relaxed">
                            {{ $event['doc_caption_2'] }}
                        </p>
                    </div>
                </div>

            </div>

        </section>

        <!-- ================= SECTION: EVENT SERUPA ================= -->
        <section class="pt-6 border-t border-gray-200/70">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                <div>
                    <div class="text-[10px] font-bold tracking-wider uppercase text-[#991B1B] mb-1">KURASI PILIHAN</div>
                    <h2 class="font-serif-title text-2xl sm:text-3xl font-bold text-gray-900 tracking-tight">Event Serupa</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">Eksplorasi kegiatan seni, workshop, dan festival kreatif lainnya di sekitarmu</p>
                </div>
                <a href="/cari-kegiatan" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#5B0713] hover:text-[#46040D] transition">
                    <span>Lihat Semua Kegiatan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedEvents as $rel)
                    <a href="/cari-kegiatan/{{ $rel['slug'] }}" class="bg-white rounded-2xl border border-gray-100 p-3 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br {{ $rel['banner_gradient'] }} p-3 flex flex-col justify-between">
                                @if(!empty($rel['thumbnail']))
                                    <img src="{{ $rel['thumbnail'] }}" alt="{{ $rel['title'] }}" class="absolute inset-0 w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/30 to-black/20"></div>
                                @endif
                                <div class="flex items-center justify-between relative z-10">
                                    <span class="bg-white/95 text-gray-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">
                                        {{ $rel['category'] }}
                                    </span>
                                </div>
                                <div class="relative z-10 text-center my-auto">
                                    <div class="font-bold text-white text-xs sm:text-sm leading-tight drop-shadow-xs line-clamp-2">{{ $rel['banner_title'] }}</div>
                                </div>
                                <div class="text-right text-[9px] text-white/75 font-mono">{{ $rel['organizer'] }}</div>
                            </div>

                            <div class="pt-3 px-1">
                                <div class="text-[10px] text-gray-400 font-medium">{{ $rel['date'] }}</div>
                                <h3 class="font-bold text-gray-900 text-sm leading-snug mt-1 group-hover:text-[#5B0713] transition line-clamp-1">
                                    {{ $rel['title'] }}
                                </h3>
                                <p class="text-[11px] text-gray-500 mt-1 line-clamp-2 leading-relaxed">
                                    {{ $rel['about'] }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-between text-xs pt-3 mt-3 px-1 border-t border-gray-100">
                            <span class="font-bold text-[#5B0713]">{{ $rel['price'] }}</span>
                            <span class="text-[11px] text-gray-400 flex items-center gap-1 truncate max-w-[120px]">
                                <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                </svg>
                                {{ $rel['location'] }}
                            </span>
                        </div>
                    </a>
                @endforeach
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

    <!-- Registration Modal -->
    <div id="register-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl relative">
            <button onclick="closeRegisterModal()" class="absolute top-5 right-5 text-gray-400 hover:text-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            <div class="text-[11px] font-bold text-[#991B1B] uppercase tracking-wider mb-1">PENDAFTARAN KEGIATAN</div>
            <h3 class="text-xl font-bold text-gray-900">{{ $event['title'] }}</h3>
            <p class="text-xs text-gray-500 mt-1">{{ $event['date'] }} • {{ $event['price'] }}</p>

            <form onsubmit="submitRegistration(event)" class="mt-5 space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" required placeholder="Masukkan nama lengkap Anda" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Email Aktif</label>
                    <input type="email" required placeholder="nama@email.com" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nomor WhatsApp</label>
                    <input type="tel" required placeholder="0812xxxxxxxx" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                </div>
                <button type="submit" class="w-full bg-[#5B0713] hover:bg-[#46040D] text-white font-bold text-xs sm:text-sm py-3 rounded-full transition shadow-sm">
                    Konfirmasi Pendaftaran
                </button>
            </form>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed bottom-6 right-6 z-50 hidden bg-gray-900 text-white text-xs font-medium px-4 py-3 rounded-xl shadow-lg"></div>

    <script>
        function setActiveTab(el) {
            document.querySelectorAll('.detail-tab').forEach(tab => {
                tab.className = 'detail-tab px-4 py-2 rounded-xl text-xs font-semibold text-gray-600 hover:text-gray-900 transition';
            });
            el.className = 'detail-tab px-4 py-2 rounded-xl text-xs font-semibold bg-[#5B0713] text-white shadow-2xs transition';
        }

        function toggleBookmark() {
            const icon = document.getElementById('bookmark-icon');
            const isSaved = icon.getAttribute('fill') === 'currentColor';
            if (isSaved) {
                icon.setAttribute('fill', 'none');
                icon.classList.remove('text-[#5B0713]');
                showToast('Dihapus dari daftar simpanan');
            } else {
                icon.setAttribute('fill', 'currentColor');
                icon.classList.add('text-[#5B0713]');
                showToast('Kegiatan berhasil disimpan');
            }
        }

        function shareEvent() {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(window.location.href);
            }
            showToast('Tautan kegiatan disalin ke clipboard!');
        }

        function openRegisterModal() {
            const modal = document.getElementById('register-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeRegisterModal() {
            const modal = document.getElementById('register-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function submitRegistration(e) {
            e.preventDefault();
            closeRegisterModal();
            showToast('Pendaftaran berhasil! E-tiket telah dikirim ke email Anda.');
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            toast.textContent = msg;
            toast.classList.remove('hidden');
            setTimeout(() => {
                toast.classList.add('hidden');
            }, 3000);
        }
    </script>


    @include("partials.submit-event-modal")
</body>
</html>
