<div x-show="currentMenu === 'users-management'" x-transition>
    <div
        class="mb-6 border-b border-slate-200 pb-4 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-black tracking-tight">Akun Pengguna (Admin)</h2>
            <p class="text-slate-500 text-sm">Kelola hak akses, tambah administrator baru, atau perbarui keamanan
                password sistem.</p>
        </div>
        <button @click="openAddModal = true"
            class="px-4 py-2.5 bg-primary text-white font-bold rounded-xl hover:bg-primary-dark shadow-md transition-all text-xs flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Admin Baru
        </button>
    </div>

    <!-- Alert Notifikasi Sukses / Gagal -->
    @if (session('success'))
        <div class="bg-green-50 text-green-600 text-xs p-4 rounded-xl mb-4 border border-green-200 font-semibold">
            {!! session('success') !!}
        </div>
    @endif
    @if ($errors->has('error_user'))
        <div class="bg-red-50 text-red-600 text-xs p-4 rounded-xl mb-4 border border-red-200 font-semibold">
            {{ $errors->first('error_user') }}
        </div>
    @endif

    <!-- TABEL DATA ADMIN -->
    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm border-collapse">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold">
                    <tr>
                        <th class="p-4">Nama Lengkap</th>
                        <th class="p-4">Email System</th>
                        <th class="p-4">Hak Akses</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($adminUsers as $admin)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="p-4 font-semibold text-slate-800">{{ $admin->name }}</td>
                            <td class="p-4 text-slate-500">{{ $admin->email }}</td>
                            <td class="p-4">
                                <span
                                    class="bg-purple-100 text-purple-700 px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border border-purple-200">
                                    {{ $admin->role }}
                                </span>
                            </td>
                            <td class="p-4 flex items-center justify-center gap-3">
                                <!-- Tombol Ganti Password -->
                                <button
                                    @click="openPasswordModal = true; actionUrl = '{{ route('admin.users.update_password', $admin->id) }}'; targetName = '{{ $admin->name }}'"
                                    class="text-slate-500 hover:text-primary transition-colors text-xs font-semibold flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 5.25a3 3 0 0 1 3 3m3 0a6 6 0 0 1-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H3.75v-2.25A2.25 2.25 0 0 1 3 18.75V16.5h2.25v-2.25H7.5v-2.25h2.25v-.286c.412-.406.537-.987.43-1.563A6 6 0 0 1 16.5 3.75a6 6 0 0 1 5.25 1.5Z" />
                                    </svg>
                                    Password
                                </button>

                                <!-- Tombol Pemicu Kustom Alert Hapus -->
                                <button
                                    @click="openDeleteModal = true; deleteUrl = '{{ route('admin.users.delete', $admin->id) }}'; targetName = '{{ $admin->name }}'"
                                    class="text-red-500 hover:text-red-700 transition-colors text-xs font-semibold flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m14.74 9-.34 12m-4.78 0L9.26 9m9.96-1-1.01 12a2 2 0 0 1-2 1H8.88a2 2 0 0 1-2-1L5.82 8m15.38 0a2 2 0 0 0-2-2h-3.28a1 1 0 0 0-.94-.725H8.55a1 1 0 0 0-.94.725H4.21a2 2 0 0 0-2 2" />
                                    </svg>
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- MODAL 1: TAMBAH ADMIN BARU -->
    <div x-show="openAddModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak
        x-transition>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-2xl"
            @click.away="openAddModal = false">
            <h3 class="text-lg font-black text-dark mb-4">Registrasi Admin Baru</h3>
            <form action="{{ route('admin.users.store') }}" method="POST" class="flex flex-col gap-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Nama Lengkap"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Email System</label>
                    <input type="email" name="email" required placeholder="admin@mentorin.com"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Password Awal</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                </div>
                <div class="flex justify-end gap-2 mt-2">
                    <button type="button" @click="openAddModal = false"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 font-bold rounded-xl text-xs transition-colors">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-primary hover:bg-primary-dark text-white font-bold rounded-xl text-xs shadow-md transition-colors">Simpan
                        Admin</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: GANTI PASSWORD ADMIN -->
    <div x-show="openPasswordModal" x-init="@if ($errors->updatePasswordError->any()) openPasswordModal = true; actionUrl = '{{ old('action_url_old') }}'; targetName = '{{ old('target_name_old') }}'; @endif"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak
        x-transition>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 max-w-md w-full shadow-2xl"
            @click.away="openPasswordModal = false">
            <h3 class="text-lg font-black text-dark mb-1">Ganti Password</h3>
            <p class="text-xs text-slate-400 mb-4">Mengubah kredensial keamanan untuk: <span
                    class="font-bold text-primary" x-text="targetName"></span></p>

            <!-- ALERT ERROR VALIDASI -->
            @if ($errors->updatePasswordError->any())
                <div
                    class="bg-red-50 text-red-600 text-xs p-3 rounded-xl mb-4 border border-red-200 font-semibold text-left">
                    {{ $errors->updatePasswordError->first('password') }}
                </div>
            @endif

            <form :action="actionUrl" method="POST" class="flex flex-col gap-4">
                @csrf

                <!-- Input Hidden untuk mempertahankan state nama & url saat validasi gagal -->
                <input type="hidden" name="action_url_old" :value="actionUrl" x-model="actionUrl">
                <input type="hidden" name="target_name_old" :value="targetName" x-model="targetName">

                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Password Baru</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Konfirmasi Password
                        Baru</label>
                    <input type="password" name="password_confirmation" required placeholder="Ulangi password baru"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:border-primary">
                </div>
                <div class="flex justify-end gap-2 mt-2">
                    <button type="button" @click="openPasswordModal = false"
                        class="px-4 py-2 bg-slate-100 hover:bg-slate-200 font-bold rounded-xl text-xs transition-colors">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-primary hover:bg-primary-dark text-white font-bold rounded-xl text-xs shadow-md transition-colors">Perbarui
                        Sandi</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ⚡ MODAL KUSTOM BARU: ALERT KONFIRMASI HAPUS ADMIN ⚡ -->
    <div x-show="openDeleteModal"
        class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" x-cloak
        x-transition>
        <div class="bg-white rounded-2xl border border-slate-200 p-6 max-w-sm w-full shadow-2xl text-center"
            @click.away="openDeleteModal = false">

            <!-- Vektor Ikon Warning Segitiga Amber/Merah -->
            <div
                class="w-12 h-12 bg-amber-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-amber-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-amber-600" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
            </div>

            <h3 class="text-base font-black text-dark mb-1">Konfirmasi Hapus Akun</h3>
            <p class="text-xs text-slate-500 mb-6 leading-relaxed">Apakah Anda yakin ingin menghapus administrator
                <span class="font-bold text-slate-800" x-text="targetName"></span>? Tindakan ini bersifat permanen dan
                tidak bisa dibatalkan.
            </p>

            <!-- Form Pengiriman Delete Real -->
            <form :action="deleteUrl" method="POST">
                @csrf
                @method('DELETE')
                <div class="grid grid-cols-2 gap-3">
                    <button type="button" @click="openDeleteModal = false"
                        class="py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition-colors">
                        Batal
                    </button>
                    <button type="submit"
                        class="py-2.5 bg-red-600 hover:bg-red-700 text-white font-bold rounded-xl text-xs transition-colors shadow-sm shadow-red-200">
                        Ya, Hapus Akun
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>
