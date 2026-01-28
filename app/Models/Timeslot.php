<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timeslot extends Model
{
    protected $fillable = ['start_time', 'end_time'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
