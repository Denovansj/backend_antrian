<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Antrian</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen p-10">

<div class="max-w-7xl mx-auto">

    <!-- HEADER -->
    <div class="flex justify-between items-center mb-8">

        <div>
            <h1 class="text-4xl font-bold text-gray-800">
                Data Antrian
            </h1>

            <p class="text-gray-500 mt-2">
                Kelola antrian pasien klinik MediQueue
            </p>
        </div>

        <a href="/queues/create"
           class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-2xl shadow-lg transition">
            + Tambah Antrian
        </a>

    </div>

    <!-- ALERT -->
    @if(session('success'))

    <div class="bg-green-100 border border-green-200 text-green-700 p-4 rounded-2xl mb-6">
        {{ session('success') }}
    </div>

    @endif

    <!-- TABLE -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

        <table class="w-full">

            <thead class="bg-gray-50 border-b">

                <tr>

                    <th class="p-5 text-left text-gray-600">
                        Nomor
                    </th>

                    <th class="p-5 text-left text-gray-600">
                        Pasien
                    </th>

                    <th class="p-5 text-left text-gray-600">
                        Dokter
                    </th>

                    <th class="p-5 text-left text-gray-600">
                        Tanggal
                    </th>

                    <th class="p-5 text-left text-gray-600">
                        Status
                    </th>

                    <th class="p-5 text-left text-gray-600">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($queues as $queue)

                <tr class="border-b hover:bg-gray-50 transition">

                    <!-- NOMOR -->
                    <td class="p-5 font-bold text-blue-600 text-lg">
                        {{ $queue->queue_number }}
                    </td>

                    <!-- PASIEN -->
                    <td class="p-5 font-medium text-gray-700">
                        {{ $queue->patient_name }}
                    </td>

                    <!-- DOKTER -->
                    <td class="p-5 text-gray-600">
                        {{ $queue->doctor->name }}
                    </td>

                    <!-- TANGGAL -->
                    <td class="p-5 text-gray-600">
                        {{ $queue->queue_date }}
                    </td>

                    <!-- STATUS -->
                    <td class="p-5">

                        <span class="
                            px-4 py-2 rounded-full text-sm font-medium

                            @if($queue->status == 'Menunggu')
                                bg-yellow-100 text-yellow-700
                            @endif

                            @if($queue->status == 'Dipanggil')
                                bg-blue-100 text-blue-700
                            @endif

                            @if($queue->status == 'Selesai')
                                bg-green-100 text-green-700
                            @endif
                        ">
                            {{ $queue->status }}
                        </span>

                    </td>

                    <!-- AKSI -->
                    <td class="p-5">

                        <div class="flex gap-3">

                            @if($queue->status == 'Menunggu')

                            <form action="/queues/{{ $queue->id }}/call"
                                  method="POST">

                                @csrf
                                @method('PUT')

                                <button class="bg-blue-600 hover:bg-blue-500 text-white px-4 py-2 rounded-xl transition">
                                    Panggil
                                </button>

                            </form>

                            @endif

                            @if($queue->status == 'Dipanggil')

                            <form action="/queues/{{ $queue->id }}/finish"
                                  method="POST">

                                @csrf
                                @method('PUT')

                                <button class="bg-green-600 hover:bg-green-500 text-white px-4 py-2 rounded-xl transition">
                                    Selesai
                                </button>

                            </form>

                            @endif

                            <form action="/queues/{{ $queue->id }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button class="bg-red-500 hover:bg-red-400 text-white px-4 py-2 rounded-xl transition">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6"
                        class="text-center p-10 text-gray-500">

                        Belum ada data antrian

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</body>
</html>