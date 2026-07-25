@extends('layouts.admin')

@section('title', 'API Logs — Admin DaisyRisk')
@section('page-title', 'API Logs')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-0 text-gray-800">API Logs</h1>
        <p class="text-muted">Monitor API endpoint performance and status</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-sm btn-outline-secondary" onclick="window.location.reload()">
            <i class="fas fa-sync-alt"></i> Refresh
        </button>
    </div>
</div>

{{-- API Status Cards --}}
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card border-left-success">
            <div class="card-body py-3">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fas fa-check-circle fa-2x text-success"></i>
                    </div>
                    <div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Successful</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $successCount ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-left-danger">
            <div class="card-body py-3">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fas fa-times-circle fa-2x text-danger"></i>
                    </div>
                    <div>
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Failed</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $errorCount ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-left-warning">
            <div class="card-body py-3">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fas fa-clock fa-2x text-warning"></i>
                    </div>
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Avg Response</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $avgResponseTime ?? 0 }}ms</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-left-info">
            <div class="card-body py-3">
                <div class="d-flex align-items-center">
                    <div class="mr-3">
                        <i class="fas fa-calendar fa-2x text-info"></i>
                    </div>
                    <div>
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Today</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $todayCount ?? 0 }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- API Logs Table --}}
<div class="card">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Recent API Activity</h6>
    </div>
    
    <div class="card-body">
        @if($logs && $logs->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%" cellspacing="0">
                    <thead class="thead-light">
                        <tr>
                            <th>Endpoint</th>
                            <th>Method</th>
                            <th>Status</th>
                            <th>Response Time</th>
                            <th>IP Address</th>
                            <th>Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr>
                                <td>
                                    <code>{{ $log->endpoint ?? 'N/A' }}</code>
                                </td>
                                <td>
                                    <span class="badge badge-secondary">{{ $log->method ?? 'GET' }}</span>
                                </td>
                                <td>
                                    @php
                                        $statusCode = $log->response_code ?? 200;
                                        $badgeClass = $statusCode >= 200 && $statusCode < 300 ? 'success' : 
                                                     ($statusCode >= 400 ? 'danger' : 'warning');
                                    @endphp
                                    <span class="badge badge-{{ $badgeClass }}">
                                        {{ $statusCode }}
                                    </span>
                                </td>
                                <td>
                                    {{ $log->response_time ?? 0 }}ms
                                </td>
                                <td>
                                    <code>{{ $log->ip_address ?? 'Unknown' }}</code>
                                </td>
                                <td>
                                    {{ $log->created_at ? $log->created_at->format('M d, H:i') : 'N/A' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if(method_exists($logs, 'links'))
                <div class="d-flex justify-content-center mt-3">
                    {{ $logs->links() }}
                </div>
            @endif

        @else
            <div class="text-center py-5">
                <i class="fas fa-server fa-3x text-gray-300 mb-3"></i>
                <h5 class="text-gray-500">No API Logs Found</h5>
                <p class="text-gray-400">No API activity has been logged yet.</p>
            </div>
        @endif
    </div>
</div>

@endsection

@push('styles')
<style>
.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-danger {
    border-left: 0.25rem solid #e74a3b !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

code {
    font-size: 0.875rem;
}
</style>
@endpush