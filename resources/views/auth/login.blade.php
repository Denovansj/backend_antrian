<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - MediQueue</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen overflow-hidden bg-gradient-to-br from-blue-950 via-slate-900 to-blue-900">

    <!-- Background Blur -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-blue-500 rounded-full blur-3xl opacity-20"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-cyan-400 rounded-full blur-3xl opacity-20"></div>

    <div class="relative z-10 min-h-screen flex items-center justify-center p-6">

        <div class="w-full max-w-6xl bg-white/10 backdrop-blur-2xl border border-white/20 rounded-[40px] shadow-2xl overflow-hidden grid md:grid-cols-2">

            <!-- LEFT SIDE -->
            <div class="hidden md:flex flex-col justify-center p-16 text-white relative overflow-hidden">

                <div class="absolute inset-0 bg-gradient-to-br from-blue-700/40 to-cyan-500/20"></div>

                <div class="relative z-10">

                    <div class="flex items-center gap-4 mb-10">

                        <div class="bg-white text-blue-900 w-20 h-20 rounded-3xl flex items-center justify-center text-4xl shadow-2xl">
                            🏥
                        </div>

                        <div>
                            <h1 class="text-5xl font-extrabold tracking-wide">
                                MediQueue
                            </h1>

                            <p class="text-blue-100 mt-2 text-lg">
                                Smart Clinic Queue System
                            </p>
                        </div>

                    </div>

                    <h2 class="text-5xl font-black leading-tight">
                        Modern Healthcare <br>
                        Management Platform
                    </h2>

                    <p class="mt-8 text-blue-100 text-lg leading-relaxed max-w-lg">
                        Kelola antrian pasien, jadwal dokter, dan monitoring klinik secara realtime dengan sistem modern berbasis web.
                    </p>

                    <!-- Features -->
                    <div class="mt-12 space-y-5">

                        <div class="flex items-center gap-4">
                            <div class="bg-white/20 w-12 h-12 rounded-2xl flex items-center justify-center">
                                ⚡
                            </div>

                            <div>
                                <h3 class="font-bold text-lg">
                                    Realtime Queue
                                </h3>

                                <p class="text-blue-100 text-sm">
                                    Monitoring antrian realtime
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="bg-white/20 w-12 h-12 rounded-2xl flex items-center justify-center">
                                📊
                            </div>

                            <div>
                                <h3 class="font-bold text-lg">
                                    Smart Dashboard
                                </h3>

                                <p class="text-blue-100 text-sm">
                                    Statistik klinik modern
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-4">
                            <div class="bg-white/20 w-12 h-12 rounded-2xl flex items-center justify-center">
                                🔒
                            </div>

                            <div>
                                <h3 class="font-bold text-lg">
                                    Multi Role Security
                                </h3>

                                <p class="text-blue-100 text-sm">
                                    Admin & patient authentication
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

            <!-- RIGHT SIDE -->
            <div class="bg-white p-10 md:p-16 flex flex-col justify-center">

                <div class="md:hidden flex items-center gap-3 mb-10">

                    <div class="bg-blue-900 text-white w-14 h-14 rounded-2xl flex items-center justify-center text-2xl">
                        🏥
                    </div>

                    <div>
                        <h1 class="text-3xl font-extrabold text-blue-900">
                            MediQueue
                        </h1>

                        <p class="text-gray-500 text-sm">
                            Smart Clinic System
                        </p>
                    </div>

                </div>

                <div>

                    <h2 class="text-5xl font-black text-gray-800">
                        Welcome Back
                    </h2>

                    <p class="text-gray-500 mt-4 text-lg">
                        Login untuk mengakses dashboard MediQueue
                    </p>

                </div>

                <!-- FORM -->
                <form method="POST"
                      action="{{ route('login') }}"
                      class="mt-12 space-y-6">

                    @csrf

                    <!-- EMAIL -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Email Address
                        </label>

                        <input type="email"
                               name="email"
                               required
                               autofocus
                               class="w-full border border-gray-300 rounded-2xl p-5 focus:ring-4 focus:ring-blue-200 focus:border-blue-500 outline-none transition">

                    </div>

                    <!-- PASSWORD -->
                    <div>

                        <label class="block text-sm font-semibold text-gray-700 mb-3">
                            Password
                        </label>

                        <input type="password"
                               name="password"
                               required
                               class="w-full border border-gray-300 rounded-2xl p-5 focus:ring-4 focus:ring-blue-200 focus:border-blue-500 outline-none transition">

                    </div>

                    <!-- REMEMBER -->
                    <div class="flex items-center justify-between">

                        <label class="flex items-center gap-3 text-gray-600">

                            <input type="checkbox"
                                   name="remember"
                                   class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">

                            Remember me

                        </label>

                        <a href="#"
                           class="text-blue-700 font-semibold hover:underline">
                            Forgot password?
                        </a>

                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-900 to-blue-700 hover:from-blue-800 hover:to-blue-600 text-white py-5 rounded-2xl font-bold text-lg shadow-xl transition duration-300">

                        Login to Dashboard

                    </button>

                    <!-- REGISTER -->
                    <p class="text-center text-gray-500 text-lg mt-8">

                        Don't have an account?

                        <a href="/register"
                           class="text-blue-700 font-bold hover:underline">
                            Register
                        </a>

                    </p>

                </form>

            </div>

        </div>

    </div>

</body>
</html>