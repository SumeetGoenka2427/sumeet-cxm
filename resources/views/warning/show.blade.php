<!DOCTYPE html>
<html>

<head>
    <title>Warning Letter</title>

    <style>
        body {
            font-family: "Times New Roman", serif;
            background: #f2f2f2;
        }

        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 20px auto;
            background: #fff;
            padding: 30mm;
            box-shadow: 0 0 8px rgba(0, 0, 0, .15);
        }

        .header {
            text-align: center;
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 25px;
        }

        .meta p {
            margin: 4px 0;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 12px;
        }

        table th,
        table td {
            border: 1px solid #000;
            padding: 6px;
        }

        table th {
            background: #eee;
            text-align: left;
        }

        .content {
            margin-top: 20px;
            font-size: 14px;
            line-height: 1.6;
        }

        .signature {
            margin-top: 50px;
        }

        .critical {
            color: #b30000;
            font-weight: bold;
        }

        @media print {
            body {
                background: none;
            }

            .page {
                box-shadow: none;
                margin: 0;
            }
        }
    </style>
</head>

<body>

    <div class="page">

        <div class="header">⚠️ Warning Letter</div>

        <div class="meta">
            <p><strong>Employee ID:</strong> {{ $employee }}</p>
            <p><strong>Category:</strong> {{ $record->category }}</p>
            <p><strong>Action Level:</strong> {{ $record->action_level }}</p>
            <p><strong>Issued On:</strong> {{ \Carbon\Carbon::parse($record->updated_at)->format('d M Y') }}</p>
        </div>

        <div class="content">
            <p>
                This letter is issued as a formal warning following multiple
                customer feedback instances recorded against your conduct.
            </p>

            <p><strong>VOC Details:</strong></p>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Touchpoint</th>
                        <th>Date</th>
                        <th>NPS</th>
                        <th>Customer Verbatim</th>
                        <th>Category</th>
                        <th>Sentiment</th>
                        <th>Priority</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($vocs as $i => $voc)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $voc->touchpoint }}</td>
                            <td>{{ $voc->response_date }}</td>
                            <td>{{ $voc->nps_score }}</td>
                            <td>{{ $voc->customer_verbatim }}</td>
                            <td>{{ $voc->category }}</td>
                            <td>{{ $voc->sentiment }}</td>
                            <td>{{ $voc->priority_level }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" style="text-align:center;">No VOCs found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <p style="margin-top: 20px;">
                Please treat this matter seriously. Any further violations may
                result in stricter disciplinary action.
            </p>
        </div>

        <div class="signature">
            <p><strong>Authorized Signatory</strong></p>
            <p>Human Resources Department</p>
        </div>

    </div>

</body>

</html>
