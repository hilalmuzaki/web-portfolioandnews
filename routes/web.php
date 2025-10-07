<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\internal\AdminController;
use App\Http\Controllers\internal\HeadOperatorController;
use App\Http\Controllers\internal\OperatorController;
use App\Http\Controllers\public\programmingController;
use App\Http\Controllers\public\techMediaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ppCategoryController;
use App\Http\Controllers\ppProjectTypeController;
use App\Http\Controllers\taTopicController;
use App\Http\Controllers\spProjectTypeController;
use App\Http\Controllers\spCategoryController;
use App\Http\Controllers\spFrameController;
use App\Http\Controllers\saSportsTypeController;
use App\Http\Controllers\saFootballCategoryController;
use App\Http\Controllers\saBasketballCategoryController;
use App\Http\Controllers\ProgrammingPortfolioController;
use App\Http\Controllers\TechArticleController;
use App\Http\Controllers\trixEditorController;


Route::get('/', [programmingController::class, 'home'])->name('programming.home');
Route::get('/portfolio', [programmingController::class, 'portfolio'])->name('programming.portfolio');
Route::get('/service', [programmingController::class, 'service'])->name('programming.service');
Route::get('/search', [programmingController::class, 'search'])->name('programming.search');
Route::get('/portfolio/{programmingPortfolio:slug}', [programmingController::class, 'ppShow'])->name('selfShow.pp');
Route::get('/service/{service:slug}', [programmingController::class, 'serviceProgrammingShow'])->name('selfShow.servicePP');

Route::prefix('tech-media')->group(function () {
    Route::get('', [techMediaController::class, 'home'])->name('techMedia.home');
    Route::get('/trends', [techMediaController::class, 'trends'])->name('techMedia.trends');
    Route::get('/latest', [techMediaController::class, 'latest'])->name('techMedia.latest');
    Route::get('/topics', [techMediaController::class, 'topics'])->name('techMedia.topicsMain');
    Route::get('/topics/ai', [techMediaController::class, 'ai'])->name('techMedia.topicsAI');
    Route::get('/topics/cyber-security', [techMediaController::class, 'cyberSecurity'])->name('techMedia.topicsCyberSecurity');
    Route::get('/topics/gadget', [techMediaController::class, 'gadget'])->name('techMedia.topicsGadget');
    Route::get('/topics/software-development', [techMediaController::class, 'softwareDev'])->name('techMedia.topicsSoftwareDev');
    Route::get('/about', [techMediaController::class, 'about'])->name('techMedia.about');
    Route::get('/search', [techMediaController::class, 'search'])->name('techMedia.search');
    Route::get('/post/{techArticle:slug}', [techMediaController::class, 'taShow'])->name('selfShow.ta');
});

Route::prefix('theInternal=dx4Rcfy+fT86gyi')->group(function () {

    Route::get('', function () {
        return view('internalTeam.home');
    })->name('internal.home');
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // admin & headOperator only
    Route::prefix('admin')->middleware(['auth', 'role:admin,headOperator'])->group(function () {
        // main
        Route::get('', [AdminController::class, 'home'])->name('admin.home');
        Route::get('/search', [AdminController::class, 'search'])->name('searchAdmin');
        Route::get('/portfolio', [AdminController::class, 'portfolioMain'])->name('admin.portfolioMain');
        Route::get('/article', [AdminController::class, 'articleMain'])->name('admin.articleMain');
        Route::get('/insights', [AdminController::class, 'insightsMain'])->name('admin.insightsMain');
        Route::get('/insights/pp', [AdminController::class, 'insightsPP'])->name('admin.insightsPP');
        Route::get('/insights/ta', [AdminController::class, 'insightsTA'])->name('admin.insightsTA');
        Route::get('/profile', [AdminController::class, 'profileSelf'])->name('admin.profileSelf');
        Route::get('/user/{user:username}', [AdminController::class, 'profileUser'])->name('admin.profileUser');

        Route::prefix('portfolio')->group(function () {

            // programming portfolio start
            Route::resource('programming', ProgrammingPortfolioController::class)->names('programmingPortfolio')->only('store');
            Route::get('/programming', [ProgrammingPortfolioController::class, 'main'])->name('pp.main');
            Route::get('/programming/create', [ProgrammingPortfolioController::class, 'create'])->name('pp.create');
            Route::get('/programming/create/checkSlug', [ProgrammingPortfolioController::class, 'checkSlug'])->name('checkSlugPP');
            Route::get('/programming/edit/{programmingPortfolio:slug}', [ProgrammingPortfolioController::class, 'edit'])->name('pp.edit');
            Route::put('/programming/{programmingPortfolio}', [ProgrammingPortfolioController::class, 'update'])->name('ppUpdate');
            Route::get('/programming/{programmingPortfolio:slug}', [ProgrammingPortfolioController::class, 'show'])->name('pp.show');
            Route::delete('/programming/{programmingPortfolio}', [ProgrammingPortfolioController::class, 'destroy'])->name('ppDestroy');
        });

        Route::prefix('article')->group(function () {

            // tech article start
            Route::resource('technology', TechArticleController::class)->names('techArticle')->only('store');
            Route::get('/technology', [TechArticleController::class, 'main'])->name('ta.main');
            Route::get('/technology/create', [TechArticleController::class, 'create'])->name('ta.create');
            Route::get('/technology/create/checkSlug', [TechArticleController::class, 'checkSlug'])->name('checkSlugTA');
            Route::get('/technology/edit/{techArticle:slug}', [TechArticleController::class, 'edit'])->name('ta.edit');
            Route::put('/technology/{techArticle}', [TechArticleController::class, 'update'])->name('taUpdate');
            Route::get('/technology/{techArticle:slug}', [TechArticleController::class, 'show'])->name('ta.show');
            Route::delete('/technology/{techArticle}', [TechArticleController::class, 'destroy'])->name('taDestroy');
        });

        // trix editor
        Route::post('/trix-editor', [trixEditorController::class, 'store'])->name('trixEditor.store');
        Route::post('/trix-editor/delete', [trixEditorController::class, 'destroy'])->name('trixEditor.destroy');
    });

    // operator & headOperator only
    Route::prefix('operator')->middleware(['auth', 'role:operator,headOperator'])->group(function () {
        // main
        Route::get('', [OperatorController::class, 'home'])->name('operator.home');
        Route::get('/profile', [OperatorController::class, 'profileSelf'])->name('operator.profileSelf');
        Route::get('/user/{user:username}', [OperatorController::class, 'profileUser'])->name('operator.profileUser');

        // service start
        Route::resource('service', ServiceController::class)->names('servicePost')->only('store', 'update', 'destroy');
        Route::get('/service/create', [ServiceController::class, 'create'])->name('service.create');
        Route::get('/service/create/checkSlug', [ServiceController::class, 'checkSlug'])->name('checkSlugService');
        Route::get('/service/edit/{service:slug}', [ServiceController::class, 'edit'])->name('service.edit');
        Route::get('/service/{service:slug}', [ServiceController::class, 'show'])->name('service.show');
        // service end

        // pp atributes start
        // project type
        Route::resource('pp-project-type', ppProjectTypeController::class)->names('ppProjectType')->only('store', 'update', 'destroy');
        Route::get('/pp-project-type/create', [ppProjectTypeController::class, 'create'])->name('ppProjectType.create');
        Route::get('/pp-project-type/edit/{ppProjectType:name}', [ppProjectTypeController::class, 'edit'])->name('ppProjectType.edit');
        // category
        Route::resource('pp-category', ppCategoryController::class)->names('ppCategory')->only('store', 'update', 'destroy');
        Route::get('/pp-category/create', [ppCategoryController::class, 'create'])->name('ppCategory.create');
        Route::get('/pp-category/edit/{ppCategory:name}', [ppCategoryController::class, 'edit'])->name('ppCategory.edit');
        // pp atributes end

        // ta atributes start
        // topic
        Route::resource('ta-topic', taTopicController::class)->names('taTopic')->only('store', 'update', 'destroy');
        Route::get('/ta-topic/create', [taTopicController::class, 'create'])->name('taTopic.create');
        Route::get('/ta-topic/edit/{taTopic:name}', [taTopicController::class, 'edit'])->name('taTopic.edit');
        // ta atributes end

        // sp atributes start
        // project type
        Route::resource('sp-project-type', spProjectTypeController::class)->names('spProjectType')->only('store', 'update', 'destroy');
        Route::get('/sp-project-type/create', [spProjectTypeController::class, 'create'])->name('spProjectType.create');
        Route::get('/sp-project-type/edit/{spProjectType:name}', [spProjectTypeController::class, 'edit'])->name('spProjectType.edit');
        // category
        Route::resource('sp-category', spCategoryController::class)->names('spCategory')->only('store', 'update', 'destroy');
        Route::get('/sp-category/create', [spCategoryController::class, 'create'])->name('spCategory.create');
        Route::get('/sp-category/edit/{spCategory:name}', [spCategoryController::class, 'edit'])->name('spCategory.edit');
        // frame ratio
        Route::resource('sp-frame', spFrameController::class)->names('spFrame')->only('store', 'update', 'destroy');
        Route::get('/sp-frame/create', [spFrameController::class, 'create'])->name('spFrame.create');
        Route::get('/sp-frame/edit/{spFrame:name}', [spFrameController::class, 'edit'])->name('spFrame.edit');
        // sp atributes end

        // sa atributes start
        // sports type
        Route::resource('sa-sports-type', saSportsTypeController::class)->names('saSportsType')->only('store', 'update', 'destroy');
        Route::get('/sa-sports-type/create', [saSportsTypeController::class, 'create'])->name('saSportsType.create');
        Route::get('/sa-sports-type/edit/{saSportsType:name}', [saSportsTypeController::class, 'edit'])->name('saSportsType.edit');
        // football category
        Route::resource('sa-football-category', saFootballCategoryController::class)->names('saFootballCategory')->only('store', 'update', 'destroy');
        Route::get('/sa-football-category/create', [saFootballCategoryController::class, 'create'])->name('saFootballCategory.create');
        Route::get('/sa-football-category/edit/{saFootballCategory:name}', [saFootballCategoryController::class, 'edit'])->name('saFootballCategory.edit');
        // basketball category
        Route::resource('sa-basketball-category', saBasketballCategoryController::class)->names('saBasketballCategory')->only('store', 'update', 'destroy');
        Route::get('/sa-basketball-category/create', [saBasketballCategoryController::class, 'create'])->name('saBasketballCategory.create');
        Route::get('/sa-basketball-category/edit/{saBasketballCategory:name}', [saBasketballCategoryController::class, 'edit'])->name('saBasketballCategory.edit');
        // sa atributes end
    });

    // headOperator only
    Route::prefix('head-operator')->middleware(['auth', 'role:operator,headOperator'])->group(function () {
        // main
        Route::get('', [HeadOperatorController::class, 'home'])->name('headOperator.home');
        Route::get('/profile', [HeadOperatorController::class, 'profileSelf'])->name('headOperator.profileSelf');
        Route::get('/user/{user:username}', [HeadOperatorController::class, 'profileUser'])->name('headOperator.profileUser');

        // member management
        Route::get('add-member', [RegisteredUserController::class, 'create'])->name('register');
        Route::post('add-member', [RegisteredUserController::class, 'store']);
        Route::get('edit-member-profile/{user:username}', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('edit-member-profile/{user}', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('edit-member-profile/password/{user}', [PasswordController::class, 'update'])->name('password.update');
        Route::get('verify-email', EmailVerificationPromptController::class)->name('verification.notice');
        Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
        Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])->middleware('throttle:6,1')->name('verification.send');
        Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])->name('password.confirm');
        Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);
        Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
        Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
        Route::post('send-reset-link', [ProfileController::class, 'sendResetLink'])->name('sendResetLink');
        Route::get('reset-password-sent', [ProfileController::class, 'resetPasswordSent'])->name('resetPasswordSent');
        Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
        Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
        Route::delete('delete-member/{user}', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

require __DIR__ . '/auth.php';
// 