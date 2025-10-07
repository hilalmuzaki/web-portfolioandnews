<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\saBasketballCategory;
use Illuminate\Support\Facades\Auth;

class SaBasketballCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function main()
    {
        $saBasketballCategory = saBasketballCategory::oldest()->get();
        return view('internalTeam.operator.sa.basketballCategory.main', compact('saBasketballCategory'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('internalTeam.operator.sa.basketballCategory.create');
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

        saBasketballCategory::create($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Created']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(saBasketballCategory $saBasketballCategory)
    {
        return view('internalTeam.operator.sa.basketballCategory.edit', compact('saBasketballCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, saBasketballCategory $saBasketballCategory)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:pp_categories,name'
        ]);

        $saBasketballCategory->update($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Edited']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(saBasketballCategory $saBasketballCategory)
    {
        $saBasketballCategory->delete();

        return redirect()->route('operator.home')->with(['message' => 'Attribute Deleted']);
    }
}
