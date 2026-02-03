@extends('layouts.admin')

@section('page-title', 'Add New Voter')

@section('content')
<div class="dashboard-header">
    <h1><i class="fas fa-user-plus"></i> Add New Voter</h1>
    <p>Register a new voter in the system</p>
</div>

<div class="form-container">
    <form method="POST" action="{{ route('admin.voters.store') }}">
        @csrf
        
        <div class="form-grid">
            <div class="form-group">
                <label for="voter_id">Voter ID *</label>
                <div class="input-with-icon">
                    <i class="fas fa-id-card"></i>
                    <input type="text" id="voter_id" name="voter_id" value="{{ old('voter_id') }}" 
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
                    <input type="text" id="fullname" name="fullname" value="{{ old('fullname') }}" 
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
                <label for="course">Course/Program</label>
                <div class="input-with-icon">
                    <i class="fas fa-graduation-cap"></i>
                    <input type="text" id="course" name="course" value="{{ old('course') }}" 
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
                <label for="status">Status *</label>
                <select id="status" name="status" class="form-select" required>
                    <option value="">Select Status</option>
                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
                @error('status')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="barcode">Barcode (Optional)</label>
                <div class="input-with-icon">
                    <i class="fas fa-barcode"></i>
                    <input type="text" id="barcode" name="barcode" value="{{ old('barcode') }}" 
                           placeholder="Auto-generated if left empty">
                </div>
                @error('barcode')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>
        
        <div class="form-actions">
            <a href="{{ route('admin.voters.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Save Voter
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

.form-group label {
    display: block;
    margin-bottom: 10px;
    color: #b0bec5;
    font-weight: 500;
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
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

.input-with-icon input {
    width: 100%;
    padding: 14px 20px 14px 45px;
    background: rgba(30, 35, 40, 0.8);
    border: 1px solid rgba(76, 175, 80, 0.1);
    border-radius: 10px;
    color: #e0e0e0;
    font-size: 15px;
    transition: all 0.3s ease;
}

.input-with-icon input:focus {
    outline: none;
    border-color: #4caf50;
    box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
    background: rgba(35, 40, 45, 0.9);
}

.form-select {
    width: 100%;
    padding: 14px 20px;
    background: rgba(30, 35, 40, 0.8);
    border: 1px solid rgba(76, 175, 80, 0.1);
    border-radius: 10px;
    color: #e0e0e0;
    font-size: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.form-select:focus {
    outline: none;
    border-color: #4caf50;
    box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
    background: rgba(35, 40, 45, 0.9);
}

.error-message {
    color: #f44336;
    font-size: 13px;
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
@endsection