@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-[#17383A]']) }}>
    {{ $value ?? $slot }}
</label>
