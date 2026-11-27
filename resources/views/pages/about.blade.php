@php($stats = ['cases', 'clients', 'lawyers', 'years'])
@php($values = [
    ['key' => 'ethics', 'icon' => 'shield-check'],
    ['key' => 'dedication', 'icon' => 'heart'],
    ['key' => 'excellence', 'icon' => 'star'],
])
<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-title-md font-bold text-heading" x-text="$t('about.title')"></h1>
            <p class="mt-4 text-muted" x-text="$t('about.subtitle')"></p>
        </div>

        <div class="mt-10 space-y-5 text-base text-body">
            <p x-text="$t('about.body1')"></p>
            <p x-text="$t('about.body2')"></p>
        </div>

        <div class="mt-12 grid grid-cols-2 gap-4 sm:grid-cols-4">
            @foreach ($stats as $k)
                <div class="surface-card rounded-2xl border p-6 text-center shadow-theme-sm">
                    <p class="text-title-sm font-bold text-brand-500" x-text="$t('about.stats.{{ $k }}.value')"></p>
                    <p class="mt-1 text-sm text-muted" x-text="$t('about.stats.{{ $k }}.label')"></p>
                </div>
            @endforeach
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-3">
            @foreach ($values as $v)
                <div class="surface-card rounded-2xl border p-6 shadow-theme-sm">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="{{ $v['icon'] }}" :size="22" /></span>
                    <h3 class="mt-4 text-base font-semibold text-heading" x-text="$t('about.values.{{ $v['key'] }}.title')"></h3>
                    <p class="mt-2 text-sm text-muted" x-text="$t('about.values.{{ $v['key'] }}.desc')"></p>
                </div>
            @endforeach
        </div>
    </div>
</x-layout.marketing>
