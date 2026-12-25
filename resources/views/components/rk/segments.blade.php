@props(['segments'])

<div class="rk-reveal flex h-8 gap-1">
    @foreach ($segments as $segment)
        <div class="rk-tip rounded-md {{ $segment['class'] }}" style="flex: {{ $segment['value'] }}" tabindex="0" data-tip="{{ $segment['label'] }}: {{ number_format($segment['value']) }}" aria-label="{{ $segment['label'] }}: {{ number_format($segment['value']) }}"></div>
    @endforeach
</div>
