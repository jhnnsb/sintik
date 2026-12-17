@php
    $sel = 'block mt-1 w-full border-gray-300 rounded-md shadow-sm';
    $fmt = fn ($d) => $d ? \Carbon\Carbon::parse($d)->format('Y-m-d') : '';
    $tglServis = isset($laporan) ? $fmt($laporan->tanggal_servis) : '';
    $tglSelesai = isset($laporan) ? $fmt($laporan->tanggal_selesai_servis) : '';
@endphp
<div class="space-y-4">
    @if (! isset($laporan))
        <div>
            <x-input-label for="aset_id" value="Tribut yang dilaporkan" />
            <select id="aset_id" name="aset_id" class="{{ $sel }}">
                @foreach ($asets as $a)
                    <option value="{{ $a->id }}" @selected(old('aset_id') == $a->id)>{{ $a->kode }} - {{
                        $a->nama }}
                    </option>
                @endforeach
            </select>
        </div>
        <div>
            <x-input-label for="jenis" value="Jenis" />
            <select id="jenis" name="jenis" class="{{ $sel }}">
                @foreach (['kerusakan', 'servis', 'penggantian'] as $j)
                    <option value="{{ $j }}" @selected(old('jenis') === $j)>{{ $j }}</option>
                @endforeach
            </select>
        </div>
    @endif

    <div>
        <x-input-label for="deskripsi" value="Ceritakan masalahnya (min. 10 karakter)" />
        <textarea id="deskripsi" name="deskripsi" rows="4" class="{{ $sel }}" required>{{ old('deskripsi',
            $laporan->deskripsi ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('deskripsi')" class="mt-2" />
    </div>

    @if (isset($laporan) && auth()->user()->isAdmin())
        <div>
            <x-input-label for="status" value="Status" />
            <select id="status" name="status" class="{{ $sel }}">
                @foreach (['dilaporkan', 'bertarung', 'selamat'] as $s)
                    <option value="{{ $s }}" @selected(old('status', $laporan->status) === $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <x-input-label for="biaya" value="Biaya (Rp)" />
            <x-text-input id="biaya" name="biaya" type="number" class="block mt-1 w-full" :value="old('biaya',
            $laporan->biaya)" />
        </div>
        <div>
            <x-input-label for="tanggal_servis" value="Tanggal Servis" />
            <input type="date" id="tanggal_servis" name="tanggal_servis" class="{{ $sel }}"
                value="{{ old('tanggal_servis', $tglServis) }}">
            <x-input-error :messages="$errors->get('tanggal_servis')" class="mt-2" />
        </div>
    <div>
        <x-input-label for="tanggal_selesai_servis" value="Tanggal Selesai Servis (boleh dikosongkan)" />
        <input type="date" id="tanggal_selesai_servis" name="tanggal_selesai_servis" class="{{ $sel }}"
            value="{{ old('tanggal_selesai_servis', $tglSelesai) }}">
        <x-input-error :messages="$errors->get('tanggal_selesai_servis')" class="mt-2" />
        <p class="text-xs text-gray-500 mt-1">
            Kosongkan jika servis masih berjalan (akan tampil "Sedang diproses").
        </p>
        </div>
    @endif
    
    <div class="flex items-center gap-3">
        <x-primary-button>Simpan</x-primary-button>
        <a href="{{ route('laporan.index') }}" 
        class="inline-block px-4 py-2 bg-gray-200 text-gray-800 hover:bg-gray-300 rounded">
            Kembali
        </a>
</div>