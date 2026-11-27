{{-- New-hearing modal. Open via window event 'le:open-hearing-form'. Mirrors legal/react HearingFormModal. --}}
@php($types = ['conciliacao', 'instrucao', 'julgamento', 'una'])
<div x-data="{
        open: false,
        form: { caseId: '', datetime: '', type: 'conciliacao', location: '', online: false },
        reset() { this.form = { caseId: '', datetime: '', type: 'conciliacao', location: '', online: false }; },
        submit() {
            if (!this.form.caseId || !this.form.datetime) return;
            $store.legal.addHearing(this.form);
            $store.ui.notifySuccess($t('hearingForm.created'));
            this.open = false; this.reset();
        },
    }"
    @le:open-hearing-form.window="reset(); open = true"
    @keydown.escape.window="open = false">
    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-[80] bg-gray-900/50" @click="open = false"></div>
    <div x-show="open" x-cloak x-transition class="fixed inset-0 z-[81] flex items-start justify-center overflow-y-auto p-4 sm:items-center">
        <div class="surface-card w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" @click.stop>
            <div class="mb-4 flex items-start justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('hearingForm.title')"></h3>
                    <p class="mt-0.5 text-sm text-muted" x-text="$t('hearingForm.subtitle')"></p>
                </div>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
            </div>
            <form @submit.prevent="submit()" class="space-y-4">
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('hearingForm.case')"></label>
                    <select x-model="form.caseId" required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                        <option value="" x-text="$t('form.choose')"></option>
                        <template x-for="c in $store.legal.cases" :key="c.id"><option :value="c.id" x-text="c.title"></option></template>
                    </select>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('hearingForm.datetime')"></label>
                        <input x-model="form.datetime" type="datetime-local" required class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('hearingForm.type')"></label>
                        <select x-model="form.type" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                            @foreach ($types as $ty)<option value="{{ $ty }}" x-text="$t('hearingType.{{ $ty }}')"></option>@endforeach
                        </select>
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('hearingForm.location')"></label>
                    <input x-model="form.location" :placeholder="$t('hearingForm.locationPh')"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <label class="flex cursor-pointer items-center gap-2 text-sm text-body">
                    <input x-model="form.online" type="checkbox" class="h-4 w-4 rounded border-themed accent-brand-500" />
                    <span x-text="$t('hearingForm.online')"></span>
                </label>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="open = false" class="focus-ring rounded-lg border border-themed px-4 py-2.5 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                    <button type="submit" class="focus-ring rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('hearingForm.submit')"></button>
                </div>
            </form>
        </div>
    </div>
</div>
