<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rice System - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-green-800 to-green-600 flex items-center justify-center p-4">

<div class="w-full max-w-md bg-white rounded-2xl shadow-2xl overflow-hidden">
    <div class="bg-green-700 px-8 py-8 text-center text-white">
        <div class="text-5xl mb-2">🌾</div>
        <h1 class="text-2xl font-bold">Rice Management System</h1>
        <p class="text-green-200 text-sm mt-1">Sign in to your account</p>
    </div>

    <div class="px-8 py-8">
        @if (session('status'))
            <div class="mb-4 text-sm text-green-600 bg-green-50 border border-green-300 rounded-lg p-3">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mb-4 text-sm text-red-600 bg-red-50 border border-red-300 rounded-lg p-3">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full border rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-400 focus:outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full border rounded-lg px-4 py-2.5 text-sm focus:ring-2 focus:ring-green-400 focus:outline-none">
            </div>

            <div class="flex items-center justify-between">
                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-green-600">
                    Remember me
                </label>
            </div>

            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white py-2.5 rounded-lg font-medium text-sm transition">
                Sign In
            </button>
        </form>
    </div>
</div>

</body>
</html>