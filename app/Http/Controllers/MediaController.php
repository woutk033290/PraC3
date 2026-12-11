<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class MediaController extends Controller
{
    private function mediaMap()
    {
        $map = public_path('media');

        if (!File::exists($map)) {
            File::makeDirectory($map, 0755, true);
        }

        return $map;
    }

    // Alle foto's ophalen
    public function index()
    {
        $map = $this->mediaMap();

        $photos = collect(File::files($map))
            ->filter(function ($file) {
                return in_array(
                    strtolower($file->getExtension()),
                    ['jpg', 'jpeg', 'png', 'gif', 'webp']
                );
            })
            ->sortBy(fn ($file) => $file->getFilename())
            ->values();

        return view('beheer.media', compact('photos'));
    }

    // Foto's uploaden
    public function store(Request $request)
    {
        $request->validate([
            'images' => ['required', 'array', 'min:1'],
            'images.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,gif,webp',
                'max:5120',
            ],
        ]);

        $map = $this->mediaMap();

        foreach ($request->file('images') as $image) {
            $filename = $image->hashName();

            $image->move($map, $filename);
        }

        return redirect()
            ->route('beheer.media')
            ->with('success', 'De fotos zijn succesvol toegevoegd!');
         }
 

     // Foto verwijderen
    public function destroy(string $filename)
    {
        if (basename($filename) !== $filename) {
            abort(404);
        }

        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array(strtolower(pathinfo($filename, PATHINFO_EXTENSION)), $allowedExtensions)) {
            abort(404);
        }

        $path = $this->mediaMap() . DIRECTORY_SEPARATOR . $filename;

        if (!File::exists($path) || !File::isFile($path)) {
            abort(404);
        }

        File::delete($path);

        return redirect()
            ->route('beheer.media')
            ->with('success', 'De foto is verwijderd!');
    }
}