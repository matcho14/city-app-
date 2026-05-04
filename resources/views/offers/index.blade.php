@extends('layouts.app')

@section('content')
<main>
    <div class="section-title">
        <h1>أحدث العروض والخصومات</h1>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 1.5rem;">
        @forelse($offers as $offer)
        <div style="background: white; border-radius: 20px; overflow: hidden; box-shadow: var(--shadow); position: relative;">
            <div style="background: var(--primary); color: white; padding: 2rem 1.5rem; text-align: center;">
                <h3 style="font-size: 1.5rem; margin-bottom: 0.5rem;">{{ $offer->title }}</h3>
                <div style="font-size: 2rem; font-weight: 700;">{{ $offer->discount_percentage }}% OFF</div>
            </div>
            <div style="padding: 1.5rem;">
                <p style="color: var(--text-muted); margin-bottom: 1rem;">{{ $offer->description }}</p>
                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <a href="{{ route('stores.show', $offer->store->slug) }}" style="font-weight: 600; text-decoration: none; color: var(--primary);">{{ $offer->store->name }}</a>
                    <span style="font-size: 0.875rem; color: #ef4444; font-weight: 600;"><i class="fas fa-clock"></i> ينتهي قريباً</span>
                </div>
            </div>
        </div>
        @empty
        <p>لا توجد عروض حالياً.</p>
        @endforelse
    </div>
</main>
@endsection
