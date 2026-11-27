<x-layout.app :pageTitle="$pageTitle ?? null">
    <x-app.page-header
        title="deadlines.title"
        subtitle="deadlines.subtitle"
        :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'appNav.deadlines']]" />

    <div x-data="{
            tab: 'pendente',
            tabs: ['pendente', 'cumprido', 'perdido', 'todos'],
            get counts() {
                const c = { pendente: 0, cumprido: 0, perdido: 0, todos: $store.legal.deadlines.length };
                for (const d of $store.legal.deadlines) c[d.status]++;
                return c;
            },
            get list() {
                const all = $store.legal.deadlines;
                const filtered = this.tab === 'todos' ? all : all.filter(d => d.status === this.tab);
                return filtered.slice().sort((a, b) => +new Date(a.dueDate) - +new Date(b.dueDate));
            },
        }">
        <div class="mb-4 flex gap-1 overflow-x-auto border-b border-themed no-scrollbar">
            <template x-for="s in tabs" :key="s">
                <button type="button" @click="tab = s"
                    class="-mb-px inline-flex items-center gap-2 whitespace-nowrap border-b-2 px-4 py-2.5 text-sm font-medium transition"
                    :class="tab === s ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:border-gray-300 hover:text-body dark:hover:border-gray-700'">
                    <span x-text="s === 'todos' ? $t('common.all') : $t('deadlineStatus.' + s)"></span>
                    <span class="rounded-full bg-gray-100 px-2 py-0.5 text-xs text-gray-600 dark:bg-gray-800 dark:text-gray-300" x-text="counts[s]"></span>
                </button>
            </template>
        </div>

        <template x-if="list.length === 0">
            <div class="surface-card rounded-2xl border"><x-ui.empty-state icon="clock" title="deadlines.emptyTitle" /></div>
        </template>
        <template x-if="list.length > 0">
            <div class="space-y-3">
                <template x-for="d in list" :key="d.id">
                    <x-legal.deadline-row deadline="d" />
                </template>
            </div>
        </template>
    </div>

    <x-legal.case-detail-drawer />
</x-layout.app>
