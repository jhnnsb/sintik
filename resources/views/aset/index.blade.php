<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-900" style="font-family:'Cinzel',serif">Tribut (Aset
            TI)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100">{{ session('success') }}</div>
            @endif

            <div class="flex flex-wrap gap-2 mb-4">
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('aset.create') }}" class="px-4 py-2 bg-lav-300 text-gray-800
hover:bg-lav-400 rounded">+
                        Daftarkan Tribut</a>
                @endif
                <form method="GET" class="flex gap-2">
                    <input name="q" value="{{ request('q') }}" placeholder="Cari nama / kode"
                        class="border-gray-300 rounded-md shadow-sm text-sm">
                    <button class="px-3 py-2 bg-lav-200 rounded text-sm">Cari</button>
                @if (request()->filled('q'))
                    <a href="{{ route('aset.index') }}" 
                    class="inline-block px-4 py-2 bg-gray-200 text-gray-800 hover:bg-gray-300 rounded">
                        Kembali
                    </a>
                @endif
                </form>
            </div>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-lav-100 text-left">
                        <tr>
                            <th class="p-3">Kode</th><th class="p-3">Nama</th><th class="p-3">Kategori</th>
                            <th class="p-3">Distrik</th><th class="p-3">Kondisi</th>
                            <th class="p-3">Status Tribut</th>
                            <th class="p-3">Peluang Bertahan</th><th class="p-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($asets as $a)
                            @php
                                $warna = $a->skor >= 80 ? 'bg-green-100 text-green-800'
                                    : ($a->skor >= 50 ? 'bg-yellow-100 text-yellow-800' :
                                        'bg-red-100 text-red-800');
                            @endphp
                            <tr class="border-t {{ $a->status === 'gugur' ? 'bg-gray-50 text-gray-500' : '' }}">
                                <td class="p-3 font-mono">{{ $a->kode }}</td>
                                <td class="p-3">{{ $a->nama }}</td>
                                <td class="p-3">{{ str_replace('_', ' ', $a->kategori) }}</td>
                                <td class="p-3">{{ $a->lokasi->nama }}</td>
                                <td class="p-3">{{ str_replace('_', ' ', $a->kondisi) }}</td>
                                <td class="p-3">
                                @if ($a->status === 'gugur')
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-rose-100 text-rose-800">Gugur</span>
                                @else
                                <span class="px-2 py-1 rounded text-xs font-semibold bg-emerald-100 text-emerald-800">Aktif</span>
                                @endif
                                </td>

                                <td class="p-3">
                                    <span class="px-2 py-1 rounded text-xs {{ $warna }}">{{ $a->skor }} - {{
                                        $a->label_skor }}</span>
                                </td>
                                <td class="p-3 text-right whitespace-nowrap">
                                    <a href="{{ route('aset.kartu', $a) }}" target="_blank"
                                        class="text-lav-700 mr-3">Kartu</a>
                                            @if (auth()->user()->isAdmin())
                                            <a href="{{ route('aset.edit', $a) }}" class="text-lav-700
                                                mr-3">Edit</a>
                                            <form method="POST" action="{{ route('aset.destroy', $a) }}"
                                                class="inline"
                                                    onsubmit="return confirm('Hapus tribut ini?')">
                                                @csrf @method('DELETE')
                                                <button class="text-red-600">Hapus</button>
                                            </form>
                                        @endif
                                    </td>
                                 </tr>
                             @empty
                                 <tr><td colspan="8" class="p-4 text-gray-500">Belum ada tribut.</td></tr>
                            @endforelse
                     </tbody>
                </table>
            </div>
         </div>
     </div>
</x-app-layout>