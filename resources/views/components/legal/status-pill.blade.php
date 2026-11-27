@props([
    'status' => null,
])
{{-- Dot pill for a case status. `status` is an Alpine expression evaluating to a
     status id (e.g. "c.status"). Mirrors legal/react StatusPill. --}}
<span x-data="{
        get s() { return {{ $status }}; },
        colors: {
            ativo: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
            suspenso: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
            arquivado: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
            encerrado: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
        },
        dots: { ativo: 'bg-success-500', suspenso: 'bg-warning-500', arquivado: 'bg-gray-400', encerrado: 'bg-brand-500' },
    }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="colors[s] || colors.ativo">
    <span class="h-1.5 w-1.5 rounded-full" :class="dots[s] || dots.ativo"></span>
    <span x-text="$t('caseStatus.' + s)"></span>
</span>
