<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-900" style="font-family:'Cinzel',serif">Papan Skor
            Arena</h2>
    </x-slot>

    @php
        $admin = auth()->user()->isAdmin();
        $maks = max($perKategori->max() ?? 0, 1);
        $warnaBar = [
            'server' => 'bg-violet-400',
            'switch' => 'bg-sky-400',
            'ups' => 'bg-amber-400',
            'access_point' => 'bg-teal-400',
            'pc' => 'bg-rose-400',
            'proyektor' => 'bg-fuchsia-400',
];
        $warnaTitik = [
            'tribut' => 'bg-lav-600',
            'laporan' => 'bg-amber-400',
            'tinjau' => 'bg-emerald-500',
            'distrik' => 'bg-lav-800',
            ];
    @endphp

 <div class="py-6">
    <div class="max-w-7xl mx-auto sm:px-4 lg:px-8 space-y-5">
        {{-- Sambutan --}}
            <div class="flex items-center gap-3">
            <x-ikon nama="bintang" class="w-10 h-10 text-lav-800" />
            <div>
            <h3 class="text-2xl sm:text-3xl font-bold text-[#1e1250]"
            style="font-family:'Cinzel',serif">
            Selamat datang, {{ auth()->user()->name }}!
            </h3>
            <p class="text-sm text-[#2a1a66]">
            {{ $admin ? 'Pantau kondisi arena dan kelola data dengan mudah.'
            : 'Pantau kondisi arena dan kirim laporan jika ada perangkat bermasalah.' }}

       </p>
 </div>
 </div>
 {{-- Enam kartu: 3 kolom, masing-masing 2 kartu bertumpuk --}}
 <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
 <div class="space-y-4">
 <x-kartu-statistik judul="Tribut Aktif" :angka="$aktif"
 ket="Tribut yang masih aktif" ikon="pengguna" varian="mauve" />
 <x-kartu-statistik judul="Tribut Tidak Aktif (Gugur)" :angka="$gugur"
 ket="Tribut yang tidak aktif / gugur" ikon="pengguna-x" varian="abu" />
 </div>
 <div class="space-y-4">
 <x-kartu-statistik judul="Status Juara" :angka="$juara"
 ket="Tribut yang menjadi pemenang" ikon="piala" varian="juara" />
 <x-kartu-statistik judul="Status Kritis" :angka="$kritis"
 ket="Tribut dalam kondisi kritis" ikon="jantung" varian="kritis" />
 </div>
 <div class="space-y-4">
 <x-kartu-statistik judul="Arsip Arena" :angka="$arsip"
 ket="Seluruh laporan yang masuk arena" ikon="kertas" varian="biru" />
 <x-kartu-statistik judul="Menunggu Evaluasi" :angka="$menunggu"
 ket="Laporan yang belum ditinjau" ikon="jam" varian="hijau" />
 </div>
 </div>
 <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

 {{-- Quick Action --}}
 <div class="kartu-kaca p-5">
 <div class="flex items-start gap-3 mb-4">
 <x-ikon nama="petir" class="w-7 h-7 text-lav-700" />
 <div>
 <h3 class="text-lg font-semibold text-gray-800"
 style="font-family:'Cinzel',serif">Quick Action</h3>
 <p class="text-xs text-gray-600">Akses cepat untuk pengelolaan arena</p>
 </div>
 </div>
 <div class="grid gap-3 {{ $admin ? 'grid-cols-3' : 'grid-cols-1 max-w-[12rem]' }}">
 @if ($admin)
 <a href="{{ route('lokasi.create') }}"
 class="flex flex-col items-center gap-1 rounded-xl border border-white/80
 bg-white/55 px-2 py-4 text-center transition hover:bg-white/90">
 <x-ikon nama="rumah" class="w-9 h-9 text-lav-700" />
 <span class="text-sm font-semibold text-gray-800">Tambah Distrik</span>
 <span class="inline-flex items-center gap-1 text-xs text-lav-700">
 Buka Distrik <x-ikon nama="panah" class="w-3 h-3" />
 </span>
 </a>
 <a href="{{ route('aset.create') }}"
 class="flex flex-col items-center gap-1 rounded-xl border border-white/80
 bg-white/55 px-2 py-4 text-center transition hover:bg-white/90">
 <x-ikon nama="alat" class="w-9 h-9 text-lav-700" />
 <span class="text-sm font-semibold text-gray-800">Daftarkan Tribut</span>
 <span class="inline-flex items-center gap-1 text-xs text-lav-700">
 Daftarkan Tribut <x-ikon nama="panah" class="w-3 h-3" />
 </span>
 </a>
 @endif
 <a href="{{ route('laporan.create') }}"
 class="flex flex-col items-center gap-1 rounded-xl border border-white/80
 bg-white/55 px-2 py-4 text-center transition hover:bg-white/90">
 <x-ikon nama="kertas" class="w-9 h-9 text-lav-700" />
 <span class="text-sm font-semibold text-gray-800">Kirim Laporan</span>
 <span class="inline-flex items-center gap-1 text-xs text-lav-700">
 Kirim Laporan <x-ikon nama="panah" class="w-3 h-3" />
 </span>
 </a>
 </div>
 </div>

 {{-- Aktivitas Terbaru --}}
 <div class="kartu-kaca p-5">
 <div class="flex items-center justify-between mb-3">
 <div class="flex items-center gap-2">
 <x-ikon nama="riwayat" class="w-6 h-6 text-lav-700" />
 <h3 class="text-lg font-semibold text-gray-800"
 style="font-family:'Cinzel',serif">Aktivitas Terbaru</h3>
 </div>
 <a href="{{ route('laporan.index') }}"
 class="inline-flex items-center gap-1 text-xs text-lav-800 underline">
 Lihat Semua <x-ikon nama="panah" class="w-3 h-3" />
 </a>
 </div>
 <ul class="space-y-2 text-sm">
 @forelse ($aktivitas as $a)
 <li class="flex items-start gap-3">
 <span class="mt-1.5 w-2.5 h-2.5 rounded-full shrink-0 {{
 $warnaTitik[$a['jenis']] ?? 'bg-lav-600' }}"></span>
 <span class="flex-1 text-gray-800">{{ $a['teks'] }}</span>
 <span class="text-xs text-gray-500 whitespace-nowrap">
 {{ $a['waktu']->locale('id')->diffForHumans() }}
 </span>
 </li>
 @empty
 <li class="text-gray-500">Belum ada aktivitas.</li>
 @endforelse
 </ul>
 </div>
 {{-- Tribut per Kategori --}}
 <div class="kartu-kaca p-5">
 <div class="flex items-center gap-2 mb-3">
 <x-ikon nama="grafik" class="w-6 h-6 text-lav-700" />
 <h3 class="text-lg font-semibold text-gray-800"
 style="font-family:'Cinzel',serif">Tribut per Kategori</h3>
 </div>
 <div class="space-y-2 text-sm">
 @foreach ($perKategori as $kat => $n)
 <div class="flex items-center gap-3">
 <span class="w-28 text-gray-700">{{ str_replace('_', ' ', $kat) }}</span>
 <div class="flex-1 h-2.5 rounded-full bg-lav-100">
 <div class="h-2.5 rounded-full {{ $warnaBar[$kat] ?? 'bg-lav-400' }}" style="width: {{ $n / $maks *
 100 }}%"></div>
 </div>
 <span class="w-6 text-right text-gray-700">{{ $n }}</span>
 </div>
 @endforeach
 </div>
 </div>

{{-- Peringkat Distrik Terkuat --}}
 <div class="kartu-kaca p-5">
 <div class="flex items-center gap-2 mb-3">
 <x-ikon nama="piala" class="w-6 h-6 text-lav-700" />
 <h3 class="text-lg font-semibold text-gray-800"
 style="font-family:'Cinzel',serif">Peringkat Distrik Terkuat</h3>
 </div>
 <table class="w-full text-sm">
 <thead class="text-left text-gray-600">
 <tr><th class="pb-1">#</th><th class="pb-1">Distrik</th><th
 class="pb-1">Tribut</th><th class="pb-1">Rata-rata</th></tr>
 </thead>
 <tbody>
 @foreach ($peringkat as $i => $p)
 <tr class="border-t border-lav-200">
 <td class="py-2">{{ $i + 1 }}</td>
 <td>{{ $p['nama'] }}</td>
 <td>{{ $p['jumlah'] }}</td>
 <td class="font-semibold text-lav-800">{{ $p['rata'] }}</td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
 </div>
 </div>
 </div>
</x-app-layout>