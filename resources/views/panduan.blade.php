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

@include('partials.navbar')

<!-- TITLE -->
<section class="px-6 md:px-10 py-10">
    <h1 class="text-3xl md:text-5xl font-bold text-[#2c3e50] mb-10">
        Panduan Sewa
    </h1>

    <!-- GRID -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- CARD -->
        <div class="bg-[#efefe9] p-6 rounded-xl border-l-4 border-green-900">
            <div class="bg-green-900 w-10 h-10 flex items-center justify-center rounded mb-4 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-6 h-6 text-white" 
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <p class="text-xs text-gray-500 font-semibold">LANGKAH 01</p>
            <h3 class="font-bold text-gray-800 mt-2 mb-2">
                Periksa Ketersediaan Peralatan
            </h3>
            <p class="text-sm text-gray-600">
                Cek daftar peralatan di website kami untuk memastikan ketersediaan pada tanggal yang diinginkan.
            </p>
        </div>

        <div class="bg-[#efefe9] p-6 rounded-xl border-l-4 border-blue-950">
             <div class="bg-blue-950 w-10 h-10 flex items-center justify-center rounded mb-4 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-6 h-6 text-white" 
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M5.121 17.804A9 9 0 1118.879 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
            </div>
            <p class="text-xs text-gray-500 font-semibold">LANGKAH 02</p>
            <h3 class="font-bold text-gray-800 mt-2 mb-2">
                Pastikan Anda Telah Terdaftar sebagai Anggota
            </h3>
            <p class="text-sm text-gray-600">
                Hanya anggota terdaftar yang dapat melakukan transaksi penyewaan secara online.
            </p>
        </div>

        <div class="bg-[#efefe9] p-6 rounded-xl border-l-4 border-green-900">
            <div class="bg-green-900 w-10 h-10 flex items-center justify-center rounded mb-4 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-6 h-6 text-white" 
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                </svg>
            </div>
            <p class="text-xs text-gray-500 font-semibold">LANGKAH 03</p>
            <h3 class="font-bold text-gray-800 mt-2 mb-2">
                Pilih Barang dan Lakukan Transaksi melalui Website
            </h3>
            <p class="text-sm text-gray-600">
                Pilih peralatan yang dibutuhkan, masukkan ke keranjang, dan selesaikan pembayaran.
            </p>
        </div>

        <div class="bg-[#efefe9] p-6 rounded-xl border-l-4 border-blue-950">
           <div class="bg-blue-950 w-10 h-10 flex items-center justify-center rounded mb-4 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-6 h-6 text-white" 
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M8 2v4M16 2v4M3 10h18M5 6h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2z" />
                </svg>
            </div>
            <p class="text-xs text-gray-500 font-semibold">LANGKAH 04</p>
            <h3 class="font-bold text-gray-800 mt-2 mb-2">
                Pengambilan Peralatan di Lokasi Store
            </h3>
            <p class="text-sm text-gray-600">
                Ambil barang Anda di store resmi PeakRent sesuai jadwal yang telah dikonfirmasi.
            </p>
        </div>

        <div class="bg-[#efefe9] p-6 rounded-xl border-l-4 border-green-900">
            <div class="bg-green-900 w-10 h-10 flex items-center justify-center rounded mb-4 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-6 h-6 text-white" 
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 19l6-8 4 5 5-7 3 10H3zM16 5h.01" />
                </svg>
            </div>
            <p class="text-xs text-gray-500 font-semibold">LANGKAH 05</p>
            <h3 class="font-bold text-gray-800 mt-2 mb-2">
                Gunakan Peralatan dengan Tanggung Jawab
            </h3>
            <p class="text-sm text-gray-600">
                Pastikan peralatan dijaga dengan baik selama masa penggunaan untuk kenyamanan bersama.
            </p>
        </div>

        <div class="bg-[#efefe9] p-6 rounded-xl border-l-4 border-blue-950">
            <div class="bg-blue-950 w-10 h-10 flex items-center justify-center rounded mb-4 text-white">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-6 h-6 text-white" 
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 14l-4-4m0 0l4-4m-4 4h11a4 4 0 010 8h-1" />
                </svg>
            </div>
            <p class="text-xs text-gray-500 font-semibold">LANGKAH 06</p>
            <h3 class="font-bold text-gray-800 mt-2 mb-2">
                Pengembalian Peralatan
            </h3>
            <p class="text-sm text-gray-600">
                Kembalikan peralatan tepat waktu ke store kami untuk pengecekan kondisi akhir.
            </p>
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

    document.querySelectorAll("#cartCount").forEach(el => {
        el.innerText = total;
    });
}

function bukaKeranjang() {
    window.location.href = "/keranjang";
}

// 🔥 otomatis jalan tiap halaman dibuka
document.addEventListener("DOMContentLoaded", updateCartCount);


</script>

</body>
</html>