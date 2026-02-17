<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 8px;
        }
    </style>
</head>

<body>

    <h2 style="text-align:center;">
        {{ $level === 'FINAL_CALL' ? 'Final Call Letter' : 'Warning Letter' }}
    </h2>

    <p><strong>Employee ID:</strong> {{ $empId }}</p>
    <p><strong>Category:</strong> Agent Behaviour</p>

    <br>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>VOC Date</th>
                <th>Observation</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($vocs as $index => $voc)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($voc->created_at)->format('d-m-Y') }}</td>
                    <td>{{ $voc->remarks ?? 'Behavioural concern reported by customer' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>

    <p>
        This letter is issued as per Agent Behaviour VOC escalation policy.
    </p>

    <p>
        <strong>Issued By:</strong><br>
        Compliance & Quality Team
    </p>

</body>

</html>
