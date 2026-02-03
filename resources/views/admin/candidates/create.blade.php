@extends('layouts.admin')

@section('page-title', 'Add New Candidate')

@section('content')
<div class="dashboard-header">
    <h1><i class="fas fa-user-plus"></i> Add New Candidate</h1>
    <p>Register a new candidate for the election</p>
</div>

<div class="form-container">
    <form method="POST" action="{{ route('admin.candidates.store') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="form-grid">
            <div class="form-group">
                <label for="fullname">Full Name *</label>
                <div class="input-with-icon">
                    <i class="fas fa-user"></i>
                    <input type="text" id="fullname" name="fullname" value="{{ old('fullname') }}" 
                           required placeholder="Enter candidate's full name">
                </div>
                @error('fullname')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="position">Position *</label>
                <div class="input-with-icon">
                    <i class="fas fa-bullhorn"></i>
                    <select id="position" name="position" required class="form-select">
                        <option value="">Select Position</option>
                        @foreach($positions as $pos)
                            <option value="{{ $pos }}" {{ old('position') == $pos ? 'selected' : '' }}>{{ $pos }}</option>
                        @endforeach
                    </select>
                </div>
                @error('position')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="department">Department</label>
                <div class="input-with-icon">
                    <i class="fas fa-building"></i>
                    <input type="text" id="department" name="department" value="{{ old('department') }}" 
                           placeholder="e.g., Computer Science, Engineering">
                </div>
                @error('department')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="year_level">Year Level</label>
                <select id="year_level" name="year_level" class="form-select">
                    <option value="">Select Year Level</option>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ old('year_level') == $i ? 'selected' : '' }}>
                            Year {{ $i }}
                        </option>
                    @endfor
                </select>
                @error('year_level')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-with-icon">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" 
                           placeholder="Enter email address">
                </div>
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <div class="input-with-icon">
                    <i class="fas fa-phone"></i>
                    <input type="text" id="phone" name="phone" value="{{ old('phone') }}" 
                           placeholder="Enter phone number">
                </div>
                @error('phone')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="campaign_slogan">Campaign Slogan</label>
                <div class="input-with-icon">
                    <i class="fas fa-quote-left"></i>
                    <input type="text" id="campaign_slogan" name="campaign_slogan" value="{{ old('campaign_slogan') }}" 
                           placeholder="Enter campaign slogan">
                </div>
                @error('campaign_slogan')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="status">Status *</label>
                <select id="status" name="status" class="form-select" required>
                    <option value="">Select Status</option>
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group full-width">
                <label for="bio">Biography</label>
                <textarea id="bio" name="bio" rows="4" placeholder="Tell us about the candidate">{{ old('bio') }}</textarea>
                @error('bio')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group full-width">
                <label for="platform">Platform (One per line)</label>
                <textarea id="platform" name="platform[]" rows="4" placeholder="Enter each platform point on a new line">{{ old('platform') }}</textarea>
                <small class="text-muted">Each line will be treated as a separate platform point.</small>
                @error('platform')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group full-width">
                <label for="photo">Candidate Photo</label>
                <div class="file-upload">
                    <input type="file" id="photo" name="photo" accept="image/*" 
                           onchange="previewImage(event)">
                    <div class="upload-preview" id="imagePreview">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click to upload candidate photo</p>
                        <small>Recommended: 400x400px, Max 2MB</small>
                    </div>
                </div>
                @error('photo')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>
        
        <div class="form-actions">
            <a href="{{ route('admin.candidates.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Candidate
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
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 25px;
    margin-bottom: 30px;
}

.form-group.full-width {
    grid-column: 1 / -1;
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
    min-height: 120px;
    resize: vertical;
    font-family: inherit;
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
}

.upload-preview.has-image img {
    width: 100%;
    height: 200px;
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
    const fileInput = event.target;
    const file = fileInput.files && fileInput.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
            preview.classList.add('has-image');
        }
        reader.readAsDataURL(file);
    } else {
        // reset to placeholder
        preview.innerHTML = `<i class="fas fa-cloud-upload-alt"></i><p>Click to upload candidate photo</p><small>Recommended: 400x400px, Max 2MB</small>`;
        preview.classList.remove('has-image');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    const preview = document.getElementById('imagePreview');
    const fileInput = document.getElementById('photo');
    if (preview && fileInput) {
        preview.addEventListener('click', function() { fileInput.click(); });
    }
});
</script>
@endsection