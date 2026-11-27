@props([
    'client' => null,
    'caseCount' => null,
    'click' => null,
])
{{-- App client card. `client` is an Alpine expression evaluating to a client object;
     `caseCount` an expression for the linked-case count; `click` an @click handler. Mirrors legal/react ClientCard. --}}
<button type="button"
    @if ($click) @click="{{ $click }}" @endif
    x-data="{ get c() { return {{ $client }}; } }"
    class="surface-card flex w-full items-center gap-4 rounded-2xl border p-4 text-left shadow-theme-sm transition hover:border-brand-300 hover:shadow-theme-md">
    <span class="relative inline-flex shrink-0">
        <span class="flex h-14 w-14 items-center justify-center rounded-full bg-brand-500 text-base font-bold text-white"
            x-text="(c.name || '').split(/\s+/).filter(Boolean).slice(0,2).map(p => p[0].toUpperCase()).join('') || '?'"></span>
    </span>
    <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2">
            <p class="truncate text-sm font-semibold text-heading" x-text="c.name"></p>
            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                :class="c.kind === 'pj' ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'">
                <template x-if="c.kind === 'pj'"><x-icon name="building" :size="12" stroke-width="2.2" /></template>
                <template x-if="c.kind !== 'pj'"><x-icon name="user" :size="12" stroke-width="2.2" /></template>
                <span x-text="$t('clientKind.' + c.kind)"></span>
            </span>
        </div>
        <p class="mt-0.5 truncate text-xs text-muted" x-text="c.document"></p>
        <p class="mt-1 flex items-center gap-1.5 text-xs text-muted">
            <x-icon name="map-pin" :size="13" /> <span x-text="c.city"></span>
        </p>
    </div>
    @if ($caseCount !== null)
        <div class="shrink-0 text-right">
            <p class="text-lg font-bold tabular-nums text-heading" x-text="{{ $caseCount }}"></p>
            <p class="text-xs text-muted" x-text="$t('clients.cases')"></p>
        </div>
    @endif
</button>
