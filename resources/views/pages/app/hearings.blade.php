<x-layout.app :pageTitle="$pageTitle ?? null">
    <x-app.page-header
        title="hearings.title"
        subtitle="hearings.subtitle"
        :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'appNav.hearings']]">
        <x-slot:action>
            <button type="button" x-data @click="$dispatch('le:open-hearing-form')"
                class="focus-ring inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                + <span x-text="$t('hearingForm.title')"></span>
            </button>
        </x-slot:action>
    </x-app.page-header>

    <div x-data="{
            view: 'week',
            get list() {
                if (this.view === 'week') return window.leHelpers.weekHearings($store.legal.hearings);
                if (this.view === 'month') return window.leHelpers.monthHearings($store.legal.hearings);
                return window.leHelpers.upcomingHearings($store.legal.hearings);
            },
            views: [{ key: 'week', label: 'hearings.week' }, { key: 'month', label: 'hearings.month' }, { key: 'all', label: 'hearings.upcoming' }],
        }">
        <div class="mb-4 inline-flex rounded-lg border border-themed p-1">
            <template x-for="v in views" :key="v.key">
                <button type="button" @click="view = v.key"
                    class="rounded-md px-4 py-1.5 text-sm font-medium transition"
                    :class="view === v.key ? 'bg-brand-500 text-white' : 'text-muted hover:text-body'"
                    x-text="$t(v.label)"></button>
            </template>
        </div>

        <template x-if="list.length === 0">
            <div class="surface-card rounded-2xl border"><x-ui.empty-state icon="calendar" title="hearings.emptyTitle" description="hearings.emptyDesc" /></div>
        </template>
        <template x-if="list.length > 0">
            <div class="grid gap-4 md:grid-cols-2">
                <template x-for="h in list" :key="h.id">
                    <x-legal.hearing-card hearing="h" />
                </template>
            </div>
        </template>
    </div>

    <x-legal.case-detail-drawer />
    <x-legal.hearing-form-modal />
</x-layout.app>
