<!-- NAVBAR -->
<nav class="flex items-center justify-between px-6 md:px-10 py-4 bg-white border-b">

    <div class="text-green-700 font-bold text-lg">PeakRent</div>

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
   
    <div class="relative cursor-pointer" onclick="window.location.href='{{ route('keranjang') }}'">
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
      <!-- USER -->
@auth
<div class="flex items-center gap-3 relative">

    <!-- NAMA USER -->
    <span class="text-sm text-gray-700">
        {{ Auth::user()->name }}
    </span>

    <!-- ICON USER -->
   <button type="button" onclick="toggleProfileMenu(event)">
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
    </button>

    <!-- DROPDOWN -->
    <div id="profileMenu"
        class="hidden absolute top-10 right-0 w-48 bg-white rounded-2xl shadow-xl p-3 border z-50">

        <!-- DATA USER -->
        <div class="flex items-center gap-3 pb-3">
            <div class="w-8 h-8 rounded-full bg-gray-100 flex items-center justify-center text-gray-600">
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

        <a href="/pesanan"
            class="flex items-center gap-2 text-sm text-gray-700 py-2 mb-3">↺ Riwayat Pesanan</a>

        <!-- LOGOUT BUTTON -->
        <button onclick="tampilkanModal()" class="w-full bg-green-800 hover:bg-green-900 text-white py-2 rounded-lg text-sm font-medium">
            Keluar
        </button>
    </div>
</div>
@endauth

@guest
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
@endguest
    </div>

    <!-- KONFIRMASI KELUAR AKUN MODAL -->
    <div id="modalKeluar" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">
        <div class="bg-white p-6 rounded-xl text-center w-[400px]">
             <div class="text-green-700 text-4xl mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 text-green-700 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 4h14m-6 0a2 2 0 11-4 0m4 0a2 2 0 104 0"/>
            </svg>
        </div>
            <div class="text-green-700 text-4xl mb-4"><i class="fas fa-sign-out-alt"></i></div>
            <h2 class="font-semibold text-lg mb-2">Keluar Akun?</h2>
            <p class="text-sm text-gray-500 mb-4">Kamu yakin ingin keluar dari akun ini? <br>Perubahan yang belum disimpan mungkin akan hilang.</p>
            <button id="btnKeluar" onclick="keluarAkun()" class="bg-green-800 text-white text-sm py-2 px-4 rounded w-full mb-2">Ya, Keluar</button>
            <button onclick="tutupModal()" class="text-sm text-gray-500">Batal</button>
        </div>
    </div>

    </div> <!-- penutup modal -->

    <form id="logoutForm" method="POST" action="/logout" class="hidden">
        @csrf
    </form>
</nav>

@once
<script>
    function toggleProfileMenu(event) {
        event.stopPropagation();
        const menu = document.getElementById("profileMenu");
        if (menu) {
            menu.classList.toggle("hidden");
        }
    }

    document.addEventListener("click", function(e) {
        const menu = document.getElementById("profileMenu");

        if (menu && !menu.contains(e.target)) {
            menu.classList.add("hidden");
        }
    });

    // Fungsi untuk menampilkan modal keluar akun
    function tampilkanModal() {
        document.getElementById("modalKeluar").classList.remove("hidden");
        document.getElementById("modalKeluar").classList.add("flex");
    }

    // Fungsi untuk menutup modal keluar akun
    function tutupModal() {
        document.getElementById("modalKeluar").classList.add("hidden");
    }

    function keluarAkun() {
    document.getElementById("logoutForm").submit();
}


</script>
@endonce