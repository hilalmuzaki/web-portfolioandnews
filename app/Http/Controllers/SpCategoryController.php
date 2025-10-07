<?php

namespace App\Http\Controllers;

use App\Models\spCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SpCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function main()
    {
        $spCategory = spCategory::oldest()->get();
        return view('internalTeam.operator.sp.category.main', compact('spCategory'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('internalTeam.operator.sp.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:pp_categories,name'
        ]);

        $validatedData['user_id'] = Auth::id();

        spCategory::create($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Created']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(spCategory $spCategory)
    {
        return view('internalTeam.operator.sp.category.edit', compact('spCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, spCategory $spCategory)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:pp_categories,name'
        ]);

        $spCategory->update($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Edited']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(spCategory $spCategory)
    {
        $spCategory->delete();

        return redirect()->route('operator.home')->with(['message' => 'Attribute Deleted']);
    }
}
