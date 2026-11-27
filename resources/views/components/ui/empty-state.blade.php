@props([
    'icon' => 'folder',
    'title' => '',
    'description' => null,
])
{{-- $title / $description are i18n keys rendered via $t. Mirrors legal/react EmptyState. --}}
<div class="flex flex-col items-center justify-center px-6 py-12 text-center" x-data>
    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400 dark:bg-gray-800">
        <x-icon name="{{ $icon }}" :size="26" />
    </span>
    <p class="mt-4 text-sm font-medium text-heading" x-text="$t('{{ $title }}')"></p>
    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-muted" x-text="$t('{{ $description }}')"></p>
    @endif
</div>
