<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Alat | Politeknik ATMI</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 font-sans text-zinc-300 min-h-screen">

    <nav class="bg-zinc-900 border-b border-zinc-800 shadow-md">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="w-3 h-3 bg-red-700 rounded-full animate-pulse"></div>
                <h1 class="text-xl font-bold text-zinc-100 tracking-widest">ATMI<span class="text-zinc-500 font-light">MONITOR</span></h1>
            </div>
            
            <div class="space-x-6 flex items-center text-sm font-medium">
                <a href="/" class="text-zinc-400 hover:text-zinc-100 transition-colors">Dashboard</a>
                <a href="/monitoring" class="text-zinc-400 hover:text-zinc-100 transition-colors">Kamar Alat</a>
                
                @if(session()->has('user'))
                    <div class="border-l border-zinc-700 pl-6 ml-2 flex items-center gap-4">
                        <span class="text-zinc-300">
                            ID: <b class="text-zinc-100">{{ strtoupper(session('user')['nama']) }}</b> 
                            <span class="text-xs text-zinc-500 ml-1">[{{ strtoupper(session('user')['role']) }}]</span>
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button class="bg-zinc-800 border border-zinc-700 px-3 py-1.5 rounded hover:bg-zinc-700 hover:text-white transition-colors text-xs tracking-wider">
                                LOGOUT
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </nav>

    <main class="container mx-auto mt-8 px-6 pb-12">
        @yield('content')
    </main>
</body>
</html>