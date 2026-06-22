<?php

namespace App\Http\Controllers;

use App\Http\Resources\AnimalResource;
use App\Models\Animal;
use App\Models\AnimalPicture;
use App\Models\Category;
use App\Models\ExtinctionRisk;
use App\Models\FeedClass;
use App\Models\Status;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnimalController extends Controller
{
    public function index()
    {
        $animals = Animal::with(['feedClass', 'category', 'extinctionRisk', 'status'])->get();
        return view('animals.index', compact('animals'));
    }

    public function create()
    {
        $extinction_risks = ExtinctionRisk::all();
        $categories = Category::all();
        $status = Status::all();
        $feedClasses = FeedClass::all();

        return view('animals.create', compact('extinction_risks', 'categories', 'status', 'feedClasses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:animals',
            'scientific_name' => 'required|string|unique:animals',
            'description' => 'required|string|max:250',
            'size' => 'required|numeric|min:0.01|max:9999999.99',
            'weight' => 'required|numeric|min:0.01|max:9999999.99',
            'feed_class_id' => 'required', 'exists:feed_classes',
            'category_id' => 'required', 'exists:categories',
            'extinction_risk_id' => 'required', 'exists:extinction_risks',
            'status_id' => 'required', 'exists:statuses',
            'images' => 'required|array',
            'images.*' => 'required|image|max:2048'
        ]);
        $request->merge(['name' => \Str::slug($request->name, '-')]);
        $animal = Animal::create($request->only('name', 'scientific_name', 'description', 'size', 'weight', 'feed_class_id', 'category_id', 'extinction_risk_id', 'status_id'));
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $img) {
                $nameImg = ($index + 1) . "." . $img->getClientOriginalExtension();
                $nameDir = $request->name;
                Storage::disk('public')->makeDirectory($nameDir);
                $path = $img->move($nameDir, $nameImg);
                AnimalPicture::create([
                    'filepath' => $nameDir . '/' . $nameImg,
                    'animal_id' => $animal->id,
                ]);
            }
        }
        return back()->with(['msg' => 'Animal criado com sucesso']);
    }

    public function show(Animal $animal)
    {
        return view('animals.show', compact('animal'));
    }

    public function edit(Animal $animal)
    {
        $extinction_risks = ExtinctionRisk::all();
        $categories = Category::all();
        $status = Status::all();
        $feedClasses = FeedClass::all();
        return view('animals.edit', compact('animal', 'extinction_risks', 'categories', 'status', 'feedClasses'));
    }

    public function update(Request $request, Animal $animal)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:animals',
            'scientific_name' => 'required|string|unique:animals',
            'description' => 'required|string|max:250',
            'size' => 'required|numeric|min:0.01|max:9999999.99',
            'weight' => 'required|numeric|min:0.01|max:9999999.99',
            'feed_class_id' => 'required', 'exists:feed_classes',
            'category_id' => 'required', 'exists:categories',
            'extinction_risk_id' => 'required', 'exists:extinction_risks',
            'status_id' => 'required', 'exists:statuses',
            'images' => 'array',
            'images.*' => 'image|max:2048'
        ]);
        if ($request->hasFile('images')) {
            Storage::disk('public')->deleteDirectory($animal->name);
        }
        $request->merge(['name' => \Str::slug($request->name, '-')]);
        $animal->update($request->only('name', 'scientific_name', 'description', 'size', 'weight', 'feed_class_id', 'category_id', 'extinction_risk_id', 'status_id'));
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $img) {
                $nameImg = $img->getClientOriginalName();
                $nameDir = $request->name;
                Storage::disk('public')->makeDirectory($nameDir);
                $path = $img->move($nameDir, $nameImg);
                AnimalPicture::create([
                    'filepath' => $path,
                    'animal_id' => $animal->id,
                ]);
            }
        }
        return back()->with(['msg' => 'Animal atualizado com sucesso']);

    }

    public function destroy(Animal $animal)
    {
        $animal->images()->delete();
        Storage::disk('public')->deleteDirectory($animal->name);
        $animal->delete();
        return back()->with(['msg' => 'Registro deletado com sucesso']);
    }

    public function indexJson(Request $request)
    {
        $query = Animal::where('status_id', '!=', '2');

        if ($request->has('min_size')) $query->where('size', '>=', $request->min_size);
        if ($request->has('max_size')) $query->where('size', '<=', $request->max_size);
        if ($request->has('min_weight')) $query->where('weight', '>=', $request->min_weight);
        if ($request->has('max_weight')) $query->where('weight', '>=', $request->max_weight);
        if ($request->has('category_id')) $query->where('category_id', '>=', $request->category_id);
        if ($request->has('risk')) $query->where('risk_acronym', '>=', $request->risk);

        $sortBy = $request->query('sort_by', 'desc');
        $query->orderBy('visits', $sortBy);

        $animals = $query->paginate(5);

        return AnimalResource::collection($animals)->additional([
            'pagination' => [
                'current_page' => $animals->currentPage(),
                'total_pages' => $animals->lastPage(),
                'per_page' => $animals->perPage(),
                'next_page_url' => $animals->nextPageUrl(),
                'prev_page_url' => $animals->previousPageUrl(),
            ]
        ]);
    }

    public function showJson($name, Request $request)
    {
        $animal = Animal::where('name', $name)->first();
        $animal->increment('visits');
        return new AnimalResource($animal);

    }

    public function filter($query, $order, Request $request)
    {
        switch ($query) {
            case 'visits':
                if ($order == 'desc') {
                    $animals = Animal::orderByDesc('visits');
                    return view('animals.index', compact('animals'));
                }
                $animals = Animal::orderBy('visits');
                return view('animals.index', compact('animals'));
            case 'status':
                if ($order == 'desc') {
                    $animals = Animal::with('status')->orderByDesc('status')->get();
                    return view('animals.index', compact('animals'));
                }
                $animals = Animal::with('status')->orderBy('status')->get();
                return view('animals.index', compact('animals'));
        }
    }
}
