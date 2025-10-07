<?php

namespace App\Http\Controllers\public;

use App\Http\Controllers\Controller;
use App\Models\taTopic;
use App\Models\TechArticle;
use Illuminate\Http\Request;

class techMediaController extends Controller
{
    public function home()
    {
        $firstPin = TechArticle::orderBy('view_count', 'desc')->latest()->take(1)->get();
        $sidePin = TechArticle::orderBy('view_count', 'desc')->latest()->take(4)->get();
        $latest = TechArticle::latest()->take(4)->get();

        $ai = TechArticle::whereHas('taTopic', function ($query) {
            $query->where('name', 'AI');
        })->orderBy('view_count', 'desc')->latest()->take(4)->get();

        $cyberSecurity = TechArticle::whereHas('taTopic', function ($query) {
            $query->where('name', 'Cyber Security');
        })->orderBy('view_count', 'desc')->latest()->take(4)->get();

        $gadget = TechArticle::whereHas('taTopic', function ($query) {
            $query->whereIn('name', ['Camera', 'Laptop', 'Smartphone', 'Tablet']);
        })->orderBy('view_count', 'desc')->latest()->take(4)->get();

        $softwareDev = TechArticle::whereHas('taTopic', function ($query) {
            $query->where('name', 'Software Development');
        })->orderBy('view_count', 'desc')->latest()->take(4)->get();

        return view('public.techMedia.home', compact('firstPin', 'sidePin', 'latest', 'ai', 'cyberSecurity', 'gadget', 'softwareDev'));
    }

    public function trends()
    {
        $trends = TechArticle::orderBy('view_count', 'desc')->latest()->paginate(20)->onEachSide(1);
        return view('public.techMedia.trends', compact('trends'));
    }

    public function latest()
    {
        $latest = TechArticle::latest()->paginate(20)->onEachSide(1);
        return view('public.techMedia.latest', compact('latest'));
    }

    public function topics()
    {
        $ai = TechArticle::whereHas('taTopic', function ($query) {
            $query->where('name', 'AI');
        })->orderBy('view_count', 'desc')->latest()->take(4)->get();

        $cyberSecurity = TechArticle::whereHas('taTopic', function ($query) {
            $query->where('name', 'Cyber Security');
        })->orderBy('view_count', 'desc')->latest()->take(4)->get();

        $gadget = TechArticle::whereHas('taTopic', function ($query) {
            $query->whereIn('name', ['Camera', 'Laptop', 'Smartphone', 'Tablet']);
        })->orderBy('view_count', 'desc')->latest()->take(4)->get();

        $softwareDev = TechArticle::whereHas('taTopic', function ($query) {
            $query->where('name', 'Software Development');
        })->orderBy('view_count', 'desc')->latest()->take(4)->get();

        return view('public.techMedia.topics.main', compact('ai', 'cyberSecurity', 'gadget', 'softwareDev'));
    }

    public function ai()
    {
        $ai = TechArticle::whereHas('taTopic', function ($query) {
            $query->where('name', 'AI');
        })->orderBy('view_count', 'desc')->latest()->paginate(20)->onEachSide(1);
        return view('public.techMedia.topics.ai', compact('ai'));
    }

    public function cyberSecurity()
    {
        $cyberSecurity = TechArticle::whereHas('taTopic', function ($query) {
            $query->where('name', 'Cyber Security');
        })->orderBy('view_count', 'desc')->latest()->paginate(20)->onEachSide(1);
        return view('public.techMedia.topics.cyberSecurity', compact('cyberSecurity'));
    }

    public function gadget()
    {
        $gadget = TechArticle::whereHas('taTopic', function ($query) {
            $query->whereIn('name', ['Camera', 'Laptop', 'Smartphone', 'Tablet']);
        })->orderBy('view_count', 'desc')->latest()->paginate(20)->onEachSide(1);
        return view('public.techMedia.topics.gadget', compact('gadget'));
    }

    public function softwareDev()
    {
        $softwareDev = TechArticle::whereHas('taTopic', function ($query) {
            $query->where('name', 'Software Development');
        })->orderBy('view_count', 'desc')->latest()->paginate(20)->onEachSide(1);
        return view('public.techMedia.topics.softwareDev', compact('softwareDev'));
    }

    public function about()
    {

        $trends = TechArticle::orderBy('view_count', 'desc')->latest()->take(4)->get();
        return view('public.techMedia.about', compact('trends'));
    }

    public function search(Request $request)
    {
        $query = $request->input('search');

        if ($query) {
            $techArticle = TechArticle::where(function ($mainQuery) use ($query) {
                $mainQuery->where('title', 'like', "%{$query}%")
                    ->orWhereHas('user', function ($relationQuery) use ($query) {
                        $relationQuery->where('name', 'like', "%{$query}%");
                    });

                if (strtolower($query) === 'gadget') {
                    $mainQuery->orWhereHas('taTopic', function ($relationQuery) {
                        $relationQuery->where('name', 'like', '%camera%')
                            ->orWhere('name', 'like', '%laptop%')
                            ->orWhere('name', 'like', '%Smartphone%')
                            ->orWhere('name', 'like', '%Tablet%');
                    });
                } else {
                    $mainQuery->orWhereHas('taTopic', function ($relationQuery) use ($query) {
                        $relationQuery->where('name', 'like', "%{$query}%");
                    });
                }
            })->get();

            return view('public.techMedia.search', [
                'techArticle' => $techArticle,
                'searchResult' => $query
            ]);
        }

        $techArticle = techArticle::orderBy('view_count', 'desc')->latest()->take(8)->get();

        return view('public.techMedia.search', [
            'techArticle' => $techArticle,
            'searchResult' => null
        ]);
    }

    public function taShow(TechArticle $techArticle)
    {
        $recom = techArticle::orderBy('view_count', 'desc')->latest()->take(4)->get();
        $techArticle->increment('view_count');
        return view('public.show.techArticle', compact('techArticle', 'recom'));
    }
}
