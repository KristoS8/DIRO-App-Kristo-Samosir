<?php

namespace App\Http\Controllers;

use App\Models\Court;
use App\Models\Timeslot;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function store(Request $request){
        $validatedData = $request->validate([
            'name' => 'required|max:100',
            'gender' => 'required|max:100',
            'phone' => 'required|max:100',
            'reservationDate' => 'required|date',
            'timeSlot' => 'required|exists:timeslots,id',
            'court' => 'required|exists:courts,id',
        ]);

        $exists = Reservation::where('reservation_date', $validatedData['reservationDate'])
            ->where('timeslot_id', $validatedData['timeSlot'])
            ->where('court_id', $validatedData['court'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Court sudah dibooking di waktu tersebut.');
        }

        Reservation::create([
            'name' => $validatedData['name'],
            'gender' => $validatedData['gender'],
            'phone' => $validatedData['phone'],
            'reservation_date' => $validatedData['reservationDate'],
            'timeslot_id' => $validatedData['timeSlot'],
            'court_id' => $validatedData['court'],
        ]);

        return redirect('/')->with('success','Reservasi berhasil!');
    }

    public function show(){
        $timeslots = Timeslot::all();
        $courts = Court::all();

    return view('formReservation', compact('timeslots', 'courts'));

    }
    public function update(Request $request){

    }
    public function destroy(Request $request){

    }
    
}
