<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    use HasFactory;

    protected $fillable = ['reservation_id', 'place_number'];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
