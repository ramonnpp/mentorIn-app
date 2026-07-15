<div x-show="currentMenu === 'section-manager'" x-transition>
    <div class="mb-6 border-b border-slate-200 pb-4">
        <h2 class="text-2xl font-black tracking-tight">Section Manager</h2>
        <p class="text-slate-500 text-sm">Kelola seluruh 8 blok area konten landing page secara realtime ke database
            tanpa bongkar codingan.</p>
    </div>

    @if (session('success') && session('active_menu') === 'section-manager')
        <div class="bg-green-50 text-green-600 text-xs p-4 rounded-xl mb-4 border border-green-200 font-semibold">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-[1.2fr_2fr] gap-6 items-start" x-data="{
        @foreach (['hero', 'mockup', 'masalah', 'kategori', 'fitur', 'cara_kerja', 'harga', 'faq'] as $id)
                status{{ ucfirst(Str::camel($id)) }}: {{ isset($sections[$id]) && $sections[$id]->is_published ? 'true' : 'false' }}, @endforeach
        dummy: false
    }">

        <!-- KOLOM KIRI: MENU SELECTOR LIST SECTION (8 SECTION) -->
        <div class="bg-white border border-slate-200 p-5 rounded-2xl shadow-sm">
            <h3 class="text-xs font-black text-slate-400 uppercase tracking-wider mb-4">Daftar Komponen Beranda</h3>
            <div class="flex flex-col gap-2.5">

                @php
                    $menuItems = [
                        ['id' => 'hero', 'title' => 'Hero Section', 'state' => 'statusHero'],
                        ['id' => 'mockup', 'title' => 'Mockup Mentor', 'state' => 'statusMockup'],
                        ['id' => 'masalah', 'title' => 'Masalah Section', 'state' => 'statusMasalah'],
                        ['id' => 'kategori', 'title' => 'Kategori Belajar', 'state' => 'statusKategori'],
                        ['id' => 'fitur', 'title' => 'Fitur Utama', 'state' => 'statusFitur'],
                        ['id' => 'cara_kerja', 'title' => 'Cara Kerja', 'state' => 'statusCaraKerja'],
                        ['id' => 'harga', 'title' => 'Pricing Section', 'state' => 'statusHarga'],
                        ['id' => 'faq', 'title' => 'FAQ Konten', 'state' => 'statusFaq'],
                    ];
                @endphp

                @foreach ($menuItems as $item)
                    <div :class="activeSectionEdit === '{{ $item['id'] }}' ?
                        'border-primary ring-2 ring-primary/10 bg-purple-50/30' : 'border-slate-200 bg-slate-50'"
                        class="flex items-center justify-between p-3.5 border rounded-xl transition-all">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="text-slate-400 cursor-move shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 8h16M4 16h16" />
                                </svg>
                            </div>
                            <div class="truncate">
                                <h4 class="font-bold text-sm text-slate-800 truncate">{{ $item['title'] }}</h4>
                                <span
                                    :class="{{ $item['state'] }} ? 'bg-emerald-100 text-emerald-700' :
                                        'bg-slate-200 text-slate-600'"
                                    class="text-[9px] font-bold px-1.5 py-0.5 rounded uppercase"
                                    x-text="{{ $item['state'] }} ? 'Active' : 'Draft'"></span>
                            </div>
                        </div>
                        <button @click="activeSectionEdit = '{{ $item['id'] }}'"
                            class="text-slate-400 hover:text-primary text-xs font-semibold shrink-0 transition-colors ml-2 flex items-center gap-0.5">
                            ✏️ Edit
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- KOLOM KANAN: PANEL EDITOR KONTEN DETAIL FORM -->
        <div class="bg-white border border-slate-200 p-6 rounded-2xl shadow-sm">

            <!-- 1. FORM HERO -->
            <div x-show="activeSectionEdit === 'hero'">
                <form action="{{ route('admin.sections.update', 'hero') }}" method="POST" class="flex flex-col gap-4">
                    @csrf
                    <div class="flex justify-between items-center mb-1">
                        <h3 class="text-base font-black text-dark">Editor: Hero Section</h3>
                        <label class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer"><input
                                type="checkbox" name="is_published" value="1" x-model="statusHero"
                                class="accent-primary"> Nyalakan Section</label>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Badge Teks Atas</label>
                        <input type="text" name="content[badge]"
                            value="{{ $sections['hero']->content['badge'] ?? '' }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Headline (H1)</label>
                        <textarea name="content[headline]" rows="2"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">{{ $sections['hero']->content['headline'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Subheadline</label>
                        <textarea name="content[subheadline]" rows="3"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">{{ $sections['hero']->content['subheadline'] ?? '' }}</textarea>
                    </div>
                    <button type="submit"
                        class="w-full py-2.5 bg-primary text-white font-bold rounded-xl text-xs hover:bg-primary-dark transition-colors shadow-sm">Simpan
                        Komponen Hero</button>
                </form>
            </div>

            <!-- 2. FORM MOCKUP MENTOR SUPER DETAIL (SESUAI FOTO MOCKUP)[cite: 1] -->
            <div x-show="activeSectionEdit === 'mockup'">
                <form action="{{ route('admin.sections.update', 'mockup') }}" method="POST"
                    class="flex flex-col gap-4">
                    @csrf
                    <div class="flex justify-between items-center mb-1">
                        <h3 class="text-base font-black text-dark">Editor: Mockup Contoh Mentor</h3>
                        <label class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer">
                            <input type="checkbox" name="is_published" value="1" x-model="statusMockup"
                                class="accent-primary"> Nyalakan Section
                        </label>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 border-b border-slate-100 pb-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Judul Utama
                                Mockup</label>
                            <input type="text" name="content[title]"
                                value="{{ $sections['mockup']->content['title'] ?? '' }}"
                                class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Sub Judul
                                Mockup</label>
                            <input type="text" name="content[subtitle]"
                                value="{{ $sections['mockup']->content['subtitle'] ?? '' }}"
                                class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                        </div>
                    </div>

                    <!-- BLOK EDIT MENTOR 1 -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 flex flex-col gap-3">
                        <h4 class="text-xs font-black text-primary uppercase">Kartu Mentor 1 (Atas)</h4>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Nama
                                    Mentor</label>
                                <input type="text" name="content[m1_nama]"
                                    value="{{ $sections['mockup']->content['m1_nama'] ?? '' }}"
                                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-primary">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Nama Program
                                    Studi / Matkul</label>
                                <input type="text" name="content[m1_matkul]"
                                    value="{{ $sections['mockup']->content['m1_matkul'] ?? '' }}"
                                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-primary">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Keterangan
                                    Sub-Nama (cth: Terverifikasi Kampus)</label>
                                <input type="text" name="content[m1_sub]"
                                    value="{{ $sections['mockup']->content['m1_sub'] ?? '' }}"
                                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-primary">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Rating
                                    (Angka)</label>
                                <input type="text" name="content[m1_rating]"
                                    value="{{ $sections['mockup']->content['m1_rating'] ?? '' }}"
                                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-primary">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Kategori/Tag
                                    Badge 1</label>
                                <input type="text" name="content[m1_tag1]"
                                    value="{{ $sections['mockup']->content['m1_tag1'] ?? '' }}"
                                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-primary">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Kategori/Tag
                                    Badge 2</label>
                                <input type="text" name="content[m1_tag2]"
                                    value="{{ $sections['mockup']->content['m1_tag2'] ?? '' }}"
                                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-primary">
                            </div>
                        </div>
                    </div>

                    <!-- BLOK EDIT MENTOR 2 -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 flex flex-col gap-3">
                        <h4 class="text-xs font-black text-secondary uppercase">Kartu Mentor 2 (Bawah)</h4>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Nama
                                    Mentor</label>
                                <input type="text" name="content[m2_nama]"
                                    value="{{ $sections['mockup']->content['m2_nama'] ?? '' }}"
                                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-primary">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Nama Program
                                    Studi / Matkul</label>
                                <input type="text" name="content[m2_matkul]"
                                    value="{{ $sections['mockup']->content['m2_matkul'] ?? '' }}"
                                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-primary">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Keterangan
                                    Sub-Nama (cth: Expert)</label>
                                <input type="text" name="content[m2_sub]"
                                    value="{{ $sections['mockup']->content['m2_sub'] ?? '' }}"
                                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-primary">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Rating
                                    (Angka)</label>
                                <input type="text" name="content[m2_rating]"
                                    value="{{ $sections['mockup']->content['m2_rating'] ?? '' }}"
                                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-primary">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Kategori/Tag
                                    Badge 1</label>
                                <input type="text" name="content[m2_tag1]"
                                    value="{{ $sections['mockup']->content['m2_tag1'] ?? '' }}"
                                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-primary">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Kategori/Tag
                                    Badge 2</label>
                                <input type="text" name="content[m2_tag2]"
                                    value="{{ $sections['mockup']->content['m2_tag2'] ?? '' }}"
                                    class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-xs focus:outline-none focus:border-primary">
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full py-2.5 bg-primary text-white font-bold rounded-xl text-xs hover:bg-primary-dark transition-colors shadow-sm">Simpan
                        Komponen Mockup</button>
                </form>
            </div>

            <!-- 3. FORM MASALAH -->
            <div x-show="activeSectionEdit === 'masalah'">
                <form action="{{ route('admin.sections.update', 'masalah') }}" method="POST"
                    class="flex flex-col gap-4">
                    @csrf
                    <div class="flex justify-between items-center mb-1">
                        <h3 class="text-base font-black text-dark">Editor: Section Masalah</h3>
                        <label class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer"><input
                                type="checkbox" name="is_published" value="1" x-model="statusMasalah"
                                class="accent-primary"> Nyalakan Section</label>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Deskripsi Narasi Masalah
                            Utama</label>
                        <textarea name="content[title]" rows="3"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">{{ $sections['masalah']->content['title'] ?? '' }}</textarea>
                    </div>
                    <button type="submit"
                        class="w-full py-2.5 bg-primary text-white font-bold rounded-xl text-xs hover:bg-primary-dark transition-colors shadow-sm">Simpan
                        Komponen Masalah</button>
                </form>
            </div>

            <!-- 4. FORM KATEGORI -->
            <div x-show="activeSectionEdit === 'kategori'">
                <form action="{{ route('admin.sections.update', 'kategori') }}" method="POST"
                    class="flex flex-col gap-4">
                    @csrf
                    <div class="flex justify-between items-center mb-1">
                        <h3 class="text-base font-black text-dark">Editor: Kategori Belajar (4 Data)</h3>
                        <label class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer"><input
                                type="checkbox" name="is_published" value="1" x-model="statusKategori"
                                class="accent-primary"> Nyalakan Section</label>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        @for ($i = 1; $i <= 4; $i++)
                            <div>
                                <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Item Kategori
                                    {{ $i }}</label>
                                <input type="text" name="content[kategori_{{ $i }}]"
                                    value="{{ $sections['kategori']->content['kategori_' . $i] ?? '' }}"
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                            </div>
                        @endfor
                    </div>
                    <button type="submit"
                        class="w-full py-2.5 bg-primary text-white font-bold rounded-xl text-xs hover:bg-primary-dark transition-colors shadow-sm">Simpan
                        Komponen Kategori</button>
                </form>
            </div>

            <!-- 5. FORM FITUR -->
            <div x-show="activeSectionEdit === 'fitur'">
                <form action="{{ route('admin.sections.update', 'fitur') }}" method="POST"
                    class="flex flex-col gap-4">
                    @csrf
                    <div class="flex justify-between items-center mb-1">
                        <h3 class="text-base font-black text-dark">Editor: Fitur Utama</h3>
                        <label class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer"><input
                                type="checkbox" name="is_published" value="1" x-model="statusFitur"
                                class="accent-primary"> Nyalakan Section</label>
                    </div>
                    @for ($i = 1; $i <= 3; $i++)
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Poin Fitur
                                {{ $i }}</label>
                            <input type="text" name="content[fitur_{{ $i }}]"
                                value="{{ $sections['fitur']->content['fitur_' . $i] ?? '' }}"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                        </div>
                    @endfor
                    <button type="submit"
                        class="w-full py-2.5 bg-primary text-white font-bold rounded-xl text-xs hover:bg-primary-dark transition-colors shadow-sm">Simpan
                        Komponen Fitur</button>
                </form>
            </div>

            <!-- 6. FORM CARA KERJA -->
            <div x-show="activeSectionEdit === 'cara_kerja'">
                <form action="{{ route('admin.sections.update', 'cara_kerja') }}" method="POST"
                    class="flex flex-col gap-4">
                    @csrf
                    <div class="flex justify-between items-center mb-1">
                        <h3 class="text-base font-black text-dark">Editor: Alur Cara Kerja</h3>
                        <label class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer"><input
                                type="checkbox" name="is_published" value="1" x-model="statusCaraKerja"
                                class="accent-primary"> Nyalakan Section</label>
                    </div>
                    @for ($i = 1; $i <= 4; $i++)
                        <div>
                            <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Langkah Langkah
                                {{ $i }}</label>
                            <input type="text" name="content[langkah_{{ $i }}]"
                                value="{{ $sections['cara_kerja']->content['langkah_' . $i] ?? '' }}"
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                        </div>
                    @endfor
                    <button type="submit"
                        class="w-full py-2.5 bg-primary text-white font-bold rounded-xl text-xs hover:bg-primary-dark transition-colors shadow-sm">Simpan
                        Cara Kerja</button>
                </form>
            </div>

            <!-- 7. FORM HARGA -->
            <div x-show="activeSectionEdit === 'harga'">
                <form action="{{ route('admin.sections.update', 'harga') }}" method="POST"
                    class="flex flex-col gap-4">
                    @csrf
                    <div class="flex justify-between items-center mb-2">
                        <h3 class="text-base font-black text-dark">Editor: Tarif & Harga</h3>
                        <label class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer"><input
                                type="checkbox" name="is_published" value="1" x-model="statusHarga"
                                class="accent-primary"> Nyalakan Section</label>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Tarif Hitungan
                            Menit</label>
                        <input type="text" name="content[tarif_menit]"
                            value="{{ $sections['harga']->content['tarif_menit'] ?? '' }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-400 uppercase mb-1">Tarif Hitungan
                            Sesi</label>
                        <input type="text" name="content[tarif_sesi]"
                            value="{{ $sections['harga']->content['tarif_sesi'] ?? '' }}"
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                    </div>
                    <button type="submit"
                        class="w-full py-2.5 bg-primary text-white font-bold rounded-xl text-xs hover:bg-primary-dark transition-colors shadow-sm">Simpan
                        Tarif</button>
                </form>
            </div>

            <!-- 8. FORM FAQ -->
            <div x-show="activeSectionEdit === 'faq'">
                <form action="{{ route('admin.sections.update', 'faq') }}" method="POST"
                    class="flex flex-col gap-4">
                    @csrf
                    <div class="flex justify-between items-center mb-1">
                        <h3 class="text-base font-black text-dark">Editor: Frequently Asked Questions</h3>
                        <label class="inline-flex items-center gap-2 text-xs font-bold cursor-pointer"><input
                                type="checkbox" name="is_published" value="1" x-model="statusFaq"
                                class="accent-primary"> Nyalakan FAQ</label>
                    </div>
                    <div class="border-b border-slate-100 pb-2">
                        <label class="block text-xs font-black text-primary uppercase mb-1">Pertanyaan & Jawaban
                            1</label>
                        <input type="text" name="content[tanya_1]" placeholder="Pertanyaan 1"
                            value="{{ $sections['faq']->content['tanya_1'] ?? '' }}"
                            class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm mb-2 focus:outline-none focus:border-primary">
                        <textarea name="content[jawab_1]" rows="2" placeholder="Jawaban 1"
                            class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">{{ $sections['faq']->content['jawab_1'] ?? '' }}</textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-primary uppercase mb-1">Pertanyaan & Jawaban
                            2</label>
                        <input type="text" name="content[tanya_2]" placeholder="Pertanyaan 2"
                            value="{{ $sections['faq']->content['tanya_2'] ?? '' }}"
                            class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm mb-2 focus:outline-none focus:border-primary">
                        <textarea name="content[jawab_2]" rows="2" placeholder="Jawaban 2"
                            class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">{{ $sections['faq']->content['jawab_2'] ?? '' }}</textarea>
                    </div>
                    <button type="submit"
                        class="w-full py-2.5 bg-primary text-white font-bold rounded-xl text-xs hover:bg-primary-dark transition-colors shadow-sm">Simpan
                        Data FAQ</button>
                </form>
            </div>

        </div>
    </div>
</div>
