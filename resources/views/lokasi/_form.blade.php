<div class="space-y-4">
    <div>
        <x-input-label for="nama" value="Nama Distrik (contoh: Distrik 4)" />
        <x-text-input id="nama" name="nama" class="block mt-1 w-full" :value="old('nama', $lokasi->nama ?? '')"
            required />
        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="gedung" value="Gedung / Ruangan" />
        <x-text-input id="gedung" name="gedung" class="block mt-1 w-full" :value="old('gedung', $lokasi->gedung
        ?? '')" required />
        <x-input-error :messages="$errors->get('gedung')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="penanggung_jawab" value="Penanggung Jawab" />
        <x-text-input id="penanggung_jawab" name="penanggung_jawab" class="block mt-1 w-full"
        :value="old('penanggung_jawab', $lokasi->penanggung_jawab ?? '')" />
        <x-input-error :messages="$errors->get('penanggung_jawab')" class="mt-2" />
    </div>
        <div class="flex items-center gap-3">
            <x-primary-button>Simpan</x-primary-button>
            <a href="{{ route('lokasi.index') }}"
                class="inline-block px-4 py-2 bg-gray-200 text-gray-800 hover:bg-gray-300 rounded">
                Kembali
            </a>
    </div>