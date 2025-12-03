<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Shophub</title>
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

        .login-container {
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

        /* Right side - Login Form */
        .form-container {
            flex: 0.8;
            background: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            position: relative;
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
            width: 120px;
            height: 120px;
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
            width: 60px;
            height: 60px;
            background: radial-gradient(circle, #fff 2px, transparent 2px);
            background-size: 8px 8px;
            border-radius: 50%;
        }

        .university-logo i {
            color: #fff;
            font-size: 2.5em;
            z-index: 1;
        }

        .university-text {
            color: #dc2626;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 5px;
        }

        .student-id {
            background: #f3f4f6;
            color: #6b7280;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            margin-bottom: 20px;
            display: inline-block;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group input {
            width: 100%;
            padding: 15px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 16px;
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
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            cursor: pointer;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            background: #3b82f6;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-bottom: 20px;
        }

        .login-btn:hover {
            background: #2563eb;
        }

        .terms-text {
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            line-height: 1.4;
        }

        .terms-text a {
            color: #3b82f6;
            text-decoration: none;
        }

        .bible-verse {
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
            font-style: italic;
            line-height: 1.3;
            margin-top: 20px;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 5px;
        }

        .session-status {
            background: #d1fae5;
            color: #065f46;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }
            
            .slideshow-container {
                height: 40vh;
            }
            
            .form-container {
                height: 60vh;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left side - Slideshow -->
        <div class="slideshow-container">
            <div class="slide-overlay"></div>
            <img src="{{ asset('images/shop1.jpg') }}" alt="Shop 1" class="slide active">
            <img src="{{ asset('images/shop2.jpg') }}" alt="Shop 2" class="slide">
        </div>

        <!-- Right side - Login Form -->
        <div class="form-container">
            <div class="form-wrapper">
                <div class="logo-container">
                    <div class="university-logo">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <div class="university-text">Shophub</div>
                    <div class="student-id">E-commerce System</div>
                </div>

                <!-- Session Status -->
                @if (session('status') || session('success'))
                    <div class="session-status">
                        {{ session('status') ?: session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="form-group">
                        <input id="email" type="email" name="email" value="{{ old('email') }}" 
                               placeholder="Email Address" required autofocus autocomplete="username">
                        @error('email')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <div class="password-toggle">
                            <input id="password" type="password" name="password" 
                                   placeholder="Password" required autocomplete="current-password">
                            <i class="fas fa-eye" onclick="togglePassword()"></i>
                        </div>
                        @error('password')
                            <div class="error">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="login-btn">
                        Log in
                    </button>
                </form>

                <div class="terms-text">
                    By logging in, you agree with <a href="#">Terms and Conditions</a>
                </div>

                <div class="bible-verse">
                    James 1:5 — If you need wisdom, ask our generous God, and he will give it to you. He will not rebuke you for asking.
                </div>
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
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.querySelector('.password-toggle i');
            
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
