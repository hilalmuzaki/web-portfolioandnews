<?php

namespace App\Http\Controllers;

use App\Models\saSportsType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SaSportsTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function main()
    {
        $saSportsType = saSportsType::oldest()->get();
        return view('internalTeam.operator.sa.sportsType.main', compact('saSportsType'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('internalTeam.operator.sa.sportsType.create');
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

        saSportsType::create($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Created']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(saSportsType $saSportsType)
    {
        return view('internalTeam.operator.sa.sportsType.edit', compact('saSportsType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, saSportsType $saSportsType)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:pp_categories,name'
        ]);

        $saSportsType->update($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Edited']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(saSportsType $saSportsType)
    {
        $saSportsType->delete();

        return redirect()->route('operator.home')->with(['message' => 'Attribute Deleted']);
    }
}
