<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Currency Rates Dashboard</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gray-100 min-h-screen">

    <div class="max-w-6xl mx-auto py-10 px-4">

        <h1 class="text-4xl font-bold tracking-tight mb-6">
            Currency Rates Dashboard
        </h1>

        <p class="text-gray-500 mb-6">
            Historical exchange rates visualization dashboard
        </p>

        <div class="bg-white rounded-xl shadow p-6">

            <div class="flex gap-4 mb-6">

                <select
                    id="currencySelect"
                    class="border rounded-lg px-4 py-2"></select>

                <select
                    id="periodSelect"
                    class="border rounded-lg px-4 py-2">
                    <option value="3">3 days</option>
                    <option value="5">5 days</option>
                    <option value="7">7 days</option>
                    <option value="10">10 days</option>
                    <option value="0">All time</option>
                </select>

            </div>

            <canvas id="ratesChart" height="100"></canvas>

        </div>

    </div>

</body>

</html>