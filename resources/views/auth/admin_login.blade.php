<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Gateway Login - MentorIn</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#A855F7',
                        'primary-dark': '#7E22CE',
                        secondary: '#C084FC',
                        dark: '#0F172A',
                        light: '#F8FAFC'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-dark min-h-screen flex items-center justify-center px-4" x-data="{ showLoader: true }">

    <!-- Panggil Loader Global -->
    @include('partials.loader')

    <div class="bg-slate-900 border border-slate-800 p-8 rounded-[24px] shadow-2xl max-w-md w-full z-10">
        <!-- Header -->
        <div class="text-center mb-6">
            <span
                class="text-xs font-black tracking-widest text-secondary uppercase bg-primary/10 border border-primary/20 px-3 py-1 rounded-full">CMS
                CONTROL PANEL</span>
            <h2 class="text-3xl font-extrabold text-white tracking-tighter mt-4">Mentor<span
                    class="text-secondary">In</span></h2>
            <p class="text-slate-400 text-sm mt-1">Silakan masuk menggunakan kredensial admin</p>
        </div>

        <!-- Alert Error -->
        @if ($errors->has('error'))
            <div class="bg-red-500/10 text-red-400 text-sm p-3 rounded-xl mb-4 border border-red-500/20">
                {{ $errors->first('error') }}
            </div>
        @endif

        <!-- Form Login Admin -->
        <form action="{{ url('/admin/login') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-300 mb-1">Email System</label>
                <input type="email" name="email" required placeholder="admin@mentorin.com"
                    class="w-full bg-slate-800 px-4 py-3 rounded-xl border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-primary text-sm">
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-300 mb-1">Secure Password</label>
                <input type="password" name="password" required placeholder="••••••••"
                    class="w-full bg-slate-800 px-4 py-3 rounded-xl border border-slate-700 text-white placeholder-slate-500 focus:outline-none focus:border-primary text-sm">
            </div>

            <button type="submit"
                class="w-full py-3 mt-2 bg-primary text-white font-bold rounded-full hover:bg-primary-dark transition-all duration-200 shadow-lg shadow-primary/20">
                Masuk ke Panel CMS
            </button>
        </form>

        <div class="text-center mt-6 text-[11px] text-slate-500 border-t border-slate-800 pt-4">
            Akses Terbatas. Kembali ke <a href="{{ url('/') }}" class="text-secondary hover:underline">Landing Page
                Utama</a>.
        </div>
    </div>

    <!-- Script Pemudar Tirai Layar Memuat Khusus Halaman Login Admin -->
    <script>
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
            }, 800); // Durasi loading dibuat cepat (0.8 detik) agar nyaman
        });
    </script>
</body>

</html>
