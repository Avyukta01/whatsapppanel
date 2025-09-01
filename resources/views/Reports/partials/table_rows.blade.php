@forelse($reports as $report)
<tr>
    <td>{{ \Carbon\Carbon::parse($report->created_at)->format('M d, Y h:i A') }}</td>
    <td>{{ $report->company_name }}</td>
    <td>{{ $report->contact_name }}</td>
    <td>{{ substr($report->contact_phone, 0, -4) ? str_repeat('*', strlen($report->contact_phone) - 4) . substr($report->contact_phone, -4) : '' }}</td>
    <td>{{ $report->sender_name }}</td>
    <td title="{{ $report->value }}">{{ \Illuminate\Support\Str::limit($report->value, 30, '...') }}</td>
    <td>
        @php
            $statusMap = [
                1 => ['label' => 'Delivered', 'color' => 'success'],
                0 => ['label' => 'Failed', 'color' => 'danger'],
                2 => ['label' => 'Pending', 'color' => 'info'],
            ];
            $status = $report->status ?? 2;
            $statusData = $statusMap[$status] ?? ['label' => 'Unknown', 'color' => 'secondary'];
        @endphp
        <span class="badge bg-{{ $statusData['color'] }}">{{ $statusData['label'] }}</span>
    </td>
    <td>{{ $report->header_text }}</td>
    <td>{{ $report->footer_text }}</td>
    <td>{{ $report->is_campign_messages == 1 ? 'Yes' : 'No' }}</td>
    <td>{{ $report->is_message_by_contact == 1 ? 'Yes' : 'No' }}</td>
    <td>{{ $report->scchuduled_at }}</td>
    <td>{{ $report->bot_has_replied == 1 ? 'Yes' : 'No' }}</td>
    <td>{{ $report->ai_bot_has_replied == 1 ? 'Yes' : 'No' }}</td>
   
    <td>{{ $report->is_note }}</td>
</tr>
@empty
<tr>
    <td colspan="15" class="text-center">No records found</td>
</tr>
@endforelse