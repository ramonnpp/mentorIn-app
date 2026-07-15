<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - MentorIn</title>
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

<body class="bg-light min-h-screen flex items-center justify-center px-4" x-data="{ showLoader: true }">

    @include('partials.loader')

    <div class="text-center max-w-lg bg-white border border-slate-200 p-10 rounded-[34px] shadow-xl z-10">
        <div class="text-6xl mb-4 animate-bounce">👋</div>
        <h1 class="text-2xl font-black text-dark tracking-tighter mb-1">Selamat Datang, {{ Session::get('user_name') }}!
        </h1>
        <p class="text-xs text-primary font-bold mb-4">{{ Session::get('user_email') }}</p>
        <p class="text-slate-500 mb-8 text-sm leading-relaxed">Status akun Anda terkoneksi ke database MySQL. Workspace
            internal marketplace akademik MentorIn saat ini sedang dirakit oleh tim pengembang kami.</p>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"
                class="inline-flex items-center justify-center px-6 py-3 rounded-full bg-white text-red-500 font-bold border border-red-200 hover:bg-red-50 hover:text-red-600 transition-all text-sm shadow-sm">
                ← Keluar & Kembali ke Landing Page
            </button>
        </form>
    </div>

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
            }, 800);
        });
    </script>
</body>

</html>
