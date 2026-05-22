<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATMI Monitor - Log Tugas Bengkel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 font-sans text-zinc-300 min-h-screen p-8 flex justify-center">

<div class="w-full max-w-3xl space-y-6">
    
    <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-6 flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-zinc-100 tracking-wider uppercase">Log Tugas Harian</h1>
            <p class="text-xs text-zinc-500 uppercase tracking-widest mt-1">Pemeliharaan & Kebersihan Bengkel</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('monitoring.index') }}" class="text-xs bg-zinc-800 border border-zinc-700 px-4 py-2.5 rounded-lg text-zinc-300 font-bold tracking-wider hover:bg-zinc-700 transition-colors">
                MONITORING ALAT
            </a>
            <a href="{{ route('todo.index') }}" class="text-xs bg-red-900 border border-red-800 px-4 py-2.5 rounded-lg text-zinc-100 font-bold tracking-wider">
                LOG TUGAS (TODO)
            </a>
        </div>
    </div>

    <div class="bg-zinc-900 border border-zinc-800 rounded-xl shadow-lg p-6">
        @if(session('success'))
            <div class="bg-emerald-900/30 border-l-4 border-emerald-500 text-emerald-300 p-3 text-xs mb-4 rounded-r shadow">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-900/30 border-l-4 border-red-500 text-red-300 p-3 text-xs mb-4 rounded-r shadow">{{ session('error') }}</div>
        @endif

        <form action="{{ route('todo.add') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
            @csrf
            <input type="text" name="task" required placeholder="Ketik instruksi tugas atau maintenance baru..." class="flex-1 bg-zinc-950 border border-zinc-700 text-zinc-300 text-sm rounded-lg p-3 focus:border-zinc-500 focus:outline-none transition-all">
            
            <input type="date" name="deadline" required class="bg-zinc-950 border border-zinc-700 text-zinc-300 text-sm rounded-lg p-3 focus:border-zinc-500 focus:outline-none transition-all cursor-pointer">
            
            <button type="submit" class="bg-zinc-200 text-zinc-900 font-bold px-6 py-3 rounded-lg text-sm hover:bg-white transition-colors tracking-wider whitespace-nowrap">
                TAMBAH TUGAS
            </button>
        </form>
    </div>

    <div class="bg-zinc-900 border border-zinc-800 rounded-xl shadow-lg p-6">
        <h2 class="text-sm font-bold text-zinc-400 uppercase mb-4 border-b border-zinc-800 pb-2 tracking-wider">Daftar Penugasan Bengkel (Tabel: `todos`)</h2>
        
        @if(count($todos) > 0)
            <ul class="space-y-3">
                @foreach($todos as $todo)
                    <li class="flex items-center justify-between bg-zinc-950 p-4 rounded-lg border {{ $todo->is_completed ? 'border-emerald-900/40 bg-emerald-900/5' : 'border-zinc-800' }} transition-all">
                        
                        <div class="flex items-center gap-4">
                            <form action="{{ route('todo.toggle', $todo->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-all {{ $todo->is_completed ? 'border-emerald-500 bg-emerald-500 text-zinc-950' : 'border-zinc-600 hover:border-zinc-400' }}">
                                    @if($todo->is_completed)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 stroke-3" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                                        </svg>
                                    @endif
                                </button>
                            </form>
                            
                            <div class="flex flex-col">
                                <span class="text-sm {{ $todo->is_completed ? 'line-through text-zinc-600 font-normal' : 'text-zinc-200 font-medium' }}">
                                    {{ $todo->task }}
                                </span>
                                
                                @if($todo->deadline)
                                    @php
                                        // Evaluasi apakah tanggal hari ini melampaui deadline dan status belum dicentang
                                        $isOverdue = !$todo->is_completed && $todo->deadline < date('Y-m-d');
                                    @endphp
                                    <span class="text-[10px] mt-1 font-mono tracking-widest {{ $isOverdue ? 'text-red-500 font-bold' : 'text-zinc-500' }}">
                                        DEADLINE: {{ date('d M Y', strtotime($todo->deadline)) }}
                                        @if($isOverdue) [OVERDUE] @endif
                                    </span>
                                @endif
                            </div>
                        </div>

                        <form action="{{ route('todo.delete', $todo->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="text-zinc-600 hover:text-red-500 transition-colors p-1" title="Hapus Tugas Permanen">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </form>

                    </li>
                @endforeach
            </ul>
        @else
            <div class="text-center py-10 text-zinc-600 text-xs font-mono uppercase tracking-widest border-2 border-dashed border-zinc-800 rounded-lg">
                Tidak ada log instruksi tertunda di database
            </div>
        @endif
    </div>

</div>
</body>
</html>