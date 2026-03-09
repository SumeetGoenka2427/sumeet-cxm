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
                            <th>ID</th>
                            <th>Team Name</th>
                            <th>Survey</th>
                            <th>Category</th>
                            <th>Members</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teams as $team)
                            <tr>
                                <td>{{ $team->id }}</td>
                                <td>{{ $team->team_name }}</td>
                                <td>{{ $team->survey?->name ?? 'N/A' }}</td>
                                <td>{{ $team->category }}</td>
                                <td>{{ $team->members->count() }}</td>
                                <td>
                                    <span class="badge {{ $team->status ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $team->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $team->created_at->format('Y-m-d') }}</td>
                                <td>
                                    <a href="{{ route('team-details', ['id' => base64_encode($team->id)]) }}"
                                        class="btn btn-sm btn-primary">
                                        Edit
                                    </a>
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
