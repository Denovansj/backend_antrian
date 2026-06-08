<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Antrian</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <meta http-equiv="refresh" content="5">
</head>

<body class="bg-gradient-to-br from-blue-900 to-slate-900 min-h-screen text-white flex items-center justify-center">

<div class="text-center">

    <h1 class="text-6xl font-bold mb-10">
        MediQueue
    </h1>

    <p class="text-2xl text-blue-200 mb-5">
        Nomor Antrian Saat Ini
    </p>

    <div class="bg-white text-blue-900 px-20 py-16 rounded-[40px] shadow-2xl">

        <h2 class="text-9xl font-extrabold">
            {{ $currentQueue ? $currentQueue->queue_number : '-' }}
        </h2>

    </div>

    <p class="mt-8 text-3xl">
        {{ $currentQueue ? $currentQueue->patient_name : 'Belum ada antrian dipanggil' }}
    </p>

</div>

</body>
</html>