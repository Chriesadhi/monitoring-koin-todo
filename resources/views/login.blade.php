<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Login Bengkel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 flex justify-center items-center h-screen text-zinc-300 font-sans">
    <div class="bg-zinc-900 p-8 rounded-xl border border-zinc-800 shadow-2xl w-96">
        <h2 class="text-2xl font-bold text-center text-zinc-100 mb-6 tracking-widest uppercase">ATMI <span class="text-red-700">MONITOR</span></h2>
        
        @if(session('success'))
            <div class="bg-emerald-900/30 border border-emerald-800 text-emerald-400 text-xs p-3 rounded mb-4 text-center">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="bg-red-900/30 border border-red-800 text-red-400 text-xs p-3 rounded mb-4 text-center">{{ session('error') }}</div>
        @endif

        <form action="/login" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-1">ID Pengguna</label>
                <input type="text" name="username" class="w-full bg-zinc-950 border border-zinc-800 rounded p-2 text-sm text-zinc-100 focus:border-red-800 focus:outline-none" required>
            </div>
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-zinc-500 mb-1">Sandi Otorisasi</label>
                <input type="password" name="password" class="w-full bg-zinc-950 border border-zinc-800 rounded p-2 text-sm text-zinc-100 focus:border-red-800 focus:outline-none" required>
            </div>
            <button type="submit" class="w-full bg-red-900 hover:bg-red-800 text-white font-bold py-2 rounded text-sm tracking-wider transition-colors mt-2">AKSES SISTEM</button>
        </form>
    </div>
</body>
</html>