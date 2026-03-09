@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
<div class="w-full max-w-md mx-auto">
    <div class="bg-white p-6 md:p-8 rounded-lg shadow-md">
        <div class="text-center mb-4 md:mb-6">
            <img src="{{ asset('logo.png') }}" alt="Logo" class="w-11 h-11 mx-auto mb-2 rounded">
            <h1 class="text-2xl md:text-3xl font-bold">Sistem Penjualan Toko</h1>
        </div>
        <h2 class="text-lg md:text-xl text-center mb-6 md:mb-8">Lupa Password?</h2>

        @if(session('status'))
            <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                {{ session('status') }}
            </div>
        @endif

        <p class="text-sm md:text-base text-gray-600 mb-6 text-center">
            Masukkan username Anda dan kami akan mengirimkan link untuk reset password ke email Anda.
        </p>

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <div class="mb-6 md:mb-8">
                <label for="username" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Masukkan username Anda">
                @error('username')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-500 text-white py-2 md:py-2.5 px-4 rounded-md text-sm md:text-base font-medium hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Kirim Link Reset Password
            </button>
        </form>

        <p class="text-center mt-4 md:mt-6 text-sm md:text-base">
            Kembali ke <a href="{{ route('login') }}" class="text-blue-500 hover:text-blue-700 font-medium">Login</a>
        </p>
    </div>
</div>
@endsection
