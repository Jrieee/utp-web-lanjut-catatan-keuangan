@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto bg-white shadow-md rounded-xl p-6 mt-6">
    <h2 class="text-2xl font-semibold mb-6 text-center text-gray-800">Profil Saya</h2>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-center">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf

        {{-- Foto Profil --}}
        <div class="text-center">
            <div class="relative w-28 h-28 mx-auto">
                <img src="{{ $user->profile_photo 
                    ? asset('storage/' . $user->profile_photo) 
                    : asset('images/default.png') }}" 
                    alt="Foto Profil"
                    class="w-28 h-28 rounded-full object-cover border-4 border-blue-300 shadow-lg mx-auto">

                {{-- Tombol ubah foto kecil --}}
                <label 
                    class="absolute bottom-1 right-1 bg-blue-600 text-white p-2 rounded-full cursor-pointer hover:bg-blue-700 transition">
                    <input type="file" name="profile_photo" class="hidden" onchange="this.form.submit()">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                        class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15.232 5.232l3.536 3.536M9 11l3 3L22 4M3 20h18" />
                    </svg>
                </label>
            </div>
            @error('profile_photo')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nama --}}
        <div>
            <label class="block font-medium text-gray-700 mb-1">Nama</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring focus:ring-blue-200 focus:outline-none">
            @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label class="block font-medium text-gray-700 mb-1">Email</label>
            <input type="email" value="{{ $user->email }}" readonly
                   class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-500 cursor-not-allowed">
        </div>

        {{-- Tombol simpan --}}
        <div class="text-center pt-3">
            <button type="submit" 
                    class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition font-medium">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
