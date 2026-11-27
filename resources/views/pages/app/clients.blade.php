<x-layout.app :pageTitle="$pageTitle ?? null">
    <x-app.page-header
        title="clients.title"
        subtitle="clients.subtitle"
        :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'appNav.clients']]">
        <x-slot:action>
            <button type="button" x-data @click="$dispatch('le:open-client-form')"
                class="focus-ring inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                + <span x-text="$t('clientForm.title')"></span>
            </button>
        </x-slot:action>
    </x-app.page-header>

    <div x-data="{
            query: '',
            selected: null,
            get rows() {
                const q = this.query.trim().toLowerCase();
                return $store.legal.clients.filter(c => !q || c.name.toLowerCase().includes(q) || (c.document || '').includes(q));
            },
            caseCount(id) { return $store.legal.cases.filter(c => c.clientId === id).length; },
            get clientCases() { return this.selected ? $store.legal.cases.filter(c => c.clientId === this.selected.id) : []; },
            get clientBilling() { return this.selected ? window.leHelpers.clientFees($store.legal.fees, this.selected.id) : []; },
            get openFees() { return window.leHelpers.receivableFees(this.clientBilling); },
        }">
        <div class="mb-4 relative max-w-sm">
            <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted"><x-icon name="search" :size="16" /></span>
            <input x-model="query" :placeholder="$t('clients.searchPh')"
                class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent py-2 pr-3 pl-9 text-sm text-body" />
        </div>

        <template x-if="rows.length === 0">
            <div class="surface-card rounded-2xl border"><x-ui.empty-state icon="users" title="clients.emptyTitle" /></div>
        </template>
        <template x-if="rows.length > 0">
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                <template x-for="c in rows" :key="c.id">
                    <x-legal.client-card client="c" case-count="caseCount(c.id)" click="selected = c" />
                </template>
            </div>
        </template>

        {{-- Client file drawer --}}
        <div x-show="selected" x-cloak x-transition.opacity class="fixed inset-0 z-[80] bg-gray-900/50" @click="selected = null"></div>
        <div x-show="selected" x-cloak
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
            x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
            class="surface-card fixed inset-y-0 right-0 z-[81] flex w-full max-w-lg flex-col border-l shadow-theme-xl">
            <div class="flex items-center justify-between border-b border-themed px-5 py-4">
                <h3 class="text-base font-semibold text-heading" x-text="$t('clients.fileTitle')"></h3>
                <button type="button" @click="selected = null" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
            </div>
            <div class="flex-1 overflow-y-auto p-5" x-show="selected">
                <div class="space-y-6">
                    <div>
                        <div class="flex items-center gap-2">
                            <h2 class="text-lg font-bold text-heading" x-text="selected?.name"></h2>
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                :class="selected?.kind === 'pj' ? 'bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400' : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300'"
                                x-text="$t('clientKind.' + (selected?.kind || 'pf'))"></span>
                        </div>
                        <p class="mt-1 text-sm text-muted" x-text="selected?.document"></p>
                        <div class="mt-3 grid grid-cols-2 gap-3 text-sm">
                            <p class="flex items-center gap-2 text-body"><x-icon name="mail" :size="14" /> <span x-text="selected?.email"></span></p>
                            <p class="flex items-center gap-2 text-body"><x-icon name="phone" :size="14" /> <span x-text="selected?.phone"></span></p>
                            <p class="flex items-center gap-2 text-body"><x-icon name="map-pin" :size="14" /> <span x-text="selected?.city"></span></p>
                            <p class="flex items-center gap-2 text-body"><x-icon name="calendar" :size="14" /> <span x-text="$t('clients.since', { date: selected ? $date(selected.since) : '' })"></span></p>
                        </div>
                    </div>

                    <div>
                        <h3 class="mb-2 text-sm font-semibold text-heading" x-text="$t('clients.casesTitle')"></h3>
                        <template x-if="clientCases.length === 0"><p class="text-sm text-muted" x-text="$t('clients.noCases')"></p></template>
                        <div class="space-y-2" x-show="clientCases.length > 0">
                            <template x-for="c in clientCases" :key="c.id">
                                <button type="button" @click="$dispatch('le:open-case', { id: c.id })"
                                    class="flex w-full items-center gap-3 rounded-xl border border-themed p-3 text-left transition hover:bg-gray-50 dark:hover:bg-white/5">
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-medium text-heading" x-text="c.title"></p>
                                        <p class="truncate font-mono text-xs text-muted" x-text="c.number"></p>
                                    </div>
                                    <x-legal.area-badge area="c.area" :icon="false" />
                                    <x-legal.status-pill status="c.status" />
                                </button>
                            </template>
                        </div>
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <h3 class="text-sm font-semibold text-heading" x-text="$t('clients.billingTitle')"></h3>
                            <span class="text-xs text-muted" x-text="$t('clients.openFees', { value: window.leHelpers.formatCurrency(openFees) })"></span>
                        </div>
                        <template x-if="clientBilling.length === 0"><p class="text-sm text-muted" x-text="$t('clients.noFees')"></p></template>
                        <div class="space-y-2" x-show="clientBilling.length > 0">
                            <template x-for="f in clientBilling" :key="f.id">
                                <div class="flex items-center justify-between rounded-xl border border-themed p-3 text-sm">
                                    <span class="text-body" x-text="$t('feeKind.' + f.kind)"></span>
                                    <span class="flex items-center gap-3">
                                        <span class="font-medium tabular-nums text-heading" x-text="window.leHelpers.formatCurrency(f.amount)"></span>
                                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                            :class="f.status === 'pago' ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500' : (f.status === 'atrasado' ? 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500' : 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500')"
                                            x-text="$t('feeStatus.' + f.status)"></span>
                                    </span>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-legal.case-detail-drawer />
    <x-legal.client-form-modal />
</x-layout.app>
