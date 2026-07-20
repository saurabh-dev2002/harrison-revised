<?php

namespace App\Http\Controllers\Back;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Variation;

class VariationController extends Controller
{
    public function index()
    {
        $variations = Variation::latest()->get();
        return view('back.variation.index', compact('variations'));
    }

    public function create()
    {
        return view('back.variation.create');
    }

    public function show()
    {
        $variations = Variation::latest()->get();
        return view('back.variation.index', compact('variations'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:variations,name',
            'status' => 'required|boolean',
        ]);

        Variation::create($request->only('name', 'status'));

        return redirect()->route('back.variations.index')->with('success', 'Variation created successfully.');
    }

    public function edit(Variation $variation)
    {
        return view('back.variation.edit', compact('variation'));
    }

    public function update(Request $request, Variation $variation)
    {
        $request->validate([
            'name' => 'required|string|unique:variations,name,' . $variation->id,
            'status' => 'required|boolean',
        ]);

        $variation->update($request->only('name', 'status'));

        return redirect()->route('back.variations.index')->with('success', 'Variation updated successfully.');
    }

    public function destroy(Variation $variation)
    {
        $variation->delete();
        return redirect()->route('back.variations.index')->with('success', 'Variation deleted successfully.');
    }
}
