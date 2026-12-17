@props(['nama'])
@php
 $garis = [
 'rumah' => '<path d="M3 11l9-8 9 8"/>'
 .'<path d="M5 10v10h14V10"/>'
 .'<path d="M10 20v-6h4v6"/>',
 'gedung' => '<path d="M3 9l9-6 9 6"/>'
 .'<path d="M5 9v9M9.5 9v9M14.5 9v9M19 9v9"/>'
 .'<path d="M3 21h18"/>',
 'alat' => '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77'
 .'a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91'
 .'a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
 'kertas' => '<path d="M7 3h7l5 5v13H7z"/>'
 .'<path d="M14 3v5h5"/>'
 .'<path d="M10 13h6M10 17h6"/>',
 'pengguna' => '<circle cx="9" cy="8" r="3"/>'
 .'<path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/>'
 .'<circle cx="17" cy="9" r="2.5"/>'
 .'<path d="M16 14.2c3 .2 5 2.4 5 5.8"/>',
 'pengguna-x' => '<circle cx="9" cy="8" r="3"/>'
 .'<path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/>'
 .'<path d="M16 5l5 5M21 5l-5 5"/>',
 'piala' => '<path d="M8 4h8v5a4 4 0 0 1-8 0z"/>'
 .'<path d="M8 6H4v1a4 4 0 0 0 4 4"/>'
 .'<path d="M16 6h4v1a4 4 0 0 1-4 4"/>'
 .'<path d="M12 13v4M8 20h8M10 17h4"/>',
 'jantung' => '<path d="M12 20s-7-4.5-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 10c0 5.5-7 10-7 10z"/>'
 .'<path d="M7 12h3l1.5-3 2 5 1.5-2H17"/>',
 'jam' => '<circle cx="12" cy="12" r="9"/>'
 .'<path d="M12 7v5l3 2"/>',
 'petir' => '<path d="M13 2L4 14h7l-1 8 9-12h-7z"/>',
 'riwayat' => '<path d="M3 12a9 9 0 1 0 3-6.7"/>'
 .'<path d="M3 4v4h4"/>'
 .'<path d="M12 8v4l3 2"/>',
 'grafik' => '<path d="M4 20V10M10 20V4M16 20v-8M22 20H2"/>',
 'panah' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
 'daun' => '<path d="M12 21C6 17 5 9 12 3c7 6 6 14 0 18z"/>'
 .'<path d="M12 21V8"/>',
 ];
$ukuran = $attributes->get('class', 'w-6 h-6');
@endphp
@if ($nama === 'bintang')
 <svg {{ $attributes->except('class') }} class="{{ $ukuran }}" viewBox="0 0 24 24" fill="currentColor"
 aria-hidden="true">
 <path d="M12 2l2.2 7.8L22 12l-7.8 2.2L12 22l-2.2-7.8L2 12l7.8-2.2z"/>
 </svg>
@else
 <svg {{ $attributes->except('class') }} class="{{ $ukuran }}" viewBox="0 0 24 24" fill="none"
 stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
 aria-hidden="true">
 {!! $garis[$nama] ?? '' !!}
 </svg>
@endif