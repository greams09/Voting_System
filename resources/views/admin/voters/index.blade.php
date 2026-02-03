@extends('layouts.admin')

@section('page-title', 'Manage Voters')

@section('content')
<div class="dashboard-header">
    <h1><i class="fas fa-users"></i> Voter Management</h1>
    <p>Manage all registered voters in the voting system</p>
</div>

<!-- Statistics -->
<div class="stats">
    <div class="card">
        <div class="card-header">
            <h3>Total Voters</h3>
            <div class="card-icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
        <div class="card-value">{{ number_format($stats['total']) }}</div>
        <div class="card-footer">
            <i class="fas fa-database"></i>
            <span>All registered voters</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Active Voters</h3>
            <div class="card-icon">
                <i class="fas fa-user-check"></i>
            </div>
        </div>
        <div class="card-value">{{ number_format($stats['active']) }}</div>
        <div class="card-footer">
            <i class="fas fa-check-circle"></i>
            <span>Can vote</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Pending</h3>
            <div class="card-icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        <div class="card-value">{{ number_format($stats['pending']) }}</div>
        <div class="card-footer">
            <i class="fas fa-hourglass-half"></i>
            <span>Awaiting approval</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Inactive</h3>
            <div class="card-icon">
                <i class="fas fa-user-slash"></i>
            </div>
        </div>
        <div class="card-value">{{ number_format($stats['inactive']) }}</div>
        <div class="card-footer">
            <i class="fas fa-ban"></i>
            <span>Cannot vote</span>
        </div>
    </div>
</div>

<!-- Action Bar -->
<div class="action-bar">
    <div class="search-box">
    <form method="GET" action="{{ route('admin.voters.index') }}">
            <div class="search-input">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Search by name, ID, or barcode..." value="{{ request('search') }}">
                <button type="submit" class="search-btn">Search</button>
            </div>
        </form>
    </div>
    
    <div class="action-buttons">
        <button type="button" class="btn btn-secondary" onclick="toggleImportModal()">
            <i class="fas fa-file-import"></i> Import
        </button>
        <a href="{{ route('admin.voters.export') }}" class="btn btn-success">
            <i class="fas fa-file-export"></i> Export
        </a>
    </div>
</div>

<!-- Filters -->
<div class="filters">
    <form method="GET" action="{{ route('admin.voters.index') }}">
        <div class="filter-group">
            <select name="status" class="filter-select" onchange="this.form.submit()">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            
            @if(request()->has('search') || request()->has('status'))
                <a href="{{ route('admin.voters.index') }}" class="btn btn-clear">
                    <i class="fas fa-times"></i> Clear Filters
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Success Message -->
@if(session('success'))
<div class="alert alert-success">
    <i class="fas fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-error">
    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
</div>
@endif

<!-- Voters Table -->
<div class="table-container">
    <form id="bulkActionForm" method="POST" action="{{ route('admin.voters.bulk') }}">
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
                <button type="button" class="btn btn-sm" onclick="applyBulkAction()">Apply</button>
                <span class="selected-count" id="selectedCount">0 selected</span>
            </div>
        </div>
        
        <table class="data-table">
            <thead>
                <tr>
                    <th width="50">
                        <input type="checkbox" id="selectAll">
                    </th>
                    <th>#</th>
                    <th>Name</th>
                    <th>Birthday</th>
                    <th>Sex</th>
                    <th>Class</th>
                    <th>Branch</th>
                    <th>Reg Type</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($voters as $index => $voter)
                <tr>
                    <td>
                        <input type="checkbox" name="voter_ids[]" value="{{ $voter->id }}" class="voter-checkbox">
                    </td>
                    <td>{{ ($voters->currentPage() - 1) * $voters->perPage() + $index + 1 }}</td>
                    <td>
                        <div class="user-info">
                            <div class="avatar">
                                {{ strtoupper(substr($voter->fullname, 0, 1)) }}
                            </div>
                            <div>
                                <strong>{{ $voter->fullname }}</strong>
                                @if($voter->email)
                                <div class="user-email">{{ $voter->email }}</div>
                                @endif
                            </div>
                        </div>
                    </td>

                    <td>
                        @if($voter->birth_date)
                        {{ $voter->birth_date->format('M d, Y') }}
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </td>

                    <td>
                        {{ $voter->sex ?? '-' }}
                    </td>

                    <td>
                        @if($voter->course || $voter->year_level)
                            {{ $voter->course }}
                            @if($voter->course && $voter->year_level)
                                -
                            @endif
                            @if($voter->year_level)
                                Year {{ $voter->year_level }}
                            @endif
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>

                    <td>
                        {{ $voter->branch ?? '-' }}
                    </td>

                    <td>
                        {{ $voter->reg_type ?? '-' }}
                    </td>

                    <td>
                        <div class="action-buttons">
                            <a href="{{ route('admin.voters.edit', $voter->id) }}" class="btn-icon" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <!-- Delete action removed from voters list (disabled in UI) -->
                            <a href="#" class="btn-icon btn-info" title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center">
                        <div class="empty-state">
                            <i class="fas fa-users-slash"></i>
                            <h3>No voters found</h3>
                            <p>No voters match your search criteria.</p>
                            <a href="{{ route('admin.members.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add First Member
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </form>
    
    <!-- Pagination -->
    @if($voters->hasPages())
    <div class="pagination">
        {{ $voters->withQueryString()->links() }}
    </div>
    @endif
</div>

<!-- Import Modal -->
<div class="modal" id="importModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3><i class="fas fa-file-import"></i> Import Voters</h3>
            <button type="button" class="close" onclick="toggleImportModal()">&times;</button>
        </div>
        <div class="modal-body">
            <form action="{{ route('admin.voters.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label>Select Excel/CSV File</label>
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" required>
                    <small class="text-muted">Supported formats: .xlsx, .xls, .csv</small>
                    <small class="text-muted">
                        <a href="{{ route('admin.voters.template') }}" class="download-template">
                            <i class="fas fa-download"></i> Download template
                        </a>
                    </small>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="toggleImportModal()">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Import
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Additional styles for voters page */
.action-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin: 30px 0;
    gap: 20px;
    flex-wrap: wrap;
}

.search-box {
    flex: 1;
    min-width: 300px;
}

.search-input {
    position: relative;
    display: flex;
    gap: 10px;
}

.search-input i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #78909c;
    z-index: 1;
}

.search-input input {
    flex: 1;
    padding: 12px 20px 12px 45px;
    background: rgba(15, 20, 25, 0.8);
    border: 1px solid rgba(76, 175, 80, 0.1);
    border-radius: 10px;
    color: #e0e0e0;
    font-size: 14px;
    transition: all 0.3s ease;
}

.search-input input:focus {
    outline: none;
    border-color: #4caf50;
    box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.1);
}

.search-btn {
    padding: 12px 25px;
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(76, 175, 80, 0.3);
}

.action-buttons {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.btn {
    padding: 12px 25px;
    border-radius: 10px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
    transition: all 0.3s ease;
}

.btn-primary {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(76, 175, 80, 0.3);
}

.btn-secondary {
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
    border: 1px solid rgba(76, 175, 80, 0.3);
}

.btn-secondary:hover {
    background: rgba(76, 175, 80, 0.2);
    transform: translateY(-1px);
}

.btn-success {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: white;
}

.btn-success:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(76, 175, 80, 0.3);
}

.btn-sm {
    padding: 8px 15px;
    font-size: 14px;
}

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
    min-width: 200px;
    cursor: pointer;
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
    transition: all 0.3s ease;
}

.btn-clear:hover {
    background: rgba(244, 67, 54, 0.2);
}

.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: rgba(76, 175, 80, 0.1);
    border: 1px solid rgba(76, 175, 80, 0.3);
    color: #4caf50;
}

.alert-error {
    background: rgba(244, 67, 54, 0.1);
    border: 1px solid rgba(244, 67, 54, 0.3);
    color: #f44336;
}

.table-container {
    background: rgba(15, 20, 25, 0.8);
    border-radius: 16px;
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
    min-width: 150px;
}

.selected-count {
    color: #4caf50;
    font-size: 14px;
    margin-left: 10px;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
}

.data-table th {
    text-align: left;
    padding: 15px;
    border-bottom: 2px solid rgba(76, 175, 80, 0.2);
    color: #b0bec5;
    font-weight: 600;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.data-table td {
    padding: 15px;
    border-bottom: 1px solid rgba(76, 175, 80, 0.05);
}

.data-table tr:hover {
    background: rgba(76, 175, 80, 0.03);
}

.voter-id {
    display: flex;
    align-items: center;
    gap: 8px;
    font-family: 'Courier New', monospace;
    font-weight: 600;
    color: #81c784;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    color: white;
    font-size: 16px;
}

.user-email {
    font-size: 12px;
    color: #b0bec5;
    margin-top: 2px;
}

.barcode {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #78909c;
}

.barcode code {
    background: rgba(0, 0, 0, 0.2);
    padding: 3px 8px;
    border-radius: 4px;
    font-family: monospace;
    font-size: 12px;
}

.no-barcode {
    color: #f44336;
    font-size: 12px;
    font-style: italic;
}

.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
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

.status-pending {
    background: rgba(255, 152, 0, 0.1);
    color: #ff9800;
    border: 1px solid rgba(255, 152, 0, 0.3);
}

.status-inactive {
    background: rgba(244, 67, 54, 0.1);
    color: #f44336;
    border: 1px solid rgba(244, 67, 54, 0.3);
}

.text-muted {
    color: #78909c;
    font-style: italic;
}

.action-buttons {
    display: flex;
    gap: 8px;
}

.btn-icon {
    width: 36px;
    height: 36px;
    border-radius: 8px;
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
    transform: translateY(-2px);
}

.btn-info {
    background: rgba(33, 150, 243, 0.1);
    color: #2196f3;
}

.btn-info:hover {
    background: rgba(33, 150, 243, 0.2);
}

.btn-danger {
    background: rgba(244, 67, 54, 0.1);
    color: #f44336;
}

.btn-danger:hover {
    background: rgba(244, 67, 54, 0.2);
}

.empty-state {
    text-align: center;
    padding: 50px 20px;
}

.empty-state i {
    font-size: 64px;
    color: rgba(76, 175, 80, 0.3);
    margin-bottom: 20px;
}

.empty-state h3 {
    color: #fff;
    margin-bottom: 10px;
    font-size: 20px;
}

.empty-state p {
    color: #b0bec5;
    margin-bottom: 20px;
    font-size: 14px;
}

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
    padding: 8px 16px;
    background: rgba(30, 35, 40, 0.8);
    border: 1px solid rgba(76, 175, 80, 0.1);
    color: #b0bec5;
    text-decoration: none;
    border-radius: 6px;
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

/* Modal styles */
.modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0, 0, 0, 0.8);
    backdrop-filter: blur(5px);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.modal.active {
    display: flex;
}

.modal-content {
    background: rgba(15, 20, 25, 0.95);
    border-radius: 16px;
    width: 100%;
    max-width: 500px;
    border: 1px solid rgba(76, 175, 80, 0.2);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
}

.modal-header {
    padding: 25px;
    border-bottom: 1px solid rgba(76, 175, 80, 0.1);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    color: #fff;
    font-size: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.close {
    background: none;
    border: none;
    color: #b0bec5;
    font-size: 28px;
    cursor: pointer;
    padding: 0;
    width: 30px;
    height: 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.3s ease;
}

.close:hover {
    background: rgba(244, 67, 54, 0.1);
    color: #f44336;
}

.modal-body {
    padding: 25px;
}

.modal-footer {
    padding: 25px;
    border-top: 1px solid rgba(76, 175, 80, 0.1);
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    color: #b0bec5;
    font-weight: 500;
}

.form-group input[type="file"] {
    width: 100%;
    padding: 12px;
    background: rgba(30, 35, 40, 0.8);
    border: 1px solid rgba(76, 175, 80, 0.2);
    border-radius: 8px;
    color: #e0e0e0;
}

.text-muted {
    display: block;
    margin-top: 5px;
    color: #78909c;
    font-size: 12px;
}

.download-template {
    color: #4caf50;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    margin-top: 5px;
}

.download-template:hover {
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 768px) {
    .action-bar {
        flex-direction: column;
        align-items: stretch;
    }
    
    .search-box {
        min-width: 100%;
    }
    
    .action-buttons {
        justify-content: center;
    }
    
    .filter-group {
        flex-direction: column;
        align-items: stretch;
    }
    
    .filter-select {
        width: 100%;
    }
    
    .data-table {
        display: block;
        overflow-x: auto;
    }
    
    .action-buttons {
        flex-wrap: nowrap;
    }
}
</style>

<script>
// Bulk selection functionality
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.voter-checkbox');
    const selectedCount = document.getElementById('selectedCount');
    
    selectAll.addEventListener('change', function() {
        checkboxes.forEach(checkbox => {
            checkbox.checked = selectAll.checked;
        });
        updateSelectedCount();
    });
    
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            updateSelectedCount();
            selectAll.checked = checkboxes.length === document.querySelectorAll('.voter-checkbox:checked').length;
        });
    });
    
    function updateSelectedCount() {
        const selected = document.querySelectorAll('.voter-checkbox:checked').length;
        selectedCount.textContent = selected + ' selected';
    }
});

// Modal functionality
function toggleImportModal() {
    const modal = document.getElementById('importModal');
    modal.classList.toggle('active');
}

// Apply bulk action
function applyBulkAction() {
    const action = document.getElementById('bulkSelect').value;
    const selected = document.querySelectorAll('.voter-checkbox:checked').length;
    
    if (!action) {
        alert('Please select an action');
        return;
    }
    
    if (selected === 0) {
        alert('Please select at least one voter');
        return;
    }
    
    if (action === 'delete') {
        if (!confirm(`Are you sure you want to delete ${selected} voter(s)? This action cannot be undone.`)) {
            return;
        }
    }
    
    document.getElementById('bulkAction').value = action;
    document.getElementById('bulkActionForm').submit();
}

// Close modal when clicking outside
document.addEventListener('click', function(e) {
    const modal = document.getElementById('importModal');
    if (e.target === modal) {
        modal.classList.remove('active');
    }
});
</script>
@endsection