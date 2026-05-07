 <x-dashboard.modal name="openCreateModal" title="Tambah Kriteria">

     <form action='{{ route('dashboard.kriteria.store') }}' method='POST' class='space-y-5'>

         @csrf

         <!-- KODE -->
         <div>

             <label class='text-sm font-semibold text-slate-700'>
                 Kode Kriteria
             </label>

             <input type='text' name='code' value='{{ old('code') }}' placeholder='Contoh: C1'
                 class='w-full mt-2 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200'>

             @error('code')
                 <p class='mt-2 text-sm text-red-500'>
                     {{ $message }}
                 </p>
             @enderror

         </div>

         <!-- NAMA -->
         <div>

             <label class='text-sm font-semibold text-slate-700'>
                 Nama Kriteria
             </label>

             <input type='text' name='name' value='{{ old('name') }}' placeholder='Masukkan nama kriteria'
                 class='w-full mt-2 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200'>

             @error('name')
                 <p class='mt-2 text-sm text-red-500'>
                     {{ $message }}
                 </p>
             @enderror

         </div>

         <!-- DESKRIPSI -->
         <div>

             <label class='text-sm font-semibold text-slate-700'>
                 Deskripsi
             </label>

             <textarea name='description' rows='4' placeholder='Masukkan deskripsi kriteria'
                 class='w-full mt-2 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200 resize-none'>{{ old('description') }}</textarea>

             @error('description')
                 <p class='mt-2 text-sm text-red-500'>
                     {{ $message }}
                 </p>
             @enderror

         </div>

         <!-- BOBOT & TIPE -->
         <div class='grid grid-cols-1 md:grid-cols-2 gap-5'>

             <!-- BOBOT -->
             <div>

                 <label class='text-sm font-semibold text-slate-700'>
                     Bobot
                 </label>

                 <input type='number' step='0.01' name='weight' value='{{ old('weight') }}'
                     placeholder='Contoh: 30'
                     class='w-full mt-2 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200'>

                 @error('weight')
                     <p class='mt-2 text-sm text-red-500'>
                         {{ $message }}
                     </p>
                 @enderror

             </div>

             <!-- TIPE -->
             <div>

                 <label class='text-sm font-semibold text-slate-700'>
                     Tipe
                 </label>

                 <select name='type'
                     class='w-full mt-2 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200'>

                     <option value=''>
                         Pilih tipe
                     </option>

                     <option value='benefit' @selected(old('type') === 'benefit')>
                         Benefit
                     </option>

                     <option value='cost' @selected(old('type') === 'cost')>
                         Cost
                     </option>

                 </select>

                 @error('type')
                     <p class='mt-2 text-sm text-red-500'>
                         {{ $message }}
                     </p>
                 @enderror

             </div>

         </div>

         <!-- BUTTON -->
         <div class='flex justify-end pt-4'>

             <button type='submit'
                 class='inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-indigo-600 to-blue-600 text-white text-sm font-semibold shadow-lg shadow-indigo-100 hover:scale-[1.02] transition duration-200'>
                 <i class='fa-solid fa-floppy-disk'></i>

                 <span>
                     Simpan Kriteria
                 </span>
             </button>

         </div>

     </form>
 </x-dashboard.modal>
