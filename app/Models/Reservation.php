<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'name',
        'gender',
        'phone',
        'reservation_date',
        'timeslot_id',
        'court_id'
    ];

    public function timeslot()
    {
        return $this->belongsTo(Timeslot::class);
    }

    public function court()
    {
        return $this->belongsTo(Court::class);
    }
}
