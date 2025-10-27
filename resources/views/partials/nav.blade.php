<!-- nav.blade.php -->
<nav class="bg-gray-800 text-white p-4" aria-label="Main navigation">
    <div class="container mx-auto flex space-x-4">
        <!-- <a href="{{ url('/') }}" class="px-3 py-2 text-white hover:bg-gray-700 rounded" aria-current="{{ request()->is('/') ? 'page' : 'false' }}">Trang chủ</a> -->
        <a href="{{ route('articles.index') }}" class="px-3 py-2 text-white hover:bg-gray-700 rounded" aria-current="{{ request()->is('/') ? 'page' : 'false' }}">Trang chủ</a>
        <a href="{{ route('articles.index') }}" class="px-3 py-2 text-white hover:bg-gray-700 rounded" aria-current="{{ request()->routeIs('articles.index') ? 'page' : 'false' }}">Articles</a>
        <a href="{{ route('articles.create') }}" class="px-3 py-2 text-white hover:bg-gray-700 rounded" aria-current="{{ request()->routeIs('articles.create') ? 'page' : 'false' }}">Tạo bài viết</a>
    </div>
</nav>