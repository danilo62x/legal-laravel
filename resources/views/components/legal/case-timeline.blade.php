@props([
    'movements' => '[]',
])
{{-- Vertical timeline of case movements (andamentos), newest first. `movements`
     is an Alpine expression evaluating to an array. Mirrors legal/react CaseTimeline. --}}
<div x-data="{ get items() { return {{ $movements }}; } }">
    <template x-if="items.length === 0">
        <x-ui.empty-state icon="file-text" title="caseDetail.noMovements" />
    </template>
    <template x-if="items.length > 0">
        <ol class="relative space-y-6 before:absolute before:left-[7px] before:top-1 before:h-full before:w-px before:bg-gray-200 dark:before:bg-gray-700">
            <template x-for="m in items" :key="m.id">
                <li class="relative pl-8">
                    <span class="absolute left-0 top-0.5 flex h-3.5 w-3.5 items-center justify-center rounded-full ring-4"
                        :class="m.important ? 'bg-brand-500 ring-brand-50 dark:ring-brand-500/15' : 'bg-gray-300 ring-white dark:bg-gray-600 dark:ring-gray-dark'"></span>
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="text-sm font-semibold text-heading" x-text="m.title"></p>
                        <template x-if="m.important">
                            <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 px-2 py-0.5 text-[11px] font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                                <x-icon name="star" :size="11" stroke-width="2.2" /> <span x-text="$t('caseDetail.milestone')"></span>
                            </span>
                        </template>
                    </div>
                    <p class="mt-0.5 text-xs text-muted" x-text="$date(m.date)"></p>
                    <p class="mt-1.5 text-sm text-body" x-text="m.description"></p>
                </li>
            </template>
        </ol>
    </template>
</div>
