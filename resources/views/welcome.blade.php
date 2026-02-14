<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PrimeForge Test</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">
    <div class="bg-white rounded-2xl shadow-lg p-12 max-w-lg w-full text-center">
        <h1 class="text-3xl font-bold text-gray-900 mb-4">PrimeForge Test - Simple Laravel</h1>
        <p class="text-lg text-gray-600 mb-2">PHP {{ PHP_VERSION }}</p>
        <p class="text-sm text-gray-400">Laravel {{ app()->version() }}</p>
        <div class="mt-8 pt-6 border-t border-gray-200">
            <p class="text-xs text-gray-400">
                Deployed at {{ now()->format('Y-m-d H:i:s T') }}
            </p>
        </div>
    </div>
</body>
</html>
