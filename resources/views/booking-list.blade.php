<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Booking List - LibridaHotel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+JP:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Noto Sans JP', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-50">

    <!-- Booking List Section -->
    <section class="min-h-screen px-6 md:px-16 py-16">
        <div class="max-w-7xl mx-auto">

            <!-- Success Message -->
            @if (session('success'))
                <div class="bg-teal-50 border-l-4 border-teal-500 p-6 mb-8 rounded-lg flex items-start"
                    data-aos="fade-up">
                    <i class="fa-solid fa-circle-check text-teal-500 text-2xl mr-4"></i>
                    <div>
                        <h3 class="text-teal-800 font-semibold text-lg mb-1">Success!</h3>
                        <p class="text-teal-700">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            <!-- Empty State -->
            @if ($bookings->count() == 0)
                <div class="bg-white rounded-2xl shadow-lg p-12 text-center" data-aos="fade-up">
                    <div class="max-w-md mx-auto">
                        <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                            <i class="fa-solid fa-calendar-xmark text-4xl text-gray-400"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-900 mb-3">No Bookings Yet</h2>
                        <p class="text-gray-600 mb-8">You haven't made any reservations. Start booking your perfect
                            stay now!</p>
                        <a href="/booking"
                            class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white font-semibold px-8 py-4 rounded-lg transition transform hover:scale-105 shadow-lg">
                            <i class="fa-solid fa-plus"></i>
                            <span>Create First Booking</span>
                        </a>
                    </div>
                </div>
            @else
                <!-- Bookings Table -->
                <div class="bg-white rounded-2xl shadow-xl overflow-hidden" data-aos="fade-up">
                    <!-- Desktop Table -->
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full">
                            <thead>
                                <tr class="bg-gradient-to-r from-teal-600 to-teal-700 text-white">
                                    <th class="px-6 py-4 text-left font-semibold">No</th>
                                    <th class="px-6 py-4 text-left font-semibold">Guest Name</th>
                                    <th class="px-6 py-4 text-left font-semibold">ID Number</th>
                                    <th class="px-6 py-4 text-left font-semibold">Gender</th>
                                    <th class="px-6 py-4 text-left font-semibold">Room Type</th>
                                    <th class="px-6 py-4 text-left font-semibold">Duration</th>
                                    <th class="px-6 py-4 text-left font-semibold">Discount</th>
                                    <th class="px-6 py-4 text-left font-semibold">Total</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($bookings as $key => $booking)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 text-gray-900 font-medium">{{ $key + 1 }}</td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-10 h-10 bg-teal-100 rounded-full flex items-center justify-center">
                                                    <i class="fa-solid fa-user text-teal-600"></i>
                                                </div>
                                                <span
                                                    class="font-semibold text-gray-900">{{ $booking->nama_pemesan }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-gray-700 font-mono text-sm">
                                            {{ $booking->nomor_identitas }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($booking->jenis_kelamin == 'Laki-laki')
                                                <span
                                                    class="inline-flex items-center gap-1.5 bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm font-medium">
                                                    <i class="fa-solid fa-mars"></i>
                                                    Male
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1.5 bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-sm font-medium">
                                                    <i class="fa-solid fa-venus"></i>
                                                    Female
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="inline-flex items-center gap-2 bg-gray-100 text-gray-800 px-3 py-1 rounded-lg font-medium">
                                                <i class="fa-solid fa-bed text-gray-600"></i>
                                                {{ $booking->roomType->name }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-gray-700">
                                            <span class="font-semibold">{{ $booking->durasi_menginap }}</span> nights
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($booking->discount > 0)
                                                <span
                                                    class="inline-flex items-center gap-1.5 bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-bold">
                                                    <i class="fa-solid fa-tag"></i>
                                                    {{ $booking->discount }}%
                                                </span>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-lg font-bold text-teal-600">
                                                Rp {{ number_format($booking->total_bayar, 0, ',', '.') }}
                                            </span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Mobile Cards -->
                    <div class="md:hidden divide-y divide-gray-200">
                        @foreach ($bookings as $key => $booking)
                            <div class="p-6 hover:bg-gray-50 transition">
                                <!-- Header Card -->
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-12 h-12 bg-teal-100 rounded-full flex items-center justify-center">
                                            <i class="fa-solid fa-user text-teal-600 text-lg"></i>
                                        </div>
                                        <div>
                                            <h3 class="font-bold text-gray-900">{{ $booking->nama_pemesan }}</h3>
                                            <p class="text-sm text-gray-500">#{{ $key + 1 }}</p>
                                        </div>
                                    </div>
                                    @if ($booking->jenis_kelamin == 'Laki-laki')
                                        <span
                                            class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-xs font-medium">
                                            <i class="fa-solid fa-mars"></i> Male
                                        </span>
                                    @else
                                        <span
                                            class="bg-pink-100 text-pink-800 px-3 py-1 rounded-full text-xs font-medium">
                                            <i class="fa-solid fa-venus"></i> Female
                                        </span>
                                    @endif
                                </div>

                                <!-- Details -->
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">ID Number</span>
                                        <span
                                            class="text-sm font-mono font-medium text-gray-900">{{ $booking->nomor_identitas }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Room Type</span>
                                        <span class="text-sm font-semibold text-gray-900 flex items-center gap-1">
                                            <i class="fa-solid fa-bed text-gray-400"></i>
                                            {{ $booking->roomType->name }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-sm text-gray-600">Duration</span>
                                        <span
                                            class="text-sm font-semibold text-gray-900">{{ $booking->durasi_menginap }}
                                            nights</span>
                                    </div>
                                    @if ($booking->discount > 0)
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm text-gray-600">Discount</span>
                                            <span
                                                class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-bold">
                                                <i class="fa-solid fa-tag"></i> {{ $booking->discount }}%
                                            </span>
                                        </div>
                                    @endif
                                    <div class="flex items-center justify-between pt-3 border-t">
                                        <span class="text-sm font-semibold text-gray-600">Total Payment</span>
                                        <span class="text-xl font-bold text-teal-600">
                                            Rp {{ number_format($booking->total_bayar, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Summary Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8" data-aos="fade-up" data-aos-delay="100">
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-teal-100 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-calendar-check text-teal-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Total Bookings</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $bookings->count() }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-moon text-purple-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Total Nights</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $bookings->sum('durasi_menginap') }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-xl shadow-md p-6">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fa-solid fa-money-bill-wave text-green-600 text-xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-600 text-sm">Total Revenue</p>
                                <p class="text-2xl font-bold text-gray-900">
                                    Rp {{ number_format($bookings->sum('total_bayar'), 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Back Button -->
            <div class="text-center mt-12" data-aos="fade-up">
                <a href="/"
                    class="inline-flex items-center text-gray-600 hover:text-gray-900 font-semibold text-lg group">
                    <i class="fa-solid fa-arrow-left mr-2 transform group-hover:-translate-x-1 transition"></i>
                    Back to Home
                </a>
            </div>

        </div>
    </section>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true,
            duration: 800
        });
    </script>

</body>

</html>
