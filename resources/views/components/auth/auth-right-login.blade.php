 <div class='w-full lg:w-1/2 flex items-center justify-center p-6 bg-linear-to-br from-slate-50 to-slate-100'>

     <div class='w-full max-w-lg bg-white/80 backdrop-blur-sm p-8 rounded-2xl shadow-2xl border border-white/20'
         style="box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);">

         <!-- HEADER -->
         <div class='mb-8 text-center'>

             <!-- ICON -->
             <div
                 class='w-16 h-16 bg-gradient-to-br from-indigo-600 to-blue-600 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg shadow-indigo-200'>
                 <i class='fa-solid fa-compass text-2xl text-white'></i>
             </div>

             <!-- TITLE -->
             <h2 class='text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent'>
                 Masuk Akun
             </h2>

             <!-- SUBTITLE -->
             <p class='text-slate-500 mt-2 text-md leading-relaxed max-w-xs mx-auto'>

                 Silakan login menggunakan email dan password
                 yang telah terdaftar.

             </p>

         </div>

         <!-- SESSION -->
         <x-auth-session-status class='mb-4' :status="session('status')" />

         <!-- FORM -->
         <form method='POST' action='{{ route('login') }}' class='space-y-5'>
             @csrf

             <!-- EMAIL -->
             <div>

                 <x-input-label for='email' :value="__('Email')"
                     class='text-slate-700 text-sm font-semibold mb-1 block' />

                 <div class='relative mt-1'>

                     <div class='absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 pointer-events-none'>
                         <i class='fa-solid fa-envelope text-sm'></i>
                     </div>

                     <x-text-input id='email'
                         class='block w-full pl-11 pr-4 py-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 transition-all duration-200 outline-none'
                         type='email' name='email' :value="old('email')" required autofocus autocomplete='username'
                         placeholder='email@contoh.com' />

                 </div>

                 <x-input-error :messages="$errors->get('email')" class='mt-1 text-xs' />

             </div>

             <!-- PASSWORD -->
             <div>

                 <x-input-label for='password' :value="__('Password')"
                     class='text-slate-700 text-sm font-semibold mb-1 block' />

                 <div class='relative mt-1'>

                     <div class='absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 pointer-events-none'>
                         <i class='fa-solid fa-lock text-sm'></i>
                     </div>

                     <x-text-input id='password'
                         class='block w-full pl-11 pr-4 py-3 rounded-xl border-slate-200 bg-slate-50/50 focus:bg-white focus:border-indigo-400 focus:ring-2 focus:ring-indigo-200 transition-all duration-200 outline-none'
                         type='password' name='password' required autocomplete='current-password'
                         placeholder='••••••••' />

                 </div>

                 <x-input-error :messages="$errors->get('password')" class='mt-1 text-xs' />

             </div>

             <!-- REMEMBER & FORGOT -->
             <div class='flex items-center justify-between text-sm'>

                 @if (Route::has('password.request'))
                     <a href='{{ route('password.request') }}'
                         class='text-indigo-600 hover:text-indigo-700 font-semibold text-sm transition-colors'>
                         Lupa password?
                     </a>
                 @endif

             </div>

             <!-- BUTTON -->
             <button type='submit'
                 class='w-full bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 text-white font-bold py-3.5 rounded-xl transition-all duration-300 shadow-md hover:shadow-xl transform hover:-translate-y-0.5'>
                 <i class='fa-solid fa-arrow-right-to-bracket mr-2'></i>
                 Masuk
             </button>

             <!-- REGISTER -->
             <div class='pt-6 border-t border-slate-200 text-center text-sm text-slate-500'>

                 Belum punya akun?

                 <a href='{{ route('register') }}'
                     class='text-indigo-600 hover:text-indigo-700 font-bold ml-1 transition-colors'>
                     Daftar sekarang
                 </a>

             </div>

         </form>

     </div>

 </div>
