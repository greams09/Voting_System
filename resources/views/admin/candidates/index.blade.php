@extends('layouts.admin')

@section('page-title', 'Manage Candidates')

@section('content')
<div class="dashboard-header">
    <h1>Candidate Management</h1>
    <p>Manage all candidates running for positions in the election</p>
</div>

<!-- Statistics -->
<div class="stats">
    <div class="card">
        <div class="card-header">
            <h3>TOTALL CANDIDATES</h3>
            <div class="card-icon">
                <i class="fas fa-user-tie"></i>
            </div>
        </div>
        <div class="card-value">{{ number_format($stats['total']) }}</div>
        <div class="card-footer">
            <i class="fas fa-database"></i>
            <span>All candidates</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>ACTIVE</h3>
            <div class="card-icon">
                <i class="fas fa-user-check"></i>
            </div>
        </div>
        <div class="card-value">{{ number_format($stats['active']) }}</div>
        <div class="card-footer">
            <i class="fas fa-check-circle"></i>
            <span>Currently running</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>INACTIVE</h3>
            <div class="card-icon">
                <i class="fas fa-user-slash"></i>
            </div>
        </div>
        <div class="card-value">{{ number_format($stats['inactive']) }}</div>
        <div class="card-footer">
            <i class="fas fa-ban"></i>
            <span>Not active</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>POSITIONS</h3>
            <div class="card-icon">
                <i class="fas fa-bullhorn"></i>
            </div>
        </div>
        <div class="card-value">{{ number_format($stats['positions']) }}</div>
        <div class="card-footer">
            <i class="fas fa-flag"></i>
            <span>Different positions</span>
        </div>
    </div>
</div>

<!-- Action Bar -->
<div class="action-bar">
    <div class="search-box">
    <form method="GET" action="{{ route('admin.candidates.index') }}">
            <div class="search-input">
                <input type="text" name="search" placeholder="Search candidates by name, position..." value="{{ request('search') }}">
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </form>
    </div>
    
    <div class="action-buttons">
    <a href="{{ route('admin.candidates.create') }}" class="btn btn-add">
            <i class="fas fa-plus"></i> Add Candidate
        </a>
    </div>
</div>

<!-- Filters -->
<div class="filters">
    <div class="filter-group">
    <form method="GET" action="{{ route('admin.candidates.index') }}">
            <select name="position" class="filter-select" onchange="this.form.submit()">
                <option value="all" {{ request('position') == 'all' ? 'selected' : '' }}>All Positions</option>
                @foreach($positions as $position)
                    <option value="{{ $position }}" {{ request('position') == $position ? 'selected' : '' }}>
                        {{ $position }}
                    </option>
                @endforeach
            </select>
            
            <select name="status" class="filter-select" onchange="this.form.submit()">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </form>
        
        @if(request()->has('search') || request()->has('position') || request()->has('status'))
            <a href="{{ route('admin.candidates.index') }}" class="btn btn-clear">
                <i class="fas fa-times"></i> Clear Filters
            </a>
        @endif
    </div>
</div>

<!-- Candidates Table -->
<div class="table-container">
    @if($candidates->count() > 0)
    <form id="bulkActionForm" method="POST" action="{{ route('admin.candidates.bulk') }}">
        @csrf
        <input type="hidden" name="action" id="bulkAction">
        
        <div class="table-header">
            <div class="table-actions">
                <select class="bulk-select" id="bulkSelect">
                    <option value="">Bulk Actions</option>
                    <option value="activate">Activate Selected</option>
                    <option value="deactivate">Deactivate Selected</option>
                    <option value="delete">Delete Selected</option>
                </select>
                <button type="button" class="btn btn-apply" onclick="applyBulkAction()">Apply</button>
                <span class="selected-count" id="selectedCount">0 selected</span>
            </div>
        </div>
        
        <table class="candidates-table">
            <thead>
                <tr>
                    <th width="50">
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Full Name</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($candidates as $index => $candidate)
                <tr>
                    <td>
                        <input type="checkbox" name="candidate_ids[]" value="{{ $candidate->id }}" class="candidate-checkbox">
                    </td>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <div class="candidate-photo-small">
                       <img src="{{ asset('storage/candidates/' . $candidate->photo) }}" 
     alt="{{ $candidate->fullname }}">

                        </div>
                    </td>
                    <td>
                        <div class="candidate-name">
                            <strong>{{ $candidate->fullname }}</strong>
                            @if($candidate->email)
                            <small>{{ $candidate->email }}</small>
                            @endif
                        </div>
                    </td>
                    <td>
                        <span class="position-badge">
                            <i class="fas fa-bullhorn"></i>
                            {{ $candidate->position }}
                        </span>
                    </td>
                    <td>
                        @if($candidate->department)
                        <span class="department">
                            <i class="fas fa-building"></i>
                            {{ $candidate->department }}
                        </span>
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="status-badge status-{{ $candidate->status }}">
                            {{ strtoupper($candidate->status) }}
                        </span>
                    </td>
                    <td>
                        <div class="table-actions-small">
                            <a href="{{ route('admin.candidates.edit', $candidate->id) }}" class="btn-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            
                            <form action="{{ route('admin.candidates.toggle-status', $candidate->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('POST')
                                <button type="submit" class="btn-icon btn-{{ $candidate->status == 'active' ? 'warning' : 'success' }}" 
                                        title="{{ $candidate->status == 'active' ? 'Deactivate' : 'Activate' }}">
                                    <i class="fas fa-{{ $candidate->status == 'active' ? 'toggle-off' : 'toggle-on' }}"></i>
                                </button>
                            </form>
                            
                            <!-- Delete action removed from candidates list (disabled in UI) -->
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </form>
    
    <!-- Pagination -->
    @if($candidates->hasPages())
    <div class="pagination">
        {{ $candidates->withQueryString()->links() }}
    </div>
    @endif
    
    @else
    <!-- Empty State -->
    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-user-tie"></i>
        </div>
        <h3>No candidates found</h3>
        <p>No candidates match your search criteria.</p>
    <a href="{{ route('admin.candidates.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add First Candidate
        </a>
    </div>
    @endif
</div>

<style>
/* Dashboard Header */
.dashboard-header h1 {
    font-size: 28px;
    margin-bottom: 10px;
    color: #fff;
    font-weight: 600;
}

.dashboard-header p {
    color: #b0bec5;
    font-size: 14px;
    margin-bottom: 30px;
}

/* Statistics */
.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: rgba(15, 20, 25, 0.8);
    border-radius: 12px;
    padding: 25px;
    border: 1px solid rgba(76, 175, 80, 0.1);
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    border-color: rgba(76, 175, 80, 0.3);
    box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.card-header h3 {
    color: #b0bec5;
    font-size: 12px;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin: 0;
}

.card-icon {
    width: 40px;
    height: 40px;
    background: rgba(76, 175, 80, 0.1);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #4caf50;
    font-size: 18px;
}

.card-value {
    font-size: 32px;
    font-weight: 700;
    background: linear-gradient(135deg, #4caf50 0%, #81c784 100%);
    -webkit-background-clip: text;
    background-clip: text;
    color: transparent;
    line-height: 1;
    margin-bottom: 10px;
}

.card-footer {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #78909c;
    font-size: 12px;
}

.card-footer i {
    font-size: 14px;
}

/* Action Bar */
.action-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 15px;
}

.search-box {
    flex: 1;
    min-width: 300px;
}

.search-input {
    display: flex;
    gap: 10px;
}

.search-input input {
    flex: 1;
    padding: 12px 15px;
    background: rgba(15, 20, 25, 0.8);
    border: 1px solid rgba(76, 175, 80, 0.1);
    border-radius: 8px;
    color: #e0e0e0;
    font-size: 14px;
}

.search-input input:focus {
    outline: none;
    border-color: #4caf50;
}

.search-btn {
    padding: 12px 20px;
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
    border: 1px solid rgba(76, 175, 80, 0.3);
    border-radius: 8px;
    font-weight: 500;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.search-btn:hover {
    background: rgba(76, 175, 80, 0.2);
    transform: translateY(-1px);
}

.btn-add {
    padding: 12px 20px;
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-add:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
}

/* Filters */
.filters {
    margin-bottom: 20px;
}

.filter-group {
    display: flex;
    gap: 10px;
    align-items: center;
    flex-wrap: wrap;
}

.filter-select {
    padding: 10px 15px;
    background: rgba(15, 20, 25, 0.8);
    border: 1px solid rgba(76, 175, 80, 0.1);
    border-radius: 8px;
    color: #e0e0e0;
    min-width: 150px;
    cursor: pointer;
    font-size: 14px;
}

.btn-clear {
    padding: 10px 15px;
    background: rgba(244, 67, 54, 0.1);
    color: #f44336;
    border: 1px solid rgba(244, 67, 54, 0.3);
    border-radius: 8px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.btn-clear:hover {
    background: rgba(244, 67, 54, 0.2);
}

/* Table Container */
.table-container {
    background: rgba(15, 20, 25, 0.8);
    border-radius: 12px;
    padding: 25px;
    border: 1px solid rgba(76, 175, 80, 0.1);
    margin-top: 20px;
}

.table-header {
    margin-bottom: 20px;
}

.table-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.bulk-select {
    padding: 8px 15px;
    background: rgba(30, 35, 40, 0.8);
    border: 1px solid rgba(76, 175, 80, 0.2);
    border-radius: 6px;
    color: #e0e0e0;
    min-width: 120px;
    font-size: 14px;
}

.btn-apply {
    padding: 8px 15px;
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
    border: 1px solid rgba(76, 175, 80, 0.3);
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    font-size: 14px;
    transition: all 0.3s ease;
}

.btn-apply:hover {
    background: rgba(76, 175, 80, 0.2);
}

.selected-count {
    color: #4caf50;
    font-size: 13px;
    margin-left: 10px;
}

/* Candidates Table */
.candidates-table {
    width: 100%;
    border-collapse: collapse;
}

.candidates-table th {
    text-align: left;
    padding: 15px;
    border-bottom: 2px solid rgba(76, 175, 80, 0.2);
    color: #b0bec5;
    font-weight: 600;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.candidates-table td {
    padding: 15px;
    border-bottom: 1px solid rgba(76, 175, 80, 0.05);
}

.candidates-table tr:hover {
    background: rgba(76, 175, 80, 0.03);
}

.candidate-photo-small {
    width: 50px;
    height: 50px;
    border-radius: 8px;
    overflow: hidden;
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    display: flex;
    align-items: center;
    justify-content: center;
}

.candidate-photo-small img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.default-photo-small {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.default-photo-small i {
    font-size: 24px;
}

.candidate-name {
    display: flex;
    flex-direction: column;
}

.candidate-name strong {
    color: #fff;
    font-size: 15px;
    font-weight: 500;
    margin-bottom: 2px;
}

.candidate-name small {
    color: #78909c;
    font-size: 12px;
}

.position-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
    border-radius: 6px;
    font-size: 13px;
    font-weight: 500;
}

.position-badge i {
    font-size: 12px;
}

.department {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #b0bec5;
    font-size: 13px;
}

.department i {
    color: #78909c;
    font-size: 12px;
}

.text-muted {
    color: #78909c;
    font-style: italic;
    font-size: 13px;
}

.status-badge {
    padding: 5px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: inline-block;
}

.status-active {
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
    border: 1px solid rgba(76, 175, 80, 0.3);
}

.status-inactive {
    background: rgba(244, 67, 54, 0.1);
    color: #f44336;
    border: 1px solid rgba(244, 67, 54, 0.3);
}

.table-actions-small {
    display: flex;
    gap: 6px;
}

.btn-icon {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-icon:hover {
    background: rgba(76, 175, 80, 0.2);
    transform: translateY(-1px);
}

.btn-warning {
    background: rgba(255, 152, 0, 0.1);
    color: #ff9800;
}

.btn-warning:hover {
    background: rgba(255, 152, 0, 0.2);
}

.btn-success {
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
}

.btn-success:hover {
    background: rgba(76, 175, 80, 0.2);
}

.btn-danger {
    background: rgba(244, 67, 54, 0.1);
    color: #f44336;
}

.btn-danger:hover {
    background: rgba(244, 67, 54, 0.2);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-icon {
    font-size: 64px;
    color: rgba(76, 175, 80, 0.3);
    margin-bottom: 20px;
}

.empty-state h3 {
    color: #fff;
    font-size: 20px;
    margin-bottom: 10px;
    font-weight: 600;
}

.empty-state p {
    color: #b0bec5;
    margin-bottom: 25px;
    font-size: 15px;
}

.btn-primary {
    padding: 12px 25px;
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: 500;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
}

/* Pagination */
.pagination {
    margin-top: 30px;
    display: flex;
    justify-content: center;
}

.pagination nav {
    display: inline-flex;
    gap: 5px;
}

.pagination .page-link {
    padding: 8px 12px;
    background: rgba(30, 35, 40, 0.8);
    border: 1px solid rgba(76, 175, 80, 0.1);
    color: #b0bec5;
    text-decoration: none;
    border-radius: 6px;
    font-size: 14px;
    transition: all 0.3s ease;
}

.pagination .page-link:hover {
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
}

.pagination .active .page-link {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    border-color: #4caf50;
}

/* Responsive */
@media (max-width: 1024px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .action-bar {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-box {
        min-width: 100%;
    }
    
    .search-input {
        flex-direction: column;
    }
    
    .search-input button {
        width: 100%;
        justify-content: center;
    }
    
    .action-buttons {
        display: flex;
        justify-content: center;
    }
    
    .filter-group {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-select {
        width: 100%;
    }
    
    .table-container {
        overflow-x: auto;
    }
    
    .candidates-table {
        min-width: 800px;
    }
}

@media (max-width: 576px) {
    .stats {
        grid-template-columns: 1fr;
    }
    
    .card {
        padding: 20px;
    }
}
</style>

<script>
// Bulk selection functionality
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.candidate-checkbox');
    const selectedCount = document.getElementById('selectedCount');
    
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
            updateSelectedCount();
        });
    }
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectedCount();
            if (selectAll) {
                selectAll.checked = checkboxes.length === document.querySelectorAll('.candidate-checkbox:checked').length;
            }
        });
    });
    
    function updateSelectedCount() {
        const selected = document.querySelectorAll('.candidate-checkbox:checked').length;
        if (selectedCount) {
            selectedCount.textContent = selected + ' selected';
        }
    }
    
    // Initialize count
    updateSelectedCount();
});

// Apply bulk action
function applyBulkAction() {
    const action = document.getElementById('bulkSelect').value;
    const selected = document.querySelectorAll('.candidate-checkbox:checked').length;
    
    if (!action) {
        alert('Please select an action');
        return;
    }
    
    if (selected === 0) {
        alert('Please select at least one candidate');
        return;
    }
    
    if (action === 'delete') {
        if (!confirm(`Are you sure you want to delete ${selected} candidate(s)? This action cannot be undone.`)) {
            return;
        }
    }
    
    document.getElementById('bulkAction').value = action;
    document.getElementById('bulkActionForm').submit();
}
</script>
@endsection