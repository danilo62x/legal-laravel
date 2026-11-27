@props([
    'lawyer' => [],
])
{{-- Public team card. `lawyer` is a PHP array (App\Support\LeData::lawyers()). Mirrors legal/react LawyerCard. --}}
<div class="surface-card flex flex-col items-center rounded-2xl border p-6 text-center shadow-theme-sm" x-data>
    <x-ui.avatar :name="$lawyer['name']" size="xl" />
    <h3 class="mt-4 text-base font-semibold text-heading">{{ $lawyer['name'] }}</h3>
    <p class="text-xs text-muted">{{ $lawyer['oab'] }}</p>
    <div class="mt-3 flex items-center gap-2">
        <x-ui.badge color="brand"><span x-text="$t('area.{{ $lawyer['specialty'] }}')"></span></x-ui.badge>
        @if (!empty($lawyer['partner']))
            <x-ui.badge color="warning">
                <x-icon name="star" :size="12" stroke-width="2.2" /> <span x-text="$t('team.partner')"></span>
            </x-ui.badge>
        @endif
    </div>
    <p class="mt-3 text-sm text-muted">{{ $lawyer['bio'] }}</p>
    <div class="mt-4 flex items-center gap-3 text-muted">
        <a href="mailto:{{ $lawyer['email'] }}" aria-label="email" class="transition hover:text-brand-500">
            <x-icon name="mail" :size="16" />
        </a>
        <a href="tel:{{ $lawyer['phone'] }}" aria-label="phone" class="transition hover:text-brand-500">
            <x-icon name="phone" :size="16" />
        </a>
    </div>
</div>
