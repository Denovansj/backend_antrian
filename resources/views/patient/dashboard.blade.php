<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-100">

<div class="min-h-screen">

    <!-- NAVBAR -->
    <div class="bg-white shadow px-10 py-5 flex justify-between items-center">

        <div>
            <h1 class="text-3xl font-bold text-blue-900">
                🏥 MediQueue
            </h1>
        </div>

        <div class="flex items-center gap-4">

            <span class="text-gray-700">
                {{ Auth::user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-xl">
                    Logout
                </button>
            </form>

        </div>

    </div>

    <!-- CONTENT -->
    <div class="p-10">

        <div class="mb-10">

            <h1 class="text-4xl font-bold text-gray-800">
                Dashboard Pasien
            </h1>

            <p class="text-gray-500 mt-2">
                Ambil dan monitor antrian klinik Anda
            </p>

        </div>

        <!-- CARD -->
        <div class="grid md:grid-cols-3 gap-6">

            <div class="bg-white p-6 rounded-3xl shadow">

                <p class="text-gray-500">
                    Nomor Antrian
                </p>

                <h2 class="text-5xl font-bold text-blue-900 mt-4">
                    A-012
                </h2>

            </div>

            <div class="bg-white p-6 rounded-3xl shadow">

                <p class="text-gray-500">
                    Status
                </p>

                <h2 class="text-3xl font-bold text-yellow-500 mt-6">
                    Menunggu
                </h2>

            </div>

            <div class="bg-white p-6 rounded-3xl shadow">

                <p class="text-gray-500">
                    Dokter
                </p>

                <h2 class="text-3xl font-bold text-green-600 mt-6">
                    Dr. Budi
                </h2>

            </div>

        </div>

        <!-- BUTTON -->
        <div class="mt-10">

            <a href="/queues/create"
               class="bg-blue-900 hover:bg-blue-800 text-white px-8 py-4 rounded-2xl shadow-lg text-lg">

                + Ambil Antrian

            </a>

        </div>

    </div>

</div>

</body>
</html>