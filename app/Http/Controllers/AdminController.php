<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Store;
use App\Models\Category;
use App\Models\City;
use App\Models\User;
use App\Models\News;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'stores_count' => Store::count(),
            'categories_count' => Category::count(),
            'cities_count' => City::count(),
            'users_count' => User::count(),
        ];

        $recent_stores = Store::latest()->take(5)->get();
        $pending_stores = Store::where('is_active', false)->get();
        $all_stores = Store::with('category', 'city')->get();
        $all_categories = Category::all();
        $all_news = News::all();
        $all_users = User::all();
        
        return view('admin.dashboard', compact('stats', 'recent_stores', 'pending_stores', 'all_stores', 'all_categories', 'all_news', 'all_users'));
    }

    public function approve(Store $store)
    {
        $store->update(['is_active' => true]);
        return back()->with('success', 'تم تفعيل المتجر بنجاح!');
    }

    public function toggleUserStatus(User $user)
    {
        $user->update(['is_active' => !$user->is_active]);
        return back()->with('success', 'تم تحديث حالة المستخدم بنجاح!');
    }
}
