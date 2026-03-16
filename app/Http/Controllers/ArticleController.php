<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::with('user')->latest()->get();
        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('articles.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title_en'   => 'required|string|max:255',
            'title_fr'   => 'required|string|max:255',
            'content_en' => 'required|string',
            'content_fr' => 'required|string',
        ]);

        Article::create([
            'title_en'   => $request->title_en,
            'title_fr'   => $request->title_fr,
            'content_en' => $request->content_en,
            'content_fr' => $request->content_fr,
            'user_id'    => auth()->id(),
        ]);

        return redirect()->route('articles.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Article $article)
    {
        //
    }

    public function edit(Article $article)
    {
        if (auth()->id() !== $article->user_id) abort(403);
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        if (auth()->id() !== $article->user_id) abort(403);

        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_fr' => 'required|string|max:255',
            'content_en' => 'required|string',
            'content_fr' => 'required|string',
        ]);

        $article->update($request->all());

        return redirect()->route('articles.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Article $article)
    {
        if (auth()->id() !== $article->user_id) {
            abort(403, 'You are not the author.');
        }

        $article->delete();
        return redirect()->back();
    }
}
