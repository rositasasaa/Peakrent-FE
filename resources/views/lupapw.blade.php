<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Lupa Password - PeakRent</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f4f4ef] font-[Poppins]">

@include('partials.navbar')

<section class="flex items-center justify-center px-6 py-14">

    <div class="w-full max-w-[430px] bg-white rounded-xl shadow-2xl overflow-hidden">

        <!-- IMAGE -->
        <div class="relative h-[170px] overflow-hidden">
            <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80"
                class="w-full h-full object-cover">

            <div class="absolute bottom-0 w-full h-16 bg-gradient-to-t from-white to-transparent"></div>
        </div>

        <!-- CONTENT -->
        <div class="px-8 py-8">

            <h1 class="text-2xl font-bold text-[#075B43] mb-3">
                Lupa Password
            </h1>

            <p class="text-sm text-gray-600 mb-6">
                Masukkan alamat emailmu untuk menerima instruksi pemulihan akun dan pengaturan ulang password.
            </p>

            <input type="email"
                placeholder="Masukkan email"
                class="w-full h-[50px] bg-[#E2E3DC] rounded-lg px-4 mb-4 outline-none">

            <a href="{{ route('reset.password') }}"
            class="flex items-center justify-center w-full h-[50px] bg-[#075B43] text-white rounded-lg font-semibold">
                Kirim Instruksi
            </a>

            <div class="text-center mt-5">
                <a href="/login"
                    class="text-[#075B43] font-semibold text-sm hover:underline">
                    Kembali ke Masuk
                </a>
            </div>

        </div>

    </div>

</section>

@include('partials.footer')

</body>
</html>