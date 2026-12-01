<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::all();
        return view('events.index', compact('events'));   
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('events.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'date' => 'required|date|max:255',
            'start_time' => 'required|time|max:255',
            'end_time' => 'required|time|max:255',
            'type_id' => 'required|integer|max:255',
            'latitude' => 'required|integer|max:255',
            'longitude' => 'required|integer|max:255',
            'district_id' => 'required|integer|max:255',
            'people_quantity' => 'required|integer|max:255',
            'created_by' => 'required|integer|max:255'
        ]);
        Event::create($request->all());
        return view('events.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        $event_show = Event::findorfail($event);
        return view ('events.show', compact('event_show'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string|max:255',
            'date' => 'required|date|max:255',
            'start_time' => 'required|time|max:255',
            'end_time' => 'required|time|max:255',
            'type_id' => 'required|integer|max:255',
            'latitude' => 'required|integer|max:255',
            'longitude' => 'required|integer|max:255',
            'district_id' => 'required|integer|max:255',
            'people_quantity' => 'required|integer|max:255',
            'created_by' => 'required|integer|max:255'
        ]);
        Event::update($request->all());
        return view('events.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        $event->delete();
        return view('events.index');
    }
}
