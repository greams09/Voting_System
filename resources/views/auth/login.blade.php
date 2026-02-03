<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting System Admin Login</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            /* Black & Green Palette */
            --primary-color: #00e676; /* Neon Green */
            --primary-hover: #00c853;
            --bg-gradient-start: #000000; /* Pure Black */
            --bg-gradient-end: #121212;   /* Dark Charcoal */
            
            --surface-color: #1a1a1a;    /* Card Background */
            --input-bg: #262626;         /* Input Background */
            --border-color: #404040;     /* Borders */
            
            --text-main: #ffffff;
            --text-muted: #a3a3a3;       /* Light Gray */
            --placeholder-color: #525252;
            
            --error-color: #ff5252;
            --success-color: #00e676;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: radial-gradient(circle at top right, #1a1a1a, #000000);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: var(--text-main);
        }

        /* Background Green Glow Effects */
        .bg-shape {
            position: absolute;
            border-radius: 50%;
            filter: blur(100px);
            z-index: 0;
            opacity: 0.15;
        }
        .shape-1 {
            width: 400px;
            height: 400px;
            background: var(--primary-color);
            top: -100px;
            left: -100px;
        }
        .shape-2 {
            width: 300px;
            height: 300px;
            background: var(--primary-color);
            bottom: -50px;
            right: -50px;
        }

        /* Login Card */
        .login-card {
            background: var(--surface-color);
            border: 1px solid var(--border-color);
            width: 100%;
            max-width: 420px;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.8), 0 0 20px rgba(0, 230, 118, 0.1);
            position: relative;
            z-index: 1;
            animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        /* Header */
        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-header i {
            font-size: 48px;
            color: var(--primary-color);
            margin-bottom: 16px;
            text-shadow: 0 0 15px rgba(0, 230, 118, 0.4);
        }

        .brand-logo {
            display: block;
            margin: 0 auto 12px auto;
            width: 96px;
            height: 96px;
            object-fit: cover;
            border-radius: 50%; /* make circular */
            background: rgba(255,255,255,0.02);
            padding: 6px;
            transform-origin: center;
            /* subtle bounce to look "live" */
            animation: brand-bounce 2.4s ease-in-out infinite;
            box-shadow: 0 6px 18px rgba(0,0,0,0.4);
        }

        @keyframes brand-bounce {
            0%, 100% { transform: translateY(0); }
            30% { transform: translateY(-6px); }
            60% { transform: translateY(-3px); }
        }

        .login-header h2 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .login-header p {
            color: var(--text-muted);
            font-size: 14px;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 24px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
            color: var(--text-muted);
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i.icon-left {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 16px;
            transition: color 0.3s ease;
        }

        .form-input {
            width: 100%;
            padding: 14px 16px 14px 42px; /* Left padding for icon */
            font-family: inherit;
            font-size: 15px;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            background-color: var(--input-bg);
            color: var(--text-main);
            transition: all 0.3s ease;
            outline: none;
        }

        /* Focus State - Green Glow */
        .form-input:focus {
            border-color: var(--primary-color);
            background-color: #000;
            box-shadow: 0 0 0 2px rgba(0, 230, 118, 0.2);
        }

        .form-input:focus + .icon-left {
            color: var(--primary-color);
        }

        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--text-muted);
            font-size: 14px;
            transition: color 0.2s;
        }
        
        .toggle-password:hover {
            color: var(--primary-color);
        }

        /* Validation Error Styling */
        .error-message {
            color: var(--error-color);
            font-size: 12px;
            margin-top: 6px;
            display: none; /* Hidden by default */
            align-items: center;
            gap: 6px;
        }

        .form-input.error {
            border-color: var(--error-color);
            background-color: rgba(255, 82, 82, 0.05);
        }

        .form-input.error + .icon-left {
            color: var(--error-color);
        }

        /* Options Row */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            color: var(--text-muted);
        }

        .checkbox-group input {
            accent-color: var(--primary-color);
            width: 16px;
            height: 16px;
        }

        .forgot-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.2s;
        }

        .forgot-link:hover {
            opacity: 0.8;
            text-decoration: underline;
        }

        /* Submit Button */
        .submit-btn {
            width: 100%;
            padding: 14px;
            background-color: var(--primary-color);
            color: #000; /* Black text on Green button */
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 4px 15px rgba(0, 131, 68, 0);
        }

        .submit-btn:hover {
            background-color: var(--primary-hover);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(0, 230, 118, 0.4);
        }

        .submit-btn:active {
            transform: translateY(1px);
        }

        .submit-btn:disabled {
            background-color: #404040;
            color: #888;
            cursor: not-allowed;
            box-shadow: none;
            transform: none;
        }

        /* Spinner for Loading */
        .spinner {
            width: 18px;
            height: 18px;
            border: 2px solid rgba(0,0,0,0.1);
            border-radius: 50%;
            border-top-color: #000;
            animation: spin 0.8s linear infinite;
            display: none;
        }

        /* Toast Notifications */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 100;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .toast {
            background: #1f1f1f;
            color: #fff;
            border: 1px solid var(--border-color);
            padding: 16px 20px;
            border-radius: 8px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 500;
            min-width: 300px;
            border-left: 4px solid var(--primary-color);
            animation: slideInRight 0.3s ease-out;
        }

        .toast.success { border-left-color: var(--success-color); }
        .toast.error { border-left-color: var(--error-color); }
        
        .toast i { font-size: 18px; }
        .toast.success i { color: var(--success-color); }
        .toast.error i { color: var(--error-color); }

        /* Animations */
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }

        @keyframes fadeOut {
            to { opacity: 0; transform: translateX(50px); }
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .shake-anim {
            animation: shake 0.3s ease-in-out;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .login-card {
                padding: 24px;
            }
        }
    </style>
</head>
<body>

    <!-- Decorative Background Glows -->
    <div class="bg-shape shape-1"></div>
    <div class="bg-shape shape-2"></div>

    <div class="toast-container" id="toastContainer"></div>

    <div class="login-card" id="loginCard">
        <div class="login-header">
            <!-- Optional logo: if file exists in public/images/coop-logo.png it will be used -->
            @if (file_exists(public_path('images\coop.png')))
                <img src="{{ asset('images\coop.png') }}" alt="Logo" class="brand-logo">
            @else
                <!-- Voting Icon -->
                <i class="fa-solid fa-check-to-slot"></i>
            @endif
            <h2>Voting System Login</h2>
            <p>Admin Terminal Access</p>
        </div>

        <form id="loginForm" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <div class="input-wrapper">
                    <input type="email" id="email" name="email" class="form-input {{ $errors->has('email') ? 'error' : '' }}" placeholder="admin@voting.com" required autocomplete="email" value="{{ old('email') }}">
                    <i class="fa-regular fa-envelope icon-left"></i>
                </div>
                <div class="error-message" id="emailError">
                    <i class="fa-solid fa-circle-exclamation"></i> Please enter a valid email.
                </div>
                @error('email')
                    <div class="error-message" style="display:flex;margin-top:6px">
                        <i class="fa-solid fa-circle-exclamation"></i>&nbsp;{{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrapper">
                    <input type="password" id="password" name="password" class="form-input {{ $errors->has('password') ? 'error' : '' }}" placeholder="••••••••" required autocomplete="current-password">
                    <i class="fa-solid fa-lock icon-left"></i>
                    <i class="fa-regular fa-eye toggle-password" id="togglePassword"></i>
                </div>
                <div class="error-message" id="passwordError">
                    <i class="fa-solid fa-circle-exclamation"></i> Password cannot be empty.
                </div>
                @error('password')
                    <div class="error-message" style="display:flex;margin-top:6px">
                        <i class="fa-solid fa-circle-exclamation"></i>&nbsp;{{ $message }}
                    </div>
                @enderror
            </div>

            <div class="form-options">
                <label class="checkbox-group">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Remember me</span>
                </label>
                <a href="#" class="forgot-link">Forgot Password?</a>
            </div>

            <button type="submit" class="submit-btn" id="submitBtn">
                <span class="btn-text">LOGIN</span>
                <div class="spinner"></div>
            </button>

        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const loginForm = document.getElementById('loginForm');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const togglePasswordBtn = document.getElementById('togglePassword');
            const submitBtn = document.getElementById('submitBtn');
            const btnText = submitBtn.querySelector('.btn-text');
            const spinner = submitBtn.querySelector('.spinner');
            const loginCard = document.getElementById('loginCard');

            // --- 1. Password Visibility Toggle ---
            togglePasswordBtn.addEventListener('click', () => {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle Icon
                if (type === 'text') {
                    togglePasswordBtn.classList.remove('fa-eye');
                    togglePasswordBtn.classList.add('fa-eye-slash');
                    togglePasswordBtn.style.color = 'var(--primary-color)';
                } else {
                    togglePasswordBtn.classList.remove('fa-eye-slash');
                    togglePasswordBtn.classList.add('fa-eye');
                    togglePasswordBtn.style.color = '';
                }
            });

            // --- 2. Client-side Validation Helper ---
            function validateEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }

            function showError(input, errorElementId, show) {
                const errorEl = document.getElementById(errorElementId);
                if (show) {
                    input.classList.add('error');
                    errorEl.style.display = 'flex';
                } else {
                    input.classList.remove('error');
                    errorEl.style.display = 'none';
                }
            }

            // Clear errors on input
            emailInput.addEventListener('input', () => showError(emailInput, 'emailError', false));
            passwordInput.addEventListener('input', () => showError(passwordInput, 'passwordError', false));

            // --- 3. Form Submission Logic ---
            loginForm.addEventListener('submit', (e) => {
                // Client-side validation allowed; if server-side errors exist the page will reload with errors
                let isValid = true;

                // Validate Email
                if (!validateEmail(emailInput.value)) {
                    showError(emailInput, 'emailError', true);
                    isValid = false;
                }

                // Validate Password
                if (passwordInput.value.trim() === '') {
                    showError(passwordInput, 'passwordError', true);
                    isValid = false;
                }

                if (!isValid) {
                    // Shake animation for visual feedback
                    loginCard.classList.remove('shake-anim');
                    void loginCard.offsetWidth; // Trigger reflow
                    loginCard.classList.add('shake-anim');
                    e.preventDefault();
                    return;
                }

                // Let the form submit normally to Laravel for authentication
                // Optionally show loading state
                startLoading();
            });

            // --- 4. Loading State Management ---
            function startLoading() {
                submitBtn.disabled = true;
                btnText.style.display = 'none';
                spinner.style.display = 'block';
            }

            function stopLoading() {
                submitBtn.disabled = false;
                btnText.style.display = 'block';
                spinner.style.display = 'none';
            }

            // If server responded with errors we stop loading
            @if($errors->any())
                stopLoading();
            @endif

            // --- 5. Toast Notification System ---
            function showToast(message, type = 'success') {
                const container = document.getElementById('toastContainer');
                const toast = document.createElement('div');
                toast.className = `toast ${type}`;
                
                const iconClass = type === 'success' ? 'fa-circle-check' : 'fa-circle-xmark';
                
                toast.innerHTML = `
                    <i class="fa-solid ${iconClass}"></i>
                    <span>${message}</span>
                `;

                container.appendChild(toast);

                // Remove toast after 3 seconds
                setTimeout(() => {
                    toast.style.animation = 'fadeOut 0.3s forwards';
                    toast.addEventListener('animationend', () => {
                        toast.remove();
                    });
                }, 3000);
            }
        });
    </script>
</body>
</html>
