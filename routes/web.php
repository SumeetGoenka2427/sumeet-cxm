<?php

use App\Http\Controllers\AiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ActionPlanningController;
use App\Http\Controllers\AgentBehaviourVocController;
use App\Http\Controllers\CxFestController;
use App\Http\Controllers\dashboard\CrosstabController;
use App\Http\Controllers\dashboard\DashboardController;
use App\Http\Controllers\dashboard\DemoController;
use App\Http\Controllers\dashboard\NewDashboardController;
use App\Http\Controllers\DeliverySurveyController;
use App\Http\Controllers\DemoSurveyController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Survey\CreateSurveyController;
use App\Http\Controllers\Survey\TriggerSurveyController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\TenantVendorController;
use App\Http\Controllers\UserController;
use App\Imports\NpsFeedbackImport;
use App\Livewire\EscalationMatrixForm;
use App\Models\Employee;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/react', function () {
    return view('survey.react');
});
Route::get('/testSMS', [AiController::class, 'testSMS']);
Route::get('/getPlaceDetails', [DemoController::class, 'getPlaceDetails']);
Route::get('/makeSentimentTable', [DemoController::class, 'makeSentimentTable']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/makeTable', [DemoController::class, 'makeTable']);
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');


Route::get('start-survey/{surveyId}', [CreateSurveyController::class, 'startSurvey'])->name('start-survey');
Route::get('error', function () {
    return view('404-error');
})->name('error-page');
// Iframe wrapper routes for responsive mobile/tablet surveys

Route::post('/chat/query', [AiController::class, 'handleQuery'])->name('chat.query');

Route::get('demo-ai-analyzer', [AiController::class, 'demo'])->name('ai.demo');
Route::get('ai-analyzer-demo', [AiController::class, 'demoAi'])->name('ai.demoAi');
Route::get('csat-demo-survey', [DemoSurveyController::class, 'demoSurvey']);
Route::get('handleSample/{number}', [DemoSurveyController::class, 'handleSample']);

Route::middleware(['auth'])->group(function () {
    //Survey Creation routes
    Route::get('survey-list', [CreateSurveyController::class, 'surveyList'])->name('surveyList');
    Route::get('survey-templates', [CreateSurveyController::class, 'surveyTemplates'])->name('survey.templates');
    Route::get('survey-templates-category', [CreateSurveyController::class, 'surveyTemplatesCategory'])->name('survey.templates.category');
    Route::get('survey-add-templates/{category_id}', [CreateSurveyController::class, 'surveyAddTemplates'])->name('survey.add.templates');
    Route::get('create-survey/{surveyId}', [CreateSurveyController::class, 'index'])->name('create-survey');
    Route::get('survey-defination/{surveyId}', [CreateSurveyController::class, 'surveyDefination'])->name('survey-defination');
    Route::get('survey-theming/{surveyId}', [CreateSurveyController::class, 'surveyTheming'])->name('survey.theming');
    Route::get('survey-behavior/{surveyId}', [CreateSurveyController::class, 'surveybehavior'])->name('survey.behavior');
    Route::get('survey-landing/{surveyId}', [CreateSurveyController::class, 'surveyLanding'])->name('survey-landing');
    Route::get('survey-preview/{surveyId}', [CreateSurveyController::class, 'preview'])->name('survey-preview');
    Route::get('survey-add-logic/{surveyId}', [CreateSurveyController::class, 'addLogic'])->name('survey-add-logic');
    Route::get('survey-language/{surveyId}', [CreateSurveyController::class, 'language'])->name('survey-language');
    Route::get('survey-metadata/{surveyId}', [CreateSurveyController::class, 'surveyMetadata'])->name('survey-metadata');
    Route::get('survey-other-config/{surveyId}', [CreateSurveyController::class, 'otherConfig'])->name('survey-other-config');
    Route::get('survey-ai-creation', [CreateSurveyController::class, 'surveyAi'])->name('survey-ai');
    Route::get('survey-ai-chat', [CreateSurveyController::class, 'surveyAiChat'])->name('survey-ai-chat');
    Route::get('survey-iframe/{surveyId?}', [SurveyController::class, 'showIframeWrapper'])->name('survey.iframe');
    Route::get('survey-mobile/{surveyId?}', [SurveyController::class, 'showIframeWrapper'])->name('survey.mobile');
    Route::get('survey-type/{surveyId?}', [CreateSurveyController::class, 'surveyType'])->name('survey-type');
    // Route::get('survey-templates/{surveyId?}', [CreateSurveyController::class, 'surveyTemplates'])->name('survey-templates');
    Route::get('survey-iframe-example', function () {
        return view('survey.iframe-example');
    })->name('survey.iframe.example');
    //Survey Creation routess
    Route::get('landing-page', [CreateSurveyController::class, 'landingPage'])->name('landing-page');
    Route::get('ai-analysis', [CreateSurveyController::class, 'aiAnalysis'])->name('ai-analysis');
    Route::get('cx-dashboard', [CreateSurveyController::class, 'cxDashboard'])->name('cx-dashboard');
    Route::post('/send-email', [CreateSurveyController::class, 'sendEmail'])->name('cx-send-mail');
    Route::post('/send-sms-cx', [CreateSurveyController::class, 'sendSms']);
    Route::get('survey-qr-code/{surveyId}', [CreateSurveyController::class, 'surveyQrCode'])->name('survey-qr-code');

    Route::get('trigger-survey', [TriggerSurveyController::class, 'triggerSurvey'])->name('trigger-survey');
    Route::get('channel-configurations', [TriggerSurveyController::class, 'channelConfigurations'])->name('channel-configurations');
    Route::get('template-configurations', [TriggerSurveyController::class, 'templateConfigurations'])->name('template-configurations');
    Route::get('whatsapp-channel', [TriggerSurveyController::class, 'whatsappChannel'])->name('whatsapp-channel');
    Route::get('email-channel', [TriggerSurveyController::class, 'emailChannel'])->name('email-channel');
    Route::get('transaction', [TriggerSurveyController::class, 'transaction'])->name('transaction');
    Route::get('trigger-survey-excel', [TriggerSurveyController::class, 'triggerSurveyExcel'])->name('trigger-survey-excel');

    Route::get('client-settings', [ActionPlanningController::class, 'index'])->name('client-settings');
    Route::get('ticket/{id?}', [ActionPlanningController::class, 'ticketIndex'])->name('ticket-index');
    Route::get('ticket-overview/{id}', [ActionPlanningController::class, 'ticketOverview'])->name('ticket-overview');

    Route::get('alert-template', [ActionPlanningController::class, 'alertTemplate'])->name('alert-template');
    Route::get('/alert-templates', [ActionPlanningController::class, 'index'])->name('alert.templates');
    Route::post('/alert-templates/store', [ActionPlanningController::class, 'store'])->name('alert.templates.store');
    Route::get('/alert-templates/{id}', [ActionPlanningController::class, 'show'])->name('alert.templates.show');
    Route::post('/alert-templates/update/{id}', [ActionPlanningController::class, 'update'])->name('alert.templates.update');
    Route::delete('/alert-templates/delete/{id}', [ActionPlanningController::class, 'delete'])->name('alert.templates.delete');
    Route::get('/alert-templates', [ActionPlanningController::class, 'index'])->name('alert.templates');
    Route::get('/alert-templates-filter', [ActionPlanningController::class, 'filter'])->name('alert.templates.filter');

    Route::get('action-planning/{id?}', [ActionPlanningController::class, 'actionPlanning'])->name('action-planning');
    Route::get('action-planning-listing', [ActionPlanningController::class, 'actionPlanningListing'])->name('action-planning-listing');
    Route::get('support-team', [ActionPlanningController::class, 'teamSupport'])->name('team-support');
    Route::get('view-category', [ActionPlanningController::class, 'viewCategory'])->name('view-category');
    Route::get('category.create', [ActionPlanningController::class, 'createCategory'])->name('category.create');
    Route::get('/team-details/{id?}', [ActionPlanningController::class, 'teamDetails'])->name('team-details');
    Route::get('/sub-category/{id?}', [ActionPlanningController::class, 'subCategory'])->name('sub-category');
    Route::get('/escalation-matrix/{teamId?}/{id?}', [ActionPlanningController::class, 'escalationMatrix'])
        ->name('escalation-matrix');

    Route::controller(DashboardController::class)->group(function () {
        Route::get('dashboard-campaign', 'dashboardCampaign')->name('dashboard.campaign');
        Route::get('dashboard-snapshot/{id}', 'dashboardSnapshot')->name('dashboard.snapshot');
        Route::get('sentiment-analysis/{id}', 'sentimentAnalysis')->name('dashboard.sentiment-analysis');
        Route::get('trend-analysis/{id}', 'trendAnalysis')->name('dashboard.trend-analysis');
        Route::get('customer-vocs/{id}', 'customerVocs')->name('dashboard.customer-vocs');
    });

    Route::get('keyAnalytics', [DemoController::class, 'keyAnalytics'])->name('summary.analytics');
    Route::get('filter-summary/{id}', [DemoController::class, 'filterSummary'])->name('filter.summary');
    Route::get('dashboard-summary', [DemoController::class, 'summaryDashboard'])->name('summary.dashboard');
    Route::get('add-campaign', [DemoController::class, 'addCampaign'])->name('add.campaign');
    Route::get('summary-campaign', [DemoController::class, 'summaryCampaign'])->name('summary.campaign');
    Route::get('survey-analytics', [DemoController::class, 'surveyAnalytics'])->name('survey.analytics');
    Route::get('text-analytics', [DemoController::class, 'textAnalytics'])->name('text.analytics');
    Route::get('geographical-drilldown', [DemoController::class, 'index'])->name('geographical.drilldown');
    Route::get('state-wise-analysis', [DemoController::class, 'index'])->name('demo.dashboard');
    Route::get('getZones', [DemoController::class, 'getZones']);
    Route::get('ai-popup', [DemoController::class, 'aiPopup']);
    Route::get('/nps/states', [DemoController::class, 'getStates']);
    Route::get('/nps/journeys', [DemoController::class, 'getJourneys']);
    Route::get('/nps/touchpoints', [DemoController::class, 'getTouchpoints']);
    Route::get('sentiment-chart', [DemoController::class, 'sentimentChart'])->name('sentiment.chart');
    Route::get('nps-search', [DemoController::class, 'npsSearch'])->name('demo.nps.search');
    Route::get('response-analysis', [DemoController::class, 'responseAnalysis'])->name('demo.response.analysis');
    Route::get('social-media-tabs', [DemoController::class, 'socialMediaTabs'])->name('demo.social.media.tabs');
    Route::get('quadrant-analysis', [DemoController::class, 'quadrant'])->name('demo.quadrant');
    Route::get('benchmarking', [DemoController::class, 'benchmarking'])->name('demo.benchmarking');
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
    Route::get('customer-loyalty/{id?}', [DemoController::class, 'loyalty'])->name('story.loyalty');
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

//Survey Routes
Route::get('take-survey', [SurveyController::class, 'index'])->name('survey.index');
Route::post('/start-survey', [SurveyController::class, 'startSurvey'])->name('survey.start');
Route::get('/survey/rating/{survey_entry_id}', [SurveyController::class, 'showRatingPage'])->name('survey.rating');

Route::post('/survey/save-rating', [SurveyController::class, 'saveRating'])->name('survey.saveRating');

Route::get('/survey/category/{survey_entry_id}', [SurveyController::class, 'showCategoryPage'])->name('survey.showCategoryPage');
Route::post('/survey/category/store', [SurveyController::class, 'storeCategory'])->name('store.category');
Route::get('/survey/feedback/{survey_entry_id}', [SurveyController::class, 'feedback'])->name('survey.feedback');
Route::post('/survey/feedback-submit', [SurveyController::class, 'storeFeedback'])->name('survey.feedback.submit');
Route::get('/survey/thank-you', [SurveyController::class, 'thankYou'])->name('survey.thankYou');


// routes/web.php
Route::get('/runDailyBehaviourFlow', [AgentBehaviourVocController::class, 'runDailyBehaviourFlow']);
Route::get('/notifyStakeholder', [AgentBehaviourVocController::class, 'notifyStakeholder']);
Route::get('/delivery-survey', [DeliverySurveyController::class, 'create']);
Route::get('/thankyou', [DeliverySurveyController::class, 'thankYou']);
// Route::post('/delivery-survey', [DeliverySurveyController::class, 'store'])->name('delivery.survey.store');
Route::get('/voc/analyze-category', [AgentBehaviourVocController::class, 'apiForCategory']);
Route::get('/assginTickets', [AgentBehaviourVocController::class, 'assginTickets']);


Route::get('/warning-pdf/{employee}', function ($employee) {

    $filePath = public_path("attachment/warning_{$employee}.pdf");

    if (!file_exists($filePath)) {
        abort(404);
    }

    return response()->file(
        $filePath,
        [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'inline; filename="warning_' . $employee . '.pdf"',
        ]
    );
});

Route::get('/warning/{employee}', function ($employee) {

    // Internal employee id
    $emp_id = Employee::where('emp_id', $employee)->value('id');

    if (!$emp_id) {
        abort(404, 'Employee not found');
    }

    // WARNING record
    $record = DB::table('emp_voc_behaviour_tracker')
        ->where('emp_id', $emp_id)
        ->where('action_level', 'WARNING')
        ->latest('updated_at')
        ->first();

    if (!$record) {
        abort(404, 'No WARNING record found');
    }

    // VOCs from voc_alerts
    $vocs = DB::table('voc_alerts')
        ->where('emp_id', $emp_id) // voc_alerts.emp_id is VARCHAR
        ->whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->select(
            'touchpoint',
            'response_date',
            'nps_score',
            'customer_verbatim',
            'category',
            'sentiment',
            'priority_level',
            'is_critical'
        )
        ->orderBy('created_at', 'desc')
        ->get();

    return view('warning.show', compact('employee', 'record', 'vocs'));
});

Route::get('/import-nps', function () {
    Excel::import(new NpsFeedbackImport, storage_path('app/nps_data.xlsx'));
    return 'NPS Data Imported Successfully';
});


Route::get('/testConnection', [TenantVendorController::class, 'testConnection']);
Route::get('/sendTestSms', [TenantVendorController::class, 'sendTestSms']);
Route::get('/testRunTrigger/{triggerId}', [TenantVendorController::class, 'testRunTrigger']);



Route::get('/cx-survey', [CxFestController::class, 'cxSurvey'])->name('cx-survey');
Route::post('/send-sms', [SurveyController::class, 'sendSms']);
Route::post('/survey/start', [CxFestController::class, 'storeUser'])->name('survey.start.store');
Route::get('/survey/skip', [CxFestController::class, 'skip'])->name('survey.skip');
Route::get('/survey/q1/{id}', [CxFestController::class, 'q1'])->name('survey.q1');
Route::post('/survey/q1/{id}', [CxFestController::class, 'storeQ1'])->name('survey.q1.store');
Route::post('/survey/q1-like/{id}', [CxFestController::class, 'storeQ1Like'])->name('survey.q1.like');
Route::post('/survey/q1-improve/{id}', [CxFestController::class, 'storeQ1Improve'])->name('survey.q1.improve');
Route::get('/survey/q3/{id}', [CxFestController::class, 'q3'])->name('survey.q3');
Route::post('/survey/q3/{id}', [CxFestController::class, 'storeQ3'])->name('survey.q3.store');
Route::get('/survey/q4/{id}', [CxFestController::class, 'q4'])->name('survey.q4');
Route::post('/survey/q4/{id}', [CxFestController::class, 'storeQ4'])->name('survey.q4.store');
Route::get('/survey/thankyou/{id?}', [CxFestController::class, 'thankyou'])->name('survey.thankyou');
Route::get('/rate-delivery-survey/{id}', [CxFestController::class, 'rateDeliverySurvey'])->name('rate-delivery-survey');
Route::post('/survey/delivery/{id}', [CxFestController::class, 'storeDeliverySurvey'])->name('delivery.survey.store');
