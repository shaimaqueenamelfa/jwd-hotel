<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kamar & Fasilitas - LibridaHotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
</head>

<body class="bg-gray-50">

    <!-- Room Section -->
    <section class="bg-white px-6 md:px-16 py-16" id="room">
        <div class="max-w-7xl mx-auto">
            <div class="mb-12 text-center" data-aos="fade-up">
                <p class="text-teal-600 text-lg font-bold">Kamar & Suite</p>
                <h3 class="text-3xl md:text-5xl font-bold text-gray-900 mb-2">Temukan Kamar Terbaik Untuk Anda</h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition"
                    data-aos="fade-up">
                    <img class="w-full h-52 object-cover" src="images/st.jpg">
                    <div class="p-5">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Standard Room</h3>
                        <p class="text-gray-500 text-sm mb-3">25 m² • 1 Queen Bed</p>
                        <ul class="text-sm text-gray-600 space-y-2 mb-4">
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-teal-600">wifi</span> Free WiFi
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-teal-600">ac_unit</span> Air Conditioning
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-teal-600">tv</span> Smart TV
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-teal-600">bathtub</span> Private Bathroom
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-teal-600">local_cafe</span> Complimentary
                                Coffee & Tea
                            </li>
                        </ul>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-2xl font-bold text-gray-900">Rp 500.000</span>
                                <span class="text-sm text-gray-500">/ malam</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition"
                    data-aos="fade-up" data-aos-delay="200">
                    <img class="w-full h-52 object-cover" src="images/dl.jpg" alt="Deluxe Room">
                    <div class="p-5">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Deluxe Room</h3>
                        <p class="text-gray-500 text-sm mb-3">30 m² • 1 King Bed</p>
                        <ul class="text-sm text-gray-600 space-y-2 mb-4">
                            <li class="flex items-center gap-2"><span
                                    class="material-symbols-outlined text-teal-600">wifi</span> Free WiFi</li>
                            <li class="flex items-center gap-2"><span
                                    class="material-symbols-outlined text-teal-600">ac_unit</span> Air Conditioning</li>
                            <li class="flex items-center gap-2"><span
                                    class="material-symbols-outlined text-teal-600">tv</span> Smart TV</li>
                            <li class="flex items-center gap-2"><span
                                    class="material-symbols-outlined text-teal-600">bathtub</span> Private Bathroom</li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-teal-600">restaurant</span> Breakfast
                                Included
                            </li>
                        </ul>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-2xl font-bold text-gray-900">Rp 750.000</span>
                                <span class="text-sm text-gray-500">/ malam</span>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition"
                    data-aos="fade-up" data-aos-delay="400">
                    <img class="w-full h-52 object-cover" src="images/fam.jpg" alt="Family Room">
                    <div class="p-5">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Family Room</h3>
                        <p class="text-gray-500 text-sm mb-3">60 m² • 2 Queen Beds + Sofa</p>
                        <ul class="text-sm text-gray-600 space-y-2 mb-4">
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-teal-600">wifi</span> Free WiFi
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-teal-600">ac_unit</span> Air Conditioning
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-teal-600">tv</span> Smart TV
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-teal-600">bathtub</span> Private Bathroom
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-teal-600">restaurant</span> Breakfast
                                Included
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-teal-600">child_friendly</span> Family
                                Friendly Area
                            </li>
                        </ul>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-2xl font-bold text-gray-900">Rp 950.000</span>
                                <span class="text-sm text-gray-500">/ malam</span>
                            </div>
                        </div>
                    </div>
                </div>


            </div>
        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true
        });
    </script>

</body>

</html>
