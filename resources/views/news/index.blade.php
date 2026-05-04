@extends('layouts.app')

@section('content')
<main>
    <div class="section-title">
        <h1>أخبار المجتمع المحلي</h1>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 2rem;">
        @forelse($news as $article)
        <article style="background: white; border-radius: 20px; overflow: hidden; box-shadow: var(--shadow);">
            <div style="height: 200px; background: #e2e8f0;">
                @if($article->image)
                    <img src="{{ asset('storage/' . $article->image) }}" alt="{{ $article->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                @endif
            </div>
            <div style="padding: 1.5rem;">
                <div style="font-size: 0.875rem; color: var(--text-muted); margin-bottom: 0.5rem;">{{ $article->published_at ? $article->published_at->format('Y-m-d') : '' }}</div>
                <h2 style="font-size: 1.25rem; margin-bottom: 1rem;">{{ $article->title }}</h2>
                <p style="color: var(--text-muted); margin-bottom: 1.5rem;">{{ Str::limit($article->content, 120) }}</p>
                <a href="#" style="color: var(--primary); font-weight: 700; text-decoration: none;">إقرأ المزيد <i class="fas fa-chevron-left"></i></a>
            </div>
        </article>
        @empty
        <p>لا توجد أخبار حالياً.</p>
        @endforelse
    </div>
</main>
@endsection
