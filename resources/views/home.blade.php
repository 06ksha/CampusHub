
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CampusHub | Your Campus, Connected</title>

    <link rel="stylesheet" href="{{ asset('css/home.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <!-- NAVIGATION -->
    <header class="navbar">
        <a href="/" class="logo">CampusHub</a>

        <div class="nav-buttons">
            <a href="{{ route('login') }}" class="login-btn">Login</a>
            <a href="{{ route('register') }}" class="register-btn">Register <span>↗</span></a>
        </div>
    </header>


    <!-- HERO SECTION -->
    <section class="hero">

        <div class="hero-image"></div>

        <div class="hero-content">

            <span class="eyebrow">
                ✦ YOUR CAMPUS, REIMAGINED
            </span>

            <h1>
                Everything your
                campus needs,
                <span>in one place.</span>
            </h1>

            <p>
                Discover a smarter campus experience.
                From booking study spaces to borrowing
                equipment and ordering meals, everything
                is connected through CampusHub.
            </p>

            <div class="hero-actions">
                <a href="{{ route('register') }}" class="primary-btn">
                    Get Started <span>↗</span>
                </a>

                <a href="#explore" class="secondary-btn">
                    Explore CampusHub
                </a>
            </div>

            <div class="hero-note">
                <span class="note-dot"></span>
                One platform. Five departments. Endless possibilities.
            </div>

        </div>

        <!-- GLASS CARD -->
        <div class="glass-card">
            <span class="glass-label">CAMPUS LIFE, SIMPLIFIED</span>
            <h3>Make every campus day count.</h3>
            <p>
                Your academic and everyday campus services,
                brought together.
            </p>
            <div class="glass-decoration">✦</div>
        </div>

    </section>


    <!-- INTRODUCTION -->
    <section class="intro" id="explore">

        <span class="section-label">WELCOME TO CAMPUSHUB</span>

        <h2>
            A better way to
            <span>experience college.</span>
        </h2>

        <p>
            No more switching between different departments
            or wasting time in queues. CampusHub brings
            essential college services into one convenient
            digital platform.
        </p>

    </section>


    <!-- DEPARTMENT CARDS -->
    <section class="departments">

        <div class="section-heading">
            <div>
                <span class="section-label">EXPLORE OUR SERVICES</span>
                <h2>Everything, <span>connected.</span></h2>
            </div>

            <p>Five departments. One seamless experience.</p>
        </div>

        <div class="department-grid">

            <article class="department-card card-brown">
                <div class="card-icon">✦</div>
                <span>01 / ACADEMIC SUPPORT</span>
                <h3>PAT</h3>
                <p>
                    Connect with tutors, schedule academic
                    appointments and receive personalised support.
                </p>
                <span class="card-arrow">↗</span>
            </article>

            <article class="department-card card-blue">
                <div class="card-icon">⌂</div>
                <span>02 / EQUIPMENT</span>
                <h3>Resources</h3>
                <p>
                    Discover available equipment, reserve
                    resources and manage borrowing with ease.
                </p>
                <span class="card-arrow">↗</span>
            </article>

            <article class="department-card card-grey">
                <div class="card-icon">◇</div>
                <span>03 / STUDENT SERVICES</span>
                <h3>SSD</h3>
                <p>
                    Manage student records, track account
                    status and access important student services.
                </p>
                <span class="card-arrow">↗</span>
            </article>

            <article class="department-card card-cream">
                <div class="card-icon">▤</div>
                <span>04 / ACADEMIC LIFE</span>
                <h3>RTE</h3>
                <p>
                    Access class timetables, attendance,
                    examinations and study-space bookings.
                </p>
                <span class="card-arrow">↗</span>
            </article>

            <article class="department-card card-white">
                <div class="card-icon">♡</div>
                <span>05 / CAMPUS DINING</span>
                <h3>Canteen</h3>
                <p>
                    Explore menus, order meals in advance
                    and collect food without long queues.
                </p>
                <span class="card-arrow">↗</span>
            </article>

        </div>

    </section>


    <!-- CAMPUS IMAGE SECTION -->
    <section class="campus-section">

        <div class="campus-photo"></div>

        <div class="campus-overlay">
            <span>MORE THAN JUST A PLATFORM</span>
            <h2>
                Your campus.
                Your community.
                <em>Your CampusHub.</em>
            </h2>
            <a href="{{ route('register') }}" class="light-btn">
                Join CampusHub ↗
            </a>
        </div>

    </section>


    <!-- FOOTER -->
    <footer class="footer">
        <a href="/" class="logo">CampusHub</a>

        <p>Making campus life simpler, smarter and more connected.</p>

        <span>© {{ date('Y') }} CampusHub. All rights reserved.</span>
    </footer>

</body>
</html>
