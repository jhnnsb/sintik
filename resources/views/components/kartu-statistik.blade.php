@props(['judul', 'angka', 'ket', 'ikon', 'varian' => 'biasa'])
@php
$tema = [
    'biasa' => ['kartu' => '', 'ikon' => 'bg-lav-200 text-lav-800', 'angka' => 'text-lav-800'],
    'mauve' => ['kartu' => 'kartu-mauve', 'ikon' => 'bg-fuchsia-200/70 text-fuchsia-600', 'angka' => 'text-fuchsia-700'],
    'abu' => ['kartu' => 'kartu-abu', 'ikon' => 'bg-slate-200 text-slate-500', 'angka' => 'text-slate-600'],
    'juara' => ['kartu' => 'kartu-juara', 'ikon' => 'bg-amber-200/70 text-amber-600',
                'angka' => 'text-amber-700'],
    'kritis' => ['kartu' => 'kartu-kritis', 'ikon' => 'bg-rose-200/70 text-rose-500',
                 'angka' => 'text-rose-600'],
    'biru' => ['kartu' => 'kartu-biru', 'ikon' => 'bg-sky-200/70 text-sky-600', 'angka' => 'text-sky-700'],
    'hijau' => ['kartu' => 'kartu-hijau', 'ikon' => 'bg-teal-200/70 text-teal-600', 'angka' => 'text-teal-700'],
];
$t = $tema[$varian] ?? $tema['biasa'];
@endphp
<div class="kartu-kaca {{ $t['kartu'] }} p-4 flex items-center gap-4 min-h-[7.5rem]">
 <div class="shrink-0 w-16 h-16 rounded-full flex items-center justify-center {{ $t['ikon'] }}">
 <x-ikon :nama="$ikon" class="w-8 h-8" />
 </div>
 <div class="border-l border-lav-300 pl-4 min-w-0">
 <p class="font-semibold text-gray-800 leading-tight">{{ $judul }}</p>
 <p class="text-4xl font-bold leading-none my-1.5 {{ $t['angka'] }}">{{ $angka }}</p>
 <p class="text-xs text-gray-600">{{ $ket }}</p>
 </div>
 <x-ikon nama="daun" class="absolute right-3 bottom-2 w-14 h-14 text-lav-300 opacity-60 pointer-events-none"
 />
</div>
