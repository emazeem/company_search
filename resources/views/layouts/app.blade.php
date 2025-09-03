<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Company Search</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-white shadow mb-6">
        <div class="max-w-6xl mx-auto px-6 py-4 ">
            <a href="{{ route('companies') }}" class="text-xl font-bold text-indigo-600">
                Companies
            </a>
        </div>
    </nav>
    <main>
        @yield('content')
    </main>
</body>
</html>
