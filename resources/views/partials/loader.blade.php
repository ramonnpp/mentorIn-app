<!-- SCREEN ANIMASI LOADING GLOBAL -->
<div id="loading-screen" x-show="showLoader" x-transition:leave="transition ease-in duration-500 transform"
    x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-8"
    class="fixed inset-0 bg-light z-[9999] flex flex-col items-center justify-center">

    <!-- Efek Glow Ring Halus di Belakang Logo -->
    <div class="relative flex items-center justify-center">
        <div class="absolute w-32 h-32 bg-primary/10 rounded-full blur-xl animate-ping"></div>

        <!-- Logo MentorIn dengan Animasi Pulsing Lembut -->
        <div
            class="text-4xl md:text-5xl font-black tracking-tighter text-primary animate-[bounce_2s_infinite] drop-shadow-[0_0_15px_rgba(168,85,247,0.3)]">
            Mentor<span class="text-secondary drop-shadow-[0_0_15px_rgba(192,132,252,0.3)]">In</span>
        </div>
    </div>

    <!-- Teks Indikator Kecil di Bawah Logo -->
    <p class="text-slate-500 text-xs font-semibold tracking-widest uppercase mt-4 animate-pulse">
        Menyiapkan Halaman...
    </p>
</div>

<!-- Kustomisasi Scrollbar Global & Perbaikan Spinner -->
<style>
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
</style>
