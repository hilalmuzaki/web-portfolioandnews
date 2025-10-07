<?php

namespace App\Http\Controllers\public;

use App\Http\Controllers\Controller;
use App\Models\ProgrammingPortfolio;
use App\Models\service;
use App\Models\TechArticle;
use Illuminate\Http\Request;

class programmingController extends Controller
{
    public function home()
    {
        $programmingPortfolio = ProgrammingPortfolio::orderBy('view_count', 'desc')->latest()->take(1)->get();
        return view('public.programming.home', compact('programmingPortfolio'));
    }

    public function portfolio()
    {
        $programmingPortfolio = ProgrammingPortfolio::orderBy('view_count', 'desc')->latest()->paginate(20)->onEachSide(1);
        return view('public.programming.portfolio', compact('programmingPortfolio'));
    }

    public function service()
    {
        $service = service::orderBy('view_count', 'desc')->latest()->paginate(8)->onEachSide(1);
        return view('public.programming.service', compact('service'));
    }

    public function search(Request $request)
    {
        $query = $request->input('search');

        if ($query) {
            $programmingPortfolio = ProgrammingPortfolio::where('title', 'like', "%$query%")
                ->orWhereHas('ppProjectType', function ($relationQuery) use ($query) {
                    $relationQuery->where('name', 'like', "%{$query}%");
                })
                ->orWhereHas('ppCategory', function ($relationQuery) use ($query) {
                    $relationQuery->where('name', 'like', "%{$query}%");
                })
                ->orWhereHas('user', function ($relationQuery) use ($query) {
                    $relationQuery->where('name', 'like', "%{$query}%");
                })
                ->get();

            $service = Service::where('title', 'like', "%$query%")
                ->get();

            return view('public.programming.search', [
                'programmingPortfolio' => $programmingPortfolio,
                'service' => $service,
                'searchResult' => $query
            ]);
        }

        $programmingPortfolio = ProgrammingPortfolio::orderBy('view_count', 'desc')->latest()->take(4)->get();
        $service = service::orderBy('view_count', 'desc')->latest()->take(4)->get();

        return view('public.programming.search', [
            'programmingPortfolio' => $programmingPortfolio,
            'service' => $service,
            'searchResult' => null
        ]);
    }

    public function ppShow(ProgrammingPortfolio $programmingPortfolio)
    {
        $recom = service::orderBy('view_count', 'desc')->latest()->take(4)->get();
        $programmingPortfolio->increment('view_count');
        return view('public.show.programmingPortfolio', compact('programmingPortfolio', 'recom'));
    }

    public function serviceProgrammingShow(service $service, ProgrammingPortfolio $programmingPortfolio)
    {
        $programmingPortfolio = ProgrammingPortfolio::orderBy('view_count', 'desc')->latest()->take(4)->get();
        $service->increment('view_count');
        return view('public.show.serviceProgramming', compact('service', 'programmingPortfolio'));
    }
}
