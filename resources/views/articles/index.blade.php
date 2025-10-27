<!-- articles/index.blade.php -->
@extends('layouts.app')
@section('title', 'Danh sách bài viết')
@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <!-- <x-alert type="success" title="Thành công">
       Test X-Alert Component hẹ hẹ
    </x-alert> -->
    <!-- <a href="{{ route('articles.create') }}" class="inline-block mb-4 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">Tạo bài viết mới</a> -->
    <h2 class="text-2xl font-semibold mb-4">Danh sách bài viết</h2>
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tiêu đề</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ảnh</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Hành động</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($articles as $a)
            <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $a->id }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $a->title }}</td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                    <img src="{{ $a->image_path ? asset('storage/' . $a->image_path) : 'https://via.placeholder.com/150' }}"
                        alt="Ảnh bài viết {{ $a->title }}"
                        class="w-24 h-24 object-cover rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200">
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ route('articles.show', $a->id) }}" class="text-indigo-600 hover:text-indigo-900">Xem</a> |
                    <a href="{{ route('articles.edit', $a->id) }}" class="text-indigo-600 hover:text-indigo-900">Sửa</a> |
                    <form action="{{ route('articles.destroy', $a->id) }}" method="post" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn" onclick="return confirm('Bạn có chắc muốn xóa bài viết này?')">Xoá</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="px-6 py-4 text-center text-sm text-gray-500">Chưa có bài viết.</td>
            </tr>
            @endforelse

        </tbody>
    </table>
</div>

@push('scripts')
<script>
    console.log('Articles index loaded');
</script>
@endpush
@endsection