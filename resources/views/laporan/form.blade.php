@php $sel = 'block mt-1 w-full border-gray-300 rounded-md shadow-sm'; @endphp
<div class="space-y-4">
 @if (! isset($laporan))
 <div>
 <x-input-label for="aset_id" value="Tribut yang dilaporkan" />
 <select id="aset_id" name="aset_id" class="{{ $sel }}">
 @foreach ($asets as $a)
 <option value="{{ $a->id }}" @selected(old('aset_id') == $a->id)>{{ $a->kode }} - {{
 $a->nama }}</option>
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
 value="{{ old('tanggal_servis', optional($laporan->tanggal_servis)->format('Y-m-d') ?? '')
 }}">
 </div>
 @endif
 <x-primary-button>Simpan</x-primary-button>
</div>