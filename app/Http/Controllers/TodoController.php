<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TodoController extends Controller
{
    public function index() {
        if (!session()->has('user')) return redirect('/login');
        
        $currentUser = session('user');
        
        // AUTO-HEALING
        if (is_array($currentUser)) {
            session()->forget('user');
            return redirect('/login')->with('error', 'Sesi kadaluarsa. Silakan login ulang.');
        }

        $todos = DB::table('todos')->orderBy('id', 'desc')->get();
        return view('todo', compact('todos', 'currentUser'));
    }

    public function store(Request $request) {
        if (!session()->has('user')) return redirect('/login');

        DB::table('todos')->insert([
            'task' => $request->input('task'),
            'deadline' => $request->input('deadline'),
            'is_completed' => 0,
            'created_at' => now(), 'updated_at' => now()
        ]);
        return back()->with('success', 'Log Tugas: Instruksi baru berhasil dicatat.');
    }

    public function toggle(int $id) {
        if (!session()->has('user')) return redirect('/login');

        $todo = DB::table('todos')->where('id', $id)->first();
        if ($todo) {
            DB::table('todos')->where('id', $id)->update([
                'is_completed' => !$todo->is_completed,
                'updated_at' => now()
            ]);
        }
        return back();
    }

    public function destroy(int $id) {
        if (!session()->has('user')) return redirect('/login');

        DB::table('todos')->where('id', $id)->delete();
        return back()->with('error', 'Log Tugas: Instruksi dihapus permanen dari MySQL.');
    }
}