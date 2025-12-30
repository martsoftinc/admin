@extends('layout')

@section('content')
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0 text-gray-800">Campaign Management</h1>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Active Campaigns</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $activeCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-play-circle fa-2x text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Paused Campaigns</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pausedCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-pause-circle fa-2x text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Rejected Campaigns</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $rejectedCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-times-circle fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Under Review</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $underReviewCount }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter and Search Bar -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('campaigns.index') }}" class="row">
                <div class="col-md-4 mb-3">
                    <label for="status" class="form-label">Filter by Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="active" {{ $status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="paused" {{ $status == 'paused' ? 'selected' : '' }}>Paused</option>
                        <option value="rejected" {{ $status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="under_review" {{ $status == 'under_review' ? 'selected' : '' }}>Under Review</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Search by campaign name or ID..." 
                           value="{{ $search }}">
                </div>
                <div class="col-md-2 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Campaigns Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Campaigns</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="campaignsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Campaign Name</th>
                            <th>Status</th>
                            <th>Daily Budget</th>
                            <th>CPC</th>
                            <th>End Date</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($campaigns as $campaign)
                        <tr>
                            <td>{{ $campaign->campaign_id }}</td>
                            <td>{{ $campaign->campaign_name }}</td>
                            <td>
                                <span class="badge badge-{{ 
                                    $campaign->status == 'active' ? 'success' : 
                                    ($campaign->status == 'paused' ? 'warning' : 
                                    ($campaign->status == 'rejected' ? 'danger' : 'info')) 
                                }}">
                                    {{ ucfirst(str_replace('_', ' ', $campaign->status)) }}
                                </span>
                            </td>
                            <td>${{ number_format($campaign->daily_budget, 2) }}</td>
                            <td>${{ number_format($campaign->cpc, 2) }}</td>
                            <td>{{ $campaign->end_date ? \Carbon\Carbon::parse($campaign->end_date)->format('M d, Y') : 'N/A' }}</td>
                            <td>{{ $campaign->created_at->format('M d, Y') }}</td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button type="button" class="btn btn-sm btn-primary dropdown-toggle" 
                                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        Change Status
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item status-change" href="#" 
                                           data-campaign-id="{{ $campaign->campaign_id }}" 
                                           data-status="active">
                                            <i class="fas fa-play text-success mr-2"></i>Set Active
                                        </a>
                                        <a class="dropdown-item status-change" href="#" 
                                           data-campaign-id="{{ $campaign->campaign_id }}" 
                                           data-status="paused">
                                            <i class="fas fa-pause text-warning mr-2"></i>Set Paused
                                        </a>
                                        <a class="dropdown-item status-change" href="#" 
                                           data-campaign-id="{{ $campaign->campaign_id }}" 
                                           data-status="rejected">
                                            <i class="fas fa-times text-danger mr-2"></i>Set Rejected
                                        </a>
                                        <a class="dropdown-item status-change" href="#" 
                                           data-campaign-id="{{ $campaign->campaign_id }}" 
                                           data-status="under_review">
                                            <i class="fas fa-clock text-info mr-2"></i>Set Under Review
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="{{ route('campaigns.edit', $campaign) }}">
                                            <i class="fas fa-edit text-primary mr-2"></i>Edit Details
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center">No campaigns found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $campaigns->links() }}
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status change via AJAX
    document.querySelectorAll('.status-change').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            
            const campaignId = this.dataset.campaignId;
            const newStatus = this.dataset.status;
            
            if (confirm('Are you sure you want to change the status?')) {
                // Create form data
                const formData = new FormData();
                formData.append('status', newStatus);
                formData.append('_token', '{{ csrf_token() }}');
                formData.append('_method', 'POST');
                
                // Show loading
                const button = this;
                const originalHTML = button.innerHTML;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
                button.disabled = true;
                
                // Make the request
                fetch(`/campaigns/${campaignId}/status`, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => {
                    // Check if response is JSON
                    const contentType = response.headers.get("content-type");
                    if (contentType && contentType.indexOf("application/json") !== -1) {
                        return response.json();
                    } else {
                        return response.text().then(text => {
                            throw new Error('Expected JSON, got: ' + text.substring(0, 100));
                        });
                    }
                })
                .then(data => {
                    if (data.success) {
                        // Update the status badge on the page without reloading
                        const row = button.closest('tr');
                        const badgeCell = row.querySelector('td:nth-child(3)'); // 3rd column has status
                        
                        // Define badge colors
                        const badgeColors = {
                            'active': 'success',
                            'paused': 'warning',
                            'rejected': 'danger',
                            'under_review': 'info'
                        };
                        
                        // Update the badge
                        badgeCell.innerHTML = `<span class="badge badge-${badgeColors[newStatus]}">
                            ${data.status_text || newStatus.charAt(0).toUpperCase() + newStatus.slice(1)}
                        </span>`;
                        
                        alert('Status updated successfully!');
                    } else {
                        throw new Error(data.message || 'Update failed');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error updating status: ' + error.message);
                })
                .finally(() => {
                    // Restore button
                    button.innerHTML = originalHTML;
                    button.disabled = false;
                });
            }
        });
    });
});
</script>
<style>
    .badge {
        font-size: 0.85em;
        padding: 0.4em 0.8em;
    }
    
    .badge-success {
        background-color: #1cc88a;
    }
    
    .badge-warning {
        background-color: #f6c23e;
        color: #fff;
    }
    
    .badge-danger {
        background-color: #e74a3b;
    }
    
    .badge-info {
        background-color: #36b9cc;
    }
    
    .table td, .table th {
        vertical-align: middle;
    }
</style>
@endsection