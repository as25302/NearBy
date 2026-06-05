<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - NearBy</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons@latest/tabler-icons.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333;
            min-height: 100vh;
        }
        nav {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1.5rem 2rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }
        nav h1 {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .nav-right {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        nav a {
            color: white;
            text-decoration: none;
            font-size: 15px;
            font-weight: 500;
            transition: opacity 0.3s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        nav a:hover {
            opacity: 0.8;
        }
        nav select {
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            border: 1px solid rgba(255,255,255,0.3);
            background: rgba(255,255,255,0.1);
            color: white;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s;
        }
        nav select:hover {
            background: rgba(255,255,255,0.2);
        }
        nav select option {
            background: #667eea;
            color: white;
        }
        .container {
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }
        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .btn-danger {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            box-shadow: 0 2px 8px rgba(245, 87, 108, 0.3);
        }
        .btn-danger:hover {
            box-shadow: 0 4px 12px rgba(245, 87, 108, 0.4);
        }
        .btn-secondary {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            box-shadow: 0 2px 8px rgba(79, 172, 254, 0.3);
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .page-header h2 {
            font-size: 28px;
            color: #333;
            margin: 0;
        }
        .alert {
            padding: 1rem 1.5rem;
            margin-bottom: 1.5rem;
            border-radius: 8px;
            border-left: 4px solid;
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border-color: #28a745;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border-color: #dc3545;
        }
        .booking-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 1.5rem;
        }
        .booking-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            border: 1px solid #e0e0e0;
        }
        .booking-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }
        .booking-card-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #f0f0f0;
        }
        .booking-service {
            font-size: 18px;
            font-weight: 700;
            color: #667eea;
        }
        .booking-provider {
            font-size: 14px;
            color: #999;
        }
        .status-badge {
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        .status-completed {
            background: #d4edda;
            color: #155724;
        }
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        .status-confirmed {
            background: #d1ecf1;
            color: #0c5460;
        }
        .booking-details {
            margin: 1rem 0;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            font-size: 14px;
        }
        .detail-label {
            color: #999;
            font-weight: 500;
        }
        .detail-value {
            color: #333;
            font-weight: 600;
        }
        .price {
            font-size: 20px;
            font-weight: 700;
            color: #667eea;
        }
        .booking-actions {
            display: flex;
            gap: 0.75rem;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #f0f0f0;
        }
        .booking-actions .btn {
            flex: 1;
            justify-content: center;
            padding: 0.6rem 1rem;
            font-size: 14px;
        }
        form {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            margin-top: 2rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        form label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: #333;
            font-size: 15px;
        }
        form input, form select, form textarea {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1.5rem;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: inherit;
            font-size: 15px;
            transition: border-color 0.3s;
        }
        form input:focus, form select:focus, form textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        form button {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 16px;
            transition: transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }
        form button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .empty-state i {
            font-size: 48px;
            color: #ddd;
            margin-bottom: 1rem;
            display: block;
        }
        .empty-state p {
            color: #999;
            font-size: 16px;
            margin-bottom: 1.5rem;
        }
        .icon {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <nav>
        <div>
            <h1>📍 NearBy</h1>
        </div>
        <div class="nav-right">
            @auth
                <span style="font-size: 14px;">{{ __('messages.welcome') }}, <strong>{{ auth()->user()->name }}</strong></span>
                <a href="{{ route('bookings.index') }}" class="icon">
                    <i class="ti ti-calendar-event"></i>
                    {{ __('messages.my_bookings') }}
                </a>
                
                <select onchange="window.location.href='?lang=' + this.value">
                    <option value="en" @if(app()->getLocale() === 'en') selected @endif>🇬🇧 English</option>
                    <option value="lv" @if(app()->getLocale() === 'lv') selected @endif>🇱🇻 Latviski</option>
                </select>
                
                <a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="icon">
                    <i class="ti ti-logout"></i>
                    {{ __('messages.logout') }}
                </a>
                <form id="logout-form" action="/logout" method="POST" style="display: none;">
                    @csrf
                </form>
            @else
                <a href="/login" class="icon">
                    <i class="ti ti-login"></i>
                    {{ __('messages.login') }}
                </a>
                <a href="/register" class="icon">
                    <i class="ti ti-user-plus"></i>
                    {{ __('messages.register') }}
                </a>
                
                <select onchange="window.location.href='?lang=' + this.value">
                    <option value="en" @if(app()->getLocale() === 'en') selected @endif>🇬🇧 English</option>
                    <option value="lv" @if(app()->getLocale() === 'lv') selected @endif>🇱🇻 Latviski</option>
                </select>
            @endauth
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">
                <strong>✓ {{ __('messages.success') }}</strong> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <strong>✗ {{ __('messages.error') }}</strong> {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>