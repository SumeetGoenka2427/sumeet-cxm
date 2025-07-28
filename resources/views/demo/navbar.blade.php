<header class="mainHeader p-0">
    <style>
        .navbar-nav .nav-link.active,
        .dropdown-menu .dropdown-item.active {
            color: #000 !important;
            font-weight: 600 !important;
        }

        .navbar-nav .nav-link:hover,
        .dropdown-menu .dropdown-item:hover {
            color: #000 !important;
            font-weight: 600;
        }

        .navbar-nav .nav-link {
            margin: 0 10px;
            color: #000 !important;
        }

        .navbar {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem;
        }

        .dropdown-header {
            font-size: 0.85rem;
            font-weight: bold;
            color: #6c757d;
        }
    </style>

    <div class="container-fluid">
        <nav class="navbar navbar-expand-lg">
            <!-- Logo -->
            <a class="navbar-brand d-flex align-items-center me-5" href="{{ route('summary.dashboard') }}">
                <img src="{{ asset('dashboard-img/logo.svg') }}" alt="Logo" style="width: 90px; height: auto;">
            </a>

            <!-- Toggle Button (Mobile) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar"
                aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Nav Links -->
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">

                    <!-- Dashboard -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('summary.dashboard') ? 'active' : '' }}"
                            href="{{ route('summary.dashboard') }}" wire:navigate>Dashboard</a>
                    </li>

                    <!-- Geo Insights -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('demo.dashboard') ? 'active' : '' }}"
                            href="{{ route('demo.dashboard') }}" wire:navigate>Geo Insights</a>
                    </li>

                    <!-- Analysis Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('sentiment.chart', 'demo.nps.search', 'regionNps', 'demo.crosstab', 'googleReviews', 'wordTree') ? 'active' : '' }}"
                            href="#" id="analysisDropdown" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Analysis
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="analysisDropdown">
                            <h6 class="dropdown-header">Analysis Tools</h6>
                            <li><a class="dropdown-item {{ request()->routeIs('sentiment.chart') ? 'active' : '' }}"
                                    href="{{ route('sentiment.chart') }}">Sentiment & Categories</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('demo.nps.search') ? 'active' : '' }}"
                                    href="{{ route('demo.nps.search') }}" wire:navigate>NPS Search</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('regionNps') ? 'active' : '' }}"
                                    href="{{ route('regionNps') }}">State-wise NPS</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('demo.crosstab') ? 'active' : '' }}"
                                    href="{{ route('demo.crosstab') }}" wire:navigate>Crosstab Analysis</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('googleReviews') ? 'active' : '' }}"
                                    href="{{ route('googleReviews') }}">Google Reviews</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('wordTree') ? 'active' : '' }}"
                                    href="{{ route('wordTree') }}">Keyword Tree</a></li>
                        </ul>
                    </li>

                    <!-- Storytelling Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('story.tree', 'story.house', 'story.loyalty', 'story.360', 'story.quadrant') ? 'active' : '' }}"
                            href="#" id="storyDropdown" role="button" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Narratives
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="storyDropdown">
                            <h6 class="dropdown-header">Storytelling Views</h6>
                            <li><a class="dropdown-item {{ request()->routeIs('story.loyalty') ? 'active' : '' }}"
                                    href="{{ route('story.loyalty') }}" wire:navigate>Customer Loyalty</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('story.tree') ? 'active' : '' }}"
                                    href="{{ route('story.tree') }}" wire:navigate>Journey 1</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('story.house') ? 'active' : '' }}"
                                    href="{{ route('story.house') }}">Journey 2</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('story.360') ? 'active' : '' }}"
                                    href="{{ route('story.360') }}" wire:navigate>360° View</a></li>
                            <li><a class="dropdown-item {{ request()->routeIs('story.quadrant') ? 'active' : '' }}"
                                    href="{{ route('story.quadrant') }}" wire:navigate>Quadrant Analysis</a></li>
                        </ul>
                    </li>

                    <!-- AI Analyzer -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ai.index') ? 'active' : '' }}"
                            href="{{ route('ai.index') }}">AI Analyzer</a>
                    </li>

                    <!-- Social Media VOC -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('demo.social.media.tabs') ? 'active' : '' }}"
                            href="{{ route('demo.social.media.tabs') }}" wire:navigate>Social VOC</a>
                    </li>

                    <!-- User Management -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('user') ? 'active' : '' }}"
                            href="{{ route('user') }}" wire:navigate>Users</a>
                    </li>
                </ul>

                <!-- Profile Dropdown -->
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#"
                            id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle fs-5 me-2"></i> Profile
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('ticket.create') ? 'active' : '' }}"
                                    href="{{ route('ticket.create') }}">
                                    <i class="bi bi-life-preserver me-2"></i> Support
                                </a>
                            </li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>

            </div>
        </nav>
    </div>
</header>
