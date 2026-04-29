<!DOCTYPE html>
<html lang="en">
<head>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<meta charset="UTF-8">
<title>Panduan Sewa - PeakRent</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f4f4ef] font-[Poppins]">

<!-- NAVBAR -->
@include('partials.navbar')


<!-- CONTENT KOSONG -->
<div class="flex flex-col items-center justify-center text-center py-20">

    <!-- CARD IMAGE -->
    <div class="bg-white p-10 rounded-3xl shadow-md mb-8 flex items-center justify-center">
    <svg xmlns="http://www.w3.org/2000/svg" 
    class="w-32 h-32 text-gray-400" 
    fill="none" viewBox="0 0 24 24" stroke="currentColor">

    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
    d="M20 13V7a2 2 0 00-1-1.732l-6-3.5a2 2 0 00-2 0l-6 3.5A2 2 0 004 7v6a2 2 0 001 1.732l6 3.5a2 2 0 002 0l6-3.5A2 2 0 0020 13z"/>

    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
    d="M4 7l8 5 8-5"/>

    </svg>
</div>

    <!-- TEXT -->
    <h2 class="text-3xl font-bold text-gray-800 mb-3">
        Yah, pesananmu masih kosong nih
    </h2>

    <p class="text-gray-500 max-w-md mb-6">
        Sepertinya kamu belum melakukan penyewaan alat.
        Ayo mulai petualangan pertamamu bersama PeakRent!
    </p>

    <!-- BUTTON -->
    <a href="/produk"
    class="bg-green-800 hover:bg-green-900 text-white px-6 py-3 rounded-lg">
        Lihat Produk
    </a>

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