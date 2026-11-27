@php($channels = [
    ['key' => 'email', 'icon' => 'mail'],
    ['key' => 'phone', 'icon' => 'phone'],
    ['key' => 'address', 'icon' => 'map-pin'],
])
<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8" x-data="{ sent: false }">
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-title-md font-bold text-heading" x-text="$t('contact.title')"></h1>
            <p class="mt-4 text-muted" x-text="$t('contact.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-8 lg:grid-cols-2">
            <div class="space-y-4">
                @foreach ($channels as $c)
                    <div class="surface-card flex items-center gap-4 rounded-2xl border p-5 shadow-theme-sm">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15"><x-icon name="{{ $c['icon'] }}" :size="22" /></span>
                        <div>
                            <p class="text-sm font-medium text-heading" x-text="$t('contact.channels.{{ $c['key'] }}.label')"></p>
                            <p class="text-sm text-muted" x-text="$t('contact.channels.{{ $c['key'] }}.value')"></p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="surface-card rounded-2xl border p-6 shadow-theme-sm">
                <template x-if="sent">
                    <div class="flex flex-col items-center py-10 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-success-50 text-success-600 dark:bg-success-500/15"><x-icon name="check-circle" :size="28" /></span>
                        <h3 class="mt-5 text-lg font-semibold text-heading" x-text="$t('contact.thanksTitle')"></h3>
                        <p class="mt-2 text-sm text-muted" x-text="$t('contact.thanksBody')"></p>
                    </div>
                </template>
                <template x-if="!sent">
                    <form @submit.prevent="sent = true; $store.ui.notifySuccess($t('contact.sent'))" class="space-y-4">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <input required :placeholder="$t('contact.form.name')" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                            <input required type="email" :placeholder="$t('contact.form.email')" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        </div>
                        <input :placeholder="$t('contact.form.subject')" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
                        <textarea required rows="5" :placeholder="$t('contact.form.message')" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body"></textarea>
                        <button type="submit" class="focus-ring inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-6 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="send" :size="16" /> <span x-text="$t('contact.form.submit')"></span>
                        </button>
                    </form>
                </template>
            </div>
        </div>
    </div>
</x-layout.marketing>
