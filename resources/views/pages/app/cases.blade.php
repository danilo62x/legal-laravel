<x-layout.app :pageTitle="$pageTitle ?? null">
    <x-app.page-header
        title="cases.title"
        subtitle="cases.subtitle"
        :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'appNav.cases']]">
        <x-slot:action>
            <button type="button" x-data @click="$dispatch('le:open-case-form')"
                class="focus-ring inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                + <span x-text="$t('caseForm.title')"></span>
            </button>
        </x-slot:action>
    </x-app.page-header>

    <div class="space-y-4"
        x-data="{
            page: 1,
            pageSize: 10,
            get rows() { return window.leHelpers.filterCases($store.legal.cases, $store.legal.filters); },
            get total() { return this.rows.length; },
            get pageCount() { return Math.max(1, Math.ceil(this.total / this.pageSize)); },
            get pageRows() { return window.leHelpers.paginate(this.rows, this.page, this.pageSize); },
            get from() { return this.total === 0 ? 0 : (this.page - 1) * this.pageSize + 1; },
            get to() { return Math.min(this.page * this.pageSize, this.total); },
        }"
        x-effect="rows; if (page > pageCount) page = pageCount">

        <x-legal.filter-bar />

        <template x-if="total === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="gavel" title="cases.emptyTitle" description="cases.emptyDesc" />
            </div>
        </template>

        <template x-if="total > 0">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-themed text-xs uppercase tracking-wider text-muted">
                            <tr>
                                <th class="px-5 py-3 font-medium" x-text="$t('caseTable.matter')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('caseTable.client')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('caseTable.area')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('caseTable.status')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('caseTable.responsible')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('caseTable.value')"></th>
                                <th class="px-5 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-themed">
                            <template x-for="c in pageRows" :key="c.id">
                                <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                                    <td class="px-5 py-3">
                                        <div class="min-w-0">
                                            <p class="truncate font-medium text-heading" x-text="c.title"></p>
                                            <p class="truncate font-mono text-xs text-muted" x-text="c.number"></p>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3">
                                        <div class="min-w-0">
                                            <p class="truncate text-body" x-text="$store.legal.clientName(c.clientId)"></p>
                                            <p class="truncate text-xs text-muted" x-text="$t('caseTable.vs') + ' ' + c.opposing"></p>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3"><x-legal.area-badge area="c.area" /></td>
                                    <td class="px-5 py-3"><x-legal.status-pill status="c.status" /></td>
                                    <td class="px-5 py-3"><span class="text-body" x-text="$store.legal.lawyerName(c.responsibleId)"></span></td>
                                    <td class="px-5 py-3">
                                        <span class="font-medium tabular-nums text-heading" x-text="c.value > 0 ? window.leHelpers.formatCurrency(c.value) : '—'"></span>
                                    </td>
                                    <td class="px-5 py-3 text-right">
                                        <button type="button" @click="$dispatch('le:open-case', { id: c.id })"
                                            class="focus-ring rounded-lg border border-themed px-3 py-1.5 text-xs font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                                            x-text="$t('common.details')"></button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-col items-center justify-between gap-3 border-t border-themed px-5 py-3 sm:flex-row">
                    <p class="text-xs text-muted" x-text="$t('common.showing', { from, to, total })"></p>
                    <div class="flex items-center gap-1">
                        <button type="button" @click="page = Math.max(1, page - 1)" :disabled="page <= 1"
                            class="focus-ring inline-flex h-8 items-center gap-1 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 disabled:opacity-50 dark:hover:bg-gray-800"
                            x-text="$t('common.previous')"></button>
                        <span class="px-2 text-xs text-muted" x-text="page + ' / ' + pageCount"></span>
                        <button type="button" @click="page = Math.min(pageCount, page + 1)" :disabled="page >= pageCount"
                            class="focus-ring inline-flex h-8 items-center gap-1 rounded-lg border border-themed px-3 text-xs font-medium text-body transition hover:bg-gray-50 disabled:opacity-50 dark:hover:bg-gray-800"
                            x-text="$t('common.next')"></button>
                    </div>
                </div>
            </div>
        </template>
    </div>

    <x-legal.case-detail-drawer />
    <x-legal.case-form-modal />
</x-layout.app>
