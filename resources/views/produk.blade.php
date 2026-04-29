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

<!-- TITLE -->
<div class="px-10 py-8">
    <h1 class="text-4xl font-bold text-gray-800">Daftar Peralatan</h1>
</div>

<!-- FILTER -->
<div class="px-10 mb-6">
    <div class="bg-white p-4 rounded-xl shadow flex gap-4 items-end">

        <!-- Tanggal Ambil -->
        <div class="flex flex-col w-1/4">
            <label class="text-sm text-gray-600 mb-1">TANGGAL AMBIL</label>
            <input type="date" class="border p-2 rounded">
        </div>

       <div class="flex flex-col w-1/4">
        <label class="text-sm text-gray-600 mb-1">DURASI</label>

        <div class="flex items-center gap-3 border rounded px-3 py-2">
            <button type="button" onclick="kurangDurasi()">-</button>

            <input 
                id="durasi"
                type="number"
                value="3"
                min="1"
                class="w-12 text-center outline-none"
            >

            <button type="button" onclick="tambahDurasi()">+</button>
        </div>
      </div>

        <!-- Tanggal Kembali -->
        <div class="flex flex-col w-1/4">
            <label class="text-sm text-gray-600 mb-1">TANGGAL KEMBALI</label>
            <input type="date" class="border p-2 rounded">
        </div>

        <!-- Button -->
        <div>
        <button class="bg-green-800 text-white px-6 py-2 rounded hover:bg-green-900 flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" 
                class="w-5 h-5" 
                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                    d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
            <span>Cek Ketersediaan</span>
        </button>
        </div>
    </div>
</div>

<!-- MAIN -->
<div class="px-10 flex gap-8">

    <!-- SIDEBAR -->
    <div class="w-1/4">

        <h3 class="font-semibold mb-4">Kategori</h3>
        <div class="space-y-2 text-sm text-gray-600">
        <label class="flex gap-2">
            <input type="checkbox" value="tenda" onchange="filterProduk()"> Tenda & Camping
        </label>

        <label class="flex gap-2">
            <input type="checkbox" value="tas" onchange="filterProduk()"> Tas & Carrier
        </label>

        <label class="flex gap-2">
            <input type="checkbox" value="pakaian" onchange="filterProduk()"> Pakaian Gunung
        </label>

        <label class="flex gap-2">
            <input type="checkbox" value="aksesoris" onchange="filterProduk()"> Aksesoris & Gear
        </label>
    </div>

        <div class="mt-6 bg-white p-4 rounded-xl shadow text-sm">
            <h4 class="font-semibold mb-2">Peralatan Terjamin</h4>
            <p class="text-gray-500">
                Semua peralatan dibersihkan dan dicek sebelum digunakan.
            </p>
        </div>

    </div>

    <!-- CONTENT -->
    <div class="w-3/4">

        <!-- SEARCH -->
        <div class="mb-4">
            <input type="text" placeholder="Cari barang..." 
                class="w-full border p-3 rounded-lg">
        </div>

        <!-- GRID -->
       <div class="grid grid-cols-3 gap-6">

         <!-- Tenda Dome -->
        <a href="#" 
        onclick="openModal(this)"
        class="produk-item"
        data-kategori="tenda"

        data-nama="Tenda Dome 4P"
        data-harga="Rp 50.000"
        data-img="https://areioutdoorgear.co.id/wp-content/uploads/2025/07/areioutdoorgear_20250709_686dd89d2ff39.webp"
        data-desc="Tenda dome kapasitas 4 orang dari Eiger yang dirancang praktis dan ringan untuk kegiatan camping maupun pendakian. Dilengkapi material waterproof dengan lapisan double layer untuk perlindungan optimal dari hujan dan angin. Ventilasi udara yang baik menjaga kenyamanan di dalam tenda agar tidak lembap. Cocok digunakan untuk solo trip hingga kelompok kecil yang mengutamakan efisiensi dan kenyamanan."
        data-brand="Eiger"
        data-berat="3.5 kg"
        data-material="Rip Nylon"
        data-stok="5">

    <div class="group bg-[#efefe9] rounded-xl shadow overflow-hidden 
        hover:shadow-xl hover:-translate-y-1 
        transition duration-300">

        <img src="https://areioutdoorgear.co.id/wp-content/uploads/2025/07/areioutdoorgear_20250709_686dd89d2ff39.webp"
            class="w-full h-56 object-cover">

        <div class="p-4">
            <h3 class="font-semibold text-gray-800 mb-2">Tenda Dome 4P</h3>

            <div class="flex justify-between items-end">
                <div>
                    <p class="text-xs text-gray-500">MULAI DARI</p>
                    <p class="text-green-800 font-bold text-lg">
                        Rp 50.000 <span class="text-sm text-gray-600">/hari</span>
                    </p>
                </div>@auth

            <div onclick="event.stopPropagation(); tambahDariCard(this)" 
                class="bg-green-800 p-3 rounded-lg hover:bg-green-900 transition cursor-pointer">
            @endauth 
            
            @guest 
            <div onclick="window.location.href='{{ route('login') }}'" 
                class="bg-gray-400 p-3 rounded-lg cursor-pointer">
            @endguest
                    <svg xmlns="http://www.w3.org/2000/svg" 
                        class="w-6 h-6 text-white" 
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                    </svg>
                </div>

            </div>
        </div>
    </div>
</a>

    <!-- Tenda Tunnel-->
    <a href="#" 
        onclick="openModal(this)"
        class="produk-item"
        data-kategori="tenda"

        data-nama="Tenda Tunnel 5-6P"
        data-harga="Rp 70.000"
        data-img="https://areioutdoorgear.co.id/wp-content/uploads/2023/11/WhatsApp-Image-2024-02-02-at-09.49.27-2.jpeg"
        data-desc="Tenda dome kapasitas 4 orang dari Eiger yang dirancang praktis dan ringan untuk kegiatan camping maupun pendakian. Dilengkapi material waterproof dengan lapisan double layer untuk perlindungan optimal dari hujan dan angin. Ventilasi udara yang baik menjaga kenyamanan di dalam tenda agar tidak lembap. Cocok digunakan untuk solo trip hingga kelompok kecil yang mengutamakan efisiensi dan kenyamanan."
        data-brand="Eiger"
        data-berat="4.2 kg"
        data-material="Polyester dan PU Coating "
        data-stok="5">

    <div class="group bg-[#efefe9] rounded-xl shadow overflow-hidden 
        hover:shadow-xl hover:-translate-y-1 
        transition duration-300">
            <img src="https://areioutdoorgear.co.id/wp-content/uploads/2023/11/WhatsApp-Image-2024-02-02-at-09.49.27-2.jpeg"
                 class="w-full h-56 object-cover">

            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Tenda Tunnel 5-6P</h3>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-gray-500">MULAI DARI</p>
                        <p class="text-green-800 font-bold text-lg">
                            Rp 70.000 <span class="text-sm text-gray-600">/hari</span>
                        </p>
                    </div>

                <div onclick="event.stopPropagation(); tambahDariCard(this)" class="bg-green-800 p-3 rounded-lg hover:bg-green-900 transition cursor-pointer">
                     <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-6 h-6 text-white" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                     </svg>
                </div>
                </div>
            </div>
        </div>
    </a>

<!-- Carrier 40L-->
    <a href="#" 
        onclick="openModal(this)"
          class="produk-item"

        data-nama="Carrier 40L Pro-Series"
        data-harga="Rp 45.000"
        data-img="https://areioutdoorgear.co.id/wp-content/uploads/2023/06/WhatsApp-Image-2023-06-02-at-12.42.02.jpeg"
        data-desc="Carrier 40L Pro-Series yang dirancang ergonomis dan nyaman digunakan untuk pendakian jarak pendek hingga menengah. Memiliki kapasitas cukup luas dengan kompartemen rapi, dilengkapi material kuat dan tahan air serta sistem sirkulasi punggung yang baik agar tetap nyaman saat digunakan dalam waktu lama."
        data-brand="ARei"
        data-berat="900 Gram"
        data-material="Rip Nylon Water Resistant"
        data-stok="10"
        data-kategori="tas">

        <div class="group bg-[#efefe9] rounded-xl shadow overflow-hidden 
            hover:shadow-xl hover:-translate-y-1 
            transition duration-300">
            <img src="https://areioutdoorgear.co.id/wp-content/uploads/2023/06/WhatsApp-Image-2023-06-02-at-12.42.02.jpeg"
                 class="w-full h-56 object-cover">

            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Carrier 40L Pro-Series</h3>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-gray-500">MULAI DARI</p>
                        <p class="text-green-800 font-bold text-lg">
                            Rp 45.000 <span class="text-sm text-gray-600">/hari</span>
                        </p>
                    </div>

                  <div onclick="event.stopPropagation(); tambahDariCard(this)" class="bg-green-800 p-3 rounded-lg hover:bg-green-900 transition cursor-pointer">
                         <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-6 h-6 text-white" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </a>

    <!-- Carrier 60L-->
   <a href="#" 
        onclick="openModal(this)"
          class="produk-item"

        data-nama="Carrier 60L Pro-Series"
        data-harga="Rp 55.000"
        data-img="https://areioutdoorgear.co.id/wp-content/uploads/2025/08/WhatsApp-Image-2025-06-19-at-11.16.56-2.jpeg"
        data-desc="Carrier 60L Pro-Series yang dirancang ergonomis dan nyaman digunakan untuk pendakian jarak pendek hingga menengah. Memiliki kapasitas cukup luas dengan kompartemen rapi, dilengkapi material kuat dan tahan air serta sistem sirkulasi punggung yang baik agar tetap nyaman saat digunakan dalam waktu lama."
        data-brand="ARei"
        data-berat="1.5 Kg"
        data-material="Rip Nylon Water Resistant"
        data-stok="10"
        data-kategori="tas">

        <div class="group bg-[#efefe9] rounded-xl shadow overflow-hidden 
            hover:shadow-xl hover:-translate-y-1 
            transition duration-300">
            <img src="https://areioutdoorgear.co.id/wp-content/uploads/2025/08/WhatsApp-Image-2025-06-19-at-11.16.56-2.jpeg"
                 class="w-full h-56 object-cover">

            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Carrier 60L Pro-Series</h3>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-gray-500">MULAI DARI</p>
                        <p class="text-green-800 font-bold text-lg">
                            Rp 55.000 <span class="text-sm text-gray-600">/hari</span>
                        </p>
                    </div>

                    <div onclick="event.stopPropagation(); tambahDariCard(this)" class="bg-green-800 p-3 rounded-lg hover:bg-green-900 transition cursor-pointer">
                         <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-6 h-6 text-white" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </a>

    <!-- Jaket -->
        <a href="#" 
            onclick="openModal(this); return false;"
              class="produk-item"

            data-nama="Jaket Outdoor Credifox Shield Series"
            data-harga="Rp 30.000"
            data-img="https://cdn-jpr.jawapos.com/images/27/2025/05/29/N01777-GORPCORE-Jacket-_-Distro-Motif-Parachute-Mountain-Jacket-1611688820.jpeg"
            data-desc="Jaket outdoor Credifox Shield Series, ringan dan nyaman, dilengkapi fitur water repellent untuk melindungi dari angin dan suhu dingin saat aktivitas luar ruang."
            data-brand="Credifox"
            data-berat="800 gram"
            data-material="Polyester Taslan + Water Repellent"
            data-stok="9"
            data-kategori="pakaian">

        <div class="group bg-[#efefe9] rounded-xl shadow overflow-hidden 
            hover:shadow-xl hover:-translate-y-1 
            transition duration-300">
            <img src="https://cdn-jpr.jawapos.com/images/27/2025/05/29/N01777-GORPCORE-Jacket-_-Distro-Motif-Parachute-Mountain-Jacket-1611688820.jpeg"
                 class="w-full h-56 object-cover">

            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Jaket Outdoor Credifox Shield Series </h3>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-gray-500">MULAI DARI</p>
                        <p class="text-green-800 font-bold text-lg">
                            Rp 30.000 <span class="text-sm text-gray-600">/hari</span>
                        </p>
                    </div>

                    <div onclick="event.stopPropagation(); tambahDariCard(this)" class="bg-green-800 p-3 rounded-lg hover:bg-green-900 transition cursor-pointer">
                         <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-6 h-6 text-white" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </a>

    <!-- Sepatu -->
    <a href="#" 
            onclick="openModal(this); return false;"
              class="produk-item"

            data-nama="Sepatu Tracking Waterproof"
            data-harga="Rp 40.000"
            data-img="https://ik.imagekit.io/tvlk/blog/2024/12/shutterstock_2083482538.jpg?tr=q-70,c-at_max,w-1000,h-600"
            data-desc="Sepatu tracking waterproof Keen dengan desain kokoh dan perlindungan maksimal untuk aktivitas outdoor di berbagai medan. Menggunakan material tahan air yang menjaga kaki tetap kering, dilengkapi sol grip kuat agar stabil di permukaan licin, serta bantalan empuk yang memberikan kenyamanan saat digunakan dalam perjalanan panjang."
            data-brand="Keen"
            data-berat="1.5 Kg"
            data-material="Upper sintetis + mesh breathable"
            data-stok="5"
            data-kategori="pakaian">

        <div class="group bg-[#efefe9] rounded-xl shadow overflow-hidden 
            hover:shadow-xl hover:-translate-y-1 
            transition duration-300">
            <img src="https://ik.imagekit.io/tvlk/blog/2024/12/shutterstock_2083482538.jpg?tr=q-70,c-at_max,w-1000,h-600"
                 class="w-full h-56 object-cover">

            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Sepatu Tracking Waterproof</h3>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-gray-500">MULAI DARI</p>
                        <p class="text-green-800 font-bold text-lg">
                            Rp 40.000 <span class="text-sm text-gray-600">/hari</span>
                        </p>
                    </div>

                  <div onclick="event.stopPropagation(); tambahDariCard(this)" class="bg-green-800 p-3 rounded-lg hover:bg-green-900 transition cursor-pointer">
                         <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-6 h-6 text-white" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </a>

    <!-- Kompor -->
    <a href="#" 
            onclick="openModal(this); return false;"
              class="produk-item"

            data-nama="Kompor Portable"
            data-harga="Rp 35.000"
            data-img="https://static.retailworldvn.com/Products/Images/12226/325027/kompor-gas-portable-niko-nk-268c-violet-1.jpg"
            data-desc="Kompor Gas Portable Niko NK-268C dirancang untuk memberikan fleksibilitas. Memiliki desain yang ringkas dan ringan sehingga mudah dibawa dan tidak memakan banyak ruang saat disimpan. tersedia fitur knob pengunci yang berfungsi sebagai pengaman untuk menjaga aliran gas tetap tertutup saat kompor tidak digunakan. Selain portabel, kompor ini juga dilengkapi tas penyimpanan yang kokoh agar lebih nyaman saat dibawa bepergian. Tas tersebut membantu kompor tetap tersusun rapi, aman, dan terlindungi dari benturan selama perjalanan maupun saat disimpan."
            data-brand="Niko"
            data-berat="950 Gram"
            data-material="Material plate berenamel + Pemantik Piezoelectric "
            data-stok="5"
            data-kategori="tenda">

        <div class="group bg-[#efefe9] rounded-xl shadow overflow-hidden 
            hover:shadow-xl hover:-translate-y-1 
            transition duration-300">
            <img src="https://static.retailworldvn.com/Products/Images/12226/325027/kompor-gas-portable-niko-nk-268c-violet-1.jpg"
                 class="w-full h-56 object-cover">

            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Kompor Portable</h3>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-gray-500">MULAI DARI</p>
                        <p class="text-green-800 font-bold text-lg">
                            Rp 35.000 <span class="text-sm text-gray-600">/hari</span>
                        </p>
                    </div>

                   <div onclick="event.stopPropagation(); tambahDariCard(this)" class="bg-green-800 p-3 rounded-lg hover:bg-green-900 transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-6 h-6 text-white" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </a>

    <!-- Headlamp -->
    <a href="#" 
        onclick="openModal(this); return false;"
          class="produk-item"

        data-nama="Headlamp LED Outdoor"
        data-harga="Rp 10.000"
        data-img="https://img.id.my-best.com/product_images/bb8e9e53b02e76fff46bea9176bcbfd9.jpeg"
        data-desc="Headlamp LED outdoor yang praktis dan ringan digunakan untuk aktivitas malam hari seperti pendakian dan camping. Dilengkapi pencahayaan terang dengan beberapa mode lampu serta tali elastis yang nyaman dipakai di kepala."
        data-brand="Eiger"
        data-berat="150 gram"
        data-material="ABS Plastic + Elastic Strap"
        data-stok="8"
        data-kategori="aksesoris">

        <div class="group bg-[#efefe9] rounded-xl shadow overflow-hidden 
            hover:shadow-xl hover:-translate-y-1 
            transition duration-300">
            <img src="https://img.id.my-best.com/product_images/bb8e9e53b02e76fff46bea9176bcbfd9.jpeg"
                 class="w-full h-56 object-cover">

            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Headlamp LED Outdoor</h3>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-gray-500">MULAI DARI</p>
                        <p class="text-green-800 font-bold text-lg">
                            Rp 10.000 <span class="text-sm text-gray-600">/hari</span>
                        </p>
                    </div>

                    <div onclick="event.stopPropagation(); tambahDariCard(this)" class="bg-green-800 p-3 rounded-lg hover:bg-green-900 transition cursor-pointer">
                         <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-6 h-6 text-white" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </a>

    <!-- Tracking Pole -->
    <a href="#" 
        onclick="openModal(this); return false;"
          class="produk-item"

        data-nama="Trekking Pole Adjustable"
        data-harga="Rp 20.000"
        data-img="https://down-id.img.susercontent.com/file/78a0b7c52ffa8925220e28e40c137c8b"
        data-desc="Trekking pole adjustable yang membantu menjaga keseimbangan saat berjalan di medan menanjak maupun menurun. Dilengkapi sistem pengunci yang kuat, pegangan ergonomis yang nyaman, serta ringan dibawa untuk aktivitas hiking dan pendakian."
        data-brand="Haoyang"
        data-berat="300 gram"
        data-material="Aluminium Alloy"
        data-stok="7"
        data-kategori="aksesoris">

        <div class="group bg-[#efefe9] rounded-xl shadow overflow-hidden 
            hover:shadow-xl hover:-translate-y-1 
            transition duration-300">
            <img src="https://down-id.img.susercontent.com/file/78a0b7c52ffa8925220e28e40c137c8b"
                 class="w-full h-56 object-cover">

            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Tracking Pole</h3>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-gray-500">MULAI DARI</p>
                        <p class="text-green-800 font-bold text-lg">
                            Rp 20.000 <span class="text-sm text-gray-600">/hari</span>
                        </p>
                    </div>

                    <div onclick="event.stopPropagation(); tambahDariCard(this)" class="bg-green-800 p-3 rounded-lg hover:bg-green-900 transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-6 h-6 text-white" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </a>

<!-- Topi -->
    <a href="#" 
    onclick="openModal(this); return false;"
      class="produk-item"

    data-nama="Bucket Hat Outdoor"
    data-harga="Rp 10.000"
    data-img="https://img.lazcdn.com/g/p/24101af3be6c1a8bcb494c51d429993c.jpg_720x720q80.jpg"
    data-desc="Bucket hat outdoor yang ringan dan nyaman digunakan untuk melindungi dari sinar matahari saat aktivitas di luar ruangan. Dilengkapi bahan breathable serta desain simpel yang cocok untuk hiking maupun penggunaan sehari-hari."
    data-brand="The North Face"
    data-berat="100 gram"
    data-material="Cotton Twill"
    data-stok="20"
    data-kategori="pakaian">

        <div class="group bg-[#efefe9] rounded-xl shadow overflow-hidden 
            hover:shadow-xl hover:-translate-y-1 
            transition duration-300">
            <img src="https://img.lazcdn.com/g/p/24101af3be6c1a8bcb494c51d429993c.jpg_720x720q80.jpg"
                 class="w-full h-56 object-cover">

            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Bucket Hat Outdoor</h3>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-gray-500">MULAI DARI</p>
                        <p class="text-green-800 font-bold text-lg">
                            Rp 10.000 <span class="text-sm text-gray-600">/hari</span>
                        </p>
                    </div>

                    <div onclick="event.stopPropagation(); tambahDariCard(this)" class="bg-green-800 p-3 rounded-lg hover:bg-green-900 transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-6 h-6 text-white" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </a>

    <!-- Kompas -->
    <a href="#" 
    onclick="openModal(this); return false;"
     class="produk-item"

    data-nama="Kompas Outdoor"
    data-harga="Rp 10.000"
    data-img="https://image.made-in-china.com/365f3j00fzyiDWRPvgpe/Penggaris-Skala-Peta-Bacaan-Outdoor-Pengukuran-Kompas-dengan-Tali-untuk-Berkemah-Mendaki.webp"
    data-desc="Kompas outdoor yang praktis dan akurat untuk membantu navigasi saat pendakian maupun kegiatan alam terbuka. Dilengkapi penunjuk arah presisi, ringan dibawa, serta mudah digunakan oleh pemula maupun pendaki berpengalaman."
    data-brand="Brunton"
    data-berat="150 gram"
    data-material="Akrilik + Magnet Presisi"
    data-stok="30"
    data-kategori="aksesoris">

        <div class="group bg-[#efefe9] rounded-xl shadow overflow-hidden 
            hover:shadow-xl hover:-translate-y-1 
            transition duration-300">
            <img src="https://image.made-in-china.com/365f3j00fzyiDWRPvgpe/Penggaris-Skala-Peta-Bacaan-Outdoor-Pengukuran-Kompas-dengan-Tali-untuk-Berkemah-Mendaki.webp"
                 class="w-full h-56 object-cover">

            <div class="p-4">
                <h3 class="font-semibold text-gray-800 mb-2">Kompas</h3>

                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-xs text-gray-500">MULAI DARI</p>
                        <p class="text-green-800 font-bold text-lg">
                            Rp 10.000 <span class="text-sm text-gray-600">/hari</span>
                        </p>
                    </div>

                    <div onclick="event.stopPropagation(); tambahDariCard(this)" class="bg-green-800 p-3 rounded-lg hover:bg-green-900 transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" 
                            class="w-6 h-6 text-white" 
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </a>

    <!-- Celana Pria -->
        <a href="#" 
        onclick="openModal(this); return false;"
        class="produk-item"

        data-nama="Celana Cargo Pria"
        data-harga="Rp 25.000"
        data-img="https://www.eigeradventure.com/blog/wp-content/uploads/2025/10/Outland-X28-Pro.jpeg"
        data-desc="Kompas outdoor yang praktis dan akurat untuk membantu navigasi saat pendakian maupun kegiatan alam terbuka. Dilengkapi penunjuk arah presisi, ringan dibawa, serta mudah digunakan oleh pemula maupun pendaki berpengalaman."
        data-brand="Brunton"
        data-berat="150 gram"
        data-material="Akrilik + Magnet Presisi"
        data-stok="30"
        data-kategori="pakaian">

            <div class="group bg-[#efefe9] rounded-xl shadow overflow-hidden 
                hover:shadow-xl hover:-translate-y-1 
                transition duration-300">
                <img src="https://www.eigeradventure.com/blog/wp-content/uploads/2025/10/Outland-X28-Pro.jpeg"
                    class="w-full h-56 object-cover">

                <div class="p-4">
                    <h3 class="font-semibold text-gray-800 mb-2">Celana Cargo Pria</h3>

                    <div class="flex justify-between items-end">
                        <div>
                            <p class="text-xs text-gray-500">MULAI DARI</p>
                            <p class="text-green-800 font-bold text-lg">
                                Rp 25.000 <span class="text-sm text-gray-600">/hari</span>
                            </p>
                        </div>

                       <div onclick="event.stopPropagation(); tambahDariCard(this)" class="bg-green-800 p-3 rounded-lg hover:bg-green-900 transition cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" 
                                class="w-6 h-6 text-white" 
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </a>
    </div>

     <!-- PAGINATION -->
        <div class="col-span-3 flex justify-center items-center gap-2 mt-10 mb-16">

            <button class="w-10 h-10 rounded-lg border bg-white hover:bg-gray-100">
                &lt;
            </button>

            <a href="/produk?page=1" 
            class="w-10 h-10 flex items-center justify-center rounded-lg bg-green-800 text-white font-semibold">
                1
            </a>

            <a href="/produk?page=2" 
            class="w-10 h-10 flex items-center justify-center rounded-lg border bg-white hover:bg-gray-100">
                2
            </a>

            <a href="/produk?page=3" 
            class="w-10 h-10 flex items-center justify-center rounded-lg border bg-white hover:bg-gray-100">
                3
            </a>

            <button class="w-10 h-10 rounded-lg border bg-white hover:bg-gray-100">
                &gt;
            </button>
        </div>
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

<!-- MODAL POP UP -->

<div id="modal" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50">

    <div class="bg-white w-[1000px] rounded-xl overflow-hidden relative flex">

        <button onclick="closeModal()" class="absolute top-4 right-4 text-xl">✕</button>

        <div class="w-1/2">
            <img id="modalImg" class="w-full h-full object-cover">
        </div>

        <div class="w-1/2 p-8">

           <p id="modalKategori" class="text-xs inline-block px-3 py-1 rounded-full mb-3 text-white" style="background-color: #213B56;"></p>

            <h2 id="modalNama" class="text-3xl font-bold mb-3"></h2>

            <p id="modalDesc" class="text-gray-600 text-sm text-justify leading-relaxed"></p>

            <div class="grid grid-cols-3 gap-3 mb-5">
                <div class="bg-gray-100 p-3 rounded">
                    <p class="text-xs text-gray-500">BRAND</p>
                    <p id="modalBrand"></p>
                </div>

                <div class="bg-gray-100 p-3 rounded">
                    <p class="text-xs text-gray-500">BERAT</p>
                    <p id="modalBerat"></p>
                </div>

                <div class="bg-gray-100 p-3 rounded">
                    <p class="text-xs text-gray-500">MATERIAL</p>
                    <p id="modalMaterial"></p>
                </div>
            </div>

            <p class="text-2xl font-bold text-green-800">
                <span id="modalHarga"></span> /hari
            </p>

            <p class="text-sm text-gray-500 mt-2">
                Stok: <span id="modalStok"></span>
            </p>

            <button onclick="tambahKeranjang()" class="bg-green-800 text-white py-3 rounded-lg mt-6 w-full flex items-center justify-center gap-2 hover:bg-green-900 transition">
                <svg xmlns="http://www.w3.org/2000/svg" 
                    class="w-5 h-5 text-white" 
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M2.25 2.25h1.386c.51 0 .96.343 1.087.838l.383 1.533m0 0L6.75 12h9.879c.75 0 1.4-.515 1.571-1.244l1.179-5.3a.75.75 0 00-.732-.956H5.106m0 0L4.5 3.75M6 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zm12 0a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0z" />
                </svg>
                <span>Tambah ke Keranjang</span>
            </button>

        </div>
    </div>
</div>

<script>
function openModal(el) {
    document.getElementById("modal").classList.remove("hidden");
    document.getElementById("modal").classList.add("flex");

    document.getElementById("modalNama").innerText = el.dataset.nama;
    document.getElementById("modalHarga").innerText = el.dataset.harga;
    document.getElementById("modalDesc").innerText = el.dataset.desc;
    document.getElementById("modalImg").src = el.dataset.img;

    document.getElementById("modalBrand").innerText = el.dataset.brand;
    document.getElementById("modalBerat").innerText = el.dataset.berat;
    document.getElementById("modalMaterial").innerText = el.dataset.material;
    document.getElementById("modalStok").innerText = el.dataset.stok;
    document.getElementById("modalKategori").innerText = el.dataset.kategori;
    document.getElementById("modalDesc").innerText = el.dataset.desc;
}

function closeModal() {
    document.getElementById("modal").classList.add("hidden");
    document.getElementById("modal").classList.remove("flex");
}

function filterProduk() {
    let kategoriDipilih = Array.from(
        document.querySelectorAll('input[type=checkbox]:checked')
    ).map(cb => cb.value);

    document.querySelectorAll('.produk-item').forEach(item => {
        let kategori = item.dataset.kategori;

        if (kategoriDipilih.length === 0 || kategoriDipilih.includes(kategori)) {
            item.style.display = "";
        } else {
            item.style.display = "none";
        }
    });
}


function tambahDurasi() {
    let input = document.getElementById("durasi");
    input.value = parseInt(input.value) + 1;
}

function kurangDurasi() {
    let input = document.getElementById("durasi");
    if (input.value > 1) {
        input.value = parseInt(input.value) - 1;
    }
}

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

// jalankan saat page load
updateCartCount();

function tambahKeranjang() {
    let produk = {
        nama: document.getElementById("modalNama").innerText,
        harga: document.getElementById("modalHarga").innerText,
        img: document.getElementById("modalImg").src,
        jumlah: 1
    };

    let keranjang = JSON.parse(localStorage.getItem("keranjang")) || [];

    let index = keranjang.findIndex(item => item.nama === produk.nama);

    if (index !== -1) {
        keranjang[index].jumlah += 1;
    } else {
        keranjang.push(produk);
    }

    localStorage.setItem("keranjang", JSON.stringify(keranjang));

    updateCartCount(); // 🔥 INI PENTING

    alert("Produk ditambahkan ke keranjang!");
}

function tambahDariCard(el) {
    let parent = el.closest('.produk-item');

    let produk = {
        nama: parent.dataset.nama,
        harga: parent.dataset.harga,
        img: parent.dataset.img,
        jumlah: 1
    };

    let keranjang = JSON.parse(localStorage.getItem("keranjang")) || [];

    let index = keranjang.findIndex(item => item.nama === produk.nama);

    if (index !== -1) {
        keranjang[index].jumlah += 1;
    } else {
        keranjang.push(produk);
    }

    localStorage.setItem("keranjang", JSON.stringify(keranjang));

    updateCartCount();

    alert("Ditambahkan ke keranjang!");
}

function updateCartCount() {
    let keranjang = JSON.parse(localStorage.getItem("keranjang")) || [];

    let total = 0;
    keranjang.forEach(item => {
        total += item.jumlah;
    });

    document.getElementById("cartCount").innerText = total;
}

updateCartCount();

</script>

</body>
</html>