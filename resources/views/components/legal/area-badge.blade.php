@props([
    'area' => null,
    'icon' => true,
])
{{-- Colored soft badge for a case practice area. `area` is an Alpine expression
     evaluating to the area id (e.g. "c.area" or "'civel'"). Mirrors legal/react AreaBadge. --}}
<span x-data="{
        get a() { return {{ $area }}; },
        colors: {
            civel: 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400',
            trabalhista: 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500',
            criminal: 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500',
            tributario: 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500',
            familia: 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
        },
        icons: { civel: 'scale', trabalhista: 'briefcase', criminal: 'shield', tributario: 'percent', familia: 'users' },
    }"
    class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
    :class="colors[a] || colors.civel">
    @if ($icon)
        <template x-if="a === 'civel'"><x-icon name="scale" :size="12" stroke-width="2.2" /></template>
        <template x-if="a === 'trabalhista'"><x-icon name="briefcase" :size="12" stroke-width="2.2" /></template>
        <template x-if="a === 'criminal'"><x-icon name="shield" :size="12" stroke-width="2.2" /></template>
        <template x-if="a === 'tributario'"><x-icon name="percent" :size="12" stroke-width="2.2" /></template>
        <template x-if="a === 'familia'"><x-icon name="users" :size="12" stroke-width="2.2" /></template>
    @endif
    <span x-text="$t('area.' + a)"></span>
</span>
