@extends('layouts.app')
@section('title', 'Tạo bài viết mới')
@section('content')
<div class="create-container">
    <h2 class="title">Tạo Bài Viết Mới </h2>

    <form action="{{ route('articles.store') }}" method="POST" enctype="multipart/form-data" class="create-form">
        @csrf
        <div class="form-group">
            <label for="title"> Tiêu đề</label>
            <input type="text" id="title" name="title" placeholder="Nhập tiêu đề bài viết..." value="{{ old('title') }}">
            @error('title') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="body"> Nội dung</label>
            <textarea id="body" name="body" rows="6" placeholder="Viết nội dung bài viết...">{{ old('body') }}</textarea>
            @error('body') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="image"> Ảnh minh họa (tùy chọn)</label>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png">
            @error('image') <p class="error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="submit-btn">
             Lưu Bài Viết
        </button>
    </form>
</div>

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: radial-gradient(circle at 10% 20%, #0f172a 0%, #1e293b 100%);
        color: #f8fafc;
        margin: 0 auto;
        display: block;
    }

    .create-container {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 20px;
        padding: 40px;
        max-width: 600px;
        width: 100%;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        animation: fadeIn 0.8s ease-out;
        margin: 0 auto;
    }

    .title {
        text-align: center;
        font-size: 2rem;
        font-weight: 700;
        background: linear-gradient(90deg, #93c5fd, #f9a8d4, #facc15);
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 30px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    label {
        display: block;
        font-weight: 600;
        color: #cbd5e1;
        margin-bottom: 8px;
    }

    input[type="text"],
    textarea,
    input[type="file"] {
        width: 100%;
        padding: 12px 16px;
        border: none;
        border-radius: 10px;
        background: rgba(255, 255, 255, 0.1);
        color: #f8fafc;
        font-size: 1rem;
        outline: none;
        transition: 0.3s;
    }

    input[type="text"]:focus,
    textarea:focus {
        background: rgba(255, 255, 255, 0.15);
        box-shadow: 0 0 0 2px #38bdf8;
    }

    .submit-btn {
        width: 100%;
        padding: 14px 0;
        border: none;
        border-radius: 12px;
        font-size: 1.1rem;
        font-weight: 600;
        color: #fff;
        background: linear-gradient(135deg, #3b82f6, #9333ea, #f43f5e);
        background-size: 200% 200%;
        animation: gradientShift 4s ease infinite;
        cursor: pointer;
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        transition: transform 0.2s ease;
    }

    .submit-btn:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(147, 51, 234, 0.5);
    }

    .error {
        color: #f87171;
        font-size: 0.9rem;
        margin-top: 4px;
    }

    @keyframes gradientShift {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endsection