{{-- New-case modal. Open via: $dispatch('le:open-case-form') or window event 'le:open-case-form'.
     Mirrors legal/react CaseFormModal. --}}
@php($areas = ['civel', 'trabalhista', 'criminal', 'tributario', 'familia'])
@php($phases = ['conhecimento', 'instrucao', 'recursal', 'execucao', 'sentenca'])
<div x-data="{
        open: false,
        form: { title: '', area: 'civel', clientId: '', opposing: '', court: '', value: '', responsibleId: '', phase: 'conhecimento' },
        reset() { this.form = { title: '', area: 'civel', clientId: '', opposing: '', court: '', value: '', responsibleId: '', phase: 'conhecimento' }; },
        submit() {
            if (!this.form.title || !this.form.clientId || !this.form.responsibleId) return;
            $store.legal.addCase(this.form);
            $store.ui.notifySuccess($t('caseForm.created'));
            this.open = false; this.reset();
        },
    }"
    @le:open-case-form.window="reset(); open = true"
    @keydown.escape.window="open = false">
    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-[80] bg-gray-900/50" @click="open = false"></div>
    <div x-show="open" x-cloak x-transition class="fixed inset-0 z-[81] flex items-start justify-center overflow-y-auto p-4 sm:items-center">
        <div class="surface-card w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" @click.stop>
            <div class="mb-4 flex items-start justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('caseForm.title')"></h3>
                    <p class="mt-0.5 text-sm text-muted" x-text="$t('caseForm.subtitle')"></p>
                </div>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
            </div>
            <form @submit.prevent="submit()" class="space-y-4">
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('caseForm.matterTitle')"></label>
                    <input x-model="form.title" required :placeholder="$t('caseForm.matterPh')"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('caseForm.area')"></label>
                        <select x-model="form.area" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                            @foreach ($areas as $a)<option value="{{ $a }}" x-text="$t('area.{{ $a }}')"></option>@endforeach
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('caseForm.phase')"></label>
                        <select x-model="form.phase" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                            @foreach ($phases as $p)<option value="{{ $p }}" x-text="$t('phase.{{ $p }}')"></option>@endforeach
                        </select>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('caseForm.client')"></label>
                    <select x-model="form.clientId" required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                        <option value="" x-text="$t('form.choose')"></option>
                        <template x-for="c in $store.legal.clients" :key="c.id"><option :value="c.id" x-text="c.name"></option></template>
                    </select>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('caseForm.opposing')"></label>
                        <input x-model="form.opposing" :placeholder="$t('caseForm.opposingPh')"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('caseForm.value')"></label>
                        <input x-model="form.value" type="number" min="0" placeholder="0"
                            class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('caseForm.court')"></label>
                    <input x-model="form.court" :placeholder="$t('caseForm.courtPh')"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('caseForm.responsible')"></label>
                    <select x-model="form.responsibleId" required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                        <option value="" x-text="$t('form.choose')"></option>
                        <template x-for="l in $store.legal.lawyers" :key="l.id"><option :value="l.id" x-text="l.name"></option></template>
                    </select>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="open = false" class="focus-ring rounded-lg border border-themed px-4 py-2.5 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                    <button type="submit" class="focus-ring rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('caseForm.submit')"></button>
                </div>
            </form>
        </div>
    </div>
</div>
