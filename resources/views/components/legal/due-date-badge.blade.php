@props([
    'date' => null,
    'showDate' => true,
])
{{-- Urgency badge for a deadline due date. `date` is an Alpine expression
     evaluating to an ISO date string. Mirrors legal/react DueDateBadge. --}}
<span x-data="{
        get days() { return window.leHelpers.daysUntil({{ $date }}); },
        get tone() {
            if (this.days < 0) return 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500';
            if (this.days <= 3) return 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500';
            return 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300';
        },
        get icon() { return this.days < 0 ? 'alert-triangle' : 'clock'; },
        get label() {
            if (this.days < 0) return $t('due.overdueBy', { days: Math.abs(this.days) });
            if (this.days === 0) return $t('due.today');
            return $t('due.inDays', { days: this.days });
        },
    }"
    class="inline-flex items-center gap-2">
    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="tone">
        <template x-if="icon === 'alert-triangle'"><x-icon name="alert-triangle" :size="12" stroke-width="2.2" /></template>
        <template x-if="icon === 'clock'"><x-icon name="clock" :size="12" stroke-width="2.2" /></template>
        <span x-text="label"></span>
    </span>
    @if ($showDate)
        <span class="text-xs text-muted" x-text="$date({{ $date }})"></span>
    @endif
</span>
