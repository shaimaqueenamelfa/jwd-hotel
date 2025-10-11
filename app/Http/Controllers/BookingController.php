<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RoomType;
use App\Models\Booking;

class BookingController extends Controller
{
    // Halaman form pemesanan
    public function create()
    {
        $room_types = RoomType::all();
        return view('booking-form', compact('room_types'));
    }

    // Proses simpan pemesanan
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_pemesan' => 'required',
            'jenis_kelamin' => 'required',
            'nomor_identitas' => 'required|digits:16',
            'room_type_id' => 'required',
            'tanggal_pesan' => 'required|date',
            'durasi_menginap' => 'required|numeric|min:1'
        ]);

        // Ambil harga kamar
        $room = RoomType::find($request->room_type_id);
        $harga = $room->price;

        // Hitung total
        $durasi = $request->durasi_menginap;
        $total = $harga * $durasi;

        // Diskon 10% kalau > 3 hari
        $discount = 0;
        if ($durasi > 3) {
            $discount = 10;
            $total = $total * 0.9;
        }

        // Tambah breakfast
        if ($request->breakfast) {
            $total = $total + (80000 * $durasi);
        }

        // Simpan ke database
        Booking::create([
            'nama_pemesan' => $request->nama_pemesan,
            'jenis_kelamin' => $request->jenis_kelamin,
            'nomor_identitas' => $request->nomor_identitas,
            'room_type_id' => $request->room_type_id,
            'harga' => $harga,
            'tanggal_pesan' => $request->tanggal_pesan,
            'durasi_menginap' => $durasi,
            'breakfast' => $request->breakfast ? 1 : 0,
            'discount' => $discount,
            'total_bayar' => $total
        ]);

        return redirect('/booking-list')->with('success', 'Pemesanan berhasil!');
    }

    // Halaman daftar pemesanan
    public function index()
    {
        $bookings = Booking::with('roomType')->get();
        return view('booking-list', compact('bookings'));
    }
}
