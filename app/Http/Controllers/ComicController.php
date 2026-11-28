<?php

namespace App\Http\Controllers;

use App\Models\Comic;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class ComicController extends Controller
{
    public function index(Request $request)
    {
        \Illuminate\Support\Facades\DB::enableQueryLog();

        $query = Comic::with('genre');

        $comics = $query->paginate(6)->withQueryString();
        $genres = Genre::all();

        return view('comics.index', compact('comics', 'genres'));
    }

    public function create()
    {
        Gate::authorize('create', Comic::class);

        $genres = Genre::all();

        return view('comics.create', compact('genres'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Comic::class);

        $validated = $request->validate([
            'title'       => 'required|max:100',
            'author'      => 'required|max:100',
            'year'        => 'required|digits:4|integer|min:1000|max:' . date('Y'),
            'price'       => 'required|numeric|min:0',
            'genre_id'    => 'required|exists:genres,id',
            'is_featured' => 'sometimes|boolean',
        ]);

        $validated['is_featured'] = $request->boolean('is_featured');

        Comic::create($validated);
        Gate::authorize('create', Comic::class);

        return redirect()
            ->route('comics.index')
            ->with('success', 'Comic added successfully.');
    }

    public function show(Comic $comic)
    {
        return view('comics.show', ['comic' => $comic]);
    }

    public function edit(Comic $comic)
    {
        Gate::authorize('update', $comic);

        $genres = Genre::all();

        return view('comics.edit', compact('comic', 'genres'));
    }

    public function update(Request $request, Comic $comic)
    {
        Gate::authorize('update', $comic);

        $validated = $request->validate([
            'title'    => 'required|string|max:255',
            'author'   => 'required|string|max:255',
            'genre_id' => 'required|exists:genres,id',
        ]);

        $comic->update($validated);

        Log::info('Comic record updated', [
            'id' => $comic->id,
        ]);

        return redirect()->route('comics.index')->with('success', 'Comic updated successfully!');
    }

    public function destroy(Comic $comic)
    {
        Gate::authorize('delete', $comic);

        abort_if($comic->genre->comics()->count() === 1, 403);

        $comic->delete();

        return redirect()->route('comics.index')->with('success', 'Comic deleted successfully!');
    }

    public function feature()
    {
        $comic = Comic::where('is_featured', true)->first();

        return view('comics.feature', ['comic' => $comic]);
    }
}