<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Reset Password - PeakRent</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f4f4ef] font-[Poppins]">

@include('partials.navbar')

<section class="px-6 md:px-10 py-6">

    <a href="/lupa-password" class="text-sm text-gray-600 hover:text-green-800">
        ← Kembali
    </a>

    <div class="flex items-center justify-center py-6">

        <div class="w-full max-w-[430px] bg-white rounded-xl shadow-2xl overflow-hidden">

            <!-- IMAGE -->
            <div class="relative h-[170px] overflow-hidden">
                <img src="https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80"
                    class="w-full h-full object-cover">

                <div class="absolute bottom-0 w-full h-16 bg-gradient-to-t from-white to-transparent"></div>
            </div>

            <!-- CONTENT -->
           <div class="px-8 py-8">

            <h1 class="text-2xl font-bold text-[#075B43] mb-2">
                Reset Password
            </h1>

            <p class="text-sm text-gray-600 mb-6">
                Masukkan password baru untuk mengamankan akunmu.
            </p>

            <div>

                    <!-- PASSWORD BARU -->
                    <div class="mb-4">
                        <label class="block text-xs font-bold text-gray-800 mb-2 tracking-wide">
                            PASSWORD BARU
                        </label>

                        <div class="relative">
                            <input id="passwordBaru" type="password"
                                value="12345678"
                                class="w-full h-[48px] bg-[#E2E3DC] rounded-lg px-4 pr-12 text-sm outline-none focus:ring-2 focus:ring-[#075B43]">

                            <button type="button" onclick="togglePassword('passwordBaru')"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-600">
                                👁
                            </button>
                        </div>
                    </div>

                    <!-- KONFIRMASI PASSWORD -->
                    <div class="mb-5">
                        <label class="block text-xs font-bold text-gray-800 mb-2 tracking-wide">
                            KONFIRMASI PASSWORD
                        </label>

                        <div class="relative">
                            <input id="konfirmasiPassword" type="password"
                                value="12345678"
                                class="w-full h-[48px] bg-[#E2E3DC] rounded-lg px-4 pr-12 text-sm outline-none focus:ring-2 focus:ring-[#075B43]">

                            <button type="button" onclick="togglePassword('konfirmasiPassword')"
                                class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-600">
                                👁
                            </button>
                        </div>
                    </div>

                    <a href="/login?reset=success"
                    class="flex items-center justify-center w-full h-[52px] bg-[#075B43] hover:bg-[#064a36] text-white rounded-lg font-bold text-sm transition">
                        Simpan Perubahan
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.footer')

<script>
function togglePassword(id) {
    const input = document.getElementById(id);
    input.type = input.type === "password" ? "text" : "password";
}
</script>

</body>
</html>