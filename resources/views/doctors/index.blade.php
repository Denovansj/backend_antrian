<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Dokter</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 p-10">

    <div class="max-w-7xl mx-auto">

        <div class="flex justify-between items-center mb-8">

            <div>
                <h1 class="text-4xl font-bold">
                    Data Dokter
                </h1>

                <p class="text-gray-500 mt-2">
                    Kelola data dokter MediQueue
                </p>
            </div>

            <a href="/doctors/create"
               class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-2xl shadow-lg">
                + Tambah Dokter
            </a>

        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-3xl shadow-lg overflow-hidden">

            <table class="w-full">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="text-left p-5">Nama</th>
                        <th class="text-left p-5">Spesialis</th>
                        <th class="text-left p-5">No HP</th>
                        <th class="text-left p-5">Jadwal</th>
                        <th class="text-left p-5">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($doctors as $doctor)

                    <tr class="border-t">

                        <td class="p-5 font-medium">
                            {{ $doctor->name }}
                        </td>

                        <td class="p-5">
                            {{ $doctor->specialist }}
                        </td>

                        <td class="p-5">
                            {{ $doctor->phone }}
                        </td>

                        <td class="p-5">
                            {{ $doctor->schedule }}
                        </td>

                        <td class="p-5 flex gap-3">

                            <a href="/doctors/{{ $doctor->id }}/edit"
                               class="bg-yellow-400 text-white px-4 py-2 rounded-xl">
                                Edit
                            </a>

                            <form action="/doctors/{{ $doctor->id }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button class="bg-red-500 text-white px-4 py-2 rounded-xl">
                                    Hapus
                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="5"
                            class="text-center p-10 text-gray-500">

                            Belum ada data dokter

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</body>
</html>