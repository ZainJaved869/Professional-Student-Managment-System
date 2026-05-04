<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>EduSync | Student Management System</title>
    <!-- Google Fonts & Font Awesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            user-select: none; /* subtle modern feel, no accidental text selection on splash */
        }

        body {
            min-height: 100vh;
            background: radial-gradient(circle at 20% 30%, #0b1120, #0a0f1c);
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            cursor: default;
        }

        /* ---------- animated morphing blobs / liquid shapes background ---------- */
        .shape-blob {
            position: absolute;
            width: 45vw;
            height: 45vw;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.25), rgba(139, 92, 246, 0.1));
            border-radius: 62% 38% 72% 28% / 44% 52% 48% 56%;
            filter: blur(70px);
            z-index: 0;
            animation: floatBlob 22s infinite alternate ease-in-out;
        }

        .shape-blob-2 {
            width: 50vw;
            height: 50vw;
            background: radial-gradient(circle, rgba(6, 182, 212, 0.2), rgba(2, 132, 199, 0.08));
            bottom: -15%;
            right: -15%;
            top: auto;
            left: auto;
            animation: floatBlob2 28s infinite alternate ease-in-out;
            border-radius: 74% 26% 67% 33% / 38% 61% 39% 62%;
        }

        .shape-blob-3 {
            width: 40vw;
            height: 40vw;
            background: rgba(168, 85, 247, 0.12);
            top: 60%;
            left: -10%;
            filter: blur(90px);
            animation: floatBlob3 18s infinite alternate;
            border-radius: 55% 45% 68% 32% / 47% 58% 42% 53%;
        }

        @keyframes floatBlob {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); }
            100% { transform: translate(8%, 6%) rotate(10deg) scale(1.2); }
        }
        @keyframes floatBlob2 {
            0% { transform: translate(0, 0) rotate(0deg) scale(1); }
            100% { transform: translate(-8%, -6%) rotate(-12deg) scale(1.25); }
        }
        @keyframes floatBlob3 {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(5%, -10%) rotate(15deg) scale(1.15); }
        }

        /* ---------- glowing grid overlay (micro texture) ---------- */
        .grid-overlay {
            position: absolute;
            inset: 0;
            background-image: 
                linear-gradient(rgba(255, 255, 255, 0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.02) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 1;
        }

        /* ---------- main content card (glassmorphism) ---------- */
        .splash-card {
            position: relative;
            z-index: 20;
            background: rgba(15, 25, 45, 0.55);
            backdrop-filter: blur(14px) saturate(180%);
            -webkit-backdrop-filter: blur(14px);
            border-radius: 56px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 30px 50px rgba(0, 0, 0, 0.4), 0 0 0 0.5px rgba(255, 255, 255, 0.1) inset;
            padding: 2.8rem 3rem;
            max-width: 550px;
            width: 90%;
            text-align: center;
            transition: transform 0.4s cubic-bezier(0.2, 0.9, 0.4, 1.1), box-shadow 0.3s;
            animation: fadeSlideUp 0.9s ease-out;
        }

        .splash-card:hover {
            transform: scale(1.02);
            box-shadow: 0 35px 55px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 255, 255, 0.2) inset;
        }

        @keyframes fadeSlideUp {
            0% { opacity: 0; transform: translateY(30px); filter: blur(4px);}
            100% { opacity: 1; transform: translateY(0); filter: blur(0);}
        }

        /* icon glow */
        .icon-glow {
            font-size: 5rem;
            background: linear-gradient(135deg, #C084FC, #60A5FA);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            display: inline-block;
            filter: drop-shadow(0 8px 16px rgba(0, 0, 0, 0.3));
            animation: iconPulse 2s infinite alternate;
            margin-bottom: 0.5rem;
        }

        @keyframes iconPulse {
            0% { filter: drop-shadow(0 0 3px rgba(139, 92, 246, 0.5)); transform: scale(1);}
            100% { filter: drop-shadow(0 0 15px rgba(139, 92, 246, 0.8)); transform: scale(1.03);}
        }

        .main-title {
            font-size: 2.8rem;
            font-weight: 800;
            background: linear-gradient(125deg, #FFFFFF, #E2E8F0, #A5F3FC);
            background-size: 200% auto;
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            letter-spacing: -0.02em;
            margin: 0.5rem 0 0.75rem 0;
            text-shadow: 0 2px 5px rgba(0,0,0,0.1);
            animation: textShimmer 3s infinite linear;
        }

        @keyframes textShimmer {
            0% { background-position: 0% 50%; }
            100% { background-position: 200% 50%; }
        }

        .subtitle {
            font-size: 1.05rem;
            color: rgba(220, 240, 255, 0.85);
            font-weight: 400;
            letter-spacing: 0.3px;
            margin-bottom: 2rem;
            backdrop-filter: blur(2px);
        }

        /* elegant progress bar */
        .progress-container {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 60px;
            height: 6px;
            width: 100%;
            margin: 1.8rem 0 1rem;
            overflow: hidden;
            box-shadow: inset 0 1px 2px rgba(0,0,0,0.2);
        }

        .progress-fill {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #A855F7, #3B82F6, #06B6D4);
            background-size: 200% 100%;
            border-radius: 60px;
            transition: width 3s linear;
            box-shadow: 0 0 8px #a855f7;
            animation: shine 1.5s infinite alternate;
        }

        @keyframes shine {
            0% { background-position: 0% 0%; }
            100% { background-position: 100% 0%; }
        }

        /* skip & interactive row */
        .action-row {
            margin-top: 1.8rem;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1.2rem;
            flex-wrap: wrap;
        }

        .skip-link {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(4px);
            padding: 0.55rem 1.5rem;
            border-radius: 60px;
            font-size: 0.9rem;
            font-weight: 500;
            color: #E0F2FE;
            text-decoration: none;
            letter-spacing: 0.3px;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 0.5px solid rgba(255,255,255,0.2);
            cursor: pointer;
            font-family: 'Inter', sans-serif;
        }

        .skip-link i {
            font-size: 0.8rem;
            transition: transform 0.2s;
        }

        .skip-link:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-color: rgba(255,255,255,0.5);
            transform: scale(1.02);
            box-shadow: 0 6px 14px rgba(0,0,0,0.2);
        }

        .skip-link:hover i {
            transform: translateX(4px);
        }

        .loading-badge {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.8rem;
            background: rgba(15, 23, 42, 0.5);
            padding: 0.4rem 1rem;
            border-radius: 40px;
            color: #94A3B8;
            letter-spacing: 0.2px;
        }

        .dot-pulse {
            width: 6px;
            height: 6px;
            background-color: #60A5FA;
            border-radius: 50%;
            display: inline-block;
            animation: dotFlash 1.2s infinite ease-in-out;
        }
        .dot-pulse:nth-child(2) { animation-delay: 0.2s; background-color: #A855F7; }
        .dot-pulse:nth-child(3) { animation-delay: 0.4s; background-color: #06B6D4; }

        @keyframes dotFlash {
            0%, 100% { opacity: 0.3; transform: scale(0.8);}
            50% { opacity: 1; transform: scale(1.2);}
        }

        /* decorative accent rings */
        .ring-decoration {
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(168,85,247,0.08), transparent 70%);
            z-index: 0;
            pointer-events: none;
            top: -80px;
            right: -50px;
        }

        /* responsive refinements */
        @media (max-width: 550px) {
            .splash-card {
                padding: 2rem 1.8rem;
                border-radius: 40px;
            }
            .main-title {
                font-size: 2rem;
            }
            .icon-glow {
                font-size: 4rem;
            }
            .subtitle {
                font-size: 0.9rem;
            }
            .skip-link {
                padding: 0.45rem 1.2rem;
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>

    <!-- animated organic shapes -->
    <div class="shape-blob" style="top: -10%; left: -8%;"></div>
    <div class="shape-blob shape-blob-2"></div>
    <div class="shape-blob shape-blob-3"></div>
    <div class="grid-overlay"></div>
    <div class="ring-decoration"></div>

    <!-- main splash card -->
    <div class="splash-card">
        <div class="icon-glow">
            <i class="fas fa-graduation-cap"></i>
        </div>
        <h1 class="main-title">Student Management System</h1>
        <p class="subtitle">
            <i class="fas fa-chalkboard-user" style="margin-right: 6px; opacity: 0.8;"></i> 
            Seamless enrollment • Analytics • Next-gen experience
        </p>

        <!-- Elegant progress bar loader -->
        <div class="progress-container">
            <div class="progress-fill" id="progressFill"></div>
        </div>

        <div class="action-row">
            <div class="loading-badge">
                <span>Redirecting</span>
                <span class="dot-pulse"></span>
                <span class="dot-pulse"></span>
                <span class="dot-pulse"></span>
            </div>
            <div class="skip-link" id="skipButton">
                <span>Skip</span>
                <i class="fas fa-arrow-right"></i>
            </div>
        </div>
        <div style="margin-top: 1rem; font-size: 0.7rem; letter-spacing: 0.3px; color: rgba(255,255,240,0.4);">
            <i class="fas fa-shield-alt"></i> secure portal
        </div>
    </div>

    <script>
        // Redirect route (Laravel dynamic)
        const loginRoute = "{{ route('login') }}";
        let redirectTimer = null;

        // DOM elements
        const progressFill = document.getElementById('progressFill');
        const skipBtn = document.getElementById('skipButton');

        // Perform redirect safely
        function redirectToLogin() {
            if (redirectTimer) {
                clearTimeout(redirectTimer);
                redirectTimer = null;
            }
            window.location.href = loginRoute;
        }

        // Start progress animation & timer only after page fully loaded
        function initSplash() {
            // 1) Start progress bar transition to 100% over 3000ms (linear)
            // Forced reflow to ensure transition works
            if (progressFill) {
                // Ensure initial width is 0% (already in CSS, but double-check)
                progressFill.style.width = '0%';
                // Force reflow (triggers repaint to reset transition)
                void progressFill.offsetWidth;
                // Set to 100% -> smooth transition defined in CSS (3s linear)
                progressFill.style.width = '100%';
            }

            // 2) Set redirect after exactly 3000ms
            redirectTimer = setTimeout(() => {
                redirectToLogin();
            }, 3000);
        }

        // Skip click handler: clear timer & redirect immediately
        if (skipBtn) {
            skipBtn.addEventListener('click', (e) => {
                e.preventDefault();
                // optional subtle haptic / micro interaction style
                if (redirectTimer) {
                    clearTimeout(redirectTimer);
                    redirectTimer = null;
                }
                redirectToLogin();
            });
        }

        // ensure that in case the progress transition is complete, but also no double redirect.
        // also graceful fallback if something weird occurs (like double navigation)
        window.addEventListener('load', () => {
            initSplash();
        });

        // safety: in case someone clicks on any part of the card but we don't want to interfere
        // but also avoid accidental redirects caused by anything else.
        // Also add protection if browser navigation interrupts - no issues.
    </script>
</body>
</html>