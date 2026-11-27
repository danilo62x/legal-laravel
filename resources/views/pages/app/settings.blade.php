<x-layout.app :pageTitle="$pageTitle ?? null">
    <x-app.page-header
        title="settings.title"
        subtitle="settings.subtitle"
        :crumbs="[['key' => 'appNav.dashboard', 'href' => route('dashboard')], ['key' => 'appNav.settings']]" />

    <div class="surface-card rounded-2xl border p-5 shadow-theme-sm"
        x-data="{
            tab: 0,
            name: $store.auth.user?.name || '',
            email: $store.auth.user?.email || '',
            oab: $store.auth.user?.oab || '',
            firm: $store.auth.user?.firm || '',
            notifs: { deadline: true, hearing: true, movement: true, weekly: false },
            notifKeys: ['deadline', 'hearing', 'movement', 'weekly'],
            save() { $store.auth.updateProfile({ name: this.name, email: this.email, oab: this.oab, firm: this.firm }); $store.ui.notifySuccess($t('settings.saved')); },
        }">
        {{-- Tab headers --}}
        <div class="mb-5 flex gap-1 overflow-x-auto border-b border-themed no-scrollbar">
            @php($tabs = [
                ['i' => 0, 'key' => 'settings.tabs.profile', 'icon' => 'user'],
                ['i' => 1, 'key' => 'settings.tabs.firm', 'icon' => 'building'],
                ['i' => 2, 'key' => 'settings.tabs.notifications', 'icon' => 'bell'],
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

        {{-- Profile --}}
        <form x-show="tab === 0" @submit.prevent="save()" class="max-w-xl space-y-4">
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-heading" x-text="$t('settings.name')"></label>
                <input x-model="name" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
            </div>
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-heading" x-text="$t('settings.email')"></label>
                <input x-model="email" type="email" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
            </div>
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-heading" x-text="$t('settings.oab')"></label>
                <input x-model="oab" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
            </div>
            <button type="submit" class="focus-ring rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
        </form>

        {{-- Firm --}}
        <form x-show="tab === 1" @submit.prevent="save()" class="max-w-xl space-y-4">
            <div class="space-y-1.5">
                <label class="block text-sm font-medium text-heading" x-text="$t('settings.firmName')"></label>
                <input x-model="firm" class="focus-ring w-full rounded-lg border border-themed bg-transparent px-3.5 py-2.5 text-sm text-body" />
            </div>
            <button type="submit" class="focus-ring rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600" x-text="$t('common.save')"></button>
        </form>

        {{-- Notifications --}}
        <div x-show="tab === 2" class="max-w-xl space-y-3">
            <template x-for="k in notifKeys" :key="k">
                <label class="flex cursor-pointer items-center justify-between gap-4 rounded-xl border border-themed p-4">
                    <div>
                        <p class="text-sm font-medium text-heading" x-text="$t('settings.notif.' + k + '.title')"></p>
                        <p class="text-xs text-muted" x-text="$t('settings.notif.' + k + '.desc')"></p>
                    </div>
                    <button type="button" @click="notifs[k] = !notifs[k]" :aria-pressed="notifs[k]"
                        class="relative h-6 w-11 shrink-0 rounded-full transition" :class="notifs[k] ? 'bg-brand-500' : 'bg-gray-300 dark:bg-gray-600'">
                        <span class="absolute top-0.5 h-5 w-5 rounded-full bg-white transition" :class="notifs[k] ? 'left-[22px]' : 'left-0.5'"></span>
                    </button>
                </label>
            </template>
        </div>
    </div>
</x-layout.app>
