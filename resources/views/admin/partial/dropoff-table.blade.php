<div class="card card-clean mb-4">
    <div class="card-header card-header-clean">
        <strong>Survey Drop-off Summary</strong>
    </div>

    <div class="table-responsive rootcausetable dashboardTable position-relative">
        <table class="table rounded-0">
            <thead>
                <tr>
                    <th>Question</th>
                    <th class="text-center">Responses</th>
                    <th class="text-center">Drop</th>
                    <th class="text-center">Drop %</th>
                </tr>
            </thead>
            <tbody>
                @if ($summary)
                    @foreach ($summary as $row)
                        <tr>
                            <td>
                                <strong>Q{{ $row['question_no'] }} :</strong>
                                {{ $row['question'] }}
                            </td>
                            <td class="text-center">{{ $row['count'] }}</td>
                            <td class="text-center">{{ $row['drop_count'] }}</td>
                            <td class="text-center">{{ $row['drop_percent'] }}%</td>
                        </tr>
                    @endforeach
                @endif
            </tbody>
        </table>
    </div>
</div>
