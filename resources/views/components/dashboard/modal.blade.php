@props(['name', 'title', 'icon' => 'fa-solid fa-layer-group'])

<div x-show="{{ $name }}" x-transition.opacity x-cloak
    class='fixed inset-0 z-50 flex items-center justify-center p-4' style='display: none;'>

    <!-- Backdrop -->
    <div class='absolute inset-0 bg-slate-900/40 backdrop-blur-sm' @click="{{ $name }} = false"></div>

    <!-- Modal Container -->
    <div @click.outside="{{ $name }} = false" x-transition:enter="transition-all duration-300 ease-out"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition-all duration-200 ease-in"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-4"
        class='relative w-full max-w-xl rounded-2xl shadow-2xl overflow-hidden'>

        <!-- Premium gradient border -->
        <div class='absolute inset-0 bg-gradient-to-r from-indigo-500 via-purple-500 to-pink-500 rounded-2xl'></div>

        <!-- Modal Content -->
        <div class='relative bg-white rounded-2xl m-[1px]'>

            <!-- HEADER -->
            <div class='flex items-center justify-between px-6 py-5 border-b border-slate-100'>

                <div class='flex items-center gap-4'>

                    <!-- Icon dengan gradient modern -->
                    <div
                        class='w-12 h-12 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-lg shadow-indigo-200'>
                        <i class='{{ $icon }} text-white text-lg'></i>
                    </div>

                    <div>
                        <h2 class='text-xl font-bold text-slate-800'>
                            {{ $title }}
                        </h2>
                        <p class='text-sm text-slate-500 mt-0.5 flex items-center gap-2'>
                            <i class="fa-regular fa-clock text-[10px] text-indigo-400"></i>
                            Kelola data dengan mudah dan cepat
                        </p>
                    </div>

                </div>

                <!-- Close Button -->
                <button type='button' @click="{{ $name }} = false"
                    class='w-10 h-10 rounded-xl bg-slate-100 text-slate-500 hover:bg-red-50 hover:text-red-500 transition-all duration-200 flex items-center justify-center group'>
                    <i class='fa-solid fa-xmark text-lg group-hover:rotate-90 transition-transform duration-200'></i>
                </button>

            </div>

            <!-- BODY -->
            <div class='p-6 bg-gradient-to-br from-white to-slate-50/50'>
                {{ $slot }}
            </div>

            <!-- Optional Footer -->
            @if (isset($footer))
                <div class='px-6 py-4 border-t border-slate-100 bg-slate-50/50 flex justify-end gap-3'>
                    {{ $footer }}
                </div>
            @endif

        </div>
    </div>

</div>
