<div class="d-flex align-items-center gap-2">
    @if (in_array('survey', $filters))
        <div>
            <select wire:change="updateSelectedSurvey($event.target.value)" class="form-select" style="font-size:14px">
                <option value="">Select Survey</option>
                <option value="account_opening">Account Opening Experience</option>
                <option value="loan_services">Loan Services</option>
                <option value="net_banking">Net Banking Usability</option>
                <option value="mobile_app">Mobile App Experience</option>
                <option value="customer_support">Customer Support</option>
                <option value="atm_experience">ATM Experience</option>
                <option value="feedback">General Feedback</option>
            </select>
        </div>
    @endif

    @if (in_array('month', $filters))
        <div>
            <select wire:change="updateSelectedMonth($event.target.value)" class="form-select" style="font-size:14px">
                <option value="">Select Month</option>
                @for ($month = 1; $month <= 3; $month++)
                    @php $paddedMonth = str_pad($month, 2, '0', STR_PAD_LEFT); @endphp
                    <option value="{{ $paddedMonth }}" @selected($selectedMonth == $paddedMonth)>
                        {{ \Carbon\Carbon::create()->month($month)->format('F') }}
                    </option>
                @endfor
            </select>
        </div>
    @endif

    @if (in_array('monthNew', $filters))
        <div>
            <select class="form-select" style="font-size:14px">
                <option value="">Select Month</option>
                <option value="feb">Feb 2026</option>
                <option value="jan">Jan 2026</option>
                <option value="dec">Dec 2025</option>
            </select>
        </div>
    @endif

    @if (in_array('year', $filters))
        <div>
            <select wire:change="updateSelectedYear($event.target.value)" class="form-select" style="font-size:14px">
                <option value="">Select Year</option>
                <option value="2025">2025</option>
            </select>
        </div>
    @endif

    <div>
        {{-- <a href="{{ asset('excel/demo-data.xlsx') }}"
            class="btn btn-success d-flex align-items-center justify-content-center" download
            title="Download Responses">
            <i class="fas fa-arrow-down" style="color: white;"></i>
        </a> --}}
        <button type="button" wire:click="channelPerformanceNpsSummaryExcel"
            class="btn btn-success d-flex align-items-center justify-content-center fs-6 py-2">
            <i class="fas fa-arrow-down" style="color: white;"></i>
        </button>
    </div>

    <!-- Date Range Filter -->
    @if (in_array('dateRange', $filters))
        <div class="dropdown">
            <button data-bs-toggle="dropdown" class="border-0 bg-transparent">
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
