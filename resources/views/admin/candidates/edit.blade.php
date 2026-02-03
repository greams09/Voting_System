@extends('layouts.admin')

@section('page-title', 'Edit Candidate')

@section('content')
<div class="dashboard-header">
    <h1><i class="fas fa-user-edit"></i> Edit Candidate</h1>
    <p>Update candidate information</p>
</div>

<div class="form-container">
    <form method="POST" action="{{ route('admin.candidates.update', $candidate->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <div class="form-group">
                <label for="fullname">Full Name *</label>
                <div class="input-with-icon">
                    <i class="fas fa-user"></i>
                    <input type="text" id="fullname" name="fullname" 
                           value="{{ old('fullname', $candidate->fullname) }}" 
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
                            <option value="{{ $pos }}" {{ old('position', $candidate->position) == $pos ? 'selected' : '' }}>{{ $pos }}</option>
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
                    <input type="text" id="department" name="department" 
                           value="{{ old('department', $candidate->department) }}" 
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
                        <option value="{{ $i }}" {{ old('year_level', $candidate->year_level) == $i ? 'selected' : '' }}>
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
                    <input type="email" id="email" name="email" 
                           value="{{ old('email', $candidate->email) }}" 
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
                    <input type="text" id="phone" name="phone" 
                           value="{{ old('phone', $candidate->phone) }}" 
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
                    <input type="text" id="campaign_slogan" name="campaign_slogan" 
                           value="{{ old('campaign_slogan', $candidate->campaign_slogan) }}" 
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
                    <option value="active" {{ old('status', $candidate->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $candidate->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group full-width">
                <label for="bio">Biography</label>
                <textarea id="bio" name="bio" rows="4" placeholder="Tell us about the candidate">{{ old('bio', $candidate->bio) }}</textarea>
                @error('bio')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group full-width">
                <label for="platform">Platform (One per line)</label>
                <textarea id="platform" name="platform[]" rows="4" placeholder="Enter each platform point on a new line">{{ old('platform', is_array($candidate->platform) ? implode("\n", $candidate->platform) : $candidate->platform) }}</textarea>
                <small class="text-muted">Each line will be treated as a separate platform point.</small>
                @error('platform')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group full-width">
                <label>Current Photo</label>
                <div class="current-photo">
                    @if($candidate->photo)
                        <img src="{{ $candidate->photo_url }}" alt="{{ $candidate->fullname }}">
                        <div class="photo-actions">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remove_photo" value="1">
                                <span>Remove photo</span>
                            </label>
                        </div>
                    @else
                        <div class="no-photo">
                            <i class="fas fa-user-tie"></i>
                            <p>No photo uploaded</p>
                        </div>
                    @endif
                </div>
                
                <label for="photo" class="mt-3">Upload New Photo</label>
                <div class="file-upload">
                    <input type="file" id="photo" name="photo" accept="image/*" 
                           onchange="previewImage(event)">
                    <div class="upload-preview" id="imagePreview">
                        <i class="fas fa-cloud-upload-alt"></i>
                        <p>Click to upload new photo</p>
                        <small>Recommended: 400x400px, Max 2MB</small>
                    </div>
                </div>
                @error('photo')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>
        
        <div class="form-footer">
            <div class="form-info">
                <p><i class="fas fa-info-circle"></i> Created: {{ $candidate->created_at->format('M d, Y h:i A') }}</p>
                <p><i class="fas fa-info-circle"></i> Last Updated: {{ $candidate->updated_at->format('M d, Y h:i A') }}</p>
                <p><i class="fas fa-chart-line"></i> Total Votes: {{ $candidate->voteCount() }}</p>
            </div>
            
            <div class="form-actions">
                <a href="{{ route('admin.candidates.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Candidate
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Page container */
.form-container {
    background: linear-gradient(180deg, #0f1724 0%, #071022 100%);
    padding: 24px;
    border-radius: 8px;
    box-shadow: 0 6px 18px rgba(2,6,23,0.6);
    color: #cfd8dc;
}

/* Grid layout */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
    align-items: start;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

/* Form controls */
.form-group { }

.input-with-icon {
    position: relative;
    display: flex;
    align-items: center;
    background: #071426;
    border: 1px solid rgba(255,255,255,0.04);
    padding: 8px 12px;
    border-radius: 8px;
}

.input-with-icon i {
    color: #66bb6a;
    margin-right: 10px;
    font-size: 14px;
    width: 20px;
}

.input-with-icon input[type="text"],
.input-with-icon input[type="email"],
.input-with-icon input[type="tel"] {
    background: transparent;
    border: none;
    outline: none;
    color: #e6eef1;
    width: 100%;
    font-size: 14px;
}

.form-select {
    width: 100%;
    padding: 10px;
    border-radius: 8px;
    background: #071426;
    border: 1px solid rgba(255,255,255,0.04);
    color: #e6eef1;
}

textarea {
    width: 100%;
    padding: 12px;
    background: #071426;
    border: 1px solid rgba(255,255,255,0.04);
    color: #e6eef1;
    border-radius: 8px;
    resize: vertical;
}

.error-message { color: #ffb4a2; font-size: 13px; }

/* Current photo */
.current-photo {
    margin-bottom: 12px;
    display:flex;
    align-items:center;
    gap:16px;
}
.current-photo img {
    width: 140px;
    height: 140px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid rgba(102,187,106,0.12);
}
.no-photo {
    width: 140px;
    height: 140px;
    background: linear-gradient(135deg, #102027, #071426);
    border-radius: 8px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    color: #90a4ae;
}
.no-photo i { font-size: 36px; margin-bottom: 6px; }

.checkbox-label { color:#90a4ae; }

/* File upload preview */
.file-upload { margin-top: 10px; }
.upload-preview {
    display:flex;
    flex-direction:column;
    align-items:center;
    justify-content:center;
    gap:6px;
    padding:14px;
    border-radius:8px;
    background: linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));
    border: 1px dashed rgba(255,255,255,0.04);
    color:#90a4ae;
    cursor:pointer;
    min-height:100px;
}
.upload-preview.has-image { padding:6px; }
.upload-preview img { max-width:180px; max-height:180px; border-radius:8px; object-fit:cover; }
.upload-preview i { font-size:28px; color:#66bb6a; }

.form-footer { display:flex; justify-content:space-between; gap:16px; align-items:center; margin-top:26px; }
.form-info p { color:#90a4ae; margin:4px 0; }
.form-info i { color:#66bb6a; }
.form-actions .btn { min-width:160px; }

/* Button variants to match admin theme */
.form-actions .btn,
.input-actions .btn {
    padding: 10px 16px;
    border-radius: 10px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
}

.btn-sm { padding: 6px 10px; font-size: 13px; border-radius: 8px; }

.btn-primary { background: linear-gradient(135deg,#2e7d32,#4caf50); color:#fff; border: none; }
.btn-secondary { background: rgba(255,255,255,0.03); color:#cfd8dc; border:1px solid rgba(255,255,255,0.04); }
.btn-info { background: linear-gradient(135deg,#1976d2,#42a5f5); color:#fff; border:none; }
.btn-warning { background: linear-gradient(135deg,#ff8f00,#ffb74d); color:#111; border:none; }
.btn-success { background: linear-gradient(135deg,#43a047,#66bb6a); color:#fff; border:none; }

.form-actions .btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(0,0,0,0.4); }
.form-actions .btn i { font-size: 14px; }

@media (max-width: 900px) {
    .form-grid { grid-template-columns: 1fr; }
    .form-footer { flex-direction:column; align-items:stretch; }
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
        preview.innerHTML = `<i class="fas fa-cloud-upload-alt"></i><p>Click to upload new photo</p><small>Recommended: 400x400px, Max 2MB</small>`;
        preview.classList.remove('has-image');
    }
}

// Make the preview clickable to open file selector
document.addEventListener('DOMContentLoaded', function() {
    const preview = document.getElementById('imagePreview');
    const fileInput = document.getElementById('photo');
    if (preview && fileInput) {
        preview.addEventListener('click', function() { fileInput.click(); });
    }
});
</script>
@endsection