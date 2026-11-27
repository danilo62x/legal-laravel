@props([
    'deadline' => null,
])
{{-- Deadline list row with urgency badge + "mark done" action. `deadline` is an
     Alpine expression evaluating to a deadline object; `onOpenCase` an optional
     handler receiving the caseId. Mirrors legal/react DeadlineRow. --}}
<div x-data="{
        get d() { return {{ $deadline }}; },
        get c() { return $store.legal.caseById(this.d.caseId); },
        get clientName() { return this.c ? $store.legal.clientName(this.c.clientId) : '—'; },
        get lawyerName() { return $store.legal.lawyerName(this.d.responsibleId); },
        get isPending() { return this.d.status === 'pendente'; },
    }"
    class="surface-card flex flex-wrap items-center gap-4 rounded-xl border p-4">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg"
        :class="d.status === 'cumprido' ? 'bg-success-50 text-success-600 dark:bg-success-500/15' : (d.status === 'perdido' ? 'bg-error-50 text-error-500 dark:bg-error-500/15' : 'bg-brand-50 text-brand-500 dark:bg-brand-500/15')">
        <template x-if="d.status === 'cumprido'"><x-icon name="check-circle" :size="18" /></template>
        <template x-if="d.status !== 'cumprido'"><x-icon name="clock" :size="18" /></template>
    </span>

    <div class="min-w-0 flex-1">
        <button type="button"
            @click="$dispatch('le:open-case', { id: d.caseId })"
            class="truncate text-left text-sm font-semibold text-heading hover:text-brand-600" x-text="d.type"></button>
        <p class="truncate text-xs text-muted">
            <span x-text="(c ? c.number : '') + ' · ' + clientName + ' · ' + lawyerName"></span>
        </p>
    </div>

    <div class="flex shrink-0 items-center gap-3">
        <template x-if="isPending">
            <x-legal.due-date-badge date="d.dueDate" />
        </template>
        <template x-if="!isPending">
            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                :class="d.status === 'cumprido' ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500' : 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'"
                x-text="$t('deadlineStatus.' + d.status)"></span>
        </template>
        <template x-if="isPending">
            <button type="button" @click="$store.legal.markDeadlineDone(d.id); $store.ui.notifySuccess($t('deadlineStatus.cumprido'))"
                class="focus-ring inline-flex h-9 items-center gap-1.5 rounded-lg bg-brand-500 px-3 text-xs font-medium text-white transition hover:bg-brand-600">
                <x-icon name="check" :size="14" stroke-width="2.4" /> <span x-text="$t('deadlines.markDone')"></span>
            </button>
        </template>
    </div>
</div>
