<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js']) <!-- Adjust for your assets -->
    @livewireStyles
</head>
<body class="bg-gray-100">

<!-- Custom Header -->
<header class="bg-white shadow">
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold text-gray-800">Welcome to OTH</h1>
    </div>
</header>

<!-- Main Content -->
<main class="py-10">
    <div class="container mx-auto">
        @livewire('onboarding') <!-- Include your Livewire component -->
    </div>
</main>

<!-- Custom Footer -->
<footer class="bg-gray-800 text-white">
    <div class="container mx-auto p-4">
        <p class="text-center">© 2024 OTH. All Rights Reserved.</p>
    </div>
</footer>

@livewireScripts
</body>
</html>
