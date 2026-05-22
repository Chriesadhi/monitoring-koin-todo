<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CoinController extends Controller
{
    // --- PROSES OTENTIKASI ---
    public function loginForm() {
        if (session()->has('user') && is_object(session('user'))) {
            return redirect('/');
        }
        return view('login');
    }

    public function login(Request $request) {
        $user = DB::table('users')
            ->where('username', $request->username)
            ->where('password', $request->password)
            ->first();

        if ($user) {
            session(['user' => $user]); 
            return redirect('/')->with('success', 'Otorisasi berhasil. Selamat datang, ' . $user->nama);
        }
        return back()->with('error', 'Akses Ditolak: ID Pengguna atau Sandi salah.');
    }

    public function logout() {
        session()->forget('user');
        return redirect('/login')->with('success', 'Sesi aman berhasil ditutup.');
    }

    // --- PANEL UTAMA MONITORING ---
    public function index() {
        if (!session()->has('user')) return redirect('/login');

        $currentUser = session('user');

        if (is_array($currentUser)) {
            session()->forget('user');
            return redirect('/login')->with('error', 'Sesi kadaluarsa. Silakan login ulang.');
        }

        if ($currentUser->role == 'admin') {
            $students = DB::table('users')->where('role', 'mahasiswa')->get();
        } else {
            $students = DB::table('users')->where('id', $currentUser->id)->get();
        }

        $tools = DB::table('tools')->get();
        
        $borrowed = DB::table('transactions')
            ->join('users', 'transactions.user_id', '=', 'users.id')
            ->join('tools', 'transactions.tool_id', '=', 'tools.id')
            ->select('transactions.id', 'transactions.created_at as waktu', 'users.id as user_id', 'users.nama as peminjam', 'tools.nama as alat', 'transactions.keterangan')
            ->orderBy('transactions.id', 'desc')->get();

        return view('monitoring', compact('students', 'tools', 'borrowed', 'currentUser'));
    }

    public function addTool(Request $request) {
        if (session('user')->role != 'admin') return back()->with('error', 'Pelanggaran Hak Akses.');

        DB::table('tools')->insert([
            'nama' => $request->input('nama_alat'),
            'stok' => $request->input('stok_alat'),
            'rusak' => 0, 'created_at' => now(), 'updated_at' => now()
        ]);
        return back()->with('success', 'Sistem: Komponen praktikum baru diregistrasi.');
    }

    // --- FITUR BARU: INPUT MAHASISWA BARU LANGSUNG DARI WEB ---
    public function addStudent(Request $request) {
        if (session('user')->role != 'admin') return back()->with('error', 'Pelanggaran Hak Akses.');

        // Cek apakah username sudah ada di database agar tidak duplikat
        $isExist = DB::table('users')->where('username', $request->input('username'))->exists();
        if ($isExist) {
            return back()->with('error', 'Registrasi Gagal: Username sudah terdaftar di sistem.');
        }

        // Insert data mahasiswa baru ke MySQL
        DB::table('users')->insert([
            'nama' => $request->input('nama'),
            'nim' => $request->input('nim'),
            'username' => $request->input('username'),
            'password' => $request->input('password'), // Menggunakan plain text agar sinkron dengan seeder awal
            'role' => 'mahasiswa',
            'koin' => 10, // Otomatis mendapatkan modal 10 koin awal
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Sistem: Mahasiswa baru berhasil didaftarkan ke Database MySQL.');
    }

    public function borrow(Request $request, $id) {
        $currentUser = session('user');
        if ($currentUser->role == 'mahasiswa' && $currentUser->id != $id) {
            return back()->with('error', 'Sistem Keamanan: Token otorisasi tidak cocok.');
        }

        $tool_id = $request->input('tool_id');
        $keterangan = $request->input('keterangan');

        $user = DB::table('users')->where('id', $id)->first();
        $tool = DB::table('tools')->where('id', $tool_id)->first();

        if ($user && $tool && $user->koin > 0 && $tool->stok > 0) {
            DB::table('users')->where('id', $id)->decrement('koin');
            DB::table('tools')->where('id', $tool_id)->decrement('stok');
            
            DB::table('transactions')->insert([
                'user_id' => $id, 'tool_id' => $tool_id, 'keterangan' => $keterangan,
                'created_at' => now(), 'updated_at' => now()
            ]);
            return back()->with('success', 'Sistem: Peminjaman alat terekam aman di MySQL.');
        }
        return back()->with('error', 'Sistem: Transaksi gagal. Periksa sisa koin atau stok alat.');
    }

    public function returnTool($id) {
        $currentUser = session('user');
        $transaction = DB::table('transactions')->where('id', $id)->first();

        if ($transaction) {
            if ($currentUser->role == 'mahasiswa' && $currentUser->id != $transaction->user_id) {
                return back()->with('error', 'Akses ditolak: Anda tidak bisa mengembalikan alat milik rekan lain.');
            }

            DB::table('users')->where('id', $transaction->user_id)->increment('koin');
            DB::table('tools')->where('id', $transaction->tool_id)->increment('stok');
            DB::table('transactions')->where('id', $id)->delete();
            
            return back()->with('success', 'Sistem: Pengembalian sukses.');
        }
        return back()->with('error', 'Data sirkulasi tidak valid.');
    }

    public function reportDamage($id) {
        if (session('user')->role != 'admin') return back()->with('error', 'Pelanggaran Otorisasi.');
        DB::table('tools')->where('id', $id)->decrement('stok');
        DB::table('tools')->where('id', $id)->increment('rusak');
        return back()->with('success', 'Log Kamar Alat: 1 Unit dialihkan ke status rusak.');
    }

    public function repairTool($id) {
        if (session('user')->role != 'admin') return back()->with('error', 'Pelanggaran Otorisasi.');
        DB::table('tools')->where('id', $id)->decrement('rusak');
        DB::table('tools')->where('id', $id)->increment('stok');
        return back()->with('success', 'Log Kamar Alat: Pemeliharaan selesai.');
    }
}