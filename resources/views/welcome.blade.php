<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<title>Panduan Sewa - PeakRent</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f4f4ef] font-[Poppins]">

<!-- NAVBAR -->
@include('partials.navbar')

<!-- HERO -->
<section class="relative h-[500px] bg-cover bg-center"
    style="background-image: url('https://images.unsplash.com/photo-1501785888041-af3ef285b470');">

    <div class="absolute inset-0 bg-black/40"></div>

    <div class="relative z-10 flex flex-col justify-center h-full px-10 text-green-900">
        <span class="bg-white px-3 py-1 w-max rounded text-sm font-bold">SEWA ALAT PENDAKIAN</span>
        <h1 class="text-5xl font-bold mt-4 text-white">PeakRent</h1>
          <p class="mt-3 max-w-lg text-gray-200">
            Fokus pada perjalanan dan pengalaman, biarkan kami yang menyediakan perlengkapan terbaik untuk setiap langkah pendakian.
        </p>
        <button 
            style="background: linear-gradient(90deg, rgba(20, 75, 120, 1) 0%, rgba(7, 82, 52, 1) 49%, rgba(7, 94, 68, 1) 61%, rgba(29, 97, 25, 1) 81%, rgba(17, 97, 10, 1) 89%, rgba(7, 66, 5, 1) 100%);"
            class="mt-6 text-white px-10 py-3 rounded-xl font-bold w-max shadow-lg hover:brightness-110 transition-all">
            Sewa Sekarang
        </button>
    </div>
</section>

<!-- BRAND -->
<section class="bg-[#f4f4ef] py-10 px-10">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        
        <!-- LEFT TEXT -->
        <div>
            <h3 class="text-green-800 font-bold tracking-wide">
                PILIHAN BRAND
            </h3>
            <p class="text-gray-500 text-sm mt-2 max-w-xs">
                Kami hanya menyediakan perlengkapan dari produsen outdoor ternama di dunia.
            </p>
        </div>

        <!-- BRAND LIST -->
        <div class="flex gap-10 text-gray-500 font-semibold">
            <span>THE NORTH FACE</span>
            <span>MAMMUT</span>
            <span>OSPREY</span>
            <span>ARC'TERYX</span>
        </div>

    </div>
</section>

<!-- WHY SECTION -->
<section class="bg-[#f4f4ef] py-16 px-10 text-center">

    <!-- TITLE -->
    <h2 class="text-3xl font-bold text-gray-800">
        Kenapa Harus PeakRent?
    </h2>

    <!-- LINE -->
    <div class="w-12 h-1 bg-green-700 mx-auto mt-3 mb-12 rounded"></div>

    <!-- CARDS -->
    <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-8">

        <!-- CARD 1 -->
        <div class="bg-white p-8 rounded-xl shadow-sm text-left">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mb-4">
                
                <!-- ICON -->
                <svg xmlns="http://www.w3.org/2000/svg" 
                     class="w-5 h-5 text-green-700" 
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12l2 2 4-4m5-2a9 9 0 11-6.219-8.56" />
                </svg>
            </div>

            <h3 class="font-semibold text-gray-800 mb-2">
                Lengkap & Berkualitas
            </h3>
            <p class="text-gray-500 text-sm">
                Dari tenda, carrier, sleeping bag, hingga alat masak - semua tersedia dengan kualitas terbaik.
            </p>
        </div>

        <!-- CARD 2 -->
        <div class="bg-white p-8 rounded-xl shadow-sm text-left">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mb-4">
                
                <!-- ICON -->
                <svg xmlns="http://www.w3.org/2000/svg" 
                     class="w-5 h-5 text-green-700" 
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8c-1.333 0-4 .667-4 2v4c0 1.333 2.667 2 4 2s4-.667 4-2v-4c0-1.333-2.667-2-4-2z" />
                </svg>
            </div>

            <h3 class="font-semibold text-gray-800 mb-2">
                Harga Terjangkau
            </h3>
            <p class="text-gray-500 text-sm">
                Nikmati pengalaman mendaki tanpa harus beli mahal. Harga jelas, tanpa biaya tersembunyi.
            </p>
        </div>

        <!-- CARD 3 -->
        <div class="bg-white p-8 rounded-xl shadow-sm text-left">
            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center mb-4">
                
                <!-- ICON -->
                <svg xmlns="http://www.w3.org/2000/svg" 
                     class="w-5 h-5 text-green-700" 
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 13l4 4L19 7" />
                </svg>
            </div>

            <h3 class="font-semibold text-gray-800 mb-2">
                Praktis & Siap Pakai
            </h3>
            <p class="text-gray-500 text-sm">
                Semua perlengkapan sudah dicek dan dibersihkan, jadi kamu tinggal pakai tanpa ribet.
            </p>
        </div>

    </div>

</section>

    <!-- KUNJUNGI KAMI -->
    <section class="relative py-16 px-10 bg-[#0f2a3a] overflow-hidden">
        
        <div class="absolute inset-0 opacity-20"
        style="background-image: url('https://www.transparenttextures.com/patterns/topography.png');"></div>

        <!-- BACKGROUND PATTERN (optional, biar mirip map) -->
        <div class="absolute inset-0 opacity-20 bg-[url('https://www.transparenttextures.com/patterns/circuit-board.png')]"></div>

        <div class="relative max-w-6xl mx-auto">
            <div class="bg-white/10 backdrop-blur-md rounded-2xl p-10 text-white shadow-lg">

                <h2 class="text-3xl font-bold mb-4">Kunjungi Kami</h2>

                <p class="text-gray-200 max-w-xl mb-6">
                    Ingin mencoba perlengkapan secara langsung atau konsultasi jalur pendakian? Tim ahli siap menyambutmu di store resmi kami.
                </p>

                <!-- INFO -->
                <div class="space-y-3 text-sm text-gray-200">

                    <div class="flex items-center gap-3">
                        <!-- ICON LOKASI -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z" />
                        </svg>
                        <span>Jl. Rimba No. 42, Jakarta Selatan</span>
                    </div>

                    <div class="flex items-center gap-3">
                        <!-- ICON JAM -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Buka Setiap Hari: 08:00 - 20:00 WIB</span>
                    </div>

                </div>
            </div>
        </div>
    </section>

<!-- FOOTER -->
<footer class="bg-green-900 text-gray-200 px-10 pt-12 pb-6">

    <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-10">

        <!-- LEFT -->
        <div>
            <h3 class="text-white font-bold mb-3">PeakRent</h3>
            <p class="text-sm text-gray-300 leading-relaxed max-w-xs">
                Dengan perlengkapan terbaik dan layanan terpercaya, PeakRent menjadi pilihan tepat bagi para pendaki yang mengutamakan kenyamanan dan keamanan.
            </p>
        </div>

        <!-- MIDDLE -->
        <div>
            <h3 class="text-white font-semibold mb-3">KATEGORI</h3>
            <ul class="space-y-2 text-sm text-gray-300">
                <li>Tenda & Camping</li>
                <li>Tas & Carrier</li>
                <li>Pakaian Gunung</li>
                <li>Aksesoris & Gear</li>
            </ul>
        </div>

        <!-- RIGHT -->
        <div>
            <h3 class="text-white font-semibold mb-3">KONTAK</h3>
            <div class="space-y-3 text-sm text-gray-300">

                <div class="flex items-center gap-3">
                    <!-- EMAIL -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 12H8m8 0l-8 0m8 0l-8 0m8 0l-8 0M4 6h16M4 6l8 7 8-7" />
                    </svg>
                    <span>halo@peakrent.com</span>
                </div>

                <div class="flex items-center gap-3">
                    <!-- PHONE -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 005 5l1-2 5 2v2a2 2 0 01-2 2h-1C9.716 20 4 14.284 4 7V6z" />
                    </svg>
                    <span>+62 21 5550 1234</span>
                </div>

            </div>
        </div>

    </div>

    <!-- LINE -->
    <div class="border-t border-green-700 mt-10 pt-4 flex justify-between text-xs text-gray-300">
        <span>© 2026 PeakRent Editorial. The Modern Explorer.</span>
        <div class="flex gap-6">
            <span>Kebijakan Privasi</span>
            <span>Syarat & Ketentuan</span>
        </div>
    </div>

</footer>

<script>
function updateCartCount() {
    let keranjang = JSON.parse(localStorage.getItem("keranjang")) || [];

    let total = 0;
    keranjang.forEach(item => {
        total += item.jumlah;
    });

    let badge = document.getElementById("cartCount");

    badge.innerText = total;

    if (total === 0) {
        badge.style.display = "none";
    } else {
        badge.style.display = "inline-block";
    }
}

function updateCartCount() {
    let keranjang = JSON.parse(localStorage.getItem("keranjang")) || [];

    let total = 0;
    keranjang.forEach(item => {
        total += item.jumlah;
    });

    let badge = document.getElementById("cartCount");

    if(total > 0){
    badge.innerText = total;
    badge.style.display = "inline-block";
}else{
    badge.style.display = "none";
}

function bukaKeranjang() {
    window.location.href = "/keranjang";
}

// 🔥 otomatis jalan tiap halaman dibuka
document.addEventListener("DOMContentLoaded", updateCartCount);

</script>

</body>
</html>