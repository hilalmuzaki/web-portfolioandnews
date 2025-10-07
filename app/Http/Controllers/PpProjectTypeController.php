<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ppProjectType;
use Illuminate\Support\Facades\Auth;

class PpProjectTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function main()
    {
        $ppProjectType = ppProjectType::oldest()->get();
        return view('internalTeam.operator.pp.projectType.main', compact('ppProjectType'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('internalTeam.operator.pp.projectType.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:pp_project_types,name'
        ]);

        $validatedData['user_id'] = Auth::id();

        ppProjectType::create($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Created']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ppProjectType $ppProjectType)
    {
        return view('internalTeam.operator.pp.projectType.edit', compact('ppProjectType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ppProjectType $ppProjectType)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:pp_project_types,name'
        ]);

        $ppProjectType->update($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Edited']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ppProjectType $ppProjectType)
    {
        $ppProjectType->delete();

        return redirect()->route('operator.home')->with(['message' => 'Attribute Deleted']);
    }
}
