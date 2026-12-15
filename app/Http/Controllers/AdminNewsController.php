<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class AdminNewsController extends Controller
{
    // NEWS一覧
    public function index()
    {
        $newsList = News::latest()->get();

        return view('admin.news.index', compact('newsList'));
    }

    // 新規投稿画面
    public function create()
    {
        return view('admin.news.create');
    }

    // NEWS投稿
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['required', 'boolean'],
        ]);

        News::create($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'NEWSを投稿しました。');
    }

    // 編集画面
    public function edit($id)
    {
        $news = News::findOrFail($id);

        return view('admin.news.edit', compact('news'));
    }

    // NEWS更新
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'published_at' => ['nullable', 'date'],
            'is_published' => ['required', 'boolean'],
        ]);

        $news = News::findOrFail($id);
        $news->update($validated);

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'NEWSを更新しました。');
    }

    // NEWS削除
    public function destroy($id)
    {
        $news = News::findOrFail($id);
        $news->delete();

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'NEWSを削除しました。');
    }
}