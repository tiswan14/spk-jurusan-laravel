<aside class='fixed top-0 left-0 z-40 w-72 h-screen bg-white border-r border-slate-200 shadow-sm'>

    <div class='flex flex-col h-full'>

        <!-- LOGO -->
        <div class='h-20 flex items-center px-6 border-b border-slate-100'>

            <div
                class='w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-600 flex items-center justify-center shadow-lg shadow-indigo-200'>
                <i class='fa-solid fa-compass text-white text-xl'></i>
            </div>

            <div class='ml-4'>

                <h1 class='text-lg font-bold text-slate-800 leading-tight'>
                    SPK Jurusan
                </h1>

                <p class='text-xs text-slate-500'>
                    Decision Support System
                </p>

            </div>

        </div>



        <!-- MENU -->
        <div class='flex-1 overflow-y-auto px-4 py-5'>

            <p class='px-3 mb-3 text-xs font-semibold tracking-wider text-slate-400 uppercase'>
                Main Menu
            </p>

            <nav class='space-y-2'>

                <!-- DASHBOARD -->
                <a href='{{ route('dashboard') }}'
                    class='flex items-center px-4 py-3 rounded-2xl text-sm font-medium transition duration-200
            {{ request()->routeIs('dashboard')
                ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-lg shadow-indigo-100'
                : 'text-slate-600 hover:bg-slate-100' }}'>
                    <i class='fa-solid fa-chart-pie text-base'></i>

                    <span class='ml-3'>
                        Dashboard
                    </span>
                </a>

                <!-- DATA SISWA -->
                <a href='{{ route('dashboard.siswa.index') }}'
                    class='flex items-center px-4 py-3 rounded-2xl text-sm font-medium transition duration-200
            {{ request()->routeIs('dashboard.siswa.*')
                ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-lg shadow-indigo-100'
                : 'text-slate-600 hover:bg-slate-100' }}'>
                    <i class='fa-solid fa-users text-base'></i>

                    <span class='ml-3'>
                        Data Siswa
                    </span>
                </a>

                <!-- KRITERIA -->
                <a href='{{ route('dashboard.kriteria.index') }}'
                    class='flex items-center px-4 py-3 rounded-2xl text-sm font-medium transition duration-200
            {{ request()->routeIs('dashboard.kriteria.*')
                ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-lg shadow-indigo-100'
                : 'text-slate-600 hover:bg-slate-100' }}'>
                    <i class='fa-solid fa-list-check text-base'></i>

                    <span class='ml-3'>
                        Kriteria
                    </span>
                </a>

                <!-- PENILAIAN -->
                <a href='#'
                    class='flex items-center px-4 py-3 rounded-2xl text-sm font-medium transition duration-200
            {{ request()->routeIs('dashboard.penilaian.*')
                ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-lg shadow-indigo-100'
                : 'text-slate-600 hover:bg-slate-100' }}'>
                    <i class='fa-solid fa-clipboard-check text-base'></i>

                    <span class='ml-3'>
                        Penilaian
                    </span>
                </a>

                <!-- HASIL -->
                <a href='#'
                    class='flex items-center px-4 py-3 rounded-2xl text-sm font-medium transition duration-200
            {{ request()->routeIs('dashboard.hasil.*')
                ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-lg shadow-indigo-100'
                : 'text-slate-600 hover:bg-slate-100' }}'>
                    <i class='fa-solid fa-chart-line text-base'></i>

                    <span class='ml-3'>
                        Hasil SPK
                    </span>
                </a>

                <!-- LAPORAN -->
                <a href='#'
                    class='flex items-center px-4 py-3 rounded-2xl text-sm font-medium transition duration-200
            {{ request()->routeIs('dashboard.laporan.*')
                ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-lg shadow-indigo-100'
                : 'text-slate-600 hover:bg-slate-100' }}'>
                    <i class='fa-solid fa-file-lines text-base'></i>

                    <span class='ml-3'>
                        Laporan
                    </span>
                </a>

            </nav>

        </div>

        <!-- FOOTER -->
        <div class='border-t border-slate-100'>

            <!-- PROFILE -->
            <div class='px-6 py-5 border-b border-slate-100'>

                <div class='flex items-center'>

                    <div class='w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center'>
                        <i class='fa-solid fa-user text-slate-500'></i>
                    </div>

                    <div class='ml-3'>

                        <h2 class='text-sm font-semibold text-slate-800'>
                            {{ Auth::user()->name }}
                        </h2>

                        <p class='text-xs text-slate-500 capitalize'>
                            {{ Auth::user()->role }}
                        </p>

                    </div>

                </div>

            </div>

            <!-- LOGOUT -->
            <div class='p-4'>

                <form method='POST' action='{{ route('logout') }}'>
                    @csrf

                    <button type='submit'
                        class='w-full flex items-center justify-center px-4 py-3 rounded-2xl bg-red-50 text-red-600 hover:bg-red-100 transition duration-200 text-sm font-semibold'>
                        <i class='fa-solid fa-right-from-bracket'></i>

                        <span class='ml-2'>
                            Logout
                        </span>
                    </button>

                </form>

            </div>

        </div>

    </div>

</aside>
