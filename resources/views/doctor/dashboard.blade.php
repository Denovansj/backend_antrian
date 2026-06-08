<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-blue-900 text-white p-6">

        <h1 class="text-3xl font-bold mb-10">
            🩺 Doctor Panel
        </h1>

        <nav class="space-y-4">

            <a href="/doctor"
               class="block bg-blue-700 p-3 rounded-xl">
                Dashboard
            </a>

            <a href="/queues"
               class="block p-3 rounded-xl hover:bg-blue-700 transition">
                Antrian Pasien
            </a>

        </nav>

    </aside>

    <!-- CONTENT -->
    <main class="flex-1 p-10">

        <div class="flex justify-between items-center mb-10">

            <div>
                <h1 class="text-4xl font-bold text-gray-800">
                    Dashboard Dokter
                </h1>

                <p class="text-gray-500 mt-2">
                    Selamat datang, {{ Auth::user()->name }}
                </p>
            </div>

            <!-- LOGOUT -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-xl shadow">
                    Logout
                </button>
            </form>

        </div>

        <!-- CARDS -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white p-6 rounded-3xl shadow">
                <p class="text-gray-500">
                    Pasien Hari Ini
                </p>

                <h2 class="text-5xl font-bold text-blue-900 mt-4">
                    12
                </h2>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow">
                <p class="text-gray-500">
                    Antrian Menunggu
                </p>

                <h2 class="text-5xl font-bold text-yellow-500 mt-4">
                    5
                </h2>
            </div>

            <div class="bg-white p-6 rounded-3xl shadow">
                <p class="text-gray-500">
                    Pasien Selesai
                </p>

                <h2 class="text-5xl font-bold text-green-600 mt-4">
                    7
                </h2>
            </div>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-3xl shadow mt-10 p-6">

            <h2 class="text-2xl font-bold mb-6">
                Daftar Antrian Hari Ini
            </h2>

            <table class="w-full">

                <thead>

                    <tr class="border-b">

                        <th class="text-left py-3">
                            Nomor
                        </th>

                        <th class="text-left py-3">
                            Pasien
                        </th>

                        <th class="text-left py-3">
                            Status
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <tr class="border-b">

                        <td class="py-4 font-bold text-blue-700">
                            A-001
                        </td>

                        <td>
                            Andi
                        </td>

                        <td>
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm">
                                Menunggu
                            </span>
                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </main>

</div>

</body>
</html>