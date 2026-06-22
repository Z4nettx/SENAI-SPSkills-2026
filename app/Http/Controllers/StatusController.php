<?php

namespace App\Http\Controllers;

use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index()
    {
        return Status::all();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required'],
        ]);

        return Status::create($data);
    }

    public function show(Status $status)
    {
        return $status;
    }

    public function update(Request $request, Status $status)
    {
        $data = $request->validate([
            'name' => ['required'],
        ]);

        $status->update($data);

        return $status;
    }

    public function destroy(Status $status)
    {
        $status->delete();

        return response()->json();
    }
}
