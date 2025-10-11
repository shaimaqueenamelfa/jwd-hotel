<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoomType extends Model
{
    protected $fillable = ['name', 'price'];

    // 1 room_type punya banyak booking
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
