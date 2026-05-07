<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - PeakRent</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f4f4ef] font-[Poppins] text-gray-800">

<!-- NAVBAR ADMIN -->
<nav class="flex items-center justify-between px-6 md:px-10 py-4 bg-white border-b">

    <div class="text-green-700 font-bold text-lg">PeakRent</div>

        <div class="hidden md:flex items-center gap-10 text-sm font-medium text-gray-600">
            <a href="/admin/dashboard" class="hover:text-green-800">
                Dashboard
            </a>

            <a href="/admin/produk" class="text-green-800 border-b-2 border-green-800 pb-1">
                Produk
            </a>

            <a href="/admin/pesanan" class="hover:text-green-800">
                Pesanan
            </a>
        </div>

        <a href="/admin/login" class="flex items-center gap-2 text-sm text-gray-600">
            <span>admin</span>
            <svg xmlns="http://www.w3.org/2000/svg" 
                class="w-4 h-4" 
                fill="none" 
                viewBox="0 0 24 24" 
                stroke="currentColor">
                <path stroke-linecap="round" 
                    stroke-linejoin="round" 
                    stroke-width="2"
                    d="M5.121 17.804A9 9 0 1118.879 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
        </a>

    </div>
</nav>

<!-- CONTENT -->
<main class="px-10 py-8">

    <!-- BACK -->
    <a href="/admin/produk" class="text-sm text-gray-600 hover:text-green-800 flex items-center gap-2 mb-6">
        <span>←</span>
        <span>Kembali</span>
    </a>

    <!-- TITLE -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-[#213B56]">
            Tambah Produk Baru
        </h1>
        <p class="text-sm text-gray-600 mt-2">
            Lengkapi informasi produk baru dengan mudah dan cepat.
        </p>
    </div>

    <form action="/admin/produk/tambah" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8">

            <!-- LEFT UPLOAD -->
            <div class="lg:col-span-2">

                <label for="gambar" 
                    class="h-[360px] border-2 border-dashed border-gray-300 rounded-lg flex flex-col items-center justify-center text-center cursor-pointer hover:border-green-800 transition">
                    
                    <svg xmlns="http://www.w3.org/2000/svg" 
                        class="w-8 h-8 text-blue-200 mb-3" 
                        fill="none" 
                        viewBox="0 0 24 24" 
                        stroke="currentColor">
                        <path stroke-linecap="round" 
                            stroke-linejoin="round" 
                            stroke-width="2" 
                            d="M3 16.5V19a2 2 0 002 2h14a2 2 0 002-2v-2.5M16 8l-4-4m0 0L8 8m4-4v12" />
                    </svg>

                    <p class="text-sm text-[#213B56] font-medium">
                        Drop foto produk di sini
                    </p>
                    <p class="text-xs text-gray-400 mt-1">
                        PNG, JPG maks. 10 MB
                    </p>

                    <input type="file" id="gambar" name="gambar" class="hidden">
                </label>

                <label for="gambar"
                    class="mt-6 bg-[#213B56] text-white py-3 rounded-lg text-sm font-semibold flex items-center justify-center gap-2 cursor-pointer hover:bg-[#162b40] transition">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                        class="w-4 h-4" 
                        fill="none" 
                        viewBox="0 0 24 24" 
                        stroke="currentColor">
                        <path stroke-linecap="round" 
                            stroke-linejoin="round" 
                            stroke-width="2" 
                            d="M3 16.5V19a2 2 0 002 2h14a2 2 0 002-2v-2.5M16 8l-4-4m0 0L8 8m4-4v12" />
                    </svg>
                    Upload Gambar
                </label>

            </div>

            <!-- RIGHT FORM -->
            <div class="lg:col-span-3 bg-[#f8f8f3] rounded-xl p-6">

                <!-- INFORMASI UMUM -->
                <div class="mb-8">
                    <div class="flex items-center gap-2 text-green-800 font-bold text-sm mb-3">
                        <span>ⓘ</span>
                        <h2>INFORMASI UMUM</h2>
                    </div>

                    <div class="border-t border-gray-300 pt-5">
                        <label class="text-xs font-bold text-gray-700 tracking-wide">
                            NAMA PRODUK
                        </label>
                        <input type="text" name="nama_produk"
                            placeholder="Masukkan nama produk"
                            class="w-full mt-2 mb-5 p-3 rounded bg-[#e3e4dc] outline-none text-sm">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="text-xs font-bold text-gray-700 tracking-wide">
                                    KATEGORI
                                </label>
                                <select name="kategori"
                                    class="w-full mt-2 p-3 rounded bg-[#e3e4dc] outline-none text-sm text-gray-500">
                                    <option value="">Pilih kategori</option>
                                    <option value="tenda">Tenda & Camping</option>
                                    <option value="tas">Tas & Carrier</option>
                                    <option value="pakaian">Pakaian Gunung</option>
                                    <option value="aksesoris">Aksesoris & Gear</option>
                                </select>
                            </div>

                            <div>
                                <label class="text-xs font-bold text-gray-700 tracking-wide">
                                    HARGA (PER HARI)
                                </label>
                                <input type="text" name="harga"
                                    placeholder="Contoh: Rp 20.000"
                                    class="w-full mt-2 p-3 rounded bg-[#e3e4dc] outline-none text-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- DESKRIPSI PRODUK -->
                <div class="mb-8">
                    <div class="flex items-center gap-2 text-green-800 font-bold text-sm mb-3">
                        <span>▤</span>
                        <h2>DESKRIPSI PRODUK</h2>
                    </div>

                    <div class="border-t border-gray-300 pt-5">
                        <textarea name="deskripsi"
                            placeholder="Isi deskripsi produk..."
                            class="w-full h-28 p-3 rounded bg-[#e3e4dc] outline-none text-sm resize-none"></textarea>
                    </div>
                </div>

                <!-- DETAIL SPESIFIKASI -->
                <div class="mb-8">
                    <div class="flex items-center gap-2 text-green-800 font-bold text-sm mb-3">
                        <span>☷</span>
                        <h2>DETAIL SPESIFIKASI</h2>
                    </div>

                    <div class="border-t border-gray-300 pt-5">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="text-xs font-bold text-gray-700 tracking-wide">
                                    BRAND
                                </label>
                                <input type="text" name="brand"
                                    placeholder="Contoh: Eiger"
                                    class="w-full mt-2 p-3 rounded bg-[#e3e4dc] outline-none text-sm">
                            </div>

                            <div>
                                <label class="text-xs font-bold text-gray-700 tracking-wide">
                                    BERAT (KG)
                                </label>
                                <input type="text" name="berat"
                                    placeholder="Contoh: 3.5"
                                    class="w-full mt-2 p-3 rounded bg-[#e3e4dc] outline-none text-sm">
                            </div>

                            <div>
                                <label class="text-xs font-bold text-gray-700 tracking-wide">
                                    MATERIAL
                                </label>
                                <input type="text" name="material"
                                    placeholder="Contoh: Rip Nylon"
                                    class="w-full mt-2 p-3 rounded bg-[#e3e4dc] outline-none text-sm">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KELOLA STOK -->
                <div>
                    <div class="flex items-center gap-2 text-green-800 font-bold text-sm mb-3">
                        <span>↔</span>
                        <h2>KELOLA STOK</h2>
                    </div>

                    <div class="border-t border-gray-300 pt-5">
                        <div class="bg-[#e3e4dc] rounded-lg p-4 flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-bold text-green-800">
                                    Stok Tersedia
                                </h3>
                                <p class="text-xs text-gray-500">
                                    Update jumlah stok di gudang.
                                </p>
                            </div>

                            <div class="flex items-center bg-white rounded-lg overflow-hidden border">
                                <button type="button" onclick="kurangStok()" class="px-3 py-2 text-gray-600">
                                    −
                                </button>

                                <input type="number" id="stok" name="stok" value="0" min="0"
                                    class="w-12 text-center outline-none text-sm">

                                <button type="button" onclick="tambahStok()" class="px-3 py-2 text-gray-600">
                                    +
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- BUTTON -->
        <div class="flex justify-end gap-4 mt-10">
            <a href="/admin/produk"
                class="px-8 py-3 rounded-lg border border-green-800 text-green-800 font-semibold text-sm hover:bg-green-50">
                Batal
            </a>

            <button type="submit"
                class="px-8 py-3 rounded-lg bg-green-800 text-white font-semibold text-sm hover:bg-green-900">
                Tambah
            </button>
        </div>

    </form>

</main>

<!-- FOOTER -->
<footer class="bg-green-900 text-gray-200 px-10 pt-12 pb-6 mt-8">

    <div class="max-w-7xl mx-auto grid md:grid-cols-3 gap-10">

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
                <span class="block">halo@peakrent.com</span>
                <span class="block">+62 21 5550 1234</span>
            </div>
        </div>

    </div>

    <div class="border-t border-green-700 mt-10 pt-4 flex justify-between text-xs text-gray-300">
        <span>© 2026 PeakRent Editorial. The Modern Explorer.</span>
        <div class="flex gap-6">
            <span>Kebijakan Privasi</span>
            <span>Syarat & Ketentuan</span>
        </div>
    </div>
</footer>

<script>
    function tambahStok() {
        let input = document.getElementById('stok');
        input.value = parseInt(input.value) + 1;
    }

    function kurangStok() {
        let input = document.getElementById('stok');

        if (parseInt(input.value) > 0) {
            input.value = parseInt(input.value) - 1;
        }
    }
</script>

</body>
</html>