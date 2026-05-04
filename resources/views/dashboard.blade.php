@extends('layouts.app')

@section('content')
<main>
    <div style="max-width: 800px; margin: 0 auto;">
        <div class="section-title">
            <h1>أهلاً بك، {{ auth()->user()->name }}</h1>
        </div>

        @if(!auth()->user()->is_active)
        <div style="background: #fffbeb; border: 1px solid #fef3c7; color: #92400e; padding: 2rem; border-radius: 20px; text-align: center; margin-bottom: 2rem;">
            <i class="fas fa-clock fa-3x" style="margin-bottom: 1rem; opacity: 0.5;"></i>
            <h2 style="margin-bottom: 0.5rem;">حسابك بانتظار المراجعة</h2>
            <p>شكراً لتسجيلك في سيتي App. حسابك حالياً قيد المراجعة من قبل الإدارة، وسيتم تنشيطه قريباً لتتمكن من الوصول لكامل المميزات.</p>
        </div>
        @else
        <div style="background: white; padding: 2rem; border-radius: 20px; box-shadow: var(--shadow); text-align: center;">
            <i class="fas fa-check-circle fa-3x" style="color: #10b981; margin-bottom: 1rem;"></i>
            <h2>حسابك نشط</h2>
            <p>يمكنك الآن البدء في استخدام كافة خدمات سيتي App وإضافة متاجرك الخاصة.</p>
            <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center;">
                <a href="{{ route('stores.create') }}" style="background: var(--primary); color: white; padding: 0.75rem 1.5rem; border-radius: 10px; text-decoration: none; font-weight: 600;">أضف متجرك الأول</a>
                <a href="{{ route('home') }}" style="background: #f1f5f9; color: var(--text-main); padding: 0.75rem 1.5rem; border-radius: 10px; text-decoration: none; font-weight: 600;">تصفح المتاجر</a>
            </div>
        </div>
        @endif
    </div>
</main>
@endsection
