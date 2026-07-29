<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable =['is_booked','hotel_id', 'price_per_night', 'description', 'image', 'number_guests'];
    
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }
}
