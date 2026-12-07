```php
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

        /* Home Image */

        .home-banner {
            width: 100%;
            max-width: 1536px;
            margin: auto;
            position: relative;
        }

        .home-banner img {
            width: 100%;
            height: auto;
            display: block;
        }

        /* Patient Registration Click Area */

        .patient-link {
            position: absolute;
            left: 12.5%;
            top: 76%;
            width: 30%;
            height: 8%;
        }

        /* Admin Login Click Area */

        .admin-link {
            position: absolute;
            left: 61%;
            top: 76%;
            width: 28%;
            height: 8%;
        }

        /* Services */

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

        /* Live Queue */

        .queue-section {
            text-align: center;
            padding: 35px 20px 55px;
        }

        .queue-section h2 {
            color: #1565c0;
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 14px 25px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: bold;
            background: #1976d2;
            color: white;
        }

        .btn:hover {
            background: #0d47a1;
        }

        /* Footer */

        footer {
            background: #0d47a1;
            color: white;
            text-align: center;
            padding: 20px;
        }

        @media (max-width: 600px) {

            .features {
                padding: 35px 15px;
            }

            .feature-card {
                width: 100%;
            }

            .queue-section {
                padding: 30px 15px;
            }
        }
    </style>
</head>

<body>

    <!-- Home Page Image -->

    <section class="home-banner">

        <img
            src="assets/images/smart-queue-home.png"
            alt="Smart Queue Hospital Registration and Admin Login">

        <a
            href="patient/register.php"
            class="patient-link"
            aria-label="Patient Registration">
        </a>

        <a
            href="admin/login.php"
            class="admin-link"
            aria-label="Admin Login">
        </a>

    </section>

    <!-- Our Services -->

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

    <!-- Live Queue -->

    <section class="queue-section">

        <h2>View Live Queue</h2>

        <a href="patient/queue_display.php" class="btn">
            Open Queue Display
        </a>

    </section>

    <!-- Footer -->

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
```