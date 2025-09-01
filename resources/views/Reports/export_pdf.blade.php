<!DOCTYPE html>
<html>
<head>
    <title>Messages Export - {{ date('Y-m-d') }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 5px 0; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f5f5f5; font-weight: bold; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Messages Export</h1>
        <p>Generated on: {{ date('F j, Y h:i A') }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Date/Time</th>
                <th>Company</th>
                <th>Contact</th>
                <th>Phone</th>
                <th>Message</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($report->created_at)->format('M d, Y h:i A') }}</td>
                    <td>{{ $report->company_name }}</td>
                    <td>{{ $report->contact_name }}</td>
                    <td>{{ $report->contact_phone }}</td>
                    <td>{{ $report->header_text ?? $report->footer_text ?? 'No content' }}</td>
                    <td>{{ ucfirst($report->status ?? 'pending') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
