<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Sistem Bengkel ATMI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 flex items-center justify-center h-screen font-sans text-zinc-300">
    <div class="bg-zinc-900 p-8 rounded-xl border border-zinc-800 shadow-2xl w-96">
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-zinc-100 tracking-wider">BENGKEL ATMI</h2>
            <p class="text-xs text-zinc-500 mt-1 uppercase tracking-widest">Autentikasi Sistem</p>
        </div>

        @if(session('error'))
            <div class="bg-red-900/30 border-l-4 border-red-500 text-red-300 p-3 text-xs mb-6 font-mono">
                {{ session('error') }}
            </div>
        @endif

        <form action="/login" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wide mb-2">ID Pengguna</label>
                <input type="text" name="username" required placeholder="Masukkan username..." class="w-full p-2.5 bg-zinc-800 border border-zinc-700 rounded-md text-zinc-200 focus:outline-none focus:border-red-800 focus:ring-1 focus:ring-red-800 placeholder-zinc-600 font-mono text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-zinc-400 uppercase tracking-wide mb-2">Kata Sandi</label>
                <input type="password" name="password" required placeholder="••••••••" class="w-full p-2.5 bg-zinc-800 border border-zinc-700 rounded-md text-zinc-200 focus:outline-none focus:border-red-800 focus:ring-1 focus:ring-red-800 placeholder-zinc-600 font-mono text-sm">
            </div>
            <button type="submit" class="w-full bg-red-900 text-zinc-100 p-2.5 rounded-md hover:bg-red-800 font-bold tracking-wide transition-colors border border-red-800 mt-4">
                LOGIN SISTEM
            </button>
        </form>
    </div>
</body>
</html>