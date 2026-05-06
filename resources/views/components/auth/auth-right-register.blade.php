<div class='w-full lg:w-1/2 flex items-center justify-center px-6 py-4 bg-gradient-to-br from-slate-50 to-slate-100'>

    <div class='w-full max-w-lg bg-white/80 backdrop-blur-sm p-6 rounded-2xl shadow-2xl border border-white/20'>

        <!-- HEADER -->
        <div class='mb-6 text-center'>

            <!-- ICON -->
            <div
                class='w-16 h-16 bg-gradient-to-br from-indigo-600 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-indigo-200'>
                <i class='fa-solid fa-user-graduate text-2xl text-white'></i>
            </div>

            <!-- TITLE -->
            <h2 class='text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent'>
                Daftar Akun
            </h2>

            <!-- SUBTITLE -->
            <p class='text-slate-500 mt-2 text-sm leading-relaxed max-w-xs mx-auto'>

                Lengkapi informasi akun Anda untuk melanjutkan
                proses pendaftaran ke sistem.

            </p>

        </div>

        <!-- FORM -->
        <form method='POST' action='{{ route('register') }}' class='space-y-4'>
            @csrf

            <!-- NAME -->
            <div>

                <x-input-label for='name' :value="__('Nama Lengkap')" class='text-slate-700 text-sm font-semibold' />

                <div class='relative mt-1'>

                    <div class='absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400'>
                        <i class='fa-solid fa-user-astronaut text-sm'></i>
                    </div>

                    <x-text-input id='name'
                        class='block w-full h-11 pl-11 pr-4 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200'
                        type='text' name='name' :value="old('name')" required autofocus autocomplete='name'
                        placeholder='Contoh: Ahmad Santoso' />

                </div>

                <x-input-error :messages="$errors->get('name')" class='mt-1 text-xs' />

            </div>

            <!-- EMAIL -->
            <div>

                <x-input-label for='email' :value="__('Alamat Email')" class='text-slate-700 text-sm font-semibold' />

                <div class='relative mt-1'>

                    <div class='absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400'>
                        <i class='fa-solid fa-at text-sm'></i>
                    </div>

                    <x-text-input id='email'
                        class='block w-full h-11 pl-11 pr-4 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200'
                        type='email' name='email' :value="old('email')" required autocomplete='username'
                        placeholder='contoh@email.com' />

                </div>

                <x-input-error :messages="$errors->get('email')" class='mt-1 text-xs' />

            </div>

            <!-- PASSWORD -->
            <div>

                <x-input-label for='password' :value="__('Kata Sandi')" class='text-slate-700 text-sm font-semibold' />

                <div class='relative mt-1'>

                    <div class='absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400'>
                        <i class='fa-solid fa-key text-sm'></i>
                    </div>

                    <x-text-input id='password'
                        class='block w-full h-11 pl-11 pr-4 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200'
                        type='password' name='password' required autocomplete='new-password'
                        placeholder='Minimal 8 karakter' />

                </div>

                <x-input-error :messages="$errors->get('password')" class='mt-1 text-xs' />

            </div>

            <!-- CONFIRM -->
            <div>

                <x-input-label for='password_confirmation' :value="__('Konfirmasi Kata Sandi')"
                    class='text-slate-700 text-sm font-semibold' />

                <div class='relative mt-1'>

                    <div class='absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400'>
                        <i class='fa-solid fa-check-double text-sm'></i>
                    </div>

                    <x-text-input id='password_confirmation'
                        class='block w-full h-11 pl-11 pr-4 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200'
                        type='password' name='password_confirmation' required autocomplete='new-password'
                        placeholder='Ketik ulang kata sandi' />

                </div>

                <x-input-error :messages="$errors->get('password_confirmation')" class='mt-1 text-xs' />

            </div>

            <!-- BUTTON -->
            <button type='submit'
                class='w-full h-11 bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-semibold rounded-xl transition-all duration-300 shadow-md hover:shadow-xl'>
                <i class='fa-solid fa-arrow-right-to-bracket mr-2'></i>
                Daftar Sekarang
            </button>

            <!-- LOGIN -->
            <div class='pt-4 border-t border-slate-200 text-center text-sm text-slate-500'>

                Sudah punya akun?

                <a href='{{ route('login') }}' class='text-indigo-600 hover:text-indigo-700 font-bold ml-1'>
                    Masuk
                </a>

            </div>

        </form>

    </div>

</div>
