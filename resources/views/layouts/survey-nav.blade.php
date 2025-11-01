<header class="surveyNavHeader">
    <nav class="d-flex flex-wrap justify-content-center align-items-center gap-4 navList py-2 border-bottom">
        <a href="{{ route('create-survey', ['surveyId' => $surveyId]) }}" wire:navigate
            class="surveyNavLink {{ Route::is('create-survey') ? 'active' : '' }}">
            Create Survey
        </a>
        <a href="{{ route('survey.theming', ['surveyId' => $surveyId]) }}" wire:navigate
            class="surveyNavLink {{ Route::is('survey.theming') ? 'active' : '' }}">
            Survey Theme
        </a>
        <a href="{{ route('survey.behavior', ['surveyId' => $surveyId]) }}" wire:navigate
            class="surveyNavLink {{ Route::is('survey.behavior') ? 'active' : '' }}">
            Survey Behavior
        </a>
        <a href="{{ route('survey-add-logic', ['surveyId' => $surveyId]) }}" wire:navigate
            class="surveyNavLink {{ Route::is('survey-add-logic') ? 'active' : '' }}">
            Survey Add Logic
        </a>
        <a href="{{ route('survey-language', ['surveyId' => $surveyId]) }}" wire:navigate
            class="surveyNavLink {{ Route::is('survey-language') ? 'active' : '' }}">
            Survey Language
        </a>
        <a href="{{ route('survey-metadata', ['surveyId' => $surveyId]) }}" wire:navigate
            class="surveyNavLink {{ Route::is('survey-metadata') ? 'active' : '' }}">
            Survey Metadata
        </a>
    </nav>
</header>

<style>
    /* --- Survey Navigation Header Styles --- */
    .surveyNavHeader {
        background-color: #f8f9fa;
        /* Light gray background */
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        position: sticky;
        top: 60px;
        z-index: 10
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
        transition: all 0.2s ease;
        position: relative;
    }

    .surveyNavLink::after {
        content: "";
        position: absolute;
        bottom: -8px;
        left: 0;
        right: 0;
        height: 2px;
        background: #004182;
        transition: width 0.3s ease;
        width: 0;
        margin: auto;
    }

    .surveyNavLink:hover {
        color: #004182;
        /* Bootstrap primary */
    }

    .surveyNavLink.active:after,
    .surveyNavLink:hover:after {
        width: 100%;
    }

    .surveyNavLink.active {
        color: #004182;
        border-color: #004182;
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
