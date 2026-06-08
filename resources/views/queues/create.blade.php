<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Antrian</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 min-h-screen p-10">

<div class="max-w-3xl mx-auto">

    <div class="bg-white rounded-3xl shadow-xl p-10">

        <h1 class="text-4xl font-bold mb-2">
            Tambah Antrian
        </h1>

        <p class="text-gray-500 mb-8">
            Tambahkan pasien ke antrian klinik
        </p>

        <form action="/queues"
              method="POST"
              class="space-y-6">

            @csrf

            <div>

                <label class="block mb-2 font-medium">
                    Nama Pasien
                </label>

                <input type="text"
                       name="patient_name"
                       required
                       class="w-full border border-gray-300 rounded-2xl p-4 focus:ring-2 focus:ring-blue-500 focus:outline-none">

            </div>

            <div>

                <label class="block mb-2 font-medium">
                    Pilih Dokter
                </label>

                <select name="doctor_id"
                        required
                        class="w-full border border-gray-300 rounded-2xl p-4 focus:ring-2 focus:ring-blue-500 focus:outline-none">

                    <option value="">
                        -- Pilih Dokter --
                    </option>

                    @foreach($doctors as $doctor)

                    <option value="{{ $doctor->id }}">
                        {{ $doctor->name }} - {{ $doctor->specialist }}
                    </option>

                    @endforeach

                </select>

            </div>

            <div class="flex gap-4 pt-4">

                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-4 rounded-2xl shadow-lg transition">
                    Simpan Antrian
                </button>

                <a href="/queues"
                   class="bg-gray-300 hover:bg-gray-400 px-8 py-4 rounded-2xl transition">
                    Kembali
                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>