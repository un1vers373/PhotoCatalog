<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Photo CRUD')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #121212;
            color: #f3f4f6;
        }
        header {
            background: #18181b;
            border-bottom: 1px solid #27272a;
            padding: 14px 20px;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .nav {
            max-width: 1120px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }
        a {
            color: #60a5fa;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        .container {
            max-width: 1120px;
            margin: 28px auto;
            padding: 0 16px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .page-header h1 {
            margin: 0;
            font-size: clamp(22px, 3vw, 30px);
        }
        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
            flex-wrap: wrap;
        }
        .search-bar input[type="text"] {
            flex: 1 1 240px;
        }
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
        .photo-card {
            background: #1c1c21;
            border: 1px solid #2e2e36;
            border-radius: 14px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            transition: transform 0.15s ease, border-color 0.15s ease;
        }
        .photo-card:hover {
            transform: translateY(-2px);
            border-color: #3f3f4a;
        }
        .photo-box {
            width: 100%;
            aspect-ratio: 16 / 10;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-bottom: 1px solid #2e2e36;
        }
        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .photo-body {
            padding: 16px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }
        .photo-title {
            margin: 0 0 8px;
            font-size: 19px;
            font-weight: 700;
            color: #ffffff;
        }
        .photo-desc {
            margin: 0 0 18px;
            color: #b4b4be;
            font-size: 14px;
            line-height: 1.5;
            flex: 1;
        }
        .photo-actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .pagination-wrap {
            margin-top: 28px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            font-size: 14px;
            color: #b4b4be;
        }
        .pagination-links {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
        }
        .page-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border-radius: 8px;
            background: #1c1c21;
            border: 1px solid #2e2e36;
            color: #e5e7eb;
            font-size: 14px;
            font-weight: 600;
        }
        .page-btn:hover {
            background: #282830;
            text-decoration: none;
        }
        .page-btn.active {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
        }
        .page-btn.disabled {
            opacity: 0.45;
            pointer-events: none;
        }
        .card {
            background: #1c1c21;
            border: 1px solid #2e2e36;
            border-radius: 14px;
            padding: 24px;
            max-width: 440px;
            margin: 0 auto;
        }
        .field {
            margin-bottom: 16px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 14px;
            color: #e5e7eb;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #3f3f46;
            background: #121215;
            color: #ffffff;
            border-radius: 8px;
            font-size: 15px;
            font-family: inherit;
        }
        .checkbox-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        button, .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s ease;
        }
        button:hover, .btn:hover {
            background: #1d4ed8;
            text-decoration: none;
        }
        .btn-secondary {
            background: #2c2c34;
            color: #e5e7eb;
        }
        .btn-secondary:hover {
            background: #3a3a44;
        }
        .btn-danger {
            background: #b91c1c;
            color: #ffffff;
        }
        .btn-danger:hover {
            background: #991b1b;
        }
        .error {
            color: #f87171;
            font-size: 13px;
            margin-top: 4px;
        }
        .errors-box {
            background: rgba(185, 28, 28, 0.15);
            border: 1px solid rgba(248, 113, 113, 0.4);
            color: #fecaca;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
        }
        .alert-success {
            background: rgba(16, 185, 129, 0.14);
            border: 1px solid rgba(52, 211, 153, 0.4);
            color: #a7f3d0;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        @media (max-width: 600px) {
            .container {
                margin: 18px auto;
                padding: 0 12px;
            }
            .photo-actions .btn,
            .photo-actions button {
                flex: 1 1 auto;
            }
        }
    </style>
</head>
<body>
<header>
    <div class="nav">
        <div>
            <strong><a href="{{ route('dashboard') }}">Photo CRUD</a></strong>
        </div>
        <div class="nav-links">
            @auth
                <span>Привет, <strong>{{ auth()->user()->name }}</strong></span>
                <form action="{{ route('logout') }}" method="POST" style="display:inline; margin:0;">
                    @csrf
                    <button type="submit" class="btn-secondary">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}">Вход</a>
                <a href="{{ route('register') }}">Регистрация</a>
            @endauth
        </div>
    </div>
</header>

<main class="container">
    @yield('content')
</main>
</body>
</html>