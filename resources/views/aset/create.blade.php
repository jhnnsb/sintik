<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-purple-900">Daftarkan Tribut Baru</h2></x-slot>
    <div class="py-8">
        <div class="max-w-2xl mx-auto bg-white p-6 shadow sm:rounded-lg">
            <form method="POST" action="{{ route('aset.store') }}">
                @csrf
                @include('aset._form')
            </form>
        </div>
    </div>
</x-app-layout>