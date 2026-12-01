@props(['variant' => 'default'])

@php($jakartaNow = now('Asia/Jakarta'))

<span
    data-jakarta-clock
    {{ $attributes->merge([
        'class' => $variant === 'virtulab'
            ? 'inline-flex items-center gap-1.5 rounded-full border border-white/90 bg-white/80 px-3 py-1.5 shadow-[0_4px_12px_rgba(16,46,48,0.06)] backdrop-blur-md'
            : 'inline-flex items-center gap-1.5 rounded-full border border-[#d4e4de] bg-white/90 px-3 py-1.5 shadow-xs',
    ]) }}
>
    <i class="vl-icon vl-icon-clock text-[13px] text-[#2c7e6d]" aria-hidden="true"></i>
    <time
        data-jakarta-time
        datetime="{{ $jakartaNow->toIso8601String() }}"
        class="font-['JetBrains_Mono'] text-[11px] font-bold tracking-wide text-[#18343a] tabular-nums"
    >{{ $jakartaNow->format('H:i:s') }}</time>
    <span class="text-[10px] font-bold tracking-wider text-[#5a7475]">WIB</span>
</span>
