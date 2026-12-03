<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Admin - BePart</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mark.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,400&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #F9FAFB;
        }
        .font-serif-title {
            font-family: 'Playfair Display', Georgia, serif;
        }
    </style>
</head>
<body class="text-gray-800 antialiased selection:bg-[#5B0713] selection:text-white">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- ================= SIDEBAR ================= -->
        <aside class="w-full lg:w-64 bg-[#4D0108] text-white flex flex-col justify-between shrink-0">
            <div class="p-6">
                <!-- Brand -->
                <a href="/" class="flex items-center gap-2.5 mb-8">
                    <img src="{{ asset('images/logo-white.png') }}" alt="BePart" class="h-10 w-auto object-contain">
                    <span class="text-[10px] font-bold uppercase tracking-wider bg-white/15 text-rose-100 px-2 py-0.5 rounded-full">Admin</span>
                </a>

                <!-- Nav Links -->
                <nav class="space-y-1.5 text-xs sm:text-sm">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl {{ $statusFilter === 'all' ? 'bg-white/15 text-white font-bold' : 'text-rose-100/80 hover:bg-white/10' }} transition">
                        <span>Semua Pengajuan</span>
                        <span class="text-[11px] bg-white/20 px-2 py-0.5 rounded-full">{{ $stats['total'] }}</span>
                    </a>
                    <a href="{{ route('admin.dashboard', ['status' => 'pending']) }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl {{ $statusFilter === 'pending' ? 'bg-white/15 text-white font-bold' : 'text-rose-100/80 hover:bg-white/10' }} transition">
                        <span>Menunggu ACC</span>
                        <span class="text-[11px] bg-amber-400 text-amber-950 font-bold px-2 py-0.5 rounded-full">{{ $stats['pending'] }}</span>
                    </a>
                    <a href="{{ route('admin.dashboard', ['status' => 'approved']) }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl {{ $statusFilter === 'approved' ? 'bg-white/15 text-white font-bold' : 'text-rose-100/80 hover:bg-white/10' }} transition">
                        <span>Disetujui (Live)</span>
                        <span class="text-[11px] bg-emerald-400/20 text-emerald-200 px-2 py-0.5 rounded-full">{{ $stats['approved'] }}</span>
                    </a>
                    <a href="{{ route('admin.dashboard', ['status' => 'rejected']) }}" class="flex items-center justify-between px-4 py-2.5 rounded-xl {{ $statusFilter === 'rejected' ? 'bg-white/15 text-white font-bold' : 'text-rose-100/80 hover:bg-white/10' }} transition">
                        <span>Ditolak</span>
                        <span class="text-[11px] bg-rose-400/20 text-rose-200 px-2 py-0.5 rounded-full">{{ $stats['rejected'] }}</span>
                    </a>
                </nav>

                <div class="mt-8 pt-6 border-t border-white/10 space-y-2 text-xs">
                    <div class="text-[10px] uppercase tracking-wider text-rose-200/60 font-bold px-2 mb-2">Halaman Publik</div>
                    <a href="/" class="flex items-center justify-between px-3 py-2 rounded-lg text-rose-100/80 hover:bg-white/10 transition">
                        <span>Beranda Utama</span>
                        <span>↗</span>
                    </a>
                    <a href="/cari-kegiatan" class="flex items-center justify-between px-3 py-2 rounded-lg text-rose-100/80 hover:bg-white/10 transition">
                        <span>Cari Kegiatan ({{ $catalogEventsCount }})</span>
                        <span>↗</span>
                    </a>
                    <a href="/cari-pengalaman" class="flex items-center justify-between px-3 py-2 rounded-lg text-rose-100/80 hover:bg-white/10 transition">
                        <span>Cari Pengalaman ({{ $catalogExperiencesCount }})</span>
                        <span>↗</span>
                    </a>
                </div>
            </div>

            <div class="p-6 border-t border-white/10 text-[11px] text-rose-100/60">
                BePart Admin Portal v1.0<br>
                © 2026 BePart Indonesia
            </div>
        </aside>

        <!-- ================= MAIN CONTENT ================= -->
        <main class="flex-1 p-6 sm:p-8 lg:p-10 max-w-7xl">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
                <div>
                    <div class="text-[11px] font-bold text-[#991B1B] uppercase tracking-wider">PANEL KONTROL ADMIN</div>
                    <h1 class="font-serif-title text-2xl sm:text-3xl font-bold text-gray-900 mt-0.5">Manajemen & ACC Kegiatan</h1>
                    <p class="text-xs sm:text-sm text-gray-500 mt-1">Kelola, edit/update detail, dan setujui (ACC) pengajuan event maupun lowongan panitia.</p>
                </div>

                <div class="flex items-center gap-3">
                    <button type="button" onclick="openSubmitEventModal()" class="bg-[#5B0713] hover:bg-[#46040D] text-white text-xs sm:text-sm font-semibold px-5 py-2.5 rounded-full shadow-xs transition flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        <span>Tambah Pengajuan</span>
                    </button>
                </div>
            </div>

            <!-- Flash Message -->
            @if(session('success'))
                <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-2xl text-xs sm:text-sm font-medium flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3.5 rounded-2xl text-xs sm:text-sm font-medium shadow-2xs">
                    <div class="font-bold mb-1">Gagal memperbarui data:</div>
                    <ul class="list-disc list-inside space-y-0.5 text-xs">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Stats Grid -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-2xl p-5 border border-gray-100 shadow-2xs">
                    <div class="text-xs text-gray-400 font-medium">Total Pengajuan</div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-gray-900 mt-1">{{ $stats['total'] }}</div>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-amber-200/80 shadow-2xs">
                    <div class="text-xs text-amber-700 font-semibold">Menunggu ACC</div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-amber-600 mt-1">{{ $stats['pending'] }}</div>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-emerald-200/80 shadow-2xs">
                    <div class="text-xs text-emerald-700 font-semibold">Disetujui (Live)</div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-emerald-600 mt-1">{{ $stats['approved'] }}</div>
                </div>
                <div class="bg-white rounded-2xl p-5 border border-rose-200/80 shadow-2xs">
                    <div class="text-xs text-rose-700 font-semibold">Ditolak</div>
                    <div class="text-2xl sm:text-3xl font-extrabold text-rose-600 mt-1">{{ $stats['rejected'] }}</div>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="bg-white rounded-2xl p-4 border border-gray-100 shadow-2xs mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="text-gray-400 font-semibold mr-1">Filter Tipe:</span>
                    <a href="{{ route('admin.dashboard', ['status' => $statusFilter, 'type' => 'all', 'q' => $search ?? '']) }}" class="px-3.5 py-1.5 rounded-full font-semibold {{ $typeFilter === 'all' ? 'bg-[#5B0713] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Semua</a>
                    <a href="{{ route('admin.dashboard', ['status' => $statusFilter, 'type' => 'event', 'q' => $search ?? '']) }}" class="px-3.5 py-1.5 rounded-full font-semibold {{ $typeFilter === 'event' ? 'bg-[#5B0713] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Event & Kegiatan</a>
                    <a href="{{ route('admin.dashboard', ['status' => $statusFilter, 'type' => 'volunteer', 'q' => $search ?? '']) }}" class="px-3.5 py-1.5 rounded-full font-semibold {{ $typeFilter === 'volunteer' ? 'bg-[#5B0713] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">Lowongan Panitia</a>
                </div>

                <form action="{{ route('admin.dashboard') }}" method="GET" class="flex items-center gap-2">
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                    <input type="hidden" name="type" value="{{ $typeFilter }}">
                    <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama event / penyelenggara..." class="border border-gray-200 rounded-xl px-3 py-1.5 text-xs outline-none focus:border-[#5B0713] w-56">
                    <button type="submit" class="bg-[#5B0713] hover:bg-[#46040D] text-white text-xs font-semibold px-3.5 py-1.5 rounded-xl transition">Cari</button>
                    <span class="text-xs text-gray-500 ml-2 whitespace-nowrap">
                        Total: <span class="font-bold text-gray-900">{{ $submissions->count() }}</span>
                    </span>
                </form>
            </div>

            <!-- Submissions Table / List -->
            <div class="bg-white rounded-3xl border border-gray-100 shadow-xs overflow-hidden">
                @if($submissions->isEmpty())
                    <div class="p-12 text-center">
                        <div class="w-12 h-12 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center mx-auto mb-3">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                        </div>
                        <h3 class="text-sm font-bold text-gray-900">Belum ada pengajuan</h3>
                        <p class="text-xs text-gray-500 mt-1">Pengajuan baru dari tombol "+ Submit Event" akan muncul di sini.</p>
                    </div>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach($submissions as $item)
                            <div class="p-5 sm:p-6 hover:bg-gray-50/50 transition flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                                <div class="flex flex-col sm:flex-row items-start gap-4 max-w-2xl">
                                    <!-- Thumbnail Preview -->
                                    <div class="w-full sm:w-28 aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#5B0713] to-[#2B0407] shrink-0 flex items-center justify-center border border-gray-200">
                                        @if(!empty($item->thumbnail))
                                            <img src="{{ str_starts_with($item->thumbnail, 'http') ? $item->thumbnail : asset($item->thumbnail) }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                        @else
                                            <span class="text-[10px] font-bold text-rose-200/80 text-center px-2 leading-tight">{{ $item->category }}</span>
                                        @endif
                                    </div>

                                    <div class="space-y-2">
                                        <!-- Badges -->
                                    <div class="flex flex-wrap items-center gap-2">
                                        @if($item->type === 'event')
                                            <span class="bg-rose-50 text-[#991B1B] border border-rose-200 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Event & Kegiatan</span>
                                        @else
                                            <span class="bg-purple-50 text-purple-700 border border-purple-200 text-[10px] font-bold px-2.5 py-0.5 rounded-full">Lowongan Panitia</span>
                                        @endif

                                        <span class="bg-gray-100 text-gray-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full">{{ $item->category }}</span>

                                        @if($item->status === 'pending')
                                            <span class="bg-amber-50 text-amber-800 border border-amber-200 text-[10px] font-bold px-2.5 py-0.5 rounded-full">⏳ Menunggu ACC</span>
                                        @elseif($item->status === 'approved')
                                            <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold px-2.5 py-0.5 rounded-full">✓ Disetujui (Live)</span>
                                        @else
                                            <span class="bg-rose-50 text-rose-700 border border-rose-200 text-[10px] font-bold px-2.5 py-0.5 rounded-full">✕ Ditolak</span>
                                        @endif
                                    </div>

                                    <!-- Title & Organizer -->
                                    <div>
                                        <h3 class="text-base sm:text-lg font-bold text-gray-900">{{ $item->title }}</h3>
                                        <div class="text-xs text-gray-500 mt-0.5">
                                            Penyelenggara: <span class="font-semibold text-gray-700">{{ $item->organizer }}</span> • Kontak: <span class="font-medium">{{ $item->contact }}</span>
                                        </div>
                                    </div>

                                    <!-- Meta -->
                                    <div class="flex flex-wrap items-center gap-4 text-xs text-gray-600 pt-1">
                                        <span>📅 {{ $item->event_date }} ({{ $item->event_time }})</span>
                                        <span>📍 {{ $item->location }}</span>
                                        <span class="font-bold text-[#5B0713]">🏷 {{ $item->price }}</span>
                                    </div>

                                    <p class="text-xs text-gray-500 leading-relaxed line-clamp-2">{{ $item->description }}</p>
                                    </div>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex flex-wrap items-center gap-2 shrink-0">
                                    @if($item->status !== 'approved')
                                        <form action="{{ route('admin.submissions.approve', $item) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-2xs flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                                <span>ACC / Setujui</span>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ $item->type === 'event' ? '/cari-kegiatan/'.$item->slug : '/cari-pengalaman/'.$item->slug }}" target="_blank" class="bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 text-xs font-bold px-3.5 py-2 rounded-xl transition">
                                            Lihat Live ↗
                                        </a>
                                    @endif

                                    <!-- Edit / Update Button -->
                                    <button type="button"
                                            data-item='@json($item, JSON_HEX_APOS | JSON_HEX_QUOT)'
                                            onclick="openEditModal(JSON.parse(this.dataset.item))"
                                            class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-200 text-xs font-semibold px-3.5 py-2 rounded-xl transition flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/></svg>
                                        <span>Update</span>
                                    </button>

                                    @if($item->status !== 'rejected')
                                        <form action="{{ route('admin.submissions.reject', $item) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 text-xs font-semibold px-3.5 py-2 rounded-xl transition">
                                                Tolak
                                            </button>
                                        </form>
                                    @endif

                                    <form action="{{ route('admin.submissions.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus pengajuan ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-semibold px-3 py-2 rounded-xl transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </main>
    </div>

    <!-- Edit / Update Modal -->
    <div id="edit-submission-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4 overflow-y-auto">
        <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl relative my-8">
            <button type="button" onclick="closeEditModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 flex items-center justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <div class="text-[10px] font-bold text-[#991B1B] uppercase tracking-wider mb-1">UPDATE DATA KEGIATAN</div>
            <h3 class="font-serif-title text-2xl font-bold text-gray-900">Edit Detail Pengajuan</h3>

            <form id="edit-submission-form" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
                @csrf

                <!-- Thumbnail Update Section -->
                <div class="p-4 rounded-2xl bg-gray-50 border border-gray-200/80 space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold text-gray-800">Thumbnail / Poster Kegiatan</label>
                        <span class="text-[10px] text-gray-400">JPG, PNG, WEBP (Maks. 4MB)</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div id="edit-thumb-preview-box" class="w-24 aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#5B0713] to-[#2B0407] shrink-0 flex items-center justify-center border border-gray-200">
                            <img id="edit-thumb-preview-img" src="" alt="Preview" class="hidden w-full h-full object-cover">
                            <span id="edit-thumb-placeholder" class="text-[10px] text-rose-200 font-semibold">Default</span>
                        </div>
                        <div class="flex-1 space-y-2">
                            <input type="file" name="thumbnail_file" id="edit-thumbnail-file" accept="image/*" class="block w-full text-[11px] text-gray-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[11px] file:font-semibold file:bg-[#5B0713] file:text-white hover:file:bg-[#46040D] cursor-pointer">
                            <input type="text" name="thumbnail_url" id="edit-thumbnail-url" placeholder="Atau tempel URL gambar (https://...)" class="w-full border border-gray-200 rounded-lg px-3 py-1.5 text-[11px] bg-white outline-none focus:border-[#5B0713]">
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Judul Event / Lowongan</label>
                        <input type="text" name="title" id="edit-title" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tipe</label>
                        <select name="type" id="edit-type" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs bg-white outline-none focus:border-[#5B0713]">
                            <option value="event">Event & Kegiatan</option>
                            <option value="volunteer">Lowongan Panitia / Volunteer</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori</label>
                        <input type="text" name="category" id="edit-category" list="edit-category-list" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs bg-white outline-none focus:border-[#5B0713]">
                        <datalist id="edit-category-list">
                            <option value="Kreativitas">
                            <option value="Hiburan">
                            <option value="Edukasi">
                            <option value="Olahraga">
                            <option value="Sosial">
                            <option value="Lingkungan">
                            <option value="Kompetisi">
                            <option value="Volunteer & Crew">
                            <option value="Event Crew">
                        </datalist>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Penyelenggara</label>
                        <input type="text" name="organizer" id="edit-organizer" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Status Publikasi</label>
                        <select name="status" id="edit-status" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs bg-white outline-none focus:border-[#5B0713]">
                            <option value="pending">Menunggu ACC</option>
                            <option value="approved">Disetujui (Live)</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal</label>
                        <input type="text" name="event_date" id="edit-date" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Waktu</label>
                        <input type="text" name="event_time" id="edit-time" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Lokasi</label>
                        <input type="text" name="location" id="edit-location" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Biaya / Kompensasi</label>
                        <input type="text" name="price" id="edit-price" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Kontak</label>
                        <input type="text" name="contact" id="edit-contact" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]">
                    </div>

                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi</label>
                        <textarea name="description" id="edit-description" rows="3" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713]"></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                    <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 rounded-full text-xs font-semibold text-gray-600 hover:bg-gray-100">Batal</button>
                    <button type="submit" class="bg-[#5B0713] hover:bg-[#46040D] text-white font-bold text-xs px-6 py-2.5 rounded-full transition shadow-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    @include('partials.submit-event-modal')

    <script>
        function openEditModal(item) {
            document.getElementById('edit-submission-form').action = '/admin/submissions/' + item.id + '/update';
            document.getElementById('edit-title').value = item.title || '';
            document.getElementById('edit-type').value = item.type || 'event';
            document.getElementById('edit-category').value = item.category || 'Kreativitas';
            document.getElementById('edit-organizer').value = item.organizer || '';
            document.getElementById('edit-status').value = item.status || 'pending';
            document.getElementById('edit-date').value = item.event_date || '';
            document.getElementById('edit-time').value = item.event_time || '09.00 - 17.00 WIB';
            document.getElementById('edit-location').value = item.location || '';
            document.getElementById('edit-price').value = item.price || '';
            document.getElementById('edit-contact').value = item.contact || '';
            document.getElementById('edit-description').value = item.description || '';
            document.getElementById('edit-thumbnail-file').value = '';
            document.getElementById('edit-thumbnail-url').value = (item.thumbnail && item.thumbnail.startsWith('http')) ? item.thumbnail : '';

            const previewImg = document.getElementById('edit-thumb-preview-img');
            const placeholder = document.getElementById('edit-thumb-placeholder');
            if (item.thumbnail) {
                previewImg.src = item.thumbnail.startsWith('http') ? item.thumbnail : '/' + item.thumbnail;
                previewImg.classList.remove('hidden');
                placeholder.classList.add('hidden');
            } else {
                previewImg.src = '';
                previewImg.classList.add('hidden');
                placeholder.classList.remove('hidden');
            }

            const modal = document.getElementById('edit-submission-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        document.getElementById('edit-thumbnail-file')?.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    const previewImg = document.getElementById('edit-thumb-preview-img');
                    const placeholder = document.getElementById('edit-thumb-placeholder');
                    previewImg.src = ev.target.result;
                    previewImg.classList.remove('hidden');
                    placeholder.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        function closeEditModal() {
            const modal = document.getElementById('edit-submission-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>

</body>
</html>
