@extends('layouts.app')

@section('content')
<main>
    <section class="hero">
        <h1>مدينتك بين ايديك</h1>
        <p>اطلب أكلك، اشتري طلبات البيت، أو دور على أقرب صيدلية.. كل ده في سيتي App</p>
        <div class="search-bar">
            <input type="text" placeholder="بتدور على إيه؟ (مطعم، منتج، خدمة...)">
            <button>بحث</button>
        </div>
    </section>

    <section>
        <div class="section-title">
            <h2>التصنيفات</h2>
            <a href="#" style="color: var(--primary); text-decoration: none; font-weight: 600;">عرض الكل</a>
        </div>
        <div class="categories-grid">
            @foreach($categories as $category)
            <a href="{{ route('stores.index', ['category' => $category->slug]) }}" class="category-card">
                <i class="fas fa-{{ $category->icon }}"></i>
                <div>{{ $category->name }}</div>
            </a>
            @endforeach
        </div>
    </section>

    <section>
        <div class="section-title">
            <h2>أبرز المتاجر في {{ $cities->first()?->name ?? '' }}</h2>
            <a href="{{ route('stores.index') }}" style="color: var(--primary); text-decoration: none; font-weight: 600;">عرض الكل</a>
        </div>
        <div class="stores-grid">
            @foreach($stores as $store)
            <a href="{{ route('stores.show', $store->slug) }}" class="store-card">
                <div class="store-image">
                    @if($store->cover_image)
                        <img src="{{ asset('storage/' . $store->cover_image) }}" alt="{{ $store->name }}">
                    @else
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; background: #e2e8f0; color: #94a3b8;">
                            <i class="fas fa-store fa-3x"></i>
                        </div>
                    @endif
                </div>
                <div class="store-info">
                    <div class="store-category">{{ $store->category->name }}</div>
                    <h3 class="store-name">{{ $store->name }}</h3>
                    <div class="store-meta">
                        <span><i class="fas fa-location-dot"></i> {{ $store->address }}</span>
                        <span><i class="fas fa-star" style="color: #fbbf24;"></i> 4.8</span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    <section style="margin-top: 4rem; background: #fff; padding: 2rem; border-radius: 24px; display: flex; align-items: center; justify-content: space-between; gap: 2rem; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 300px;">
            <h2 style="font-size: 2rem; margin-bottom: 1rem;">أصحاب المحلات</h2>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">عايز توصل لزبائن أكتر؟ سجل محلك دلوقتي في سيتي App وابدأ استقبل طلبات أونلاين بسهولة.</p>
            <button style="background: var(--primary); color: white; border: none; padding: 1rem 2rem; border-radius: 50px; font-weight: 700; cursor: pointer;">أضف متجرك الآن</button>
        </div>
        <div style="flex: 1; min-width: 300px; text-align: center;">
            <i class="fas fa-shop fa-8x" style="color: var(--primary); opacity: 0.1;"></i>
        </div>
    </section>
</main>
@endsection
