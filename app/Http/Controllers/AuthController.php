<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // ==========================================
    // A. AUTENTIKASI MAHASISWA / USER (DATABASE)
    // ==========================================

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'mahasiswa',
        ]);

        return redirect()->route('login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Proteksi: Jika akun admin mencoba login di jalur mahasiswa
            if ($user->role === 'admin') {
                Auth::logout();
                return back()->withErrors(['error' => 'Akun Admin harus login melalui gerbang khusus /admin/login']);
            }

            Session::put('is_logged_in', true);
            Session::put('user_role', $user->role);
            Session::put('user_name', $user->name);
            Session::put('user_email', $user->email);

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['error' => 'Email atau Password salah!']);
    }

    public function dashboard()
    {
        if (!Session::has('is_logged_in') || Session::get('user_role') !== 'mahasiswa') {
            return redirect()->route('login');
        }
        return view('users.dashboard');
    }

    // ==========================================
    // B. AUTENTIKASI & DASHBOARD ADMIN CMS (DATABASE)
    // ==========================================

    public function showAdminLogin()
    {
        return view('auth.admin_login');
    }

    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 1. Cek kredensial ke database
        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // 2. Validasi apakah user tersebut benar-benar memiliki role admin
            if ($user->role === 'admin') {
                $request->session()->regenerate();

                Session::put('is_logged_in', true);
                Session::put('user_role', 'admin');
                Session::put('user_name', $user->name);
                Session::put('user_email', $user->email);

                return redirect()->route('admin.dashboard');
            }

            // Jika role-nya bukan admin, otomatis log out
            Auth::logout();
            return back()->withErrors(['error' => 'Akses ditolak! Akun Anda bukan Administrator.']);
        }

        return back()->withErrors(['error' => 'Email atau Password Admin salah!']);
    }

    public function adminDashboard()
    {
        if (!Session::has('is_logged_in') || Session::get('user_role') !== 'admin') {
            return redirect()->route('admin.login');
        }

        $adminUsers = \App\Models\User::where('role', 'admin')->get();
        $sections = \App\Models\LandingSection::all()->keyBy('section_id');

        // 1. Data Ringkasan Kunjungan Riil
        $totalKunjungan = \App\Models\VisitorLog::sum('hits') ?: 0;
        $jumlahHari = \App\Models\VisitorLog::count() ?: 1;
        $rataRataKunjungan = round($totalKunjungan / $jumlahHari);

        // 2. DATA GRAFIK RIIl 100% (Tanpa Karangan)
        // A. FILTER MINGGUAN (Hits Harian dalam 7 Hari Terakhir)
        $mingguLogs = \App\Models\VisitorLog::orderBy('visit_date', 'desc')->take(7)->get()->reverse();
        $labelsMinggu = [];
        $dataMinggu = [];
        foreach ($mingguLogs as $log) {
            $labelsMinggu[] = \Carbon\Carbon::parse($log->visit_date)->locale('id')->isoFormat('dddd');
            $dataMinggu[] = $log->hits;
        }

        // B. FILTER BULANAN (Hits Mingguan dalam Bulan Berjalan)
        $bulanLogs = \App\Models\VisitorLog::whereMonth('visit_date', date('m'))
            ->whereYear('visit_date', date('Y'))
            ->orderBy('visit_date', 'asc')
            ->get()
            ->groupBy(function ($date) {
                return 'Minggu ' . \Carbon\Carbon::parse($date->visit_date)->weekOfMonth;
            });
        $labelsBulan = [];
        $dataBulan = [];
        foreach ($bulanLogs as $week => $logs) {
            $labelsBulan[] = $week;
            $dataBulan[] = $logs->sum('hits');
        }

        // C. FILTER TAHUNAN (Hits Bulanan dalam Tahun Berjalan)
        $tahunLogs = \App\Models\VisitorLog::whereYear('visit_date', date('Y'))
            ->orderBy('visit_date', 'asc')
            ->get()
            ->groupBy(function ($date) {
                return \Carbon\Carbon::parse($date->visit_date)->locale('id')->isoFormat('MMMM');
            });
        $labelsTahun = [];
        $dataTahun = [];
        foreach ($tahunLogs as $month => $logs) {
            $labelsTahun[] = $month;
            $dataTahun[] = $logs->sum('hits');
        }

        return view('admin.admin_dashboard', compact(
            'adminUsers',
            'sections',
            'totalKunjungan',
            'rataRataKunjungan',
            'labelsMinggu',
            'dataMinggu',
            'labelsBulan',
            'dataBulan',
            'labelsTahun',
            'dataTahun'
        ));
    }

    public function updateSectionContent(Request $request, $section_id)
    {
        $section = \App\Models\LandingSection::where('section_id', $section_id)->firstOrFail();

        $is_published = $request->has('is_published') ? true : false;

        // Cek beberapa kemungkinan key session yang kamu gunakan saat login
        $adminName = Session::get('user_name')
            ?? Session::get('name')
            ?? (auth()->check() ? auth()->user()->name : null)
            ?? 'Admin Tidak Diketahui';

        $section->update([
            'is_published' => $is_published,
            'content' => $request->input('content', []),
            'updated_by' => $adminName // Sekarang pasti terisi dan tidak tertolak oleh model
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Konten ' . $section->section_title . ' berhasil diperbarui!')
            ->with('active_menu', 'section-manager')
            ->with('active_section_edit', $section_id);
    }

    // 1. Tambah Admin Baru
    public function storeAdmin(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin',
        ]);

        // UBAH INI: Tambahkan flash session active_menu
        return back()->with('success', 'Admin baru berhasil didaftarkan!')->with('active_menu', 'users-management');
    }

    // 2. Ganti Password Admin
    public function updateAdminPassword(Request $request, $id)
    {
        // Menggunakan validator manual agar bisa memegang kendali redirect jika gagal
        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            // JIKA GAGAL: Paksa redirect ke route admin.dashboard dan kunci active_menu ke users-management
            return redirect()->route('admin.dashboard')
                ->withErrors($validator, 'updatePasswordError')
                ->withInput()
                ->with('active_menu', 'users-management');
        }

        // Jika sukses validasi, lakukan update data
        $user = \App\Models\User::findOrFail($id);
        $user->update([
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Password admin berhasil diperbarui!')
            ->with('active_menu', 'users-management');
    }
    // 3. Hapus Akun Admin
    public function deleteAdmin($id)
    {
        $user = \App\Models\User::findOrFail($id);

        if (Session::get('user_email') == $user->email) {
            return back()->withErrors(['error_user' => 'Anda tidak bisa menghapus akun Anda sendiri!'])->with('active_menu', 'users-management');
        }

        $user->delete();

        // UBAH INI: Tambahkan flash session active_menu
        return back()->with('success', 'Akun admin berhasil dihapus.')->with('active_menu', 'users-management');
    }

    // ==========================================
    // C. LOGOUT AKUN GLOBAL
    // ==========================================

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        Session::flush();
        return redirect('/');
    }
}
