<?php

namespace App\Http\Controllers\Back;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\SubVariation;
use App\Models\Variation;

class SubVariationController extends Controller
{
    public function index()
    {
        $subVariations = SubVariation::with('variation')->latest()->get();
        return view('back.sub_variation.index', compact('subVariations'));
    }

    public function create()
    {
        $variations = Variation::where('status', 1)->get();
        return view('back.sub_variation.create', compact('variations'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'variation_id' => 'required|exists:variations,id',
            'name' => 'required|string',
            'status' => 'required|boolean',
        ]);

        SubVariation::create($request->only('variation_id', 'name', 'status'));

        return redirect()->route('back.sub-variations.index')->with('success', 'Sub Variation created.');
    }
    public function show()
    {
        $subVariations = SubVariation::with('variation')->latest()->get();
        return view('back.sub_variation.index', compact('subVariations'));
    }

    public function edit(SubVariation $subVariation)
    {
        $variations = Variation::where('status', 1)->get();
        return view('back.sub_variation.edit', compact('subVariation', 'variations'));
    }

    public function update(Request $request, SubVariation $subVariation)
    {
        $request->validate([
            'variation_id' => 'required|exists:variations,id',
            'name' => 'required|string',
            'status' => 'required|boolean',
        ]);

        $subVariation->update($request->only('variation_id', 'name', 'status'));

        return redirect()->route('back.sub-variations.index')->with('success', 'Sub Variation updated.');
    }

    public function destroy(SubVariation $subVariation)
    {
        $subVariation->delete();
        return redirect()->route('back.sub-variations.index')->with('success', 'Sub Variation deleted.');
    }
}
