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

<body class="bg-[#f4f4ef] font-poppins">

<!-- CONTENT -->
<div class="px-10 py-8">

<!-- STATUS -->
<div id="statusBox" class="bg-[#f5e6d3] border-l-4 border-red-500 p-4 rounded mb-6 flex justify-between">
    <div>
        <p class="text-xs text-gray-500">STATUS PESANAN</p>
        <h2 id="statusText" class="text-red-600 font-bold">Belum Dibayar</h2>
    </div>
    <div class="bg-[#F9F9F9] px-4 py-2 rounded-lg text-sm font-medium text-gray-700 border">
    Nomor ID <span id="idText" class="text-red-500 font-semibold">#PR-001</span>
    </div>
</div>

<div class="flex gap-6">

<!-- LEFT -->
<div class="w-2/3 space-y-6">

<!-- BIODATA -->

<div class="bg-[#F3F4ED] p-6 rounded-xl shadow">
    <h3 class="font-semibold mb-4">Biodata Penyewa</h3>

    <div class="grid grid-cols-3 gap-4 text-sm">
        <div>
            <p class="text-gray-500">Nama</p>
            <p class="font-medium">Andi Wijaya</p>
        </div>
        <div>
            <p class="text-gray-500">WhatsApp</p>
            <p class="font-medium">+62 812-3456-7890</p>
        </div>
        <div>
            <p class="text-gray-500">Email</p>
            <p class="font-medium">andi@email.com</p>
        </div>
    </div>

    <div class="mt-4">
        <p class="text-gray-500 text-sm">Tanggal Sewa</p>
        <p class="font-medium">12 Mar 2026 - 15 Mar 2026 (3 Hari)</p>
    </div>
</div>

<!-- BARANG -->
<div class="bg-white p-6 rounded-xl shadow space-y-4">

    <h3 class="font-semibold">Rincian Barang</h3>

    <div class="flex gap-4">
        <img src="https://areioutdoorgear.co.id/wp-content/uploads/2025/07/areioutdoorgear_20250709_686dd89d2ff39.webp"
        class="w-20 h-20 object-cover rounded">

        <div class="flex-1">
            <p class="font-medium">Tenda Dome 4P</p>
            <p class="text-sm text-gray-500">1 unit / 3 hari</p>
        </div>

        <p class="font-semibold">Rp 450.000</p>
    </div>

    <div class="flex gap-4">
        <img src="https://areioutdoorgear.co.id/wp-content/uploads/2023/06/WhatsApp-Image-2023-06-02-at-12.42.02.jpeg"
        class="w-20 h-20 object-cover rounded">

        <div class="flex-1">
            <p class="font-medium">Carrier 60L</p>
            <p class="text-sm text-gray-500">1 unit / 3 hari</p>
        </div>

        <p class="font-semibold">Rp 255.000</p>
    </div>

</div>

</div>

<!-- RIGHT -->
<div class="w-1/3 bg-[#F3F4ED] p-6 rounded-xl shadow">

    <h3 class="font-semibold mb-4 text-center">Pembayaran QRIS</h3>

    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=PeakRent"
    class="mx-auto mb-4">

    <div class="text-sm space-y-2">
        <div class="flex justify-between">
            <span>Subtotal</span>
            <span>Rp 705.000</span>
        </div>
        <div class="flex justify-between">
            <span>Biaya Layanan</span>
            <span>Rp 5.000</span>
        </div>
        <div class="flex justify-between">
            <span>Deposit</span>
            <span>Rp 100.000</span>
        </div>
    </div>

    <hr class="my-4">

    <div class="flex justify-between font-bold text-lg mb-4">
        <span>Total</span>
        <span>Rp 810.000</span>
    </div>

    <button id="btnBayar" onclick="prosesBayar()"
    class="w-full bg-green-800 text-white py-3 rounded-lg">
        Bayar Sekarang
</button>
   <button
onclick="window.location.href='/pesanan'"
class="w-full border border-green-800 text-green-800 py-3 rounded-lg mt-2">
    Lihat Riwayat Pesanan
</button>
</div>

</div>
</div>

<!-- POPUP BERHASIL -->
<div id="modalBerhasil" class="fixed inset-0 bg-black/50 hidden items-center justify-center">

    <div class="bg-white p-6 rounded-xl text-center w-[400px]">

        <div class="text-green-600 text-4xl mb-2">✔</div>
        <h2 class="font-bold text-lg">Pembayaran Berhasil!</h2>
        <p class="text-sm text-gray-500 mb-4">Pembayaran berhasil diproses</p>

        <button class="bg-green-800 text-white px-4 py-2 rounded w-full mb-2">
            Lihat Riwayat
        </button>

        <button onclick="tutupModal()" class="text-sm text-gray-500">
            Tutup
        </button>

    </div>
</div>

<!-- POPUP GAGAL -->
<div id="modalGagal" class="fixed inset-0 bg-black/50 hidden items-center justify-center">

    <div class="bg-white p-6 rounded-xl text-center w-[400px]">

        <div class="text-red-500 text-4xl mb-2">❗</div>
        <h2 class="font-bold text-lg">Pembayaran Gagal!</h2>
        <p class="text-sm text-gray-500 mb-4">Silakan coba lagi</p>

        <button class="bg-red-500 text-white px-4 py-2 rounded w-full mb-2">
            Coba Lagi
        </button>

        <button onclick="tutupModal()" class="text-sm text-gray-500">
            Tutup
        </button>

    </div>
</div>

<script>

function toggleProfileMenu() {
    const menu = document.getElementById("profileMenu");
    if (menu) menu.classList.toggle("hidden");
}

document.addEventListener("click", function(e) {
    const menu = document.getElementById("profileMenu");

    if (menu && !e.target.closest("#profileMenu") && !e.target.closest("button")) {
        menu.classList.add("hidden");
    }
});


function prosesBayar() {

    // simulasi sukses (nanti backend yg ganti)
    let berhasil = true;

    if (berhasil) {

        // popup berhasil
        document.getElementById("modalBerhasil").classList.remove("hidden");
        document.getElementById("modalBerhasil").classList.add("flex");

    } else {

        // popup gagal
        document.getElementById("modalGagal").classList.remove("hidden");
        document.getElementById("modalGagal").classList.add("flex");

    }
}

function tutupModal() {
    document.getElementById("modalBerhasil").classList.add("hidden");
    document.getElementById("modalGagal").classList.add("hidden");
}
</script>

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

<script>
function prosesBayar() {

    // ambil elemen
    let box = document.getElementById("statusBox");
    let text = document.getElementById("statusText");
    let id = document.getElementById("idText");
    let btn = document.getElementById("btnBayar");

    // ubah warna status
    box.classList.remove("bg-[#f5e6d3]", "border-red-500");
    box.classList.add("bg-[#DCEBFF]", "border-[#213B56]");

    // ubah teks
    text.innerText = "Menunggu Konfirmasi Admin";
    text.classList.remove("text-red-600");
    text.classList.add("text-[#213B56]");

    // ubah warna ID
    id.classList.remove("text-red-500");
    id.classList.add("text-[#213B56]");

    // ubah tombol
    btn.innerText = "Simpan Kode QR";

    btn.onclick = function() {
        alert("QR berhasil disimpan");
    };
}

// Fungsi untuk mengubah status menjadi "Sudah Dikonfirmasi"
function updateStatusKonfirmasi() {
    // Mengubah status di frontend
    document.getElementById("statusText").innerText = "Sudah Dikonfirmasi";
    document.getElementById("statusText").classList.remove("text-red-600");
    document.getElementById("statusText").classList.add("text-green-600");
}

// Fungsi ini dapat dipanggil setelah admin mengklik tombol konfirmasi
</script>

</body>
</html>