<li>
    <a href="{{ route('create-survey', ['surveyId' => $surveyId]) }}"
        class="surveyNavLink {{ Route::is('create-survey') ? 'active' : '' }}">
        <img src="{{ asset('dashboard-img/icon12.svg') }}" alt="">Create
    </a>
</li>
<li>
    <a href="{{ route('survey.theming', ['surveyId' => $surveyId]) }}"
        class="surveyNavLink {{ Route::is('survey.theming') ? 'active' : '' }}">
        <img src="{{ asset('dashboard-img/icon12.svg') }}" alt="">Theme
    </a>
</li>
<li>
    <a href="{{ route('survey.behavior', ['surveyId' => $surveyId]) }}"
        class="surveyNavLink {{ Route::is('survey.behavior') ? 'active' : '' }}">
        <img src="{{ asset('dashboard-img/icon12.svg') }}" alt="">Setting
    </a>
</li>
<li>
    <a href="{{ route('survey-add-logic', ['surveyId' => $surveyId]) }}"
        class="surveyNavLink {{ Route::is('survey-add-logic') ? 'active' : '' }}">
        <img src="{{ asset('dashboard-img/icon12.svg') }}" alt="">Add Logic
    </a>
</li>
<li>
    <a href="{{ route('survey-language', ['surveyId' => $surveyId]) }}"
        class="surveyNavLink {{ Route::is('survey-language') ? 'active' : '' }}">
        <img src="{{ asset('dashboard-img/icon12.svg') }}" alt="">Language
    </a>
</li>
<li>
    <a href="{{ route('survey-metadata', ['surveyId' => $surveyId]) }}"
        class="surveyNavLink {{ Route::is('survey-metadata') ? 'active' : '' }}">
        <img src="{{ asset('dashboard-img/icon12.svg') }}" alt="">Metadata
    </a>
</li>
