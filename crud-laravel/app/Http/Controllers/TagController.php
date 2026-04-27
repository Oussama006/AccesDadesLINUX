<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    private function adminOnly()
    {
        if (auth()->id() !== 1) {
            abort(403, 'Només l\'admin pot gestionar tags.');
        }
    }

    public function index()
    {
        $this->adminOnly();
        $tags = Tag::withCount('cars')->get();
        return view('tags.index', compact('tags'));
    }

    public function create()
    {
        $this->adminOnly();
        return view('tags.create');
    }

    public function store(Request $request)
    {
        $this->adminOnly();
        $data = $request->validate(['name' => 'required|string|max:255|unique:tags,name']);
        Tag::create($data);
        return redirect()->route('tags.index')->with('success', 'Tag creat correctament.');
    }

    public function show(Tag $tag)
    {
        $this->adminOnly();
        return redirect()->route('tags.index');
    }

    public function edit(Tag $tag)
    {
        $this->adminOnly();
        return view('tags.edit', compact('tag'));
    }

    public function update(Request $request, Tag $tag)
    {
        $this->adminOnly();
        $data = $request->validate(['name' => 'required|string|max:255|unique:tags,name,' . $tag->id]);
        $tag->update($data);
        return redirect()->route('tags.index')->with('success', 'Tag actualitzat correctament.');
    }

    public function destroy(Tag $tag)
    {
        $this->adminOnly();
        $tag->cars()->detach();
        $tag->delete();
        return redirect()->route('tags.index')->with('success', 'Tag eliminat correctament.');
    }
}