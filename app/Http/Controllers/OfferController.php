<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Offer;
use App\Models\City;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::with('store')->where('expires_at', '>', now())->orWhereNull('expires_at')->get();
        $cities = City::all();
        
        return view('offers.index', compact('offers', 'cities'));
    }
}
