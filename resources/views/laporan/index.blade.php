<x-app-layout>
 <x-slot name="header">
 <h2 class="font-semibold text-xl text-purple-900" style="font-family:'Cinzel',serif">Log Arena
 (Laporan)</h2>
 </x-slot>
 <div class="py-8">
 <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
 @if (session('success'))
 <div class="mb-4 p-3 rounded bg-green-100">{{ session('success') }}</div>
 @endif
 <a href="{{ route('laporan.create') }}" class="inline-block mb-4 px-4 py-2 bg-purple-700 text-white
 rounded">+ Kirim Laporan</a>
 <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
 <table class="min-w-full text-sm">
 <thead class="bg-purple-50 text-left">
 <tr>
 <th class="p-3">Tanggal</th><th class="p-3">Tribut</th><th class="p-3">Pelapor</th>
 <th class="p-3">Jenis</th><th class="p-3">Status</th><th class="p-3">Biaya</th><th
 class="p-3"></th>
 </tr>
 </thead>
 <tbody>
 @forelse ($laporans as $l)
 <tr class="border-t">
 <td class="p-3">{{ $l->created_at->format('d M Y') }}</td>
 <td class="p-3">{{ $l->aset->nama }}<br><span class="text-xs text-gray-500">{{
 $l->aset->kode }}</span></td>
 <td class="p-3">{{ $l->pelapor->name }}</td>
 <td class="p-3">{{ $l->jenis }}</td>
 <td class="p-3">{{ $l->status }}</td>
 <td class="p-3">{{ $l->biaya ? 'Rp '.number_format($l->biaya, 0, ',', '.') :
 '-' }}</td>
 <td class="p-3 text-right whitespace-nowrap">
 @if (auth()->user()->isAdmin() || ($l->user_id === auth()->id() &&
 $l->status === 'dilaporkan'))
 <a href="{{ route('laporan.edit', $l) }}" class="text-purple-700
 mr-3">Edit</a>
 <form method="POST" action="{{ route('laporan.destroy', $l) }}"
 class="inline"
 onsubmit="return confirm('Hapus laporan ini?')">
 @csrf @method('DELETE')
 <button class="text-red-600">Hapus</button>
 </form>
 @endif
 </td>
 </tr>
 @empty
 <tr><td colspan="7" class="p-4 text-gray-500">Belum ada laporan.</td></tr>
 @endforelse
 </tbody>
 </table>
 </div>
 </div>
 </div>
</x-app-layout>
