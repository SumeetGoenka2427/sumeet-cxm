<div>
    <div class="container">
        @livewire('survey.survey-sidebar')
        <div class="dashboardMain mainSection">
            @include('layouts.survey-nav-header')
            <div class="d-flex justify-content-between align-items-center mb-3">

                <h5 class="fs-6 mb-0">Team Configuration</h5>

                <ul class="nav nav-tabs memberTabs">

                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#teamTab" type="button">
                            Team
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#escalationTab" type="button">
                            Escalation Matrix
                        </button>
                    </li>

                </ul>

            </div>
            <div class="tab-content">

                <div class="tab-pane fade show active" id="teamTab">

                    <div class="cardBox mb-3">
                        <h5 class="fs-6 mb-3">Team Identity</h5>

                        <div class="row surveyForm">
                            <div class="col-md-6">
                                <label class="form-label">Team Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('team_name') is-invalid @enderror"
                                    placeholder="Team Name" wire:model="team_name">
                                @error('team_name')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label
                                    class="form-label fw-semibold text-secondary small text-uppercase">Category</label>

                                <div class="chip-container">
                                    @foreach ($categories as $category)
                                        <span wire:click="toggleCategory({{ $category->id }})"
                                            class="chip {{ in_array($category->id, $category_id) ? 'chip-active' : '' }}">
                                            {{ $category->name }}
                                            @if (in_array($category->id, $category_id))
                                                <span class="chip-x">✕</span>
                                            @endif
                                        </span>
                                    @endforeach
                                </div>

                                @error('category_id')
                                    <span class="text-danger" style="font-size:0.75rem">{{ $message }}</span>
                                @enderror
                            </div>

                            <style>
                                .chip-container {
                                    display: flex;
                                    flex-wrap: wrap;
                                    gap: 6px;
                                    padding: 10px 12px;
                                    border: 1.5px solid #e2e8f0;
                                    border-radius: 10px;
                                    background: #f8fafc;
                                    max-height: 130px;
                                    overflow-y: auto;
                                }

                                .chip-container::-webkit-scrollbar {
                                    width: 4px;
                                }

                                .chip-container::-webkit-scrollbar-thumb {
                                    background: #cbd5e1;
                                    border-radius: 4px;
                                }

                                .chip {
                                    display: inline-flex;
                                    align-items: center;
                                    gap: 5px;
                                    padding: 4px 12px;
                                    border-radius: 999px;
                                    border: 1.5px solid #cbd5e1;
                                    background: #ffffff;
                                    color: #475569;
                                    font-size: 0.78rem;
                                    font-weight: 500;
                                    cursor: pointer;
                                    user-select: none;
                                    transition: all 0.15s ease;
                                    white-space: nowrap;
                                }

                                .chip:hover {
                                    border-color: #3b82f6;
                                    color: #3b82f6;
                                    background: #eff6ff;
                                }

                                .chip-active {
                                    background: #1e40af;
                                    border-color: #1e40af;
                                    color: #fff;
                                }

                                .chip-active:hover {
                                    background: #1e3a8a;
                                    border-color: #1e3a8a;
                                    color: #fff;
                                }

                                .chip-x {
                                    font-size: 0.65rem;
                                    opacity: 0.8;
                                }
                            </style>

                            <div class="col-md-6">
                                <label class="form-label">Survey <span class="text-danger">*</span></label>
                                <select class="form-select @error('survey') is-invalid @enderror" wire:model="survey">
                                    <option value="">Select Survey</option>
                                    @foreach ($surveys as $id => $data)
                                        <option value="{{ $id }}">
                                            {{ $data }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('survey')
                                    <span class="text-danger small">{{ $message }}</span>
                                @enderror
                            </div>


                            <div class="col-md-6 d-flex align-items-center gap-2 pt-3">
                                <label class="form-label mb-0">Status</label>
                                <div class="form-check form-switch d-flex align-items-center gap-2 ps-0 mb-0">
                                    <input class="form-check-input d-none" type="checkbox" id="flipCheck0"
                                        wire:model="status">
                                    <label for="flipCheck0" class="toggleSwitch"></label>
                                    <span class="fs-7 fw-semibold {{ $status ? 'text-success' : 'text-danger' }}">
                                        {{ $status ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="cardBox mb-3">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                            <h5 class="fs-6 mb-0">Member Configuration</h5>
                            {{-- <ul class="nav nav-tabs memberTabs">
                                <li class="nav-item">
                                    <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#userTab"
                                        type="button">User</button>
                                </li>
                                <li class="nav-item">
                                    <button class="nav-link" data-bs-toggle="tab" data-bs-target="#hierarchyTab"
                                        type="button">Hierarchy</button>
                                </li>
                            </ul> --}}
                        </div>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="userTab">

                                <ul class="memberList my-md-4 surveyForm">

                                    @foreach ($members as $index => $member)
                                        <li wire:key="member-{{ $index }}">
                                            <div class="memberBox d-flex gap-2">
                                                <select class="form-select mb-0"
                                                    wire:model.live="members.{{ $index }}.role_id">
                                                    <option value="">Select Role</option>
                                                    @foreach ($roles as $roleId => $roleName)
                                                        <option value="{{ $roleId }}">{{ $roleName }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <select class="form-select mb-0"
                                                    wire:model="members.{{ $index }}.user_id">
                                                    <option value="">Select Member</option>
                                                    @if (isset($users[$index]))
                                                        @foreach ($users[$index] as $userId => $userName)
                                                            <option value="{{ $userId }}">{{ $userName }}
                                                            </option>
                                                        @endforeach
                                                    @endif
                                                </select>

                                                <!-- Moderator checkbox -->
                                                <div class="cstmCheckbox d-flex align-items-center gap-1">
                                                    <input type="checkbox" class="d-none"
                                                        wire:model="members.{{ $index }}.moderator"
                                                        id="moderator_{{ $index }}">
                                                    <label class="form-check-label"
                                                        for="moderator_{{ $index }}">Moderator</label>
                                                </div>

                                                <div class="remove ms-5 btn btn-danger text-white text-nowrap fs-8" wire:click="removeMember({{ $index }})">× Remove
                                                </div>
                                            </div>
                                        </li>
                                    @endforeach


                                    <li>

                                        <button type="button" class="add-member" wire:click="addMember">

                                            + Add Member

                                        </button>

                                    </li>

                                </ul>
                                <div class="text-end mt-3">

                                    <button type="button" wire:click="save" class="btn orangeBtn">

                                        {{ $isEditing ? 'Update Team' : 'Save Team' }}

                                    </button>

                                </div>
                            </div>

                            {{-- <div class="tab-pane fade" id="hierarchyTab">
                                <div class="surveyForm">
                                    <select class="form-select" wire:model="hierarchyLevel">
                                        <option value="">Select Hierarchy Level</option>
                                        @foreach ($hierarchyOptions as $option)
                                            <option value="{{ $option }}">{{ $option }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                @if (!empty($hierarchyMembers))
                                    <div class="autoMembersCard mt-4">
                                        <div class="d-flex align-items-center gap-2 mb-3 justify-content-between">
                                            <h6 class="mb-0 fs-7">Auto-derived Members</h6>
                                            <span class="system-tag mute fs-8">System Generated</span>
                                        </div>

                                        @foreach ($hierarchyMembers as $member)
                                            <div class="autoMemberBox">
                                                <div class="automember-left">
                                                    <img class="avatar" src="{{ $member['avatar'] }}"
                                                        alt="">
                                                    <div>
                                                        <div class="memberName">{{ $member['name'] }}</div>
                                                        <div class="memberRole">{{ $member['role'] }}</div>
                                                    </div>
                                                </div>
                                                <div class="lockDiv"><i class="fas fa-lock"></i></div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div> --}}
                        </div>
                    </div>

                    {{-- <div class="cardBox mb-3">
                        <h5 class="fs-6 mb-3">Moderator Configuration</h5>
                        <div class="row surveyForm">
                            <div class="col-md-6">
                                <label class="form-label">Moderator Hierarchy</label>
                                <select class="form-select" wire:model="moderatorHierarchy">
                                    <option value="">Select Hierarchy Level</option>
                                    @foreach ($moderatorOptions as $option)
                                        <option value="{{ $option }}">{{ $option }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                        <div class="text-end mt-3">

                            <button type="button" wire:click="save" class="btn orangeBtn">

                                {{ $isEditing ? 'Update Team' : 'Save Team' }}

                            </button>

                        </div>

                    </div> --}}
                </div>



                <div class="tab-pane fade" id="escalationTab">
                    <div class="cardBox mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fs-6 mb-0">Teams List</h5>

                            <a href="{{ route('escalation-matrix', ['teamId' => base64_encode($team_id)]) }}"
                                class="btn orangeBtn">
                                Add Escalation
                            </a>
                        </div>
                        <div class="table-responsive">

                            <table class="table tableDivBox">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Esclation Name</th>
                                        <th>Level</th>
                                        <th>Tat(Hours)</th>
                                        <th>Esclate to</th>
                                        <th>Status</th>
                                        <th>Created</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @forelse ($escalationList as $esc)
                                        <tr>

                                            <td>{{ $esc->id }}</td>

                                            <td>{{ $esc->email_subject }}</td>

                                            <td>Level {{ $esc->level_number }}</td>

                                            <td>{{ $esc->tat_hours }} Hours</td>

                                            <td>{{ $esc->user->name ?? '-' }}</td>

                                            <td>
                                                <span class="badge {{ $esc->status ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $esc->status ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>

                                            <td>{{ $esc->created_at->format('Y-m-d') }}</td>


                                            <td>
                                                <div class="dropdown actionDropdown">
                                                    <button class="dropdownToggleBtn" type="button"
                                                        data-bs-toggle="dropdown" aria-expanded="false">
                                                        <i class="fa-solid fa-ellipsis"></i>
                                                    </button>

                                                    <ul class="dropdown-menu">

                                                        <a href="{{ route('escalation-matrix', ['teamId' => base64_encode($team_id), 'id' => base64_encode($esc->id)]) }}"
                                                            class="dropdown-item">
                                                            Edit
                                                        </a>

                                                    </ul>
                                                </div>
                                            </td>

                                        </tr>

                                    @empty

                                        <tr>
                                            <td colspan="8" class="text-center">No Escalations Found</td>
                                        </tr>
                                    @endforelse

                                </tbody>
                            </table>
                        </div>
                        <div class="mt-3">
                            {{ $escalationList->links() }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
