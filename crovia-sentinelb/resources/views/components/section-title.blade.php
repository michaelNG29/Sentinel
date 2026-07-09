@props([
    'eyebrow' => null,
    'title' => 'Titre de section',
    'description' => null,
    'align' => 'left',
])

<div class="space-y-4 text-{{ $align }}">
    @if($eyebrow)
        <p class="text-sm font-semibold uppercase tracking-[0.3em] text-cyan-600">{{ $eyebrow }}</p>
    @endif

    <div class="rounded-[2rem] border border-slate-200/80 bg-slate-950/95 p-6 shadow-[0_30px_90px_-35px_rgba(15,23,42,0.3)] sm:p-8">
        <h2 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">{{ $title }}</h2>
        @if($description)
            <p class="mt-3 max-w-3xl text-sm leading-7 text-slate-300 sm:text-base">{{ $description }}</p>
        @endif
    </div>
</div>
