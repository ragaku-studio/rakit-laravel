@props(['value'])

{{-- Counts the first number inside the value up from zero, keeping prefix, suffix and separators. --}}
<span
    x-data="{
        text: @js((string) $value),
        init() {
            const final = this.text
            const match = final.match(/\d[\d,]*(\.\d+)?/)

            if (! match || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return

            const target = parseFloat(match[0].replaceAll(',', ''))
            const digits = match[1] ? match[1].length - 1 : 0
            const started = performance.now()
            const step = (now) => {
                const progress = Math.min(1, (now - started) / 900)
                const current = (target * (1 - Math.pow(1 - progress, 3))).toLocaleString('en-US', { minimumFractionDigits: digits, maximumFractionDigits: digits, useGrouping: match[0].includes(',') })
                this.text = progress < 1 ? final.replace(match[0], current) : final
                if (progress < 1) requestAnimationFrame(step)
            }

            requestAnimationFrame(step)
        },
    }"
    x-text="text"
    {{ $attributes }}
>{{ $value }}</span>
