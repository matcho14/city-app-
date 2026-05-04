<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Store;
use App\Models\Category;
use App\Models\City;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::with('category', 'city')->where('is_active', true)->paginate(12);
        $categories = Category::all();
        $cities = City::all();
        
        return view('stores.index', compact('stores', 'categories', 'cities'));
    }

    public function create()
    {
        $categories = Category::all();
        $cities = City::all();
        return view('stores.create', compact('categories', 'cities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'city_id' => 'required|exists:cities,id',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
            'phone' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
            'cover_image' => 'nullable|image|max:2048',
        ]);

        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']) . '-' . rand(100, 999);
        $validated['user_id'] = auth()->id();
        $validated['is_active'] = false; // Ensuring it's inactive until approved

        if ($request->hasFile('logo')) {
            $validated['logo'] = $request->file('logo')->store('logos', 'public');
        }

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('covers', 'public');
        }

        $store = Store::create($validated);

        return redirect()->route('stores.show', $store->slug)->with('success', 'تم إضافة المتجر بنجاح!');
    }

    public function show($slug)
    {
        $store = Store::with(['category', 'city', 'products', 'offers'])->where('slug', $slug)->firstOrFail();
        $cities = City::all();
        
        return view('stores.show', compact('store', 'cities'));
    }
}
