<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Catatan Keuangan Pribadi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#F4EEFF] text-gray-800 min-h-screen flex flex-col font-sans">

    {{-- 🌈 Navbar --}}
    <nav class="bg-[#424874] text-white shadow-md relative">
        <div class="container mx-auto flex justify-between items-center px-6 py-4">
            {{-- Logo --}}
            <a href="{{ route('dashboard') }}" class="text-xl font-bold tracking-wide hover:text-[#A6B1E1] transition">
                Lunasora
            </a>

            @auth
            <div class="flex items-center gap-6">
                {{-- Navigasi utama --}}
                <a href="{{ route('dashboard') }}" class="hover:text-[#A6B1E1] transition">Dashboard</a>
                <a href="{{ route('transaksi.index') }}" class="hover:text-[#A6B1E1] transition">Transaksi</a>

                {{-- 🔽 Profil dengan dropdown --}}
                <div class="relative">
                    {{-- Foto profil --}}
                    <button id="profileDropdownBtn" class="focus:outline-none">
                        <img src="{{ Auth::user()->profile_photo 
                            ? asset('storage/' . Auth::user()->profile_photo)
                            : asset('images/default.png') }}"
                            alt="Foto Profil"
                            class="w-10 h-10 rounded-full object-cover border-2 border-[#A6B1E1] hover:opacity-90 transition">
                    </button>

                    {{-- Dropdown --}}
                    <div id="profileDropdown" 
                         class="hidden absolute right-0 mt-2 w-40 bg-white text-gray-700 rounded-lg shadow-lg overflow-hidden border border-gray-200 z-50">
                        <a href="{{ route('profile.show') }}" 
                           class="block px-4 py-2 text-sm hover:bg-[#DCD6F7] hover:text-[#424874] transition">
                            Profil Saya
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-100 transition">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endauth

            @guest
            <div class="flex gap-4">
                <a href="{{ route('login') }}" class="hover:text-[#A6B1E1] transition">Login</a>
                <a href="{{ route('register') }}" class="hover:text-[#A6B1E1] transition">Register</a>
            </div>
            @endguest
        </div>
    </nav>

    {{-- 🌿 Konten utama --}}
    <main class="flex-grow container mx-auto px-4 py-6">
        @yield('content')
    </main>

    {{-- 🌸 Footer --}}
    <footer class="bg-[#DCD6F7] text-center py-3 mt-auto">
        <p class="text-sm text-[#424874]">
            &copy; {{ date('Y') }} Aplikasi Catatan Keuangan Pribadi. Semua Hak Dilindungi.
        </p>
    </footer>

    {{-- 🔔 Notifikasi sukses / error --}}
    @if(session('success'))
        <div id="alert-success"
             class="fixed bottom-5 right-5 bg-green-600 text-white px-4 py-3 rounded shadow">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div id="alert-error"
             class="fixed bottom-5 right-5 bg-red-600 text-white px-4 py-3 rounded shadow">
            {{ session('error') }}
        </div>
    @endif

    <script>
        // auto close alert
        setTimeout(() => {
            document.getElementById('alert-success')?.remove();
            document.getElementById('alert-error')?.remove();
        }, 3000);

        // handle dropdown
        const btn = document.getElementById('profileDropdownBtn');
        const menu = document.getElementById('profileDropdown');

        if (btn && menu) {
            btn.addEventListener('click', () => {
                menu.classList.toggle('hidden');
            });

            // Klik di luar dropdown => tutup
            window.addEventListener('click', function(e) {
                if (!btn.contains(e.target) && !menu.contains(e.target)) {
                    menu.classList.add('hidden');
                }
            });
        }
    </script>

</body>
</html>
