@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-[#9FC0BD] bg-white/10 py-2 ps-3 pe-4 text-start text-base font-semibold text-white focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full border-l-4 border-transparent py-2 ps-3 pe-4 text-start text-base font-medium text-white/75 hover:border-[#9FC0BD]/70 hover:bg-white/5 hover:text-white focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
