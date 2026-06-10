<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;
use App\Models\Photo;
use App\Models\Album;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function index()
    {
        //
    }

    public function create(Request $request)
{
    $album = Album::findOrFail(
        $request->album
    );

    return view(
        'photos.create',
        compact('album')
    );
}

    public function store(Request $request)
{
    $request->validate([
        'album_id' => 'required',
        'title' => 'required|max:255',
        'description' => 'nullable',
        'image' => 'required|image'
    ]);

    $path = $request
        ->file('image')
        ->store('photos', 'public');

    Photo::create([
        'album_id' => $request->album_id,
        'title' => $request->title,
        'description' => $request->description,
        'image' => $path
    ]);

    return redirect()->route(
        'albums.photos',
        $request->album_id
    );
}

    public function show(Photo $photo)
    {
        //
    }

    public function edit(Photo $photo)
    {
        //
    }

    public function update(Request $request, Photo $photo)
    {
        //
    }

   public function destroy(Photo $photo)
{
    $photo->delete();

    return back();
}

    public function albumPhotos($albumId)
    {
        $album = Album::findOrFail($albumId);

        $photos = $album->photos;

        return view(
            'photos.index',
            compact('album', 'photos')
        );
    }
}