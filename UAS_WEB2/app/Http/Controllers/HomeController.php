<?php

namespace App\Http\Controllers;

use App\Models\Rank;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        $ranks   = Rank::orderBy('order_index')->get();
        $reviews = Review::with(['customer', 'joki'])
            ->latest()
            ->take(6)
            ->get();

        return view('welcome', compact('ranks', 'reviews'));
    }
}
