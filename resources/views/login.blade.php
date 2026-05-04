<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Login | EduSync — Student Management System</title>
    <!-- Google Fonts + Font Awesome 6 -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: radial-gradient(circle at 15% 30%, #0b1120, #070b14);
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
            padding: 1.5rem;
        }

        /* ----- animated organic blobs (same as splash but softer) ----- */
        .bg-blob {
            position: absolute;
            width: 55vw;
            height: 55vw;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.2), rgba(139, 92, 246, 0.05));
            border-radius: 62% 38% 72% 28% / 44% 52% 48% 56%;
            filter: blur(80px);
            z-index: 0;
            animation: floatBlob 25s infinite alternate ease-in-out;
        }

        .bg-blob-2 {
            width: 45vw;
            height: 45vw;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.15), rgba(2, 132, 199, 0.03));
            bottom: -10%;
            right: -15%;
            top: auto;
            left: auto;
            animation: floatBlob2 30s infinite alternate;
            border-radius: 74% 26% 67% 33% / 38% 61% 39% 62%;
        }

        .bg-blob-3 {
            width: 40vw;
            height: 40vw;
            background: rgba(168, 85, 247, 0.08);
            top: 55%;
            left: -12%;
            filter: blur(100px);
            animation: floatBlob3 20s infinite alternate;
            border-radius: 55% 45% 68% 32% / 47% 58% 42% 53%;
        }

        @keyframes floatBlob {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); }
            100% { transform: translate(5%, 4%) rotate(8deg) scale(1.15); }
        }
        @keyframes floatBlob2 {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); }
            100% { transform: translate(-6%, -5%) rotate(-10deg) scale(1.2); }
        }
        @keyframes floatBlob3 {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(4%, -8%) rotate(12deg) scale(1.1); }
        }

        /* subtle grid texture */
        .grid-pattern {
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.015) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.015) 1px, transparent 1px);
            background-size: 44px 44px;
            pointer-events: none;
            z-index: 1;
        }

        /* ----- main glass card ----- */
        .login-card {
            position: relative;
            z-index: 20;
            background: rgba(12, 20, 35, 0.65);
            backdrop-filter: blur(16px) saturate(180%);
            -webkit-backdrop-filter: blur(16px);
            border-radius: 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 30px 50px rgba(0, 0, 0, 0.5), 0 0 0 0.5px rgba(255, 255, 255, 0.08) inset;
            width: 100%;
            max-width: 480px;
            padding: 2.2rem 2rem 2.4rem;
            transition: transform 0.25s ease, box-shadow 0.3s;
            animation: fadeScaleUp 0.7s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }

        .login-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 38px 60px rgba(0, 0, 0, 0.55), 0 0 0 1px rgba(255, 255, 255, 0.15) inset;
        }

        @keyframes fadeScaleUp {
            0% { opacity: 0; transform: scale(0.96) translateY(20px); filter: blur(3px);}
            100% { opacity: 1; transform: scale(1) translateY(0); filter: blur(0);}
        }

        /* header area */
        .logo-icon {
            text-align: center;
            margin-bottom: 0.5rem;
        }
        .logo-icon i {
            font-size: 3.4rem;
            background: linear-gradient(125deg, #C084FC, #60A5FA);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            filter: drop-shadow(0 6px 12px rgba(0, 0, 0, 0.3));
        }
        .login-title {
            font-size: 2rem;
            font-weight: 700;
            text-align: center;
            background: linear-gradient(135deg, #F1F5F9, #CBD5E1);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
            margin-top: 0.2rem;
        }
        .welcome-text {
            text-align: center;
            color: #94A3B8;
            font-size: 0.85rem;
            margin-top: 0.4rem;
            margin-bottom: 1.8rem;
            font-weight: 400;
        }

        /* form group styling */
        .input-group {
            margin-bottom: 1.4rem;
            position: relative;
        }
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            font-size: 1rem;
            transition: color 0.2s;
            pointer-events: none;
            z-index: 2;
        }
        .input-field {
            width: 100%;
            background: rgba(25, 35, 55, 0.7);
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 1.2rem;
            padding: 0.85rem 1rem 0.85rem 2.8rem;
            font-size: 0.95rem;
            font-weight: 500;
            color: #EFF3F8;
            font-family: 'Inter', sans-serif;
            transition: all 0.25s;
            outline: none;
            letter-spacing: 0.2px;
        }
        .input-field:focus {
            border-color: #8B5CF6;
            background: rgba(20, 30, 52, 0.85);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.25);
        }
        .input-field:focus + .input-icon {
            color: #A78BFA;
        }
        .input-field::placeholder {
            color: rgba(148, 163, 184, 0.65);
            font-weight: 400;
            font-size: 0.85rem;
        }

        /* password toggle button */
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #94A3B8;
            cursor: pointer;
            font-size: 1rem;
            transition: color 0.2s;
            z-index: 2;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .password-toggle:hover {
            color: #C4B5FD;
        }

        /* row for remember & forgot */
        .flex-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 1rem 0 1.6rem;
            font-size: 0.85rem;
        }
        .checkbox-wrapper {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #CBD5E1;
        }
        .checkbox-wrapper input {
            accent-color: #8B5CF6;
            width: 1rem;
            height: 1rem;
            margin: 0;
            cursor: pointer;
        }
        .forgot-link {
            color: #A78BFA;
            text-decoration: none;
            font-weight: 500;
            transition: 0.2s;
            border-bottom: 1px dotted transparent;
        }
        .forgot-link:hover {
            color: #DDD6FE;
            border-bottom-color: #A78BFA;
        }

        /* login button */
        .login-btn {
            width: 100%;
            background: linear-gradient(95deg, #7C3AED, #3B82F6);
            border: none;
            border-radius: 2rem;
            padding: 0.85rem 0;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.3);
            margin-bottom: 1.2rem;
        }
        .login-btn i {
            transition: transform 0.2s;
        }
        .login-btn:hover {
            background: linear-gradient(95deg, #8B5CF6, #2563EB);
            transform: scale(1.01);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4);
        }
        .login-btn:hover i {
            transform: translateX(4px);
        }
        .login-btn:active {
            transform: scale(0.98);
        }

        /* signup link */
        .signup-section {
            text-align: center;
            margin-top: 0.5rem;
            font-size: 0.9rem;
            color: #94A3B8;
        }
        .signup-link {
            color: #C084FC;
            font-weight: 600;
            text-decoration: none;
            transition: 0.2s;
            margin-left: 0.3rem;
        }
        .signup-link:hover {
            color: #E9D5FF;
            text-decoration: underline;
        }

        /* error message styling */
        .error-alert {
            background: rgba(220, 38, 38, 0.18);
            backdrop-filter: blur(4px);
            border-left: 3px solid #EF4444;
            border-radius: 1rem;
            padding: 0.7rem 1rem;
            margin-bottom: 1.3rem;
            font-size: 0.8rem;
            color: #FECACA;
            display: flex;
            gap: 0.6rem;
            align-items: center;
        }
        .field-error {
            font-size: 0.7rem;
            color: #F87171;
            margin-top: 0.25rem;
            margin-left: 0.75rem;
        }
        hr {
            margin: 1rem 0;
            border-color: rgba(255,255,255,0.08);
        }
        /* responsive */
        @media (max-width: 520px) {
            .login-card {
                padding: 1.8rem 1.5rem;
            }
            .login-title {
                font-size: 1.7rem;
            }
        }
    </style>
</head>
<body>

    <!-- animated background blobs (consistent with splash) -->
    <div class="bg-blob" style="top: -8%; left: -5%;"></div>
    <div class="bg-blob bg-blob-2"></div>
    <div class="bg-blob bg-blob-3"></div>
    <div class="grid-pattern"></div>

    <!-- main login card -->
    <div class="login-card">
        <div class="logo-icon">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <div class="login-title">Welcome back</div>
        <div class="welcome-text">Sign in to manage students, grades & insights</div>

        <!-- Laravel session / validation error display (elegant) -->
        @if ($errors->any())
            <div class="error-alert">
                <i class="fas fa-exclamation-triangle" style="font-size: 0.9rem;"></i>
                <span>
                    @foreach ($errors->all() as $error)
                        {{ $error }}<br>
                    @endforeach
                </span>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email field -->
            <div class="input-group">
                <i class="fas fa-envelope input-icon"></i>
                <input type="email" name="email" id="email" class="input-field" placeholder="Email address" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Password field with show/hide toggle -->
            <div class="input-group">
                <i class="fas fa-lock input-icon"></i>
                <input type="password" name="password" id="password" class="input-field" placeholder="Password" required>
                <button type="button" class="password-toggle" id="togglePasswordBtn" aria-label="Toggle password visibility">
                    <i class="far fa-eye-slash" id="toggleIcon"></i>
                </button>
                @error('password')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <!-- Remember me & Forgot password row -->
            <div class="flex-row">
                <label class="checkbox-wrapper">
                    <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <span>Remember me</span>
                </label>
                <a href="#" class="forgot-link">Forgot password?</a>
            </div>

            <!-- Login button -->
            <button type="submit" class="login-btn">
                <span>Sign in</span>
                <i class="fas fa-arrow-right-to-bracket"></i>
            </button>

            <div class="signup-section">
                Don't have an account?
                <a href="{{ route('signup') }}" class="signup-link">Create account <i class="fas fa-user-plus" style="font-size: 0.7rem;"></i></a>
            </div>

            <!-- optional extra subtle decoration -->
            <div style="text-align: center; margin-top: 1.5rem; font-size: 0.65rem; opacity: 0.5;">
                <i class="fas fa-shield-alt"></i> Secure encrypted access
            </div>
        </form>
    </div>

    <script>
        // elegant password toggle functionality
        const toggleBtn = document.getElementById('togglePasswordBtn');
        const passwordField = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (toggleBtn && passwordField) {
            toggleBtn.addEventListener('click', function() {
                // toggle type
                const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordField.setAttribute('type', type);
                // swap icon
                if (type === 'text') {
                    toggleIcon.classList.remove('fa-eye-slash');
                    toggleIcon.classList.add('fa-eye');
                } else {
                    toggleIcon.classList.remove('fa-eye');
                    toggleIcon.classList.add('fa-eye-slash');
                }
            });
        }

        // optional: floating effect on card load (already animated)
        // also prevents form double-submit on accidental double click (but not needed)
        // small addition: disable login button on submit to avoid double POST? but default behavior is fine in Laravel.
        // we also can add client-side trim, but not necessary. 
        // For elegance, adding focus outline polish
    </script>
</body>
</html>