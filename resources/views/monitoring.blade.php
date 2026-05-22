<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATMI Monitor - Control Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 font-sans text-zinc-300 min-h-screen p-8">
<div class="max-w-7xl mx-auto space-y-8">
    
    <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-6 flex flex-col sm:flex-row justify-between items-center gap-4">
        <div>
            <h1 class="text-xl font-bold text-zinc-100 tracking-wider uppercase">Sistem Kamar Alat</h1>
            <p class="text-xs text-zinc-500 uppercase tracking-widest mt-1">Operator: <span class="text-red-500 font-bold">{{ $currentUser->nama }} ({{ strtoupper($currentUser->role) }})</span></p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('monitoring.index') }}" class="text-xs bg-red-900 border border-red-800 px-4 py-2.5 rounded-lg text-zinc-100 font-bold tracking-wider shadow">MONITORING</a>
            <a href="{{ route('todo.index') }}" class="text-xs bg-zinc-800 border border-zinc-700 px-4 py-2.5 rounded-lg text-zinc-300 font-bold tracking-wider hover:bg-zinc-700 transition-colors">LOG TUGAS</a>
            <a href="{{ route('logout') }}" class="text-xs bg-zinc-950 border border-zinc-800 px-4 py-2.5 rounded-lg text-red-400 font-bold tracking-wider hover:bg-red-950/50 transition-colors">LOGOUT</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-zinc-900 border border-zinc-800 rounded-xl shadow-lg overflow-hidden">
                <div class="p-6 border-b border-zinc-800 bg-zinc-900/50">
                    <h2 class="text-sm font-bold text-zinc-400 uppercase tracking-wider">Otorisasi Finansial Praktikum</h2>
                </div>

                @if(session('success')) <div class="bg-emerald-900/30 border-l-4 border-emerald-500 text-emerald-300 p-4 text-sm mx-6 mt-6 rounded shadow">{{ session('success') }}</div> @endif
                @if(session('error')) <div class="bg-red-900/30 border-l-4 border-red-500 text-red-300 p-4 text-sm mx-6 mt-6 rounded shadow">{{ session('error') }}</div> @endif

                <div class="p-6">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead class="bg-zinc-950 text-zinc-400">
                            <tr>
                                <th class="p-4 border-b border-zinc-800 text-xs font-bold uppercase tracking-wider">Identitas</th>
                                <th class="p-4 border-b border-zinc-800 text-xs font-bold uppercase tracking-wider text-center">Koin Aktif</th>
                                <th class="p-4 border-b border-zinc-800 text-xs font-bold uppercase tracking-wider">Aksi Sirkulasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800/50">
                            @foreach($students as $mhs)
                            <tr class="hover:bg-zinc-800/20 transition-colors">
                                <td class="p-4 text-zinc-200">
                                    <span class="font-medium text-zinc-100 block">{{ $mhs->nama }}</span>
                                    <span class="text-xs text-zinc-500 font-mono">{{ $mhs->nim }}</span>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="bg-zinc-800 text-zinc-100 font-mono px-3 py-1 rounded-md border border-zinc-700">
                                        {{ str_pad($mhs->koin, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    @if($mhs->koin > 0)
                                        <form action="{{ route('borrow', $mhs->id) }}" method="POST" class="flex flex-col gap-2">
                                            @csrf
                                            <select name="tool_id" class="bg-zinc-950 border border-zinc-700 text-zinc-300 text-xs rounded p-2 focus:outline-none">
                                                @foreach($tools as $t) @if($t->stok > 0) <option value="{{ $t->id }}">{{ $t->nama }}</option> @endif @endforeach
                                            </select>
                                            <div class="flex gap-2">
                                                <input type="text" name="keterangan" required placeholder="Tujuan/Modul Praktik..." class="bg-zinc-950 border border-zinc-700 text-zinc-300 text-xs rounded p-2 w-full focus:outline-none">
                                                <button class="bg-zinc-200 text-zinc-900 font-bold px-3 py-2 rounded text-xs hover:bg-white transition-colors">AMBIL</button>
                                            </div>
                                        </form>
                                    @else
                                        <span class="text-red-500 text-xs font-bold bg-red-950/20 border border-red-900/50 px-3 py-1.5 rounded tracking-widest block text-center">ACCESS DENIED</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="lg:col-span-5 space-y-8">
            <div class="bg-zinc-900 border border-zinc-800 rounded-xl shadow-lg p-6">
                <h2 class="text-sm font-bold text-zinc-400 uppercase mb-4 border-b border-zinc-800 pb-2 tracking-wider">Inventaris Kamar Alat</h2>
                <ul class="space-y-3">
                    @foreach($tools as $t)
                        <li class="flex flex-col bg-zinc-950/50 p-3 rounded border border-zinc-800 text-sm gap-2">
                            <div class="flex justify-between items-center">
                                <span class="text-zinc-300 font-medium">{{ $t->nama }}</span>
                                <div class="flex gap-2">
                                    <span class="bg-zinc-800 px-2 py-1 rounded text-xs font-mono">STOK: {{ str_pad($t->stok, 2, '0', STR_PAD_LEFT) }}</span>
                                    @if($t->rusak > 0) <span class="bg-red-900/30 text-red-400 px-2 py-1 rounded text-xs font-mono">RUSAK: {{ str_pad($t->rusak, 2, '0', STR_PAD_LEFT) }}</span> @endif
                                </div>
                            </div>
                            
                            @if($currentUser->role == 'admin')
                                <div class="flex justify-end mt-1 border-t border-zinc-800/50 pt-2 gap-2">
                                    <form action="{{ route('repairTool', $t->id) }}" method="POST">@csrf <button class="text-[10px] bg-blue-900/20 text-blue-400 border border-blue-800 px-2 py-1 rounded hover:bg-blue-700 transition-colors font-bold uppercase">MINT</button></form>
                                    <form action="{{ route('reportDamage', $t->id) }}" method="POST">@csrf <button class="text-[10px] bg-amber-900/20 text-amber-500 border border-amber-800 px-2 py-1 rounded hover:bg-amber-700 transition-colors font-bold uppercase">AFK / RUSAK</button></form>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
                
                @if($currentUser->role == 'admin')
                    <div class="mt-6 pt-5 border-t border-zinc-800">
                        <form action="{{ route('addTool') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="nama_alat" required placeholder="Nama mesin/komponen..." class="bg-zinc-950 border border-zinc-700 text-zinc-300 text-xs rounded p-2 w-full focus:outline-none">
                            <input type="number" name="stok_alat" required min="1" placeholder="Stok" class="bg-zinc-950 border border-zinc-700 text-zinc-300 text-xs rounded p-2 w-20 focus:outline-none">
                            <button type="submit" class="bg-zinc-200 text-zinc-900 font-bold px-4 py-2 rounded text-xs hover:bg-white transition-colors">ADD</button>
                        </form>
                    </div>
                @endif
            </div>

            @if($currentUser->role == 'admin')
            <div class="bg-zinc-900 border border-zinc-800 rounded-xl shadow-lg p-6">
                <h2 class="text-sm font-bold text-zinc-400 uppercase mb-4 border-b border-zinc-800 pb-2 tracking-wider">Registrasi Mahasiswa Baru</h2>
                <form action="{{ route('addStudent') }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="nama" required placeholder="Nama Lengkap..." class="bg-zinc-950 border border-zinc-700 text-zinc-300 text-xs rounded p-2 w-full focus:outline-none">
                        <input type="text" name="nim" required placeholder="NIM..." class="bg-zinc-950 border border-zinc-700 text-zinc-300 text-xs rounded p-2 w-full focus:outline-none">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="username" required placeholder="Set Username Login..." class="bg-zinc-950 border border-zinc-700 text-zinc-300 text-xs rounded p-2 w-full focus:outline-none">
                        <input type="password" name="password" required placeholder="Set Password..." class="bg-zinc-950 border border-zinc-700 text-zinc-300 text-xs rounded p-2 w-full focus:outline-none">
                    </div>
                    <button type="submit" class="w-full bg-zinc-200 text-zinc-900 font-bold py-2 rounded text-xs hover:bg-white transition-colors tracking-wider uppercase">
                        Daftarkan Mahasiswa
                    </button>
                </form>
            </div>
            @endif

            <div class="bg-zinc-900 border border-zinc-800 rounded-xl shadow-lg p-6">
                <h2 class="text-sm font-bold text-zinc-400 uppercase mb-4 border-b border-zinc-800 pb-2 tracking-wider">Log Aktivitas Bengkel</h2>
                <div class="h-64 overflow-y-auto pr-2 custom-scrollbar">
                    @if(count($borrowed) > 0)
                        <ul class="space-y-3 text-sm">
                            @foreach($borrowed as $log)
                                <li class="bg-zinc-950 p-3 rounded border-l-2 border-zinc-600 flex justify-between items-center shadow">
                                    <div class="flex flex-col">
                                        <span class="text-xs text-zinc-600 font-mono block mb-0.5">[{{ date('H:i:s', strtotime($log->waktu)) }}]</span>
                                        <span class="text-zinc-300"><b class="text-zinc-100">{{ $log->peminjam }}</b> pinjam <b class="text-zinc-100">{{ $log->alat }}</b></span>
                                        <span class="text-[10px] text-zinc-500 uppercase tracking-widest mt-1">Keperluan: <span class="text-indigo-400 font-bold">{{ $log->keterangan }}</span></span>
                                    </div>
                                    @if($currentUser->role == 'admin' || $currentUser->id == $log->user_id)
                                        <form action="{{ route('return', $log->id) }}" method="POST">@csrf <button class="bg-zinc-800 text-zinc-300 border border-zinc-700 px-3 py-1.5 rounded text-xs hover:bg-emerald-900 hover:text-emerald-300 font-bold transition-all">KEMBALIKAN</button></form>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="h-full flex items-center justify-center border border-dashed border-zinc-800 rounded py-12"><p class="text-zinc-600 text-xs font-mono uppercase tracking-widest">Kamar alat steril dari transaksi</p></div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>