@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-3 border-l-4 border-indigo-400 text-start text-base font-medium text-white bg-slate-800 focus:outline-none focus:text-white focus:bg-slate-900 focus:border-indigo-700 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-3 border-l-4 border-transparent text-start text-base font-medium text-slate-200 hover:text-white hover:bg-slate-800 hover:border-slate-400 focus:outline-none focus:text-white focus:bg-slate-900 focus:border-slate-400 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
