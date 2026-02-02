<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#8E4585] flex items-center justify-center min-h-screen font-sans">
    <div class="bg-white p-10 rounded-2xl shadow-lg w-full max-w-md">
        <h2 class="text-3xl font-bold text-center text-[#8E4585] mb-6">Login</h2>
        <form method="POST" action="{{url ('/Login')}}">
            @csrf
            <label class="block text-sm font-medium text-gray-700">Email:</label>
            <input type="email" name="email" required class="w-full mt-1 mb-4 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#8E4585]" />

            <label class="block text-sm font-medium text-gray-700">Password:</label>
            <input type="password" name="password" required class="w-full mt-1 mb-6 px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#8E4585]" />

            <button type="submit" class="w-full bg-[#8E4585] text-white py-2 px-4 rounded-lg hover:bg-[#7a3b74] transition-all duration-200">
                Login
            </button>
        </form>
    </div>
</body>
</html>