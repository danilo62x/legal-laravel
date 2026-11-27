<x-layout.app :pageTitle="$pageTitle ?? null">
    @push('head')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts@4.3.0/dist/apexcharts.min.js"></script>
    @endpush

    <div x-data="{
            get m() { return window.leHelpers.computeMetrics($store.legal.cases, $store.legal.deadlines, $store.legal.hearings, $store.legal.fees); },
            get byArea() { return window.leHelpers.casesByArea($store.legal.cases); },
            get series() { return window.leHelpers.movementsSeries($store.legal.movements); },
            get upcoming() { return window.leHelpers.upcomingDeadlines($store.legal.deadlines).slice(0, 5); },
            get week() { return window.leHelpers.weekHearings($store.legal.hearings).slice(0, 4); },
            get donutConfig() {
                const ba = this.byArea;
                return {
                    chart: { type: 'donut' },
                    series: ba.map(s => s.count),
                    labels: ba.map(s => $t('area.' + s.area)),
                    colors: ['#465fff', '#12b76a', '#f04438', '#f79009', '#0ba5ec'],
                    legend: { position: 'bottom' },
                    plotOptions: { pie: { donut: { size: '68%' } } },
                    dataLabels: { enabled: true, formatter: (v) => Math.round(v) + '%' },
                };
            },
            get areaConfig() {
                const s = this.series;
                return {
                    chart: { type: 'area' },
                    series: [{ name: $t('dashboard.movements'), data: s.map(p => p.value) }],
                    colors: ['#465fff'],
                    fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.4, opacityTo: 0.05 } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 2 },
                    xaxis: { categories: s.map(p => window.leHelpers.formatMonth(p.date)) },
                    yaxis: { labels: { formatter: (v) => String(Math.round(v)) } },
                    tooltip: { y: { formatter: (v) => Math.round(v) + ' ' + $t('dashboard.movementsUnit') } },
                };
            },
        }">
        <x-app.page-header title="dashboard.title" subtitle="dashboard.subtitle">
            <x-slot:action>
                <button type="button" @click="$dispatch('le:open-case-form')"
                    class="focus-ring inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    + <span x-text="$t('caseForm.title')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-legal.kpi-card title="dashboard.activeCases" value="String(m.activeCases)" icon="gavel" accent="brand" hint="$t('dashboard.ofTotal', { n: m.totalCases })" />
            <x-legal.kpi-card title="dashboard.upcomingDeadlines" value="String(m.upcomingDeadlines)" icon="clock" accent="warning" hint="$t('dashboard.next14d')" />
            <x-legal.kpi-card title="dashboard.weekHearings" value="String(m.weekHearings)" icon="calendar" accent="info" hint="$t('dashboard.thisWeek')" />
            <x-legal.kpi-card title="dashboard.receivableFees" value="window.leHelpers.formatCompactCurrency(m.receivableFees)" icon="dollar" accent="success" hint="$t('dashboard.openFees')" />
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-3">
            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm lg:col-span-2">
                <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('dashboard.movementsByPeriod')"></h3>
                <x-ui.apex-chart config="areaConfig" :height="300" />
            </div>
            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <h3 class="mb-4 text-base font-semibold text-heading" x-text="$t('dashboard.casesByArea')"></h3>
                <template x-if="byArea.length > 0"><x-ui.apex-chart config="donutConfig" :height="320" /></template>
                <template x-if="byArea.length === 0"><x-ui.empty-state icon="pie-chart" title="common.noResults" /></template>
            </div>
        </div>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-base font-semibold text-heading" x-text="$t('dashboard.upcomingDeadlinesTitle')"></h3>
                    <span class="text-xs text-muted" x-text="$t('dashboard.overdueCount', { n: m.overdueDeadlines })"></span>
                </div>
                <template x-if="upcoming.length > 0">
                    <div class="space-y-3">
                        <template x-for="d in upcoming" :key="d.id">
                            <x-legal.deadline-row deadline="d" />
                        </template>
                    </div>
                </template>
                <template x-if="upcoming.length === 0"><x-ui.empty-state icon="check-circle" title="dashboard.allClear" /></template>
            </div>

            <div class="surface-card rounded-2xl border p-5 shadow-theme-sm">
                <h3 class="mb-3 text-base font-semibold text-heading" x-text="$t('dashboard.weekHearingsTitle')"></h3>
                <template x-if="week.length > 0">
                    <div class="space-y-3">
                        <template x-for="h in week" :key="h.id">
                            <x-legal.hearing-card hearing="h" />
                        </template>
                    </div>
                </template>
                <template x-if="week.length === 0"><x-ui.empty-state icon="calendar" title="dashboard.noHearings" /></template>
            </div>
        </div>

        <p class="mt-6 text-center text-xs text-muted" x-text="$t('dashboard.feesTotal', { value: window.leHelpers.formatCurrency(m.receivableFees) })"></p>
    </div>

    <x-legal.case-detail-drawer />
    <x-legal.case-form-modal />
</x-layout.app>
