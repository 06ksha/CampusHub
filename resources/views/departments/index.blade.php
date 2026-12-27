
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Departments | CampusHub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: #f7f8f5;
            color: #3f4942;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 22px 7%;
            background: white;
            border-bottom: 1px solid #e8ece7;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            color: #647b69;
            text-decoration: none;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .welcome {
            font-size: 14px;
            color: #777;
        }

        .logout-button {
            background: #647b69;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 9px;
            cursor: pointer;
            font-weight: 700;
        }

        .container {
            max-width: 1150px;
            margin: 60px auto;
            padding: 0 25px;
        }

        .heading {
            margin-bottom: 35px;
        }

        .eyebrow {
            font-size: 12px;
            letter-spacing: 2px;
            color: #8ba18f;
            font-weight: 800;
        }

        h1 {
            font-family: 'Playfair Display', serif;
            font-size: 42px;
            margin: 12px 0;
        }

        .heading p {
            color: #7d857e;
            font-size: 15px;
        }

        .department-card {
            background: white;
            border: 1px solid #e5ebe5;
            border-radius: 20px;
            padding: 35px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.03);
            max-width: 600px;
        }

        .department-icon {
            width: 65px;
            height: 65px;
            background: #e8f0e8;
            color: #647b69;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 25px;
        }

        .department-card h2 {
            font-family: 'Playfair Display', serif;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .department-card p {
            color: #858b85;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .info-row {
            padding: 15px 0;
            border-top: 1px solid #edf0ed;
        }

        .info-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #9aa19a;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 700;
            color: #596b5d;
        }

        .status {
            display: inline-block;
            padding: 7px 12px;
            background: #e7f3e8;
            color: #5c8964;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 18px 5%;
            }

            .logo {
                font-size: 20px;
            }

            .welcome {
                display: none;
            }

            .container {
                margin: 35px auto;
            }

            h1 {
                font-size: 32px;
            }

            .department-card {
                padding: 25px;
            }
        }
    </style>
</head>

<body>

    <!-- NAVIGATION -->
    <header class="navbar">

        <a href="{{ route('home') }}" class="logo">
            CampusHub
        </a>

        <div class="nav-right">

            <span class="welcome">
                Welcome, {{ $user->name }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    Logout
                </button>
            </form>

        </div>

    </header>


    <!-- DEPARTMENT PROFILE -->
    <main class="container">

        <div class="heading">

            <span class="eyebrow">
                CAMPUSHUB DEPARTMENT PORTAL
            </span>

            <h1>Department Profile</h1>

            <p>
                Welcome to your department's dedicated workspace.
            </p>

        </div>


        <section class="department-card">

            <div class="department-icon">
                ✦
            </div>

            <h2>{{ $department }} Department</h2>

            <p>
                Manage your department information and access
                your dedicated CampusHub workspace.
            </p>

            <div class="info-row">

                <div class="info-label">
                    Department Name
                </div>

                <div class="info-value">
                    {{ $department }}
                </div>

            </div>


            <div class="info-row">

                <div class="info-label">
                    Department Email
                </div>

                <div class="info-value">
                    {{ $user->email }}
                </div>

            </div>


            <div class="info-row">

                <div class="info-label">
                    Account Status
                </div>

                <span class="status">
                    Active
                </span>

            </div>

        </section>

    </main>

</body>
</html>
