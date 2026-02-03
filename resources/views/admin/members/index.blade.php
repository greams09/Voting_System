@extends('layouts.admin')

@section('page-title', 'Manage Members')

@section('content')
<div class="dashboard-header">
    <h1><i class="fas fa-users"></i> Member Management</h1>
    <p>Manage all organization members</p>
</div>

<!-- Statistics -->
<div class="stats">
    <div class="card">
        <div class="card-header">
            <h3>Total Members</h3>
            <div class="card-icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
        <div class="card-value">{{ number_format($stats['total']) }}</div>
        <div class="card-footer">
            <i class="fas fa-database"></i>
            <span>All members</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Active</h3>
            <div class="card-icon">
                <i class="fas fa-user-check"></i>
            </div>
        </div>
        <div class="card-value">{{ number_format($stats['active']) }}</div>
        <div class="card-footer">
            <i class="fas fa-check-circle"></i>
            <span>Active members</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Male</h3>
            <div class="card-icon">
                <i class="fas fa-male"></i>
            </div>
        </div>
        <div class="card-value">{{ number_format($stats['male']) }}</div>
        <div class="card-footer">
            <i class="fas fa-user"></i>
            <span>Male members</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Female</h3>
            <div class="card-icon">
                <i class="fas fa-female"></i>
            </div>
        </div>
        <div class="card-value">{{ number_format($stats['female']) }}</div>
        <div class="card-footer">
            <i class="fas fa-user"></i>
            <span>Female members</span>
        </div>
    </div>
</div>

<!-- Action Bar -->
<div class="action-bar">
    <div class="search-box">
        <form method="GET" action="{{ route('admin.members.index') }}">
            <div class="search-input">
                <i class="fas fa-search"></i>
                <input type="text" name="search" placeholder="Search by name, ID, email, or contact..." value="{{ request('search') }}">
                <button type="submit" class="search-btn">Search</button>
            </div>
        </form>
    </div>
    
    <div class="action-buttons">
        <a href="{{ route('admin.members.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Member
        </a>
        <button type="button" class="btn btn-secondary" onclick="toggleImportModal()">
            <i class="fas fa-file-import"></i> Import
        </button>
        <a href="{{ route('admin.members.export') }}" class="btn btn-success">
            <i class="fas fa-file-export"></i> Export
        </a>
    </div>
</div>

<!-- Filters -->
<div class="filters">
    <form method="GET" action="{{ route('admin.members.index') }}">
        <div class="filter-group">
            <select name="membership_status" class="filter-select" onchange="this.form.submit()">
                <option value="all" {{ request('membership_status') == 'all' ? 'selected' : '' }}>All Status</option>
                <option value="active" {{ request('membership_status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="inactive" {{ request('membership_status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                <option value="suspended" {{ request('membership_status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            
            <select name="membership_type" class="filter-select" onchange="this.form.submit()">
                <option value="all" {{ request('membership_type') == 'all' ? 'selected' : '' }}>All Types</option>
                @foreach($membershipTypes as $type)
                    <option value="{{ $type }}" {{ request('membership_type') == $type ? 'selected' : '' }}>
                        {{ ucfirst($type) }}
                    </option>
                @endforeach
            </select>
            
            <select name="committee" class="filter-select" onchange="this.form.submit()">
                <option value="all" {{ request('committee') == 'all' ? 'selected' : '' }}>All Committees</option>
                @foreach($committees as $committee)
                    <option value="{{ $committee }}" {{ request('committee') == $committee ? 'selected' : '' }}>
                        {{ $committee }}
                    </option>
                @endforeach
            </select>
            
            <select name="gender" class="filter-select" onchange="this.form.submit()">
                <option value="all" {{ request('gender') == 'all' ? 'selected' : '' }}>All Genders</option>
                <option value="male" {{ request('gender') == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ request('gender') == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ request('gender') == 'other' ? 'selected' : '' }}>Other</option>
            </select>
            
            @if(request()->hasAny(['search', 'membership_status', 'membership_type', 'committee', 'gender']))
                <a href="{{ route('admin.members.index') }}" class="btn btn-clear">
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

<!-- Members Table -->
<div class="table-container">
    @if($members->count() > 0)
    <div class="table-responsive">
        <form id="bulkActionForm" method="POST" action="{{ route('admin.members.bulk') }}">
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
                        <th width="50"><input type="checkbox" id="selectAll"></th>
                        <th>Member ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Branch</th>
                        <th>Status</th>
                        <th>Voting Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($members as $index => $member)
                    <tr>
                        <td>
                            <input type="checkbox" name="member_ids[]" value="{{ $member->id }}" class="voter-checkbox">
                        </td>
                        <td class="voter-id">{{ $member->member_id ?? ('MEM-' . str_pad($member->id, 3, '0', STR_PAD_LEFT)) }}</td>
                        <td>
                            <div class="user-info">
                                <div class="avatar">
                                    @if($member->profile_image)
                                        {{-- Use a relative path so images load regardless of APP_URL or server base path --}}
                                        <img src="{{ '/' . trim('storage/members/' . $member->profile_image, '/') }}" alt="{{ $member->full_name }}" style="width:40px;height:40px;border-radius:50%;object-fit:cover;">
                                    @else
                                        {{ strtoupper(substr($member->first_name, 0, 1)) }}
                                    @endif
                                </div>
                                <div>
                                    <strong>{{ $member->full_name }}</strong>
                                </div>
                            </div>
                        </td>
                        <td>{{ $member->email ?? '-' }}</td>
                        <td>{{ $member->contact_number ?? '-' }}</td>
                        <td>{{ $member->committee ?? '-' }}</td>
                        <td>
                            <span class="status-badge status-{{ $member->membership_status }}">
                                {{ ucfirst($member->membership_status) }}
                            </span>
                        </td>
                        <td>
                            @php
                                $linked = \App\Models\Voter::where('voter_id', $member->member_id)->first();
                            @endphp
                            @if($linked && $linked->has_voted)
                                <span class="status-badge voted-badge">Voted</span>
                            @else
                                <span class="status-badge not-voted-badge">Not Voted</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin.members.edit', $member->id) }}" class="btn-icon btn-info" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('admin.members.show', $member->id) }}" class="btn-icon" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <!-- Delete action removed from members list (disabled in UI) -->
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </form>
    </div>
    
    <!-- Pagination -->
    @if($members->hasPages())
    <div class="pagination-wrapper">
        <div class="pagination-info">
            Showing {{ $members->firstItem() }} to {{ $members->lastItem() }} of {{ $members->total() }} entries
        </div>
        <div class="pagination-controls">
            {{ $members->withQueryString()->links('vendor.pagination.custom') }}
        </div>
    </div>
    @endif
    
    @else
    <!-- Empty State -->
    <div class="empty-state">
        <div class="empty-icon">
            <i class="fas fa-users-slash"></i>
        </div>
        <h3>No Members Found</h3>
        <p>No members match your search criteria. Try adjusting your filters or add new members.</p>
        <div class="empty-actions">
            <a href="{{ route('admin.members.create') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-plus"></i> Add First Member
            </a>
            <button type="button" class="btn btn-outline" onclick="toggleImportModal()">
                <i class="fas fa-file-import"></i> Import Members
            </button>
        </div>
    </div>
    @endif
</div>

<style>
/* Styles copied from voters page to ensure consistent table and control appearance */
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

.voted-badge {
    background: rgba(103,58,183,0.12);
    color: #7e57c2;
    border: 1px solid rgba(103,58,183,0.18);
}

.not-voted-badge {
    background: rgba(255,152,0,0.08);
    color: #ff9800;
    border: 1px solid rgba(255,152,0,0.18);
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
// Bulk selection functionality (works for both voters and members when checkboxes use .voter-checkbox)
document.addEventListener('DOMContentLoaded', function() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.voter-checkbox');
    const selectedCount = document.getElementById('selectedCount');
    
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            .}
            // Modal functionality
            function toggleImportModal() {
                const modal = document.getElementById('importModal');
                if (modal) modal.classList.toggle('active');
            }
            </script>
            <style>
    checkboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if (selectedCount) {
                const selected = document.querySelectorAll('.voter-checkbox:checked').length;
                selectedCount.textContent = selected + ' selected';
            }
            if (selectAll) {
                selectAll.checked = checkboxes.length === document.querySelectorAll('.voter-checkbox:checked').length;
            }
        });
    });
});

// Modal functionality
function toggleImportModal() {
    const modal = document.getElementById('importModal');
    if (modal) modal.classList.toggle('active');
}
. </script>
<style>
.members-table tbody td {
    padding: 16px 12px;
    vertical-align: middle;
    border-bottom: 1px solid #f0f0f0;
}

/* Member Profile */
.member-profile {
    display: flex;
    align-items: center;
    gap: 15px;
}

.member-avatar {
    position: relative;
    flex-shrink: 0;
}

.member-avatar img, .avatar-placeholder {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}

.avatar-placeholder {
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 18px;
}

.member-details {
    flex: 1;
}

.member-name {
    margin: 0 0 5px 0;
    font-weight: 600;
    color: #333;
    font-size: 15px;
}

.member-id, .member-email, .member-age {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #666;
    font-size: 12px;
    margin-bottom: 3px;
}

.member-id i, .member-email i, .member-age i {
    color: #888;
    width: 14px;
    text-align: center;
}

/* Contact Info */
.contact-info {
    font-size: 13px;
}

.contact-item {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 5px;
    color: #555;
}

.contact-item i {
    color: #667eea;
    width: 14px;
    text-align: center;
}

.truncate {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 200px;
}

.emergency-contact {
    background: #fff8e1;
    padding: 6px 10px;
    border-radius: 4px;
    margin-top: 8px;
    border-left: 3px solid #ff9800;
}

.emergency-contact i {
    color: #ff9800;
}

.emergency-contact span {
    color: #e65100;
    font-size: 11px;
    font-weight: 500;
}

.emergency-contact small {
    display: block;
    color: #ff9800;
    font-size: 10px;
    margin-top: 2px;
}

/* Type Badge */
.type-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 500;
    white-space: nowrap;
}

.type-regular {
    background: rgba(102, 126, 234, 0.1);
    color: #667eea;
    border: 1px solid rgba(102, 126, 234, 0.2);
}

.type-premium {
    background: rgba(255, 193, 7, 0.1);
    color: #ff9800;
    border: 1px solid rgba(255, 193, 7, 0.2);
}

.type-vip {
    background: rgba(156, 39, 176, 0.1);
    color: #9c27b0;
    border: 1px solid rgba(156, 39, 176, 0.2);
}

/* Committee Badge */
.committee-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 500;
}

/* Status Badge */
.status-container {
    display: flex;
    justify-content: center;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    min-width: 80px;
    justify-content: center;
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    display: inline-block;
}

.status-active {
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
    border: 1px solid rgba(76, 175, 80, 0.2);
}

.status-active .status-dot {
    background: #4caf50;
}

.status-inactive {
    background: rgba(255, 152, 0, 0.1);
    color: #ff9800;
    border: 1px solid rgba(255, 152, 0, 0.2);
}

.status-inactive .status-dot {
    background: #ff9800;
}

.status-suspended {
    background: rgba(244, 67, 54, 0.1);
    color: #f44336;
    border: 1px solid rgba(244, 67, 54, 0.2);
}

.status-suspended .status-dot {
    background: #f44336;
}

/* Date Info */
.date-info {
    text-align: center;
}

.join-date {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    color: #555;
    justify-content: center;
    margin-bottom: 3px;
}

.join-date i {
    color: #667eea;
}

.duration small {
    color: #888;
    font-size: 11px;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 8px;
    justify-content: center;
    position: relative;
}

.action-btn {
    width: 36px;
    height: 36px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    transition: all 0.3s ease;
    font-size: 14px;
}

.view-btn {
    background: rgba(33, 150, 243, 0.1);
    color: #2196f3;
}

.view-btn:hover {
    background: #2196f3;
    color: white;
}

.edit-btn {
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
}

.edit-btn:hover {
    background: #4caf50;
    color: white;
}

.status-btn {
    background: rgba(255, 152, 0, 0.1);
    color: #ff9800;
}

.status-btn:hover {
    background: #ff9800;
    color: white;
}

.more-btn {
    background: rgba(158, 158, 158, 0.1);
    color: #9e9e9e;
}

.more-btn:hover {
    background: #9e9e9e;
    color: white;
}

/* Action Dropdown */
.action-dropdown {
    position: absolute;
    top: 100%;
    right: 0;
    background: white;
    border-radius: 8px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    min-width: 180px;
    z-index: 1000;
    display: none;
    border: 1px solid #e0e0e0;
    margin-top: 5px;
}

.action-dropdown.show {
    display: block;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    color: #333;
    text-decoration: none;
    transition: background 0.3s;
    font-size: 14px;
}

.dropdown-item:hover {
    background: #f5f5f5;
}

.dropdown-item i {
    width: 16px;
    text-align: center;
}

.delete-item {
    color: #f44336;
}

.dropdown-divider {
    height: 1px;
    background: #e0e0e0;
    margin: 4px 0;
}

/* Checkbox Styling */
input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
}

.serial-number {
    color: #666;
    font-weight: 500;
    text-align: center;
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-icon {
    font-size: 64px;
    color: #e0e0e0;
    margin-bottom: 20px;
}

.empty-state h3 {
    color: #666;
    margin-bottom: 10px;
    font-weight: 500;
}

.empty-state p {
    color: #999;
    margin-bottom: 30px;
    max-width: 400px;
    margin-left: auto;
    margin-right: auto;
}

.empty-actions {
    display: flex;
    gap: 15px;
    justify-content: center;
}

.btn-outline {
    background: transparent;
    border: 1px solid #667eea;
    color: #667eea;
}

.btn-outline:hover {
    background: #667eea;
    color: white;
}

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px;
    border-top: 1px solid #e0e0e0;
    background: #f8f9fa;
}

.pagination-info {
    color: #666;
    font-size: 14px;
}

/* Responsive */
@media (max-width: 1200px) {
    .members-table {
        min-width: 1000px;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
}

@media (max-width: 768px) {
    .empty-actions {
        flex-direction: column;
    }
    
    .action-buttons {
        flex-wrap: wrap;
    }
    
    .pagination-wrapper {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }
}
</style>

<script>
// Show/hide action dropdown
function showMemberActions(memberId) {
    const dropdown = document.getElementById(`actions-${memberId}`);
    const allDropdowns = document.querySelectorAll('.action-dropdown');
    
    // Hide all other dropdowns
    allDropdowns.forEach(d => {
        if (d.id !== `actions-${memberId}`) {
            d.classList.remove('show');
        }
    });
    
    // Toggle current dropdown
    dropdown.classList.toggle('show');
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(e) {
    if (!e.target.closest('.action-buttons')) {
        document.querySelectorAll('.action-dropdown').forEach(dropdown => {
            dropdown.classList.remove('show');
        });
    }
});

// Initialize table functionality
document.addEventListener('DOMContentLoaded', function() {
    // Select all functionality
    const selectAll = document.getElementById('selectAll');
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.voter-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = selectAll.checked;
            });
        });
    }
});
</script>
@endsection