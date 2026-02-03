@extends('layouts.admin')

@section('page-title', 'Edit Voter')

@section('content')
<div class="dashboard-header">
    <h1><i class="fas fa-user-edit"></i> Edit Voter</h1>
    <p>Update voter information</p>
</div>

<div class="form-container">
    <form method="POST" action="{{ route('admin.voters.update', $voter->id) }}">
        @csrf
        @method('PUT')
        
        <div class="form-grid">
            <div class="form-group">
                <label for="voter_id">Voter ID *</label>
                <div class="input-with-icon">
                    <i class="fas fa-id-card"></i>
                    <input type="text" id="voter_id" name="voter_id" 
                           value="{{ old('voter_id', $voter->voter_id) }}" 
                           required placeholder="Enter unique voter ID">
                </div>
                @error('voter_id')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="fullname">Full Name *</label>
                <div class="input-with-icon">
                    <i class="fas fa-user"></i>
                    <input type="text" id="fullname" name="fullname" 
                           value="{{ old('fullname', $voter->fullname) }}" 
                           required placeholder="Enter full name">
                </div>
                @error('fullname')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-with-icon">
                    <i class="fas fa-envelope"></i>
                    <input type="email" id="email" name="email" 
                           value="{{ old('email', $voter->email) }}" 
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
                           value="{{ old('phone', $voter->phone) }}" 
                           placeholder="Enter phone number">
                </div>
                @error('phone')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="course">Course/Program</label>
                <div class="input-with-icon">
                    <i class="fas fa-graduation-cap"></i>
                    <input type="text" id="course" name="course" 
                           value="{{ old('course', $voter->course) }}" 
                           placeholder="Enter course/program">
                </div>
                @error('course')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="year_level">Year Level</label>
                <select id="year_level" name="year_level" class="form-select">
                    <option value="">Select Year Level</option>
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ old('year_level', $voter->year_level) == $i ? 'selected' : '' }}>
                            Year {{ $i }}
                        </option>
                    @endfor
                </select>
                @error('year_level')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="status">Status *</label>
                <select id="status" name="status" class="form-select" required>
                    <option value="">Select Status</option>
                    <option value="active" {{ old('status', $voter->status) == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="pending" {{ old('status', $voter->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="inactive" {{ old('status', $voter->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label>Barcode</label>
                <div class="readonly-field">
                    <i class="fas fa-barcode"></i>
                    <span>{{ $voter->barcode ?? 'Not generated' }}</span>
                    @if($voter->barcode)
                    <button type="button" class="btn-copy" onclick="copyToClipboard('{{ $voter->barcode }}')">
                        <i class="fas fa-copy"></i>
                    </button>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="form-footer">
            <div class="form-info">
                <p><i class="fas fa-info-circle"></i> Created: {{ $voter->created_at->format('M d, Y h:i A') }}</p>
                <p><i class="fas fa-info-circle"></i> Last Updated: {{ $voter->updated_at->format('M d, Y h:i A') }}</p>
            </div>
            
            <div class="form-actions">
                <a href="{{ route('admin.voters.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Voter
                </button>
            </div>
        </div>
    </form>
</div>

<style>
/* Shared form styles to match admin theme */
.form-container {
    background: transparent;
    padding: 8px 16px 24px;
}

.form-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 18px;
    align-items: start;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    color: #cfd8dc;
    font-weight: 600;
    margin-bottom: 6px;
}

.input-with-icon { position: relative; }
.input-with-icon i {
    position: absolute;
    left: 10px;
    top: 50%;
    transform: translateY(-50%);
    color: rgba(180,255,200,0.85);
    font-size: 14px;
}

input[type="text"], input[type="email"], select.form-select {
    width: 100%;
    padding: 10px 12px 10px 38px;
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.03);
    color: #e0f2f1;
    border-radius: 8px;
    outline: none;
}

input:focus, select.form-select:focus { box-shadow: 0 0 0 3px rgba(76,175,80,0.06); border-color: rgba(76,175,80,0.18); }

.readonly-field {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 14px 18px;
    background: rgba(20,24,26,0.5);
    border: 1px solid rgba(76,175,80,0.08);
    border-radius: 10px;
    color: #81c784;
    font-family: monospace;
    font-size: 15px;
}
.readonly-field i { color: #4caf50; }

.btn-copy {
    margin-left: auto;
    background: rgba(76,175,80,0.08);
    border: 1px solid rgba(76,175,80,0.12);
    color: #4caf50;
    width: 36px; height: 36px; border-radius: 8px;
    display:flex; align-items:center; justify-content:center; cursor:pointer;
}

.form-footer {
    display:flex; justify-content:space-between; align-items:center; gap:12px;
    padding-top:20px; border-top:1px solid rgba(76,175,80,0.06); margin-top:20px;
}
.form-info p { color:#9aaeb0; margin:4px 0; display:flex; align-items:center; gap:8px; }
.form-info i { color:#4caf50; }

.btn { padding:10px 14px; border-radius:8px; font-weight:600; }
.btn-primary { background: linear-gradient(180deg,#4caf50,#2e7d32); color:#fff; border:none; }
.btn-secondary { background:transparent; color:#cfd8dc; border:1px solid rgba(255,255,255,0.03); }

@media (max-width: 992px) { .form-grid { grid-template-columns: repeat(2,1fr); } }
@media (max-width: 640px) { .form-grid { grid-template-columns: 1fr; } .form-actions .btn{ width:100%; } }
</style>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Barcode copied to clipboard!');
    }, function(err) {
        console.error('Could not copy text: ', err);
    });
}
</script>
@endsection