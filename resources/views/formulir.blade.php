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


 @include('partials.navbar')

<div class="px-10 py-6">

    <!-- BACK -->
    <a href="/keranjang" class="text-gray-600 text-sm mb-4 block">← Kembali</a>

    <div class="flex gap-8">

        <!-- LEFT -->
        <div class="w-2/3">

            <!-- BIODATA -->
            <div class="mb-8">
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-7 h-7 rounded-full bg-green-800 text-white flex items-center justify-center text-sm">1</div>
                    <h2 class="text-lg font-semibold text-gray-800">Biodata Penyewa</h2>
                </div>

                <div class="bg-[#EDEFE7] p-6 rounded-xl">

                    <div class="mb-4">
                        <label class="text-xs font-semibold text-gray-600">NAMA LENGKAP</label>
                        <input type="text" placeholder="Masukkan nama sesuai KTP"
                        class="w-full mt-1 p-3 rounded bg-[#DCDDD5] outline-none">
                    </div>

                    <div class="mb-4">
                        <label class="text-xs font-semibold text-gray-600">EMAIL</label>
                        <input type="text" placeholder="Masukkan email"
                        class="w-full mt-1 p-3 rounded bg-[#DCDDD5] outline-none">
                    </div>

                    <div>
                        <label class="text-xs font-semibold text-gray-600">NOMOR WHATSAPP</label>
                        <div class="flex mt-1">
                            <span class="bg-[#DCDDD5] px-3 flex items-center rounded-l">+62</span>
                            <input type="text" placeholder="xxxxxxxx"
                            class="w-full p-3 bg-[#DCDDD5] rounded-r outline-none">
                        </div>
                    </div>

                </div>
            </div>

            <!-- METODE -->
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <div class="w-7 h-7 rounded-full bg-green-800 text-white flex items-center justify-center text-sm">2</div>
                    <h2 class="text-lg font-semibold text-gray-800">Metode Pembayaran</h2>
                </div>

                <div class="border-2 border-green-800 rounded-xl p-5 w-[300px]">
                    <div class="flex justify-between items-center">
                        <span class="text-sm font-semibold">QRIS</span>
                        <input type="radio" checked>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">
                        OVO, GoPay, ShopeePay, Dana, LinkAja
                    </p>
                </div>
            </div>

        </div>

        <!-- RIGHT -->
        <div class="w-1/3">

            <div class="bg-[#EDEFE7] p-6 rounded-xl shadow">

                <h3 class="font-semibold text-green-800 mb-4">Ringkasan Sewa</h3>

                <!-- ITEM -->
                <div class="flex gap-3 mb-3">
                    <img src="https://areioutdoorgear.co.id/wp-content/uploads/2025/07/areioutdoorgear_20250709_686dd89d2ff39.webp"
                    class="w-14 h-14 rounded object-cover">

                    <div class="text-xs">
                        <p class="font-semibold">Tenda Dome 4P</p>
                        <p class="text-gray-500">Eiger, 3.5 kg, Rip Nylon</p>
                        <p class="text-green-800 font-semibold">Rp 450.000 / unit / 3 hari</p>
                    </div>
                </div>

                <div class="flex gap-3 mb-4">
                    <img src="https://areioutdoorgear.co.id/wp-content/uploads/2023/06/WhatsApp-Image-2023-06-02-at-12.42.02.jpeg"
                    class="w-14 h-14 rounded object-cover">

                    <div class="text-xs">
                        <p class="font-semibold">Carrier 60L Pro-Series</p>
                        <p class="text-gray-500">The North Face, 60L, Waterproof</p>
                        <p class="text-green-800 font-semibold">Rp 255.000 / unit / 3 hari</p>
                    </div>
                </div>

                <!-- TANGGAL -->
                <div class="bg-[#213B56] text-white p-3 rounded-lg text-xs mb-4">
                    <p class="font-semibold">TANGGAL SEWA</p>
                    <p>12 Mar 2026 - 15 Mar 2026 (3 Hari)</p>
                </div>

                <!-- TOTAL -->
                <div class="text-sm mb-2 flex justify-between">
                    <span>Subtotal Sewa</span>
                    <span>Rp 705.000</span>
                </div>

                <div class="text-sm mb-2 flex justify-between">
                    <span>Biaya Layanan</span>
                    <span>Rp 5.000</span>
                </div>

                <div class="text-sm mb-4 flex justify-between">
                    <span>Biaya Deposit</span>
                    <span>Rp 100.000</span>
                </div>

                <hr class="mb-4">

                <div class="mb-4">
                    <p class="text-xs text-gray-500">TOTAL PEMBAYARAN</p>
                    <p class="text-2xl font-bold text-[#213B56]">Rp 810.000</p>
                </div>

                <button onclick="window.location.href='{{ route('pembayaran') }}'"
                    class="w-full bg-green-800 text-white py-3 rounded">
                        Bayar Sekarang
                </button>

            </div>

        </div>

    </div>

</div>

<!-- FOOTER -->
<footer class="bg-green-900 text-gray-200 px-10 pt-12 pb-6">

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

                <div class="flex items-center gap-3">
                    <span>halo@peakrent.com</span>
                </div>

                <div class="flex items-center gap-3">
                    <span>+62 21 5550 1234</span>
                </div>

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


</body>
</html>