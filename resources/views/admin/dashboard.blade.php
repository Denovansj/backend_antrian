<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediQueue Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-blue-900 text-white p-6 shadow-2xl">

        <!-- Logo -->
        <div class="flex items-center gap-3 mb-10">

            <div class="bg-white text-blue-900 p-3 rounded-2xl text-2xl shadow">
                🏥
            </div>

            <div>
                <h1 class="text-2xl font-bold">
                    MediQueue
                </h1>

                <p class="text-sm text-blue-200">
                    Admin Panel
                </p>
            </div>

        </div>

        <!-- Menu -->
        <nav class="space-y-3">

            <a href="/admin"
               class="flex items-center gap-3 bg-blue-700 p-4 rounded-xl hover:bg-blue-600 transition duration-300 shadow">

                <span>📊</span>
                <span>Dashboard</span>

            </a>

            <a href="/doctors"
               class="flex items-center gap-3 p-4 rounded-xl hover:bg-blue-700 transition duration-300">

                <span>👨‍⚕️</span>
                <span>Data Dokter</span>

            </a>

            <a href="/queues"
               class="flex items-center gap-3 p-4 rounded-xl hover:bg-blue-700 transition duration-300">

                <span>🎟️</span>
                <span>Antrian</span>

            </a>

            <a href="/monitor"
               class="flex items-center gap-3 p-4 rounded-xl hover:bg-blue-700 transition duration-300">

                <span>📺</span>
                <span>Monitor</span>

            </a>

        </nav>

    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-10">

        <!-- Header -->
        <div class="flex justify-between items-center mb-10">

            <div>
                <h1 class="text-4xl font-bold text-gray-800">
                    Dashboard Admin
                </h1>

                <p class="text-gray-500 mt-2">
                    Sistem Antrian Klinik Online
                </p>
            </div>

            <!-- User & Logout -->
            <div class="flex items-center gap-4">

                <div class="bg-white px-5 py-3 rounded-2xl shadow flex items-center gap-3">

                    <div class="bg-blue-100 text-blue-700 w-10 h-10 flex items-center justify-center rounded-full font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Welcome
                        </p>

                        <h2 class="font-bold text-gray-700">
                            {{ Auth::user()->name }}
                        </h2>
                    </div>

                </div>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button
                        type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-2xl shadow transition duration-300"
                    >
                        Logout
                    </button>
                </form>

            </div>

        </div>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Card -->
            <div class="bg-white p-6 rounded-3xl shadow hover:shadow-xl transition duration-300">

                <div class="flex justify-between items-center">

                    <div>
                        <p class="text-gray-500">
                            Total Dokter
                        </p>

                        <h2 class="text-5xl font-bold text-blue-900 mt-3">
                            10
                        </h2>
                    </div>

                    <div class="bg-blue-100 p-5 rounded-2xl text-4xl">
                        👨‍⚕️
                    </div>

                </div>

            </div>

            <!-- Card -->
            <div class="bg-white p-6 rounded-3xl shadow hover:shadow-xl transition duration-300">

                <div class="flex justify-between items-center">

                    <div>
                        <p class="text-gray-500">
                            Total Pasien
                        </p>

                        <h2 class="text-5xl font-bold text-green-600 mt-3">
                            25
                        </h2>
                    </div>

                    <div class="bg-green-100 p-5 rounded-2xl text-4xl">
                        🧑‍🤝‍🧑
                    </div>

                </div>

            </div>

            <!-- Card -->
            <div class="bg-white p-6 rounded-3xl shadow hover:shadow-xl transition duration-300">

                <div class="flex justify-between items-center">

                    <div>
                        <p class="text-gray-500">
                            Antrian Hari Ini
                        </p>

                        <h2 class="text-5xl font-bold text-red-500 mt-3">
                            18
                        </h2>
                    </div>

                    <div class="bg-red-100 p-5 rounded-2xl text-4xl">
                        🎟️
                    </div>

                </div>

            </div>

        </div>

        <!-- Activity Table -->
        <div class="bg-white mt-10 rounded-3xl shadow p-8">

            <div class="flex justify-between items-center mb-6">

                <div>
                    <h2 class="text-3xl font-bold text-gray-800">
                        Aktivitas Hari Ini
                    </h2>

                    <p class="text-gray-500 mt-1">
                        Monitoring aktivitas pasien klinik
                    </p>
                </div>

                <button class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-2xl transition">
                    + Tambah Data
                </button>

            </div>

            <div class="overflow-x-auto">

                <table class="w-full">

                    <thead>

                        <tr class="border-b text-gray-500">

                            <th class="text-left py-4">Pasien</th>
                            <th class="text-left py-4">Dokter</th>
                            <th class="text-left py-4">Jam</th>
                            <th class="text-left py-4">Status</th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr class="border-b hover:bg-gray-50 transition">

                            <td class="py-5 font-medium">
                                Andi
                            </td>

                            <td>
                                Dr. Budi
                            </td>

                            <td>
                                09:00
                            </td>

                            <td>
                                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">
                                    Selesai
                                </span>
                            </td>

                        </tr>

                        <tr class="border-b hover:bg-gray-50 transition">

                            <td class="py-5 font-medium">
                                Siti
                            </td>

                            <td>
                                Dr. Rina
                            </td>

                            <td>
                                10:30
                            </td>

                            <td>
                                <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-medium">
                                    Menunggu
                                </span>
                            </td>

                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

</div>

</body>
</html>