<form :action="`/dashboard/kriteria/${selectedCriterion.id}`" method='POST' class='space-y-5'>
    @csrf
    @method('PUT')

    <!-- KODE -->
    <div>

        <label class='text-sm font-semibold text-slate-700'>
            Kode Kriteria
        </label>

        <input type='text' name='code' x-model="selectedCriterion.code" :value="selectedCriterion.code"
            placeholder='Contoh: C1'
            class='w-full mt-2 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200'>

    </div>

    <!-- NAMA -->
    <div>

        <label class='text-sm font-semibold text-slate-700'>
            Nama Kriteria
        </label>

        <input type='text' name='name' x-model="selectedCriterion.name" :value="selectedCriterion.name"
            placeholder='Masukkan nama kriteria'
            class='w-full mt-2 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200'>

    </div>

    <!-- DESKRIPSI -->
    <div>

        <label class='text-sm font-semibold text-slate-700'>
            Deskripsi
        </label>

        <textarea name='description' rows='4' x-model="selectedCriterion.description"
            x-text="selectedCriterion.description" placeholder='Masukkan deskripsi kriteria'
            class='w-full mt-2 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200 resize-none'></textarea>

    </div>

    <!-- BOBOT & TIPE -->
    <div class='grid grid-cols-1 md:grid-cols-2 gap-5'>

        <!-- BOBOT -->
        <div>

            <label class='text-sm font-semibold text-slate-700'>
                Bobot
            </label>

            <input type='number' step='0.01' name='weight' x-model="selectedCriterion.weight"
                :value="selectedCriterion.weight" placeholder='Contoh: 30'
                class='w-full mt-2 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200'>

        </div>

        <!-- TIPE -->
        <div>

            <label class='text-sm font-semibold text-slate-700'>
                Tipe
            </label>

            <select name='type' x-model="selectedCriterion.type"
                class='w-full mt-2 px-4 py-3 rounded-2xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition duration-200'>

                <option value=''>
                    Pilih tipe
                </option>

                <option value='benefit'>
                    Benefit
                </option>

                <option value='cost'>
                    Cost
                </option>

            </select>

        </div>

    </div>

    <!-- BUTTON -->
    <div class='flex justify-end pt-4'>

        <button type='submit'
            class='inline-flex items-center gap-2 px-6 py-3 rounded-2xl bg-gradient-to-r from-amber-500 to-orange-500 text-white text-sm font-semibold shadow-lg shadow-amber-100 hover:scale-[1.02] transition duration-200'>
            <i class='fa-solid fa-pen-to-square'></i>

            <span>
                Update Kriteria
            </span>
        </button>

    </div>

</form>
