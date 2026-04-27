<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Car;
use App\Models\Tag;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;

class CarController extends Controller
{
    use AuthorizesRequests;
    public function index()
    {
        if (auth()->check()) {
            $cars = Car::with('brand', 'tags')->latest()->get();
        } else {
            $cars = Car::with('brand', 'tags')->latest()->take(5)->get();
        }
        return view('cars.index', compact('cars'));
    }

    public function create()
    {
        $this->authorize('create', Car::class);
        $brands = Brand::all();
        $tags   = Tag::all();
        return view('cars.create', compact('brands', 'tags'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Car::class);

        $data = $request->validate([
            'model'    => 'required|string|max:255',
            'power'    => 'required|integer|min:1',
            'year'     => 'required|integer|min:1900|max:' . date('Y'),
            'price'    => 'required|numeric|min:0',
            'brand_id' => 'required|exists:brands,id',
            'tags'     => 'nullable|array',
            'tags.*'   => 'exists:tags,id',
        ]);

        $car = Car::create([
            'model'    => $data['model'],
            'power'    => $data['power'],
            'year'     => $data['year'],
            'price'    => $data['price'],
            'brand_id' => $data['brand_id'],
            'user_id'  => auth()->id(),
        ]);

        if (!empty($data['tags'])) {
            $car->tags()->sync($data['tags']);
        }

        return redirect()->route('cars.index')->with('success', 'Cotxe creat correctament.');
    }

    public function show(Car $car)
    {
        $car->load('brand', 'tags', 'user');
        return view('cars.show', compact('car'));
    }

    public function edit(Car $car)
    {
        $this->authorize('update', $car);
        $brands = Brand::all();
        $tags   = Tag::all();
        return view('cars.edit', compact('car', 'brands', 'tags'));
    }

    public function update(Request $request, Car $car)
    {
        $this->authorize('update', $car);

        $data = $request->validate([
            'model'    => 'required|string|max:255',
            'power'    => 'required|integer|min:1',
            'year'     => 'required|integer|min:1900|max:' . date('Y'),
            'price'    => 'required|numeric|min:0',
            'brand_id' => 'required|exists:brands,id',
            'tags'     => 'nullable|array',
            'tags.*'   => 'exists:tags,id',
        ]);

        $car->update([
            'model'    => $data['model'],
            'power'    => $data['power'],
            'year'     => $data['year'],
            'price'    => $data['price'],
            'brand_id' => $data['brand_id'],
        ]);

        $car->tags()->sync($data['tags'] ?? []);

        return redirect()->route('cars.index')->with('success', 'Cotxe actualitzat correctament.');
    }

    public function destroy(Car $car)
    {
        $this->authorize('delete', $car);
        $car->tags()->detach();
        $car->delete();
        return redirect()->route('cars.index')->with('success', 'Cotxe eliminat correctament.');
    }
}