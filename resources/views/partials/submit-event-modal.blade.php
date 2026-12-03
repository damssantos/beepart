<!-- Submit Event / Lowongan Modal -->
<div id="submit-event-modal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 backdrop-blur-xs p-4 overflow-y-auto">
    <div class="bg-white rounded-3xl max-w-xl w-full p-6 sm:p-8 shadow-2xl relative my-8 border border-gray-100">
        <!-- Close Button -->
        <button type="button" onclick="closeSubmitEventModal()" class="absolute top-5 right-5 w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500 hover:text-gray-800 flex items-center justify-center transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <!-- Header -->
        <div class="inline-flex items-center gap-1.5 bg-[#FEE2E2] text-[#991B1B] text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider mb-2">
            <span>+ PUBLIKASIKAN DI BEPART</span>
        </div>
        <h3 class="font-serif-title text-2xl font-bold text-gray-900">Submit Event Baru</h3>
        <p class="text-xs text-gray-500 mt-1">Ajukan publikasi event, workshop, festival, atau open recruitment panitia di platform BePart.</p>

        <!-- Type Switcher -->
        <div class="grid grid-cols-2 gap-2 p-1 bg-gray-100 rounded-2xl mt-5">
            <button type="button" id="submit-tab-event" onclick="switchSubmitType('event')" class="py-2 rounded-xl text-xs font-bold bg-[#5B0713] text-white shadow-2xs transition">
                Event & Kegiatan
            </button>
            <button type="button" id="submit-tab-volunteer" onclick="switchSubmitType('volunteer')" class="py-2 rounded-xl text-xs font-semibold text-gray-600 hover:text-gray-900 transition">
                Lowongan Panitia / Volunteer
            </button>
        </div>

        <!-- Form -->
        <form id="submit-event-form" action="{{ route('submissions.store') }}" method="POST" enctype="multipart/form-data" class="mt-5 space-y-4">
            @csrf
            <input type="hidden" name="type" id="submit-type-input" value="event">

            <!-- Thumbnail Upload -->
            <div class="p-3.5 rounded-2xl bg-gray-50 border border-gray-200/80 space-y-2.5">
                <div class="flex items-center justify-between">
                    <label class="block text-xs font-bold text-gray-800">Thumbnail / Poster Acara</label>
                    <span class="text-[10px] text-gray-400">JPG, PNG, WEBP (Maks. 10MB)</span>
                </div>
                <div class="flex items-center gap-3.5">
                    <div class="w-20 aspect-[16/10] rounded-xl overflow-hidden bg-gradient-to-br from-[#5B0713] to-[#2B0407] shrink-0 flex items-center justify-center border border-gray-200">
                        <img id="submit-thumb-preview" src="" alt="Preview" class="hidden w-full h-full object-cover">
                        <span id="submit-thumb-placeholder" class="text-[10px] text-rose-200 font-semibold">Poster</span>
                    </div>
                    <div class="flex-1 space-y-1.5">
                        <input type="file" name="thumbnail_file" id="submit-thumbnail-file" accept="image/*" class="block w-full text-[11px] text-gray-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-full file:border-0 file:text-[11px] file:font-semibold file:bg-[#5B0713] file:text-white hover:file:bg-[#46040D] cursor-pointer">
                        <input type="text" name="thumbnail_url" placeholder="Atau tempel URL gambar (opsional)" class="w-full border border-gray-200 rounded-lg px-2.5 py-1 text-[11px] bg-white outline-none focus:border-[#5B0713]">
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="sm:col-span-2">
                    <label id="submit-name-label" class="block text-xs font-semibold text-gray-700 mb-1">Nama Event / Kegiatan</label>
                    <input type="text" name="title" required placeholder="Contoh: Festival Musik Nusantara 2026" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713] transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kategori</label>
                    <select name="category" id="submit-category-select" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-gray-700 bg-white outline-none focus:border-[#5B0713] transition">
                        <option value="Kreativitas">Kreativitas</option>
                        <option value="Hiburan">Hiburan</option>
                        <option value="Edukasi">Edukasi</option>
                        <option value="Olahraga">Olahraga</option>
                        <option value="Sosial">Sosial</option>
                        <option value="Lingkungan">Lingkungan</option>
                        <option value="Kompetisi">Kompetisi</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Nama Penyelenggara</label>
                    <input type="text" name="organizer" required placeholder="Nama komunitas / organisasi" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713] transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Tanggal Pelaksanaan</label>
                    <input type="date" name="event_date" required class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs text-gray-700 outline-none focus:border-[#5B0713] transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Lokasi / Kota</label>
                    <input type="text" name="location" required placeholder="Contoh: M Bloc Space, Jakarta" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713] transition">
                </div>

                <div>
                    <label id="submit-fee-label" class="block text-xs font-semibold text-gray-700 mb-1">Biaya Tiket / Pendaftaran</label>
                    <input type="text" name="price" required placeholder="Contoh: Gratis atau Rp 95.000" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713] transition">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Kontak WhatsApp / Email</label>
                    <input type="text" name="contact" required placeholder="0812xxxxxxxx / email" class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713] transition">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-gray-700 mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" required placeholder="Jelaskan secara singkat konsep acara, target peserta, atau divisi yang dibutuhkan..." class="w-full border border-gray-200 rounded-xl px-3.5 py-2.5 text-xs outline-none focus:border-[#5B0713] transition"></textarea>
                </div>
            </div>

            <!-- Modal Footer Buttons -->
            <div class="flex items-center justify-end gap-3 pt-3 border-t border-gray-100">
                <button type="button" onclick="closeSubmitEventModal()" class="px-5 py-2.5 rounded-full text-xs font-semibold text-gray-600 hover:bg-gray-100 transition">
                    Batal
                </button>
                <button type="submit" class="bg-[#5B0713] hover:bg-[#46040D] text-white font-bold text-xs sm:text-sm px-6 py-2.5 rounded-full transition shadow-sm flex items-center gap-1.5">
                    <span>Kirim Pengajuan</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

@if(session('success'))
    <div id="flash-success-toast" class="fixed bottom-6 right-6 z-[110] bg-[#5B0713] text-white text-xs font-semibold px-5 py-3.5 rounded-2xl shadow-xl border border-rose-400/30 flex items-center gap-2.5">
        <svg class="w-4 h-4 text-emerald-300 shrink-0" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    <script>
        setTimeout(() => {
            document.getElementById('flash-success-toast')?.remove();
        }, 4500);
    </script>
@endif

<script>
    function openSubmitEventModal() {
        const modal = document.getElementById('submit-event-modal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
    }

    function closeSubmitEventModal() {
        const modal = document.getElementById('submit-event-modal');
        if (modal) {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    }

    function switchSubmitType(type) {
        const tabEvent = document.getElementById('submit-tab-event');
        const tabVolunteer = document.getElementById('submit-tab-volunteer');
        const nameLabel = document.getElementById('submit-name-label');
        const feeLabel = document.getElementById('submit-fee-label');
        const typeInput = document.getElementById('submit-type-input');

        typeInput.value = type;

        if (type === 'event') {
            tabEvent.className = 'py-2 rounded-xl text-xs font-bold bg-[#5B0713] text-white shadow-2xs transition';
            tabVolunteer.className = 'py-2 rounded-xl text-xs font-semibold text-gray-600 hover:text-gray-900 transition';
            nameLabel.textContent = 'Nama Event / Kegiatan';
            feeLabel.textContent = 'Biaya Tiket / Pendaftaran';
        } else {
            tabVolunteer.className = 'py-2 rounded-xl text-xs font-bold bg-[#5B0713] text-white shadow-2xs transition';
            tabEvent.className = 'py-2 rounded-xl text-xs font-semibold text-gray-600 hover:text-gray-900 transition';
            nameLabel.textContent = 'Nama Acara & Posisi Kepanitiaan';
            feeLabel.textContent = 'Kompensasi (Paid / Unpaid / Fee)';
        }
    }

    document.getElementById('submit-thumbnail-file')?.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (ev) {
                const img = document.getElementById('submit-thumb-preview');
                const placeholder = document.getElementById('submit-thumb-placeholder');
                img.src = ev.target.result;
                img.classList.remove('hidden');
                placeholder.classList.add('hidden');
            };
            reader.readAsDataURL(file);
        }
    });

    document.getElementById('submit-event-modal')?.addEventListener('click', function (e) {
        if (e.target === this) {
            closeSubmitEventModal();
        }
    });
</script>
