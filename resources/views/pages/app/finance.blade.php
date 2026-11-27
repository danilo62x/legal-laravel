<x-layout.app :pageTitle="$pageTitle ?? null">
    <x-app.page-header
        title="finance.title"
        subtitle="finance.subtitle"
        :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'appNav.fees']]" />

    <div x-data="{
            statusFilter: '',
            statuses: ['pago', 'pendente', 'atrasado'],
            get receivable() { return window.leHelpers.receivableFees($store.legal.fees); },
            get paid() { return window.leHelpers.paidFees($store.legal.fees); },
            get overdue() { return window.leHelpers.overdueFees($store.legal.fees); },
            get rows() { return this.statusFilter ? $store.legal.fees.filter(f => f.status === this.statusFilter) : $store.legal.fees; },
            statusColor(s) {
                return s === 'pago' ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500'
                    : s === 'atrasado' ? 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'
                    : 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500';
            },
        }">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-legal.kpi-card title="finance.receivable" value="window.leHelpers.formatCurrency(receivable)" icon="dollar" accent="warning" hint="$t('finance.openFees')" />
            <x-legal.kpi-card title="finance.paid" value="window.leHelpers.formatCurrency(paid)" icon="check-circle" accent="success" hint="$t('finance.settled')" />
            <x-legal.kpi-card title="finance.overdue" value="window.leHelpers.formatCurrency(overdue)" icon="alert-triangle" accent="error" hint="$t('finance.needsAttention')" />
        </div>

        <div class="mt-6 mb-4 inline-flex rounded-lg border border-themed p-1">
            <button type="button" @click="statusFilter = ''"
                class="rounded-md px-4 py-1.5 text-sm font-medium transition"
                :class="statusFilter === '' ? 'bg-brand-500 text-white' : 'text-muted hover:text-body'" x-text="$t('common.all')"></button>
            <template x-for="s in statuses" :key="s">
                <button type="button" @click="statusFilter = s"
                    class="rounded-md px-4 py-1.5 text-sm font-medium transition"
                    :class="statusFilter === s ? 'bg-brand-500 text-white' : 'text-muted hover:text-body'" x-text="$t('feeStatus.' + s)"></button>
            </template>
        </div>

        <div class="surface-card overflow-hidden rounded-2xl border">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-themed text-xs uppercase tracking-wider text-muted">
                        <tr>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.client')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.kind')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.dueDate')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.status')"></th>
                            <th class="px-5 py-3 font-medium" x-text="$t('finance.amount')"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-themed">
                        <template x-for="f in rows" :key="f.id">
                            <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                                <td class="px-5 py-3">
                                    <div class="min-w-0">
                                        <p class="truncate font-medium text-heading" x-text="$store.legal.clientName(f.clientId)"></p>
                                        <p class="truncate text-xs text-muted" x-text="$store.legal.caseById(f.caseId)?.title || '—'"></p>
                                    </div>
                                </td>
                                <td class="px-5 py-3"><span class="text-body" x-text="$t('feeKind.' + f.kind)"></span></td>
                                <td class="px-5 py-3"><span class="text-body" x-text="$date(f.dueDate)"></span></td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium" :class="statusColor(f.status)" x-text="$t('feeStatus.' + f.status)"></span>
                                </td>
                                <td class="px-5 py-3"><span class="font-semibold tabular-nums text-heading" x-text="window.leHelpers.formatCurrency(f.amount)"></span></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layout.app>
