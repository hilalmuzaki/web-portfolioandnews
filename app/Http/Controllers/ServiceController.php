<?php

namespace App\Http\Controllers;

use App\Models\service;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ServiceController extends Controller
{
    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(service::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }

    /**
     * Display a listing of the resource.
     */
    public function main()
    {
        $service = service::latest()->get();
        return view('internalTeam.operator.service.main', compact('service'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('internalTeam.operator.service.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'thumbnail' => 'required|image',
            'title' => 'required',
            'slug' => 'required|unique:services,slug',
            'description' => 'required',
            'price' => 'nullable'
        ]);

        $path = $request->file('thumbnail')->store('thumbnails', 'public');
        $validatedData['thumbnail'] = $path;

        $validatedData['user_id'] = Auth::id();
        service::create($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Service Created']);
    }

    /**
     * Display the specified resource.
     */
    public function show(service $service)
    {
        return view('internalTeam.operator.service.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(service $service)
    {
        return view('internalTeam.operator.service.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, service $service)
    {
        $validatedData = $request->validate([
            'thumbnail' => 'nullable|image',
            'title' => 'required',
            'slug' => 'required|unique:services,slug' . $service->id,
            'description' => 'required',
            'price' => 'nullable'
        ]);

        if ($request->hasFile('thumbnail')) {
            Storage::disk('public')->delete($service->thumbnail);
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $validatedData['thumbnail'] = $path;
        }

        $service->update($validatedData);

        return redirect()->route('operator.home')->with(['message' => 'Service Edited']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(service $service)
    {
        $service->delete();
        return redirect()->route('operator.home')->with(['message' => 'Service Deleted']);
    }
}
