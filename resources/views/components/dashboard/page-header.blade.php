@props([
    'title',
    'description' => null,
    'icon' => 'fa-solid fa-layer-group',
    'buttonText' => null,
    'buttonAction' => null,
])

<div class='bg-white border border-slate-200 rounded-3xl p-6 shadow-sm'>

    <div class='flex items-start justify-between gap-6'>

        <div class='flex items-start gap-4'>

            <div
                class='w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-600 to-blue-600 flex items-center justify-center shadow-lg shadow-indigo-100 flex-shrink-0'>
                <i class='{{ $icon }} text-white text-xl'></i>
            </div>

            <div>

                <h2 class='text-2xl font-bold text-slate-800'>
                    {{ $title }}
                </h2>

                @if ($description)
                    <p class='text-sm text-slate-500 mt-2'>
                        {{ $description }}
                    </p>
                @endif

            </div>

        </div>

        @if ($buttonText && $buttonAction)
            <button type='button' @click="{{ $buttonAction }}"
                class='inline-flex cursor-pointer items-center gap-2 px-5 py-3 rounded-2xl bg-gradient-to-r from-indigo-600 to-blue-600 text-white text-sm font-semibold shadow-lg shadow-indigo-100 hover:scale-[1.02] transition duration-200'>
                <i class='fa-solid fa-plus'></i>

                <span>
                    {{ $buttonText }}
                </span>
            </button>
        @endif
    </div>

</div>
