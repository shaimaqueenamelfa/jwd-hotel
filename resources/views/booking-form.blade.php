<!-- Formulir Pemesanan -->
<section class="min-h-screen px-6 md:px-16 py-16" id="booking">
    <div class="max-w-4xl mx-auto">

        <!-- Judul -->
        <div class="text-center mb-12" data-aos="fade-down">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Pesan Kamar Anda</h1>
            <p class="text-gray-600 text-lg">Isi data di bawah ini untuk memesan kamar</p>
        </div>

        <!-- Pesan Error -->
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-6 mb-8 rounded-lg" data-aos="fade-up">
                <div class="flex items-start">
                    <i class="fa-solid fa-circle-exclamation text-red-500 text-xl mr-3"></i>
                    <div>
                        <h3 class="text-red-800 font-semibold mb-2">Harap perbaiki kesalahan berikut:</h3>
                        <ul class="list-disc list-inside text-red-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <!-- Kartu Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8 md:p-12" data-aos="fade-up">
            <form method="POST" action="/booking">
                @csrf

                <!-- Informasi Tamu -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fa-solid fa-user text-teal-600 mr-2"></i>
                        Informasi Tamu
                    </h2>

                    <!-- Nama Lengkap -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2" for="nama_pemesan">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nama_pemesan" id="nama_pemesan" value="{{ old('nama_pemesan') }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                    </div>

                    <!-- Jenis Kelamin -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-3">
                            Jenis Kelamin <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-6">
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="jenis_kelamin" value="Laki-laki" required
                                    class="w-5 h-5 text-teal-600 focus:ring-teal-500">
                                <span class="ml-2 text-gray-700">Laki-laki</span>
                            </label>
                            <label class="flex items-center cursor-pointer">
                                <input type="radio" name="jenis_kelamin" value="Perempuan"
                                    class="w-5 h-5 text-teal-600 focus:ring-teal-500">
                                <span class="ml-2 text-gray-700">Perempuan</span>
                            </label>
                        </div>
                    </div>

                    <!-- Nomor Identitas -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2" for="nomor_identitas">
                            Nomor Identitas <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nomor_identitas" id="nomor_identitas"
                            value="{{ old('nomor_identitas') }}" maxlength="16" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                        <p class="text-sm text-gray-500 mt-1">Harus terdiri dari 16 digit angka</p>
                    </div>
                </div>

                <!-- Detail Pemesanan -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                        <i class="fa-solid fa-calendar text-teal-600 mr-2"></i>
                        Detail Pemesanan
                    </h2>

                    <!-- Jenis Kamar -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2" for="room_type_id">
                            Jenis Kamar <span class="text-red-500">*</span>
                        </label>
                        <select name="room_type_id" id="room_type_id" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                            <option value="">-- Pilih Jenis Kamar --</option>
                            @foreach ($room_types as $room)
                                <option value="{{ $room->id }}">
                                    {{ $room->name }} - Rp {{ number_format($room->price) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Tanggal Check-in -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2" for="tanggal_pesan">
                            Tanggal Check-in <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_pesan" id="tanggal_pesan" value="{{ old('tanggal_pesan') }}"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                    </div>

                    <!-- Durasi Menginap -->
                    <div class="mb-6">
                        <label class="block text-gray-700 font-semibold mb-2" for="durasi_menginap">
                            Durasi Menginap (malam) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="durasi_menginap" id="durasi_menginap"
                            value="{{ old('durasi_menginap') }}" min="1" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-teal-500 focus:border-transparent transition">
                        <div class="flex items-center mt-2 bg-teal-50 p-3 rounded-lg">
                            <i class="fa-solid fa-circle-info text-teal-600 mr-2"></i>
                            <p class="text-sm text-teal-700">Dapatkan diskon 10% untuk menginap lebih dari 3 malam!</p>
                        </div>
                    </div>

                    <!-- Sarapan -->
                    <div class="mb-6">
                        <label
                            class="flex items-center cursor-pointer bg-gray-50 p-4 rounded-lg hover:bg-gray-100 transition">
                            <input type="checkbox" name="breakfast" value="1"
                                {{ old('breakfast') ? 'checked' : '' }}
                                class="w-5 h-5 text-teal-600 focus:ring-teal-500 rounded">
                            <div class="ml-3">
                                <span class="text-gray-700 font-semibold">Termasuk Sarapan</span>
                                <p class="text-sm text-gray-500">+ Rp 80.000 per hari</p>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Tombol -->
                <div class="flex gap-4 pt-6 border-t">
                    <button type="submit"
                        class="flex-1 bg-teal-600 hover:bg-teal-700 text-white font-bold py-4 px-6 rounded-lg transition transform hover:scale-105 shadow-lg hover:shadow-xl">
                        <span class="flex items-center justify-center">
                            <i class="fa-solid fa-check mr-2"></i>
                            KONFIRMASI PEMESANAN
                        </span>
                    </button>
                    <button type="reset"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-4 px-6 rounded-lg transition">
                        RESET
                    </button>
                </div>
            </form>
        </div>

        <!-- Tautan Lihat Semua Pemesanan -->
        <div class="text-center mt-8" data-aos="fade-up">
            <a href="/booking-list"
                class="inline-flex items-center text-teal-600 hover:text-teal-700 font-semibold text-lg group">
                <i class="fa-solid fa-arrow-left mr-2 transform group-hover:-translate-x-1 transition"></i>
                Lihat Semua Pemesanan
            </a>
        </div>

    </div>
</section>
