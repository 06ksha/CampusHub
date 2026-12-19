
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration | CampusHub</title>

    <link rel="stylesheet" href="{{ asset('css/register.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        .back-home-button {
            position: absolute;
            top: 18px;
            left: 50%;
            transform: translateX(-50%);
            width: 38px;
            height: 38px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #ffffff;
            color: #684f48;
            border: 1px solid #e5ece7;
            border-radius: 50%;
            text-decoration: none;
            font-size: 19px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.07);
            transition: 0.2s ease;
            z-index: 1000;
        }

        .back-home-button:hover {
            background: #d6e9ed;
            transform: translateX(-50%) translateY(-2px);
        }

        .form-errors {
            margin-bottom: 20px;
            padding: 14px 18px;
            background: #fff0f0;
            border: 1px solid #e8bcbc;
            border-radius: 8px;
            color: #9b2929;
            font-size: 14px;
        }

        .form-errors ul {
            margin: 8px 0 0 18px;
        }

        .form-success {
            margin-bottom: 20px;
            padding: 14px 18px;
            background: #edf8ef;
            border: 1px solid #b8d9bd;
            border-radius: 8px;
            color: #286638;
            font-size: 14px;
        }

        .otp-input {
            text-align: center;
        }

        .otp-email {
            font-weight: 700;
            color: #684f48;
            word-break: break-word;
        }

        .verify-btn {
            width: 100%;
            margin-top: 22px;
            cursor: pointer;
        }

        .resend-note {
            margin-top: 14px;
            font-size: 13px;
            text-align: center;
        }

        /* REGISTRATION SUCCESS POPUP */
        .success-popup {
            position: fixed;
            top: 25px;
            right: 25px;
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 14px;
            max-width: 400px;
            background: #ffffff;
            padding: 18px 22px;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            border-left: 5px solid #4caf50;
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .success-icon {
            background: #e6f5e9;
            color: #2e9d50;
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            font-weight: bold;
        }

        .success-popup strong {
            color: #684f48;
            font-size: 15px;
        }

        .success-popup p {
            margin: 5px 0;
            color: #666;
            font-size: 13px;
        }

        .success-popup a {
            color: #684f48;
            font-size: 13px;
            font-weight: 700;
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .success-popup {
                top: 15px;
                right: 12px;
                left: 12px;
                max-width: none;
            }
        }
    </style>
</head>

<body>

{{-- REGISTRATION SUCCESS POPUP --}}
@if (session('registration_success'))
    <div id="successPopup" class="success-popup" role="alert">
        <span class="success-icon">✓</span>

        <div>
            <strong>Registration Successful!</strong>

            <p>{{ session('registration_success') }}</p>

            <a href="{{ route('login') }}">Go to Login →</a>
        </div>
    </div>

    <script>
        window.addEventListener('DOMContentLoaded', function () {
            const popup = document.getElementById('successPopup');

            if (popup) {
                setTimeout(function () {
                    popup.style.opacity = '0';
                    popup.style.transform = 'translateY(-10px)';

                    setTimeout(function () {
                        popup.remove();
                    }, 500);
                }, 3000);
            }
        });
    </script>
@endif

<a href="{{ route('home') }}" class="back-home-button"
   aria-label="Back to Home" title="Back to Home">
    ⌂
</a>

<div class="page-background"></div>

<header class="navbar">
    <a href="{{ route('home') }}" class="logo">CampusHub</a>

    <p>Already have an account?
        <a href="{{ route('login') }}">Login</a>
    </p>
</header>

<main class="registration-wrapper">

    <section class="registration-card">

        <div class="form-header">
            <span class="eyebrow">✦ JOIN OUR CAMPUS COMMUNITY</span>

            <h1>Begin your <span>journey.</span></h1>

            <p>
                Create your student account and discover
                everything CampusHub has to offer.
            </p>
        </div>

        {{-- DISPLAY VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="form-errors">
                <strong>Please check the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- DISPLAY SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="form-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- STAGE 2: OTP VERIFICATION --}}

        @if (session('otp_sent') || ($errors->has('otp') && old('email')))

            <form action="{{ route('register.verifyOtp') }}" method="POST">
                @csrf

                <div class="form-section">

                    <div class="section-title">
                        <span class="section-number">04</span>
                        <div>
                            <h2>Email Verification</h2>
                            <p>One last step to create your CampusHub account.</p>
                        </div>
                    </div>

                    <div class="verification-box">

                        <div class="verification-info">
                            <label>Email Verification Code (OTP) <span>*</span></label>

                            <p>
                                We sent a six-digit verification code to:
                            </p>

                            <p class="otp-email">
                                {{ session('registration_email', old('email')) }}
                            </p>
                        </div>

                        <input type="hidden"
                               name="email"
                               value="{{ session('registration_email', old('email')) }}">

                        <input type="hidden" name="otp" id="otp">

                        <div class="otp-row">
                            @for ($i = 1; $i <= 6; $i++)
                                <input
                                    type="text"
                                    class="otp-input"
                                    maxlength="1"
                                    inputmode="numeric"
                                    pattern="[0-9]"
                                    aria-label="OTP digit {{ $i }}"
                                    autocomplete="one-time-code"
                                    required>
                            @endfor
                        </div>

                        <p class="otp-note">
                            Enter the six-digit code sent to your email.
                            The code expires after 10 minutes.
                        </p>

                    </div>

                </div>

                <button type="submit" class="submit-btn verify-btn">
                    Verify & Create Account <span>↗</span>
                </button>

                <p class="bottom-note">
                    Need to start again?
                    <a href="{{ route('register') }}">Register again</a>
                </p>

                <p class="bottom-note">
                    Already part of CampusHub?
                    <a href="{{ route('login') }}">Sign in here</a>
                </p>

            </form>

        {{-- STAGE 1: STUDENT REGISTRATION --}}

        @else

            <form action="{{ route('register.sendOtp') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <!-- PERSONAL INFORMATION -->

                <div class="form-section">

                    <div class="section-title">
                        <span class="section-number">01</span>
                        <div>
                            <h2>Personal Information</h2>
                            <p>Let's start with a little about you.</p>
                        </div>
                    </div>

                    <div class="form-grid">

                        <div class="field full">
                            <label for="full_name">Full Name <span>*</span></label>
                            <input type="text" id="full_name" name="full_name"
                                value="{{ old('full_name') }}"
                                placeholder="Enter your full name" required>
                        </div>

                        <div class="field">
                            <label for="dob">Date of Birth <span>*</span></label>
                            <input type="date" id="dob" name="dob"
                                value="{{ old('dob') }}" required>
                        </div>

                        <div class="field">
                            <label for="gender">Gender <span>*</span></label>
                            <select id="gender" name="gender" required>
                                <option value="">Select gender</option>
                                <option value="female" @selected(old('gender') == 'female')>Female</option>
                                <option value="male" @selected(old('gender') == 'male')>Male</option>
                                <option value="other" @selected(old('gender') == 'other')>Other</option>
                                <option value="prefer_not_to_say" @selected(old('gender') == 'prefer_not_to_say')>Prefer not to say</option>
                            </select>
                        </div>

                        <div class="field">
                            <label for="phone">Phone Number <span>*</span></label>
                            <input type="tel" id="phone" name="phone"
                                value="{{ old('phone') }}"
                                placeholder="Enter phone number" required>
                        </div>

                        <div class="field">
                            <label for="email">Email Address <span>*</span></label>
                            <input type="email" id="email" name="email"
                                value="{{ old('email') }}"
                                placeholder="you@example.com" required>
                        </div>

                        <div class="field full">
                            <label for="photo">Profile Photo <small>(Optional)</small></label>
                            <div class="upload-box">
                                <input type="file" id="photo" name="photo"
                                    accept="image/*">
                                <span>Choose a profile picture</span>
                                <small>JPG, PNG or WEBP</small>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- ACADEMIC INFORMATION -->

                <div class="form-section">

                    <div class="section-title">
                        <span class="section-number">02</span>
                        <div>
                            <h2>Academic Information</h2>
                            <p>Tell us what you'll be studying.</p>
                        </div>
                    </div>

                    <div class="form-grid">

                        <div class="field">
                            <label for="student_id">Student ID / Registration Number <span>*</span></label>
                            <input type="text" id="student_id" name="student_id"
                                value="{{ old('student_id') }}"
                                placeholder="Enter your student ID" required>
                        </div>

                        <div class="field">
                            <label for="faculty">Faculty <span>*</span></label>
                            <select id="faculty" name="faculty" required>
                                <option value="">Select faculty</option>
                                <option @selected(old('faculty') == 'Faculty of Science')>Faculty of Science</option>
                                <option @selected(old('faculty') == 'Faculty of Management')>Faculty of Management</option>
                                <option @selected(old('faculty') == 'Faculty of Humanities')>Faculty of Humanities</option>
                                <option @selected(old('faculty') == 'Faculty of Engineering')>Faculty of Engineering</option>
                                <option @selected(old('faculty') == 'Faculty of Education')>Faculty of Education</option>
                                <option @selected(old('faculty') == 'Other')>Other</option>
                            </select>
                        </div>

                        <div class="field">
                            <label for="department">Department / Programme <span>*</span></label>
                            <input type="text" id="department" name="department"
                                value="{{ old('department') }}"
                                placeholder="Enter department or programme" required>
                        </div>

                        <div class="field">
                            <label for="academic_year">Academic Year <span>*</span></label>
                            <select id="academic_year" name="academic_year" required>
                                <option value="">Select academic year</option>
                                @foreach (['2026 / 2027', '2027 / 2028', '2028 / 2029', '2029 / 2030'] as $year)
                                    <option value="{{ $year }}" @selected(old('academic_year') == $year)>
                                        {{ $year }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label for="semester">Semester <span>*</span></label>
                            <select id="semester" name="semester" required>
                                <option value="">Select semester</option>
                                @foreach (range(1, 8) as $semester)
                                    <option value="Semester {{ $semester }}"
                                        @selected(old('semester') == "Semester $semester")>
                                        Semester {{ $semester }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label for="batch">Batch / Intake <span>*</span></label>
                            <input type="text" id="batch" name="batch"
                                value="{{ old('batch') }}"
                                placeholder="e.g. 2026 Intake" required>
                        </div>

                        <div class="field full">
                            <label for="section">Section <small>(If applicable)</small></label>
                            <input type="text" id="section" name="section"
                                value="{{ old('section') }}"
                                placeholder="Enter your section">
                        </div>

                    </div>
                </div>

                <!-- ACCOUNT INFORMATION -->

                <div class="form-section">

                    <div class="section-title">
                        <span class="section-number">03</span>
                        <div>
                            <h2>Account Information</h2>
                            <p>Your username will automatically be your first name.</p>
                        </div>
                    </div>

                    <div class="form-grid">

                        <input type="hidden" id="username" name="username">

                        <div class="field">
                            <label for="password">Password <span>*</span></label>
                            <input type="password" id="password" name="password"
                                placeholder="Create a password" required>
                        </div>

                        <div class="field">
                            <label for="password_confirmation">Confirm Password <span>*</span></label>
                            <input type="password" id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Re-enter your password" required>
                        </div>

                        <div class="password-note">
                            Use at least 8 characters with a combination
                            of letters, numbers and symbols.
                        </div>

                    </div>
                </div>

                <!-- EMAIL VERIFICATION -->

                <div class="form-section">

                    <div class="section-title">
                        <span class="section-number">04</span>
                        <div>
                            <h2>Email Verification</h2>
                            <p>Verify your email to complete your registration.</p>
                        </div>
                    </div>

                    <div class="verification-box">

                        <div class="verification-info">
                            <label>Email Verification</label>
                            <p>
                                Click the button below to receive a six-digit
                                verification code at your email address.
                            </p>
                        </div>

                        <button type="submit" class="send-code">
                            Send Verification Code
                        </button>

                        <p class="otp-note">
                            Your verification code will expire after 10 minutes.
                        </p>

                    </div>

                </div>

                <p class="bottom-note">
                    Already part of CampusHub?
                    <a href="{{ route('login') }}">Sign in here</a>
                </p>

            </form>

        @endif

    </section>

    <footer>
        © {{ date('Y') }} CampusHub · Your Campus, Connected.
    </footer>

</main>

<script>
    // Automatically generate username from the first name
    const fullName = document.getElementById('full_name');
    const username = document.getElementById('username');

    if (fullName && username) {
        function updateUsername() {
            const firstName = fullName.value.trim().split(/\s+/)[0] || '';
            username.value = firstName;
        }

        fullName.addEventListener('input', updateUsername);
        updateUsername();
    }

    // Combine the six OTP boxes into one OTP value
    const otpInputs = document.querySelectorAll('.otp-input');
    const otpHidden = document.getElementById('otp');

    if (otpInputs.length > 0 && otpHidden) {

        otpInputs.forEach((input, index) => {

            input.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 1);

                updateOtp();

                if (this.value && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
            });

            input.addEventListener('keydown', function (event) {
                if (event.key === 'Backspace' && !this.value && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });

            input.addEventListener('paste', function (event) {
                event.preventDefault();

                const pastedData = event.clipboardData
                    .getData('text')
                    .replace(/\D/g, '')
                    .slice(0, 6);

                pastedData.split('').forEach((digit, i) => {
                    if (otpInputs[i]) {
                        otpInputs[i].value = digit;
                    }
                });

                updateOtp();

                const nextEmpty = Array.from(otpInputs).find(input => !input.value);

                if (nextEmpty) {
                    nextEmpty.focus();
                } else {
                    otpInputs[otpInputs.length - 1].focus();
                }
            });

        });

        function updateOtp() {
            otpHidden.value = Array.from(otpInputs)
                .map(input => input.value)
                .join('');
        }

        const otpForm = otpHidden.closest('form');

        otpForm.addEventListener('submit', function (event) {
            updateOtp();

            if (otpHidden.value.length !== 6) {
                event.preventDefault();
                alert('Please enter all six digits of your verification code.');
            }
        });
    }
</script>

</body>
</html>
