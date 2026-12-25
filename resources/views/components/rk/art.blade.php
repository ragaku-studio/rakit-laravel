@props(['motif' => 'tumbuh', 'tone' => 'primary'])

{{-- On-brand artwork used wherever a demo needs a picture. --}}
<div {{ $attributes->class([
    'flex items-center justify-center overflow-hidden bg-linear-to-br',
    'from-primary-700 to-primary-950' => $tone === 'primary',
    'from-warning-400 to-warning-700' => $tone === 'warning',
    'from-primary-300 to-primary-600' => $tone === 'soft',
]) }}>
    <img src="{{ asset("images/brand/{$motif}-white.svg") }}" alt="{{ ucfirst($motif) }}" class="h-1/2 max-h-32 w-1/2 object-contain" />
</div>
