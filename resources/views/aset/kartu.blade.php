<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kartu Tribut {{ $aset->kode }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="bg-lav-700 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-xl p-6 max-w-md w-full shadow-xl border-4 border-yellow-500">
        <p class="text-xs tracking-widest text-purple-700">KARTU TRIBUT - NTIK</p>
        <h1 class="text-2xl font-bold" style="font-family:'Cinzel',serif">{{ $aset->nama }}</h1>
        <p class="text-gray-600">{{ $aset->kode }} - {{ $aset->lokasi->nama }} ({{ $aset->lokasi->gedung }})</p>
        <div class="my-4 flex justify-center">{!! $svg !!}</div>
        <p class="text-center mb-4">Peluang Bertahan: <b>{{ $aset->skor }}</b> ({{ $aset->label_skor }})</p>
        <h2 class="font-semibold text-gray-700mb-1">Riwayat Log Arena</h2>
        <ul class="text-sm space-y-1">
            @forelse ($aset->laporans->sortByDesc('created_at') as $l)
                <li>{{ $l->created_at->format('d M Y') }} - {{ $l->jenis }} ({{ $l->status }})</li>
            @empty
                <li class="text-gray-500">Belum ada riwayat.</li>
            @endforelse
        </ul>
    </div>
</body>
</html>