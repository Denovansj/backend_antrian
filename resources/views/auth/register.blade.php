<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - MediQueue</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gradient-to-br from-blue-950 via-blue-900 to-slate-900 flex items-center justify-center p-6">

<div class="w-full max-w-6xl bg-white rounded-[40px] shadow-2xl overflow-hidden grid md:grid-cols-2">

    <!-- LEFT SIDE -->
    <div class="bg-blue-900 text-white p-12 flex flex-col justify-center relative overflow-hidden">

        <div class="absolute top-0 right-0 w-72 h-72 bg-blue-700 rounded-full blur-3xl opacity-30"></div>

        <div class="relative z-10">

            <h1 class="text-5xl font-extrabold leading-tight">
                🏥 MediQueue
            </h1>

            <p class="mt-6 text-blue-200 text-lg leading-relaxed">
                Sistem antrian klinik online modern untuk membantu pelayanan pasien menjadi lebih cepat, efisien, dan profesional.
            </p>

            <div class="mt-12 space-y-5">

                <div class="flex items-center gap-4 bg-white/10 p-4 rounded-2xl backdrop-blur-sm">
                    <span class="text-2xl">⚡</span>
                    <div>
                        <h3 class="font-bold text-lg">
                            Realtime Queue
                        </h3>

                        <p class="text-blue-200 text-sm">
                            Monitoring antrian secara langsung
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4 bg-white/10 p-4 rounded-2xl backdrop-blur-sm">
                    <span class="text-2xl">📊</span>
                    <div>
                        <h3 class="font-bold text-lg">
                            Smart Dashboard
                        </h3>

                        <p class="text-blue-200 text-sm">
                            Dashboard modern multi role
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-4 bg-white/10 p-4 rounded-2xl backdrop-blur-sm">
                    <span class="text-2xl">🔐</span>
                    <div>
                        <h3 class="font-bold text-lg">
                            Secure Authentication
                        </h3>

                        <p class="text-blue-200 text-sm">
                            Sistem login aman dan cepat
                        </p>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- RIGHT SIDE -->
    <div class="p-12 flex flex-col justify-center">

        <div>

            <h2 class="text-4xl font-extrabold text-gray-800">
                Create Account
            </h2>

            <p class="text-gray-500 mt-3 text-lg">
                Register akun MediQueue untuk memulai
            </p>

        </div>

        <form method="POST"
              action="{{ route('register') }}"
              class="mt-10 space-y-6">

            @csrf

            <!-- NAME -->
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Full Name
                </label>

                <input type="text"
                       name="name"
                       required
                       class="w-full border border-gray-300 rounded-2xl p-4 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">

            </div>

            <!-- EMAIL -->
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Email Address
                </label>

                <input type="email"
                       name="email"
                       required
                       class="w-full border border-gray-300 rounded-2xl p-4 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">

            </div>

            <!-- ROLE -->
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Register As
                </label>

                <select name="role"
                        required
                        class="w-full border border-gray-300 rounded-2xl p-4 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">

                    <option value="">
                        -- Select Role --
                    </option>

                    <option value="admin">
                        Admin
                    </option>

                    <option value="doctor">
                        Doctor
                    </option>

                    <option value="patient">
                        Patient
                    </option>

                </select>

            </div>

            <!-- PASSWORD -->
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Password
                </label>

                <input type="password"
                       name="password"
                       required
                       class="w-full border border-gray-300 rounded-2xl p-4 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">

            </div>

            <!-- CONFIRM PASSWORD -->
            <div>

                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Confirm Password
                </label>

                <input type="password"
                       name="password_confirmation"
                       required
                       class="w-full border border-gray-300 rounded-2xl p-4 focus:ring-2 focus:ring-blue-500 focus:outline-none transition">

            </div>

            <!-- BUTTON -->
            <button type="submit"
                    class="w-full bg-blue-900 hover:bg-blue-800 text-white py-4 rounded-2xl font-bold text-lg shadow-lg hover:shadow-xl transition duration-300">

                Register Account

            </button>

            <!-- LOGIN -->
            <p class="text-center text-gray-500 mt-6">

                Already have an account?

                <a href="/login"
                   class="text-blue-700 font-bold hover:underline">
                    Login Here
                </a>

            </p>

        </form>

    </div>

</div>

</body>
</html>