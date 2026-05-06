<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')

        <div class="cardBox mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fs-6 mb-0">Teams List</h5>

                <a href="{{ route('team-details') }}" class="btn orangeBtn">
                    Add New
                </a>
            </div>
            <div class="table-responsive">
                <table class="table tableDivBox">
                    <thead>
                        <tr>
                            <th style="width:5%">ID</th>
                            <th style="width:20%">Team Name</th>
                            <th style="width:30%">Categories</th>
                            <th style="width:10%">Members</th>
                            <th style="width:10%">Status</th>
                            <th style="width:10%">Created</th>
                            <th style="width:15%">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teams as $team)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-black">{{ $team->team_name }}</td>
                                {{-- <td>{{ $team->survey?->name ?? 'N/A' }}</td> --}}
                                <td>{{ $team->category_names }}</td>
                                <td>{{ $team->members->count() }}</td>
                                <td>
                                    <span class="badge {{ $team->status ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $team->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $team->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <div class="dropdown actionDropdown">
                                        <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>

                                        <ul class="dropdown-menu">

                                            <a href="{{ route('team-details', ['id' => base64_encode($team->id)]) }}"
                                                class="dropdown-item">
                                                Edit
                                            </a>

                                        </ul>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">No teams found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $teams->links() }}
            </div>
        </div>
    </div>
</div>
