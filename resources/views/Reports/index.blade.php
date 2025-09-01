@extends('layouts.app')

@section('content')
<div class="container-fluid" >
    <div class="row justify-content-center">
        <div class="col-md-12" style="margin-top: 70px;">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h1 class="mb-0">Message Reports</h4>
                    <div class="btn-group">
        <button type="button" class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-download me-1"></i> Export
        </button>
        <ul class="dropdown-menu">
            <li>
                <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}">
                    Export to Excel
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}">
                    Export to PDF
                </a>
            </li>
        </ul>
    </div>
</div>
                </div>

                <div class="card-body">
                    <!-- Filters -->
                    <form method="GET" action="{{ route('getReport') }}" class="mb-4">
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label for="search" class="form-label">Search</label>
                                <input type="text" class="form-control" id="search" name="search" 
                                       value="{{ request('search') }}" placeholder="Search by name, phone, or message...">
                            </div>
                            
                            <div class="col-md-2">
                                <label for="date_from" class="form-label">From Date</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" 
                                       value="{{ request('date_from') }}">
                            </div>
                            
                            <div class="col-md-2">
                                <label for="date_to" class="form-label">To Date</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="{{ request('date_to') }}">
                            </div>
                            
                            <div class="col-md-2">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-control" id="status" name="status">
                                    <option value="">All Statuses</option>
                                    <option value="sent" {{ request('status') == 'sent' ? 'selected' : '' }}>Sent</option>
                                    <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="read" {{ request('status') == 'read' ? 'selected' : '' }}>Read</option>
                                    <option value="failed" {{ request('status') == 'failed' ? 'selected' : '' }}>Failed</option>
                                </select>
                            </div>
                            
                            <div class="col-md-2 d-flex align-items-end gap-2">
                                <button type="submit" class="btn btn-primary w-50">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                                <a href="{{ route('getReport') }}" class="btn btn-outline-secondary w-50">
                                    <i class="fas fa-sync-alt"></i> Reset
                                </a>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Results Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>
                                        <a href="{{ request()->fullUrlWithQuery([
                                            'sort_by' => 'messages.created_at',
                                            'sort_dir' => request('sort_by') == 'messages.created_at' && request('sort_dir') == 'asc' ? 'desc' : 'asc'
                                        ]) }}">
                                            Message Date/Time
                                            @if(request('sort_by') == 'messages.created_at')
                                                <i class="fas fa-sort-{{ request('sort_dir') == 'asc' ? 'up' : 'down' }}"></i>
                                            @else
                                                <i class="fas fa-sort"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>{{ __('Company Name') }}</th>
                                    <th>{{ __('Contact Name') }}</th>
                                    <th>{{ __('Contact Phone') }}</th>
                                    <th>{{ __('Sender name') }}</th>
                                    <th>{{ __('Message') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Header text') }}</th>
                                    <th>{{ __('Footer text') }}</th>
                                    <th>{{ __('Is campaign messages') }}</th>
                                    <th>{{ __('Is message by contact') }}</th>
                                    <th>{{ __('Scheduled at') }}</th>
                                    <th>{{ __('Bot has replied') }}</th>
                                    <th>{{ __('AI bot has replied') }}</th>
                                    <th>{{ __('Is note') }}</th>
                                </tr>
                            </thead>
                            <tbody id="reportTableBody">  
                                @include('Reports.partials.table_rows', ['reports' => $reports])
                                
                                @forelse($reports as $report)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($report->created_at)->format('M d, Y h:i A') }}</td>
                                        <td>{{ $report->company_name }}</td>
                                        <td>{{ $report->contact_name }}</td>
                                        <td>{{ substr($report->contact_phone, 0, -4) ? str_repeat('*', strlen($report->contact_phone) - 4) . substr($report->contact_phone, -4) : '' }}</td>
                                        <td>{{ $report->sender_name }}</td>
                                        <td title="{{ $report->value }}">
                                            {{ \Illuminate\Support\Str::limit($report->value, 30, '...') }}
                                        </td>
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
                                            <span class="badge bg-{{ $statusData['color'] }}">
                                                {{ $statusData['label'] }}
                                            </span>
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
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <div class="text-muted">
                            Showing {{ $reports->firstItem() ?? 0 }} to {{ $reports->lastItem() ?? 0 }} of {{ $reports->total() }} entries
                        </div>
                        <div>
                            {{ $reports->appends(request()->query())->links() }}
                        </div>
                        <div class="d-flex align-items-center">
                            <label for="per_page" class="me-2">Per page:</label>
                            <select class="form-select form-select-sm" style="width: 80px;" onchange="this.form.submit()" name="per_page" id="per_page">
                                <option value="10" {{ request('per_page', 15) == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page', 15) == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page', 15) == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page', 15) == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Message View Modal -->
<div class="modal fade" id="messageModal" tabindex="-1" aria-labelledby="messageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="messageModalLabel">Message Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <strong>Date/Time:</strong> <span id="messageDate"></span>
                </div>
                <div class="mb-3">
                    <strong>Contact:</strong> <span id="messageContact"></span>
                </div>
                <div class="mb-3">
                    <strong>Message:</strong>
                    <div class="p-3 bg-light rounded mt-2" id="messageContent"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize message view modal
        const viewMessageButtons = document.querySelectorAll('.view-message');
        const messageModal = new bootstrap.Modal(document.getElementById('messageModal'));
        
        viewMessageButtons.forEach(button => {
            button.addEventListener('click', function() {
                document.getElementById('messageDate').textContent = this.dataset.date;
                document.getElementById('messageContact').textContent = this.dataset.contact;
                document.getElementById('messageContent').textContent = this.dataset.message;
                messageModal.show();
            });
        });

        // Initialize date pickers with default values if not set
        const today = new Date().toISOString().split('T')[0];
        const dateFrom = document.getElementById('date_from');
        const dateTo = document.getElementById('date_to');
        
        if (!dateFrom.value) {
            const oneMonthAgo = new Date();
            oneMonthAgo.setMonth(oneMonthAgo.getMonth() - 1);
            dateFrom.value = oneMonthAgo.toISOString().split('T')[0];
        }
        
        if (!dateTo.value) {
            dateTo.value = today;
        }
    });
</script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("search");
    const tableBody = document.getElementById("reportTableBody");
    const form = searchInput.closest("form");

    let typingTimer;
    const delay = 400;

    function fetchReports() {
        const formData = new FormData(form);
        const params = new URLSearchParams(formData).toString();

        fetch(form.action + "?" + params, {
            headers: { "X-Requested-With": "XMLHttpRequest" }
        })
        .then(res => res.text())
        .then(html => {
            tableBody.innerHTML = html;
        })
        .catch(err => console.error(err));
    }

    // trigger on typing
    searchInput.addEventListener("keyup", function () {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(fetchReports, delay);
    });

    // also trigger on filter change
    form.querySelectorAll("select, input[type=date]").forEach(el => {
        el.addEventListener("change", fetchReports);
    });
});
</script>
@endpush

@endsection

