<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-700" style="font-family:'Cinzel',serif">Log Arena
            (Laporan)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 rounded bg-green-100">{{ session('success') }}</div>
            @endif

            <a href="{{ route('laporan.create') }}" class="inline-block mb-4 px-4 py-2 bg-lav-300 text-gray-800 hover:bg-lav-400
                rounded">+ Kirim Laporan
            </a>

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-lav-100 text-left">
                        <tr>
                            <th class="p-3">Tanggal</th>
                            <th class="p-3">Tribut</th>
                            <th class="p-3">Pelapor</th>
                            <th class="p-3">Jenis</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Biaya</th>
                            <th class="p-3">Tanggal Servis</th>
                            <th class="p-3">Tanggal Selesai Servis</th>
                            @if (auth()->user()->isAdmin())
                                <th class="p-3">Status Peninjauan</th>
                            @endif
                            <th class="p-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporans as $l)
                        @php
                            $admin = auth()->user()->isAdmin();
                            $boleh = $admin
                                || ($l->user_id === auth()->id() && $l->status === 'dilaporkan');
                        @endphp
                            <tr class="border-t">
                                <td class="p-3">{{ $l->created_at->format('d M Y') }}</td>
                                <td class="p-3">{{ $l->aset->nama }}<br><span class="text-xs text-gray-500">{{
                                    $l->aset->kode }}</span>
                                </td>
                                <td class="p-3">{{ $l->pelapor->name }}</td>
                                <td class="p-3">{{ $l->jenis }}</td>
                                <td class="p-3">{{ $l->status }}</td>
                                <td class="p-3">
                                    {{ $l->biaya ? 'Rp '.number_format($l->biaya, 0, ',', '.') : '-' }}
                                </td>
                                <td class="p-3">
                                    {{ $l->tanggal_servis ? $l->tanggal_servis->format('d M Y') : '-' }}
                                </td>
                                <td class="p-3">
                                    @if ($l->tanggal_selesai_servis)
                                        {{ $l->tanggal_selesai_servis->format('d M Y') }}
                                    @elseif ($l->tanggal_servis)
                                        <span class="px-2 py-1 rounded text-xs bg-yellow-100 text-yellow-800">
                                            Sedang diproses
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                @if ($admin)
                                    <td class="p-3">
                                        @if ($l->pelapor->isAdmin())
                                            <span class="px-2 py-1 rounded text-xs bg-gray-100 text-gray-600">Tidak Perlu Ditinjau</span>
                                        @elseif ($l->ditinjau)
                                            <span class="px-2 py-1 rounded text-xs bg-green-100 text-green-800">Sudah Ditinjau</span>
                                            @if ($l->ditinjau_pada)
                                                <div class="text-[11px] text-gray-500 mt-1">
                                                    {{ $l->ditinjau_pada->format('d M Y H:i') }}
                                                </div>
                                            @endif
                                        @else
                                            <span class="px-2 py-1 rounded text-xs bg-red-100 text-red-800">Belum Ditinjau</span>
                                            <form method="POST" action="{{ route('laporan.tinjau', $l) }}" class="mt-2">
                                                @csrf @method('PATCH')
                                                <button class="px-2 py-1 rounded text-xs bg-lav-300 text-gray-800 hover:bg-lav-400">
                                                    Tandai Sudah Ditinjau
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                @endif
                                <td class="p-3 text-right whitespace-nowrap">
                                    @if ($boleh)
                                        <a href="{{ route('laporan.edit', $l) }}" class="text-lav-500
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
                            <tr><td colspan="10" class="p-4 text-gray-500">Belum ada laporan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
