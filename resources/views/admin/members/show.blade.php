@extends('layouts.admin')

@section('page-title', 'View Member')

@section('content')
<div class="dashboard-header">
    <div class="header-content">
        <h1><i class="fas fa-user"></i> Member Details</h1>
        <p>View complete information about {{ $member->full_name }}</p>
    </div>
    <div class="header-actions">
        <a href="{{ route('admin.members.edit', $member->id) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Edit Member
        </a>
        <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to List
        </a>
    </div>
</div>

<div class="member-details-container">
    <div class="member-profile">
        <div class="profile-header">
            <div class="profile-image">
                @if($member->profile_image)
                    <img src="{{ asset('storage/members/' . $member->profile_image) }}" 
                         alt="{{ $member->full_name }}"
                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($member->full_name) }}&color=FFFFFF&background=4caf50&size=400'">
                @else
                    <div class="default-avatar">
                        <i class="fas fa-user-circle"></i>
                    </div>
                @endif
            </div>
            <div class="profile-info">
                <h2>{{ $member->full_name }}</h2>
                <div class="member-id">
                    <i class="fas fa-id-card"></i>
                    <strong>{{ $member->member_id ?? 'ID Not Generated' }}</strong>
                    @if(!$member->member_id)
                    <a href="{{ route('admin.members.generate-id', $member->id) }}" class="btn btn-sm">
                        <i class="fas fa-sync-alt"></i> Generate ID
                    </a>
                    @endif
                </div>
                <div class="member-status">
                    <span class="status-badge status-{{ $member->membership_status }}">
                        {{ strtoupper($member->membership_status) }}
                    </span>
                    <span class="type-badge">
                        {{ ucfirst($member->membership_type) }} Member
                    </span>
                </div>
                <div class="member-meta">
                    <span><i class="fas fa-{{ $member->gender == 'female' ? 'female' : 'male' }}"></i> {{ ucfirst($member->gender) }}</span>
                    @if($member->age)
                    <span><i class="fas fa-birthday-cake"></i> {{ $member->age }} years old</span>
                    @endif
                    <span><i class="fas fa-calendar-check"></i> Joined {{ $member->date_joined->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
        
        <div class="profile-content">
            <div class="details-grid">
                <!-- Contact Information -->
                <div class="details-section">
                    <h3><i class="fas fa-address-book"></i> Contact Information</h3>
                    <div class="details-list">
                        <div class="detail-item">
                            <span class="detail-label"><i class="fas fa-phone"></i> Contact Number:</span>
                            <span class="detail-value">{{ $member->contact_number }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label"><i class="fas fa-envelope"></i> Email:</span>
                            <span class="detail-value">{{ $member->email }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label"><i class="fas fa-map-marker-alt"></i> Address:</span>
                            <span class="detail-value">{{ $member->formatted_address }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Membership Details -->
                <div class="details-section">
                    <h3><i class="fas fa-id-card"></i> Membership Details</h3>
                    <div class="details-list">
                        <div class="detail-item">
                            <span class="detail-label"><i class="fas fa-users"></i> Committee:</span>
                            <span class="detail-value">{{ $member->committee ?? 'Not assigned' }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label"><i class="fas fa-briefcase"></i> Position:</span>
                            <span class="detail-value">{{ $member->position ?? 'Not specified' }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label"><i class="fas fa-clock"></i> Membership Duration:</span>
                            <span class="detail-value">{{ $member->membership_duration }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Additional Information -->
                <div class="details-section">
                    <h3><i class="fas fa-info-circle"></i> Additional Information</h3>
                    <div class="details-list">
                        <div class="detail-item">
                            <span class="detail-label"><i class="fas fa-exclamation-triangle"></i> Emergency Contact:</span>
                            <span class="detail-value">
                                @if($member->emergency_contact_name)
                                    {{ $member->emergency_contact_name }} ({{ $member->emergency_contact_number }})
                                @else
                                    Not provided
                                @endif
                            </span>
                        </div>
                        @if($member->skills && is_array($member->skills) && count($member->skills) > 0)
                        <div class="detail-item">
                            <span class="detail-label"><i class="fas fa-tools"></i> Skills:</span>
                            <span class="detail-value">
                                @foreach($member->skills as $skill)
                                    <span class="skill-tag">{{ $skill }}</span>
                                @endforeach
                            </span>
                        </div>
                        @endif
                        
                        @if($member->interests && is_array($member->interests) && count($member->interests) > 0)
                        <div class="detail-item">
                            <span class="detail-label"><i class="fas fa-heart"></i> Interests:</span>
                            <span class="detail-value">
                                @foreach($member->interests as $interest)
                                    <span class="interest-tag">{{ $interest }}</span>
                                @endforeach
                            </span>
                        </div>
                        @endif
                        
                        @if($member->remarks)
                        <div class="detail-item">
                            <span class="detail-label"><i class="fas fa-sticky-note"></i> Remarks:</span>
                            <span class="detail-value">{{ $member->remarks }}</span>
                        </div>
                        @endif
                    </div>
                </div>
                
                <!-- System Information -->
                <div class="details-section">
                    <h3><i class="fas fa-database"></i> System Information</h3>
                    <div class="details-list">
                        <div class="detail-item">
                            <span class="detail-label"><i class="fas fa-calendar-plus"></i> Created:</span>
                            <span class="detail-value">{{ $member->created_at->format('M d, Y h:i A') }}</span>
                        </div>
                        <div class="detail-item">
                            <span class="detail-label"><i class="fas fa-calendar-edit"></i> Last Updated:</span>
                            <span class="detail-value">{{ $member->updated_at->format('M d, Y h:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="profile-actions">
            <div class="action-group">
                <form action="{{ route('admin.members.toggle-status', $member->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('POST')
                    <button type="submit" class="btn btn-{{ $member->membership_status == 'active' ? 'warning' : 'success' }}">
                        <i class="fas fa-{{ $member->membership_status == 'active' ? 'toggle-off' : 'toggle-on' }}"></i>
                        {{ $member->membership_status == 'active' ? 'Deactivate Member' : 'Activate Member' }}
                    </button>
                </form>
                
                <!-- Delete action removed from member details (disabled in UI) -->
                
                <a href="#" class="btn btn-info" onclick="window.print()">
                    <i class="fas fa-print"></i> Print Details
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.member-details-container {
    background: rgba(15, 20, 25, 0.8);
    border-radius: 16px;
    padding: 40px;
    border: 1px solid rgba(76, 175, 80, 0.1);
    margin-top: 30px;
}

.member-profile {
    max-width: 1000px;
    margin: 0 auto;
}

.profile-header {
    display: flex;
    align-items: center;
    gap: 30px;
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 1px solid rgba(76, 175, 80, 0.1);
}

.profile-image {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    overflow: hidden;
    border: 4px solid rgba(76, 175, 80, 0.3);
    flex-shrink: 0;
}

.profile-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.default-avatar {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.default-avatar i {
    font-size: 80px;
}

.profile-info {
    flex: 1;
}

.profile-info h2 {
    color: #fff;
    font-size: 28px;
    margin-bottom: 10px;
    font-weight: 600;
}

.member-id {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #81c784;
    font-family: 'Courier New', monospace;
    margin-bottom: 15px;
}

.member-status {
    display: flex;
    gap: 10px;
    margin-bottom: 15px;
}

.member-meta {
    display: flex;
    gap: 20px;
    color: #b0bec5;
    font-size: 14px;
}

.member-meta span {
    display: flex;
    align-items: center;
    gap: 5px;
}

.details-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
    gap: 30px;
    margin-bottom: 40px;
}

.details-section {
    background: rgba(20, 25, 30, 0.6);
    border-radius: 12px;
    padding: 25px;
    border: 1px solid rgba(76, 175, 80, 0.1);
}

.details-section h3 {
    color: #4caf50;
    font-size: 18px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(76, 175, 80, 0.2);
    display: flex;
    align-items: center;
    gap: 10px;
}

.details-list {
    display: flex;
    flex-direction: column;
    gap: 15px;
}

.detail-item {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.detail-label {
    color: #b0bec5;
    font-size: 14px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
}

.detail-value {
    color: #fff;
    font-size: 15px;
    line-height: 1.5;
}

.skill-tag, .interest-tag {
    display: inline-block;
    padding: 4px 10px;
    background: rgba(76, 175, 80, 0.1);
    color: #4caf50;
    border-radius: 12px;
    font-size: 12px;
    margin-right: 5px;
    margin-bottom: 5px;
}

.interest-tag {
    background: rgba(156, 39, 176, 0.1);
    color: #9c27b0;
}

.profile-actions {
    padding-top: 30px;
    border-top: 1px solid rgba(76, 175, 80, 0.1);
}

.action-group {
    display: flex;
    gap: 15px;
    flex-wrap: wrap;
}

/* Button variants for member details */
.header-actions .btn,
.profile-actions .btn,
.action-group .btn {
    padding: 10px 16px;
    border-radius: 10px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-sm {
    padding: 6px 10px;
    font-size: 13px;
    border-radius: 8px;
}

.btn-primary {
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    color: #fff;
    border: none;
}

.btn-secondary {
    background: rgba(255,255,255,0.03);
    color: #cfd8dc;
    border: 1px solid rgba(255,255,255,0.04);
}

.btn-info {
    background: linear-gradient(135deg,#1976d2,#42a5f5);
    color: #fff;
    border: none;
}

.btn-warning {
    background: linear-gradient(135deg,#ff8f00,#ffb74d);
    color: #111;
    border: none;
}

.btn-success {
    background: linear-gradient(135deg,#43a047,#66bb6a);
    color: #fff;
    border: none;
}

.btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.4); }

.btn i { font-size: 14px; }

@media (max-width: 768px) {
    .profile-header {
        flex-direction: column;
        text-align: center;
        gap: 20px;
    }
    
    .member-id, .member-status, .member-meta {
        justify-content: center;
    }
    
    .details-grid {
        grid-template-columns: 1fr;
    }
    
    .action-group {
        flex-direction: column;
    }
    
    .action-group .btn {
        width: 100%;
        justify-content: center;
    }
}

@media print {
    .header-actions, .profile-actions {
        display: none;
    }
    
    .member-details-container {
        background: white;
        color: black;
    }
    
    .details-section {
        border: 1px solid #ddd;
        break-inside: avoid;
    }
}
</style>
@endsection