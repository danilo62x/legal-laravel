@php($areas = [
    ['area' => 'civel', 'icon' => 'scale'],
    ['area' => 'trabalhista', 'icon' => 'briefcase'],
    ['area' => 'criminal', 'icon' => 'shield'],
    ['area' => 'tributario', 'icon' => 'percent'],
    ['area' => 'familia', 'icon' => 'users'],
])
<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-title-md font-bold text-heading" x-text="$t('areasPage.title')"></h1>
            <p class="mt-4 text-muted" x-text="$t('areasPage.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-2">
            @foreach ($areas as $a)
                <div class="surface-card flex gap-5 rounded-2xl border p-6 shadow-theme-sm">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="{{ $a['icon'] }}" :size="26" /></span>
                    <div>
                        <h2 class="text-lg font-semibold text-heading" x-text="$t('area.{{ $a['area'] }}')"></h2>
                        <p class="mt-2 text-sm text-muted" x-text="$t('areaDesc.{{ $a['area'] }}')"></p>
                        <p class="mt-3 text-sm text-body" x-text="$t('areaLong.{{ $a['area'] }}')"></p>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12 text-center">
            <a href="{{ route('contact') }}" class="inline-flex h-12 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                <x-icon name="calendar" :size="18" /> <span x-text="$t('home.hero.ctaPrimary')"></span>
            </a>
        </div>
    </div>
</x-layout.marketing>
