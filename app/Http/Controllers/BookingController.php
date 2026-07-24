<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Item;
use Carbon\Carbon;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // Display Reservation History
    public function index()
    {
        $bookings = Booking::with('item')
            ->where('user_id', auth()->id())
            ->orderBy('start_date', 'desc')
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    // Store New Reservation
    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $item = Item::findOrFail($request->item_id);

        $overlap = Booking::where('item_id', $item->id)
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_date', [$request->start_date, $request->end_date])
                      ->orWhereBetween('end_date', [$request->start_date, $request->end_date])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_date', '<=', $request->start_date)
                            ->where('end_date', '>=', $request->end_date);
                      });
            })
            ->exists();

        if ($overlap) {
            return back()->withErrors(['booking' => 'Sorry, this gear is already booked for those dates!']);
        }

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $days = max(1, $start->diffInDays($end) + 1);
        $totalPrice = $days * $item->price_per_day;

        Booking::create([
            'user_id' => auth()->id(),
            'item_id' => $item->id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'total_price' => $totalPrice,
            'status' => 'confirmed',
        ]);

        return back()->with('success', "Reservation created! Total cost for {$days} day(s) is \${$totalPrice}");
    }
}