<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'DriftLens'}}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-abyss-canvas text-abyss-text antialiased">
    <h1>Welcome to my {{ $projectName }} Project page.</h1>
    <h2>Cloud Infrastructure Monitoring & Drift Detection</h2>
    <p>Main and single developer of the project is : {{ $devName }}</p>
</body>
</html>
