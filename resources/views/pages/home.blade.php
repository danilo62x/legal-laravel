@php($areas = [
    ['area' => 'civel', 'icon' => 'scale'],
    ['area' => 'trabalhista', 'icon' => 'briefcase'],
    ['area' => 'criminal', 'icon' => 'shield'],
    ['area' => 'tributario', 'icon' => 'percent'],
    ['area' => 'familia', 'icon' => 'users'],
])
@php($differentials = [
    ['key' => 'experience', 'icon' => 'shield-check'],
    ['key' => 'response', 'icon' => 'clock'],
    ['key' => 'transparency', 'icon' => 'eye'],
    ['key' => 'results', 'icon' => 'star'],
])
@php($partners = collect(\App\Support\LeData::lawyers())->where('partner', true)->values()->all())
<x-layout.marketing :pageTitle="$pageTitle ?? null">
    {{-- Hero --}}
    <section class="relative overflow-hidden" x-data>
        <div class="absolute inset-0 -z-10 bg-gradient-to-br from-brand-50 via-white to-white dark:from-gray-900 dark:via-gray-dark dark:to-gray-900"></div>
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 py-20 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-28">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    <x-icon name="landmark" :size="14" /> <span x-text="$t('home.hero.badge')"></span>
                </span>
                <h1 class="mt-5 text-title-md font-bold text-heading sm:text-title-lg" x-text="$t('home.hero.title')"></h1>
                <p class="mt-5 max-w-lg text-lg text-muted" x-text="$t('home.hero.subtitle')"></p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('contact') }}" class="inline-flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="calendar" :size="18" /> <span x-text="$t('home.hero.ctaPrimary')"></span>
                    </a>
                    <a href="{{ route('areas') }}" class="inline-flex h-12 items-center gap-2 rounded-lg border border-themed px-6 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('home.hero.ctaSecondary')"></a>
                </div>
            </div>
            <div class="relative">
                <div class="surface-card rounded-3xl border p-6 shadow-theme-xl">
                    <div class="flex items-center gap-3 border-b border-themed pb-4">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-500 text-white"><x-icon name="scale" :size="24" /></span>
                        <div>
                            <p class="text-sm font-semibold text-heading" x-text="$t('brand')"></p>
                            <p class="text-xs text-muted" x-text="$t('home.hero.cardLabel')"></p>
                        </div>
                    </div>
                    <div class="mt-4 grid grid-cols-3 gap-3 text-center">
                        @foreach (['cases', 'years', 'success'] as $k)
                            <div class="rounded-xl bg-gray-50 p-3 dark:bg-white/5">
                                <p class="text-xl font-bold text-heading" x-text="$t('home.heroStats.{{ $k }}.value')"></p>
                                <p class="text-[11px] text-muted" x-text="$t('home.heroStats.{{ $k }}.label')"></p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Practice areas --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.areas.title')"></h2>
            <p class="mt-3 text-muted" x-text="$t('home.areas.subtitle')"></p>
        </div>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($areas as $a)
                <div class="surface-card rounded-2xl border p-6 shadow-theme-sm">
                    <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="{{ $a['icon'] }}" :size="22" /></span>
                    <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('area.{{ $a['area'] }}')"></h3>
                    <p class="mt-2 text-sm text-muted" x-text="$t('areaDesc.{{ $a['area'] }}')"></p>
                </div>
            @endforeach
            <a href="{{ route('areas') }}" class="flex items-center justify-center rounded-2xl border border-dashed border-themed p-6 text-sm font-medium text-brand-600 transition hover:bg-brand-50/50 dark:hover:bg-brand-500/10">
                <span x-text="$t('home.areas.viewAll')"></span> <x-icon name="arrow-right" :size="16" class="ml-2" />
            </a>
        </div>
    </section>

    {{-- Differentials --}}
    <section class="surface-card border-y border-themed" x-data>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.differentials.title')"></h2>
            </div>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($differentials as $d)
                    <div class="text-center">
                        <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="{{ $d['icon'] }}" :size="22" /></span>
                        <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('home.differentials.{{ $d['key'] }}.title')"></h3>
                        <p class="mt-2 text-sm text-muted" x-text="$t('home.differentials.{{ $d['key'] }}.desc')"></p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Partners / team --}}
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.team.title')"></h2>
            <p class="mt-3 text-muted" x-text="$t('home.team.subtitle')"></p>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2">
            @foreach ($partners as $lawyer)
                <x-legal.lawyer-card :lawyer="$lawyer" />
            @endforeach
        </div>
        <div class="mt-8 text-center">
            <a href="{{ route('team') }}" class="inline-flex items-center gap-2 text-sm font-medium text-brand-600 hover:text-brand-700">
                <span x-text="$t('home.team.viewAll')"></span> <x-icon name="arrow-right" :size="16" />
            </a>
        </div>
    </section>

    {{-- Testimonials --}}
    <section class="surface-card border-y border-themed" x-data>
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <h2 class="text-center text-title-sm font-bold text-heading" x-text="$t('home.testimonials.title')"></h2>
            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                @foreach (['t1', 't2', 't3'] as $k)
                    <figure class="rounded-2xl border border-themed p-6">
                        <div class="flex gap-0.5 text-warning-400">
                            @for ($i = 0; $i < 5; $i++)<x-icon name="star" :size="16" class="fill-current" />@endfor
                        </div>
                        <blockquote class="mt-4 text-sm text-body">"<span x-text="$t('home.testimonials.{{ $k }}.quote')"></span>"</blockquote>
                        <figcaption class="mt-4 text-xs font-medium text-muted" x-text="$t('home.testimonials.{{ $k }}.author')"></figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8" x-data>
        <div class="overflow-hidden rounded-3xl bg-brand-500 px-8 py-14 text-center shadow-theme-xl">
            <h2 class="text-title-sm font-bold text-white" x-text="$t('home.cta.title')"></h2>
            <p class="mx-auto mt-3 max-w-xl text-brand-50" x-text="$t('home.cta.subtitle')"></p>
            <a href="{{ route('contact') }}" class="mt-8 inline-flex h-12 items-center gap-2 rounded-lg bg-white px-8 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                <x-icon name="calendar" :size="18" /> <span x-text="$t('home.cta.button')"></span>
            </a>
        </div>
    </section>
</x-layout.marketing>
