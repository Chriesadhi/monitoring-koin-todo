<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CoinController extends Controller
{
    public function index() {
        $students = DB::table('users')->where('role', 'mahasiswa')->get();
        $tools = DB::table('tools')->get();
        $borrowed = DB::table('transactions')
            ->join('users', 'transactions.user_id', '=', 'users.id')
            ->join('tools', 'transactions.tool_id', '=', 'tools.id')
            ->select('transactions.id', 'transactions.created_at as waktu', 'users.nama as peminjam', 'tools.nama as alat')
            ->orderBy('transactions.id', 'desc')->get();
        return view('monitoring', compact('students', 'tools', 'borrowed'));
    }

    public function addTool(Request $request) {
        DB::table('tools')->insert([
            'nama' => $request->input('nama_alat'), 'stok' => $request->input('stok_alat'),
            'rusak' => 0, 'created_at' => now(), 'updated_at' => now()
        ]);
        return back()->with('success', 'Alat berhasil ditambahkan ke Database.');
    }

    public function borrow(Request $request, $id) {
        $tool_id = $request->input('tool_id');
        $user = DB::table('users')->where('id', $id)->first();
        $tool = DB::table('tools')->where('id', $tool_id)->first();

        if ($user && $tool && $user->koin > 0 && $tool->stok > 0) {
            DB::table('users')->where('id', $id)->decrement('koin');
            DB::table('tools')->where('id', $tool_id)->decrement('stok');
            DB::table('transactions')->insert(['user_id' => $id, 'tool_id' => $tool_id, 'created_at' => now(), 'updated_at' => now()]);
            return back()->with('success', 'Peminjaman berhasil dicatat.');
        }
        return back()->with('error', 'Koin atau stok habis.');
    }

    public function returnTool($id) {
        $transaction = DB::table('transactions')->where('id', $id)->first();
        if ($transaction) {
            DB::table('users')->where('id', $transaction->user_id)->increment('koin');
            DB::table('tools')->where('id', $transaction->tool_id)->increment('stok');
            DB::table('transactions')->where('id', $id)->delete();
            return back()->with('success', 'Alat dikembalikan.');
        }
        return back()->with('error', 'Transaksi tidak ditemukan.');
    }

    public function reportDamage($id) {
        DB::table('tools')->where('id', $id)->decrement('stok');
        DB::table('tools')->where('id', $id)->increment('rusak');
        return back()->with('success', 'Alat ditandai rusak.');
    }

    public function repairTool($id) {
        DB::table('tools')->where('id', $id)->decrement('rusak');
        DB::table('tools')->where('id', $id)->increment('stok');
        return back()->with('success', 'Alat diperbaiki.');
    }
}