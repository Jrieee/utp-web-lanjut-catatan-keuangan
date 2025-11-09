<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#F4EEFF] flex items-center justify-center min-h-screen">

    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-8 border border-[#DCD6F7]">
        <h2 class="text-2xl font-semibold text-center text-[#424874] mb-6">Masuk ke Akun Anda</h2>

        {{-- Alert Message --}}
        @if(session('error'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded text-center">
                {{ session('error') }}
            </div>
        @endif
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-center">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block font-medium text-[#424874]">Email</label>
                <input type="email" name="email" id="email"
                    class="w-full border border-[#DCD6F7] rounded px-3 py-2 focus:ring-[#A6B1E1] focus:outline-none"
                    placeholder="Masukkan email Anda" required>
            </div>

            <div>
                <label for="password" class="block font-medium text-[#424874]">Password</label>
                <input type="password" name="password" id="password"
                    class="w-full border border-[#DCD6F7] rounded px-3 py-2 focus:ring-[#A6B1E1] focus:outline-none"
                    placeholder="Masukkan password Anda" required>
            </div>

            <button type="submit"
                class="w-full bg-[#424874] hover:bg-[#A6B1E1] text-white font-medium py-2 rounded transition">
                Login
            </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-4">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-[#424874] hover:underline font-medium">
                Daftar Sekarang
            </a>
        </p>
    </div>

</body>
</html>
