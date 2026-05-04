@extends('layouts.app')

@section('content')
<main>
    <div class="section-title">
        <h1>لوحة التحكم الإدارية</h1>
    </div>

    <!-- Stats Cards -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 3rem;">
        <div style="background: white; padding: 1.5rem; border-radius: 20px; box-shadow: var(--shadow); text-align: center;">
            <div style="font-size: 2.5rem; font-weight: 700; color: var(--primary);">{{ $stats['stores_count'] }}</div>
            <div style="color: var(--text-muted);">المتاجر</div>
        </div>
        <div style="background: white; padding: 1.5rem; border-radius: 20px; box-shadow: var(--shadow); text-align: center;">
            <div style="font-size: 2.5rem; font-weight: 700; color: var(--accent);">{{ $stats['categories_count'] }}</div>
            <div style="color: var(--text-muted);">التصنيفات</div>
        </div>
        <div style="background: white; padding: 1.5rem; border-radius: 20px; box-shadow: var(--shadow); text-align: center;">
            <div style="font-size: 2.5rem; font-weight: 700; color: #10b981;">{{ $stats['cities_count'] }}</div>
            <div style="color: var(--text-muted);">المدن</div>
        </div>
        <div style="background: white; padding: 1.5rem; border-radius: 20px; box-shadow: var(--shadow); text-align: center;">
            <div style="font-size: 2.5rem; font-weight: 700; color: #6366f1;">{{ $stats['users_count'] }}</div>
            <div style="color: var(--text-muted);">المستخدمين</div>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div style="display: flex; gap: 1rem; margin-bottom: 2rem; border-bottom: 2px solid #e2e8f0; padding-bottom: 1rem; overflow-x: auto;">
        <button onclick="showTab('pending')" class="tab-btn active" id="btn-pending">المتاجر المعلقة</button>
        <button onclick="showTab('stores')" class="tab-btn" id="btn-stores">كل المتاجر</button>
        <button onclick="showTab('categories')" class="tab-btn" id="btn-categories">التصنيفات</button>
        <button onclick="showTab('news')" class="tab-btn" id="btn-news">الأخبار</button>
        <button onclick="showTab('users')" class="tab-btn" id="btn-users">المستخدمين</button>
    </div>

    <!-- Tab Contents -->
    <div id="tab-pending" class="tab-content">
        <div style="background: white; padding: 2rem; border-radius: 24px; box-shadow: var(--shadow);">
            <h2 style="margin-bottom: 1.5rem; color: #ef4444;">متاجر بانتظار الموافقة</h2>
            <table style="width: 100%; border-collapse: collapse; text-align: right;">
                <thead>
                    <tr style="border-bottom: 2px solid #f1f5f9;">
                        <th style="padding: 1rem;">اسم المتجر</th>
                        <th style="padding: 1rem;">التصنيف</th>
                        <th style="padding: 1rem;">المدينة</th>
                        <th style="padding: 1rem;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pending_stores as $store)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 1rem; font-weight: 600;">{{ $store->name }}</td>
                        <td style="padding: 1rem;">{{ $store->category->name }}</td>
                        <td style="padding: 1rem;">{{ $store->city->name }}</td>
                        <td style="padding: 1rem;">
                            <form action="{{ route('admin.stores.approve', $store->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" style="background: #10b981; color: white; border: none; padding: 0.5rem 1rem; border-radius: 10px; cursor: pointer; font-weight: 600;">
                                    موافقة
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="padding: 2rem; text-align: center; color: var(--text-muted);">لا توجد متاجر بانتظار الموافقة.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="tab-stores" class="tab-content" style="display: none;">
        <div style="background: white; padding: 2rem; border-radius: 24px; box-shadow: var(--shadow);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                <h2>إدارة المتاجر</h2>
                <a href="{{ route('stores.create') }}" style="background: var(--primary); color: white; padding: 0.5rem 1rem; border-radius: 10px; text-decoration: none; font-size: 0.875rem;">إضافة متجر</a>
            </div>
            <table style="width: 100%; border-collapse: collapse; text-align: right;">
                <thead>
                    <tr style="border-bottom: 2px solid #f1f5f9;">
                        <th style="padding: 1rem;">الاسم</th>
                        <th style="padding: 1rem;">الحالة</th>
                        <th style="padding: 1rem;">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($all_stores as $store)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 1rem;">{{ $store->name }}</td>
                        <td style="padding: 1rem;">
                            @if($store->is_active)
                                <span style="background: #dcfce7; color: #166534; padding: 0.25rem 0.5rem; border-radius: 50px; font-size: 0.75rem;">نشط</span>
                            @else
                                <span style="background: #fee2e2; color: #991b1b; padding: 0.25rem 0.5rem; border-radius: 50px; font-size: 0.75rem;">معلق</span>
                            @endif
                        </td>
                        <td style="padding: 1rem;">
                            <a href="{{ route('stores.show', $store->slug) }}" style="color: var(--primary); margin-left: 1rem;"><i class="fas fa-eye"></i></a>
                            <a href="#" style="color: var(--text-muted);"><i class="fas fa-edit"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div id="tab-categories" class="tab-content" style="display: none;">
        <div style="background: white; padding: 2rem; border-radius: 24px; box-shadow: var(--shadow);">
            <h2>إدارة التصنيفات</h2>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap: 1rem; margin-top: 1.5rem;">
                @foreach($all_categories as $cat)
                <div style="border: 1px solid #e2e8f0; padding: 1rem; border-radius: 15px; display: flex; justify-content: space-between; align-items: center;">
                    <span><i class="fas fa-{{ $cat->icon }}"></i> {{ $cat->name }}</span>
                    <i class="fas fa-edit" style="color: var(--text-muted); cursor: pointer;"></i>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div id="tab-news" class="tab-content" style="display: none;">
        <div style="background: white; padding: 2rem; border-radius: 24px; box-shadow: var(--shadow);">
            <h2>إدارة الأخبار</h2>
            <table style="width: 100%; border-collapse: collapse; text-align: right; margin-top: 1.5rem;">
                @foreach($all_news as $item)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 1rem;">{{ $item->title }}</td>
                    <td style="padding: 1rem; color: var(--text-muted);">{{ $item->created_at->format('Y-m-d') }}</td>
                    <td style="padding: 1rem; text-align: left;"><i class="fas fa-trash" style="color: #ef4444; cursor: pointer;"></i></td>
                </tr>
                @endforeach
            </table>
        </div>
    </div>

    <div id="tab-users" class="tab-content" style="display: none;">
        <div style="background: white; padding: 2rem; border-radius: 24px; box-shadow: var(--shadow);">
            <h2>المستخدمين</h2>
            <table style="width: 100%; border-collapse: collapse; text-align: right; margin-top: 1.5rem;">
                <thead>
                    <tr style="border-bottom: 2px solid #f1f5f9;">
                        <th style="padding: 1rem;">الاسم</th>
                        <th style="padding: 1rem;">الإيميل</th>
                        <th style="padding: 1rem;">الرتبة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($all_users as $u)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 1rem;">{{ $u->name }}</td>
                        <td style="padding: 1rem;">{{ $u->email }}</td>
                        <td style="padding: 1rem;">
                            @if($u->is_admin)
                                <span style="color: var(--primary); font-weight: 700;">مدير</span>
                            @else
                                <span>عضو</span>
                            @endif
                        </td>
                        <td style="padding: 1rem;">
                            @if($u->is_active)
                                <span style="background: #dcfce7; color: #166534; padding: 0.25rem 0.5rem; border-radius: 50px; font-size: 0.75rem;">نشط</span>
                            @else
                                <span style="background: #fee2e2; color: #991b1b; padding: 0.25rem 0.5rem; border-radius: 50px; font-size: 0.75rem;">معلق</span>
                            @endif
                        </td>
                        <td style="padding: 1rem;">
                            @if(!$u->is_admin)
                            <form action="{{ route('admin.users.toggle', $u->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <button type="submit" style="background: #f1f5f9; border: 1px solid #e2e8f0; padding: 0.25rem 0.5rem; border-radius: 5px; cursor: pointer; font-size: 0.75rem;">
                                    {{ $u->is_active ? 'تعطيل' : 'تنشيط' }}
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</main>

<style>
    .tab-btn {
        background: none;
        border: none;
        padding: 0.75rem 1.5rem;
        font-family: inherit;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        color: var(--text-muted);
        border-radius: 10px;
        transition: all 0.3s;
        white-space: nowrap;
    }
    .tab-btn:hover {
        background: #f1f5f9;
        color: var(--text-main);
    }
    .tab-btn.active {
        background: var(--primary);
        color: white;
    }
</style>

<script>
    function showTab(tabId) {
        // Hide all contents
        document.querySelectorAll('.tab-content').forEach(content => {
            content.style.display = 'none';
        });
        // Remove active class from buttons
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        // Show selected content
        document.getElementById('tab-' + tabId).style.display = 'block';
        // Add active class to button
        document.getElementById('btn-' + tabId).classList.add('active');
    }
</script>
@endsection
