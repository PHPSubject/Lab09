<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreArticleRequest;

use function Pest\Laravel\json;

class ArticleController extends Controller
{
    
    /**
     * Display a listing of the resource.
     */

    private $articles = [
        ['id' => 1, 'title' => 'Sukhoi Su-57', 'body' => 'Nội dung A', 'image_path' => 'https://i.pinimg.com/736x/14/11/6d/14116d2a1af563ae4290bf371d241ea9.jpg'],

        ['id' => 2, 'title' => 'Lockheed Martin F-22 Raptor', 'body' => 'Nội dung B', 'image_path' => 'https://i.pinimg.com/1200x/f8/14/0c/f8140ce4099f7ed82dd83a083edc57b6.jpg'],

        ['id' => 3, 'title' => 'Kamaz Typhoon K', 'body' => 'Nội dung C', 'image_path' => 'https://i.pinimg.com/736x/f9/c1/e9/f9c1e91386992de6e572fde16cc16efa.jpg'],
        ['id' => 4, 'title' => 'Tupolev TU-160', 'body' => 'Nội dung D', 'image_path' => 'https://i.pinimg.com/736x/2f/c4/63/2fc463f0b830f90580e973fb0bd047a3.jpg'],
        ['id' => 5, 'title' => 'BMPT Terminator', 'body' => 'Nội dung E', 'image_path' => 'https://i.pinimg.com/736x/39/2a/d9/392ad93995943e9fb6eec7da22693928.jpg'],

    ];
    public function index()
    {
        $articles = Article::all();

        if ($articles->isEmpty()) {
            $articles = collect($this->articles); // dữ liệu mẫu
        }

        return view('articles.index', compact('articles'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articles.create');
    }


    public function store(StoreArticleRequest $request)
    {
        $data = $request->validated();
        unset($data['image']);
        // Xử lý ảnh (nếu có)
        if ($request->hasFile('image')) {
            // Lưu vào disk 'public' (đường dẫn: storage/app/public/articles/...)
            $path = $request->file('image')->store('articles', 'public');
            $data['image_path'] = $path; // lưu đường dẫn tương đối
        }
        Article::create($data);
        return redirect()->route('articles.index')
            ->with('success', 'Tạo bài viết thành công');
    }
    /**
     * Display the specified resource.
     */
    // return "Xem chi tiết bài viết ID: " . (int)$id;
    public function show($id)
    {
        $article = Article::findOrFail($id);
        return view('articles.show', compact('article'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $article = Article::findOrFail($id);
        return view('articles.edit', compact('article'));
    }



    /**
     * Update the specified resource in storage.
     */

    public function update(StoreArticleRequest $request, Article $article)
    {
        $data = $request->validated();
        if ($request->hasFile('image')) {
            // Xoá ảnh cũ (nếu có)
            if (!empty($article->image_path) && Storage::disk('public')->exists($article->image_path)) {

                Storage::disk('public')->delete($article->image_path);
            }
            $data['image_path'] = $request->file('image')->store(
                'articles',
                'public'
            );
        }
        $article->update($data);
        return redirect()->route('articles.show', $article)
            ->with('success', 'Cập nhật bài viết thành công');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return redirect()->route('articles.index')
            ->with('success', "Đã xoá bài viết #$id (demo).");
    }
}
