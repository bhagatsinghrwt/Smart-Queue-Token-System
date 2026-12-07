<?php
require_once "config/database.php";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Smart Queue Token System</title>

    <!-- PWA Settings -->
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#2563eb">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f8ff;
            color: #333;
        }

        header {
            background: #1565c0;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            font-size: 23px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 22px;
            font-size: 15px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .hero {
            min-height: 520px;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
        }

        .hero-content {
            max-width: 750px;
        }

        .hero h1 {
            font-size: 42px;
            color: #0d47a1;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            line-height: 1.7;
            color: #555;
            margin-bottom: 30px;
        }

        .buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 14px 25px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }

        .register-btn {
            background: #1976d2;
            color: white;
        }

        .register-btn:hover {
            background: #0d47a1;
        }

        .login-btn {
            background: white;
            color: #1565c0;
            border: 2px solid #1565c0;
        }

        .login-btn:hover {
            background: #e3f2fd;
        }

        .features {
            padding: 55px 8%;
            text-align: center;
        }

        .features h2 {
            color: #1565c0;
            font-size: 30px;
            margin-bottom: 35px;
        }

        .feature-container {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .feature-card {
            background: white;
            padding: 30px 20px;
            width: 260px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        .feature-card h3 {
            color: #1565c0;
            margin-bottom: 12px;
        }

        .feature-card p {
            color: #666;
            line-height: 1.6;
        }

        .queue-section {
            text-align: center;
            padding: 35px 20px 55px;
        }

        .queue-section h2 {
            color: #1565c0;
            margin-bottom: 20px;
        }

        footer {
            background: #0d47a1;
            color: white;
            text-align: center;
            padding: 20px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 0 7px;
            }

            .hero h1 {
                font-size: 30px;
            }

            .hero p {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h2>Smart Queue System</h2>

        <nav>
            <a href="index.php">Home</a>
            <a href="patient/register.php">Register</a>
            <a href="admin/login.php">Admin Login</a>
        </nav>
    </header>

    <section class="hero">
        <div class="hero-content">

            <h1>Welcome to Smart Queue Token System</h1>

            <p>
                Manage hospital appointments and patient queues easily.
                Register yourself, book appointments and get your token
                without waiting in long queues.
            </p>

            <div class="buttons">

                <a href="patient/register.php" class="btn register-btn">
                    Patient Registration
                </a>

                <a href="admin/login.php" class="btn login-btn">
                    Admin Login
                </a>

            </div>
        </div>
    </section>

    <section class="features">

        <h2>Our Services</h2>

        <div class="feature-container">

            <div class="feature-card">
                <h3>Patient Registration</h3>
                <p>
                    Register patient details easily through our
                    online registration system.
                </p>
            </div>

            <div class="feature-card">
                <h3>Appointment Booking</h3>
                <p>
                    Manage doctor appointments and generate
                    queue tokens.
                </p>
            </div>

            <div class="feature-card">
                <h3>Queue Management</h3>
                <p>
                    Check waiting patients and current queue status
                    through the display system.
                </p>
            </div>

        </div>
    </section>

    <section class="queue-section">

        <h2>View Live Queue</h2>

        <a href="patient/queue_display.php" class="btn register-btn">
            Open Queue Display
        </a>

    </section>

    <footer>
        <p>© 2026 Smart Queue Token System. All Rights Reserved.</p>
    </footer>

    <!-- Service Worker Registration -->
    <script>
        if ("serviceWorker" in navigator) {
            window.addEventListener("load", function () {
                navigator.serviceWorker.register("sw.js")
                    .then(function () {
                        console.log("Service Worker Registered");
                    })
                    .catch(function (error) {
                        console.log("Service Worker Error:", error);
                    });
            });
        }
    </script>

</body>
</html>