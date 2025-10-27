<style>
    .breadcrumb {
        font-size: 14px;
        margin-bottom: 16px;
        color: #555;
    }
    .breadcrumb a {
        text-decoration: none;
        color: #007bff;
    }
    .breadcrumb a:hover {
        text-decoration: underline;
    }
</style>

<div class="breadcrumb">
    <a href="{{ route('articles.index') }}">Trang chủ</a>
    @if (Route::is('articles.create'))
        <span> / Tạo bài viết</span>
    @elseif (Route::is('articles.show'))
        <span> / Chi tiết bài viết</span>
    @elseif (Route::is('articles.edit'))
        <span> / Chỉnh sửa bài viết</span>
    @endif
</div>
