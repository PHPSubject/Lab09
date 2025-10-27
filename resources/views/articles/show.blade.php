@include('partials.breadcrumb')
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>{{ $article['title'] }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6fb;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 32px;
        }
        .article-image {
            width: 100%;
            height: 450px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 24px;
        }
        .article-title {
            font-size: 2.2rem;
            font-weight: bold;
            color: #2d3a4a;
            margin-bottom: 12px;
        }
        .article-body {
            font-size: 1.15rem;
            color: #444;
            line-height: 1.7;
            margin-bottom: 24px;
        }
        .back-link {
            display: inline-block;
            padding: 8px 18px;
            background: #2d7cf0;
            color: #fff;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.2s;
        }
        .back-link:hover {
            background: #195bb5;
        }
    </style>
</head>
<body>
    <div class="container">
        <img src="{{ asset('storage/' . $article->image_path) }}" alt="{{ $article->title }}" class="article-image">

        <div class="article-title">{{ $article['title'] }}</div>
        <div class="article-body">{{ $article['body'] }}</div>
        <a href="{{ route('articles.index') }}" class="back-link">← Quay lại danh sách</a>
    </div>
</body>
</html>

