@props([
    'colspan' => 1,
    'message' => 'Data tidak tersedia',
    'icon' => 'fa-solid fa-box-open',
])

<tr>

    <td colspan='{{ $colspan }}' class='px-6 py-20'>

        <div class='flex flex-col items-center justify-center text-center'>

            <div class='relative flex items-center justify-center'>

                <!-- OUTER RING -->
                <div
                    class='w-28 h-28 rounded-full bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center border border-slate-200 shadow-sm'>

                    <!-- INNER -->
                    <div
                        class='w-20 h-20 rounded-3xl bg-white border border-slate-100 flex items-center justify-center shadow-md'>
                        <i class='{{ $icon }} text-3xl text-slate-400'></i>
                    </div>

                </div>

                <!-- DOT -->
                <div class='absolute -bottom-1 w-3 h-3 rounded-full bg-indigo-500 shadow-lg shadow-indigo-200'></div>

            </div>

            <div class='mt-6 space-y-1'>

                <h3 class='text-base font-semibold text-slate-700'>
                    Belum Ada Data
                </h3>

                <p class='text-sm text-slate-500'>
                    {{ $message }}
                </p>

            </div>

        </div>

    </td>

</tr>
