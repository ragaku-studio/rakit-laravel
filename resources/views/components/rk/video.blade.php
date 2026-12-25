@props(['src' => null, 'label' => 'Video'])

{{-- Give it an embed URL to show a player; without one it renders a branded placeholder. --}}
<div {{ $attributes->class(['relative w-full overflow-hidden rounded-xl']) }}>
    @if ($src)
        <iframe src="{{ $src }}" title="{{ $label }}" class="absolute inset-0 h-full w-full" loading="lazy" allowfullscreen></iframe>
    @else
        <x-rk.art motif="tumbuh" class="absolute inset-0" />
        <p class="absolute inset-x-0 bottom-3 text-center text-xs text-white/80">Isi prop <code>src</code> dengan URL embed video.</p>
    @endif
</div>
