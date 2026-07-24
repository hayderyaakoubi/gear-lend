<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Item;

class ItemController extends Controller
{
    public function index()
    {
        $items = Item::all();
        $myBookings = Booking::with('item')
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', compact('items', 'myBookings'));
    }
}