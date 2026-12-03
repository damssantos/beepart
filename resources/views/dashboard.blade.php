<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BePart - Temukan Event, Temukan Pengalamanmu</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,400;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN with Custom Theme Configuration -->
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
                        },
                        blush: {
                            light: '#FFF0F2',
                            card: '#FFA5B3',
                            cardText: '#52020A',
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
        /* Custom scrollbar */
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
                <a href="/" class="px-5 py-2 rounded-full text-xs lg:text-sm font-semibold bg-[#5B0713] text-white shadow-xs transition">Beranda</a>
                <a href="/cari-kegiatan" class="px-4 py-2 rounded-full text-xs lg:text-sm font-medium text-gray-600 hover:text-gray-900 transition">Cari Kegiatan</a>
                <a href="/cari-pengalaman" class="px-4 py-2 rounded-full text-xs lg:text-sm font-medium text-gray-600 hover:text-gray-900 transition">Cari Pengalaman</a>
                <a href="/tentang-kami" class="px-4 py-2 rounded-full text-xs lg:text-sm font-medium text-gray-600 hover:text-gray-900 transition">Tentang Kami</a>
            </nav>

            <!-- Right Action Buttons -->
            <div class="flex items-center gap-4 sm:gap-6">
                <a href="#bantuan" class="hidden sm:flex items-center gap-1.5 text-xs lg:text-sm font-medium text-gray-600 hover:text-[#5B0713] transition">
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
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- ================= HERO SECTION ================= -->
        <section class="relative pt-10 sm:pt-14 pb-14 lg:pb-20 overflow-hidden">
            <!-- Ambient Warm Gradient Glow -->
            <div class="absolute -top-12 -right-12 w-[520px] h-[520px] bg-gradient-to-bl from-rose-200/50 via-orange-100/30 to-transparent rounded-full blur-3xl -z-10 pointer-events-none"></div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
                <!-- Left Hero Content -->
                <div class="lg:col-span-7">
                    <h1 class="font-serif-title text-4xl sm:text-5xl lg:text-[54px] text-[#550714] font-bold leading-[1.14] tracking-tight">
                        Temukan event,<br>
                        <span class="italic font-normal">temukan pengalamanmu.</span>
                    </h1>

                    <!-- Search Capsule -->
                    <div class="mt-8 bg-white rounded-full p-2 pl-4 sm:pl-5 border border-gray-200 shadow-[0_8px_30px_rgb(0,0,0,0.06)] flex flex-col sm:flex-row items-stretch sm:items-center gap-2 sm:gap-0 max-w-xl">
                        <div class="flex items-center gap-3 flex-1 min-w-0 py-1">
                            <svg class="w-4 sm:w-5 h-4 sm:h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                            </svg>
                            <input type="text" placeholder="Cari konser musik, workshop desain, volunteer" class="w-full text-xs sm:text-sm text-gray-800 placeholder-gray-400 outline-none bg-transparent">
                        </div>
                        
                        <div class="hidden sm:block h-6 w-px bg-gray-200 mx-2"></div>
                        
                        <div class="flex items-center justify-between sm:justify-start gap-2 py-1 px-1">
                            <div class="flex items-center gap-1.5 text-gray-600 hover:text-gray-900 cursor-pointer">
                                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                </svg>
                                <span class="text-xs sm:text-sm font-medium whitespace-nowrap">Semua Kota</span>
                                <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                </svg>
                            </div>
                            <button class="bg-[#5B0713] hover:bg-[#46040D] text-white px-6 py-2.5 rounded-full text-xs sm:text-sm font-semibold transition ml-2 shadow-xs shrink-0">
                                Cari
                            </button>
                        </div>
                    </div>

                    <!-- Statistics -->
                    <div class="flex items-center gap-6 sm:gap-10 mt-10">
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-[#550714] tracking-tight">1.400+</div>
                            <div class="text-xs text-gray-500 font-medium mt-0.5">Event Aktif</div>
                        </div>
                        <div class="h-8 w-px bg-gray-200"></div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-[#550714] tracking-tight">350+</div>
                            <div class="text-xs text-gray-500 font-medium mt-0.5">Lowongan Panitia</div>
                        </div>
                        <div class="h-8 w-px bg-gray-200"></div>
                        <div>
                            <div class="text-2xl sm:text-3xl font-extrabold text-[#550714] tracking-tight">48k+</div>
                            <div class="text-xs text-gray-500 font-medium mt-0.5">Anak Muda Bergabung</div>
                        </div>
                    </div>
                </div>

                <!-- Right Hero Featured Card Showcase -->
                <div class="lg:col-span-5 relative flex flex-col items-center lg:items-end">
                    
                    <!-- Floating Top Badge: 100% Terverifikasi -->
                    <div class="inline-flex items-center gap-1.5 bg-[#FFF9E6] border border-[#F3E5AB] text-[#9A6700] text-[11px] font-bold px-3 py-1 rounded-full shadow-xs mb-[-12px] relative z-20">
                        <svg class="w-3.5 h-3.5 text-[#9A6700]" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>100% Terverifikasi</span>
                    </div>

                    <!-- Main Showcase Card -->
                    <div class="w-full max-w-[340px] bg-white rounded-3xl p-3.5 shadow-2xl border border-gray-100 relative group transition-all duration-300 hover:shadow-3xl">
                        <!-- Poster Visual -->
                        <div class="relative w-full aspect-[4/3] rounded-2xl overflow-hidden bg-gradient-to-b from-[#1C0F0C] to-[#0A0504]">
                            @if(!empty($featuredEvent['thumbnail']))
                                <img src="{{ $featuredEvent['thumbnail'] }}" alt="{{ $featuredEvent['title'] }}" class="absolute inset-0 w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/30 to-black/20"></div>
                            @endif
                            <!-- Badge on poster: Populer Minggu Ini -->
                            <div class="absolute top-2.5 left-2.5 z-10 bg-black/60 backdrop-blur-md border border-white/10 text-white text-[10px] font-semibold px-2.5 py-1 rounded-full flex items-center gap-1.5 shadow-xs">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
                                <span>Populer Minggu Ini</span>
                            </div>

                            @if(empty($featuredEvent['thumbnail']))
                                <!-- Poster Art illustration (Sherlock Holmes musical theme) -->
                                <div class="w-full h-full flex flex-col items-center justify-center p-4 relative">
                                    <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,rgba(217,119,6,0.25)_0,transparent_70%)]"></div>
                                    <div class="border border-amber-600/40 p-3 rounded-lg flex flex-col items-center text-center relative z-10 w-full max-w-[200px] bg-black/40 backdrop-blur-2xs">
                                        <div class="w-10 h-10 rounded-full border border-amber-500/50 flex items-center justify-center mb-1 text-amber-300">
                                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 3c1.66 0 3 1.34 3 3s-1.34 3-3 3-3-1.34-3-3 1.34-3 3-3zm0 14.2c-2.5 0-4.71-1.28-6-3.22.03-1.99 4-3.08 6-3.08 1.99 0 5.97 1.09 6 3.08-1.29 1.94-3.5 3.22-6 3.22z"/>
                                            </svg>
                                        </div>
                                        <div class="font-serif text-amber-200 text-sm tracking-widest font-bold">SHERLOCK</div>
                                        <div class="font-serif text-amber-300/80 text-[10px] tracking-wider uppercase">HOLMES</div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Card Body -->
                        <div class="pt-3.5 pb-1 px-1">
                            <div class="flex items-center justify-between text-[10px] uppercase font-bold tracking-wider text-gray-400">
                                <span>NUSANTARA ART WEEK</span>
                                <span>24-26 Okt 2026</span>
                            </div>
                            <h3 class="font-bold text-gray-900 text-base leading-snug mt-1.5 group-hover:text-[#5B0713] transition">
                                Festival Kreativitas & Musik Kolaboratif
                            </h3>

                            <div class="flex items-center justify-between mt-3.5 pt-2 border-t border-gray-100">
                                <span class="bg-[#FEE2E2] text-[#991B1B] text-[11px] font-semibold px-2.5 py-0.5 rounded-full">
                                    Tiket Tersedia
                                </span>
                                <a href="/cari-kegiatan/sherlock-holmes-allegro-molto" class="text-xs font-bold text-[#5B0713] flex items-center gap-1 hover:translate-x-0.5 transition">
                                    <span>Lihat Detail</span>
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Bottom Badge: Sertifikasi Resmi -->
                    <div class="inline-flex items-center gap-1.5 bg-white/95 backdrop-blur-md border border-rose-200 text-[#5B0713] text-[11px] font-bold px-3.5 py-1.5 rounded-full shadow-md -mt-3.5 mr-4 relative z-20">
                        <svg class="w-3.5 h-3.5 text-[#5B0713]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Sertifikasi Resmi</span>
                    </div>

                </div>
            </div>
        </section>

        <!-- ================= TWO BIG PROMO CARDS ================= -->
        <section class="mt-4 mb-16">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                <!-- Promo Card 1: Cari Kegiatan -->
                <div class="relative bg-[#540209] rounded-3xl p-7 sm:p-9 overflow-hidden text-white flex flex-col justify-between shadow-lg group">
                    <!-- Background Decorative Circles -->
                    <div class="absolute -right-12 -bottom-12 w-64 h-64 rounded-full bg-[#6A0A13] opacity-60 pointer-events-none transition-transform duration-500 group-hover:scale-105"></div>
                    <div class="absolute right-10 bottom-6 w-40 h-40 rounded-full bg-[#82101C] opacity-30 pointer-events-none"></div>

                    <div class="relative z-10">
                        <!-- Icon Box -->
                        <div class="w-12 h-12 rounded-xl bg-[#6E0B16] flex items-center justify-center text-rose-200 shadow-inner mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-white tracking-tight">Cari Kegiatan</h2>
                        <p class="text-rose-100/90 text-sm mt-2 max-w-sm leading-relaxed">
                            Temukan berbagai event, volunteer, dan kesempatan seru di sekitarmu.
                        </p>
                    </div>

                    <div class="relative z-10 mt-8">
                        <a href="/cari-kegiatan" class="inline-flex items-center gap-2 bg-[#FDF0EC] hover:bg-white text-[#540209] font-bold text-xs sm:text-sm px-6 py-2.5 rounded-full transition shadow-sm">
                            <span>Jelajahi Kegiatan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Promo Card 2: Cari Pengalaman -->
                <div class="relative bg-[#FFA5B3] rounded-3xl p-7 sm:p-9 overflow-hidden text-[#52020A] flex flex-col justify-between shadow-lg group">
                    <!-- Background Decorative Circles -->
                    <div class="absolute -right-12 -bottom-12 w-64 h-64 rounded-full bg-[#FFBCC7] opacity-60 pointer-events-none transition-transform duration-500 group-hover:scale-105"></div>
                    <div class="absolute right-10 bottom-6 w-40 h-40 rounded-full bg-[#FFD1D8] opacity-50 pointer-events-none"></div>

                    <div class="relative z-10">
                        <!-- Icon Box -->
                        <div class="w-12 h-12 rounded-xl bg-white/80 flex items-center justify-center text-[#52020A] shadow-xs mb-6">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-bold text-[#52020A] tracking-tight">Cari Pengalaman</h2>
                        <p class="text-[#52020A]/85 text-sm mt-2 max-w-sm leading-relaxed">
                            Temukan lowongan kepanitiaan, crew, dan volunteer sesuai minatmu.
                        </p>
                    </div>

                    <div class="relative z-10 mt-8">
                        <a href="/cari-pengalaman" class="inline-flex items-center gap-2 bg-[#52020A] hover:bg-[#3E0107] text-white font-bold text-xs sm:text-sm px-6 py-2.5 rounded-full transition shadow-sm">
                            <span>Jelajahi Lowongan</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </div>
                </div>

            </div>
        </section>

        <!-- ================= SECTION: EVENT POPULER ================= -->
        <section class="mt-14 mb-20">
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <div class="inline-flex items-center gap-1.5 bg-[#FEE2E2] text-[#991B1B] text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
                        <svg class="w-3.5 h-3.5 text-[#991B1B]" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M12.395 2.553a1 1 0 00-1.45-.385c-.345.23-.614.558-.822.88-.527.82-1.124 1.905-1.59 2.923-.466 1.018-.86 2.02-1.077 2.766-.08.274-.143.513-.19.712A4.98 4.98 0 006 10a5 5 0 0010 0 4.98 4.98 0 00-1.266-.566 17.65 17.65 0 00-.246-.948c-.28-.905-.72-2.128-1.253-3.277-.533-1.15-1.196-2.22-1.84-2.656zM8.5 10a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z" clip-rule="evenodd"/>
                        </svg>
                        <span>LAGI TREN</span>
                    </div>
                    <h2 class="font-serif-title text-2xl sm:text-3xl font-bold text-[#550714] tracking-tight">Event Populer</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">Agenda terpopuler minggu ini yang paling banyak diikuti komunitas.</p>
                </div>
                <div>
                    <a href="/cari-kegiatan" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#550714] hover:text-[#750E1B] transition">
                        <span>Lihat Semua Event</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Event Cards Grid (4 Columns - Dynamic from DB) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach(($popularEvents ?? []) as $ev)
                    <div class="bg-white rounded-2xl border border-gray-100 p-3 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <!-- Banner Image -->
                            <div class="relative w-full aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br {{ $ev["banner_gradient"] }} p-3 flex flex-col justify-between">
                                @if(!empty($ev["thumbnail"]))
                                    <img src="{{ $ev["thumbnail"] }}" alt="{{ $ev["title"] }}" class="absolute inset-0 w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/30 to-black/20"></div>
                                @endif
                                <div class="flex items-center justify-between relative z-10">
                                    <span class="bg-white/95 text-gray-800 text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">
                                        {{ $ev["category"] }}
                                    </span>
                                    @if(strtolower($ev["price"]) === "gratis")
                                        <span class="bg-[#15803D] text-white text-[10px] font-bold px-2 py-0.5 rounded-full">
                                            Gratis
                                        </span>
                                    @else
                                        <span class="bg-black/60 text-white text-[10px] font-bold px-2 py-0.5 rounded-full backdrop-blur-xs">
                                            {{ $ev["price"] }}
                                        </span>
                                    @endif
                                </div>
                                <div class="relative z-10 text-center my-auto">
                                    <div class="text-[9px] uppercase tracking-wider text-white/80 font-semibold">{{ $ev["banner_badge"] }}</div>
                                    <div class="font-serif text-white font-bold text-xs sm:text-sm leading-tight mt-0.5 line-clamp-2">
                                        {{ $ev["banner_title"] }}
                                    </div>
                                </div>
                                <div class="text-right text-[9px] text-white/70 font-mono truncate relative z-10">{{ $ev["organizer"] }}</div>
                            </div>

                            <!-- Content -->
                            <div class="pt-3 px-1">
                                <h3 class="font-bold text-gray-900 text-sm leading-snug group-hover:text-[#5B0713] transition line-clamp-2">
                                    {{ $ev["title"] }}
                                </h3>

                                <div class="space-y-1.5 mt-3 text-xs text-gray-600">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                        </svg>
                                        <span>{{ $ev["date"] }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span class="truncate">{{ $ev["time"] }}</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                        </svg>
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
                            <a href="/cari-kegiatan/{{ $ev["slug"] }}" class="block w-full text-center bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold py-2.5 rounded-full transition shadow-2xs">
                                Lihat Detail →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- ================= SECTION: BUTUH PANITIA SEKARANG ================= -->
        <section class="mt-14 mb-20">
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
                <div>
                    <div class="inline-flex items-center gap-1.5 bg-[#FEE2E2] text-[#991B1B] text-[11px] font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
                        <svg class="w-3.5 h-3.5 text-[#991B1B]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 110-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.45a13.722 13.722 0 01-1.396-4.224m3.058 0a16.5 16.5 0 000-9.18m0 0a16.5 16.5 0 010 9.18m0-9.18a13.72 13.72 0 00-1.396-4.224c-.267-.567-.976-.768-1.527-.45l-.657.38c-.523.302-.71.962-.463 1.511.401.891.732 1.821.985 2.783m0 0a16.5 16.5 0 010 9.18"/>
                        </svg>
                        <span>KESEMPATAN TERBUKA</span>
                    </div>
                    <h2 class="font-serif-title text-2xl sm:text-3xl font-bold text-[#550714] tracking-tight">Butuh Panitia Sekarang</h2>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">Gabung ke tim panitia, kembangkan portofolio kepemimpinanmu.</p>
                </div>
                <div>
                    <a href="/cari-pengalaman" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#550714] hover:text-[#750E1B] transition">
                        <span>Lihat Semua Lowongan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Lowongan Panitia Cards Grid (3 Columns - Dynamic from DB) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach(($openCommittees ?? []) as $exp)
                    <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-xs hover:shadow-lg transition-all duration-300 flex flex-col justify-between group">
                        <div>
                            <!-- Title on top of card -->
                            <h3 class="font-bold text-gray-900 text-base leading-snug group-hover:text-[#5B0713] transition mb-3 line-clamp-1">
                                {{ $exp["title"] }}
                            </h3>

                            <!-- Banner Image -->
                            <div class="relative w-full aspect-[16/9] rounded-xl overflow-hidden bg-gradient-to-br {{ $exp["banner_gradient"] }} p-3 flex flex-col justify-between">
                                @if(!empty($exp["thumbnail"]))
                                    <img src="{{ $exp["thumbnail"] }}" alt="{{ $exp["title"] }}" class="absolute inset-0 w-full h-full object-cover">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/75 via-black/30 to-black/20"></div>
                                @endif
                                <div class="relative z-10 flex items-center justify-between">
                                    <span class="text-[9px] uppercase tracking-wider text-amber-200/90 font-mono font-bold">{{ $exp["badge_left"] }}</span>
                                    <span class="text-[9px] text-white/70">{{ $exp["organizer_short"] }}</span>
                                </div>
                                <div class="relative z-10 text-center my-auto">
                                    <div class="font-black text-amber-300 text-lg tracking-wider drop-shadow-md">{{ $exp["banner_title"] }}</div>
                                    <div class="text-[9px] text-white/80 tracking-widest uppercase">{{ $exp["banner_subtitle"] }}</div>
                                </div>
                                <div class="relative z-10 flex justify-center gap-1.5 text-amber-200 text-xs">
                                    <span>★</span><span>★</span><span>★</span>
                                </div>
                            </div>

                            <!-- Date & Location -->
                            <div class="grid grid-cols-2 gap-2 mt-3.5 text-xs text-gray-600">
                                <div class="flex items-center gap-1.5 truncate">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                                    </svg>
                                    <span class="truncate">{{ $exp["date"] }}</span>
                                </div>
                                <div class="flex items-center gap-1.5 truncate">
                                    <svg class="w-3.5 h-3.5 text-gray-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                                    </svg>
                                    <span class="truncate">{{ $exp["location"] }}</span>
                                </div>
                            </div>

                            <!-- Status Badges -->
                            <div class="flex flex-wrap items-center gap-2 mt-3">
                                @if($exp["compensation_type"] === "paid")
                                    <span class="inline-flex items-center gap-1 bg-[#ECFDF5] border border-[#A7F3D0] text-[#059669] text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#059669]"></span>
                                        Paid
                                    </span>
                                @elseif($exp["compensation_type"] === "unpaid")
                                    <span class="inline-flex items-center gap-1 bg-[#FAF5FF] border border-[#E9D5FF] text-[#7E22CE] text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                                        Unpaid
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-[#FFE4E6] border border-[#FECDD3] text-[#BE123C] text-[11px] font-bold px-2.5 py-0.5 rounded-full">
                                        Contribution Fee
                                    </span>
                                @endif
                                <span class="inline-flex items-center gap-1 bg-[#FEF3C7] border border-[#FDE68A] text-[#92400E] text-[11px] font-medium px-2.5 py-0.5 rounded-full">
                                    Rekrutmen Terbuka
                                </span>
                            </div>

                            <!-- Divisi Dibuka -->
                            <div class="mt-4">
                                <div class="text-[10px] font-bold tracking-wider text-gray-400 uppercase mb-2">DIVISI DIBUKA</div>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach(array_slice($exp["divisions"] ?? [], 0, 3) as $div)
                                        <span class="bg-gray-100/90 text-gray-700 text-xs px-2.5 py-1 rounded-md font-medium">{{ $div["name"] }}</span>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="pt-5">
                            <a href="/cari-pengalaman/{{ $exp["slug"] }}" class="block w-full text-center bg-[#5B0713] hover:bg-[#46040D] text-white text-xs sm:text-sm font-semibold py-2.5 rounded-full transition shadow-2xs">
                                Lihat Detail →
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- ================= SECTION: CARA KERJA BEPART ================= -->
        <section class="mt-20 mb-28">
            <!-- Section Header -->
            <div class="text-center max-w-2xl mx-auto mb-12">
                <div class="inline-flex items-center bg-[#FEE2E2] text-[#991B1B] text-[11px] font-bold px-3.5 py-1 rounded-full uppercase tracking-wider mb-3">
                    LANGKAH MUDAH
                </div>
                <h2 class="font-serif-title text-3xl sm:text-4xl font-bold text-[#550714] tracking-tight">Cara Kerja BePart</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-2.5 leading-relaxed">
                    Hanya butuh 3 langkah sederhana untuk memulai perjalanan acara dan karier organisasimu.
                </p>
            </div>

            <!-- Steps Cards Grid (3 Columns) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Step 1: Cari -->
                <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition text-center flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-[#FFF4EC] border border-[#FDE6D2] flex items-center justify-center text-[#EA580C] mb-5 shadow-xs">
                        <!-- Compass icon -->
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9 9 0 100-18 9 9 0 000 18z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 9.192-9.192 3.536 3.536-9.192 9.192-3.536z"/>
                        </svg>
                    </div>
                    <div class="text-[11px] font-bold text-[#991B1B] tracking-wider uppercase mb-1.5">LANGKAH 01</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2.5">Cari</h3>
                    <p class="text-xs leading-relaxed text-gray-500 max-w-xs">
                        Pilih kategori yang kamu minati, filter berdasarkan kota, jadwal, atau posisi volunteer yang sesuai dengan aspirasi minatmu.
                    </p>
                </div>

                <!-- Step 2: Daftar -->
                <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition text-center flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-[#FFE4E8] border border-[#FECDD3] flex items-center justify-center text-[#E11D48] mb-5 shadow-xs">
                        <!-- Clipboard/Doc icon -->
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                        </svg>
                    </div>
                    <div class="text-[11px] font-bold text-[#991B1B] tracking-wider uppercase mb-1.5">LANGKAH 02</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2.5">Daftar</h3>
                    <p class="text-xs leading-relaxed text-gray-500 max-w-xs">
                        Kirim formulir keikutsertaan atau submit CV ringkas untuk lowongan volunteer. Pantau konfirmasi resmi langsung via dashboard.
                    </p>
                </div>

                <!-- Step 3: Ikut Serta -->
                <div class="bg-white rounded-3xl p-8 border border-gray-100 shadow-sm hover:shadow-md transition text-center flex flex-col items-center">
                    <div class="w-16 h-16 rounded-full bg-[#5B0713] flex items-center justify-center text-white mb-5 shadow-sm">
                        <!-- Party/Rocket/Award icon -->
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 013 3h-15a3 3 0 013-3m9 0v-3.375c0-.621-.504-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.004-9.375a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM12 11.25a3.75 3.75 0 100-7.5 3.75 3.75 0 000 7.5z"/>
                        </svg>
                    </div>
                    <div class="text-[11px] font-bold text-[#991B1B] tracking-wider uppercase mb-1.5">LANGKAH 03</div>
                    <h3 class="text-xl font-bold text-gray-900 mb-2.5">Ikut Serta</h3>
                    <p class="text-xs leading-relaxed text-gray-500 max-w-xs">
                        Datang ke acara, bangun koneksi baru, asah kemampuan kepanitiaan, dan dapatkan e-sertifikat portofolio setelah kegiatan selesai.
                    </p>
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
                        <!-- Instagram -->
                        <a href="#instagram" class="w-8 h-8 rounded-full border border-white/20 bg-white/5 hover:bg-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                            </svg>
                        </a>
                        <!-- TikTok -->
                        <a href="#tiktok" class="w-8 h-8 rounded-full border border-white/20 bg-white/5 hover:bg-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/>
                            </svg>
                        </a>
                        <!-- LinkedIn -->
                        <a href="#linkedin" class="w-8 h-8 rounded-full border border-white/20 bg-white/5 hover:bg-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/>
                            </svg>
                        </a>
                        <!-- Twitter / X -->
                        <a href="#twitter" class="w-8 h-8 rounded-full border border-white/20 bg-white/5 hover:bg-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                        <!-- Discord -->
                        <a href="#discord" class="w-8 h-8 rounded-full border border-white/20 bg-white/5 hover:bg-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.317 4.37a19.791 19.791 0 0 0-4.885-1.515.074.074 0 0 0-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 0 0-5.487 0 12.64 12.64 0 0 0-.617-1.25.077.077 0 0 0-.079-.037A19.736 19.736 0 0 0 3.677 4.37a.07.07 0 0 0-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 0 0 .031.057 19.9 19.9 0 0 0 5.993 3.03.078.078 0 0 0 .084-.028c.462-.63.874-1.295 1.226-1.994.021-.041.001-.09-.041-.106a13.107 13.107 0 0 1-1.872-.892.077.077 0 0 1-.008-.128 10.2 10.2 0 0 0 .372-.292.074.074 0 0 1 .077-.01c3.929 1.793 8.18 1.793 12.061 0a.074.074 0 0 1 .078.01c.12.098.246.198.373.292a.077.077 0 0 1-.006.127 12.299 12.299 0 0 1-1.873.894.077.077 0 0 0-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 0 0 .084.028 19.839 19.839 0 0 0 6.002-3.03.077.077 0 0 0 .032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 0 0-.031-.028zM8.02 15.33c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/>
                            </svg>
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
                        <li><a href="#buat-event" class="hover:text-white transition">Buat Event</a></li>
                        <li><a href="#pasang-lowongan" class="hover:text-white transition">Pasang Lowongan</a></li>
                        <li><a href="#volunteer" class="hover:text-white transition">Volunteer</a></li>
                    </ul>
                </div>

                <!-- Column 3: Bantuan & Info -->
                <div>
                    <h4 class="text-sm font-bold text-white mb-4">Bantuan & Info</h4>
                    <ul class="space-y-2.5 text-xs text-rose-100/70">
                        <li><a href="/tentang-kami" class="hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#cara-kerja" class="hover:text-white transition">Cara Kerja</a></li>
                        <li><a href="#panduan" class="hover:text-white transition">Panduan Panitia</a></li>
                        <li><a href="#faq" class="hover:text-white transition">FAQ</a></li>
                        <li><a href="#kontak" class="hover:text-white transition">Kontak</a></li>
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


    @include("partials.submit-event-modal")
</body>
</html>
