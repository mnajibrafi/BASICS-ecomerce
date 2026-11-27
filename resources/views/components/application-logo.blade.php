@if (file_exists(public_path('images/logo.png')))
    <img src="{{ asset('images/logo.png') }}" alt="BASICS" {{ $attributes->merge(['class' => 'w-auto object-contain']) }}>
@else
    <span {{ $attributes->class('inline-flex items-center gap-2 text-current') }} aria-label="BASICS">
        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#9FC0BD] text-sm font-bold text-[#0B3D42]">B</span>
        <span class="text-sm font-bold tracking-[0.22em] text-current">BASICS</span>
    </span>
@endif
