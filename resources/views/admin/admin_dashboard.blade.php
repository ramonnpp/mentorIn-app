<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMS Admin Panel - MentorIn</title>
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
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>
<!-- TAMBAHKAN STATE UNTUK MODAL MANAGEMENT DI X-DATA -->

<body class="bg-slate-50 text-dark antialiased font-sans flex min-h-screen overflow-x-hidden" x-data="{ sidebarExpanded: true, currentMenu: '{{ session('active_menu', 'dashboard') }}', showLoader: true, activeSectionEdit: '{{ session('active_section_edit', 'hero') }}', openAddModal: false, openPasswordModal: false, openDeleteModal: false, actionUrl: '', deleteUrl: '', targetName: '' }">
    @include('partials.loader')

    <!-- SIDEBAR KIRI -->
    <aside :class="sidebarExpanded ? 'w-64' : 'w-20'"
        class="h-screen sticky top-0 z-50 bg-dark text-white p-4 flex flex-col justify-between transition-all duration-300 ease-in-out border-r border-slate-800 shrink-0">
        <div class="flex flex-col gap-8">
            <div class="flex items-center justify-between h-10">
                <div x-show="sidebarExpanded" x-transition:enter="transition delay-100 opacity-0"
                    x-transition:enter-end="opacity-100" class="text-xl font-black tracking-tighter text-primary">
                    Mentor<span class="text-secondary">In</span>
                </div>
                <button @click="sidebarExpanded = !sidebarExpanded"
                    class="p-2 bg-slate-800 hover:bg-primary rounded-xl transition-colors mx-auto md:mx-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 19l-7-7 7-7m8 14l-7-7 7-7" />
                    </svg>
                </button>
            </div>

            <nav class="flex flex-col gap-1.5">
                <!-- 1. Menu: Main Dashboard -->
                <button @click="currentMenu = 'dashboard'"
                    :class="currentMenu === 'dashboard' ? 'bg-primary text-white font-bold shadow-lg shadow-primary/20' :
                        'text-slate-400 hover:bg-slate-800 hover:text-white'"
                    class="w-full text-left px-3 py-3 rounded-xl transition-all flex items-center gap-3 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                    </svg>
                    <span x-show="sidebarExpanded" class="text-sm">Main Dashboard</span>
                </button>

                <!-- 2. Menu: Section Manager -->
                <button @click="currentMenu = 'section-manager'"
                    :class="currentMenu === 'section-manager' ? 'bg-primary text-white font-bold shadow-lg shadow-primary/20' :
                        'text-slate-400 hover:bg-slate-800 hover:text-white'"
                    class="w-full text-left px-3 py-3 rounded-xl transition-all flex items-center gap-3 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" />
                    </svg>
                    <span x-show="sidebarExpanded" class="text-sm">Section Manager</span>
                </button>

                <!-- 3. BARU - Menu: Akun Pengguna (Admin) -->
                <button @click="currentMenu = 'users-management'"
                    :class="currentMenu === 'users-management' ? 'bg-primary text-white font-bold shadow-lg shadow-primary/20' :
                        'text-slate-400 hover:bg-slate-800 hover:text-white'"
                    class="w-full text-left px-3 py-3 rounded-xl transition-all flex items-center gap-3 group">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
                    </svg>
                    <span x-show="sidebarExpanded" class="text-sm">Akun Pengguna</span>
                </button>
            </nav>
        </div>

        <div class="flex flex-col gap-4 border-t border-slate-800 pt-4">
            <div class="flex items-center gap-3 overflow-hidden">
                <div
                    class="w-9 h-9 rounded-xl bg-gradient-to-tr from-primary to-secondary text-white flex items-center justify-center font-black text-sm shrink-0">
                    {{ substr(Session::get('user_name'), 0, 1) }}
                </div>
                <div x-show="sidebarExpanded" class="flex flex-col truncate text-xs text-white">
                    <span class="font-bold truncate">{{ Session::get('user_name') }}</span>
                    <span class="text-[10px] text-slate-400 truncate">{{ Session::get('user_email') }}</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full py-2.5 bg-red-600/10 text-red-400 border border-red-500/20 font-bold rounded-xl hover:bg-red-600 hover:text-white transition-all text-xs flex items-center justify-center gap-2 group">
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="h-4 w-4 shrink-0 transition-transform group-hover:-translate-x-1" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                    </svg>
                    <span x-show="sidebarExpanded">Keluar Panel</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- RIGHT PANEL WORKSPACE -->
    <div class="flex-1 flex flex-col min-w-0">
        <header class="w-full bg-white border-b border-slate-200 px-6 py-4 flex justify-between items-center shadow-sm">
            <h1 class="text-sm font-bold text-slate-400 uppercase tracking-wider">CMS System Workspace</h1>
            <a href="{{ url('/') }}" target="_blank"
                class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-600 px-3 py-1.5 rounded-lg border border-slate-300 transition-all font-semibold flex items-center gap-1.5">
                Lihat Situs Utama
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
        </header>

        <main class="flex-1 p-4 md:p-8 w-full mx-auto">
            @include('admin.dashboard_main')
            @include('admin.section_manager')
            <!-- INCLUDE VIEW MANAJEMEN ADMIN TERPISAH YANG BARU -->
            @include('admin.users_management')
        </main>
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
