<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shophub - E-commerce System</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            color: #333;
            padding: 60px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            width: 90%;
        }
        .logo {
            font-size: 4em;
            color: #000000;
            margin-bottom: 20px;
        }
        h1 {
            font-size: 2.5em;
            margin-bottom: 20px;
            color: #1e3c72;
            font-weight: 700;
        }
        p {
            font-size: 1.2em;
            margin-bottom: 40px;
            color: #666;
            line-height: 1.6;
        }
        .features {
            display: flex;
            justify-content: space-around;
            margin-bottom: 40px;
        }
        .feature {
            text-align: center;
        }
        .feature i {
            font-size: 3em;
            color: #1e3c72;
            margin-bottom: 10px;
        }
        .btn {
            display: inline-block;
            padding: 15px 30px;
            margin: 10px;
            background: linear-gradient(45deg, #1e3c72, #2a5298);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(30, 60, 114, 0.3);
        }
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 60, 114, 0.4);
        }
        .btn-secondary {
            background: linear-gradient(45deg, #ff6b6b, #ee5a24);
        }
        .btn-secondary:hover {
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
        }
        .admin-btn {
            display: none;
            background: linear-gradient(45deg, #e74c3c, #c0392b);
        }
        .admin-btn:hover {
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }
        .logo {
            cursor: pointer;
            transition: transform 0.2s;
        }
        .logo:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo" id="truckLogo">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <h1>Shophub</h1>
        <p>Your ultimate e-commerce platform for seamless shopping, secure payments, and fast delivery.</p>

        <div class="features">
            <div class="feature">
                <i class="fas fa-shopping-cart"></i>
                <div>Easy Shopping</div>
            </div>
            <div class="feature">
                <i class="fas fa-credit-card"></i>
                <div>Secure Payments</div>
            </div>
            <div class="feature">
                <i class="fas fa-truck"></i>
                <div>Fast Delivery</div>
            </div>
        </div>

        @auth
            <a href="{{ route('dashboard') }}" class="btn">Go to Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-secondary">Logout</button>
            </form>
        @else
            @if (Route::has('login'))
                <a href="{{ route('login') }}" class="btn">Customer Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-secondary">Register</a>
                @endif
            @endif
        @endauth

        @if (Route::has('login'))
            <a href="{{ route('admin.login') }}" class="btn admin-btn" id="adminBtn">Admin Login</a>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const truckLogo = document.getElementById('truckLogo');
            const adminBtn = document.getElementById('adminBtn');
            let clickCount = parseInt(sessionStorage.getItem('truckClickCount') || '0');
            const requiredClicks = 5;

            // Check for admin logout parameter and clear admin access
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('admin_logout') === '1') {
                // Clear admin access immediately
                sessionStorage.removeItem('adminAccessUnlocked');
                sessionStorage.removeItem('truckClickCount');
                clickCount = 0;

                // Hide admin button with animation after 3 seconds
                setTimeout(() => {
                    adminBtn.style.transition = 'all 0.5s ease';
                    adminBtn.style.opacity = '0';
                    setTimeout(() => {
                        adminBtn.style.display = 'none';
                        adminBtn.style.opacity = '1'; // Reset for next time
                    }, 500);
                }, 3000);

                // Clean up URL
                window.history.replaceState({}, document.title, window.location.pathname);
            }

            // Check if admin access was already unlocked (session-based)
            if (sessionStorage.getItem('adminAccessUnlocked') === 'true') {
                adminBtn.style.display = 'inline-block';
                adminBtn.style.opacity = '1';
                adminBtn.style.transform = 'translateY(0)';
            }

            // Restore click count from session storage
            if (clickCount > 0 && clickCount < requiredClicks) {
                // Could show some visual indicator, but for now just keep the count
            }

            truckLogo.addEventListener('click', function() {
                clickCount++;

                // Store click count in session storage
                sessionStorage.setItem('truckClickCount', clickCount.toString());

                // Add visual feedback
                truckLogo.style.transform = 'scale(1.1)';
                setTimeout(() => {
                    truckLogo.style.transform = 'scale(1)';
                }, 200);

                if (clickCount >= requiredClicks) {
                    adminBtn.style.display = 'inline-block';
                    sessionStorage.setItem('adminAccessUnlocked', 'true');
                    sessionStorage.removeItem('truckClickCount'); // Clean up

                    // Add a nice animation
                    adminBtn.style.opacity = '0';
                    adminBtn.style.transform = 'translateY(20px)';
                    setTimeout(() => {
                        adminBtn.style.transition = 'all 0.5s ease';
                        adminBtn.style.opacity = '1';
                        adminBtn.style.transform = 'translateY(0)';
                    }, 100);
                }
            });
        });
    </script>
</body>
</html>
