<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BookBoo</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        * { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center bg-[#F3F3F7] relative overflow-hidden">

    <!-- Decorative Shapes -->
    <div class="absolute -top-32 -left-32 w-80 h-80 bg-[#594DC0] rounded-full opacity-80"></div>
    <div class="absolute -bottom-32 -right-32 w-80 h-80 bg-[#4436BA] rounded-full opacity-80"></div>

    <!-- Card -->
    <div class="relative z-10 w-full max-w-md px-8 py-10 rounded-3xl
                bg-gradient-to-br from-[#7E46CE] via-[#594DC0] to-[#4436BA]
                shadow-2xl">

        <!-- Logo -->
        <div class="flex justify-center mb-6">
            <div class="w-24 h-24 rounded-full backdrop-blur-sm flex items-center justify-center">
                <img src="{{ asset('images/logo-bookboo.png') }}" alt="BookBoo Logo" class="w-24 h-24 object-contain">
            </div>
        </div>

        <!-- Heading -->
        <h2 class="text-center text-white text-xl font-semibold mb-8">
            Hallo, Silahkan masuk!
        </h2>

        <!-- Form -->
        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    placeholder="Email" class="w-full px-4 py-3 rounded-xl bg-white/90
                           focus:outline-none focus:ring-2 focus:ring-white
                           placeholder-gray-400 text-sm">
                @error('email')
                <p class="text-red-200 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="relative">
                <input id="password" type="password" name="password" required placeholder="Kata Sandi" class="w-full px-4 py-3 rounded-xl bg-white/90
                           focus:outline-none focus:ring-2 focus:ring-white
                           placeholder-gray-400 text-sm pr-10">
                <button type="button" onclick="togglePassword()" class="absolute right-3 top-3 text-gray-500 text-sm">👁</button>
                @error('password')
                <p class="text-red-200 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="w-full bg-[#4436BA] hover:bg-[#3529A3]
                       text-white py-3 rounded-xl font-medium
                       transition shadow-lg">
                Masuk
            </button>
        </form>

        <!-- Register link -->
        <div class="mt-6 text-center text-sm text-white/90">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-white font-semibold hover:underline">
                Daftar sekarang
            </a>
        </div>

    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            password.type = password.type === 'password' ? 'text' : 'password';
        }
    </script>

</body>
</html>
