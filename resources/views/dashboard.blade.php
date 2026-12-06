<x-app-layout>
 <x-slot name="header">
 <h2 class="font-semibold text-xl text-purple-900" style="font-family:'Cinzel',serif">Papan Skor
 Arena</h2>
 </x-slot>
 <div class="py-8">
 <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">
 <p class="text-gray-600">
 Selamat datang, <b>{{ auth()->user()->name }}</b>
 ({{ auth()->user()->isAdmin() ? 'Gamemaker' : 'Warga Distrik' }}).
 </p>
 <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
 <div class="bg-white p-4 rounded-lg shadow border-t-4 border-purple-600">
 <p class="text-sm text-gray-500">Tribut aktif</p>
 <p class="text-3xl font-bold text-purple-700">{{ $total }}</p>
 </div>
 <div class="bg-white p-4 rounded-lg shadow border-t-4 border-red-500">
 <p class="text-sm text-gray-500">Status kritis</p>
 <p class="text-3xl font-bold text-red-600">{{ $kritis }}</p>
 </div>
 <div class="bg-white p-4 rounded-lg shadow border-t-4 border-yellow-500">
 <p class="text-sm text-gray-500">Laporan terbuka</p>
 <p class="text-3xl font-bold text-yellow-600">{{ $terbuka }}</p>
 </div>
 <div class="bg-white p-4 rounded-lg shadow border-t-4 border-gray-400">
 <p class="text-sm text-gray-500">Tribut gugur</p>
 <p class="text-3xl font-bold text-gray-600">{{ $gugur }}</p>
 </div>
 </div>
 <div class="grid md:grid-cols-2 gap-6">
 <div class="bg-white p-5 rounded-lg shadow">
 <h3 class="font-semibold mb-3 text-purple-900">Tribut per kategori</h3>
 @foreach ($perKategori as $kat => $n)
 <div class="flex items-center gap-2 mb-2 text-sm">
 <span class="w-28">{{ str_replace('_', ' ', $kat) }}</span>
 <div class="bg-purple-600 h-4 rounded" style="width: {{ $total ? $n / $total * 100
 : 0 }}%"></div>
 <span>{{ $n }}</span>
 </div>
 @endforeach
 </div>
 <div class="bg-white p-5 rounded-lg shadow">
 <h3 class="font-semibold mb-3 text-purple-900">Peringkat Distrik terkuat</h3>
 <table class="w-full text-sm">
 <thead class="text-left text-gray-500">
 <tr><th>#</th><th>Distrik</th><th>Tribut</th><th>Rata-rata</th></tr>
 </thead>
 <tbody>
 @foreach ($peringkat as $i => $p)
 <tr class="border-t">
 <td class="py-2">{{ $i + 1 }}</td>
 <td>{{ $p['nama'] }}</td>
 <td>{{ $p['jumlah'] }}</td>
 <td class="font-semibold">{{ $p['rata'] }}</td>
 </tr>
 @endforeach
 </tbody>
 </table>
 </div>
 </div>
 </div>
 </div>
</x-app-layout>