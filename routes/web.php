<?php

use App\Http\Controllers\AI\AIController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\dashboard\CrosstabController;
use App\Http\Controllers\dashboard\DemoController;
use App\Http\Controllers\dashboard\NewDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Survey\CreateSurveyController;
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

Route::get('demo-ai-analyzer', [AiController::class, 'demo'])->name('ai.demo');

Route::middleware(['auth'])->group(function () {

    Route::get('dashboard-summary', [DemoController::class, 'summaryDashboard'])->name('summary.dashboard');
    Route::get('state-wise-analysis', [DemoController::class, 'index'])->name('demo.dashboard');
    Route::get('sentiment-chart', [DemoController::class, 'sentimentChart'])->name('sentiment.chart');
    Route::get('crosstab-analysis', [DemoController::class, 'crosstab'])->name('demo.crosstab');
    Route::get('insight-selector', [DemoController::class, 'insightSelector'])->name('demo.insight');
    Route::get('nps-search', [DemoController::class, 'npsSearch'])->name('demo.nps.search');
    Route::get('social-media-tabs', [DemoController::class, 'socialMediaTabs'])->name('demo.social.media.tabs');
    Route::get('state-nps', [NewDashboardController::class, 'regionNps'])->name('regionNps');
    Route::get('user-list', [UserController::class, 'userList'])->name('user.list');
    Route::post('submit-feedback', [DemoController::class, 'store']);

    Route::get('new-dashboard', [NewDashboardController::class, 'dashboard'])->name('new-dashboard');
    Route::get('month-onps', [NewDashboardController::class, 'monthOnps'])->name('monthOnps');
    Route::get('onboarding-nps', [NewDashboardController::class, 'onboardingNps'])->name('onboardingNps');
    Route::get('one-glance', [NewDashboardController::class, 'oneGlance'])->name('oneGlance');
    Route::get('performance-asm', [NewDashboardController::class, 'performanceAsm'])->name('performanceAsm');
    Route::get('performance-rsm', [NewDashboardController::class, 'performanceRsm'])->name('performanceRsm');
    Route::get('performance-zsm', [NewDashboardController::class, 'performanceZsm'])->name('performanceZsm');
    Route::get('product-wise-nps', [NewDashboardController::class, 'productWiseNps'])->name('productWiseNps');

    Route::get('city-wise/{state}', [NewDashboardController::class, 'cityWiseData'])->name('cityWiseData');
    Route::get('benchmarking', [NewDashboardController::class, 'benchChart'])->name('benchChart');
    Route::get('trend-chart', [NewDashboardController::class, 'trendChart'])->name('trendChart');
    Route::get('mtd-ytd', [NewDashboardController::class, 'showMtdYtd'])->name('showMtdYtd');
    Route::get('customer-search', [NewDashboardController::class, 'customerSearch'])->name('customerSearch');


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

    Route::get('voc', [NewDashboardController::class, 'voc'])->name('voc');
    Route::get('storeTriggeredCountFor2024', [NewDashboardController::class, 'storeTriggeredCountFor2024']);
    Route::get('dynamicSqlView', [NewDashboardController::class, 'callDynamicSqlView']);
    Route::get('storeNpsAggregate', [NewDashboardController::class, 'storeNpsAggregate']);
    Route::get('storeNpsAggregateRegion', [NewDashboardController::class, 'storeNpsAggregateRegion']);
    Route::get('storeNpsAggregateState', [NewDashboardController::class, 'storeNpsAggregateState']);
    Route::get('storeNpsAggregateStateCity', [NewDashboardController::class, 'storeNpsAggregateStateCity']);
    Route::get('/test-livewire', [NewDashboardController::class, 'testLivewire']);


    Route::get('/crosstab', [CrosstabController::class, 'index'])->name('crosstab');
    Route::post('/crosstab-generate', [CrosstabController::class, 'generate'])->name('crosstab.generate');
    // Profile Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('ai-analyzer', [AiController::class, 'index'])->name('ai.index');
    Route::get('ai-chat', [AiController::class, 'chat2'])->name('ai.chat2');
    Route::get('ai-new-chat', [AiController::class, 'newChat'])->name('ai.new-chat');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // AI section
    Route::prefix('ai')->group(function () {
        Route::get('/', [AIController::class, 'index'])->name('ai.index');
        Route::get('/new-chat', [AIController::class, 'newChat'])->name('ai.new-chat');
        Route::get('/next-chat', [AIController::class, 'nextChat'])->name('ai.next-chat');
    });
});
