<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Agent Behaviour Warning</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>

    <h2>Agent Behaviour – Warning Notice</h2>

    <p><strong>Employee ID:</strong> {{ $empId }}</p>
    <p><strong>Action Level:</strong> WARNING</p>
    <p><strong>Generated On:</strong> {{ now()->format('d M Y') }}</p>

    <p>
        This document serves as a formal warning based on repeated Agent Behaviour VOC incidents.
        The following VOC records have been observed:
    </p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>VOC ID</th>
                <th>NPS Score</th>
                <th>Remarks</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($vocs as $index => $voc)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $voc->id }}</td>
                    <td>{{ $voc->nps_score }}</td>
                    <td>{{ $voc->customer_verbatim ?? 'N/A' }}</td>
                    <td>{{ \Carbon\Carbon::parse($voc->created_at)->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin-top: 30px;">
        This warning requires immediate corrective action. Failure to improve behaviour may result in
        further disciplinary steps.
    </p>

    <p>
        Regards,<br>
        <strong>{{ config('app.name') }}</strong><br>
        Compliance Team
    </p>

</body>

</html>
