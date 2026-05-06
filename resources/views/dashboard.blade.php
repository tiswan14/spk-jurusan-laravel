<x-app-layout>

    <x-slot name="header">

        <!-- WELCOME BOX -->
        <div
            class='relative overflow-hidden rounded-3xl bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900 p-6 shadow-xl'>

            <!-- BLUR -->
            <div class='absolute top-0 right-0 w-52 h-52 bg-red-500/10 rounded-full blur-3xl'>
            </div>

            <div class='relative flex items-center justify-between'>

                <!-- TEXT -->
                <div>

                    <p class='text-sm text-slate-300'>
                        Dashboard Admin
                    </p>

                    <h1 class='text-3xl font-bold text-white mt-1'>
                        Selamat Datang, {{ $user->name }}
                    </h1>

                    <p class='text-sm text-slate-400 mt-2'>
                        Sistem Pendukung Keputusan Jurusan
                    </p>

                </div>

                <!-- ICON -->
                <div
                    class='hidden md:flex w-16 h-16 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-sm items-center justify-center'>

                    <i class='fa-solid fa-chart-pie text-white text-2xl'></i>

                </div>

            </div>

        </div>

    </x-slot>

    <!-- CONTENT -->
    <div class='grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6'>

        <!-- STUDENT -->
        <div class='bg-white rounded-3xl p-6 shadow-sm border border-slate-100'>

            <div class='flex items-center justify-between'>

                <div>

                    <p class='text-sm text-slate-500'>
                        Total Siswa
                    </p>

                    <h3 class='text-3xl font-bold text-slate-800 mt-2'>
                        120
                    </h3>

                </div>

                <div class='w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center'>
                    <i class='fa-solid fa-users text-blue-600 text-xl'></i>
                </div>

            </div>

        </div>

        <!-- MAJOR -->
        <div class='bg-white rounded-3xl p-6 shadow-sm border border-slate-100'>

            <div class='flex items-center justify-between'>

                <div>

                    <p class='text-sm text-slate-500'>
                        Total Jurusan
                    </p>

                    <h3 class='text-3xl font-bold text-slate-800 mt-2'>
                        5
                    </h3>

                </div>

                <div class='w-14 h-14 rounded-2xl bg-indigo-100 flex items-center justify-center'>
                    <i class='fa-solid fa-graduation-cap text-indigo-600 text-xl'></i>
                </div>

            </div>

        </div>

        <!-- QUESTION -->
        <div class='bg-white rounded-3xl p-6 shadow-sm border border-slate-100'>

            <div class='flex items-center justify-between'>

                <div>

                    <p class='text-sm text-slate-500'>
                        Total Pertanyaan
                    </p>

                    <h3 class='text-3xl font-bold text-slate-800 mt-2'>
                        25
                    </h3>

                </div>

                <div class='w-14 h-14 rounded-2xl bg-emerald-100 flex items-center justify-center'>
                    <i class='fa-solid fa-circle-question text-emerald-600 text-xl'></i>
                </div>

            </div>

        </div>

        <!-- ANSWER -->
        <div class='bg-white rounded-3xl p-6 shadow-sm border border-slate-100'>

            <div class='flex items-center justify-between'>

                <div>

                    <p class='text-sm text-slate-500'>
                        Total Jawaban
                    </p>

                    <h3 class='text-3xl font-bold text-slate-800 mt-2'>
                        320
                    </h3>

                </div>

                <div class='w-14 h-14 rounded-2xl bg-amber-100 flex items-center justify-center'>
                    <i class='fa-solid fa-comments text-amber-600 text-xl'></i>
                </div>

            </div>

        </div>

        <!-- WEIGHT -->
        <div class='bg-white rounded-3xl p-6 shadow-sm border border-slate-100'>

            <div class='flex items-center justify-between'>

                <div>

                    <p class='text-sm text-slate-500'>
                        Total Bobot
                    </p>

                    <h3 class='text-3xl font-bold text-slate-800 mt-2'>
                        15
                    </h3>

                </div>

                <div class='w-14 h-14 rounded-2xl bg-rose-100 flex items-center justify-center'>
                    <i class='fa-solid fa-scale-balanced text-rose-600 text-xl'></i>
                </div>

            </div>

        </div>

        <!-- USER -->
        <div class='bg-white rounded-3xl p-6 shadow-sm border border-slate-100'>

            <div class='flex items-center justify-between'>

                <div>

                    <p class='text-sm text-slate-500'>
                        Total User
                    </p>

                    <h3 class='text-3xl font-bold text-slate-800 mt-2'>
                        8
                    </h3>

                </div>

                <div class='w-14 h-14 rounded-2xl bg-slate-100 flex items-center justify-center'>
                    <i class='fa-solid fa-user text-slate-700 text-xl'></i>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
