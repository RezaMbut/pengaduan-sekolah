<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pengaduan Sekolah</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* ============================================
           RESET & BASE STYLES
           ============================================ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            padding: 20px;
            overflow: hidden;
        }

        /* ============================================
           MAIN CONTAINER
           ============================================ */
        .login-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            max-width: 1100px;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            animation: slideUp 0.8s ease-out;
            position: relative;
            z-index: 1;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ============================================
           LEFT SIDE - MONSTER ILLUSTRATION
           ============================================ */
        .illustration-side {
            background: linear-gradient(135deg, #ffecd2 0%, #fcb69f 50%, #ffecd2 100%);
            padding: 60px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .illustration-content {
            position: relative;
            z-index: 2;
            text-align: center;
            width: 100%;
        }

        .illustration-content h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 15px;
            animation: fadeInDown 1s ease-out;
        }

        .illustration-content p {
            font-size: 1.1rem;
            color: #6b7280;
            animation: fadeInDown 1s ease-out 0.2s both;
        }

        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Monster Container */
        .monster-container {
            width: 100%;
            max-width: 400px;
            height: 350px;
            margin: 20px auto;
            position: relative;
            animation: floating 3s infinite ease-in-out;
        }

        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .monster-svg {
            width: 100%;
            height: 100%;
            overflow: visible;
        }

        /* ✅ FIX: Eye structure - separate container for blink */
        .eye-group {
            transform-origin: center;
        }
        
        .monster-eye {
            transition: transform 0.1s ease;
        }

        .pupil {
            transition: transform 0.05s ease-out;
            transform-origin: center;
        }

        /* ✅ FIX: Eyelid overlay for natural blink (tidak mempengaruhi pupil) */
        .eyelid {
            fill: #FFB6C1; /* Sesuaikan dengan warna body monster */
            opacity: 0;
            transition: opacity 0.1s ease;
        }

        .eye-group.blinking .eyelid {
            opacity: 1;
        }

        /* Floating Shapes Background */
        .floating-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.3;
            animation: floatAround 8s infinite ease-in-out;
        }

        .floating-shape:nth-child(1) {
            width: 80px; height: 80px; background: #ff6b6b;
            top: 10%; left: 10%; animation-delay: 0s;
        }
        .floating-shape:nth-child(2) {
            width: 60px; height: 60px; background: #4ecdc4;
            top: 60%; right: 15%; animation-delay: 2s;
        }
        .floating-shape:nth-child(3) {
            width: 50px; height: 50px; background: #45b7d1;
            bottom: 15%; left: 20%; animation-delay: 4s;
        }
        .floating-shape:nth-child(4) {
            width: 40px; height: 40px; background: #f9ca24;
            top: 30%; right: 25%; animation-delay: 6s;
        }

        @keyframes floatAround {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            25% { transform: translate(15px, -15px) rotate(90deg); }
            50% { transform: translate(-10px, 10px) rotate(180deg); }
            75% { transform: translate(10px, 15px) rotate(270deg); }
        }

        /* ============================================
           RIGHT SIDE - FORM
           ============================================ */
        .form-side {
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .form-header { margin-bottom: 40px; }
        .form-header h2 {
            font-size: 2rem; font-weight: 700; color: #1a1a2e; margin-bottom: 10px;
            animation: fadeInRight 0.8s ease-out;
        }
        .form-header p {
            color: #6b7280; font-size: 0.95rem;
            animation: fadeInRight 0.8s ease-out 0.1s both;
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        .form-group {
            margin-bottom: 25px;
            animation: fadeInUp 0.6s ease-out both;
        }
        .form-group:nth-child(1) { animation-delay: 0.2s; }
        .form-group:nth-child(2) { animation-delay: 0.3s; }
        .form-group:nth-child(3) { animation-delay: 0.4s; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .form-group label {
            display: block; margin-bottom: 8px;
            color: #374151; font-weight: 500; font-size: 0.9rem;
        }

        .form-group input {
            width: 100%; padding: 15px 20px;
            border: 2px solid #e5e7eb; border-radius: 12px;
            font-size: 1rem; transition: all 0.3s ease;
            background: #f9fafb;
        }

        .form-group input:focus {
            outline: none; border-color: #1a1a2e; background: white;
            box-shadow: 0 0 0 4px rgba(26, 26, 46, 0.1);
            transform: scale(1.01);
        }

        .form-group input::placeholder { color: #9ca3af; }

        .password-wrapper { position: relative; }
        .password-wrapper input { padding-right: 50px; }

        .toggle-password {
            position: absolute; right: 18px; top: 50%;
            transform: translateY(-50%); color: #9ca3af;
            cursor: pointer; transition: all 0.3s ease;
            background: none; border: none; padding: 5px;
        }
        .toggle-password:hover {
            color: #1a1a2e; transform: translateY(-50%) scale(1.1);
        }

        .form-options {
            display: flex; justify-content: space-between;
            align-items: center; margin-bottom: 25px;
            animation: fadeInUp 0.6s ease-out 0.5s both;
        }

        .remember-me {
            display: flex; align-items: center; gap: 8px; cursor: pointer;
        }
        .remember-me input[type="checkbox"] {
            width: 18px; height: 18px; accent-color: #1a1a2e; cursor: pointer;
        }
        .remember-me label {
            color: #6b7280; font-size: 0.9rem; cursor: pointer;
        }

        .forgot-password {
            color: #6b7280; text-decoration: none;
            font-size: 0.9rem; font-weight: 500;
            transition: all 0.3s ease;
        }
        .forgot-password:hover {
            color: #1a1a2e; text-decoration: underline;
        }

        .btn-login {
            width: 100%; padding: 16px; background: #1a1a2e; color: white;
            border: none; border-radius: 12px; font-size: 1rem;
            font-weight: 600; cursor: pointer; transition: all 0.3s ease;
            animation: fadeInUp 0.6s ease-out 0.6s both;
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .btn-login:hover {
            background: #2d2d44; transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(26, 26, 46, 0.3);
        }
        .btn-login:active { transform: translateY(-1px); }
        .btn-login:disabled { opacity: 0.7; cursor: not-allowed; transform: none; }

        .loading-spinner {
            display: none; width: 20px; height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top-color: white; border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        .divider {
            display: flex; align-items: center; margin: 30px 0;
            animation: fadeInUp 0.6s ease-out 0.7s both;
        }
        .divider::before, .divider::after {
            content: ''; flex: 1; height: 1px; background: #e5e7eb;
        }
        .divider span { padding: 0 15px; color: #9ca3af; font-size: 0.85rem; }

        .btn-google {
            width: 100%; padding: 14px; background: #f9fafb; color: #374151;
            border: 2px solid #e5e7eb; border-radius: 12px;
            font-size: 0.95rem; font-weight: 500; cursor: pointer;
            transition: all 0.3s ease; animation: fadeInUp 0.6s ease-out 0.8s both;
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .btn-google:hover {
            background: white; border-color: #d1d5db;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        .btn-google i { font-size: 1.2rem; }

        .signup-link {
            text-align: center; margin-top: 30px;
            color: #6b7280; font-size: 0.9rem;
            animation: fadeInUp 0.6s ease-out 0.9s both;
        }
        .signup-link a {
            color: #1a1a2e; text-decoration: none; font-weight: 600;
            transition: all 0.3s ease;
        }
        .signup-link a:hover {
            color: #667eea; text-decoration: underline;
        }

        .alert {
            padding: 15px 20px; border-radius: 12px; margin-bottom: 25px;
            animation: slideIn 0.5s ease; display: flex;
            align-items: center; gap: 10px;
        }
        .alert-danger {
            background: #fef2f2; border: 1px solid #fecaca; color: #dc2626;
        }
        .alert-success {
            background: #f0fdf4; border: 1px solid #bbf7d0; color: #16a34a;
        }
        @keyframes slideIn {
            from { opacity: 0; transform: translateX(-20px); }
            to { opacity: 1; transform: translateX(0); }
        }

        /* ============================================
           RESPONSIVE DESIGN
           ============================================ */
        @media (max-width: 968px) {
            .login-container { grid-template-columns: 1fr; max-width: 500px; }
            .illustration-side { padding: 40px 30px; min-height: 300px; }
            .monster-container { max-width: 280px; height: 250px; }
            .illustration-content h1 { font-size: 1.8rem; }
            .form-side { padding: 40px 30px; }
        }

        @media (max-width: 480px) {
            body { padding: 10px; }
            .login-container { border-radius: 20px; }
            .form-side { padding: 30px 20px; }
            .form-header h2 { font-size: 1.6rem; }
            .form-group input { padding: 13px 18px; }
            .btn-login, .btn-google { padding: 14px; font-size: 0.95rem; }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Side - Monster Illustration -->
        <div class="illustration-side">
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            <div class="floating-shape"></div>
            
            <div class="illustration-content">
                <h1>Sistem Pengaduan</h1>
                <p>Sekolah Modern</p>
                
                <div class="monster-container" id="monsterContainer">
                    <svg class="monster-svg" viewBox="0 0 400 350" xmlns="http://www.w3.org/2000/svg">
                        <!-- MONSTER 1 - Pink Tall -->
                        <g class="monster-body" id="monster1">
                            <ellipse cx="280" cy="200" rx="90" ry="140" fill="#FFB6C1"/>
                            
                            <!-- ✅ FIX: Eye with group container + eyelid -->
                            <g class="eye-group" id="eye1-1">
                                <ellipse cx="270" cy="170" rx="35" ry="40" fill="white" class="monster-eye"/>
                                <circle cx="270" cy="170" r="18" fill="#1a1a2e" class="pupil" data-eye-track="true"/>
                                <circle cx="278" cy="162" r="6" fill="white" opacity="0.8"/>
                                <!-- Eyelid overlay -->
                                <rect x="235" y="130" width="70" height="80" class="eyelid" rx="35"/>
                            </g>
                            
                            <ellipse cx="310" cy="190" rx="12" ry="8" fill="#FF69B4" opacity="0.4"/>
                            <ellipse cx="350" cy="220" rx="15" ry="40" fill="#FFB6C1" transform="rotate(20 350 220)"/>
                        </g>
                        
                        <!-- MONSTER 2 - Red with Big Smile -->
                        <g class="monster-body" id="monster2">
                            <rect x="80" y="80" width="100" height="120" rx="50" fill="#FF6B6B"/>
                            
                            <!-- ✅ FIX: Eyes with group containers -->
                            <g class="eye-group" id="eye2-1">
                                <ellipse cx="115" cy="115" rx="18" ry="22" fill="white" class="monster-eye"/>
                                <circle cx="115" cy="115" r="10" fill="#1a1a2e" class="pupil" data-eye-track="true"/>
                                <circle cx="120" cy="110" r="4" fill="white" opacity="0.8"/>
                                <rect x="97" y="93" width="36" height="44" class="eyelid" rx="18"/>
                            </g>
                            <g class="eye-group" id="eye2-2">
                                <ellipse cx="155" cy="115" rx="18" ry="22" fill="white" class="monster-eye"/>
                                <circle cx="155" cy="115" r="10" fill="#1a1a2e" class="pupil" data-eye-track="true"/>
                                <circle cx="160" cy="110" r="4" fill="white" opacity="0.8"/>
                                <rect x="137" y="93" width="36" height="44" class="eyelid" rx="18"/>
                            </g>
                            
                            <rect x="100" y="145" width="70" height="30" rx="15" fill="white"/>
                            <line x1="110" y1="145" x2="110" y2="175" stroke="#FF6B6B" stroke-width="2"/>
                            <line x1="125" y1="145" x2="125" y2="175" stroke="#FF6B6B" stroke-width="2"/>
                            <line x1="140" y1="145" x2="140" y2="175" stroke="#FF6B6B" stroke-width="2"/>
                            <line x1="155" y1="145" x2="155" y2="175" stroke="#FF6B6B" stroke-width="2"/>
                            <rect x="105" y="200" width="15" height="40" rx="8" fill="#FF6B6B"/>
                            <rect x="150" y="200" width="15" height="40" rx="8" fill="#FF6B6B"/>
                        </g>
                        
                        <!-- MONSTER 3 - Teal Fluffy -->
                        <g class="monster-body" id="monster3">
                            <circle cx="140" cy="240" r="45" fill="#4ECDC4"/>
                            <circle cx="110" cy="230" r="35" fill="#4ECDC4"/>
                            <circle cx="170" cy="230" r="35" fill="#4ECDC4"/>
                            <circle cx="125" cy="210" r="30" fill="#4ECDC4"/>
                            <circle cx="155" cy="210" r="30" fill="#4ECDC4"/>
                            
                            <!-- ✅ FIX: Eyes with group containers -->
                            <g class="eye-group" id="eye3-1">
                                <ellipse cx="125" cy="235" rx="14" ry="16" fill="white" class="monster-eye"/>
                                <circle cx="125" cy="235" r="8" fill="#1a1a2e" class="pupil" data-eye-track="true"/>
                                <circle cx="129" cy="230" r="3" fill="white" opacity="0.8"/>
                                <rect x="111" y="219" width="28" height="32" class="eyelid" rx="14"/>
                            </g>
                            <g class="eye-group" id="eye3-2">
                                <ellipse cx="155" cy="235" rx="14" ry="16" fill="white" class="monster-eye"/>
                                <circle cx="155" cy="235" r="8" fill="#1a1a2e" class="pupil" data-eye-track="true"/>
                                <circle cx="159" cy="230" r="3" fill="white" opacity="0.8"/>
                                <rect x="141" y="219" width="28" height="32" class="eyelid" rx="14"/>
                            </g>
                            
                            <circle cx="140" cy="255" r="5" fill="#1a1a2e" opacity="0.6"/>
                            <rect x="125" y="280" width="12" height="35" rx="6" fill="#4ECDC4"/>
                            <rect x="153" y="280" width="12" height="35" rx="6" fill="#4ECDC4"/>
                        </g>
                        
                        <!-- MONSTER 4 - Blue Round -->
                        <g class="monster-body" id="monster4">
                            <circle cx="200" cy="260" r="50" fill="#45B7D1"/>
                            
                            <!-- ✅ FIX: Eyes with group containers -->
                            <g class="eye-group" id="eye4-1">
                                <ellipse cx="185" cy="255" rx="16" ry="18" fill="white" class="monster-eye"/>
                                <circle cx="185" cy="255" r="9" fill="#1a1a2e" class="pupil" data-eye-track="true"/>
                                <circle cx="190" cy="250" r="4" fill="white" opacity="0.8"/>
                                <rect x="169" y="237" width="32" height="36" class="eyelid" rx="16"/>
                            </g>
                            <g class="eye-group" id="eye4-2">
                                <ellipse cx="215" cy="255" rx="16" ry="18" fill="white" class="monster-eye"/>
                                <circle cx="215" cy="255" r="9" fill="#1a1a2e" class="pupil" data-eye-track="true"/>
                                <circle cx="220" cy="250" r="4" fill="white" opacity="0.8"/>
                                <rect x="199" y="237" width="32" height="36" class="eyelid" rx="16"/>
                            </g>
                            
                            <ellipse cx="200" cy="280" rx="12" ry="15" fill="#1a1a2e"/>
                            <ellipse cx="200" cy="280" rx="8" ry="10" fill="#FF6B6B"/>
                            <ellipse cx="155" cy="260" rx="12" ry="25" fill="#45B7D1" transform="rotate(-30 155 260)"/>
                            <ellipse cx="245" cy="260" rx="12" ry="25" fill="#45B7D1" transform="rotate(30 245 260)"/>
                        </g>
                        
                        <!-- Decorative Sparkles -->
                        <g fill="#FFD93D" opacity="0.8">
                            <circle cx="50" cy="80" r="4">
                                <animate attributeName="opacity" values="0.8;0.3;0.8" dur="2s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="350" cy="100" r="3">
                                <animate attributeName="opacity" values="0.8;0.3;0.8" dur="2.5s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="30" cy="250" r="3">
                                <animate attributeName="opacity" values="0.8;0.3;0.8" dur="3s" repeatCount="indefinite"/>
                            </circle>
                            <circle cx="370" cy="280" r="4">
                                <animate attributeName="opacity" values="0.8;0.3;0.8" dur="2.2s" repeatCount="indefinite"/>
                            </circle>
                        </g>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Right Side - Form -->
        <div class="form-side">
            <div class="form-header">
                <h2>Welcome back!</h2>
                <p>Please enter your details</p>
            </div>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo e($errors->first()); ?></span>
                </div>
            <?php endif; ?>

            <?php if(session('success')): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('login')); ?>" method="POST" id="loginForm">
                <?php echo csrf_field(); ?>
                
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" id="email" placeholder="Show.meem@gmail.com"
                           required autofocus value="<?php echo e(old('email')); ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="password" placeholder="Shamim1234" required>
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <i class="fas fa-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <label>Remember me</label>
                    </label>
                    <a href="#" class="forgot-password">Forgot password?</a>
                </div>

                <button type="submit" class="btn-login" id="loginBtn">
                    <span class="loading-spinner" id="spinner"></span>
                    <span id="btnText">Log in</span>
                </button>
            </form>

            <div class="divider"><span>or continue with</span></div>

            <button type="button" class="btn-google" onclick="alert('Google login coming soon!')">
                <i class="fab fa-google" style="color: #DB4437;"></i>
                Log in with Google
            </button>

            <div class="signup-link">
                Don't have an account? <a href="<?php echo e(route('register')); ?>">Sign up</a>
            </div>
        </div>
    </div>

  <script>
    // ============================================
    // 👁️ EYE TRACKING - IMPROVED & FIXED
    // ============================================
    
    const pupils = [];
    
    document.querySelectorAll('.pupil[data-eye-track="true"]').forEach(pupil => {
        const eyeGroup = pupil.closest('.eye-group');
        const eyeWhite = eyeGroup?.querySelector('.monster-eye');
        
        if (eyeWhite) {
            const cx = parseFloat(eyeWhite.getAttribute('cx'));
            const cy = parseFloat(eyeWhite.getAttribute('cy'));
            const rx = parseFloat(eyeWhite.getAttribute('rx'));
            const ry = parseFloat(eyeWhite.getAttribute('ry'));
            
            pupils.push({
                element: pupil,
                eyeGroup: eyeGroup,
                originalCx: cx,
                originalCy: cy,
                maxMoveX: rx * 0.35,  // Limit movement to 35% of eye radius
                maxMoveY: ry * 0.35
            });
        }
    });
    
    document.addEventListener('mousemove', (e) => {
        pupils.forEach(data => {
            const { element, eyeGroup, originalCx, originalCy, maxMoveX, maxMoveY } = data;
            const rect = eyeGroup.getBoundingClientRect();
            const eyeCenterX = rect.left + rect.width / 2;
            const eyeCenterY = rect.top + rect.height / 2;
            
            const deltaX = (e.clientX - eyeCenterX) / 25;
            const deltaY = (e.clientY - eyeCenterY) / 25;
            
            // Clamp movement within limits
            const moveX = Math.max(-maxMoveX, Math.min(maxMoveX, deltaX));
            const moveY = Math.max(-maxMoveY, Math.min(maxMoveY, deltaY));
            
            // Use translate3d for better performance & avoid conflicts
            element.style.transform = `translate3d(${moveX}px, ${moveY}px, 0)`;
        });
    });

    // ============================================
    // 👁️ NATURAL BLINK ANIMATION (FIXED)
    // ============================================
    function blinkEye(eyeGroup) {
        eyeGroup.classList.add('blinking');
        setTimeout(() => {
            eyeGroup.classList.remove('blinking');
        }, 100);
    }

    function randomBlink() {
        const eyeGroups = document.querySelectorAll('.eye-group');
        // Blink random eyes with 30% chance
        eyeGroups.forEach(eyeGroup => {
            if (Math.random() < 0.3) {
                blinkEye(eyeGroup);
            }
        });
        // Schedule next blink in 2-6 seconds
        setTimeout(randomBlink, 2000 + Math.random() * 4000);
    }
    
    // Start blinking after page load
    setTimeout(randomBlink, 3000);

    // ============================================
    // 👁️ TOGGLE PASSWORD
    // ============================================
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.remove('fa-eye');
            toggleIcon.classList.add('fa-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.remove('fa-eye-slash');
            toggleIcon.classList.add('fa-eye');
        }
    }

    // ============================================
    // 📝 FORM SUBMISSION
    // ============================================
    document.getElementById('loginForm')?.addEventListener('submit', function(e) {
        const btn = document.getElementById('loginBtn');
        const spinner = document.getElementById('spinner');
        const btnText = document.getElementById('btnText');
        
        if (btn && spinner && btnText) {
            btn.disabled = true;
            spinner.style.display = 'block';
            btnText.textContent = 'Logging in...';
        }
    });

    // ============================================
    // 🔔 AUTO-HIDE ALERTS
    // ============================================
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(alert => {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
  </script>
</body>
</html><?php /**PATH C:\laragon\www\pengaduan-sekolah\resources\views/auth/login.blade.php ENDPATH**/ ?>