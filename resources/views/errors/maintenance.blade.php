<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Maintenance — {{ $siteName ?? 'GyanOrbit' }}</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: #F7F8FA;
            color: #242B36;
            font-family: system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            padding: 1.5rem;
        }
        .card {
            max-width: 520px;
            width: 100%;
            background: #FFFFFF;
            border: 1px solid #E2E8F0;
            border-top: 4px solid #E9781C;
            padding: 2.5rem 2rem;
            text-align: center;
        }
        .brand {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: #B85100;
            margin: 0 0 0.75rem;
        }
        h1 {
            margin: 0 0 1rem;
            font-size: 1.75rem;
            color: #172B4D;
            line-height: 1.25;
        }
        p {
            margin: 0;
            font-size: 0.95rem;
            line-height: 1.65;
            color: #475569;
        }
    </style>
</head>
<body>
    <main class="card">
        <p class="brand">{{ $siteName ?? 'GyanOrbit' }}</p>
        <h1>We’ll be right back.</h1>
        <p>{{ $message ?? 'GyanOrbit is currently undergoing scheduled maintenance. Please check back shortly.' }}</p>
    </main>
</body>
</html>
