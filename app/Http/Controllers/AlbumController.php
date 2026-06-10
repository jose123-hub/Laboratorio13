<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::where(
            'user_id',
            Auth::id()
        )->get();

        return view(
            'albums.index',
            compact('albums')
        );
    }

    public function create()
    {
        return view('albums.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'description' => 'nullable'
        ]);

        Album::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description
        ]);

        return redirect()
            ->route('albums.index')
            ->with(
                'success',
                'Album created successfully'
            );
    }

    public function show(Album $album)
{
    $photos = $album->photos;

    return view('photos.index', compact('album', 'photos'));
}

    public function edit(Album $album)
{
    return view(
        'albums.edit',
        compact('album')
    );
}

    public function update(Request $request, Album $album)
{
    $request->validate([
        'name' => 'required|max:255',
        'description' => 'nullable'
    ]);

    $album->update([
        'name' => $request->name,
        'description' => $request->description
    ]);

    return redirect()
        ->route('albums.index')
        ->with(
            'success',
            'Album updated successfully'
        );
}

    public function destroy(Album $album)
{
    $album->delete();

    return redirect()
        ->route('albums.index')
        ->with(
            'success',
            'Album deleted successfully'
        );
}
}