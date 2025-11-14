<div class="dashboardMain mainSection bg-light pb-4 ps-0">
    <div class="container">

        <!-- Form Card -->
        <div class="cardBox mb-4">
            <h5 class="fs-6 fw-semibold mb-3">{{ $edit_id ? 'Edit Template' : 'Add New Template' }}</h5>

            <form wire:submit.prevent="saveTemplate" class="row g-3 surveyForm">
                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="Template Name"
                        wire:model.defer="template_name">
                    @error('template_name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="Short Description"
                        wire:model.defer="short_description">
                    @error('short_description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-12">
                    <textarea class="form-control" placeholder="Long Description" wire:model.defer="long_description"></textarea>
                    @error('long_description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6">
                    <input type="text" class="form-control" placeholder="Option" wire:model.defer="option">
                    @error('option')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-12 d-flex justify-content-center gap-2">
                    <button type="submit" class="btn orangeBtn px-4">{{ $edit_id ? 'Update' : 'Save' }}</button>
                    @if ($edit_id)
                        <button type="button" wire:click="resetInput"
                            class="btn btn-secondary btn-sm py-2 px-4">Cancel</button>
                    @endif
                </div>
            </form>
        </div>

        <!-- Listing Card -->
        <div class="cardBox">
            <h5 class="fs-6 fw-semibold mb-3">Template List</h5>
            <table class="table align-middle tableDivBox mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="8%">#</th>
                        <th>Template Name</th>
                        <th>Short Description</th>
                        <th>Long Description</th>
                        <th width="25%">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($templates as $t)
                        <tr wire:key="template-{{ $t->id }}">
                            <td>{{ $t->id }}</td>
                            <td>{{ $t->template_name }}</td>
                            <td>{{ $t->short_description ?? '-' }}</td>
                            <td>{{ $t->long_description ?? '-' }}</td>
                            <td>
                                <div class="dropdown actionDropdown">
                                    <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a href="javascript:void(0);"
                                                wire:click="editTemplate({{ $t->id }})" class="">
                                                Edit
                                            </a></li>
                                        <li><a href="javascript:void(0);"
                                                wire:click="addSurvey({{ $t->id }})">
                                                Add Survey
                                            </a></li>
                                        <li><a href="javascript:void(0);"
                                                wire:click="deleteTemplate({{ $t->id }})"
                                                onclick="confirm('Are you sure?') || event.stopImmediatePropagation()"
                                                class="" title="Preview">
                                                Delete
                                            </a></li>

                                    </ul>
                                </div>
                                {{-- <div class="d-flex gap-2">
                                        <button wire:click="editTemplate({{ $t->id }})"
                                            class="btn btn-sm btn-info">Edit</button>
                                        <button wire:click="deleteTemplate({{ $t->id }})"
                                            class="btn btn-sm btn-danger"
                                            onclick="confirm('Are you sure?') || event.stopImmediatePropagation()">Delete</button>
                                    </div> --}}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">No templates found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
