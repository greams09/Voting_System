@extends('layouts.admin')

@section('page-title', 'Edit Member')

@section('content')
<div class="dashboard-header">
    <h1><i class="fas fa-user-edit"></i> Edit Member</h1>
    <p>Update member information</p>
</div>

<div class="form-container members-edit">
    <style>
        /* Page-scoped override for member edit dropdowns to ensure visibility */
        .members-edit select.form-select {
            background-color: #263238 !important;
            color: #e0f2f1 !important;
            border: 1px solid rgba(255,255,255,0.06) !important;
            border-radius: 6px !important;
            padding-right: 2.5rem !important;
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23e0f2f1' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
            background-repeat: no-repeat !important;
            background-position: right 0.75rem center !important;
            background-size: 12px 12px !important;
        }
        .members-edit select.form-select option {
            background-color: #263238 !important;
            color: #e0f2f1 !important;
        }
        /* Ensure the icon on inputs doesn't overlap select text */
        .members-edit .input-with-icon i { left: 10px !important; }
    </style>
    <form method="POST" action="{{ route('admin.members.update', $member->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <!-- Personal Information -->
            <div class="form-section">
                <h3><i class="fas fa-user"></i> Personal Information</h3>
                
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="first_name" name="first_name" 
                               value="{{ old('first_name', $member->first_name) }}" 
                               required placeholder="Enter first name">
                    </div>
                    @error('first_name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="middle_name">Middle Name</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="middle_name" name="middle_name" 
                               value="{{ old('middle_name', $member->middle_name) }}" 
                               placeholder="Enter middle name">
                    </div>
                    @error('middle_name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="last_name">Last Name *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="last_name" name="last_name" 
                               value="{{ old('last_name', $member->last_name) }}" 
                               required placeholder="Enter last name">
                    </div>
                    @error('last_name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="suffix">Suffix</label>
                    <select id="suffix" name="suffix" class="form-select">
                        <option value="">Select Suffix</option>
                        <option value="Jr." {{ old('suffix', $member->suffix) == 'Jr.' ? 'selected' : '' }}>Jr.</option>
                        <option value="Sr." {{ old('suffix', $member->suffix) == 'Sr.' ? 'selected' : '' }}>Sr.</option>
                        <option value="II" {{ old('suffix', $member->suffix) == 'II' ? 'selected' : '' }}>II</option>
                        <option value="III" {{ old('suffix', $member->suffix) == 'III' ? 'selected' : '' }}>III</option>
                        <option value="IV" {{ old('suffix', $member->suffix) == 'IV' ? 'selected' : '' }}>IV</option>
                    </select>
                    @error('suffix')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="gender">Gender *</label>
                    <select id="gender" name="gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender', $member->gender) == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender', $member->gender) == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender', $member->gender) == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="birth_date">Birth Date *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-calendar"></i>
                        <input type="date" id="birth_date" name="birth_date" 
                               value="{{ old('birth_date', $member->birth_date ? $member->birth_date->format('Y-m-d') : '') }}" 
                               required max="{{ date('Y-m-d') }}">
                    </div>
                    @error('birth_date')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <!-- Contact Information -->
            <div class="form-section">
                <h3><i class="fas fa-address-book"></i> Contact Information</h3>
                
                <div class="form-group">
                    <label for="contact_number">Contact Number *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-phone"></i>
                        <input type="tel" id="contact_number" name="contact_number" 
                               value="{{ old('contact_number', $member->contact_number) }}" 
                               required placeholder="e.g., 09123456789">
                    </div>
                    @error('contact_number')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" 
                               value="{{ old('email', $member->email) }}" 
                               required placeholder="Enter email address">
                    </div>
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="address">Address *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-map-marker-alt"></i>
                        <input type="text" id="address" name="address" 
                               value="{{ old('address', $member->address) }}" 
                               required placeholder="Street address">
                    </div>
                    @error('address')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="city">City *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-city"></i>
                        <input type="text" id="city" name="city" 
                               value="{{ old('city', $member->city) }}" 
                               required placeholder="Enter city">
                    </div>
                    @error('city')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="province">Province *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-map"></i>
                        <input type="text" id="province" name="province" 
                               value="{{ old('province', $member->province) }}" 
                               required placeholder="Enter province">
                    </div>
                    @error('province')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="zip_code">ZIP Code *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-mail-bulk"></i>
                        <input type="text" id="zip_code" name="zip_code" 
                               value="{{ old('zip_code', $member->zip_code) }}" 
                               required placeholder="Enter ZIP code">
                    </div>
                    @error('zip_code')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <!-- Membership Information -->
            <div class="form-section">
                <h3><i class="fas fa-id-card"></i> Membership Information</h3>
                
                <div class="form-group">
                    <label>Member ID</label>
                    <div class="readonly-field">
                        <i class="fas fa-id-card"></i>
                        <span>{{ $member->member_id ?? 'Not generated yet' }}</span>
                        @if(!$member->member_id)
                        <a href="{{ route('admin.members.generate-id', $member->id) }}" class="btn-copy">
                            <i class="fas fa-sync-alt"></i> Generate
                        </a>
                        @endif
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="membership_type">Membership Type *</label>
                    <select id="membership_type" name="membership_type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="regular" {{ old('membership_type', $member->membership_type) == 'regular' ? 'selected' : '' }}>Regular</option>
                        <option value="associate" {{ old('membership_type', $member->membership_type) == 'associate' ? 'selected' : '' }}>Associate</option>
                        <option value="honorary" {{ old('membership_type', $member->membership_type) == 'honorary' ? 'selected' : '' }}>Honorary</option>
                        <option value="life" {{ old('membership_type', $member->membership_type) == 'life' ? 'selected' : '' }}>Life Member</option>
                        <option value="student" {{ old('membership_type', $member->membership_type) == 'student' ? 'selected' : '' }}>Student</option>
                        <option value="corporate" {{ old('membership_type', $member->membership_type) == 'corporate' ? 'selected' : '' }}>Corporate</option>
                    </select>
                    @error('membership_type')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="date_joined">Date Joined *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-calendar-check"></i>
                        <input type="date" id="date_joined" name="date_joined" 
                               value="{{ old('date_joined', $member->date_joined ? $member->date_joined->format('Y-m-d') : date('Y-m-d')) }}" 
                               required max="{{ date('Y-m-d') }}">
                    </div>
                    @error('date_joined')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="membership_status">Membership Status *</label>
                    <select id="membership_status" name="membership_status" class="form-select" required>
                        <option value="">Select Status</option>
                        <option value="active" {{ old('membership_status', $member->membership_status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('membership_status', $member->membership_status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ old('membership_status', $member->membership_status) == 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                    @error('membership_status')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="committee">Committee</label>
                    <select id="committee" name="committee" class="form-select">
                        <option value="">Select Committee</option>
                        <option value="Membership" {{ old('committee', $member->committee) == 'Membership' ? 'selected' : '' }}>Membership</option>
                        <option value="Events" {{ old('committee', $member->committee) == 'Events' ? 'selected' : '' }}>Events</option>
                        <option value="Finance" {{ old('committee', $member->committee) == 'Finance' ? 'selected' : '' }}>Finance</option>
                        <option value="Welfare" {{ old('committee', $member->committee) == 'Welfare' ? 'selected' : '' }}>Welfare</option>
                        <option value="Sports" {{ old('committee', $member->committee) == 'Sports' ? 'selected' : '' }}>Sports</option>
                        <option value="Education" {{ old('committee', $member->committee) == 'Education' ? 'selected' : '' }}>Education</option>
                        <option value="Public Relations" {{ old('committee', $member->committee) == 'Public Relations' ? 'selected' : '' }}>Public Relations</option>
                        <option value="Audit" {{ old('committee', $member->committee) == 'Audit' ? 'selected' : '' }}>Audit</option>
                    </select>
                    @error('committee')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="position">Position</label>
                    <div class="input-with-icon">
                        <i class="fas fa-briefcase"></i>
                        <input type="text" id="position" name="position" 
                               value="{{ old('position', $member->position) }}" 
                               placeholder="e.g., Member, Officer, Director">
                    </div>
                    @error('position')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <!-- Additional Information -->
            <div class="form-section">
                <h3><i class="fas fa-info-circle"></i> Additional Information</h3>
                
                <div class="form-group">
                    <label for="emergency_contact_name">Emergency Contact Name</label>
                    <div class="input-with-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                        <input type="text" id="emergency_contact_name" name="emergency_contact_name" 
                               value="{{ old('emergency_contact_name', $member->emergency_contact_name) }}" 
                               placeholder="Emergency contact person">
                    </div>
                    @error('emergency_contact_name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="emergency_contact_number">Emergency Contact Number</label>
                    <div class="input-with-icon">
                        <i class="fas fa-phone"></i>
                        <input type="tel" id="emergency_contact_number" name="emergency_contact_number" 
                               value="{{ old('emergency_contact_number', $member->emergency_contact_number) }}" 
                               placeholder="Emergency contact number">
                    </div>
                    @error('emergency_contact_number')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="skills">Skills</label>
                    <div class="input-with-icon">
                        <i class="fas fa-tools"></i>
                        <input type="text" id="skills" name="skills" 
                               value="{{ old('skills', is_array($member->skills) ? implode(', ', $member->skills) : $member->skills) }}" 
                               placeholder="Enter skills separated by comma">
                    </div>
                    <small class="text-muted">Separate skills with commas</small>
                    @error('skills')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="interests">Interests/Hobbies</label>
                    <div class="input-with-icon">
                        <i class="fas fa-heart"></i>
                        <input type="text" id="interests" name="interests" 
                               value="{{ old('interests', is_array($member->interests) ? implode(', ', $member->interests) : $member->interests) }}" 
                               placeholder="Enter interests separated by comma">
                    </div>
                    <small class="text-muted">Separate interests with commas</small>
                    @error('interests')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="remarks">Remarks/Notes</label>
                    <textarea id="remarks" name="remarks" rows="3" placeholder="Additional notes or remarks">{{ old('remarks', $member->remarks) }}</textarea>
                    @error('remarks')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <!-- Profile Image -->
            <div class="form-section full-width">
                <h3><i class="fas fa-camera"></i> Profile Image</h3>
                
                <div class="current-image-section">
                    <div class="current-image">
                        @if($member->profile_image)
                            <img src="{{ asset('storage/members/' . $member->profile_image) }}" 
                                 alt="{{ $member->full_name }}"
                                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($member->full_name) }}&color=FFFFFF&background=4caf50&size=400'">
                        @else
                            <div class="no-image">
                                <i class="fas fa-user-circle"></i>
                                <p>No profile image uploaded</p>
                            </div>
                        @endif
                    </div>
                    
                    @if($member->profile_image)
                    <div class="image-actions">
                        <label class="checkbox-label">
                            <input type="checkbox" name="remove_profile_image" value="1">
                            <span>Remove current image</span>
                        </label>
                    </div>
                    @endif
                </div>
                
                <div class="form-group mt-3">
                    <label for="profile_image">Upload New Profile Image</label>
                    <div class="file-upload">
                        <input type="file" id="profile_image" name="profile_image" accept="image/*" 
                               onchange="previewImage(event)">
                        <div class="upload-preview" id="imagePreview">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Click to upload new profile image</p>
                            <small>Recommended: 400x400px, Max 2MB</small>
                        </div>
                    </div>
                    @error('profile_image')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
        
        <div class="form-footer">
            <div class="form-info">
                <p><i class="fas fa-info-circle"></i> Created: {{ $member->created_at->format('M d, Y h:i A') }}</p>
                <p><i class="fas fa-info-circle"></i> Last Updated: {{ $member->updated_at->format('M d, Y h:i A') }}</p>
                @if($member->age)
                <p><i class="fas fa-user"></i> Age: {{ $member->age }} years old</p>
                @endif
                <p><i class="fas fa-clock"></i> Membership Duration: {{ $member->membership_duration }}</p>
            </div>
            
            <div class="form-actions">
                <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Member
                </button>
            </div>
        </div>
    </form>
</div>

<style>
.readonly-field {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 20px;
    background: rgba(30, 35, 40, 0.5);
    border: 1px solid rgba(76, 175, 80, 0.1);
    border-radius: 10px;
    color: #81c784;
    font-family: 'Courier New', monospace;
    font-size: 15px;
    font-weight: 600;
}

.readonly-field i {
    color: #4caf50;
}

.btn-copy {
    margin-left: auto;
    background: rgba(76, 175, 80, 0.1);
    border: 1px solid rgba(76, 175, 80, 0.2);
    color: #4caf50;
    padding: 8px 15px;
    border-radius: 8px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    text-decoration: none;
    font-size: 14px;
    transition: all 0.3s ease;
}

.btn-copy:hover {
    background: rgba(76, 175, 80, 0.2);
    transform: translateY(-1px);
}

.current-image-section {
    margin-bottom: 25px;
}

.current-image {
    width: 200px;
    height: 200px;
    border-radius: 50%;
    overflow: hidden;
    border: 3px solid rgba(76, 175, 80, 0.3);
    margin-bottom: 15px;
}

.current-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.no-image {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #2e7d32, #4caf50);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: rgba(255, 255, 255, 0.8);
}

.no-image i {
    font-size: 64px;
    margin-bottom: 10px;
}

.no-image p {
    font-size: 14px;
    font-weight: 500;
}

.image-actions {
    margin-top: 10px;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    color: #b0bec5;
    font-size: 14px;
}

.checkbox-label input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: #f44336;
}

.mt-3 {
    margin-top: 15px;
}

.form-footer {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding-top: 30px;
    border-top: 1px solid rgba(76, 175, 80, 0.1);
    margin-top: 30px;
    flex-wrap: wrap;
    gap: 20px;
}

.form-info p {
    color: #78909c;
    font-size: 14px;
    margin: 5px 0;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-info i {
    color: #4caf50;
    min-width: 16px;
}

@media (max-width: 768px) {
    .form-footer {
        flex-direction: column;
        align-items: stretch;
    }
    
    .form-info {
        order: 2;
    }
    
    .form-actions {
        order: 1;
        flex-direction: column;
    }
    
    .form-actions .btn {
        width: 100%;
        justify-content: center;
    }
    
    .current-image {
        width: 150px;
        height: 150px;
        margin: 0 auto 15px;
    }
}

/* Form layout and theme styles */
.form-container {
    background: transparent;
    padding: 20px 30px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
}

.form-section {
    background: rgba(12,14,16,0.6);
    border: 1px solid rgba(76,175,80,0.06);
    padding: 18px;
    border-radius: 10px;
}

.form-section.full-width {
    grid-column: 1 / -1;
}

.form-section h3 {
    color: #c8e6c9;
    font-size: 18px;
    margin-bottom: 12px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.form-group {
    margin-bottom: 12px;
}

.form-group label {
    display: block;
    color: #cfd8dc;
    font-weight: 600;
    margin-bottom: 6px;
}

input[type="text"],
input[type="email"],
input[type="tel"],
input[type="date"],
select.form-select,
textarea {
    width: 100%;
    padding: 10px 12px 10px 38px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.03);
    color: #e0f2f1;
    border-radius: 8px;
    outline: none;
    transition: box-shadow 0.12s ease, transform 0.08s ease;
}

input[type="text"]:focus,
input[type="email"]:focus,
input[type="tel"]:focus,
input[type="date"]:focus,
select.form-select:focus,
textarea:focus {
    box-shadow: 0 0 0 3px rgba(76,175,80,0.08);
    border-color: rgba(76,175,80,0.2);
}

.input-with-icon {
    position: relative;
}

.input-with-icon i {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(180, 255, 200, 0.8);
    font-size: 14px;
}

.form-select {
    padding-left: 12px;
    padding-right: 12px;
    padding-top: 8px;
    padding-bottom: 8px;
}

textarea {
    padding: 10px 12px;
    min-height: 90px;
}

.error-message {
    color: #ff8a80;
    font-size: 13px;
}

/* File upload preview */
.file-upload {
    position: relative;
    display: flex;
    align-items: center;
    gap: 16px;
}

.file-upload input[type="file"] {
    display: block;
}

.upload-preview {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 220px;
    height: 120px;
    border: 2px dashed rgba(255,255,255,0.04);
    border-radius: 8px;
    color: #9ea7a4;
    background: rgba(0,0,0,0.25);
    text-align: center;
}

.upload-preview.has-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 6px;
}

/* Buttons */
.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
    border: none;
    font-weight: 600;
}

.btn-primary {
    background: linear-gradient(180deg,#4caf50,#2e7d32);
    color: #fff;
}

.btn-secondary {
    background: transparent;
    color: #cfd8dc;
    border: 1px solid rgba(255,255,255,0.03);
}

.form-actions .btn + .btn {
    margin-left: 10px;
}

@media (max-width: 992px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<script>
function previewImage(event) {
    const preview = document.getElementById('imagePreview');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            preview.classList.add('has-image');
        }
        
        reader.readAsDataURL(file);
    }
}

// Calculate age from birth date
document.getElementById('birth_date').addEventListener('change', function() {
    const birthDate = new Date(this.value);
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }
    
    console.log('Age:', age);
});
</script>
@endsection