<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'user_id',
        'equipment_id',
        'datum_od',
        'datum_do',
        'ucel',
        'stav',
        'poznamka',
    ];

    protected $casts = [
        'datum_od' => 'date',
        'datum_do' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }
}