<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'nama_pemesan',
        'jenis_kelamin',
        'nomor_identitas',
        'room_type_id',
        'harga',
        'tanggal_pesan',
        'durasi_menginap',
        'breakfast',
        'discount',
        'total_bayar'
    ];

    // 1 booking punya 1 room_type
    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }
}
