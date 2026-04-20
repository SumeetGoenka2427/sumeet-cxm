<div class="container">
    @livewire('survey.survey-sidebar')
    <div class="dashboardMain mainSection">
        @include('layouts.survey-nav-header')
        <div class="cardBox mb-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fs-6 mb-0">Existing Workflow Rules</h5>

                <a href="{{ route('action-planning') }}" class="btn orangeBtn">
                    Add New
                </a>
            </div>
            <div class="table-responsive align-middle tableDivBox">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width:8%;">S no.</th>
                            {{-- <th>Survey</th> --}}
                            <th style="width:32%;">Category</th>
                            <th style="width:20%;">Rule Type</th>
                            <th style="width:20%;">Reply Only</th>
                            {{-- <th>Priority</th> --}}
                            <th class="text-center" style="width:20%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                        @forelse($actionPlanningData as $rule)
                            @php
                                $config = is_array($rule->config) ? $rule->config : json_decode($rule->config, true);

                                $replyOnly = ($config['reply_only'] ?? '0') == '1';

                                $priorities = (array) ($config['priority'] ?? []);

                                $categoryNames = DB::table('master_categories')
                                    ->whereIn('id', explode(',', $rule->category_id))
                                    ->pluck('name')
                                    ->join(', ');
                                $priorityBadge = [
                                    'High' => 'badge-urgent',
                                    'Medium' => 'badge-progress',
                                    'Low' => 'badge-resolved',
                                ];
                            @endphp

                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                {{-- <td>{{ $rule->survey->name ?? '-' }}</td> --}}

                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        {{ $categoryNames }}

                                    </div>
                                </td>
                                <td>
                                    @if (!empty($priorities))
                                        <div class="d-flex flex-wrap gap-1">
                                            @foreach ($priorities as $p)
                                                <span class="{{ $priorityBadge[$p] ?? 'badge-progress' }}">
                                                    {{ $p }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    @if ($replyOnly)
                                        <span class="badge-resolved">Yes</span>
                                    @else
                                        <span class="badge-urgent">No</span>
                                    @endif
                                </td>

                                {{-- <td>
                                    @if ($priority)
                                        <span class="{{ $priorityBadge[$priority] ?? 'badge-progress' }}">
                                            {{ ucfirst($priority) }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td> --}}

                                <td class="text-center">
                                    <div class="dropdown actionDropdown">
                                        <button class="dropdownToggleBtn" type="button" data-bs-toggle="dropdown">
                                            <i class="fa-solid fa-ellipsis"></i>
                                        </button>

                                        <ul class="dropdown-menu">
                                            <li>
                                                <a
                                                    href="{{ route('action-planning', ['id' => base64_encode($rule->id)]) }}">
                                                    <i class="far fa-edit me-1"></i> Edit
                                                </a>
                                            </li>

                                            {{-- <li>
                                                <a href="#" wire:click="delete({{ base64_encode($rule->id) }})">
                                                    <i class="fas fa-trash-alt me-1"></i> Delete
                                                </a>
                                            </li> --}}
                                        </ul>
                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center">No Workflow Rules Found</td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

    </div>


</div>
