<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $documents = Document::with('user')->paginate(10);
        return view('documents.index', compact('documents'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('documents.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_fr' => 'required|string|max:255',
            'file'     => 'required|mimes:pdf,zip,doc,docx|max:5120', // 5MB
        ]);

        $path = $request->file('file')->store('uploads', 'public');

        Document::create([
            'title_en'  => $request->title_en,
            'title_fr'  => $request->title_fr,
            'file_path' => $path,
            'user_id'   => auth()->id(),
        ]);

        return redirect()->route('documents.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Document $document)
    {
        //
    }

    public function edit(Document $document)
    {
        if (auth()->id() !== $document->user_id) abort(403);
        return view('documents.edit', compact('document'));
    }

    public function update(Request $request, Document $document)
    {
        if (auth()->id() !== $document->user_id) abort(403);

        $request->validate([
            'title_en' => 'required|string|max:255',
            'title_fr' => 'required|string|max:255',
        ]);

        $document->update($request->only(['title_en', 'title_fr']));

        return redirect()->route('documents.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Document $document)
    {
        if (auth()->id() !== $document->user_id) {
            abort(403, 'You are not the author.');
        }

        $document->delete();
        return redirect()->back();
    }
}
