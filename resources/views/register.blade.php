<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <meta charset="UTF-8">
    <title>PeakRent</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- TANPA FILE CSS, pakai Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#f4f4ef] font-[Poppins]">

<nav class="flex items-center justify-between px-8 py-4 bg-white border-b">

    <!-- LOGO -->
    <div class="text-green-700 font-bold text-lg">
        PeakRent
    </div>

    <!-- MENU -->
  <ul class="flex gap-8 text-gray-600 font-medium">

    <li>
        <a href="/" 
        class="{{ request()->is('/') 
            ? 'text-green-700 border-b-2 border-green-700 pb-1' 
            : 'hover:text-green-700' }}">
            Beranda
        </a>
    </li>

    <li>
        <a href="/produk" 
        class="{{ request()->is('produk*') 
            ? 'text-green-700 border-b-2 border-green-700 pb-1' 
            : 'hover:text-green-700' }}">
            Produk
        </a>
    </li>

     <li>
        <a href="/panduan" 
        class="{{ request()->is('panduan') 
            ? 'text-green-700 border-b-2 border-green-700 pb-1' 
            : 'hover:text-green-700' }}">
            Panduan Sewa
        </a>
    </li>

       @auth
    <li><a href="/pesanan" 
        class="{{ request()->is('pesanan') 
        ? 'text-green-700 border-b-2 border-green-700 pb-1' 
        : 'hover:text-green-700' }}">
        Pesanan
    </a></li>
    @endauth

</ul>

    <!-- ICON -->
    <div class="flex items-center gap-4 text-gray-600">
        
        <!-- CART -->
        <div class="relative">
            <a href="/keranjang">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-5 h-5 cursor-pointer hover:text-green-700" 
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4h14m-6 0a2 2 0 11-4 0m4 0a2 2 0 104 0" />
                </svg>
            </a>

            <span id="cartCount" 
            class="absolute -top-2 -right-2 bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">
            0
            </span>
        </div>

        <!-- USER -->
        @auth

        <div class="flex items-center gap-3 relative group">

            <span class="text-sm text-gray-700">
                {{ Auth::user()->name }}
            </span>

            <svg xmlns="http://www.w3.org/2000/svg"
            class="w-5 h-5 cursor-pointer"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor">

            <path stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M5.121 17.804A9 9 0 1118.879 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>

            </svg>


        <!-- DROPDOWN -->
            <div class="hidden group-hover:block absolute top-10 right-0
            w-48 bg-white rounded-2xl shadow-xl p-3 border z-50">

        <!-- PROFILE -->
        <div class="flex items-center gap-3 pb-3">

            <div class="w-8 h-8 rounded-full bg-gray-100
            flex items-center justify-center text-gray-600">
                👤
            </div>

            <div class="leading-tight">
                <p class="font-semibold text-[13px] text-gray-800">
                    {{ Auth::user()->name }}
                </p>

                <p class="text-[11px] text-gray-500">
                    {{ Auth::user()->email }}
                </p>
            </div>

        </div>

        <hr class="mb-2">

        <!-- RIWAYAT -->
        <a href="/pesanan"
        class="flex items-center gap-2 text-sm text-gray-700 py-2 mb-3">

            ↺
            Riwayat Pesanan

        </a>

        <!-- BUTTON -->
        <form method="POST" action="/logout">
            @csrf

            <button class="w-full bg-green-800
            hover:bg-green-900
            text-white
            py-2
            rounded-lg
            text-sm
            font-medium"> Keluar </button>
        </form>
        </div>
    </div>

        @else

        <div onclick="window.location.href='/login'">
        <svg xmlns="http://www.w3.org/2000/svg"
        class="w-5 h-5 cursor-pointer hover:text-green-700"
        fill="none"
        viewBox="0 0 24 24"
        stroke="currentColor">

        <path stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        d="M5.121 17.804A9 9 0 1118.879 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>

        </svg>
        </div>

        @endauth
    </div>
</nav>

<!-- CONTENT -->
<div class="flex justify-center px-6 py-16">

    <div class="bg-white rounded-2xl shadow-lg flex w-full max-w-5xl h-[550px] overflow-hidden">

        <!-- LEFT IMAGE -->
        <div class="w-1/2 relative hidden md:block">
            <img src="https://admin.gearberg.com/assets/img/blog/01.-GUNUNG-MERBABU-scaled_1733111190.jpg"
                class="w-full h-full object-cover">

            <div class="absolute bottom-6 left-6 text-white">
                <h2 class="text-2xl font-bold">Mulai Petualanganmu Bersama Kami!</h2>
                <p class="text-sm mt-2">
                    Bergabunglah dengan PeakRent yang menghargai kualitas dan kenyamanan dalam setiap langkah perjalanan.
                </p>
            </div>
        </div>

@if ($errors->any())
    <div class="bg-red-100 text-red-700 p-3 rounded mb-3 text-sm">
        <ul>
            @foreach ($errors->all() as $error)
                <li>• {{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        <!-- FORM -->
        <div class="w-full md:w-1/2 p-8 flex flex-col justify-center ">

            <h2 class="text-2xl font-bold text-green-800 mb-2">
                Daftar Akun Baru
            </h2>

            <p class="text-sm text-gray-500 mb-4">
                Lengkapi data dirimu untuk mulai menyewa perlengkapan terbaik.
            </p>

    <form method="POST" action="/register" class="space-y-3">
    @csrf

    <!-- Nama -->
    <div>
        <label class="text-xs font-semibold text-gray-600 block mb-1 tracking-wide"> NAMA LENGKAP </label>
        <input type="text" name="name" id="nama"
            class="w-full p-2.5 rounded bg-[#E2E3DC]"
            placeholder="Masukkan nama sesuai KTP" required>
    </div>

    <!-- Email -->
    <div>
        <label class="text-xs font-semibold text-gray-600 block mb-1 tracking-wide">EMAIL</label>
        <input type="email" name="email" id = "email"
            class="w-full p-2.5 rounded bg-[#E2E3DC]"
            placeholder="Masukkan email" required>
    </div>

    <!-- WA -->
    <div>
        <label class="text-xs font-semibold text-gray-600 block mb-1 tracking-wide">NOMOR WHATSAPP</label>
        <div class="flex">
            <span class="bg-gray-200 px-3 py-2.5 rounded-l">+62</span>
            <input type="text" name="phone" id="no_telp"
                class="w-full p-2.5 rounded-r bg-[#E2E3DC]"
                placeholder="xxxxxxxx" required>
        </div>
    </div>

    <!-- Password -->
    <div class="flex gap-2">
        <div class="w-1/2">
            <label class="text-xs font-semibold text-gray-600 block mb-1 tracking-wide">PASSWORD</label>
            <input type="password" name="password" id="password" required
                class="w-full p-2.5 rounded bg-[#E2E3DC]">
        </div>

        <div class="w-1/2">
            <label class="text-xs font-semibold text-gray-600 block mb-1 tracking-wide">KONFIRMASI</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required
                class="w-full p-2.5 rounded bg-[#E2E3DC]">
        </div>
    </div>

    <!-- Button -->
    <button class="w-full bg-green-800 text-white py-2.5 rounded mt-2">
        Daftar
    </button>

    <p class="text-sm text-center mt-2">
        Sudah punya akun?
        <a href="/login" class="text-green-700 font-semibold">Masuk</a>
    </p>
</form>

        </div>
    </div>

</div>

<!-- FOOTER -->
<footer class="bg-green-900 text-gray-200 px-10 pt-12 pb-6">

    <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-8">

        <div>
            <h3 class="text-white font-bold mb-3">PeakRent</h3>
            <p class="text-sm text-gray-300 leading-relaxed max-w-xs">
                Dengan perlengkapan terbaik dan layanan terpercaya, PeakRent menjadi pilihan tepat bagi para pendaki yang mengutamakan kenyamanan dan keamanan.
            </p>
        </div>

        <div>
            <h3 class="text-white font-semibold mb-3">KATEGORI</h3>
            <ul class="space-y-2 text-sm text-gray-300">
                <li>Tenda & Camping</li>
                <li>Tas & Carrier</li>
                <li>Pakaian Gunung</li>
                <li>Aksesoris & Gear</li>
            </ul>
        </div>

        <div>
            <h3 class="text-white font-semibold mb-3">KONTAK</h3>
            <div class="space-y-3 text-sm text-gray-300">
                <span>halo@peakrent.com</span><br>
                <span>+62 21 5550 1234</span>
            </div>
        </div>

    </div>

</footer>

</body>
</html>