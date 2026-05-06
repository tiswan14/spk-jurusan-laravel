@props(['title', 'subtitle', 'icon'])

<div class='mb-10 text-center'>

    <div
        class='w-16 h-16 bg-linear-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-lg'>
        <i class='fa-solid {{ $icon }} text-3xl text-white'></i>
    </div>

    <h2 class='text-3xl font-bold bg-linear-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent'>
        {{ $title }}
    </h2>

    <p class='text-slate-500 mt-2 text-sm font-medium'>
        {{ $subtitle }}
    </p>

</div>
