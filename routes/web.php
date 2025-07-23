<?php

use App\Http\Controllers\AiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\dashboard\CrosstabController;
use App\Http\Controllers\dashboard\DemoController;
use App\Http\Controllers\dashboard\NewDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Survey\CreateSurveyController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('survey-list', [CreateSurveyController::class, 'surveyList'])->name('surveyList');
Route::get('create-survey/{surveyId}', [CreateSurveyController::class, 'index'])->name('create-survey');
Route::get('survey-preview/{surveyId}', [CreateSurveyController::class, 'preview'])->name('survey-preview');
Route::post('/chat/query', [AiController::class, 'handleQuery'])->name('chat.query');

Route::middleware(['auth'])->group(function () {

    Route::get('dashboard-summary', [DemoController::class, 'summaryDashboard'])->name('summary.dashboard');
    Route::get('geographical-drilldown', [DemoController::class, 'index'])->name('demo.dashboard');
    Route::get('sentiment-chart', [DemoController::class, 'sentimentChart'])->name('sentiment.chart');
    Route::get('nps-search', [DemoController::class, 'npsSearch'])->name('demo.nps.search');
    Route::get('state-nps', [NewDashboardController::class, 'regionNps'])->name('regionNps');
    Route::get('crosstab-analysis', [DemoController::class, 'crosstab'])->name('demo.crosstab');
    Route::get('social-media-tabs', [DemoController::class, 'socialMediaTabs'])->name('demo.social.media.tabs');
    Route::get('user-list', [UserController::class, 'userList'])->name('user.list');
    Route::post('submit-feedback', [DemoController::class, 'store']);
    Route::get('google-reviews', [DemoController::class, 'googleReviews'])->name('googleReviews');
    Route::get('keyword-trends', [DemoController::class, 'topWordsPerMonth'])->name('wordTree');
    Route::get('city-wise/{state}', [NewDashboardController::class, 'cityWiseData'])->name('cityWiseData');

    Route::get('tree', [DemoController::class, 'tree'])->name('story.tree');
    Route::get('house', [DemoController::class, 'house'])->name('story.house');
    Route::get('customer-loyalty', [DemoController::class, 'loyalty'])->name('story.loyalty');
    Route::get('360-view', [DemoController::class, 'story_360'])->name('story.360');
    Route::get('quadrant', [DemoController::class, 'quadrant'])->name('story.quadrant');


    Route::get('user-list', [UserController::class, 'userList'])->name('user.list');
    Route::post('/user/store', [UserController::class, 'storeUser'])->name('user.store');

    Route::put('/user/update', [UserController::class, 'updateUser'])->name('user.update');
    Route::delete('/user/delete/{id}', [UserController::class, 'deleteUser'])->name('user.delete');

    Route::prefix('user-management')->group(function () {
        Route::get('user', 'App\Http\Controllers\UserController@userIndex')->name('user');
        Route::get('role', 'App\Http\Controllers\UserController@roleIndex')->name('role');
        Route::post('save-user-permissions', 'App\Http\Controllers\UserController@saveUserPermissions')->name('save.user.permissions');
        Route::post('save-role-permissions', 'App\Http\Controllers\UserController@saveRolePermissions')->name('save.role.permissions');
    });

    Route::get('/crosstab', [CrosstabController::class, 'index'])->name('crosstab');
    Route::post('/crosstab-generate', [CrosstabController::class, 'generate'])->name('crosstab.generate');
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('ticket/create', [TicketController::class, 'create'])->name('ticket.create');
    Route::post('ticket/store', [TicketController::class, 'store'])->name('ticket.store');


    Route::get('ai-analyzer', [AiController::class, 'index'])->name('ai.index');
    Route::get('ai-chat', [AiController::class, 'chat2'])->name('ai.chat2');
    Route::get('ai-new-chat', [AiController::class, 'newChat'])->name('ai.new-chat');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
