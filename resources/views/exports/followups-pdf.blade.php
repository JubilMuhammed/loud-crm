<!DOCTYPE html>
<html>
<head>
    <title>Follow-Ups PDF</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin: 10px 0; font-size: 14px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>Follow-Ups Report</h2>
    <table>
        <thead>
            <tr>
                <th>Contact</th>
                <th>User</th>
                <th>Date</th>
                <th>Status</th>
                <th>Remarks</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($followUps as $followUp)
                <tr>
                    <td>{{ $followUp->contact->name ?? 'N/A' }}</td>
                    <td>{{ $followUp->user->name ?? 'N/A' }}</td>
                    <td>{{ $followUp->follow_up_date }}</td>
                    <td>{{ $followUp->status }}</td>
                    <td>{{ $followUp->remarks }}</td>
                    <td>{{ $followUp->created_at->format('Y-m-d H:i:s') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
