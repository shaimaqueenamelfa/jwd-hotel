<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librida Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        /* 🔹 Animasi naik-turun lembut */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .animate-float {
            animation: float 2s ease-in-out infinite;
        }
    </style>
</head>

<body class="bg-gray-50">

    <!-- Bagian Hero -->
    <section class="relative w-full h-[100vh] flex items-center justify-center" id="hero">
        <!-- Gambar Latar -->
        <img src="https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?w=1920" alt="Kamar Hotel Mewah"
            class="absolute inset-0 w-full h-full object-cover brightness-75">

        <!-- Lapisan Gelap -->
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>

        <!-- Konten -->
        <div class="relative z-10 text-center text-white px-4" data-aos="fade-up" data-aos-duration="1200">
            <p class="uppercase tracking-[3px] text-sm mb-3 text-gray-200">Tempat di Mana Kemewahan Bertemu
                dengan
                Kesempurnaan</p>
            <h1 class="text-3xl md:text-5xl font-bold mb-4 leading-tight">
                Pengalaman Hotel Mewah Terbaik <br> di <span class="text-teal-400">Indonesia</span>
            </h1>
            <p class="max-w-2xl mx-auto mb-6 text-gray-300">
                Rasakan kenyamanan kelas dunia, desain modern, dan keramahan yang tak tertandingi.
            </p>

            <!-- Tombol Panah ke Bawah -->
            <div class="flex justify-center mt-10" data-aos="fade-up" data-aos-delay="800">
                <a href="#kamar"
                    class="w-12 h-12 flex items-center justify-center rounded-full border-2 border-white text-white hover:bg-white hover:text-black transition-all duration-300 animate-float"
                    title="Gulir ke Bawah">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-6 h-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <!-- Animasi AOS -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true
        });
    </script>

</body>

</html>
