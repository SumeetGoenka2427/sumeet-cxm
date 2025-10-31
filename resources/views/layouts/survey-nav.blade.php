<header class="surveyNavHeader">
    <nav class="d-flex flex-wrap justify-content-center align-items-center gap-4 navList py-2 border-bottom">
        <a href="{{ route('create-survey', ['surveyId' => $surveyId]) }}"
            class="surveyNavLink {{ Route::is('create-survey') ? 'active' : '' }}">
            Create Survey
        </a>
        <a href="{{ route('survey.theming', ['surveyId' => $surveyId]) }}"
            class="surveyNavLink {{ Route::is('survey.theming') ? 'active' : '' }}">
            Survey Theme
        </a>
        <a href="{{ route('survey.behavior', ['surveyId' => $surveyId]) }}"
            class="surveyNavLink {{ Route::is('survey.behavior') ? 'active' : '' }}">
            Survey Behavior
        </a>
        <a href="{{ route('survey-add-logic', ['surveyId' => $surveyId]) }}"
            class="surveyNavLink {{ Route::is('survey-add-logic') ? 'active' : '' }}">
            Survey Add Logic
        </a>
        <a href="{{ route('survey-language', ['surveyId' => $surveyId]) }}"
            class="surveyNavLink {{ Route::is('survey-language') ? 'active' : '' }}">
            Survey Language
        </a>
        <a href="{{ route('survey-metadata', ['surveyId' => $surveyId]) }}"
            class="surveyNavLink {{ Route::is('survey-metadata') ? 'active' : '' }}">
            Survey Metadata
        </a>
    </nav>
</header>

<style>
/* --- Survey Navigation Header Styles --- */
.surveyNavHeader {
    background-color: #f8f9fa; /* Light gray background */
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    position: sticky;
    top: 80px;
}

.surveyNavHeader .navList {
    margin: 0 auto;
    max-width: 1200px;
}

.surveyNavLink {
    color: #555;
    font-weight: 500;
    text-decoration: none;
    padding: 6px 10px;
    border-bottom: 2px solid transparent;
    transition: all 0.2s ease;
}

.surveyNavLink:hover {
    color: #0d6efd; /* Bootstrap primary */
    border-color: #0d6efd;
}

.surveyNavLink.active {
    color: #0d6efd;
    border-color: #0d6efd;
    font-weight: 600;
}

/* Responsive (mobile) adjustments */
@media (max-width: 768px) {
    .surveyNavHeader nav {
        flex-wrap: wrap;
        gap: 0.75rem;
        text-align: center;
    }
    .surveyNavLink {
        display: inline-block;
        padding: 8px 5px;
        font-size: 0.95rem;
    }
}
</style>
