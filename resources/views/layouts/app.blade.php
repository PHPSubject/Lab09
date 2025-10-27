<!-- app.blade.php -->
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Articles')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- <style>
        .flash {
            background: #d1fae5;
            color: #065f46;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        nav a:hover {
            background: #374151;
            border-radius: 0.25rem;
        }
        table tr:hover {
            background: #f9fafb;
        }
        button.delete-btn {
            background: #ef4444;
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 0.25rem;
            border: none;
            cursor: pointer;
        }
        button.delete-btn:hover {
            background: #dc2626;
        }
    </style> -->
    @stack('styles')
</head>
<body class="font-sans leading-normal tracking-normal">
    @include('partials.nav')
    <div class="container mx-auto px-4 py-6 max-w-4xl">
        @if(session('success'))
        <div class="flash" role="alert">{{ session('success') }}</div>
        @endif
        @yield('content')
    </div>
    @include('partials.footer')
    @stack('scripts')
</body>
</html>