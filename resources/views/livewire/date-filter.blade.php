<div class="d-flex align-items-center gap-3">
    @if (in_array('survey', $filters))
        <div>
            <select wire:change="updateSelectedSurvey($event.target.value)" class="form-select" style="font-size:14px">
                <option value="">Select Survey</option>
                {{-- @foreach ($surveys as $survey)
                    <option value="{{ $survey['id'] }}" @selected($selectedSurvey == $survey['id'])>
                        {{ $survey['name'] }}
                    </option>
                @endforeach --}}
                <option value="Site Survey">Site Survey</option>
                <option value="Site Survey Scheduling">Site Survey Scheduling</option>
            </select>
        </div>
    @endif

    @if (in_array('month', $filters))
        <div>
            <select wire:change="updateSelectedMonth($event.target.value)" class="form-select" style="font-size:14px">
                <option value="">Select Month</option>
                @for ($month = 1; $month <= 12; $month++)
                    @php $paddedMonth = str_pad($month, 2, '0', STR_PAD_LEFT); @endphp
                    <option value="{{ $paddedMonth }}" @selected($selectedMonth == $paddedMonth)>
                        {{ \Carbon\Carbon::create()->month($month)->format('F') }}
                    </option>
                @endfor
            </select>
        </div>
    @endif

    @if (in_array('year', $filters))
        <div>
            <select wire:change="updateSelectedYear($event.target.value)" class="form-select" style="font-size:14px">
                <option value="">Select Year</option>
                @foreach (range(now()->year - 5, now()->year) as $year)
                    <option value="{{ $year }}" @selected($selectedYear == $year)>
                        {{ $year }}
                    </option>
                @endforeach
            </select>
        </div>
    @endif



    <!-- Date Range Filter -->
    @if (in_array('dateRange', $filters))
        <div class="dropdown">
            <button data-bs-toggle="dropdown" class="border-0 bg-transparent ms-2">
                <img src="{{ asset('dashboard-img/calender-round.svg') }}" width="40" alt="calender-image">
            </button>
            <ul class="dropdown-menu calenderMenuman">
                <li><a class="dropdown-item" href="javascript:void(0);" wire:click="setDateRange('today')">Today</a>
                </li>
                <li><a class="dropdown-item" href="javascript:void(0);"
                        wire:click="setDateRange('yesterday')">Yesterday</a></li>
                <li><a class="dropdown-item" href="javascript:void(0);" wire:click="setDateRange('last7days')">Last 7
                        Days</a></li>
                <li><a class="dropdown-item" href="javascript:void(0);" wire:click="setDateRange('last30days')">Last 30
                        Days</a></li>
                <li><a class="dropdown-item" href="javascript:void(0);" wire:click="setDateRange('thisMonth')">This
                        Month</a></li>
            </ul>
        </div>
    @endif
</div>
