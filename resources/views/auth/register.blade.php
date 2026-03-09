<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SIPETO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-6 md:p-8 rounded-lg shadow-md w-full max-w-md">
        <div class="text-center mb-4 md:mb-6">
            <img src="{{ asset('logo.png') }}" alt="Logo" class="w-11 h-11 mx-auto mb-2 rounded">
            <h1 class="text-2xl md:text-3xl font-bold">Sistem Penjualan Toko</h1>
        </div>
        <h2 class="text-lg md:text-xl text-center mb-6 md:mb-8">Register</h2>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-3 md:px-4 py-2 md:py-3 rounded mb-4 md:mb-6 text-sm md:text-base">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-4 md:mb-5">
                <label for="nama" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Nama</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('nama')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 md:mb-5">
                <label for="username" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('username')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 md:mb-5">
                <label for="email" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="contoh@email.com">
                @error('email')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 md:mb-5">
                <label for="password" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Password</label>

                <div class="relative">
                    <input type="password" id="password" name="password" required
                        class="w-full px-3 py-2 md:py-2.5 pr-10 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <button type="button" id="togglePassword" class="p-2 absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <svg id="eyeIcon" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4 md:mb-5">
                <label for="password_confirmation" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Konfirmasi Password</label>
                <div class="relative">
                    <input type="password" id="password_confirmation" name="password_confirmation" required
                           class="w-full px-3 py-2 md:py-2.5 pr-10 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="button" id="togglePasswordConfirm" class="p-2 absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                        <svg id="eyeIconConfirm" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                </div>
                @error('password_confirmation')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 md:mb-8">
                <label for="role" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Role</label>
                <select id="role" name="role" required
                        class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="">Pilih Role</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="kasir" {{ old('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                    <option value="pemilik" {{ old('role') == 'pemilik' ? 'selected' : '' }}>Pemilik</option>
                </select>
                @error('role')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-blue-500 text-white py-2 md:py-2.5 px-4 rounded-md text-sm md:text-base font-medium hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Register
            </button>
        </form>

        <p class="text-center mt-4 md:mt-6 text-sm md:text-base">
            Sudah punya akun? <a href="{{ route('login') }}" class="text-blue-500 hover:text-blue-700 font-medium">Login</a>
        </p>
    </div>
</body>
<script>
    // Function to toggle password visibility
    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);

        // Toggle between eye and eye-slash icons
        if (type === 'password') {
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
        } else {
            icon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>';
        }
    }

    // Event listeners for password toggles
    document.getElementById('togglePassword').addEventListener('click', function() {
        togglePasswordVisibility('password', 'eyeIcon');
    });

    document.getElementById('togglePasswordConfirm').addEventListener('click', function() {
        togglePasswordVisibility('password_confirmation', 'eyeIconConfirm');
    });
</script>
</html>
