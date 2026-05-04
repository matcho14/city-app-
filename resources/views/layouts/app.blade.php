<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سيتي App - كل خدمات مدينتك في مكان واحد</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&family=Cairo:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --accent: #f59e0b;
            --background: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --white: #ffffff;
            --shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
            --radius: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Cairo', 'Outfit', sans-serif;
            background-color: var(--background);
            color: var(--text-main);
            line-height: 1.6;
        }

        header {
            background: var(--white);
            box-shadow: var(--shadow);
            padding: 1rem 2rem;
            position: sticky;
            top: 0;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        nav {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        nav a {
            text-decoration: none;
            color: var(--text-main);
            font-weight: 600;
            transition: color 0.3s;
        }

        nav a:hover {
            color: var(--primary);
        }

        .city-selector {
            background: #f1f5f9;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-weight: 600;
        }

        main {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        footer {
            background: #1e293b;
            color: var(--white);
            padding: 3rem 2rem;
            margin-top: 4rem;
        }

        .footer-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
        }

        .footer-logo {
            color: var(--white);
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            display: block;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: var(--white);
            padding: 4rem 2rem;
            border-radius: 24px;
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.25rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto 2rem;
        }

        .search-bar {
            background: var(--white);
            padding: 0.5rem;
            border-radius: 50px;
            display: flex;
            max-width: 500px;
            margin: 0 auto;
            box-shadow: var(--shadow-lg);
        }

        .search-bar input {
            border: none;
            padding: 0.75rem 1.5rem;
            flex-grow: 1;
            border-radius: 50px;
            outline: none;
            font-size: 1rem;
        }

        .search-bar button {
            background: var(--accent);
            color: var(--white);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            cursor: pointer;
            font-weight: 700;
        }

        /* Categories */
        .section-title {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .categories-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 3rem;
        }

        .category-card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: var(--radius);
            text-align: center;
            box-shadow: var(--shadow);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
        }

        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .category-card i {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 0.75rem;
        }

        /* Stores Grid */
        .stores-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .store-card {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s;
            text-decoration: none;
            color: inherit;
        }

        .store-card:hover {
            transform: translateY(-5px);
        }

        .store-image {
            height: 180px;
            background: #e2e8f0;
            position: relative;
        }

        .store-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .store-info {
            padding: 1.25rem;
        }

        .store-category {
            font-size: 0.875rem;
            color: var(--primary);
            font-weight: 600;
            margin-bottom: 0.25rem;
        }

        .store-name {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .store-meta {
            display: flex;
            gap: 1rem;
            color: var(--text-muted);
            font-size: 0.875rem;
        }

        @media (max-width: 768px) {
            header {
                padding: 1rem;
            }
            nav {
                display: none;
            }
            .hero h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <a href="{{ route('home') }}" class="logo">
            <i class="fas fa-city"></i>
            سيتي App
        </a>
        <nav>
            <a href="{{ route('home') }}">الرئيسية</a>
            <a href="{{ route('offers.index') }}">العروض</a>
            <a href="{{ route('news.index') }}">الأخبار</a>
            
            @auth
                <a href="{{ route('dashboard') }}">لوحة التحكم</a>
                <a href="{{ route('stores.create') }}" style="color: var(--accent);">أضف متجرك</a>
                @can('admin')
                    <a href="{{ route('admin.dashboard') }}" title="إدارة النظام"><i class="fas fa-user-shield"></i></a>
                @endcan
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" style="background: none; border: none; font-family: inherit; font-weight: 600; cursor: pointer; color: var(--text-main);">خروج</button>
                </form>
            @else
                <a href="{{ route('login') }}">دخول</a>
                <a href="{{ route('register') }}" style="background: var(--primary); color: white; padding: 0.5rem 1.25rem; border-radius: 50px;">سجل الآن</a>
            @endauth
        </nav>
        <div class="city-selector">
            <i class="fas fa-location-dot"></i>
            <span>{{ $cities->first()?->name ?? 'اختر المدينة' }}</span>
            <i class="fas fa-chevron-down"></i>
        </div>
    </header>

    @if(session('success'))
        <div style="max-width: 1200px; margin: 1rem auto; padding: 1rem; background: #dcfce7; color: #166534; border-radius: 10px; text-align: center;">
            {{ session('success') }}
        </div>
    @endif

    @yield('content')

    <footer>
        <div class="footer-grid">
            <div>
                <span class="footer-logo">سيتي App</span>
                <p>مدينتك بين ايديك. كل الخدمات اللي محتاجها في تطبيق واحد.</p>
            </div>
            <div>
                <h4>روابط سريعة</h4>
                <p><a href="#" style="color: white">من نحن</a></p>
                <p><a href="#" style="color: white">اتصل بنا</a></p>
                <p><a href="#" style="color: white">أضف متجرك</a></p>
            </div>
            <div>
                <h4>تواصل معنا</h4>
                <p><i class="fab fa-facebook"></i> فيسبوك</p>
                <p><i class="fab fa-instagram"></i> انستجرام</p>
            </div>
        </div>
        <div style="text-align: center; margin-top: 2rem; opacity: 0.6; font-size: 0.875rem;">
            &copy; {{ date('Y') }} سيتي App. جميع الحقوق محفوظة.
        </div>
    </footer>
</body>
</html>
