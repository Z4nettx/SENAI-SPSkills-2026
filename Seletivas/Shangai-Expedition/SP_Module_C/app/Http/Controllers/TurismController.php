<?php

namespace App\Http\Controllers;

use App\Models\Turism;
use Illuminate\Http\Request;

class TurismController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view ('turism.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('turism.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|Turism|max:255',
            'description' => 'required|Turism|max:255',
            'latitude' => 'required|numeric|max:255',
            'longitude' => 'required|numeric|max:255',
            'district_id' => 'required|integer|max:255',
            'category_id' => 'required|integer|max:255',
            'created_by' => 'required|integer|max:255'
        ]);
        Turism::create($request->all());
        return view ('turism.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Turism $turism)
    {
        Turism::findorfail($turism);
        return view ()
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Turism $turism)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Turism $turism)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Turism $turism)
    {
        //
    }
}
