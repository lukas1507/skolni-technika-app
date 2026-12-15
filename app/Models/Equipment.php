<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table = 'equipments';

    protected $fillable = [
        'nazev',
        'inventarni_cislo',
        'kategorie',
        'stav',
        'umisteni',
        'popis',
    ];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}