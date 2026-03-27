<!DOCTYPE html>
<html>

<head>
    <title>Backend Test</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
<body class='bg-gray-100'>
    <div class="max-w-3xl mx-auto mt-10">
        <a href="/" class="text-2xl font-bold text-gray-800">Back to home</a>
        <div class="bg-white shadow-lg rounded-2xl p-6">
            @yield('content')
        </div>
    </div>
</body>
</html>