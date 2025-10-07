<?php

namespace App\Http\Controllers;

use App\Models\ppCategory;
use Illuminate\Http\Request;
use App\Models\ppProjectType;
use App\Http\Controllers\Controller;
use App\Models\ProgrammingPortfolio;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Cviebrock\EloquentSluggable\Services\SlugService;

class ProgrammingPortfolioController extends Controller
{
    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(ProgrammingPortfolio::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }

    /**
     * Display a listing of the resource.
     */
    public function main()
    {
        $programmingPortfolio = ProgrammingPortfolio::latest()->paginate(12)->onEachSide(1);
        return view('internalTeam.admin.portfolio.programming.main', compact('programmingPortfolio'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $ppProjectType = ppProjectType::oldest()->get();
        $ppCategory = ppCategory::oldest()->get();
        return view('internalTeam.admin.portfolio.programming.create', compact('ppProjectType', 'ppCategory'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:programming_portfolios,slug',
            'pp_project_types_id' => 'required',
            'pp_categories_id' => 'required',
            'thumbnail' => 'required|image',
            'description' => 'required',
        ]);

        $path = $request->file('thumbnail')->store('thumbnails', 'public');
        $validatedData['thumbnail'] = $path;

        $validatedData['user_id'] = Auth::id();

        ProgrammingPortfolio::create($validatedData);

        return redirect()->route('pp.main')->with(['message' => 'Post Created']);
    }

    /**
     * Display the specified resource.
     */
    public function show(ProgrammingPortfolio $programmingPortfolio)
    {
        return view('internalTeam.admin.portfolio.programming.show', compact('programmingPortfolio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProgrammingPortfolio $programmingPortfolio)
    {
        $ppProjectType = ppProjectType::oldest()->get();
        $ppCategory = ppCategory::oldest()->get();
        return view('internalTeam.admin.portfolio.programming.edit', compact('programmingPortfolio', 'ppProjectType', 'ppCategory'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProgrammingPortfolio $programmingPortfolio)
    {
        $oldContent = $programmingPortfolio->description;

        $validatedData = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:programming_portfolios,slug,' . $programmingPortfolio->id,
            'pp_project_types_id' => 'required',
            'pp_categories_id' => 'required',
            'thumbnail' => 'nullable|image',
            'description' => 'required',
        ]);

        $newContent = $validatedData['description'];

        if ($request->hasFile('thumbnail')) {
            Storage::disk('public')->delete($programmingPortfolio->thumbnail);
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $validatedData['thumbnail'] = $path;
        }

        $this->cleanupTrixAttachments($oldContent, $newContent);

        $programmingPortfolio->update($validatedData);

        return redirect()->route('pp.main')->with(['message' => 'Post Edited']);
    }

    private function cleanupTrixAttachments($oldContent, $newContent)
    {
        $extractUrls = function ($content) {
            preg_match_all('/<action-text-attachment[^>]+url="([^"]+)"/i', $content ?? '', $trixMatches);
            preg_match_all('/<img[^>]+src="([^"]+)"/i', $content ?? '', $imgMatches);
            return array_merge($trixMatches[1] ?? [], $imgMatches[1] ?? []);
        };

        $oldAttachments = $extractUrls($oldContent);
        $newAttachments = $extractUrls($newContent);
        $attachmentsToDelete = array_diff($oldAttachments, $newAttachments);

        foreach ($attachmentsToDelete as $url) {
            if (Str::startsWith($url, asset('storage'))) {
                $path = parse_url($url, PHP_URL_PATH);
                $filePath = Str::replaceFirst('/storage/', '', $path);
                if (Storage::disk('public')->exists($filePath)) {
                    Storage::disk('public')->delete($filePath);
                }
            }
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProgrammingPortfolio $programmingPortfolio)
    {
        $programmingPortfolio->delete();

        return redirect()->route('pp.main')->with(['message' => 'Post Deleted']);
    }
}
