@extends('layouts.admin')

@section('page-title', 'Add New Member')

@section('content')
<div class="dashboard-header">
    <h1><i class="fas fa-user-plus"></i> Add New Member</h1>
    <p>Register a new member in the organization</p>
</div>

<div class="form-container">
    <form method="POST" action="{{ route('admin.members.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="form-grid">
            <!-- Personal Information -->
            <div class="form-section">
                <h3><i class="fas fa-user"></i> Personal Information</h3>
                
                <div class="form-group">
                    <label for="first_name">First Name *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" 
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
                        <input type="text" id="middle_name" name="middle_name" value="{{ old('middle_name') }}" 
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
                        <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" 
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
                        <option value="Jr." {{ old('suffix') == 'Jr.' ? 'selected' : '' }}>Jr.</option>
                        <option value="Sr." {{ old('suffix') == 'Sr.' ? 'selected' : '' }}>Sr.</option>
                        <option value="II" {{ old('suffix') == 'II' ? 'selected' : '' }}>II</option>
                        <option value="III" {{ old('suffix') == 'III' ? 'selected' : '' }}>III</option>
                        <option value="IV" {{ old('suffix') == 'IV' ? 'selected' : '' }}>IV</option>
                    </select>
                    @error('suffix')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="gender">Gender *</label>
                    <select id="gender" name="gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                    @error('gender')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="birth_date">Birth Date *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-calendar"></i>
                        <input type="date" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" 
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
                        <input type="tel" id="contact_number" name="contact_number" value="{{ old('contact_number') }}" 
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
                        <input type="email" id="email" name="email" value="{{ old('email') }}" 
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
                        <input type="text" id="address" name="address" value="{{ old('address') }}" 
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
                        <input type="text" id="city" name="city" value="{{ old('city') }}" 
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
                        <input type="text" id="province" name="province" value="{{ old('province') }}" 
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
                        <input type="text" id="zip_code" name="zip_code" value="{{ old('zip_code') }}" 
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
                    <label for="membership_type">Membership Type *</label>
                    <select id="membership_type" name="membership_type" class="form-select" required>
                        <option value="">Select Type</option>
                        <option value="regular" {{ old('membership_type') == 'regular' ? 'selected' : '' }}>Regular</option>
                        <option value="associate" {{ old('membership_type') == 'associate' ? 'selected' : '' }}>Associate</option>
                        <option value="honorary" {{ old('membership_type') == 'honorary' ? 'selected' : '' }}>Honorary</option>
                        <option value="life" {{ old('membership_type') == 'life' ? 'selected' : '' }}>Life Member</option>
                        <option value="student" {{ old('membership_type') == 'student' ? 'selected' : '' }}>Student</option>
                        <option value="corporate" {{ old('membership_type') == 'corporate' ? 'selected' : '' }}>Corporate</option>
                    </select>
                    @error('membership_type')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="date_joined">Date Joined *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-calendar-check"></i>
                        <input type="date" id="date_joined" name="date_joined" value="{{ old('date_joined', date('Y-m-d')) }}" 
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
                        <option value="active" {{ old('membership_status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ old('membership_status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="suspended" {{ old('membership_status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                    </select>
                    @error('membership_status')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="committee">Committee</label>
                    <select id="committee" name="committee" class="form-select">
                        <option value="">Select Committee</option>
                        <option value="Membership" {{ old('committee') == 'Membership' ? 'selected' : '' }}>Membership</option>
                        <option value="Events" {{ old('committee') == 'Events' ? 'selected' : '' }}>Events</option>
                        <option value="Finance" {{ old('committee') == 'Finance' ? 'selected' : '' }}>Finance</option>
                        <option value="Welfare" {{ old('committee') == 'Welfare' ? 'selected' : '' }}>Welfare</option>
                        <option value="Sports" {{ old('committee') == 'Sports' ? 'selected' : '' }}>Sports</option>
                        <option value="Education" {{ old('committee') == 'Education' ? 'selected' : '' }}>Education</option>
                        <option value="Public Relations" {{ old('committee') == 'Public Relations' ? 'selected' : '' }}>Public Relations</option>
                        <option value="Audit" {{ old('committee') == 'Audit' ? 'selected' : '' }}>Audit</option>
                    </select>
                    @error('committee')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="position">Position</label>
                    <div class="input-with-icon">
                        <i class="fas fa-briefcase"></i>
                        <input type="text" id="position" name="position" value="{{ old('position') }}" 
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
                               value="{{ old('emergency_contact_name') }}" placeholder="Emergency contact person">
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
                               value="{{ old('emergency_contact_number') }}" placeholder="Emergency contact number">
                    </div>
                    @error('emergency_contact_number')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="skills">Skills</label>
                    <div class="input-with-icon">
                        <i class="fas fa-tools"></i>
                        <input type="text" id="skills" name="skills" value="{{ old('skills') }}" 
                               placeholder="Enter skills separated by comma">
                    </div>
                    <small class="text-muted">Separate skills with commas (e.g., Leadership, Programming, Public Speaking)</small>
                    @error('skills')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="interests">Interests/Hobbies</label>
                    <div class="input-with-icon">
                        <i class="fas fa-heart"></i>
                        <input type="text" id="interests" name="interests" value="{{ old('interests') }}" 
                               placeholder="Enter interests separated by comma">
                    </div>
                    <small class="text-muted">Separate interests with commas (e.g., Reading, Sports, Music)</small>
                    @error('interests')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="remarks">Remarks/Notes</label>
                    <textarea id="remarks" name="remarks" rows="3" placeholder="Additional notes or remarks">{{ old('remarks') }}</textarea>
                    @error('remarks')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <!-- Profile Image -->
            <div class="form-section full-width">
                <h3><i class="fas fa-camera"></i> Profile Image</h3>
                
                <div class="form-group">
                    <label for="profile_image">Upload Profile Image</label>
                    <div class="file-upload">
                        <input type="file" id="profile_image" name="profile_image" accept="image/*" 
                               onchange="previewImage(event)">
                        <div class="upload-preview" id="imagePreview">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Click to upload profile image</p>
                            <small>Recommended: 400x400px, Max 2MB</small>
                        </div>
                    </div>
                    @error('profile_image')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>
        
        <div class="form-actions">
            <a href="{{ route('admin.members.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Member
            </button>
        </div>
    </form>
</div>

<style>
.form-container {
    background: rgba(15, 20, 25, 0.8);
    border-radius: 16px;
    padding: 40px;
    border: 1px solid rgba(76, 175, 80, 0.1);
    margin-top: 30px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
    gap: 30px;
    margin-bottom: 30px;
}

.form-section {
    background: rgba(20, 25, 30, 0.6);
    border-radius: 12px;
    padding: 25px;
    border: 1px solid rgba(76, 175, 80, 0.1);
}

.form-section.full-width {
    grid-column: 1 / -1;
}

.form-section h3 {
    color: #4caf50;
    font-size: 18px;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 1px solid rgba(76, 175, 80, 0.2);
    display: flex;
    align-items: center;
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
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.form-group label.required::after {
    content: " *";
    color: #f44336;
}

.input-with-icon {
    position: relative;
}

.input-with-icon i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #4caf50;
    font-size: 16px;
}

.input-with-icon input,
.form-select,
textarea {
    width: 100%;
    padding: 14px 20px 14px 45px;
    background: rgba(30, 35, 40, 0.8);
    border: 1px solid rgba(76, 175, 80, 0.1);
    border-radius: 10px;
    color: #e0e0e0;
    font-size: 15px;
    transition: all 0.3s ease;
}

.form-select {
    padding-left: 20px;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%234caf50' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 16px;
}

.input-with-icon input:focus,
.form-select:focus,
textarea:focus {
    outline: none;
    border-color: #4caf50;
    box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
    background: rgba(35, 40, 45, 0.9);
}

textarea {
    min-height: 100px;
    resize: vertical;
    font-family: inherit;
    padding: 14px 20px;
}

.file-upload {
    position: relative;
}

.file-upload input[type="file"] {
    display: none;
}

.upload-preview {
    border: 2px dashed rgba(76, 175, 80, 0.3);
    border-radius: 10px;
    padding: 40px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.3s ease;
    background: rgba(30, 35, 40, 0.5);
}

.upload-preview:hover {
    border-color: #4caf50;
    background: rgba(76, 175, 80, 0.05);
}

.upload-preview i {
    font-size: 48px;
    color: rgba(76, 175, 80, 0.5);
    margin-bottom: 15px;
}

.upload-preview p {
    color: #b0bec5;
    margin-bottom: 5px;
    font-weight: 500;
}

.upload-preview small {
    color: #78909c;
    font-size: 12px;
}

.upload-preview.has-image {
    padding: 0;
    border: none;
    overflow: hidden;
    height: 200px;
}

.upload-preview.has-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 8px;
}

.error-message {
    color: #f44336;
    font-size: 13px;
    margin-top: 5px;
    display: block;
}

.text-muted {
    color: #78909c;
    font-size: 12px;
    margin-top: 5px;
    display: block;
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 15px;
    padding-top: 30px;
    border-top: 1px solid rgba(76, 175, 80, 0.1);
}

@media (max-width: 768px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    
    .form-container {
        padding: 25px 20px;
    }
    
    .form-section {
        padding: 20px;
    }
    
    .form-actions {
        flex-direction: column;
    }
    
    .form-actions .btn {
        width: 100%;
        justify-content: center;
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
    
    // You can display the age somewhere if needed
    console.log('Age:', age);
});
</script>
@endsection