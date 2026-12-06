@php
 $sel = 'block mt-1 w-full border-gray-300 rounded-md shadow-sm';
 $tgl = old('tanggal_beli', isset($aset) ? $aset->tanggal_beli->format('Y-m-d') : '');
@endphp
<div class="space-y-4">
 <div>
 <x-input-label for="kode" value="Kode Tribut (contoh: TRB-D2-004)" />
 <x-text-input id="kode" name="kode" class="block mt-1 w-full" :value="old('kode', $aset->kode ?? '')"
 required />
 <x-input-error :messages="$errors->get('kode')" class="mt-2" />
 </div>
 <div>
 <x-input-label for="nama" value="Nama Perangkat" />
 <x-text-input id="nama" name="nama" class="block mt-1 w-full" :value="old('nama', $aset->nama ?? '')"
 required />
 <x-input-error :messages="$errors->get('nama')" class="mt-2" />
 </div>
 <div>
 <x-input-label for="kategori" value="Kategori" />
 <select id="kategori" name="kategori" class="{{ $sel }}">
 @foreach (\App\Models\Aset::KATEGORI as $k)
 <option value="{{ $k }}" @selected(old('kategori', $aset->kategori ?? '') === $k)>{{
 str_replace('_', ' ', $k) }}</option>
 @endforeach
 </select>
 </div>
 <div>
 <x-input-label for="lokasi_id" value="Distrik (Lokasi)" />
 <select id="lokasi_id" name="lokasi_id" class="{{ $sel }}">
 @foreach ($lokasis as $l)
 <option value="{{ $l->id }}" @selected(old('lokasi_id', $aset->lokasi_id ?? '') == $l->id)>{{
 $l->nama }} - {{ $l->gedung }}</option>
 @endforeach
 </select>
 </div>
 <div>
 <x-input-label for="tanggal_beli" value="Tanggal Beli" />
 <input type="date" id="tanggal_beli" name="tanggal_beli" value="{{ $tgl }}" class="{{ $sel }}" required>
 <x-input-error :messages="$errors->get('tanggal_beli')" class="mt-2" />
 </div>
 <div>
 <x-input-label for="kondisi" value="Kondisi" />
 <select id="kondisi" name="kondisi" class="{{ $sel }}">
 @foreach (['baik' => 'Baik', 'perlu_servis' => 'Perlu servis', 'rusak' => 'Rusak'] as $v => $t)
 <option value="{{ $v }}" @selected(old('kondisi', $aset->kondisi ?? 'baik') === $v)>{{ $t
 }}</option>
 @endforeach
 </select>
 </div>
 <div>
 <x-input-label for="status" value="Status" />
 <select id="status" name="status" class="{{ $sel }}">
 @foreach (['aktif' => 'Aktif', 'gugur' => 'Gugur (tidak dipakai lagi)'] as $v => $t)
 <option value="{{ $v }}" @selected(old('status', $aset->status ?? 'aktif') === $v)>{{ $t
 }}</option>
 @endforeach
 </select>
 </div>
 <div>
 <x-input-label for="spesifikasi" value="Spesifikasi (opsional)" />
 <textarea id="spesifikasi" name="spesifikasi" rows="3" class="{{ $sel }}">{{ old('spesifikasi',
    $aset->spesifikasi ?? '') }}</textarea>
 </div>
 <x-primary-button>Simpan</x-primary-button>
</div>