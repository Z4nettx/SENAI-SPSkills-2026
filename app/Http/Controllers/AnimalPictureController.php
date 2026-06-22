<?php

namespace App\Http\Controllers;

use App\Models\AnimalPicture;
use Illuminate\Http\Request;

class AnimalPictureController extends Controller
{
    public function index()
    {
        return AnimalPicture::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'filepath' => ['required'],
            'animal_id' => ['required', 'exists:animals'],
        ]);

        return AnimalPicture::create($data);
    }

    public function show(AnimalPicture $animalPicture)
    {
        return $animalPicture;
    }

    public function update(Request $request, AnimalPicture $animalPicture)
    {
        $data = $request->validate([
            'filepath' => ['required'],
            'animal_id' => ['required', 'exists:animals'],
        ]);

        $animalPicture->update($data);

        return $animalPicture;
    }

    public function destroy(AnimalPicture $animalPicture)
    {
        $animalPicture->delete();

        return response()->json();
    }
}
