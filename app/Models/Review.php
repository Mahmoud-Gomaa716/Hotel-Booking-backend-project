<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'rating',
        'comment',
        'hotel_id',
        'user_id',
    ];
    public function hotel()
    {
        return $this->belongsTo(Hotel::class);
    }

      public function user()
    {
        return $this->belongsTo(User::class);
    }
}
