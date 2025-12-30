<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    // PUBLIC: list all articles
    public function index()
    {
        $articles = Article::all();
        return view('articles', compact('articles'));
    }

    // PUBLIC: show single article
    public function show($id)
    {
        $article = Article::findOrFail($id);
        return view('article', compact('article'));
    }

    // ADMIN: dashboard with create/edit in one page
    public function dashboard(Request $request)
    {
        $articles = Article::all();
        $editArticle = null;

        if ($request->has('edit')) {
            $editArticle = Article::find($request->edit);
        }

        return view('dashboard', compact('articles', 'editArticle'));
    }

    // ADMIN: store new article
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        Article::create($validated);

        return redirect('/dashboard')->with('success', 'Article created successfully.');
    }

    // ADMIN: update article
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title'   => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        $article = Article::findOrFail($id);
        $article->update($validated);

        return redirect('/dashboard')->with('success', 'Article updated successfully.');
    }

    // ADMIN: delete article
    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();

        return redirect('/dashboard')->with('success', 'Article deleted successfully.');
    }
}