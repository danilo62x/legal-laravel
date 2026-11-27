{{-- New-client modal. Open via window event 'le:open-client-form'. Mirrors legal/react ClientFormModal. --}}
<div x-data="{
        open: false,
        form: { name: '', kind: 'pf', document: '', email: '', phone: '', city: '' },
        reset() { this.form = { name: '', kind: 'pf', document: '', email: '', phone: '', city: '' }; },
        submit() {
            if (!this.form.name) return;
            $store.legal.addClient(this.form);
            $store.ui.notifySuccess($t('clientForm.created'));
            this.open = false; this.reset();
        },
    }"
    @le:open-client-form.window="reset(); open = true"
    @keydown.escape.window="open = false">
    <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-[80] bg-gray-900/50" @click="open = false"></div>
    <div x-show="open" x-cloak x-transition class="fixed inset-0 z-[81] flex items-start justify-center overflow-y-auto p-4 sm:items-center">
        <div class="surface-card w-full max-w-lg rounded-2xl border p-6 shadow-theme-xl" @click.stop>
            <div class="mb-4 flex items-start justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-heading" x-text="$t('clientForm.title')"></h3>
                    <p class="mt-0.5 text-sm text-muted" x-text="$t('clientForm.subtitle')"></p>
                </div>
                <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"><x-icon name="x" :size="20" /></button>
            </div>
            <form @submit.prevent="submit()" class="space-y-4">
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('clientForm.name')"></label>
                    <input x-model="form.name" required :placeholder="$t('clientForm.namePh')"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('clientForm.kind')"></label>
                        <select x-model="form.kind" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3 py-2.5 text-sm text-body">
                            <option value="pf" x-text="$t('clientKind.pf')"></option>
                            <option value="pj" x-text="$t('clientKind.pj')"></option>
                        </select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('clientForm.document')"></label>
                        <input x-model="form.document" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('clientForm.email')"></label>
                        <input x-model="form.email" type="email" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-heading" x-text="$t('clientForm.phone')"></label>
                        <input x-model="form.phone" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                    </div>
                </div>
                <div class="space-y-1.5">
                    <label class="block text-sm font-medium text-heading" x-text="$t('clientForm.city')"></label>
                    <input x-model="form.city" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="open = false" class="focus-ring rounded-lg border border-themed px-4 py-2.5 text-sm font-medium text-body hover:bg-gray-50 dark:hover:bg-gray-800" x-text="$t('common.cancel')"></button>
                    <button type="submit" class="focus-ring rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('clientForm.submit')"></button>
                </div>
            </form>
        </div>
    </div>
</div>
