<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Mahasiswa - MentorIn</title>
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

    <div class="bg-white border border-slate-200 p-8 rounded-[24px] shadow-lg max-w-md w-full z-10">
        <div class="text-center mb-6">
            <a href="{{ url('/') }}" class="inline-block group no-underline">
                <h2
                    class="text-3xl font-extrabold text-primary tracking-tighter transition-all duration-200 group-hover:scale-105 group-hover:-rotate-1">
                    Mentor<span class="text-secondary">In</span>
                </h2>
            </a>
            <p class="text-slate-500 text-sm mt-1">Silakan masuk ke akun mahasiswamu</p>
        </div>

        @if (session('success'))
            <div class="bg-green-50 text-green-600 text-sm p-3 rounded-xl mb-4 border border-green-200">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->has('error'))
            <div class="bg-red-50 text-red-600 text-sm p-3 rounded-xl mb-4 border border-red-200">
                {{ $errors->first('error') }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST" class="flex flex-col gap-4">
            @csrf
            <div>
                <label class="block text-sm font-bold text-dark mb-1">Alamat Email</label>
                <input type="email" name="email" required placeholder="Contoh: mahasiswa@mentorin.com"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-primary text-sm">
            </div>
            <div>
                <label class="block text-sm font-bold text-dark mb-1">Password</label>
                <input type="password" name="password" required placeholder="Masukkan password"
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-primary text-sm">
            </div>
            <button type="submit"
                class="w-full py-3 mt-2 bg-primary text-white font-bold rounded-full hover:bg-primary-dark transition-all duration-200 shadow-md">Masuk
                Sekarang</button>
        </form>

        <div class="text-center mt-6 text-xs text-slate-500">
            Belum punya akun? <a href="{{ route('register') }}" class="text-primary font-bold hover:underline">Daftar
                Akun Baru</a>
        </div>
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
