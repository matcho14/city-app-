@extends('layouts.app')

@section('content')
<main>
    <div style="background: var(--white); border-radius: 24px; overflow: hidden; box-shadow: var(--shadow); margin-bottom: 2rem;">
        <div style="height: 300px; background: #e2e8f0;">
            @if($store->cover_image)
                <img src="{{ asset('storage/' . $store->cover_image) }}" alt="{{ $store->name }}" style="width: 100%; height: 100%; object-fit: cover;">
            @endif
        </div>
        <div style="padding: 2rem; display: flex; gap: 2rem; align-items: flex-start; margin-top: -60px;">
            <div style="width: 120px; height: 120px; background: white; border-radius: 20px; padding: 0.5rem; box-shadow: var(--shadow-lg);">
                @if($store->logo)
                    <img src="{{ asset('storage/' . $store->logo) }}" alt="Logo" style="width: 100%; height: 100%; object-fit: contain;">
                @else
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #f1f5f9; color: var(--primary);">
                        <i class="fas fa-store fa-2x"></i>
                    </div>
                @endif
            </div>
            <div style="margin-top: 60px;">
                <h1 style="font-size: 2.5rem; margin-bottom: 0.5rem;">{{ $store->name }}</h1>
                <div style="display: flex; gap: 1.5rem; color: var(--text-muted);">
                    <span><i class="fas fa-tag"></i> {{ $store->category->name }}</span>
                    <span><i class="fas fa-location-dot"></i> {{ $store->address }}</span>
                    <span><i class="fas fa-phone"></i> {{ $store->phone }}</span>
                </div>
            </div>
        </div>
        <div style="padding: 0 2rem 2rem;">
            <p style="font-size: 1.125rem; color: var(--text-main); max-width: 800px;">{{ $store->description }}</p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
        <div>
            <h2 style="margin-bottom: 1.5rem;">المنتجات</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem;">
                @forelse($store->products as $product)
                <div style="background: white; border-radius: var(--radius); padding: 1rem; box-shadow: var(--shadow);">
                    <div style="height: 150px; background: #f1f5f9; border-radius: 8px; margin-bottom: 1rem; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-box fa-2x" style="color: #cbd5e1;"></i>
                    </div>
                    <h3 style="font-size: 1rem; margin-bottom: 0.5rem;">{{ $product->name }}</h3>
                    <div style="font-weight: 700; color: var(--primary);">{{ $product->price }} ج.م</div>
                </div>
                @empty
                <p>لا توجد منتجات حالياً.</p>
                @endforelse
            </div>
        </div>
        <div>
            <h2 style="margin-bottom: 1.5rem;">العروض الحالية</h2>
            @forelse($store->offers as $offer)
            <div style="background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%); color: white; padding: 1.5rem; border-radius: var(--radius); margin-bottom: 1rem;">
                <h3 style="margin-bottom: 0.5rem;">{{ $offer->title }}</h3>
                <p style="font-size: 0.875rem; opacity: 0.9;">{{ $offer->description }}</p>
                @if($offer->discount_percentage)
                <div style="font-size: 1.5rem; font-weight: 700; margin-top: 1rem;">خصم {{ $offer->discount_percentage }}%</div>
                @endif
            </div>
            @empty
            <p>لا توجد عروض حالياً.</p>
            @endforelse
        </div>
    </div>
</main>
@endsection
