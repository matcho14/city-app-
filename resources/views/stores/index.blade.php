@extends('layouts.app')

@section('content')
<main>
    <div class="section-title">
        <h1>جميع المتاجر</h1>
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
                </div>
            </div>
        </a>
        @endforeach
    </div>

    <div style="margin-top: 2rem;">
        {{ $stores->links() }}
    </div>
</main>
@endsection
