<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    private function adminOnly()
    {
        if (auth()->id() !== 1) {
            abort(403, 'Només l\'admin pot gestionar marques.');
        }
    }

    public function index()
    {
        $this->adminOnly();
        $brands = Brand::withCount('cars')->get();
        return view('brands.index', compact('brands'));
    }

    public function create()
    {
        $this->adminOnly();
        return view('brands.create');
    }

    public function store(Request $request)
    {
        $this->adminOnly();
        $data = $request->validate(['name' => 'required|string|max:255|unique:brands,name']);
        Brand::create($data);
        return redirect()->route('brands.index')->with('success', 'Marca creada correctament.');
    }

    public function show(Brand $brand)
    {
        $this->adminOnly();
        return redirect()->route('brands.index');
    }

    public function edit(Brand $brand)
    {
        $this->adminOnly();
        return view('brands.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $this->adminOnly();
        $data = $request->validate(['name' => 'required|string|max:255|unique:brands,name,' . $brand->id]);
        $brand->update($data);
        return redirect()->route('brands.index')->with('success', 'Marca actualitzada correctament.');
    }

    public function destroy(Brand $brand)
    {
        $this->adminOnly();
        $brand->delete();
        return redirect()->route('brands.index')->with('success', 'Marca eliminada correctament.');
    }
}