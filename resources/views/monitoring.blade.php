<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ATMI Monitor - Sistem Kamar Alat</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 font-sans text-zinc-300 min-h-screen p-8">
<div class="max-w-7xl mx-auto space-y-8">
    
    <div class="bg-zinc-900 border border-zinc-800 rounded-xl p-6 flex justify-between items-center">
        <div>
            <h1 class="text-xl font-bold text-zinc-100 tracking-wider uppercase">Sistem Kontrol Kamar Alat</h1>
            <p class="text-xs text-zinc-500 uppercase tracking-widest mt-1">Politeknik ATMI Surakarta • Database Mode</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('monitoring.index') }}" class="text-xs bg-red-900 border border-red-800 px-4 py-2.5 rounded-lg text-zinc-100 font-bold tracking-wider">MONITORING ALAT</a>
            <a href="{{ route('todo.index') }}" class="text-xs bg-zinc-800 border border-zinc-700 px-4 py-2.5 rounded-lg text-zinc-300 font-bold tracking-wider hover:bg-zinc-700 transition-colors">LOG TUGAS (TODO)</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 space-y-6">
            <div class="bg-zinc-900 border border-zinc-800 rounded-xl shadow-lg overflow-hidden">
                <div class="p-6 border-b border-zinc-800 bg-zinc-900/50">
                    <h2 class="text-sm font-bold text-zinc-400 uppercase tracking-wider">Tabel Pengguna (MySQL: `users`)</h2>
                </div>
                <div class="p-6">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead class="bg-zinc-950 text-zinc-400">
                            <tr>
                                <th class="p-4 border-b border-zinc-800 text-xs font-bold uppercase tracking-wider">Nama / NIM</th>
                                <th class="p-4 border-b border-zinc-800 text-xs font-bold uppercase tracking-wider text-center">Koin Aktif</th>
                                <th class="p-4 border-b border-zinc-800 text-xs font-bold uppercase tracking-wider">Otorisasi Sirkulasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800/50">
                            @foreach($students as $mhs)
                            <tr class="hover:bg-zinc-800/20 transition-colors">
                                <td class="p-4 text-zinc-200"><span class="font-medium text-zinc-100 block">{{ $mhs->nama }}</span><span class="text-xs text-zinc-500 font-mono">{{ $mhs->nim }}</span></td>
                                <td class="p-4 text-center"><span class="bg-zinc-800 text-zinc-100 font-mono px-3 py-1 rounded-md border border-zinc-700">{{ str_pad($mhs->koin, 2, '0', STR_PAD_LEFT) }}</span></td>
                                <td class="p-4">
                                    @if($mhs->koin > 0)
                                        <form action="{{ route('borrow', $mhs->id) }}" method="POST" class="flex gap-2">
                                            @csrf
                                            <select name="tool_id" class="bg-zinc-950 border border-zinc-700 text-zinc-300 text-xs rounded p-2 focus:outline-none focus:border-zinc-500">
                                                @foreach($tools as $t) @if($t->stok > 0) <option value="{{ $t->id }}">{{ $t->nama }}</option> @endif @endforeach
                                            </select>
                                            <button class="bg-zinc-200 text-zinc-900 font-bold px-4 py-2 rounded text-xs hover:bg-white transition-colors">PINJAM</button>
                                        </form>
                                    @else
                                        <span class="text-red-500 text-xs font-bold bg-red-950/20 border border-red-900/50 px-3 py-1.5 rounded tracking-widest block text-center max-w-[120px]">HABIS</span>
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
                <h2 class="text-sm font-bold text-zinc-400 uppercase mb-4 border-b border-zinc-800 pb-2 tracking-wider">Tabel Inventaris (MySQL: `tools`)</h2>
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
                            <div class="flex justify-end mt-1 border-t border-zinc-800/50 pt-2 gap-2">
                                @if($t->rusak > 0)
                                    <form action="{{ route('repairTool', $t->id) }}" method="POST">@csrf <button class="text-[10px] bg-blue-900/20 text-blue-400 border border-blue-800 px-2 py-1 rounded hover:bg-blue-700 hover:text-white transition-colors font-bold uppercase tracking-wider">PERBAIKI</button></form>
                                @endif
                                @if($t->stok > 0)
                                    <form action="{{ route('reportDamage', $t->id) }}" method="POST">@csrf <button class="text-[10px] bg-amber-900/20 text-amber-500 border border-amber-800 px-2 py-1 rounded hover:bg-amber-700 hover:text-white transition-colors font-bold uppercase tracking-wider">TANDAI RUSAK</button></form>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
                <div class="mt-6 pt-5 border-t border-zinc-800">
                    <form action="{{ route('addTool') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="text" name="nama_alat" required placeholder="Nama mesin/komponen..." class="bg-zinc-950 border border-zinc-700 text-zinc-300 text-xs rounded p-2 w-full focus:outline-none">
                        <input type="number" name="stok_alat" required min="1" placeholder="Stok" class="bg-zinc-950 border border-zinc-700 text-zinc-300 text-xs rounded p-2 w-20 focus:outline-none">
                        <button type="submit" class="bg-zinc-200 text-zinc-900 font-bold px-4 py-2 rounded text-xs hover:bg-white transition-colors">ADD</button>
                    </form>
                </div>
            </div>

            <div class="bg-zinc-900 border border-zinc-800 rounded-xl shadow-lg p-6">
                <h2 class="text-sm font-bold text-zinc-400 uppercase mb-4 border-b border-zinc-800 pb-2 tracking-wider">Riwayat (MySQL: `transactions`)</h2>
                <div class="h-64 overflow-y-auto pr-2 custom-scrollbar">
                    @if(count($borrowed) > 0)
                        <ul class="space-y-3 text-sm">
                            @foreach($borrowed as $log)
                                <li class="bg-zinc-950 p-3 rounded border-l-2 border-zinc-600 flex justify-between items-center shadow">
                                    <div><span class="text-xs text-zinc-600 font-mono block mb-0.5">[{{ date('H:i:s', strtotime($log->waktu)) }}]</span><span class="text-zinc-300"><b class="text-zinc-100">{{ $log->peminjam }}</b> meminjam <b class="text-zinc-100">{{ $log->alat }}</b></span></div>
                                    <form action="{{ route('return', $log->id) }}" method="POST">@csrf <button class="bg-zinc-800 text-zinc-300 border border-zinc-700 px-3 py-1.5 rounded text-xs hover:bg-emerald-900 hover:text-emerald-300 font-bold transition-all">KEMBALIKAN</button></form>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <div class="h-full flex items-center justify-center border border-dashed border-zinc-800 rounded py-12"><p class="text-zinc-600 text-xs font-mono uppercase tracking-widest">Database Transaksi Kosong</p></div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<style>.custom-scrollbar::-webkit-scrollbar { width: 5px; } .custom-scrollbar::-webkit-scrollbar-track { background: #18181b; } .custom-scrollbar::-webkit-scrollbar-thumb { background: #27272a; border-radius: 4px; }</style>
</body>
</html>