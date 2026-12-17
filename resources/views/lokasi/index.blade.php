<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-purple-900" style="font-family:'Cinzel',serif">Distrik
            (Lokasi)</h2>

    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
    <div class="mb-4 p-3 rounded bg-green-100">{{ session('success') }}</div>
        @endif
        @error('hapus')
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ $message }}</div>
        @enderror

        @if (auth()->user()->isAdmin())
            <a href="{{ route('lokasi.create') }}"
                class="inline-block mb-4 px-4 py-2 bg-lav-300 text-gray-800 hover:bg-lav-400rounded hover:bg-lav-400">+
                        Buka Distrik</a>
            @endif

            <div class="bg-white shadow sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-lav-700 text-left">
                        <tr>
                            <th class="p-3">Distrik</th><th class="p-3">Gedung</th>
                            <th class="p-3">Penanggung Jawab</th><th class="p-3">Jumlah Tribut</th><th
                                class="p-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($lokasis as $l)
                             <tr class="border-t">
                                <td class="p-3 font-semibold">{{ $l->nama }}</td>
                                <td class="p-3">{{ $l->gedung }}</td>
                                <td class="p-3">{{ $l->penanggung_jawab ?? '-' }}</td>
                                <td class="p-3">{{ $l->asets_count }}</td>
                                <td class="p-3 text-right whitespace-nowrap">
                                     @if (auth()->user()->isAdmin())
                                        <a href="{{ route('lokasi.edit', $l) }}" class="text-purple-700
                                            mr-3">Edit</a>
                                        <form method="POST" action="{{ route('lokasi.destroy', $l) }}"
                                            class="inline"
                                                onsubmit="return confirm('Hapus distrik ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="p-4 text-gray-500">Belum ada distrik.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
