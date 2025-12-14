<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QuickCare | Staff Login</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            background: linear-gradient(135deg, #e8f0fe, #ffffff);
            font-family: 'Inter', sans-serif;
        }

        input:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px white inset !important;
            box-shadow: 0 0 0 1000px white inset !important;
            -webkit-text-fill-color: black !important;
        }
    </style>
</head>

<body class="h-screen flex items-center justify-center">

    <div class="bg-white shadow-xl rounded-2xl p-10 w-[380px] border border-gray-100">

        <div class="text-center mb-6">
            <div class="flex justify-center space-x-3 mb-3">
                <span class="text-blue-500 text-3xl">❤️</span>
                <span class="text-gray-500 text-3xl">🛡️</span>
            </div>

            <h1 class="text-2xl font-semibold">Staff Login</h1>
            <p class="text-blue-600 font-bold text-lg">QuickCare</p>
        </div>

        @if(session('error'))
            <p class="text-red-500 text-sm text-center mb-4">{{ session('error') }}</p>
        @endif

        <!-- SINGLE FORM FOR BOTH LOGIN TYPES -->
        <form method="POST" autocomplete="off" class="space-y-4" id="loginForm">
            @csrf

            <!-- Fake autofill trap fields -->
            <input type="text" name="fake-user" autocomplete="username" class="hidden">
            <input type="password" name="fake-pass" autocomplete="new-password" class="hidden">

            <!-- REAL USERNAME -->
            <div>
                <label class="font-medium text-sm">Username</label>
                <input type="text"
                       name="username"
                       autocomplete="off"
                       required
                       class="w-full mt-1 px-3 py-2 rounded-lg border border-gray-300 bg-white focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <!-- REAL PASSWORD -->
            <div>
                <label class="font-medium text-sm">Password</label>
                <input type="password"
                       name="password"
                       autocomplete="new-password"
                       required
                       class="w-full mt-1 px-3 py-2 rounded-lg border border-gray-300 bg-white focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <!-- ADMIN LOGIN BUTTON -->
            <button formaction="/login-admin"
                    class="w-full bg-black text-white py-2 rounded-lg font-semibold hover:bg-gray-900 transition">
                Login as Admin
            </button>

            <!-- BHW LOGIN BUTTON -->
            <button formaction="/login-bhw"
                    class="w-full bg-gray-800 text-white py-2 rounded-lg font-semibold hover:bg-gray-900 transition">
                Login as BHW
            </button>
        </form>

        <hr class="my-6">

        <div class="text-center text-sm text-gray-600">
            <p class="font-semibold mb-1">Demo Credentials</p>
            <p>Admin: <b>admin / admin123</b></p>
            <p>BHW: <b>bhw / bhw123</b></p>
        </div>

    </div>

</body>
</html>
