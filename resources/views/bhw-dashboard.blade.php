<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>QuickCare | BHW Dashboard</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#f3f6fc] min-h-screen">

    <div class="bg-white shadow px-8 py-4 flex justify-between items-center">
        <div class="flex items-center space-x-2">
            <span class="text-blue-500 text-2xl">❤️</span>
            <h1 class="text-xl font-semibold">QuickCare</h1>
            <span class="text-gray-500">BHW Dashboard</span>
        </div>

        <div class="space-x-6">
            <button onclick="location.reload()" class="text-gray-700 hover:text-black">🔄 Refresh</button>
            <a href="/logout" class="text-red-600 hover:text-red-800">🚪 Logout</a>
        </div>
    </div>

    <div class="p-8">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-gray-600">Today's Booking</p>
                <h1 class="text-3xl font-bold text-blue-600">24</h1>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-gray-600">Pending Queue</p>
                <h1 class="text-3xl font-bold text-orange-500">8</h1>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-gray-600">Completed</p>
                <h1 class="text-3xl font-bold text-green-600">27</h1>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <p class="text-gray-600">Total Patient</p>
                <h1 class="text-3xl font-bold text-purple-600">129</h1>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow">

            <h2 class="text-xl font-semibold mb-4">Today's Appointment</h2>

            <div class="space-y-4">
                @foreach($appointments as $item)
                <div class="p-4 rounded-xl border bg-gray-50 shadow-sm">

                    <div class="flex justify-between items-center">
                        <h3 class="text-lg font-semibold">{{ $item['name'] }}</h3>

                        <span class="px-3 py-1 text-sm rounded-full text-white
                            {{ $item['status'] == 'Pending' ? 'bg-yellow-500' : '' }}
                            {{ $item['status'] == 'Completed' ? 'bg-green-600' : '' }}
                            {{ $item['status'] == 'Cancelled' ? 'bg-red-600' : '' }}">
                            {{ $item['status'] }}
                        </span>
                    </div>

                    <p class="text-gray-600 text-sm mt-1">🩺 Service: <b>{{ $item['service'] }}</b></p>
                    <p class="text-gray-600 text-sm">👨‍⚕️ Doctor: <b>{{ $item['doctor'] }}</b></p>

                    <p class="text-gray-500 text-xs mt-2">Code: <b>{{ $item['code'] }}</b></p>
                </div>
                @endforeach
            </div>
        </div>

        <div class="bg-yellow-100 border border-yellow-300 rounded-xl p-4 mt-6 text-gray-700">
            <strong>⚠️ Limited Access Notice:</strong>
            BHW accounts have read-only access to patient records.
        </div>

    </div>

</body>
</html>
