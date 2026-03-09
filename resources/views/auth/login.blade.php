<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPETO</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen p-4">
    <div class="bg-white p-6 md:p-8 rounded-lg shadow-md w-full max-w-md">
        <div class="text-center mb-4 md:mb-6">
            <img src="{{ asset('logo.png') }}" alt="Logo" class="w-11 h-11 mx-auto mb-2 rounded">
            <h1 class="text-2xl md:text-3xl font-bold">Sistem Penjualan Toko</h1>
        </div>
        <h2 class="text-lg md:text-xl text-center mb-6 md:mb-8">Login</h2>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="mb-4 md:mb-5">
                <label for="username" class="block text-sm md:text-base text-gray-700 font-medium mb-2">Username</label>
                <input type="text" id="username" name="username" value="{{ old('username') }}" required
                       class="w-full px-3 py-2 md:py-2.5 border border-gray-300 rounded-md text-sm md:text-base focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('username')
                    <p class="text-red-500 text-xs md:text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 md:mb-8">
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

                <div class="flex justify-end mt-2">
                    <a href="{{ route('password.request') }}" class="text-blue-500 hover:text-blue-700 text-xs md:text-sm font-medium">Lupa Password?</a>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-500 text-white py-2 md:py-2.5 px-4 rounded-md text-sm md:text-base font-medium hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500">
                Login
            </button>
        </form>

        <p class="text-center mt-4 md:mt-6 text-sm md:text-base">
            Belum punya akun? <a href="{{ route('register') }}" class="text-blue-500 hover:text-blue-700 font-medium">Register</a>
        </p>
    </div>
</body>
<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const eyeIcon = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);

        // Toggle between eye and eye-slash icons
        if (type === 'password') {
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
        } else {
            eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>';
        }
    });
</script>
</html>
