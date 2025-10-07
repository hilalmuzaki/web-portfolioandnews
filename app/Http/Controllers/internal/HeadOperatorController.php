<?php

namespace App\Http\Controllers\internal;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;

class HeadOperatorController extends Controller
{
    public function home()
    {
        $user = User::oldest()->paginate(20)->onEachSide(1);
        return view('internalTeam.headOperator.home', compact('user'));
    }

    public function profileSelf(User $user, Request $request)
    {
        return view('internalTeam.headOperator.profileSelf', [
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
