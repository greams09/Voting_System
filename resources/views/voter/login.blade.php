<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Voter Login | Election Portal</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4caf50;
            --primary-dark: #2e7d32;
            --primary-light: #81c784;
            --primary-transparent: rgba(76, 175, 80, 0.1);
            --secondary: #2196f3;
            --background: #071422;
            --card-bg: rgba(15, 20, 25, 0.95);
            --card-border: rgba(76, 175, 80, 0.15);
            --text-primary: #ffffff;
            --text-secondary: #cfd8dc;
            --text-muted: #78909c;
            --error: #ff5252;
            --success: #4caf50;
            --gradient: linear-gradient(135deg, var(--primary-dark), var(--primary));
            --shadow: 0 10px 30px rgba(2, 6, 23, 0.6);
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--background);
            color: var(--text-secondary);
            font-family: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-image: 
                radial-gradient(circle at 10% 20%, rgba(46, 125, 50, 0.05) 0%, transparent 20%),
                radial-gradient(circle at 90% 80%, rgba(33, 150, 243, 0.05) 0%, transparent 20%),
                linear-gradient(to bottom, rgba(7, 20, 34, 0.97), rgba(10, 25, 41, 0.97));
            padding: 20px;
        }

        /* Main Container */
        .voter-shell {
            max-width: 480px;
            width: 100%;
            animation: fadeIn 0.6s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Brand Header */
        .brand {
            text-align: center;
            margin-bottom: 36px;
        }

        .brand-logo {
            width: 80px;
            height: 80px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 8px 20px rgba(46, 125, 50, 0.3);
        }

        .brand-logo i {
            font-size: 36px;
            color: white;
        }

        .brand h1 {
            color: var(--text-primary);
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .brand-tagline {
            color: var(--text-muted);
            font-size: 15px;
            max-width: 300px;
            margin: 0 auto;
        }

        /* Login Card */
        .login-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            padding: 40px;
            border-radius: 20px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: var(--gradient);
        }

        .login-card h2 {
            color: var(--text-primary);
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .login-card h2 i {
            color: var(--primary-light);
        }

        .login-note {
            color: var(--text-muted);
            font-size: 15px;
            margin-bottom: 28px;
            line-height: 1.6;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 24px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 18px;
            z-index: 2;
        }

        input[type="text"] {
            width: 100%;
            padding: 16px 16px 16px 48px;
            background: rgba(30, 35, 40, 0.9);
            border: 2px solid rgba(255, 255, 255, 0.08);
            color: var(--text-primary);
            border-radius: 12px;
            font-size: 16px;
            transition: var(--transition);
            outline: none;
        }

        input[type="text"]:focus {
            border-color: var(--primary);
            background: rgba(30, 35, 40, 1);
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1);
        }

        input[type="text"]::placeholder {
            color: var(--text-muted);
        }

        /* Error Message */
        .error-message {
            background: rgba(255, 82, 82, 0.1);
            border-left: 4px solid var(--error);
            color: #ffb3b3;
            padding: 14px 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideIn 0.4s ease;
        }

        .error-message i {
            color: var(--error);
            font-size: 18px;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-10px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* Submit Button */
        .btn-submit {
            width: 100%;
            padding: 18px;
            background: var(--gradient);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            box-shadow: 0 6px 20px rgba(46, 125, 50, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(46, 125, 50, 0.4);
            background: linear-gradient(135deg, var(--primary), var(--primary-light));
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        .btn-submit i {
            font-size: 18px;
        }

        /* Footer Links */
        .login-footer {
            margin-top: 28px;
            padding-top: 24px;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            text-align: center;
        }

        .help-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 16px;
        }

        .help-link {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .help-link:hover {
            color: var(--primary-light);
        }

        /* Security Note */
        .security-note {
            background: rgba(76, 175, 80, 0.08);
            border: 1px solid rgba(76, 175, 80, 0.15);
            border-radius: 10px;
            padding: 16px;
            margin-top: 24px;
            display: flex;
            gap: 12px;
        }

        .security-note i {
            color: var(--primary);
            font-size: 18px;
            margin-top: 2px;
        }

        .security-note p {
            font-size: 14px;
            color: var(--text-muted);
            line-height: 1.5;
        }

        /* Loader Animation */
        .loader {
            display: none;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.2);
            border-top: 3px solid white;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            .voter-shell {
                max-width: 100%;
            }
            
            .login-card {
                padding: 30px 24px;
            }
            
            .brand-logo {
                width: 70px;
                height: 70px;
            }
            
            .brand-logo i {
                font-size: 30px;
            }
            
            .brand h1 {
                font-size: 24px;
            }
            
            .help-links {
                flex-direction: column;
                gap: 12px;
            }
        }

        /* Decorative Elements */
        .decoration {
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(76, 175, 80, 0.05) 0%, transparent 70%);
            z-index: -1;
        }

        .decoration-1 {
            top: -100px;
            right: -100px;
        }

        .decoration-2 {
            bottom: -100px;
            left: -100px;
            background: radial-gradient(circle, rgba(33, 150, 243, 0.05) 0%, transparent 70%);
        }
    </style>
</head>
<body>
    <!-- Decorative Background Elements -->
    <div class="decoration decoration-1"></div>
    <div class="decoration decoration-2"></div>

    <div class="voter-shell">
        <!-- Brand Header -->
        <div class="brand">
            <div class="brand-logo">
                <i class="fas fa-vote-yea"></i>
            </div>
            <h1>Election Voting System</h1>
            <p class="brand-tagline">Secure digital voting for democratic elections</p>
        </div>

        <!-- Login Card -->
        <div class="login-card">
            <h2><i class="fas fa-sign-in-alt"></i> Voter Login</h2>
            <p class="login-note">Enter your registered full name as it appears on the voter roll to access the voting portal.</p>

            <!-- Error Messages -->
            @if($errors->any())
                <div class="error-message">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <!-- Login Form -->
            <form method="POST" action="{{ url()->current() }}" id="loginForm">
                @csrf

                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fas fa-user input-icon"></i>
                        <input 
                            type="text" 
                            name="fullname" 
                            placeholder="Enter your full name" 
                            autocomplete="name"
                            required
                            autofocus
                            id="fullnameInput"
                        >
                    </div>
                </div>

                <!-- Security Note -->
                <div class="security-note">
                    <i class="fas fa-shield-alt"></i>
                    <p>
                        <strong>Secure Login:</strong> Your identity will be verified against the registered voter database. 
                        All votes are confidential and encrypted.
                    </p>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-submit" id="submitBtn">
                    <span id="btnText">Login to Vote</span>
                    <div class="loader" id="loader"></div>
                    <i class="fas fa-arrow-right" id="btnIcon"></i>
                </button>
            </form>

            <!-- Footer Links -->
            <div class="login-footer">
                <p style="color: var(--text-muted); font-size: 14px;">
                    <i class="fas fa-info-circle"></i> Need assistance? Contact election officials
                </p>
                <div class="help-links">
                    <a href="#" class="help-link">
                        <i class="fas fa-question-circle"></i> Voting Instructions
                    </a>
                    <a href="#" class="help-link">
                        <i class="fas fa-user-check"></i> Check Registration
                    </a>
                    <a href="#" class="help-link">
                        <i class="fas fa-clock"></i> Voting Hours
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const btnIcon = document.getElementById('btnIcon');
            const loader = document.getElementById('loader');
            const fullnameInput = document.getElementById('fullnameInput');
            
            // Auto-capitalize first letter of each word
            fullnameInput.addEventListener('input', function(e) {
                // Save cursor position
                const start = this.selectionStart;
                const end = this.selectionEnd;
                
                // Capitalize each word
                this.value = this.value.replace(/\b\w/g, function(char) {
                    return char.toUpperCase();
                });
                
                // Restore cursor position
                this.setSelectionRange(start, end);
            });
            
            // Form submission with loading state
            form.addEventListener('submit', function(e) {
                // Simple validation
                if (!fullnameInput.value.trim()) {
                    e.preventDefault();
                    fullnameInput.focus();
                    fullnameInput.style.borderColor = 'var(--error)';
                    return;
                }
                
                // Show loading state
                btnText.textContent = 'Verifying...';
                btnIcon.style.display = 'none';
                loader.style.display = 'block';
                submitBtn.disabled = true;
                
                // Simulate network delay for better UX
                setTimeout(() => {
                    // If form hasn't submitted yet (for demo purposes)
                    if (form) {
                        submitBtn.style.opacity = '0.8';
                    }
                }, 500);
            });
            
            // Input validation on blur
            fullnameInput.addEventListener('blur', function() {
                if (this.value.trim() && this.value.trim().split(' ').length < 2) {
                    // Show warning but don't prevent submission
                    this.style.borderColor = 'var(--warning)';
                } else {
                    this.style.borderColor = '';
                }
            });
            
            // Focus effect
            fullnameInput.addEventListener('focus', function() {
                this.style.borderColor = 'var(--primary)';
            });
            
            // Reset form state on page load if there are errors
            @if($errors->any())
                fullnameInput.focus();
                fullnameInput.style.borderColor = 'var(--error)';
            @endif
        });
    </script>
</body>
</html>