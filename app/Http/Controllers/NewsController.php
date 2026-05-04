<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\News;
use App\Models\City;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::latest('published_at')->get();
        $cities = City::all();
        
        return view('news.index', compact('news', 'cities'));
    }
}
