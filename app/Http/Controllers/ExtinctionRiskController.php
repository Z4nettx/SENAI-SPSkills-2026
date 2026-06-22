<?php

namespace App\Http\Controllers;

use App\Models\ExtinctionRisk;
use Illuminate\Http\Request;

class ExtinctionRiskController extends Controller
{
    public function index()
    {
        return ExtinctionRisk::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required'],
            'acronym' => ['required'],
        ]);

        return ExtinctionRisk::create($data);
    }

    public function show(ExtinctionRisk $extinctionRisk)
    {
        return $extinctionRisk;
    }

    public function update(Request $request, ExtinctionRisk $extinctionRisk)
    {
        $data = $request->validate([
            'name' => ['required'],
            'acronym' => ['required'],
        ]);

        $extinctionRisk->update($data);

        return $extinctionRisk;
    }

    public function destroy(ExtinctionRisk $extinctionRisk)
    {
        $extinctionRisk->delete();

        return response()->json();
    }
}
