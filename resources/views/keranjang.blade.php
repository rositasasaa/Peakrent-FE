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
<div class="px-10 py-8">
    <h1 class="text-4xl font-bold text-gray-800">Keranjang Sewa</h1>
</div>

<!-- EMPTY STATE -->
<div id="emptyCart" class="hidden text-center py-20">

    <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png"
        class="w-40 mx-auto mb-6">

    <h2 class="text-2xl font-bold text-gray-800 mb-2">
        Yah, keranjangmu masih kosong nih
    </h2>

    <p class="text-gray-500">
        Yuk pilih dulu produk yang kamu butuhkan
    </p>

</div>

<div id="cartSection">
<!-- FILTER -->
<div class="px-10 mb-6">
    <div class="bg-white p-4 rounded-xl shadow flex gap-4 items-end">

        <!-- Tanggal Ambil -->
        <div class="flex flex-col w-1/3">
            <label class="text-sm text-gray-600 mb-1">TANGGAL AMBIL</label>
            <input type="date" class="border p-2 rounded bg-[#E2E3DC]">
        </div>

       <div class="flex flex-col w-1/3">
        <label class="text-sm text-gray-600 mb-1">DURASI</label>

        <div class="flex items-center gap-40 border rounded px-3 py-2 bg-[#E2E3DC]">
            <button type="button" onclick="kurangDurasi()">-</button>
            <input 
                id="durasi"
                type="number"
                value="3"
                min="1"
                class="w-12 text-center outline-none bg-[#E2E3DC]">
            <button type="button" onclick="tambahDurasi()">+</button>
        </div>
      </div>

        <!-- Tanggal Kembali -->
        <div class="flex flex-col w-1/3">
            <label class="text-sm text-gray-600 mb-1">TANGGAL KEMBALI</label>
            <input type="date" class="border p-2 rounded bg-[#E2E3DC]">
        </div>
    </div>
</div>
</div>
</div>

<!-- MAIN -->
<div id="mainCart" class="px-10 flex gap-6 mb-16">

<!-- LIST -->
<div class="w-2/3 space-y-4" id="cartItems"></div>

<!-- SUMMARY -->
<div class="w-1/3 bg-[#EDEFE7] p-6 rounded-xl shadow">

    <h3 class="font-semibold mb-4">Ringkasan Sewa</h3>

    <div class="flex justify-between text-sm mb-2">
        <span>Subtotal</span>
        <span id="subtotal">Rp 0</span>
    </div>

    <div class="flex justify-between text-sm mb-2">
        <span>Biaya Layanan</span>
        <span>Rp 5.000</span>
    </div>

    <div class="flex justify-between text-sm mb-4">
        <span>Deposit</span>
        <span>Rp 100.000</span>
    </div>

    <hr class="mb-4">

    <div class="flex justify-between font-bold text-lg">
        <span>Total</span>
        <span id="total">Rp 0</span>
    </div>

    <a href="{{ route('formulir') }}"
class="block text-center w-full bg-green-800 hover:bg-green-900 text-white py-3 rounded-xl font-semibold">
    Isi Formulir Sewa
</a>

</div>
</div>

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

function formatRupiah(num) {
    return "Rp " + num.toLocaleString("id-ID");
}

function loadCart() {
    let keranjang = JSON.parse(localStorage.getItem("keranjang")) || [];
    let container = document.getElementById("cartItems");
    let section = document.getElementById("cartSection");
    let emptyBox = document.getElementById("emptyCart");
    let main = document.getElementById("mainCart");

    // ================= KOSONG =================
   if (keranjang.length === 0) {

    section.classList.add("hidden");     // form hilang
    main.classList.add("hidden");        // list + summary hilang
    emptyBox.classList.remove("hidden"); // tampil kosong

    return;
    }

        // kalau ADA isi
        section.classList.remove("hidden");
        main.classList.remove("hidden");
        emptyBox.classList.add("hidden");

    // ================= ADA ISI =================
    section.classList.remove("hidden");     
    emptyBox.classList.add("hidden");

    let html = "";
    let subtotal = 0;

    keranjang.forEach((item, i) => {

        let harga = parseInt(item.harga.replace(/\D/g,'')); 
        let totalItem = harga * item.jumlah;

        subtotal += totalItem;

        html += `
        <div class="bg-white p-5 rounded-xl shadow flex items-start gap-6">

            <img src="${item.img}" 
                class="w-40 h-40 min-w-[160px] object-cover rounded-xl">

            <div class="flex-1">
                <h3 class="font-semibold text-lg">${item.nama}</h3>

                <p class="text-sm text-gray-500 mt-1">
                    ${item.brand || '-'}, ${item.berat || '-'}, ${item.material || '-'}
                </p>

                <p class="text-green-800 font-semibold mt-2">
                    ${item.harga} / unit / hari
                </p>

                <div class="flex items-center gap-3 mt-4">
                    <button onclick="ubahJumlah(${i}, -1)" class="w-8 h-8 border rounded">-</button>
                    <span>${item.jumlah}</span>
                    <button onclick="ubahJumlah(${i}, 1)" class="w-8 h-8 border rounded">+</button>
                </div>
            </div>

            <div class="self-end text-right min-w-[140px] relative">

            <button onclick="hapusItem(${i})"
                class="absolute -top-24 right-0 text-red-500 hover:text-red-700">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-5 h-5" 
                    fill="none" 
                    viewBox="0 0 24 24" 
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M6 7h12M10 11v6m4-6v6M9 7V4h6v3M5 7l1 13h12l1-13"/>
                </svg>
            </button>

                <p class="text-xs text-gray-500">TOTAL ITEM</p>
                <p class="font-bold text-lg mt-1">
                    ${formatRupiah(totalItem)}
                </p>
            </div>
        </div>
        `;
    });

    container.innerHTML = html;

    let total = subtotal + 5000 + 100000;

    document.getElementById("subtotal").innerText = formatRupiah(subtotal);
    document.getElementById("total").innerText = formatRupiah(total);
}

// ✅ TAMBAHAN HAPUS
function hapusItem(index) {
    if (!confirm("Yakin mau hapus produk ini?")) return;

    let keranjang = JSON.parse(localStorage.getItem("keranjang")) || [];

    keranjang.splice(index, 1);

    localStorage.setItem("keranjang", JSON.stringify(keranjang));

    updateCartCount();
    loadCart();
}

function ubahJumlah(index, change) {
    let keranjang = JSON.parse(localStorage.getItem("keranjang")) || [];

    keranjang[index].jumlah += change;

    if (keranjang[index].jumlah <= 0) {
        keranjang.splice(index,1);
    }

    localStorage.setItem("keranjang", JSON.stringify(keranjang));

    updateCartCount();
    loadCart();
}

function tambahDurasi() {
    let d = document.getElementById("durasi");
    d.value = parseInt(d.value) + 1;
}

function kurangDurasi() {
    let d = document.getElementById("durasi");
    if (d.value > 1) d.value--;
}

function updateCartCount() {
    let keranjang = JSON.parse(localStorage.getItem("keranjang")) || [];
    let total = keranjang.reduce((a,b)=>a+b.jumlah,0);

    document.getElementById("cartCount").innerText = total;
}

loadCart();
updateCartCount();

</script>

</body>
</html>