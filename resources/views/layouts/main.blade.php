<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OvertimeHosting - @yield('title', 'Home')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.css" rel="stylesheet" />
    <link rel="icon" href="{{ asset('images/OTHLOGO-removebg-preview.png') }}" type="image/png">
    @vite(['resources/css/app.css','resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/flowbite@2.4.1/dist/flowbite.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.css"  rel="stylesheet" />
    <script src="{{ asset('js/wysiwyg-editor.js') }}" defer></script>
</head>


<body class="bg-zinc-800 overflow-y-scroll no-scrollbar">


@yield('content')

<script src="https://cdn.jsdelivr.net/npm/flowbite@2.5.2/dist/flowbite.min.js"></script>

<script>
    // Example for showing and hiding the signup popup
    document.querySelectorAll('[data-collapse-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.getAttribute('data-collapse-toggle');
            const targetElement = document.getElementById(targetId);

            if (targetElement) {
                targetElement.classList.toggle('hidden');
            }
        });
    });

    // Ensure the modals appear above everything
    window.addEventListener('load', () => {
        document.querySelectorAll('.fixed').forEach((el) => {
            el.style.zIndex = 10000;
        });
    });
</script>

@livewireScripts

</body>
</html>
