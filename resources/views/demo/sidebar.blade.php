 <div class="sideBar">
     <div class="sideBarMenu">
         <ul class="mt-3">

           
             <li class="{{ request()->routeIs('summary.dashboard') ? 'current' : '' }}">
                 <a href="{{ route('summary.dashboard') }}">Dashboard</a>
             </li>

             <li class="{{ request()->routeIs('demo.dashboard') ? 'current' : '' }}">
                 <a href="{{ route('demo.dashboard') }}">Geographical Drilldown</a>
             </li>

             <li class="pb-4">
                 <a data-bs-toggle="collapse" href="#analysisMenu" role="button" aria-expanded="false"
                     aria-controls="analysisMenu" class="d-flex justify-content-between align-items-center">
                     Analysis
                     <span class="ms-auto">
                         <i class="bi bi-chevron-down small"></i>
                     </span>
                 </a>
                 <ul class="collapse list-unstyled ps-3 mb-0 pt-3 {{ request()->routeIs(
                     'sentiment.chart',
                     'demo.nps.search',
                     'regionNps',
                     'demo.crosstab',
                     'googleReviews',
                     'wordTree',
                 )
                     ? 'show'
                     : '' }}"
                     id="analysisMenu">

                     <li class="{{ request()->routeIs('sentiment.chart') ? 'current' : '' }}">
                         <a href="{{ route('sentiment.chart') }}">Category & Sentiment</a>
                     </li>
                     <li class="{{ request()->routeIs('demo.nps.search') ? 'current' : '' }}">
                         <a href="{{ route('demo.nps.search') }}">NPS Search</a>
                     </li>
                     <li class="{{ request()->routeIs('regionNps') ? 'current' : '' }}">
                         <a href="{{ route('regionNps') }}">State Wise NPS</a>
                     </li>
                     <li class="{{ request()->routeIs('demo.crosstab') ? 'current' : '' }}">
                         <a href="{{ route('demo.crosstab') }}">Crosstab</a>
                     </li>
                     <li class="{{ request()->routeIs('googleReviews') ? 'current' : '' }}">
                         <a href="{{ route('googleReviews') }}">Google Reviews</a>
                     </li>
                     <li class="{{ request()->routeIs('wordTree') ? 'current' : '' }}">
                         <a href="{{ route('wordTree') }}">Keyword Trends</a>
                     </li>
                 </ul>
             </li>

             <li class="pb-4">
                 <a data-bs-toggle="collapse" href="#storyTellingMenu" role="button" aria-expanded="false"
                     aria-controls="storyTellingMenu" class="d-flex justify-content-between align-items-center">
                     Story Telling
                     <span class="ms-auto">
                         <i class="bi bi-chevron-down small"></i>
                     </span>
                 </a>
                 <ul class="collapse list-unstyled ps-3 mb-0 pt-3 {{ request()->routeIs('story.tree', 'story.house', 'story.loyalty', 'story.360', 'story.quadrant')
                     ? 'show'
                     : '' }}"
                     id="storyTellingMenu">

                     <li class="{{ request()->routeIs('story.loyalty') ? 'current' : '' }}">
                         <a href="{{ route('story.loyalty') }}">Customer Loyalty</a>
                     </li>
                     <li class="{{ request()->routeIs('story.tree') ? 'current' : '' }}">
                         <a href="{{ route('story.tree') }}">Journey 1</a>
                     </li>
                     <li class="{{ request()->routeIs('story.house') ? 'current' : '' }}">
                         <a href="{{ route('story.house') }}">Journey 2</a>
                     </li>
                     <li class="{{ request()->routeIs('story.360') ? 'current' : '' }}">
                         <a href="{{ route('story.360') }}">360 View</a>
                     </li>
                     <li class="{{ request()->routeIs('story.quadrant') ? 'current' : '' }}">
                         <a href="{{ route('story.quadrant') }}">Quadrant Analysis</a>
                     </li>
                 </ul>
             </li>
             <li class="{{ request()->routeIs('ai.index') ? 'current' : '' }}">
                 <a href="{{ route('ai.index') }}" wire:navigate>Ai Analyzer</a>
             </li>
             <li class="{{ request()->routeIs('demo.social.media.tabs') ? 'current' : '' }}">
                 <a href="{{ route('demo.social.media.tabs') }}">Social Media VOC</a>
             </li>
             <li class="{{ request()->routeIs('user') ? 'current' : '' }}">
                 <a href="{{ route('user') }}" wire:navigate>User Management</a>
             </li>
             <li class="{{ request()->routeIs('ticket.create') ? 'current' : '' }}">
                 <a href="{{ route('ticket.create') }}">Create Ticket</a>
             </li>

         </ul>

         <form method="POST" action="{{ route('logout') }}">
             @csrf
             <button type="submit" class="logoutBtn mt-4">
                 <img src="{{ asset('dashboard-img/logoutIocn.svg') }}" alt="Log Out" width="20"> Log Out
             </button>
         </form>
     </div>
 </div>
