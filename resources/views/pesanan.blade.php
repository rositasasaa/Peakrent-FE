<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pesanan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f4f4ef]">

    <!-- NAVBAR -->
    @include('partials.navbar')

    <!-- MAIN CONTENT -->
    <div class="px-10 py-8">

        <!-- TITLE -->
        <h1 class="text-4xl font-bold text-gray-800 mb-6">Riwayat Pesanan</h1>

        <!-- PESANAN 1 LIST -->
        <div class="space-y-6">
            <div class="flex justify-between p-4 bg-[#F3F4ED] rounded-lg shadow-md mb-4">
                <!-- Info Pesanan -->
                <div class="flex-1 flex items-center">
                    <!-- Gambar -->
                    <img src="https://img.lazcdn.com/g/p/d88566bf3c14379d779b6e3f8a3ea58d.png_720x720q80.png" alt="Gambar Produk" class="w-20 h-20 object-cover rounded mr-4">
                    <div>
                        <div class="flex items-center mb-2">
                            <!-- Kode Pesanan -->
                            <span class="font-bold text-lg text-gray-800 mr-3">#PR-001</span>
                            <!-- Status -->
                            <span class="bg-orange-200 text-orange-600 text-xs font-semibold py-1 px-3 rounded-full">BELUM DIBAYAR</span>
                        </div>
                        <!-- Nama Produk dan Tanggal -->
                        <p class="text-sm font-medium text-gray-600">Tenda Dome 4P + 1 barang lainnya</p>
                        <p class="text-xs text-gray-500">Transaksi dilakukan pada 11 Mar 2026</p>
                    </div>
                </div>

                <!-- Info Pembayaran -->
                <div class="flex items-center flex-col justify-between">
                    <!-- Label Total Pembayaran -->
                    <p class="text-sm text-gray-600">Total Pembayaran</p>
                    <!-- Total Pembayaran -->
                    <p class="text-lg font-semibold text-red-600">Rp 810.000</p>
                    <!-- Tombol Bayar -->
                    <button class="mt-2 bg-red-600 text-white text-sm font-semibold py-2 px-4 rounded-lg hover:bg-red-700 focus:outline-none">
                        Bayar
                    </button>
                </div>
            </div>

            <!-- PESANAN 2 LIST -->
            <div class="flex justify-between p-4 bg-[#F3F4ED] rounded-lg shadow-md mb-4">
                <!-- Info Pesanan -->
                <div class="flex-1 flex items-center">
                    <!-- Gambar -->
                    <img src="https://areioutdoorgear.co.id/wp-content/uploads/2025/08/WhatsApp-Image-2025-06-19-at-11.16.56-2.jpeg" alt="Gambar Produk" class="w-20 h-20 object-cover rounded mr-4">
                    <div>
                        <div class="flex items-center mb-2">
                            <!-- Kode Pesanan -->
                            <span class="font-bold text-lg text-gray-800 mr-3">#PR-002</span>
                            <!-- Status -->
                            <span class="bg-blue-100 text-blue-700 text-xs font-semibold py-1 px-3 rounded-full">MENUNGGU KONFIRMASI ADMIN</span>
                        </div>
                        <!-- Nama Produk dan Tanggal -->
                        <p class="text-sm font-medium text-gray-600">Carrier 60L Pro-Series + 3 barang lainnya</p>
                        <p class="text-xs text-gray-500">Transaksi dilakukan pada 30 Mar 2026</p>
                    </div>
                </div>

                <!-- Info Pembayaran -->
                <div class="flex items-center flex-col space-y-3">
                    <!-- Label Total Pembayaran -->
                    <p class="text-sm text-gray-600">Total Pembayaran</p>
                    <!-- Total Pembayaran -->
                    <p class="text-lg font-semibold text-red-600">Rp 1.510.000</p>
                </div>
            </div>

        </div>

    </div>

    <!-- FOOTER -->
    @include('partials.footer')

</body>
</html>