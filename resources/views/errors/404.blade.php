<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - {{ __('Not Found') }} - {{ config('app.name', 'BPR System') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 1rem;
        }
        .error-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 1rem;
            padding: 3rem;
            max-width: 500px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
        }
        .error-code {
            font-size: 7rem;
            font-weight: 800;
            background: linear-gradient(135deg, #4e73df, #224abe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: 0.5rem;
        }
        .error-icon {
            font-size: 3rem;
            color: #4e73df;
            margin-bottom: 1rem;
        }
        .error-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 0.75rem;
        }
        .error-message {
            color: #718096;
            font-size: 0.95rem;
            margin-bottom: 2rem;
            line-height: 1.6;
        }
        .search-box {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
        }
        .search-box input {
            flex: 1;
            border: 2px solid #e2e8f0;
            border-radius: 2rem;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s;
        }
        .search-box input:focus {
            border-color: #4e73df;
        }
        .search-box button {
            background: #4e73df;
            border: none;
            color: #fff;
            border-radius: 2rem;
            padding: 0.5rem 1.25rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .search-box button:hover {
            background: #224abe;
        }
        .btn-home {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border: none;
            color: #fff;
            padding: 0.6rem 2rem;
            border-radius: 2rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(78, 115, 223, 0.4);
            color: #fff;
        }
        .quick-links {
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e2e8f0;
        }
        .quick-links a {
            color: #4e73df;
            text-decoration: none;
            font-size: 0.85rem;
            margin: 0 0.5rem;
        }
        .quick-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon">
            <i class="bi bi-emoji-frown"></i>
        </div>
        <div class="error-code">404</div>
        <div class="error-title">{{ __('Page Not Found') }}</div>
        <div class="error-message">
            {{ __('The page you are looking for doesn\'t exist or has been moved.') }}
            {{ __('Try searching or go back to the dashboard.') }}
        </div>

        <div class="search-box">
            <input type="text" id="searchInput" placeholder="{{ __('Search for a page...') }}" onkeypress="if(event.key==='Enter') searchPage()">
            <button onclick="searchPage()"><i class="bi bi-search"></i></button>
        </div>

        <a href="{{ url('/dashboard') }}" class="btn-home">
            <i class="bi bi-house-door-fill"></i> {{ __('Back to Dashboard') }}
        </a>

        <div class="quick-links">
            <a href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-1"></i>{{ __('Dashboard') }}</a>
            @if(Route::has('employees.index'))
                <a href="{{ route('employees.index') }}"><i class="bi bi-people me-1"></i>{{ __('Employees') }}</a>
            @endif
            @if(Route::has('reports.index'))
                <a href="{{ route('reports.index') }}"><i class="bi bi-bar-chart-line me-1"></i>{{ __('Reports') }}</a>
            @endif
        </div>
    </div>

    <script>
        function searchPage() {
            var query = document.getElementById('searchInput').value.trim();
            if (query) {
                window.location.href = '/search?q=' + encodeURIComponent(query);
            }
        }
    </script>
</body>
</html>