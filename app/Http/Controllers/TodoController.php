<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TodoController extends Controller
{
    public function index() {
        $todos = DB::table('todos')->orderBy('id', 'desc')->get();
        return view('todo', compact('todos'));
    }

   public function store(Request $request) {
        DB::table('todos')->insert([
            'task' => $request->input('task'),
            'deadline' => $request->input('deadline'), // <-- Tangkap input tanggal
            'is_completed' => 0, 
            'created_at' => now(),
            'updated_at' => now()
        ]);
        return back()->with('success', 'Tugas baru beserta deadline berhasil dicatat.');
    }

    public function toggle($id) {
        $todo = DB::table('todos')->where('id', $id)->first();
        if ($todo) {
            DB::table('todos')->where('id', $id)->update(['is_completed' => !$todo->is_completed, 'updated_at' => now()]);
        }
        return back();
    }

    public function destroy($id) {
        DB::table('todos')->where('id', $id)->delete();
        return back()->with('error', 'Tugas dihapus.');
    }
}