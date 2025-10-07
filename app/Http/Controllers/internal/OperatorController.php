<?php

namespace App\Http\Controllers\internal;

use App\Models\User;
use App\Models\spFrame;
use App\Models\taTopic;
use App\Models\ppCategory;
use App\Models\spCategory;
use App\Models\saSportsType;
use Illuminate\Http\Request;
use App\Models\ppProjectType;
use App\Models\spProjectType;
use App\Models\saFootballCategory;
use App\Http\Controllers\Controller;
use App\Models\saBasketballCategory;
use App\Models\service;
use Illuminate\Support\Facades\Auth;

class OperatorController extends Controller
{
    public function home()
    {
        $service = service::latest()->paginate(6)->onEachSide(1);
        $ppProjectType = ppProjectType::oldest()->paginate(20)->onEachSide(1);
        $ppCategory = ppCategory::oldest()->paginate(20)->onEachSide(1);
        $taTopic = taTopic::oldest()->paginate(20)->onEachSide(1);
        $spProjectType = spProjectType::oldest()->paginate(20)->onEachSide(1);
        $spCategory = spCategory::oldest()->paginate(20)->onEachSide(1);
        $spFrame = spFrame::oldest()->paginate(20)->onEachSide(1);
        $saSportsType = saSportsType::oldest()->paginate(20)->onEachSide(1);
        $saFootballCategory = saFootballCategory::oldest()->paginate(20)->onEachSide(1);
        $saBasketballCategory = saBasketballCategory::oldest()->paginate(20)->onEachSide(1);
        return view('internalTeam.operator.home', compact('service', 'ppProjectType', 'ppCategory', 'taTopic', 'spProjectType', 'spCategory', 'spFrame', 'saSportsType', 'saFootballCategory', 'saBasketballCategory'));
    }

    public function profileSelf(Request $request)
    {
        return view('internalTeam.operator.profileSelf', [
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
}
