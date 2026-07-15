<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>MentorIn - Peer-to-Peer Academic Marketplace</title>

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Alpine.js untuk Handling Animasi & State Instan -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Kustomisasi Warna & Utility Khusus Tailwind -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#A855F7',
                        'primary-dark': '#7E22CE',
                        secondary: '#C084FC',
                        'accent-soft': '#E9D5FF',
                        dark: '#0F172A',
                        muted: '#64748B',
                        light: '#F8FAFC',
                    }
                }
            }
        }
    </script>

    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #F8FAFC;
        }

        ::-webkit-scrollbar-thumb {
            background: #C084FC;
            border-radius: 999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #A855F7;
        }

        /* Spinner Khusus untuk Loading Screen */
        .custom-spinner {
            border: 4px solid rgba(233, 213, 255, 0.1);
            border-top: 4px solid #A855F7;
            border-right: 4px solid #C084FC;
        }

        /* STYLING ANIMASI SCROLL (Intersection Observer) */
        .reveal-item {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 0.85s cubic-bezier(0.4, 0, 0.2, 1), transform 0.85s cubic-bezier(0.4, 0, 0.2, 1);
            will-change: opacity, transform;
        }

        .reveal-item.active {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>

<body class="bg-light text-dark antialiased overflow-x-hidden relative" x-data="{ scrollToTopBtn: false }"
    @scroll.window="scrollToTopBtn = (window.pageYOffset > 500)">

    <!-- SCREEN ANIMASI LOADING ELEGAN & SERASI -->
    <div id="loading-screen"
        class="fixed inset-0 bg-light z-[9999] flex flex-col items-center justify-center transition-all duration-500">
        <div class="relative flex items-center justify-center">
            <div class="absolute w-32 h-32 bg-primary/10 rounded-full blur-xl animate-ping"></div>
            <div
                class="text-4xl md:text-5xl font-black tracking-tighter text-primary animate-[bounce_2s_infinite] drop-shadow-[0_0_15px_rgba(168,85,247,0.3)]">
                Mentor<span class="text-secondary drop-shadow-[0_0_15px_rgba(192,132,252,0.3)]">In</span>
            </div>
        </div>
        <p class="text-slate-500 text-xs font-semibold tracking-widest uppercase mt-4 animate-pulse">
            Menyiapkan Halaman...
        </p>
    </div>

    <!-- TOMBOL SCROLL TO TOP MELAYANG -->
    <button id="btn-scroll-top" x-show="scrollToTopBtn" x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95" @click="window.scrollTo({top: 0, behavior: 'smooth'})"
        class="fixed bottom-6 right-6 z-40 w-12 h-12 rounded-full bg-primary text-white flex items-center justify-center font-bold shadow-lg border border-transparent hover:bg-primary-dark hover:-translate-y-1 hover:shadow-xl active:translate-y-0 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary"
        aria-label="Kembali ke atas">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"
            stroke-width="2.5">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 10l7-7m0 0l7 7m-7-7v18" />
        </svg>
    </button>

    <!-- HEADER & NAVBAR -->
    <header x-data="{ mobileMenuOpen: false }"
        class="w-full bg-white/85 border-b border-slate-200 sticky top-0 z-[100] backdrop-blur-md">
        <nav class="max-w-[1180px] mx-auto px-6 py-4 flex justify-between items-center gap-6 relative">
            <div
                class="text-2xl font-extrabold text-primary tracking-tighter transition-all duration-200 hover:scale-105 hover:-rotate-1 cursor-pointer">
                Mentor<span class="text-secondary">In</span>
            </div>

            <!-- Desktop Links -->
            <div class="hidden md:flex items-center gap-[26px] text-[0.95rem]">
                <a href="#masalah"
                    class="text-muted no-underline font-semibold relative py-1 hover:text-primary transition-colors duration-200 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-primary after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200 after:origin-right hover:after:origin-left">Masalah</a>
                <a href="#kategori"
                    class="text-muted no-underline font-semibold relative py-1 hover:text-primary transition-colors duration-200 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-primary after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200 after:origin-right hover:after:origin-left">Kategori</a>
                <a href="#fitur"
                    class="text-muted no-underline font-semibold relative py-1 hover:text-primary transition-colors duration-200 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-primary after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200 after:origin-right hover:after:origin-left">Fitur</a>
                <a href="#cara-kerja"
                    class="text-muted no-underline font-semibold relative py-1 hover:text-primary transition-colors duration-200 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-primary after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200 after:origin-right hover:after:origin-left">Cara
                    Kerja</a>
                <a href="#harga"
                    class="text-muted no-underline font-semibold relative py-1 hover:text-primary transition-colors duration-200 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-primary after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200 after:origin-right hover:after:origin-left">Harga</a>
                <a href="#faq"
                    class="text-muted no-underline font-semibold relative py-1 hover:text-primary transition-colors duration-200 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-[2px] after:bg-primary after:scale-x-0 hover:after:scale-x-100 after:transition-transform after:duration-200 after:origin-right hover:after:origin-left">FAQ</a>
            </div>

            <a class="hidden md:inline-flex items-center justify-center px-5 py-3 rounded-full bg-primary text-white font-bold no-underline shadow-[0_8px_20px_rgba(168,85,247,0.2)] hover:bg-primary-dark hover:-translate-y-[2px] hover:shadow-[0_12px_28px_rgba(168,85,247,0.35)] transition-all duration-200"
                href="{{ route('login') }}">Coba Sekarang</a>

            <!-- Hamburger Button (Mobile) -->
            <div @click="mobileMenuOpen = !mobileMenuOpen"
                class="block md:hidden w-10 h-10 bg-primary rounded-lg relative cursor-pointer group">
                <span class="absolute w-[22px] h-[3px] bg-white rounded-[2px] left-[9px] transition-all duration-200"
                    :class="mobileMenuOpen ? 'top-[19px] translate-y-0 rotate-45' : 'top-[12px]'"></span>
                <span
                    class="absolute w-[22px] h-[3px] bg-white rounded-[2px] left-[9px] top-[19px] transition-all duration-200"
                    :class="mobileMenuOpen ? 'opacity-0' : 'opacity-100'"></span>
                <span class="absolute w-[22px] h-[3px] bg-white rounded-[2px] left-[9px] transition-all duration-200"
                    :class="mobileMenuOpen ? 'bottom-[18px] translate-y-0 -rotate-45' : 'bottom-[11px]'"></span>
            </div>

            <!-- Mobile Dropdown Links -->
            <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" x-transition
                class="absolute top-full left-6 right-6 bg-white border border-slate-200 rounded-[18px] p-5 flex flex-col gap-4 items-stretch shadow-[0_16px_36px_rgba(15,23,42,0.15)] md:hidden">
                <a href="#masalah" @click="mobileMenuOpen = false"
                    class="text-muted no-underline font-semibold text-[1.05rem] py-2 px-3 rounded-md hover:bg-light hover:text-primary transition-all">Masalah</a>
                <a href="#fitur" @click="mobileMenuOpen = false"
                    class="text-muted no-underline font-semibold text-[1.05rem] py-2 px-3 rounded-md hover:bg-light hover:text-primary transition-all">Fitur</a>
                <a href="#kategori" @click="mobileMenuOpen = false"
                    class="text-muted no-underline font-semibold text-[1.05rem] py-2 px-3 rounded-md hover:bg-light hover:text-primary transition-all">Kategori</a>
                <a href="#cara-kerja" @click="mobileMenuOpen = false"
                    class="text-muted no-underline font-semibold text-[1.05rem] py-2 px-3 rounded-md hover:bg-light hover:text-primary transition-all">Cara
                    Kerja</a>
                <a href="#harga" @click="mobileMenuOpen = false"
                    class="text-muted no-underline font-semibold text-[1.05rem] py-2 px-3 rounded-md hover:bg-light hover:text-primary transition-all">Harga</a>
                <a href="#faq" @click="mobileMenuOpen = false"
                    class="text-muted no-underline font-semibold text-[1.05rem] py-2 px-3 rounded-md hover:bg-light hover:text-primary transition-all">FAQ</a>
            </div>
        </nav>
    </header>

    <main class="max-w-[1180px] mx-auto px-6">

        <!-- 1. HERO SECTION & 2. MOCKUP MENTOR -->
        <section class="py-[35px] md:py-[56px] grid grid-cols-1 md:grid-cols-[1.1fr_0.9fr] gap-[52px] items-center">

            <!-- BAGIAN KIRI: HERO KONTEN -->
            @if (!isset($sections['hero']) || $sections['hero']->is_published)
                <div>
                    <div
                        class="inline-flex items-center gap-2 bg-accent-soft text-primary-dark px-3 py-2 rounded-full text-[0.9rem] font-bold mb-[18px] animate-[pulse_3s_infinite]">
                        {{ $sections['hero']->content['badge'] ?? 'Marketplace tutor akademik antar mahasiswa' }}
                    </div>
                    <h1 class="text-[2.4rem] md:text-[4.2rem] font-extrabold tracking-tighter leading-[1.04] mb-[22px]">
                        {{ $sections['hero']->content['headline'] ?? 'Belajar lebih cepat bersama mentor yang memahami ritme kampusmu.' }}
                    </h1>
                    <p class="text-[1.12rem] text-muted mb-[30px] max-w-[650px]">
                        {{ $sections['hero']->content['subheadline'] ?? 'MentorIn mempertemukan mahasiswa yang membutuhkan bimbingan akademik dengan rekan mahasiswa berprestasi yang menguasai mata kuliah tertentu. Sesi belajar dapat dilakukan melalui video call, dengan pembayaran fleksibel per menit atau per sesi.' }}
                    </p>
                    <div class="flex flex-wrap gap-[14px] mb-[26px]">
                        <a class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-primary text-white font-bold no-underline shadow-md hover:bg-primary-dark hover:-translate-y-[3px] hover:shadow-lg transition-all"
                            href="{{ route('login') }}">Temukan Mentor</a>
                        <a class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-white text-primary font-bold no-underline border border-slate-200 hover:bg-accent-soft hover:border-secondary hover:text-primary-dark hover:-translate-y-[3px] transition-all"
                            href="#mentor">Jadi Mentor</a>
                    </div>
                    <div class="flex flex-wrap gap-[18px] text-muted text-[0.95rem]">
                        <span class="hover:text-primary-dark hover:translate-x-[2px] transition-all cursor-default">✓
                            Harga lebih terjangkau</span>
                        <span class="hover:text-primary-dark hover:translate-x-[2px] transition-all cursor-default">✓
                            Mentor terverifikasi</span>
                        <span class="hover:text-primary-dark hover:translate-x-[2px] transition-all cursor-default">✓
                            Badge kredibilitas</span>
                    </div>
                </div>
            @else
                <div></div>
            @endif

            <!-- BAGIAN KANAN: MOCKUP MENTOR SUPER DINAMIS -->
            @if (!isset($sections['mockup']) || $sections['mockup']->is_published)
                <div
                    class="bg-white border border-slate-200 rounded-[28px] p-6 shadow-md relative group transition-all duration-300 hover:-translate-y-2 hover:rotate-1 hover:shadow-xl before:content-[''] before:absolute before:-inset-[22px] before:bg-gradient-to-br before:from-primary/20 before:to-secondary/12 before:rounded-[36px] before:-z-10">

                    <div class="text-xs font-bold text-slate-400 mb-[22px] uppercase tracking-wide text-center">
                        {{ $sections['mockup']->content['title'] ?? 'TEMUKAN REKAN BELAJAR TERBAIKMU' }}
                        <span
                            class="block text-[11px] text-slate-400 font-normal normal-case mt-1">{{ $sections['mockup']->content['subtitle'] ?? 'pilih mentor berdasarkan program studi dan keahlian terverifikasi.' }}</span>
                    </div>

                    <!-- MENTOR CARD 1 (ATAS) -->
                    <div
                        class="border border-slate-200 rounded-[22px] p-[18px] mb-4 bg-white transition-all duration-300 hover:border-primary hover:-translate-y-[3px] hover:scale-[1.01] hover:shadow-sm">
                        <div class="flex flex-wrap gap-[14px] items-center mb-[14px]">

                            @php
                                $namaM1 = $sections['mockup']->content['m1_nama'] ?? 'Ezra Muhammad Arafa';
                                $words1 = explode(' ', $namaM1);
                                $inisialM1 = strtoupper(
                                    substr($words1[0] ?? 'M', 0, 1) . substr($words1[1] ?? ($words1[0] ?? 'N'), 0, 1),
                                );
                            @endphp
                            <div
                                class="w-[54px] h-[54px] rounded-[16px] bg-gradient-to-br from-primary to-secondary text-white flex items-center justify-center font-extrabold text-[1.1rem] transition-transform duration-300 group-hover:rotate-6 group-hover:scale-105">
                                {{ $inisialM1 }}
                            </div>

                            <div>
                                <h3 class="text-[1rem] font-bold">
                                    {{ $sections['mockup']->content['m1_nama'] ?? 'Ezra Muhammad Arafa' }} - <span
                                        class="text-slate-700 font-semibold">{{ $sections['mockup']->content['m1_matkul'] ?? 'Informatika' }}</span>
                                </h3>
                                <small
                                    class="text-muted block">{{ $sections['mockup']->content['m1_sub'] ?? 'Terverifikasi Kampus' }}</small>

                                <!-- Bintang Dinamis Mentor 1 -->
                                <div class="flex items-center gap-1 text-[0.92rem] mt-0.5" x-data="{ rating: Math.round(parseFloat('{{ $sections['mockup']->content['m1_rating'] ?? '5.0' }}')) }">
                                    <div class="text-amber-400 flex">
                                        <template x-for="i in 5">
                                            <span x-text="i <= rating ? '★' : '☆'"></span>
                                        </template>
                                    </div>
                                    <span class="font-bold text-slate-700 text-xs ml-1"
                                        x-text="'{{ $sections['mockup']->content['m1_rating'] ?? '5.0' }}'"></span>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2 mb-4">
                            <span
                                class="px-[10px] py-[6px] rounded-full bg-slate-100 text-slate-700 text-[0.82rem] font-bold transition-all duration-200 group-hover:bg-accent-soft group-hover:text-primary-dark">
                                {{ $sections['mockup']->content['m1_tag1'] ?? 'Top Mentor' }}
                            </span>
                            <span
                                class="px-[10px] py-[6px] rounded-full bg-slate-100 text-slate-700 text-[0.82rem] font-bold transition-all duration-200 group-hover:bg-accent-soft group-hover:text-primary-dark">
                                {{ $sections['mockup']->content['m1_tag2'] ?? 'Respons cepat' }}
                            </span>
                        </div>
                    </div>

                    <!-- MENTOR CARD 2 (BAWAH) -->
                    <div
                        class="border border-slate-200 rounded-[22px] p-[18px] bg-white transition-all duration-300 hover:border-primary hover:-translate-y-[3px] hover:scale-[1.01] hover:shadow-sm">
                        <div class="flex flex-wrap gap-[14px] items-center mb-[14px]">

                            @php
                                $namaM2 = $sections['mockup']->content['m2_nama'] ?? 'Rizky Fajar';
                                $words2 = explode(' ', $namaM2);
                                $inisialM2 = strtoupper(
                                    substr($words2[0] ?? 'M', 0, 1) . substr($words2[1] ?? ($words2[0] ?? 'N'), 0, 1),
                                );
                            @endphp
                            <div
                                class="w-[54px] h-[54px] rounded-[16px] bg-gradient-to-br from-primary to-secondary text-white flex items-center justify-center font-extrabold text-[1.1rem] transition-transform duration-300 group-hover:rotate-6 group-hover:scale-105">
                                {{ $inisialM2 }}
                            </div>

                            <div>
                                <h3 class="text-[1rem] font-bold">
                                    {{ $sections['mockup']->content['m2_nama'] ?? 'Rizky Fajar' }} - <span
                                        class="text-slate-700 font-semibold">{{ $sections['mockup']->content['m2_matkul'] ?? 'Informatika' }}</span>
                                </h3>
                                <small
                                    class="text-muted block">{{ $sections['mockup']->content['m2_sub'] ?? 'Fuzzy Time Series Expert' }}</small>

                                <!-- Bintang Dinamis Mentor 2 -->
                                <div class="flex items-center gap-1 text-[0.92rem] mt-0.5" x-data="{ rating: Math.round(parseFloat('{{ $sections['mockup']->content['m2_rating'] ?? '4.8' }}')) }">
                                    <div class="text-amber-400 flex">
                                        <template x-for="i in 5">
                                            <span x-text="i <= rating ? '★' : '☆'"></span>
                                        </template>
                                    </div>
                                    <span class="font-bold text-slate-700 text-xs ml-1"
                                        x-text="'{{ $sections['mockup']->content['m2_rating'] ?? '4.8' }}'"></span>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            <span
                                class="px-[10px] py-[6px] rounded-full bg-slate-100 text-slate-700 text-[0.82rem] font-bold transition-all group-hover:bg-accent-soft group-hover:text-primary-dark">
                                {{ $sections['mockup']->content['m2_tag1'] ?? 'Deep Learning' }}
                            </span>
                            <span
                                class="px-[10px] py-[6px] rounded-full bg-slate-100 text-slate-700 text-[0.82rem] font-bold transition-all group-hover:bg-accent-soft group-hover:text-primary-dark">
                                {{ $sections['mockup']->content['m2_tag2'] ?? 'Machine Learning' }}
                            </span>
                        </div>
                    </div>

                </div>
            @endif

        </section>

        <!-- 3. MASALAH SECTION -->
        @if (!isset($sections['masalah']) || $sections['masalah']->is_published)
            <section id="masalah" class="py-[72px] scroll-mt-[35px] reveal-item">
                <div class="max-w-[720px] mb-[34px]">
                    <h2 class="text-[2rem] md:text-[3rem] font-extrabold tracking-tighter leading-[1.1] mb-4">
                        {{ $sections['masalah']->content['title'] ?? 'Masalah akademik mahasiswa sering muncul di saat yang tidak terduga.' }}
                    </h2>
                    <p class="text-muted text-[1.05rem]">Banyak mahasiswa membutuhkan bantuan cepat saat menghadapi
                        tugas, kuis, atau persiapan ujian. Layanan privat konvensional sering mahal dan tidak memahami
                        konteks perkuliahan unik di kampus.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-[18px]">
                    <div
                        class="bg-white border border-slate-200 rounded-[24px] p-6 shadow-[0_4px_20px_rgba(15,23,42,0.02)] transition-all duration-300 hover:-translate-y-2 hover:border-secondary hover:shadow-[0_22px_40px_rgba(168,85,247,0.08)] group">
                        <div
                            class="w-11 h-11 rounded-[14px] bg-accent-soft text-primary flex items-center justify-center text-[1.3rem] mb-4 transition-all duration-300 group-hover:scale-115 group-hover:-rotate-6 group-hover:bg-primary group-hover:text-white">
                            ⏱️</div>
                        <h3 class="text-[1.18rem] font-bold mb-[10px] group-hover:text-primary-dark transition-colors">
                            Waktu terbatas</h3>
                        <p class="text-muted">Mahasiswa sering membutuhkan penjelasan cepat secara instan, bukan paket
                            belajar panjang.</p>
                    </div>
                    <div
                        class="bg-white border border-slate-200 rounded-[24px] p-6 shadow-[0_4px_20px_rgba(15,23,42,0.02)] transition-all duration-300 hover:-translate-y-2 hover:border-secondary hover:shadow-[0_22px_40px_rgba(168,85,247,0.08)] group">
                        <div
                            class="w-11 h-11 rounded-[14px] bg-accent-soft text-primary flex items-center justify-center text-[1.3rem] mb-4 transition-all duration-300 group-hover:scale-115 group-hover:-rotate-6 group-hover:bg-primary group-hover:text-white">
                            💸</div>
                        <h3 class="text-[1.18rem] font-bold mb-[10px] group-hover:text-primary-dark transition-colors">
                            Biaya privat mahal</h3>
                        <p class="text-muted">Jasa tutor luar relatif menguras dompet, terutama untuk penyelesaian satu
                            topik tugas spesifik saja.</p>
                    </div>
                    <div
                        class="bg-white border border-slate-200 rounded-[24px] p-6 shadow-[0_4px_20px_rgba(15,23,42,0.02)] transition-all duration-300 hover:-translate-y-2 hover:border-secondary hover:shadow-[0_22px_40px_rgba(168,85,247,0.08)] group">
                        <div
                            class="w-11 h-11 rounded-[14px] bg-accent-soft text-primary flex items-center justify-center text-[1.3rem] mb-4 transition-all duration-300 group-hover:scale-115 group-hover:-rotate-6 group-hover:bg-primary group-hover:text-white">
                            🎓</div>
                        <h3 class="text-[1.18rem] font-bold mb-[10px] group-hover:text-primary-dark transition-colors">
                            Konteks kampus berbeda</h3>
                        <p class="text-muted">Rekan mahasiswa seangkatan jauh lebih memahami karakteristik materi dan
                            tipe soal dari dosen Anda.</p>
                    </div>
                </div>
            </section>
        @endif

        <!-- 4. KATEGORI SECTION -->
        @if (!isset($sections['kategori']) || $sections['kategori']->is_published)
            <section id="kategori" class="py-[72px] scroll-mt-[35px] reveal-item">
                <div class="max-w-[720px] mb-[34px]">
                    <h2 class="text-[2rem] md:text-[3rem] font-extrabold tracking-tighter leading-[1.1] mb-4">Berbagai
                        Bidang Studi Siap Anda Eksplorasi</h2>
                    <p class="text-muted text-[1.05rem]">Temukan kecocokan topik bimbingan terpopuler yang paling
                        dicari oleh mahasiswa.</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <div
                        class="text-center bg-white border border-slate-200 p-6 rounded-[20px] cursor-pointer transition-all duration-300 hover:-translate-y-[5px] hover:border-primary hover:bg-gradient-to-br hover:from-white hover:to-accent-soft group">
                        <span
                            class="text-[2rem] mb-2 inline-block transition-transform group-hover:scale-125">💻</span>
                        <h4 class="font-bold">{{ $sections['kategori']->content['kategori_1'] ?? 'Web Development' }}
                        </h4>
                    </div>
                    <div
                        class="text-center bg-white border border-slate-200 p-6 rounded-[20px] cursor-pointer transition-all duration-300 hover:-translate-y-[5px] hover:border-primary hover:bg-gradient-to-br hover:from-white hover:to-accent-soft group">
                        <span
                            class="text-[2rem] mb-2 inline-block transition-transform group-hover:scale-125">📊</span>
                        <h4 class="font-bold">{{ $sections['kategori']->content['kategori_2'] ?? 'Data Science' }}
                        </h4>
                    </div>
                    <div
                        class="text-center bg-white border border-slate-200 p-6 rounded-[20px] cursor-pointer transition-all duration-300 hover:-translate-y-[5px] hover:border-primary hover:bg-gradient-to-br hover:from-white hover:to-accent-soft group">
                        <span
                            class="text-[2rem] mb-2 inline-block transition-transform group-hover:scale-125">🛡️</span>
                        <h4 class="font-bold">{{ $sections['kategori']->content['kategori_3'] ?? 'Cybersecurity' }}
                        </h4>
                    </div>
                    <div
                        class="text-center bg-white border border-slate-200 p-6 rounded-[20px] cursor-pointer transition-all duration-300 hover:-translate-y-[5px] hover:border-primary hover:bg-gradient-to-br hover:from-white hover:to-accent-soft group">
                        <span
                            class="text-[2rem] mb-2 inline-block transition-transform group-hover:scale-125">📐</span>
                        <h4 class="font-bold">
                            {{ $sections['kategori']->content['kategori_4'] ?? 'Matematika Teknis' }}</h4>
                    </div>
                </div>
            </section>
        @endif

        <!-- 5. FITUR SECTION -->
        @if (!isset($sections['fitur']) || $sections['fitur']->is_published)
            <section id="fitur" class="py-[72px] scroll-mt-[35px] reveal-item">
                <div class="max-w-[720px] mb-[34px]">
                    <h2 class="text-[2rem] md:text-[3rem] font-extrabold tracking-tighter leading-[1.1] mb-4">MentorIn
                        menawarkan solusi belajar yang fleksibel, terjangkau, dan kredibel.</h2>
                    <p class="text-muted text-[1.05rem]">Platform ini dirancang sebagai ekosistem peer-to-peer yang
                        mempertemukan kebutuhan belajar dengan peluang monetisasi keahlian akademik.</p>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-[18px]">
                    <div
                        class="bg-white border border-slate-200 rounded-[24px] p-6 shadow-[0_4px_20px_rgba(15,23,42,0.02)] transition-all duration-300 hover:-translate-y-2 hover:border-secondary hover:shadow-[0_22px_40px_rgba(168,85,247,0.08)] group">
                        <div
                            class="w-11 h-11 rounded-[14px] bg-accent-soft text-primary flex items-center justify-center text-[1.3rem] mb-4 transition-all duration-300 group-hover:scale-115 group-hover:-rotate-6 group-hover:bg-primary group-hover:text-white">
                            📹</div>
                        <h3 class="text-[1.18rem] font-bold mb-[10px] group-hover:text-primary-dark transition-colors">
                            Video Call Terintegrasi</h3>
                        <p class="text-muted">
                            {{ $sections['fitur']->content['fitur_1'] ?? 'Sesi bimbingan tatap muka virtual langsung dilakukan di dalam platform dengan praktis.' }}
                        </p>
                    </div>
                    <div
                        class="bg-white border border-slate-200 rounded-[24px] p-6 shadow-[0_4px_20px_rgba(15,23,42,0.02)] transition-all duration-300 hover:-translate-y-2 hover:border-secondary hover:shadow-[0_22px_40px_rgba(168,85,247,0.08)] group">
                        <div
                            class="w-11 h-11 rounded-[14px] bg-accent-soft text-primary flex items-center justify-center text-[1.3rem] mb-4 transition-all duration-300 group-hover:scale-115 group-hover:-rotate-6 group-hover:bg-primary group-hover:text-white">
                            💳</div>
                        <h3 class="text-[1.18rem] font-bold mb-[10px] group-hover:text-primary-dark transition-colors">
                            Pembayaran Fleksibel</h3>
                        <p class="text-muted">
                            {{ $sections['fitur']->content['fitur_2'] ?? 'Bisa memilih pembayaran hitungan per menit atau per sesi bimbingan tatap muka secara transparan.' }}
                        </p>
                    </div>
                    <div
                        class="bg-white border border-slate-200 rounded-[24px] p-6 shadow-[0_4px_20px_rgba(15,23,42,0.02)] transition-all duration-300 hover:-translate-y-2 hover:border-secondary hover:shadow-[0_22px_40px_rgba(168,85,247,0.08)] group">
                        <div
                            class="w-11 h-11 rounded-[14px] bg-accent-soft text-primary flex items-center justify-center text-[1.3rem] mb-4 transition-all duration-300 group-hover:scale-115 group-hover:-rotate-6 group-hover:bg-primary group-hover:text-white">
                            🏅</div>
                        <h3 class="text-[1.18rem] font-bold mb-[10px] group-hover:text-primary-dark transition-colors">
                            Gamification Badge</h3>
                        <p class="text-muted">
                            {{ $sections['fitur']->content['fitur_3'] ?? 'Sistem pencapaian rating berkala memastikan kredibilitas rekam jejak pengajaran mentor.' }}
                        </p>
                    </div>
                </div>
            </section>
        @endif

        <!-- 6. CARA KERJA SECTION -->
        @if (!isset($sections['cara_kerja']) || $sections['cara_kerja']->is_published)
            <section id="cara-kerja" class="py-[72px] scroll-mt-[35px] reveal-item">
                <div class="max-w-[720px] mb-[34px]">
                    <h2 class="text-[2rem] md:text-[3rem] font-extrabold tracking-tighter leading-[1.1] mb-4">Cara
                        kerja MentorIn dibuat sederhana agar mahasiswa bisa langsung belajar.</h2>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-[18px]">
                    <div
                        class="bg-white border border-slate-200 rounded-[24px] p-6 shadow-[0_4px_20px_rgba(15,23,42,0.02)] transition-all duration-300 hover:-translate-y-2 hover:border-secondary hover:shadow-[0_22px_40px_rgba(168,85,247,0.08)] group">
                        <div
                            class="w-[38px] h-[38px] rounded-full bg-primary text-white flex items-center justify-center font-extrabold mb-4 transition-all duration-300 shadow-[0_4px_10px_rgba(168,85,247,0.3)] group-hover:scale-115 group-hover:rotate-[360deg] group-hover:bg-secondary group-hover:shadow-[0_6px_14px_rgba(192,132,252,0.4)]">
                            1</div>
                        <h3 class="text-[1.18rem] font-bold mb-[10px] group-hover:text-primary-dark transition-colors">
                            Cari Mata Kuliah</h3>
                        <p class="text-muted">
                            {{ $sections['cara_kerja']->content['langkah_1'] ?? 'Pilih kategori mata kuliah atau keterampilan khusus yang sedang Anda cari.' }}
                        </p>
                    </div>
                    <div
                        class="bg-white border border-slate-200 rounded-[24px] p-6 shadow-[0_4px_20px_rgba(15,23,42,0.02)] transition-all duration-300 hover:-translate-y-2 hover:border-secondary hover:shadow-[0_22px_40px_rgba(168,85,247,0.08)] group">
                        <div
                            class="w-[38px] h-[38px] rounded-full bg-primary text-white flex items-center justify-center font-extrabold mb-4 transition-all duration-300 shadow-[0_4px_10px_rgba(168,85,247,0.3)] group-hover:scale-115 group-hover:rotate-[360deg] group-hover:bg-secondary group-hover:shadow-[0_6px_14px_rgba(192,132,252,0.4)]">
                            2</div>
                        <h3 class="text-[1.18rem] font-bold mb-[10px] group-hover:text-primary-dark transition-colors">
                            Pilih Mentor</h3>
                        <p class="text-muted">
                            {{ $sections['cara_kerja']->content['langkah_2'] ?? 'Bandingkan portofolio performa mentor mahasiswa terbaik pilihan Anda.' }}
                        </p>
                    </div>
                    <div
                        class="bg-white border border-slate-200 rounded-[24px] p-6 shadow-[0_4px_20px_rgba(15,23,42,0.02)] transition-all duration-300 hover:-translate-y-2 hover:border-secondary hover:shadow-[0_22px_40px_rgba(168,85,247,0.08)] group">
                        <div
                            class="w-[38px] h-[38px] rounded-full bg-primary text-white flex items-center justify-center font-extrabold mb-4 transition-all duration-300 shadow-[0_4px_10px_rgba(168,85,247,0.3)] group-hover:scale-115 group-hover:rotate-[360deg] group-hover:bg-secondary group-hover:shadow-[0_6px_14px_rgba(192,132,252,0.4)]">
                            3</div>
                        <h3 class="text-[1.18rem] font-bold mb-[10px] group-hover:text-primary-dark transition-colors">
                            Mulai Sesi</h3>
                        <p class="text-muted">
                            {{ $sections['cara_kerja']->content['langkah_3'] ?? 'Langsung terhubung lewat video call interaktif bersama mentormu.' }}
                        </p>
                    </div>
                    <div
                        class="bg-white border border-slate-200 rounded-[24px] p-6 shadow-[0_4px_20px_rgba(15,23,42,0.02)] transition-all duration-300 hover:-translate-y-2 hover:border-secondary hover:shadow-[0_22px_40px_rgba(168,85,247,0.08)] group">
                        <div
                            class="w-[38px] h-[38px] rounded-full bg-primary text-white flex items-center justify-center font-extrabold mb-4 transition-all duration-300 shadow-[0_4px_10px_rgba(168,85,247,0.3)] group-hover:scale-115 group-hover:rotate-[360deg] group-hover:bg-secondary group-hover:shadow-[0_6px_14px_rgba(192,132,252,0.4)]">
                            4</div>
                        <h3 class="text-[1.18rem] font-bold mb-[10px] group-hover:text-primary-dark transition-colors">
                            Beri Rating</h3>
                        <p class="text-muted">
                            {{ $sections['cara_kerja']->content['langkah_4'] ?? 'Berikan evaluasi ulasan balik pasca-sesi demi ekosistem bimbingan yang sehat.' }}
                        </p>
                    </div>
                </div>
            </section>
        @endif

        <!-- 7. HARGA SECTION -->
        @if (!isset($sections['harga']) || $sections['harga']->is_published)
            <section id="harga" class="py-[72px] scroll-mt-[35px] reveal-item">
                <div class="max-w-[720px] mb-[34px]">
                    <h2 class="text-[2rem] md:text-[3rem] font-extrabold tracking-tighter leading-[1.1] mb-4">Model
                        harga disesuaikan dengan kebutuhan belajar mahasiswa.</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-stretch">
                    <!-- Box Kiri -->
                    <div
                        class="flex flex-col justify-between bg-white border border-slate-200 rounded-[24px] p-6 transition-all duration-300 hover:-translate-y-3 hover:border-primary hover:shadow-[0_24px_48px_rgba(168,85,247,0.15)] group">
                        <div>
                            <h3 class="font-bold text-lg text-dark">Konsultasi Singkat</h3>
                            <div
                                class="text-2xl font-extrabold text-dark my-[14px] transition-colors group-hover:text-primary">
                                {{ $sections['harga']->content['tarif_menit'] ?? 'Mulai Rp1.000/menit' }}
                            </div>
                            <p class="text-muted mb-4">Ideal untuk menanyakan konsep dasar atau pengecekan alur logika
                                tugas menjelang deadline.</p>
                            <ul class="grid gap-2 text-muted mb-6">
                                <li
                                    class="transition-colors group-hover:text-dark before:content-['✓'] before:text-secondary before:font-extrabold before:mr-2">
                                    Bayar seperlunya sesuai durasi aktif</li>
                                <li
                                    class="transition-colors group-hover:text-dark before:content-['✓'] before:text-secondary before:font-extrabold before:mr-2">
                                    Sangat efisien untuk tanya jawab cepat</li>
                            </ul>
                        </div>
                        <a class="mt-auto w-full inline-flex items-center justify-center px-4 py-3 border border-slate-200 bg-white text-primary font-bold rounded-full transition-all group-hover:bg-primary group-hover:text-white group-hover:border-primary group-hover:shadow-[0_8px_20px_rgba(168,85,247,0.2)]"
                            href="{{ route('login') }}">Pilih Per Menit</a>
                    </div>

                    <!-- Box Kanan -->
                    <div
                        class="flex flex-col justify-between bg-white border border-slate-200 rounded-[24px] p-6 transition-all duration-300 hover:-translate-y-3 hover:border-primary hover:shadow-[0_24px_48px_rgba(168,85,247,0.15)] group">
                        <div>
                            <h3 class="font-bold text-lg text-dark">Sesi Intensif</h3>
                            <div
                                class="text-2xl font-extrabold text-dark my-[14px] transition-colors group-hover:text-primary">
                                {{ $sections['harga']->content['tarif_sesi'] ?? 'Mulai Rp35.000/sesi' }}
                            </div>
                            <p class="text-muted mb-4">Dirancang khusus untuk pemahaman materi mendalam terstruktur
                                atau persiapan ujian akhir.</p>
                            <ul class="grid gap-2 text-muted mb-6">
                                <li
                                    class="transition-colors group-hover:text-dark before:content-['✓'] before:text-secondary before:font-extrabold before:mr-2">
                                    Durasi bimbingan jauh lebih longgar</li>
                                <li
                                    class="transition-colors group-hover:text-dark before:content-['✓'] before:text-secondary before:font-extrabold before:mr-2">
                                    Pembahasan silabus bertahap</li>
                            </ul>
                        </div>
                        <a class="mt-auto w-full inline-flex items-center justify-center px-4 py-3 border border-slate-200 bg-white text-primary font-bold rounded-full transition-all group-hover:bg-primary group-hover:text-white group-hover:border-primary group-hover:shadow-[0_8px_20px_rgba(168,85,247,0.2)]"
                            href="{{ route('login') }}">Pilih Per Sesi</a>
                    </div>
                </div>
            </section>
        @endif

        <!-- 8. FAQ SECTION -->
        @if (!isset($sections['faq']) || $sections['faq']->is_published)
            <section id="faq" x-data="{ activeFaq: null }" class="py-[72px] scroll-mt-[35px] reveal-item">
                <div class="max-w-[720px] mb-[34px]">
                    <h2 class="text-[2rem] md:text-[3rem] font-extrabold tracking-tighter leading-[1.1] mb-4">
                        Pertanyaan Umum</h2>
                    <p class="text-muted text-[1.05rem]">Jawaban ringkas dari keraguan yang sering ditanyakan seputar
                        alur operasi MentorIn.</p>
                </div>
                <div class="flex flex-col gap-[14px] max-w-[800px] mx-auto mt-5">
                    <!-- FAQ Item 1 -->
                    <div class="bg-white border border-slate-200 rounded-[16px] overflow-hidden transition-all duration-200"
                        :class="activeFaq === 1 ? 'border-primary' : ''">
                        <button @click="activeFaq = activeFaq === 1 ? null : 1"
                            class="w-full px-6 py-[18px] text-left bg-none border-none text-[1.05rem] font-bold text-dark cursor-pointer flex justify-between items-center after:text-primary after:text-[1.4rem] after:font-normal after:transition-all"
                            :class="activeFaq === 1 ? 'after:content-[\'−\'] after:rotate-180' : 'after:content-[\'+\']'">
                            {{ $sections['faq']->content['tanya_1'] ?? 'Bagaimana penjaminan mutu kecakapan pengajar?' }}
                        </button>
                        <div x-show="activeFaq === 1" x-collapse class="px-6 pb-[18px] text-muted transition-all">
                            <p>{{ $sections['faq']->content['jawab_1'] ?? 'Setiap mentor wajib melewati penyelarasan verifikasi nilai transkrip resmi (minimal A) untuk mata kuliah terkait.' }}
                            </p>
                        </div>
                    </div>
                    <!-- FAQ Item 2 -->
                    <div class="bg-white border border-slate-200 rounded-[16px] overflow-hidden transition-all duration-200"
                        :class="activeFaq === 2 ? 'border-primary' : ''">
                        <button @click="activeFaq = activeFaq === 2 ? null : 2"
                            class="w-full px-6 py-[18px] text-left bg-none border-none text-[1.05rem] font-bold text-dark cursor-pointer flex justify-between items-center after:text-primary after:text-[1.4rem] after:font-normal after:transition-all"
                            :class="activeFaq === 2 ? 'after:content-[\'−\'] after:rotate-180' : 'after:content-[\'+\']'">
                            {{ $sections['faq']->content['tanya_2'] ?? 'Apakah proses alur transaksi pembayaran aman?' }}
                        </button>
                        <div x-show="activeFaq === 2" x-collapse class="px-6 pb-[18px] text-muted transition-all">
                            <p>{{ $sections['faq']->content['jawab_2'] ?? 'Sangat aman. Dana ditahan oleh sistem escrow bersama platform dan baru dilepas ke dompet mentor setelah konfirmasi kelas selesai dari sisi siswa.' }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        <!-- CTA SECTION -->
        <section id="daftar" class="py-[72px] scroll-mt-[35px] reveal-item">
            <div
                class="bg-gradient-to-br from-primary to-secondary text-white rounded-[34px] p-8 md:p-[54px] grid grid-cols-1 md:grid-cols-[1.2fr_0.8fr] gap-6 items-center shadow-[0_20px_48px_rgba(168,85,247,0.25)] transition-all duration-300 hover:shadow-[0_24px_60px_rgba(168,85,247,0.35)] hover:scale-[1.01]">
                <div>
                    <h2 class="text-[2rem] md:text-[3.2rem] font-extrabold tracking-tighter leading-[1.08] mb-4">Mulai
                        bangun ekosistem belajar kampus yang lebih suportif.</h2>
                    <p class="opacity-90 text-[1.05rem]">Dapatkan kemudahan akses bimbingan terpercaya sekaligus wadah
                        monetisasi keahlian akademik Anda sendiri secara profesional.</p>
                </div>
                <a class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-white text-primary font-bold no-underline shadow-[0_8px_24px_rgba(15,23,42,0.15)] justify-self-start md:justify-self-end hover:bg-light hover:text-primary-dark hover:-translate-y-[4px] hover:scale-[1.05] hover:shadow-[0_12px_32px_rgba(15,23,42,0.25)] transition-all duration-200"
                    href="mailto:hello@mentorin.my.id">Daftar Early Access</a>
            </div>
        </section>
    </main>

    <!-- FOOTER INFORMATIF -->
    <footer class="border-t border-slate-200 px-6 py-[60px] pb-[30px] bg-white">
        <div
            class="max-w-[1180px] mx-auto grid grid-cols-1 sm:grid-cols-2 md:grid-cols-[1.5fr_1fr_1fr_1.2fr] gap-10 text-left">
            <div class="flex flex-col gap-3">
                <div class="text-2xl font-extrabold text-primary tracking-tighter">Mentor<span>In</span></div>
                <p class="text-muted text-[0.95rem] leading-[1.6] max-w-[320px]">Platform Peer-to-Peer Academic
                    Marketplace yang menghubungkan mahasiswa untuk bimbingan belajar instan, fleksibel, dan terjangkau
                    langsung oleh mentor dari kampusmu.</p>
            </div>
            <div class="flex flex-col gap-3">
                <h4 class="text-dark font-bold text-[1.1rem]">Jelajahi</h4>
                <a href="#masalah"
                    class="text-muted text-[0.95rem] no-underline font-medium hover:text-primary hover:translate-x-1 transition-all w-fit">Tentang
                    Kami</a>
                <a href="#fitur"
                    class="text-muted text-[0.95rem] no-underline font-medium hover:text-primary hover:translate-x-1 transition-all w-fit">Fitur
                    Utama</a>
                <a href="#cara-kerja"
                    class="text-muted text-[0.95rem] no-underline font-medium hover:text-primary hover:translate-x-1 transition-all w-fit">Cara
                    Kerja</a>
                <a href="#harga"
                    class="text-muted text-[0.95rem] no-underline font-medium hover:text-primary hover:translate-x-1 transition-all w-fit">Paket
                    Harga</a>
                <a href="#faq"
                    class="text-muted text-[0.95rem] no-underline font-medium hover:text-primary hover:translate-x-1 transition-all w-fit">Pertanyaan
                    (FAQ)</a>
            </div>
            <div class="flex flex-col gap-3">
                <h4 class="text-dark font-bold text-[1.1rem]">Kategori Populer</h4>
                <a href="#kategori"
                    class="text-muted text-[0.95rem] no-underline font-medium hover:text-primary hover:translate-x-1 transition-all w-fit">Web
                    Development</a>
                <a href="#kategori"
                    class="text-muted text-[0.95rem] no-underline font-medium hover:text-primary hover:translate-x-1 transition-all w-fit">Data
                    Science</a>
                <a href="#kategori"
                    class="text-muted text-[0.95rem] no-underline font-medium hover:text-primary hover:translate-x-1 transition-all w-fit">Cybersecurity</a>
                <a href="#kategori"
                    class="text-muted text-[0.95rem] no-underline font-medium hover:text-primary hover:translate-x-1 transition-all w-fit">Matematika
                    Teknis</a>
            </div>
            <div class="flex flex-col gap-3">
                <h4 class="text-dark font-bold text-[1.1rem]">Hubungi Kami</h4>
                <p class="text-muted text-[0.95rem]">Punya pertanyaan atau ingin bekerja sama?</p>
                <a href="mailto:hello@mentorin.my.id"
                    class="text-primary font-bold no-underline hover:underline">mentorin@gmail.com</a>
                <p class="text-muted text-xs mt-2">Jam Operasional:<br>Senin - Jumat | 09.00 - 17.00 WIB</p>
            </div>
        </div>
        <div class="max-w-[1180px] mx-auto mt-10 pt-6 border-t border-slate-200 text-muted text-center text-[0.88rem]">
            <p>© 2026 MentorIn. Semua Hak Cipta Dilindungi. Dirancang untuk mendukung ekosistem kolaborasi akademik
                lingkungan kampus.</p>
        </div>
    </footer>

    <!-- LOGIKA JAVASCRIPT GLOBAL -->
    <script>
        // 1. Logika Menghilangkan Loading Tirai Putih
        window.addEventListener('load', () => {
            const loader = document.getElementById('loading-screen');
            setTimeout(() => {
                if (loader) {
                    loader.style.opacity = '0';
                    loader.style.transform = 'translateY(-30px)';
                    setTimeout(() => {
                        loader.style.display = 'none';
                    }, 500);
                }
            }, 1200);
        });

        // 2. Logika Efek Muncul Saat Di-scroll (Intersection Observer)
        document.addEventListener('DOMContentLoaded', () => {
            const itemsToReveal = document.querySelectorAll('.reveal-item');

            const revealObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                root: null,
                threshold: 0.15
            });

            itemsToReveal.forEach(item => {
                revealObserver.observe(item);
            });
        });
    </script>
</body>

</html>
