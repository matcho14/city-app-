<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Category;
use App\Models\Store;
use App\Models\City;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $stores = Store::with('category', 'city')->where('is_active', true)->take(6)->get();
        $cities = City::all();
        
        return view('home', compact('categories', 'stores', 'cities'));
    }
}
