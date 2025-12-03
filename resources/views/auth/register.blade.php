<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - Shophub</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            overflow: hidden;
        }

        .register-container {
            display: flex;
            height: 100vh;
        }

        /* Left side - Slideshow */
        .slideshow-container {
            flex: 1.5;
            position: relative;
            background: #000;
            overflow: hidden;
        }

        .slide {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0;
            transition: opacity 1.5s ease-in-out;
            position: absolute;
            top: 0;
            left: 0;
        }

        .slide.active {
            opacity: 1;
        }

        .slide-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.3);
            z-index: 1;
        }

        /* Right side - Register Form */
        .form-container {
            flex: 0.8;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
            overflow-y: auto;
        }

        .form-wrapper {
            width: 100%;
            max-width: 400px;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }

        .university-logo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border: 4px solid #fff;
            box-shadow: 0 8px 25px rgba(220, 38, 38, 0.3);
            position: relative;
        }

        .university-logo::before {
            content: '';
            position: absolute;
            width: 50px;
            height: 50px;
            background: radial-gradient(circle, #fff 2px, transparent 2px);
            background-size: 6px 6px;
            border-radius: 50%;
        }

        .university-logo i {
            color: #fff;
            font-size: 2em;
            z-index: 1;
        }

        .university-text {
            color: #dc2626;
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .student-id {
            background: #f3f4f6;
            color: #6b7280;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 20px;
            display: inline-block;
        }

        .page-title {
            text-align: center;
            color: #1f2937;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
            background: #f9fafb;
        }

        .form-group input:focus {
            outline: none;
            border-color: #3b82f6;
            background: #fff;
        }

        .password-toggle {
            position: relative;
        }

        .password-toggle i {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            cursor: pointer;
            font-size: 14px;
        }

        .register-btn {
            width: 100%;
            padding: 15px;
            background: #10b981;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-bottom: 20px;
        }

        .register-btn:hover {
            background: #059669;
        }

        .login-link {
            text-align: center;
            font-size: 14px;
            color: #6b7280;
        }

        .login-link a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        .bible-verse {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
            font-style: italic;
            line-height: 1.3;
        }

        .error {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .register-container {
                flex-direction: column;
            }
            
            .slideshow-container {
                height: 30vh;
            }
            
            .form-container {
                height: 70vh;
                padding: 20px;
            }

            .form-group {
                margin-bottom: 15px;
            }

            .university-logo {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- Left side - Slideshow -->
        <div class="slideshow-container">
            <div class="slide-overlay"></div>
            <img src="{{ asset('images/shop1.jpg') }}" alt="Shop 1" class="slide active">
            <img src="{{ asset('images/shop2.jpg') }}" alt="Shop 2" class="slide">
        </div>

        <!-- Right side - Register Form -->
        <div class="form-container">
            <div class="form-wrapper">
                <div class="logo-container">
                    <div class="university-logo">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="university-text">Shophub</div>
                    <div class="student-id">E-commerce System</div>
                </div>

                <h2 class="page-title">Create Account</h2>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <!-- Name -->
                    <div class="form-group">
                        <input id="name" type="text" name="name" value="{{ old('name') }}" 
                               placeholder="Full Name" required autofocus autocomplete="name">
                        @error('name')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email Address -->
                    <div class="form-group">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" 
                               placeholder="Email Address" required autocomplete="username">
                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <div class="password-toggle">
                            <input id="password" type="password" name="password" 
                                   placeholder="Password" required autocomplete="new-password">
                            <i class="fas fa-eye" onclick="togglePassword('password')"></i>
                        </div>
                        @error('password')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <div class="password-toggle">
                            <input id="password_confirmation" type="password" name="password_confirmation" 
                                   placeholder="Confirm Password" required autocomplete="new-password">
                            <i class="fas fa-eye" onclick="togglePassword('password_confirmation')"></i>
                        </div>
                        @error('password_confirmation')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="register-btn">
                        Create Account
                    </button>
                </form>

                <div class="login-link">
                    Already have an account? <a href="{{ route('login') }}">Sign In</a>
                </div>
            </div>

            <div class="bible-verse">
                James 1:5 — If you need wisdom, ask our generous God, and he will give it to you. He will not rebuke you for asking.
            </div>
        </div>
    </div>

    <script>
        // Slideshow functionality
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');

        function showSlide(index) {
            // First, fade out current slide
            slides.forEach(slide => slide.classList.remove('active'));

            // After fade out transition, fade in new slide
            setTimeout(() => {
                slides[index].classList.add('active');
            }, 100); // Small delay to ensure transition works
        }

        function nextSlide() {
            currentSlide = (currentSlide + 1) % slides.length;
            showSlide(currentSlide);
        }

        // Auto-advance slideshow every 6 seconds (allowing time for transitions)
        setInterval(nextSlide, 6000);

        // Password toggle functionality
        function togglePassword(fieldId) {
            const passwordInput = document.getElementById(fieldId);
            const toggleIcon = passwordInput.nextElementSibling;
            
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
    </script>
</body>
</html>
