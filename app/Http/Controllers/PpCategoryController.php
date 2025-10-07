<?php

namespace App\Http\Controllers;

use App\Models\ppCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PpCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function main()
    {
        $ppCategory = ppCategory::oldest()->get();
        return view('internalTeam.operator.pp.category.main', compact('ppCategory'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('internalTeam.operator.pp.category.create');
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

        ppCategory::create($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Created']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ppCategory $ppCategory)
    {
        return view('internalTeam.operator.pp.category.edit', compact('ppCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ppCategory $ppCategory)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:pp_categories,name'
        ]);

        $ppCategory->update($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Edited']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ppCategory $ppCategory)
    {
        $ppCategory->delete();

        return redirect()->route('operator.home')->with(['message' => 'Attribute Deleted']);
    }
}
