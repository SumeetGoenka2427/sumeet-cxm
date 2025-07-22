<div class="container mt-5 p-5">
    <h2 class="fw-bold mb-4">Survey List</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-end mb-3">
                <button class="btn btn-primary" wire:click="openModal">
                    + Create Survey
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Survey Name</th>
                            <th scope="col">Edit</th>
                            <th scope="col">Preview</th>
                            <th scope="col">Created At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($surveys as $index => $survey)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $survey->name }}</td>
                                <td>
                                    <a href="{{ route('create-survey', ['surveyId' => $survey->id]) }}"
                                        class="btn btn-warning btn-sm">
                                        Edit Survey
                                    </a>
                                </td>
                                <td>
                                    <a href="{{ route('survey-preview', ['surveyId' => $survey->id]) }}"
                                        class="btn btn-outline-secondary btn-sm">
                                        Preview Survey
                                    </a>
                                </td>
                                <td>{{ $survey->created_at->format('d M Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No surveys available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($showModal)
        <div class="modal fade show d-block" tabindex="-1" style="background: rgba(0,0,0,0.5);" role="dialog">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Create Survey</h5>
                        <button type="button" class="btn-close" wire:click="closeModal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="text" class="form-control" placeholder="Survey Name"
                            wire:model.defer="surveyName">
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" wire:click="closeModal">Cancel</button>
                        <button class="btn btn-primary" wire:click="saveSurvey">Save</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
