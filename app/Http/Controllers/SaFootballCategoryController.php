<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\saFootballCategory;
use Illuminate\Support\Facades\Auth;

class SaFootballCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function main()
    {
        $saFootballCategory = saFootballCategory::oldest()->get();
        return view('internalTeam.operator.sa.footballCategory.main', compact('saFootballCategory'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('internalTeam.operator.sa.Footballcategory.create');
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

        saFootballCategory::create($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Created']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(saFootballCategory $saFootballCategory)
    {
        return view('internalTeam.operator.sa.Footballcategory.edit', compact('saFootballCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, saFootballCategory $saFootballCategory)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:pp_categories,name'
        ]);

        $saFootballCategory->update($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Edited']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(saFootballCategory $saFootballCategory)
    {
        $saFootballCategory->delete();

        return redirect()->route('operator.home')->with(['message' => 'Attribute Deleted']);
    }
}
