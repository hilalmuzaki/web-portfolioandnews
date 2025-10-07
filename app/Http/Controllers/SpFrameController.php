<?php

namespace App\Http\Controllers;

use App\Models\spFrame;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SpFrameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function main()
    {
        $spFrame = spFrame::oldest()->get();
        return view('internalTeam.operator.sp.frameRatio.main', compact('spFrame'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('internalTeam.operator.sp.frameRatio.create');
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

        spFrame::create($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Created']);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(spFrame $spFrame)
    {
        return view('internalTeam.operator.sp.frameRatio.edit', compact('spFrame'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, spFrame $spFrame)
    {
        $validatedData = $request->validate([
            'name' => 'required|unique:pp_categories,name'
        ]);

        $spFrame->update($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Attribute Edited']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(spFrame $spFrame)
    {
        $spFrame->delete();

        return redirect()->route('operator.home')->with(['message' => 'Attribute Deleted']);
    }
}
