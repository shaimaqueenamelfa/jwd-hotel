<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Kami - Librida Hotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        .icon-box {
            transition: all 0.3s ease;
        }

        .icon-box:hover {
            background-color: #307e91;
            color: white;
            transform: scale(1.05);
        }

        .icon-box svg {
            transition: color 0.3s ease;
        }

        .icon-box:hover svg {
            color: white;
        }

        /* Bentuk oval lembut untuk gambar */
        .oval-image {
            clip-path: ellipse(75% 90% at 50% 50%);
        }

        /* Animasi naik turun lembut */
        @keyframes bounce-slow {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .animate-bounce-slow {
            animation: infinite ease-in-out;
        }
    </style>
</head>

<body class="bg-gray-50">

    <!-- Bagian Nilai Utama -->
    <section class="bg-white px-6 md:px-16 py-16 overflow-hidden" id="kamar">
        <div class="max-w-7xl mx-auto flex flex-col lg:flex-row items-center gap-16">

            <!-- Gambar di kiri -->
            <div class="w-full lg:w-1/2 flex justify-center" data-aos="fade-right" data-aos-duration="1200">
                <img src="images/loby.jpg" alt="Pemandangan Hotel"
                    class="w-[90%] md:w-[80%] h-[450px] object-cover shadow-lg rounded-4xl">
            </div>

            <!-- Konten di kanan -->
            <div class="w-full lg:w-1/2">
                <!-- Header -->
                <div class="text-left mb-10" data-aos="fade-up">
                    <h2 class="text-3xl md:text-4xl font-semibold text-gray-900 mb-3">Layanan Terbaik untuk Anda</h2>
                    <p class="text-gray-600 text-base md:text-lg">Nikmati berbagai keuntungan saat menggunakan layanan
                        kami</p>
                </div>

                <!-- Grid Layanan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Layanan 1 -->
                    <div class="text-center md:text-left" data-aos="fade-up" data-aos-delay="200">
                        <div
                            class="icon-box flex justify-center items-center mb-4 w-16 h-16 rounded-full bg-gray-100 mx-auto md:mx-0 cursor-pointer animate-bounce-slow">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="w-7 h-7 text-gray-700">
                                <path
                                    d="M3.478 2.404a.75.75 0 0 0-.926.941l2.432 7.905H13.5a.75.75 0 0 1 0 1.5H4.984l-2.432 7.905a.75.75 0 0 0 .926.94 60.519 60.519 0 0 0 18.445-8.986.75.75 0 0 0 0-1.218A60.517 60.517 0 0 0 3.478 2.404Z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">Antar Jemput Bandara</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">Transportasi nyaman dari bandara ke hotel
                            dengan pengemudi profesional.</p>
                    </div>

                    <!-- Layanan 2 -->
                    <div class="text-center md:text-left" data-aos="fade-up" data-aos-delay="400">
                        <div
                            class="icon-box flex justify-center items-center mb-4 w-16 h-16 rounded-full bg-gray-100 mx-auto md:mx-0 cursor-pointer animate-bounce-slow">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="w-7 h-7 text-gray-700">
                                <path fill-rule="evenodd"
                                    d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-2.625 6c-.54 0-.828.419-.936.634a1.96 1.96 0 0 0-.189.866c0 .298.059.605.189.866.108.215.395.634.936.634.54 0 .828-.419.936-.634.13-.26.189-.568.189-.866 0-.298-.059-.605-.189-.866-.108-.215-.395-.634-.936-.634Zm4.314.634c.108-.215.395-.634.936-.634.54 0 .828.419.936.634.13.26.189.568.189.866 0 .298-.059.605-.189.866-.108.215-.395.634-.936.634-.54 0-.828-.419-.936-.634a1.96 1.96 0 0 1-.189-.866c0-.298.059-.605.189-.866Zm2.023 6.828a.75.75 0 1 0-1.06-1.06 3.75 3.75 0 0 1-5.304 0 .75.75 0 0 0-1.06 1.06 5.25 5.25 0 0 0 7.424 0Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">Pemandu Wisata Terbaik</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">Pemandu lokal berpengalaman untuk menjelajahi
                            dan menemukan tempat menarik tersembunyi di kota.</p>
                    </div>

                    <!-- Layanan 3 -->
                    <div class="text-center md:text-left" data-aos="fade-up" data-aos-delay="600">
                        <div
                            class="icon-box flex justify-center items-center mb-4 w-16 h-16 rounded-full bg-gray-100 mx-auto md:mx-0 cursor-pointer animate-bounce-slow">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="w-7 h-7 text-gray-700">
                                <path fill-rule="evenodd"
                                    d="M12 1.5a.75.75 0 0 1 .75.75V4.5a.75.75 0 0 1-1.5 0V2.25A.75.75 0 0 1 12 1.5ZM5.636 4.136a.75.75 0 0 1 1.06 0l1.592 1.591a.75.75 0 0 1-1.061 1.06l-1.591-1.59a.75.75 0 0 1 0-1.061Zm12.728 0a.75.75 0 0 1 0 1.06l-1.591 1.592a.75.75 0 0 1-1.06-1.061l1.59-1.591a.75.75 0 0 1 1.061 0Zm-6.816 4.496a.75.75 0 0 1 .82.311l5.228 7.917a.75.75 0 0 1-.777 1.148l-2.097-.43 1.045 3.9a.75.75 0 0 1-1.45.388l-1.044-3.899-1.601 1.42a.75.75 0 0 1-1.247-.606l.569-9.47a.75.75 0 0 1 .554-.68ZM3 10.5a.75.75 0 0 1 .75-.75H6a.75.75 0 0 1 0 1.5H3.75A.75.75 0 0 1 3 10.5Zm14.25 0a.75.75 0 0 1 .75-.75h2.25a.75.75 0 0 1 0 1.5H18a.75.75 0 0 1-.75-.75Zm-8.962 3.712a.75.75 0 0 1 0 1.061l-1.591 1.591a.75.75 0 1 1-1.061-1.06l1.591-1.592a.75.75 0 0 1 1.06 0Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">Pemesanan Mudah</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">Proses pemesanan yang cepat dan sederhana
                            dengan konfirmasi instan serta pembayaran aman.</p>
                    </div>

                    <!-- Layanan 4 -->
                    <div class="text-center md:text-left" data-aos="fade-up" data-aos-delay="800">
                        <div
                            class="icon-box flex justify-center items-center mb-4 w-16 h-16 rounded-full bg-gray-100 mx-auto md:mx-0 cursor-pointer animate-bounce-slow">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="w-7 h-7 text-gray-700">
                                <path fill-rule="evenodd"
                                    d="M5.25 2.25a3 3 0 0 0-3 3v4.318a3 3 0 0 0 .879 2.121l9.58 9.581c.92.92 2.39 1.186 3.548.428a18.849 18.849 0 0 0 5.441-5.44c.758-1.16.492-2.629-.428-3.548l-9.58-9.581a3 3 0 0 0-2.122-.879H5.25ZM6.375 7.5a1.125 1.125 0 1 0 0-2.25 1.125 1.125 0 0 0 0 2.25Z"
                                    clip-rule="evenodd" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">Banyak Promo</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">Nikmati berbagai promo dan penawaran eksklusif
                            untuk membuat masa inap Anda lebih terjangkau dan berkesan.</p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 1000
        });
    </script>
</body>

</html>
