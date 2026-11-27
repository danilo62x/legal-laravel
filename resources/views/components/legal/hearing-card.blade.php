@props([
    'hearing' => null,
])
{{-- Hearing card with date block, type, location and linked case. `hearing` is an
     Alpine expression evaluating to a hearing object. Mirrors legal/react HearingCard. --}}
<div x-data="{
        get h() { return {{ $hearing }}; },
        get c() { return $store.legal.caseById(this.h.caseId); },
        get clientName() { return this.c ? $store.legal.clientName(this.c.clientId) : '—'; },
        get dt() { return new Date(this.h.datetime); },
    }"
    class="surface-card flex items-stretch gap-4 rounded-xl border p-4">
    <div class="flex w-16 shrink-0 flex-col items-center justify-center rounded-lg bg-brand-50 py-2 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
        <span class="text-xs font-medium uppercase" x-text="window.leHelpers.formatMonth(h.datetime)"></span>
        <span class="text-2xl font-bold leading-none" x-text="dt.getDate()"></span>
        <span class="mt-0.5 text-[11px] font-medium" x-text="$time(h.datetime)"></span>
    </div>

    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                x-text="$t('hearingType.' + h.type)"></span>
            <template x-if="h.online">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-success-50 px-2.5 py-1 text-xs font-medium text-success-700 dark:bg-success-500/15 dark:text-success-500">
                    <x-icon name="globe" :size="12" stroke-width="2.2" /> <span x-text="$t('hearings.online')"></span>
                </span>
            </template>
        </div>
        <button type="button"
            @click="$dispatch('le:open-case', { id: h.caseId })"
            class="mt-2 block truncate text-left text-sm font-semibold text-heading hover:text-brand-600"
            x-text="c ? c.title : '—'"></button>
        <p class="truncate text-xs text-muted" x-text="clientName"></p>
        <p class="mt-1 flex items-center gap-1.5 text-xs text-muted">
            <x-icon name="map-pin" :size="13" /> <span x-text="h.location"></span>
        </p>
        <p class="mt-0.5 text-xs text-muted" x-text="$date(h.datetime)"></p>
    </div>
</div>
