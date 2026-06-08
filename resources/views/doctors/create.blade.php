<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dokter</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen p-10">

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-3xl shadow-xl p-10">

        <h1 class="text-4xl font-bold mb-2">
            Tambah Dokter
        </h1>

        <p class="text-gray-500 mb-8">
            Tambahkan data dokter baru ke sistem MediQueue
        </p>

        <form action="/doctors" method="POST" class="space-y-6">

            @csrf

            <div>
                <label class="block mb-2 font-medium">
                    Nama Dokter
                </label>

                <input type="text"
                       name="name"
                       class="w-full border border-gray-300 rounded-2xl p-4 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-2 font-medium">
                    Spesialis
                </label>

                <input type="text"
                       name="specialist"
                       class="w-full border border-gray-300 rounded-2xl p-4 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-2 font-medium">
                    Nomor HP
                </label>

                <input type="text"
                       name="phone"
                       class="w-full border border-gray-300 rounded-2xl p-4 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-2 font-medium">
                    Jadwal Praktik
                </label>

                <input type="text"
                       name="schedule"
                       placeholder="Senin - Jumat, 08:00 - 15:00"
                       class="w-full border border-gray-300 rounded-2xl p-4 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="flex gap-4 pt-4">

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-4 rounded-2xl shadow-lg">
                    Simpan
                </button>

                <a href="/doctors"
                   class="bg-gray-300 hover:bg-gray-400 px-8 py-4 rounded-2xl">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>