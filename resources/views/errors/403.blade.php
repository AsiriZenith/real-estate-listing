<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 - Access Denied</title>
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans antialiased bg-gray-100">
    <div class="min-h-screen flex items-center justify-center">
        <div class="max-w-xl bg-white p-8 rounded-lg shadow-sm text-center">
            <h1 class="text-4xl font-bold text-red-600">403</h1>
            <p class="mt-3 text-gray-700">You are not allowed to perform this action. You can only manage your own listings.</p>
            <a href="{{ url('/my-listings') }}" class="inline-block mt-6 text-indigo-600 underline">Go to My Listings</a>
        </div>
    </div>
</body>
</html>
