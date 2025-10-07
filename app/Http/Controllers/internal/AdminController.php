<?php

namespace App\Http\Controllers\internal;

use App\Http\Controllers\Controller;
use App\Models\ProgrammingPortfolio;
use App\Models\TechArticle;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function home()
    {
        $programmingPortfolio = ProgrammingPortfolio::latest()->take(12)->get();
        $techArticle = TechArticle::latest()->take(12)->get();
        return view('internalTeam.admin.home', compact('programmingPortfolio', 'techArticle'));
    }

    public function profileSelf(Request $request)
    {
        return view('internalTeam.admin.profileSelf', [
            'user' => $request->user(),
        ]);
    }

    public function profileUser(User $user)
    {
        $ppProjectType = $user->ppProjectTypes()->latest()->paginate(5)->onEachSide(1);
        $ppCategory = $user->ppCategories()->latest()->paginate(5)->onEachSide(1);
        $taTopic = $user->taTopics()->latest()->paginate(5)->onEachSide(1);
        $spProjectType = $user->spProjectTypes()->latest()->paginate(5)->onEachSide(1);
        $spCategory = $user->spCategories()->latest()->paginate(5)->onEachSide(1);
        $spFrame = $user->spFrame()->latest()->paginate(5)->onEachSide(1);
        $saFootballCategory = $user->saFootballCategories()->latest()->paginate(5)->onEachSide(1);
        $saBasketballCategory = $user->saBasketballCategories()->latest()->paginate(5)->onEachSide(1);
        $saSportsType = $user->saSportsType()->latest()->paginate(5)->onEachSide(1);
        $service = $user->services()->latest()->paginate(8)->onEachSide(1);
        $programmingPortfolio = $user->programmingPortfolios()->latest()->paginate(8)->onEachSide(1);
        $techArticle = $user->techArticles()->latest()->paginate(8)->onEachSide(1);

        return view('internalTeam.self.profileUser', compact('user', 'ppProjectType', 'ppCategory', 'taTopic', 'spProjectType', 'spCategory', 'spFrame', 'saFootballCategory', 'saBasketballCategory', 'saSportsType', 'service', 'programmingPortfolio', 'techArticle'));
    }

    public function search(Request $request)
    {
        $query = $request->input('search');

        if ($query) {
            $techArticle = TechArticle::where('title', 'like', "%$query%")
                ->orWhereHas('taTopic', function ($relationQuery) use ($query) {
                    $relationQuery->where('name', 'like', "%{$query}%");
                })
                ->orWhereHas('user', function ($relationQuery) use ($query) {
                    $relationQuery->where('name', 'like', "%{$query}%");
                })
                ->get();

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

            return view('internalTeam.admin.searchResults', [
                'techArticle' => $techArticle,
                'programmingPortfolio' => $programmingPortfolio,
                'searchResult' => $query
            ]);
        }
    }

    public function portfolioMain()
    {
        $programmingPortfolio = ProgrammingPortfolio::latest()->take(12)->get();
        return view('internalTeam.admin.portfolio.main', compact('programmingPortfolio'));
    }

    public function articleMain()
    {
        $techArticle = TechArticle::latest()->take(12)->get();
        return view('internalTeam.admin.article.main', compact('techArticle'));
    }

    public function insightsMain(Request $request)
    {
        $programmingPortfolio = ProgrammingPortfolio::orderBy('view_count', 'desc')->latest()->take(5)->get();
        $techArticle = TechArticle::orderBy('view_count', 'desc')->latest()->take(5)->get();
        return view('internalTeam.admin.insights.main', compact('programmingPortfolio', 'techArticle'));
    }

    public function insightsPP(Request $request)
    {
        $programmingPortfolio = ProgrammingPortfolio::orderBy('view_count', 'desc')->latest()->paginate(20)->onEachSide(1);
        return view('internalTeam.admin.insights.programmingPortfolio', compact('programmingPortfolio'));
    }

    public function insightsTA(Request $request)
    {
        $techArticle = TechArticle::orderBy('view_count', 'desc')->latest()->paginate(20)->onEachSide(1);
        return view('internalTeam.admin.insights.techArticle', compact('techArticle'));
    }
}
