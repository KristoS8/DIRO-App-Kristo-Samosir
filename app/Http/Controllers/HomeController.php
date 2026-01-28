<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function show() {
        $reservation = Reservation::all();

    return view('index', compact('reservation'));
    }
}
