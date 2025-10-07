<?php

namespace App\Http\Controllers;

use App\Models\taTopic;
use App\Models\TechArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Support\Facades\Redirect;

class TechArticleController extends Controller
{
    public function checkSlug(Request $request)
    {
        $slug = SlugService::createSlug(techArticle::class, 'slug', $request->title);
        return response()->json(['slug' => $slug]);
    }

    /**
     * Display a listing of the resource.
     */
    public function main()
    {
        $techArticle = TechArticle::latest()->paginate(12)->onEachSide(1);
        return view('internalTeam.admin.article.tech.main', compact('techArticle'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $taTopic = taTopic::oldest()->get();
        return view('internalTeam.admin.article.tech.create', compact('taTopic'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:tech_articles,slug',
            'ta_topics_id' => 'required',
            'thumbnail' => 'required|image',
            'srcThumbnail' => 'required',
            'content1' => 'required',
            'content2' => 'required',
            'content3' => 'required',
        ]);

        $path = $request->file('thumbnail')->store('thumbnails', 'public');
        $validatedData['thumbnail'] = $path;

        $validatedData['user_id'] = Auth::id();

        TechArticle::create($validatedData);

        return redirect()->route('ta.main')->with(['message' => 'Post Created']);
    }

    /**
     * Display the specified resource.
     */
    public function show(TechArticle $techArticle)
    {
        return view('internalTeam.admin.article.tech.show', compact('techArticle'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TechArticle $techArticle)
    {
        $taTopic = taTopic::oldest()->get();
        return view('internalTeam.admin.article.tech.edit', compact('techArticle', 'taTopic'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TechArticle $techArticle)
    {
        $oldContent = $techArticle->content1 . $techArticle->content2 . $techArticle->content3;

        $validatedData = $request->validate([
            'title' => 'required',
            'slug' => 'required|unique:tech_articles,slug,' . $techArticle->id,
            'ta_topics_id' => 'required',
            'thumbnail' => 'nullable|image',
            'srcThumbnail' => 'required',
            'content1' => 'required',
            'content2' => 'required',
            'content3' => 'required',
        ]);

        $newContent = ($validatedData['content1'] ?? '') . ($validatedData['content2'] ?? '') . ($validatedData['content3'] ?? '');

        if ($request->hasFile('thumbnail')) {
            Storage::disk('public')->delete($techArticle->thumbnail);
            $path = $request->file('thumbnail')->store('thumbnails', 'public');
            $validatedData['thumbnail'] = $path;
        }

        $this->cleanupTrixAttachments($oldContent, $newContent);

        $techArticle->update($validatedData);

        return redirect()->route('ta.main')->with(['message' => 'Post Edited']);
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
    public function destroy(TechArticle $techArticle)
    {
        $techArticle->forceDelete();

        return redirect()->route('ta.main')->with(['message' => 'Post Deleted']);
    }
}
