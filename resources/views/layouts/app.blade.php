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
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Arial, sans-serif;
            background: #f8f9fa;
            color: #2c3e50;
            line-height: 1.6;
        }
        
        nav {
            background: white;
            border-bottom: 1px solid #e0e0e0;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        nav h1 {
            font-size: 24px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }
        
        .nav-right {
            display: flex;
            align-items: center;
            gap: 2rem;
        }
        
        nav a {
            color: #2c3e50;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }
        
        nav a:hover {
            color: #3498db;
        }
        
        nav select {
            padding: 0.5rem 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            background: white;
            color: #2c3e50;
            cursor: pointer;
            font-size: 14px;
        }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 2rem;
        }
        
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }
        
        .page-header h2 {
            font-size: 32px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        .btn {
            background: #3498db;
            color: white;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 500;
            font-size: 14px;
            transition: background 0.2s;
        }
        
        .btn:hover {
            background: #2980b9;
        }
        
        .btn-danger {
            background: #e74c3c;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        .btn-secondary {
            background: #95a5a6;
        }
        
        .btn-secondary:hover {
            background: #7f8c8d;
        }
        
        .alert {
            padding: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 6px;
            border-left: 4px solid;
        }
        
        .alert-success {
            background: #d5f4e6;
            color: #27ae60;
            border-color: #27ae60;
        }
        
        .alert-error {
            background: #fadbd8;
            color: #e74c3c;
            border-color: #e74c3c;
        }
        
        .card {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 1px solid #e0e0e0;
        }
        
        .card h3 {
            font-size: 18px;
            margin-bottom: 1rem;
            color: #2c3e50;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }
        
        table th {
            background: #f8f9fa;
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #e0e0e0;
            font-size: 14px;
        }
        
        table td {
            padding: 1rem;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }
        
        table tr:hover {
            background: #f8f9fa;
        }
        
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 2rem;
        }
        
        .stat-box {
            background: white;
            padding: 1.5rem;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }
        
        .stat-label {
            font-size: 12px;
            color: #7f8c8d;
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: #3498db;
        }
        
        form {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
        }
        
        form label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            font-size: 14px;
        }
        
        form input,
        form select,
        form textarea {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1.5rem;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: inherit;
            font-size: 14px;
        }
        
        form input:focus,
        form select:focus,
        form textarea:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        form button {
            background: #3498db;
            color: white;
            padding: 0.75rem 2rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
        }
        
        form button:hover {
            background: #2980b9;
        }

        /* Booking cards */
        .booking-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.25rem;
        }

        .booking-card {
            background: white;
            border-radius: 10px;
            border: 1px solid #e0e0e0;
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .booking-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
        }

        .booking-service {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
        }

        .booking-provider {
            font-size: 13px;
            color: #7f8c8d;
            margin-top: 0.25rem;
        }

        .booking-details {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 0.75rem;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
        }

        .detail-label {
            color: #7f8c8d;
        }

        .detail-value {
            font-weight: 500;
            color: #2c3e50;
        }

        .price {
            font-weight: 700;
            color: #3498db;
            font-size: 15px;
        }

        .booking-actions {
            display: flex;
            gap: 0.5rem;
        }

        .booking-actions .btn {
            flex: 1;
            justify-content: center;
            padding: 0.5rem;
            font-size: 13px;
        }

        /* Status badges */
        .status-badge {
            font-size: 11px;
            font-weight: 600;
            padding: 0.25rem 0.6rem;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .status-pending   { background: #fef9e7; color: #f39c12; }
        .status-confirmed { background: #eaf4fb; color: #2980b9; }
        .status-completed { background: #eafaf1; color: #27ae60; }
        .status-cancelled { background: #fdedec; color: #e74c3c; }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #7f8c8d;
        }

        .empty-state i {
            font-size: 48px;
            display: block;
            margin-bottom: 1rem;
        }

        .empty-state p {
            margin-bottom: 1.5rem;
            font-size: 16px;
        }
    </style>
</head>
<body>
    <nav>
        <div>
            <h1>NearBy</h1>
        </div>
        <div class="nav-right">
            @auth
                <span style="font-size: 14px; color: #7f8c8d;">{{ auth()->user()->name }}</span>
                
                <a href="{{ route('bookings.index') }}">{{ __('messages.my_bookings') }}</a>

                @if(auth()->user()->role === 'owner')
                    <a href="{{ route('business.dashboard') }}">{{ __('messages.dashboard') }}</a>
                @elseif(auth()->user()->role === 'provider')
                    <a href="{{ route('provider.dashboard') }}">{{ __('messages.my_schedule') }}</a>
                @endif
                
                <select onchange="window.location.href='?lang=' + this.value">
                    <option value="en" @if(app()->getLocale() === 'en') selected @endif>English</option>
                    <option value="lv" @if(app()->getLocale() === 'lv') selected @endif>Latviski</option>
                </select>
                
                <a href="/logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">{{ __('messages.logout') }}</a>
                <form id="logout-form" action="/logout" method="POST" style="display: none;">
                    @csrf
                </form>
            @else
                <a href="/login">{{ __('messages.login') }}</a>
                <a href="/register">{{ __('messages.register') }}</a>
                
                <select onchange="window.location.href='?lang=' + this.value">
                    <option value="en" @if(app()->getLocale() === 'en') selected @endif>English</option>
                    <option value="lv" @if(app()->getLocale() === 'lv') selected @endif>Latviski</option>
                </select>
            @endauth
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>