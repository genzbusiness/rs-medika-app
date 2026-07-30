<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InpatientRoom extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_name',
        'room_class',
        'total_beds',
        'occupied_beds',
        'price_per_night',
        'status',
        'description',
    ];

    public function availableBeds(): int
    {
        return max(0, $this->total_beds - $this->occupied_beds);
    }
}
