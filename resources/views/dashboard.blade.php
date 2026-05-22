@extends('layouts.app')
@section('content')

@php
    $tools = session('tools', []);
    $users = session('users', []);
    $borrowed = session('borrowed', []);
    
    // Kalkulasi Data
    $totalStok = array_sum(array_column($tools, 'stok'));
    $totalMahasiswa = count(array_filter($users, fn($u) => $u['role'] == 'mahasiswa'));
    $totalTransaksi = count($borrowed);
@endphp

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="space-y-6">
    <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-xl shadow-lg flex justify-between items-center bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]">
        <div>
            <h2 class="text-2xl font-bold text-zinc-100 tracking-wide uppercase">Control Panel Utama</h2>
            <p class="text-zinc-400 text-sm mt-1">Sistem Pemantauan Sirkulasi Alat Politeknik ATMI</p>
        </div>
        <div class="text-right hidden md:block">
            <span class="text-xs text-zinc-500 uppercase tracking-widest block">Status Sistem</span>
            <span class="bg-emerald-900/30 text-emerald-400 border border-emerald-800 px-3 py-1 rounded text-xs font-mono font-bold animate-pulse">ONLINE & STABIL</span>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg border-l-4 border-l-red-700">
            <h3 class="text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Total Unit Tersedia</h3>
            <div class="text-3xl font-mono font-bold text-zinc-100">{{ str_pad($totalStok, 2, '0', STR_PAD_LEFT) }} <span class="text-sm text-zinc-500 font-sans">Alat</span></div>
        </div>
        <div class="bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg border-l-4 border-l-indigo-700">
            <h3 class="text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Otorisasi Mahasiswa</h3>
            <div class="text-3xl font-mono font-bold text-zinc-100">{{ str_pad($totalMahasiswa, 2, '0', STR_PAD_LEFT) }} <span class="text-sm text-zinc-500 font-sans">Akun Aktif</span></div>
        </div>
        <div class="bg-zinc-900 border border-zinc-800 p-5 rounded-xl shadow-lg border-l-4 border-l-emerald-700">
            <h3 class="text-xs font-bold text-zinc-400 uppercase tracking-wider mb-2">Siklus Peminjaman</h3>
            <div class="text-3xl font-mono font-bold text-zinc-100">{{ str_pad($totalTransaksi, 2, '0', STR_PAD_LEFT) }} <span class="text-sm text-zinc-500 font-sans">Transaksi</span></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 bg-zinc-900 border border-zinc-800 p-6 rounded-xl shadow-lg">
            <h3 class="text-sm font-bold text-zinc-300 uppercase tracking-wider mb-4 border-b border-zinc-800 pb-2">Visualisasi Ketersediaan Inventaris</h3>
            <div class="relative h-64 w-full">
                <canvas id="inventoryChart"></canvas>
            </div>
        </div>

        <div class="bg-zinc-900 border border-zinc-800 p-6 rounded-xl shadow-lg">
            <h3 class="text-sm font-bold text-zinc-300 uppercase tracking-wider mb-4 border-b border-zinc-800 pb-2">Instruksi Bengkel</h3>
            
            <div class="space-y-4">
                <div class="bg-zinc-950 p-3 rounded border border-zinc-800">
                    <span class="text-[10px] bg-red-900/50 text-red-300 px-2 py-0.5 rounded uppercase font-bold tracking-wider">Tugas Akhir</span>
                    <p class="text-sm text-zinc-300 mt-2 leading-relaxed">
                        Peminjaman komponen mikrokontroler dan motor servo untuk keperluan <b>Proyek Modifikasi Stand Bor CNC</b> harap dikoordinasikan langsung dengan instruktur jaga.
                    </p>
                </div>

                <div class="bg-zinc-950 p-3 rounded border border-zinc-800">
                    <span class="text-[10px] bg-indigo-900/50 text-indigo-300 px-2 py-0.5 rounded uppercase font-bold tracking-wider">Maintenance</span>
                    <p class="text-sm text-zinc-300 mt-2 leading-relaxed">
                        Kalibrasi sensor untuk modul <b>Otomasi Plant Industrial</b> dijadwalkan pada hari Jumat. Harap kembalikan alat ukur tepat waktu.
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>

<script id="data-names" type="application/json">
    {!! json_encode(array_column($tools, 'nama')) !!}
</script>
<script id="data-stocks" type="application/json">
    {!! json_encode(array_column($tools, 'stok')) !!}
</script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ambil data mentah dari blok JSON di atas, lalu ubah ke format array JavaScript
        const toolNames = JSON.parse(document.getElementById('data-names').textContent);
        const toolStocks = JSON.parse(document.getElementById('data-stocks').textContent);

        const ctx = document.getElementById('inventoryChart').getContext('2d');
        
        // Konfigurasi tema gelap untuk ChartJS
        Chart.defaults.color = '#a1a1aa'; 
        Chart.defaults.font.family = 'ui-sans-serif, system-ui, sans-serif';

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: toolNames,
                datasets: [{
                    label: 'Unit Tersedia',
                    data: toolStocks,
                    backgroundColor: 'rgba(185, 28, 28, 0.7)', 
                    borderColor: 'rgba(220, 38, 38, 1)', 
                    borderWidth: 1,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#18181b', 
                        titleColor: '#f4f4f5',
                        bodyColor: '#d4d4d8',
                        borderColor: '#3f3f46',
                        borderWidth: 1
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: '#27272a' } 
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endsection