<?php
require 'config.php';

$login_url = $client->createAuthUrl();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Sign in with Google</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at top left, #4285f4, #0f172a 45%, #111827);
            color: #111827;
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            padding: 32px 28px;
            width: 100%;
            max-width: 420px;
            box-shadow:
                0 20px 25px -5px rgba(15, 23, 42, 0.3),
                0 8px 10px -6px rgba(15, 23, 42, 0.25);
        }

        .card-header {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 24px;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0f172a;
        }

        .card-subtitle {
            font-size: 0.95rem;
            color: #6b7280;
        }

        .google-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 12px 16px;
            border-radius: 999px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #111827;
            font-size: 0.98rem;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.08);
            transition:
                transform 0.12s ease,
                box-shadow 0.12s ease,
                background-color 0.12s ease,
                border-color 0.12s ease;
        }

        .google-button:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.15);
            border-color: #9ca3af;
            background-color: #f9fafb;
        }

        .google-button:active {
            transform: translateY(0);
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.2);
        }

        .google-icon {
            width: 20px;
            height: 20px;
            border-radius: 4px;
            overflow: hidden;
            display: inline-block;
        }

        .google-icon svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        .footer-text {
            margin-top: 16px;
            font-size: 0.8rem;
            color: #9ca3af;
            text-align: center;
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="card-header">
            <h1 class="card-title">Welcome</h1>
            <p class="card-subtitle">
                Sign in with your Google account to continue.
            </p>
        </div>

        <a class="google-button" href="<?php echo htmlspecialchars($login_url, ENT_QUOTES, 'UTF-8'); ?>">
            <span class="google-icon" aria-hidden="true">
                <!-- Simple Google "G" logo using SVG -->
                <svg viewBox="0 0 48 48">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6 1.54 7.38 2.83l5.42-5.42C33.89 3.5 29.47 1.5 24 1.5 14.82 1.5 6.9 6.98 3.47 15l6.91 5.36C11.73 14.6 17.27 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.5 24.5c0-1.57-.14-3.08-.39-4.5H24v9h12.7c-.55 2.9-2.23 5.36-4.77 7.01l7.45 5.8C43.9 37.5 46.5 31.5 46.5 24.5z"/>
                    <path fill="#FBBC05" d="M10.38 28.86A14.44 14.44 0 0 1 9.5 24c0-1.69.3-3.32.84-4.86L3.47 15A22.42 22.42 0 0 0 1.5 24c0 3.62.87 7.04 2.41 10.06l6.47-5.2z"/>
                    <path fill="#34A853" d="M24 46.5c6.48 0 11.9-2.13 15.87-5.8l-7.45-5.8C30.5 36.32 27.54 37.5 24 37.5c-6.73 0-12.27-4.99-13.62-11.64l-6.91 5.36C6.9 41.02 14.82 46.5 24 46.5z"/>
                    <path fill="none" d="M1.5 1.5h45v45h-45z"/>
                </svg>
            </span>
            <span>Continue with Google</span>
        </a>

        <p class="footer-text">
            By continuing, you agree to the use of cookies for authentication.
        </p>
    </main>
</body>
</html>