<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cast Your Vote</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4caf50;
            --primary-dark: #2e7d32;
            --primary-light: #80e27e;
            --primary-transparent: rgba(76, 175, 80, 0.1);
            --secondary: #2196f3;
            --background: #071422;
            --card-bg: rgba(15, 20, 25, 0.95);
            --card-border: rgba(76, 175, 80, 0.15);
            --text-primary: #ffffff;
            --text-secondary: #cfd8dc;
            --text-muted: #78909c;
            --success: #4caf50;
            --warning: #ff9800;
            --shadow: 0 10px 30px rgba(2, 6, 23, 0.6);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, Arial, sans-serif;
            background: var(--background);
            color: var(--text-secondary);
            line-height: 1.6;
            min-height: 100vh;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(46, 125, 50, 0.03) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(33, 150, 243, 0.03) 0%, transparent 20%);
        }

        .container {
            max-width: 1000px;
            margin: 40px auto;
            padding: 20px;
        }

        /* Header Card */
        .header-card {
            background: var(--card-bg);
            padding: 24px;
            border-radius: 16px;
            border: 1px solid var(--card-border);
            box-shadow: var(--shadow);
            margin-bottom: 24px;
            position: relative;
            overflow: hidden;
        }

        .header-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
        }

        .header-card h2 {
            margin-top: 0;
            color: var(--text-primary);
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-card h2 i {
            color: var(--primary);
        }

        .note {
            color: var(--text-muted);
            font-size: 15px;
            line-height: 1.5;
        }

        /* Success Message */
        .success-card {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            border-left: 4px solid var(--success);
            color: #c8e6c9;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.5s ease;
        }

        .success-card i {
            font-size: 22px;
            color: var(--success);
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Voter Info */
        .voter-info {
            background: var(--card-bg);
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 28px;
            border: 1px solid var(--card-border);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .voter-info i {
            color: var(--primary);
            font-size: 22px;
            background: var(--primary-transparent);
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .voter-info strong {
            color: var(--text-primary);
            font-size: 18px;
        }

        /* Position Card */
        .position-card {
            background: var(--card-bg);
            padding: 24px;
            border-radius: 16px;
            border: 1px solid var(--card-border);
            box-shadow: var(--shadow);
            margin-bottom: 28px;
            transition: var(--transition);
        }

        .position-card:hover {
            border-color: rgba(76, 175, 80, 0.25);
            transform: translateY(-2px);
        }

        .position-card h3 {
            color: var(--text-primary);
            margin-bottom: 20px;
            font-size: 22px;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .position-card h3 i {
            color: var(--primary-light);
        }

        /* Candidate Item */
        .candidate-item {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 18px;
            border-radius: 12px;
            margin-bottom: 12px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid transparent;
            transition: var(--transition);
            cursor: pointer;
        }

        .candidate-item:hover {
            background: rgba(76, 175, 80, 0.05);
            border-color: rgba(76, 175, 80, 0.1);
        }

        .candidate-item.selected {
            background: var(--primary-transparent);
            border-color: var(--primary);
        }

        .candidate-photo {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.1);
        }

        .candidate-info {
            flex: 1;
        }

        .candidate-name {
            color: var(--text-primary);
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 6px;
        }

        .candidate-slogan {
            color: var(--text-muted);
            font-size: 14px;
            line-height: 1.5;
            font-style: italic;
        }

        /* Candidate platform list (short bullet points) */
        .candidate-platform {
            margin-top: 8px;
            color: var(--text-muted);
            font-size: 13px;
            list-style: disc inside;
            padding-left: 6px;
        }
        .candidate-platform li {
            margin: 4px 0;
        }

        /* Custom Radio Button */
        .radio-container {
            position: relative;
            width: 28px;
            height: 28px;
        }

        .radio-input {
            position: absolute;
            opacity: 0;
            cursor: pointer;
            height: 0;
            width: 0;
        }

        .radio-custom {
            position: absolute;
            top: 0;
            left: 0;
            height: 28px;
            width: 28px;
            background-color: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
        }

        .radio-input:checked ~ .radio-custom {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .radio-input:checked ~ .radio-custom:after {
            content: "";
            position: absolute;
            display: block;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: white;
        }

        /* Submit Button */
        .submit-row {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        .submit-btn {
            padding: 16px 40px;
            background: linear-gradient(135deg, var(--primary-dark), var(--primary));
            color: var(--text-primary);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: var(--transition);
            box-shadow: 0 6px 20px rgba(46, 125, 50, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(46, 125, 50, 0.4);
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        /* No Candidates */
        .empty-state {
            background: var(--card-bg);
            padding: 60px 40px;
            border-radius: 16px;
            text-align: center;
            border: 1px solid var(--card-border);
        }

        .empty-state i {
            font-size: 48px;
            color: var(--text-muted);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            color: var(--text-primary);
            margin-bottom: 12px;
        }

        /* Footer */
        .footer-note {
            text-align: center;
            color: var(--text-muted);
            font-size: 14px;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                padding: 15px;
                margin: 20px auto;
            }
            
            .candidate-item {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .candidate-info {
                width: 100%;
            }
            
            .header-card h2 {
                font-size: 24px;
            }
            
            .position-card h3 {
                font-size: 20px;
            }
            
            .submit-btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Selection Counter */
        .selection-counter {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: var(--card-bg);
            padding: 15px 20px;
            border-radius: 12px;
            border: 1px solid var(--card-border);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            z-index: 10;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .counter-number {
            background: var(--primary);
            color: white;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header-card">
            <h2><i class="fas fa-vote-yea"></i> Cast Your Vote</h2>
            <p class="note">Select one candidate per position. Your vote is confidential and cannot be changed once submitted.</p>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="success-card">
                <i class="fas fa-check-circle"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <!-- Voter Info -->
        <div class="voter-info">
            <i class="fas fa-user-circle"></i>
            <div>
                <strong>Voter:</strong> {{ $voter->fullname }}
            </div>
        </div>

        <!-- Voting Form -->
        <form method="POST" action="{{ route('vote.submit') }}" id="voteForm">
            @csrf

            @if($candidates->isEmpty())
                <!-- Empty State -->
                <div class="empty-state">
                    <i class="fas fa-users-slash"></i>
                    <h3>No Candidates Available</h3>
                    <p>There are currently no candidates available for voting.</p>
                </div>
            @else
                <!-- Positions and Candidates -->
                @foreach($candidates as $position => $group)
                    <div class="position-card">
                        <h3><i class="fas fa-landmark"></i> {{ $position }}</h3>
                        @foreach($group as $candidate)
                            <label class="candidate-item" data-position="{{ $position }}">
                                <img src="{{ $candidate->photo_url }}" alt="{{ $candidate->fullname }}" class="candidate-photo">
                                <div class="candidate-info">
                                    <div class="candidate-name">{{ $candidate->fullname }}</div>
                                    @if($candidate->campaign_slogan)
                                        <div class="candidate-slogan">"{{ $candidate->campaign_slogan }}"</div>
                                    @endif
                                    {{-- Show candidate platform points if available --}}
                                    @if(!empty($candidate->platform) && is_array($candidate->platform))
                                        <ul class="candidate-platform">
                                            @foreach($candidate->platform as $point)
                                                @if(trim($point) !== '')
                                                    <li>{{ $point }}</li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                                <div class="radio-container">
                                    <input 
                                        type="radio" 
                                        name="votes[{{ $position }}]" 
                                        value="{{ $candidate->id }}" 
                                        class="radio-input"
                                        required
                                        data-candidate-name="{{ $candidate->fullname }}"
                                        data-position="{{ $position }}"
                                    >
                                    <span class="radio-custom"></span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endforeach

                <!-- Submit Button -->
                <div class="submit-row">
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> Submit Your Vote
                    </button>
                </div>
            @endif
        </form>

        <!-- Footer Note -->
        <div class="footer-note">
            <p><i class="fas fa-lock"></i> Your vote is secure and encrypted. Voting ends on Election Day at 6:00 PM.</p>
        </div>

        <!-- Selection Counter -->
        <div class="selection-counter" id="selectionCounter">
            <div class="counter-number" id="selectedCount">0</div>
            <span>positions selected</span>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Update selection counter
            function updateSelectionCounter() {
                const selectedRadios = document.querySelectorAll('input[type="radio"]:checked');
                const totalPositions = document.querySelectorAll('.position-card').length;
                
                document.getElementById('selectedCount').textContent = selectedRadios.length;
                
                // Update counter color based on completion
                const counter = document.getElementById('selectionCounter');
                if (selectedRadios.length === totalPositions) {
                    counter.style.borderColor = 'var(--primary)';
                    counter.querySelector('.counter-number').style.background = 'var(--primary)';
                } else {
                    counter.style.borderColor = 'var(--card-border)';
                    counter.querySelector('.counter-number').style.background = 'var(--text-muted)';
                }
            }
            
            // Initialize counter
            updateSelectionCounter();
            
            // Add click handlers to candidate items
            document.querySelectorAll('.candidate-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    // Don't trigger if clicking directly on the radio
                    if (e.target.type !== 'radio') {
                        const radio = this.querySelector('input[type="radio"]');
                        if (radio) {
                            radio.checked = true;
                            
                            // Update visual selection
                            document.querySelectorAll('.candidate-item').forEach(ci => {
                                if (ci.getAttribute('data-position') === this.getAttribute('data-position')) {
                                    ci.classList.remove('selected');
                                }
                            });
                            this.classList.add('selected');
                            
                            updateSelectionCounter();
                        }
                    }
                });
            });
            
            // Update visual selection when radios are clicked directly
            document.querySelectorAll('input[type="radio"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    // Update visual selection for this position
                    const position = this.getAttribute('data-position');
                    document.querySelectorAll(`.candidate-item[data-position="${position}"]`).forEach(item => {
                        item.classList.remove('selected');
                    });
                    
                    if (this.checked) {
                        const parentItem = this.closest('.candidate-item');
                        if (parentItem) {
                            parentItem.classList.add('selected');
                        }
                    }
                    
                    updateSelectionCounter();
                });
            });
            
            // Form submission confirmation (use SweetAlert2 if available)
            const form = document.getElementById('voteForm');
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                const selectedRadios = document.querySelectorAll('input[type="radio"]:checked');
                const totalPositions = document.querySelectorAll('.position-card').length;

                if (selectedRadios.length < totalPositions) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Incomplete vote',
                            text: `Please vote for all ${totalPositions} positions before submitting. You have selected ${selectedRadios.length} of ${totalPositions}.`,
                        });
                    } else {
                        alert(`Please vote for all ${totalPositions} positions before submitting. You have selected ${selectedRadios.length} of ${totalPositions}.`);
                    }
                    return;
                }

                const confirmSubmit = function() { form.submit(); };

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Submit your vote?',
                        text: 'You cannot change your vote after submission.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, submit',
                        cancelButtonText: 'Cancel',
                    }).then(function(result) {
                        if (result.isConfirmed) confirmSubmit();
                    });
                } else {
                    if (confirm('Are you sure you want to submit your vote? You cannot change your vote after submission.')) {
                        confirmSubmit();
                    }
                }
            });
            
            // Initialize visual selection for already checked radios
            document.querySelectorAll('input[type="radio"]:checked').forEach(radio => {
                const parentItem = radio.closest('.candidate-item');
                if (parentItem) {
                    parentItem.classList.add('selected');
                }
            });
        });
    </script>
    <!-- SweetAlert2 for nicer dialogs on voter pages -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>