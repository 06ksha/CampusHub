
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | CampusHub</title>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        /* BACK TO HOME BUTTON */

        .back-home-button {
            position: fixed;
            top: 22px;
            left: 25px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            background: #ffffff;
            color: #684f48;
            border: 1px solid #e5ece7;
            border-radius: 10px;
            text-decoration: none;
            font-family: 'DM Sans', sans-serif;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
            transition: 0.2s ease;
            z-index: 1000;
        }

        .back-home-button:hover {
            background: #d6e9ed;
            border-color: #ccd6d6;
            transform: translateY(-2px);
        }

        @media (max-width: 600px) {
            .back-home-button {
                top: 12px;
                left: 12px;
                padding: 9px 12px;
                font-size: 11px;
            }
        }
    </style>
</head>

<body>
    <a href="{{ route('home') }}" class="back-home-button" aria-label="Back to Home" title="Back to Home">
    ⌂
</a>

    <!-- BACKGROUND -->
    <div class="login-background"></div>

    <!-- NAVIGATION -->
    <header class="navbar">

        <a href="{{ route('home') }}" class="logo">
            CampusHub
        </a>

        <div class="nav-right">
            <span>New to CampusHub?</span>
            <a href="{{ route('register') }}" class="register-link">
                Create Account ↗
            </a>
        </div>

    </header>

    <!-- LOGIN AREA -->
    <main class="login-wrapper">

        <section class="login-card">

            <!-- BRAND ICON -->
            <div class="brand-icon">
                <span>✦</span>
            </div>

            <!-- HEADING -->
            <div class="login-heading">

                <span class="eyebrow">
                    WELCOME TO YOUR CAMPUS
                </span>

                <h1>Welcome <span>back.</span></h1>

                <p>
                    Your campus journey continues here.
                    Sign in to access your CampusHub account.
                </p>

            </div>

            <!-- LOGIN FORM -->
            <form
                id="loginForm"
                action="{{ route('login.submit') }}"
                method="POST"
            >

                @csrf

                <!-- LOGIN ERROR MESSAGE -->
                @if ($errors->any())
                    <div class="login-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="login-error">
                        {{ session('error') }}
                    </div>
                @endif

                <!-- EMAIL -->
                <div class="form-group">

                    <label for="email">
                        Email Address
                    </label>

                    <div class="input-wrapper">
                        <span class="input-icon">✉</span>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Enter your email address"
                            autocomplete="email"
                            required
                        >
                    </div>

                </div>

                <!-- PASSWORD -->
                <div class="form-group">

                    <div class="password-heading">

                        <label for="password">
                            Password
                        </label>

                        <a href="#" class="forgot-link">
                            Forgot password?
                        </a>

                    </div>

                    <div class="input-wrapper">
                        <span class="input-icon">♙</span>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            id="togglePassword"
                            aria-label="Show password"
                        >
                            Show
                        </button>

                    </div>

                </div>

                <!-- REMEMBER ME -->
                <div class="remember-row">

                    <label class="remember-label">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                        >
                        <span>Remember me</span>
                    </label>

                    <span class="secure-note">
                        <span>✦</span> Secure login
                    </span>

                </div>

                <!-- LOGIN BUTTON -->
                <button type="submit" class="login-button">
                    Sign In to CampusHub
                    <span>↗</span>
                </button>

            </form>

            <!-- DIVIDER -->
            <div class="divider">
                <span></span>
                <p>OR CONTINUE WITH</p>
                <span></span>
            </div>

            <!-- GOOGLE LOGIN BUTTON -->
            <a href="{{ route('google.redirect') }}" class="google-button">

                <svg width="20" height="20" viewBox="0 0 48 48" aria-hidden="true">

                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 3.01 13.22l7.98 6.19C12.87 13.72 17.96 9.5 24 9.5z"/>

                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.75 7.18l7.73 6C44.42 37.85 46.98 31.7 46.98 24.55z"/>

                    <path fill="#FBBC05" d="M10.99 28.59A14.4 14.4 0 0 1 10.23 24c0-1.59.27-3.13.76-4.59l-7.98-6.19A23.9 23.9 0 0 0 0 24c0 3.87.93 7.52 2.56 10.78l8.43-6.19z"/>

                    <path fill="#34A853" d="M24 48c6.48 0 11.94-2.13 15.92-5.8l-7.73-6c-2.15 1.45-4.9 2.3-8.19 2.3-6.04 0-11.13-4.22-13.01-9.91l-8.43 6.19C6.51 42.62 14.62 48 24 48z"/>

                </svg>

                <span>Continue with Google</span>

            </a>

            <!-- REGISTER LINK -->
            <div class="signup-text">
                Don't have an account?
                <a href="{{ route('register') }}">
                    Register as a student
                </a>
            </div>

            <!-- FOOTER TEXT -->
            <div class="login-footer">
                By continuing, you agree to CampusHub's
                <a href="#">Terms</a> and
                <a href="#">Privacy Policy</a>.
            </div>

        </section>

        <!-- SIDE MESSAGE -->
        <div class="side-message">

            <span>✦ A BETTER CAMPUS EXPERIENCE</span>

            <h2>
                Your world of
                campus life,
                <em>all in one place.</em>
            </h2>

            <p>
                Learn, connect, explore and make the most
                of every moment at your university.
            </p>

        </div>

    </main>

    <!-- JAVASCRIPT -->
    <script>

        // SHOW / HIDE PASSWORD

        const passwordInput = document.getElementById('password');
        const togglePassword = document.getElementById('togglePassword');

        togglePassword.addEventListener('click', function () {

            const isHidden = passwordInput.type === 'password';

            passwordInput.type = isHidden ? 'text' : 'password';

            this.textContent = isHidden ? 'Hide' : 'Show';

            this.setAttribute(
                'aria-label',
                isHidden ? 'Hide password' : 'Show password'
            );

        });

    </script>

</body>
</html>
