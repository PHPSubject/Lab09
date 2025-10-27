
@extends('layouts.app')
@section('title', 'Sửa bài viết')
@section('content')
@include('partials.breadcrumb')

<h2 class="text-2xl font-semibold mb-4">Sửa bài viết #{{ $article['id'] }}</h2>

<form action="{{ route('articles.update', $article['id']) }}" 
      method="post" 
      enctype="multipart/form-data">
    @csrf
    @method('PUT')

    {{-- Tiêu đề --}}
    <x-input name="title" label="Tiêu đề" :value="$article['title']" />

    {{-- Nội dung --}}
    <label for="body" class="block mt-4 mb-2 font-medium text-gray-700">Nội dung</label>
    <textarea name="body" id="body" rows="6"
        class="w-full p-2 border border-gray-300 rounded-md focus:ring focus:ring-blue-200">{{ old('body', $article['body']) }}</textarea>
    @error('body')
        <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
    @enderror

    {{-- Ảnh hiện tại --}}
    @if(!empty($article['image_path']))
    <div class="mt-4">
        <p class="text-gray-700 mb-2 font-medium">Ảnh hiện tại:</p>
        <img src="{{ asset('storage/' . $article['image_path']) }}" 
             alt="Ảnh bài viết {{ $article['title'] }}"
             class="w-48 h-48 object-cover rounded-lg shadow">
    </div>
    @endif

    {{-- Upload ảnh mới --}}
    <div class="mt-4">
        <label for="image" class="block mb-2 font-medium text-gray-700">Ảnh mới (nếu muốn thay)</label>
        <input type="file" name="image" id="image" 
               class="block w-full border border-gray-300 rounded-md p-2 cursor-pointer">
        @error('image')
            <div class="text-red-600 mt-1 text-sm">{{ $message }}</div>
        @enderror
    </div>

    {{-- Nút cập nhật --}}
    <button type="submit"
        class="mt-6 bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg">
        Cập nhật
    </button>
</form>
@endsection
