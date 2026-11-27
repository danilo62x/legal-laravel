{{-- Case detail drawer (partes / andamentos / prazos / audiências / documentos).
     Place once per app page. Open it from anywhere by dispatching the global event:
       window.dispatchEvent(new CustomEvent('le:open-case', { detail: { id } }))
     or, in Alpine, $dispatch('le:open-case', { id }). Mirrors legal/react CaseDetailDrawer. --}}
<div x-data="{
        open: false,
        caseId: null,
        tab: 0,
        get c() { return this.caseId ? $store.legal.caseById(this.caseId) : null; },
        get client() { return this.c ? $store.legal.clientById(this.c.clientId) : null; },
        get lawyer() { return this.c ? $store.legal.lawyerById(this.c.responsibleId) : null; },
        get timeline() { return this.c ? window.leHelpers.caseTimeline($store.legal.movements, this.caseId) : []; },
        get deadlines() { return this.c ? window.leHelpers.caseDeadlines($store.legal.deadlines, this.caseId) : []; },
        get hearings() { return this.c ? window.leHelpers.caseHearings($store.legal.hearings, this.caseId) : []; },
        get docs() { return this.c ? $store.legal.documents.filter(d => d.caseId === this.caseId) : []; },
        show(id) { this.caseId = id; this.tab = 0; this.open = true; },
        close() { this.open = false; },
    }"
    @le:open-case.window="show($event.detail.id)"
    @keydown.escape.window="close()">

    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-[80] bg-gray-900/50" @click="close()"></div>

    <div x-show="open" x-cloak
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full"
        class="surface-card fixed inset-y-0 right-0 z-[81] flex w-full max-w-xl flex-col border-l shadow-theme-xl">

        <div class="flex items-center justify-between border-b border-themed px-5 py-4">
            <h3 class="text-base font-semibold text-heading" x-text="$t('caseDetail.title')"></h3>
            <button type="button" @click="close()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
        </div>

        <div class="flex-1 overflow-y-auto p-5" x-show="c">
            <div class="mb-5">
                <div class="flex flex-wrap items-center gap-2">
                    <x-legal.area-badge area="c.area" />
                    <x-legal.status-pill status="c.status" />
                </div>
                <h2 class="mt-3 text-lg font-bold text-heading" x-text="c?.title"></h2>
                <p class="mt-0.5 font-mono text-xs text-muted" x-text="c?.number"></p>

                <div class="mt-4 flex flex-wrap gap-2">
                    <template x-if="c && c.status !== 'ativo'">
                        <button type="button" @click="$store.legal.setCaseStatus(c.id, 'ativo')"
                            class="focus-ring inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="check-circle" :size="14" /> <span x-text="$t('caseDetail.reactivate')"></span>
                        </button>
                    </template>
                    <template x-if="c && c.status === 'ativo'">
                        <span class="contents">
                            <button type="button" @click="$store.legal.setCaseStatus(c.id, 'suspenso')"
                                class="focus-ring inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="pause" :size="14" /> <span x-text="$t('caseDetail.suspend')"></span>
                            </button>
                            <button type="button" @click="$store.legal.setCaseStatus(c.id, 'arquivado')"
                                class="focus-ring inline-flex h-9 items-center gap-1.5 rounded-lg border border-themed px-3 text-xs font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="folder" :size="14" /> <span x-text="$t('caseDetail.archive')"></span>
                            </button>
                        </span>
                    </template>
                </div>
            </div>

            {{-- Tabs --}}
            <div class="mb-4 flex gap-1 overflow-x-auto border-b border-themed no-scrollbar">
                @php($tabs = [
                    ['i' => 0, 'key' => 'caseDetail.tabs.parties', 'icon' => 'users'],
                    ['i' => 1, 'key' => 'caseDetail.tabs.movements', 'icon' => 'activity'],
                    ['i' => 2, 'key' => 'caseDetail.tabs.deadlines', 'icon' => 'clock'],
                    ['i' => 3, 'key' => 'caseDetail.tabs.hearings', 'icon' => 'calendar'],
                    ['i' => 4, 'key' => 'caseDetail.tabs.documents', 'icon' => 'file-text'],
                ])
                @foreach ($tabs as $t)
                    <button type="button" @click="tab = {{ $t['i'] }}"
                        class="-mb-px inline-flex items-center gap-2 whitespace-nowrap border-b-2 px-4 py-2.5 text-sm font-medium transition"
                        :class="tab === {{ $t['i'] }} ? 'border-brand-500 text-brand-600 dark:text-brand-400' : 'border-transparent text-muted hover:text-body'">
                        <x-icon name="{{ $t['icon'] }}" :size="16" />
                        <span x-text="$t('{{ $t['key'] }}')"></span>
                    </button>
                @endforeach
            </div>

            {{-- Parties --}}
            <div x-show="tab === 0" class="space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    @php($infos = [
                        ['key' => 'caseDetail.client', 'val' => "client?.name ?? '—'"],
                        ['key' => 'caseDetail.opposing', 'val' => 'c?.opposing'],
                        ['key' => 'caseDetail.document', 'val' => "client?.document ?? '—'"],
                        ['key' => 'caseDetail.responsible', 'val' => "lawyer?.name ?? '—'"],
                        ['key' => 'caseDetail.court', 'val' => 'c?.court'],
                        ['key' => 'caseDetail.phase', 'val' => "$t('phase.' + (c?.phase || 'conhecimento'))"],
                        ['key' => 'caseDetail.value', 'val' => "c && c.value > 0 ? window.leHelpers.formatCurrency(c.value) : '—'"],
                        ['key' => 'caseDetail.opened', 'val' => "c ? $date(c.openedDate) : '—'"],
                    ])
                    @foreach ($infos as $info)
                        <div>
                            <p class="text-xs text-muted" x-text="$t('{{ $info['key'] }}')"></p>
                            <p class="mt-0.5 text-sm font-medium text-heading" x-text="{{ $info['val'] }}"></p>
                        </div>
                    @endforeach
                </div>
                <template x-if="client">
                    <div class="rounded-xl border border-themed p-4">
                        <p class="text-xs font-medium text-muted" x-text="$t('caseDetail.contact')"></p>
                        <p class="mt-1 flex items-center gap-2 text-sm text-body"><x-icon name="mail" :size="14" /> <span x-text="client?.email"></span></p>
                        <p class="mt-1 flex items-center gap-2 text-sm text-body"><x-icon name="phone" :size="14" /> <span x-text="client?.phone"></span></p>
                    </div>
                </template>
            </div>

            {{-- Movements --}}
            <div x-show="tab === 1">
                <x-legal.case-timeline movements="timeline" />
            </div>

            {{-- Deadlines --}}
            <div x-show="tab === 2">
                <template x-if="deadlines.length === 0"><x-ui.empty-state icon="clock" title="caseDetail.noDeadlines" /></template>
                <div class="space-y-3" x-show="deadlines.length > 0">
                    <template x-for="d in deadlines" :key="d.id">
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-themed p-3">
                            <div>
                                <p class="text-sm font-medium text-heading" x-text="d.type"></p>
                                <p class="text-xs text-muted" x-text="$store.legal.lawyerName(d.responsibleId)"></p>
                            </div>
                            <div class="flex items-center gap-2">
                                <template x-if="d.status === 'pendente'">
                                    <span class="flex items-center gap-2">
                                        <x-legal.due-date-badge date="d.dueDate" :show-date="false" />
                                        <button type="button" @click="$store.legal.markDeadlineDone(d.id)"
                                            class="focus-ring inline-flex h-8 items-center gap-1 rounded-lg bg-brand-500 px-2.5 text-xs font-medium text-white hover:bg-brand-600">
                                            <x-icon name="check" :size="13" stroke-width="2.4" /> <span x-text="$t('deadlines.markDone')"></span>
                                        </button>
                                    </span>
                                </template>
                                <template x-if="d.status !== 'pendente'">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
                                        :class="d.status === 'cumprido' ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500' : 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'"
                                        x-text="$t('deadlineStatus.' + d.status)"></span>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Hearings --}}
            <div x-show="tab === 3">
                <template x-if="hearings.length === 0"><x-ui.empty-state icon="calendar" title="caseDetail.noHearings" /></template>
                <div class="space-y-3" x-show="hearings.length > 0">
                    <template x-for="h in hearings" :key="h.id">
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-themed p-3">
                            <div>
                                <p class="text-sm font-medium text-heading" x-text="$t('hearingType.' + h.type)"></p>
                                <p class="text-xs text-muted" x-text="h.location"></p>
                            </div>
                            <p class="text-xs font-medium text-body" x-text="$datetime(h.datetime)"></p>
                        </div>
                    </template>
                </div>
            </div>

            {{-- Documents --}}
            <div x-show="tab === 4">
                <template x-if="docs.length === 0"><x-ui.empty-state icon="folder" title="caseDetail.noDocuments" /></template>
                <div class="space-y-2" x-show="docs.length > 0">
                    <template x-for="d in docs" :key="d.id">
                        <div class="flex items-center gap-3 rounded-xl border border-themed p-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-gray-100 text-gray-500 dark:bg-gray-800">
                                <x-icon name="file-text" :size="16" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-medium text-heading" x-text="d.name"></p>
                                <p class="text-xs text-muted" x-text="$date(d.date) + ' · ' + d.size"></p>
                            </div>
                            <button type="button" class="text-muted transition hover:text-brand-500" aria-label="download"><x-icon name="download" :size="16" /></button>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </div>
</div>
