<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\spProjectType;
use Illuminate\Support\Facades\Auth;

class SpProjectTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function main()
    {
        $spProjectType = spProjectType::oldest()->get();
        return view('internalTeam.operator.sp.projectType.main', compact('spProjectType'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('internalTeam.operator.sp.projectType.create');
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

        spProjectType::create($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Created']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(spProjectType $spProjectType)
    {
        return view('internalTeam.operator.sp.projectType.edit', compact('spProjectType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, spProjectType $spProjectType)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:pp_categories,name'
        ]);

        $spProjectType->update($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Edited']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(spProjectType $spProjectType)
    {
        $spProjectType->delete();

        return redirect()->route('operator.home')->with(['message' => 'Attribute Deleted']);
    }
}
