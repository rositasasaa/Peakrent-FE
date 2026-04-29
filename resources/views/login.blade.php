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

<!-- CONTENT -->
<div class="flex justify-center px-6 py-16">

    <div class="bg-white rounded-2xl shadow-lg flex w-full max-w-5xl h-[550px] overflow-hidden">

        <!-- LEFT IMAGE -->
        <div class="w-1/2 relative hidden md:block">
            <img src="https://admin.gearberg.com/assets/img/blog/01.-GUNUNG-MERBABU-scaled_1733111190.jpg"
                class="w-full h-full object-cover">

            <div class="absolute bottom-6 left-6 text-white">
                <h2 class="text-2xl font-bold">Mulai Petualanganmu Bersama Kami!</h2>
                <p class="text-sm mt-2">Akses peralatan outdoor premium dan rencanakan ekspedisi selanjutnya dengan PeakRent.</p>
            </div>
        </div>

        <!-- RIGHT FORM -->
        <div class="w-full md:w-1/2 p-10 flex flex-col justify-center">

        @if(request('reset') == 'success')
        <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-xs mb-5 flex items-center gap-2">
        <span class="w-4 h-4 rounded-full bg-green-800 text-white flex items-center justify-center text-[10px]">
            ✓
        </span>
        <span>
            Password berhasil diperbarui! Silahkan masuk dengan password baru.
        </span>
        </div>
        @endif

            <h2 class="text-2xl font-bold text-green-800 mb-2">Selamat Datang</h2>
            <p class="text-gray-500 mb-6">Silahkan masuk ke akunmu untuk melanjutkan.</p>

            @if(session('error'))
                <p class="text-red-500 mb-4">{{ session('error') }}</p>
            @endif

           <form method="POST" action="/login">
                @csrf

                <label class="text-xs font-semibold text-gray-600 block mb-1 tracking-wide"> EMAIL </label>
                <input type="email" name="email"
                    class="w-full mt-1 mb-4 p-3 rounded bg-[#E2E3DC] outline-none"
                    placeholder="Masukkan email">

                <div class="flex justify-between text-sm mb-1">
                    <label class="text-xs font-semibold text-gray-600 block mb-1 tracking-wide"> PASSWORD </label>
                   <a href="{{ route('lupa.password') }}"
                class="text-green-800 text-xs font-semibold hover:underline cursor-pointer">
                    Lupa password?
                </a>
                </div>

                <input type="password" name="password"
                    class="w-full mt-1 mb-6 p-3 rounded bg-[#E2E3DC] outline-none"
                    placeholder="********">

               <button type="submit" class="w-full bg-green-800 text-white py-3 rounded-lg hover:bg-green-900"> Masuk </button>

            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Belum punya akun? 
                <a href="/register" class="text-green-700 font-semibold">Daftar</a>
            </p>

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


<script>
    const email = document.querySelector('input[name="email"]').value;
    const password = document.querySelector('input[name="password"]').value;

    const res = await fetch('http://127.0.0.1:8000/api/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            email: email,
            password: password
        })
    });

    const data = await res.json();
    console.log(data);

    if (res.ok) {
        alert("Login berhasil!");
        window.location.href = "/";
    } else {
        alert("Login gagal!");
    }
</script>

</body>
</html>

</body>
</html>