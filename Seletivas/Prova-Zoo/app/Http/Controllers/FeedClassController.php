<?php

namespace App\Http\Controllers;

use App\Models\FeedClass;
use Illuminate\Http\Request;

class FeedClassController extends Controller
{
    public function index()
    {
        return FeedClass::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required'],
        ]);

        return FeedClass::create($data);
    }

    public function show(FeedClass $feedClass)
    {
        return $feedClass;
    }

    public function update(Request $request, FeedClass $feedClass)
    {
        $data = $request->validate([
            'name' => ['required'],
        ]);

        $feedClass->update($data);

        return $feedClass;
    }

    public function destroy(FeedClass $feedClass)
    {
        $feedClass->delete();

        return response()->json();
    }
}
