<x-layout.blank :pageTitle="$pageTitle ?? null">
    <div class="relative flex min-h-screen items-center justify-center bg-gradient-to-br from-brand-50 via-white to-brand-100 px-4 py-10 dark:from-gray-900 dark:via-gray-dark dark:to-gray-900"
        x-data="{ loading: false }">
        <div class="absolute inset-0 -z-10 overflow-hidden">
            <div class="absolute -top-32 -right-32 h-96 w-96 rounded-full bg-brand-200/40 blur-3xl dark:bg-brand-500/10"></div>
            <div class="absolute -bottom-32 -left-32 h-96 w-96 rounded-full bg-success-100/60 blur-3xl dark:bg-brand-700/10"></div>
        </div>

        <div class="w-full max-w-md">
            <div class="mb-6 flex flex-col items-center">
                <a href="{{ route('home') }}" class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-500 text-white shadow-theme-md"><x-icon name="scale" :size="26" /></a>
                <h1 class="mt-5 text-title-sm font-bold text-heading" x-text="$t('auth.registerTitle')"></h1>
                <p class="mt-2 text-center text-sm text-muted" x-text="$t('auth.registerSubtitle')"></p>
            </div>

            <div class="surface-card rounded-2xl border p-6 shadow-theme-md md:p-8">
                <form method="POST" action="{{ route('register.submit') }}" class="space-y-5" @submit="loading = true">
                    @csrf
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.name')"></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="user" :size="18" /></span>
                            <input name="name" required value="{{ old('name') }}" :placeholder="$t('auth.namePh')"
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.email')"></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="mail" :size="18" /></span>
                            <input name="email" type="email" required value="{{ old('email') }}" placeholder="advogado@escritorio.com"
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                        </div>
                    </div>
                    <div>
                        <label class="mb-2 block text-sm font-medium text-heading" x-text="$t('auth.password')"></label>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"><x-icon name="lock" :size="18" /></span>
                            <input name="password" type="password" required placeholder="••••••••"
                                class="h-11 w-full rounded-lg border border-themed bg-gray-50 pl-10 pr-3 text-sm text-body outline-none focus:border-brand-300 focus-ring dark:bg-gray-900" />
                        </div>
                    </div>

                    <button type="submit" :disabled="loading"
                        class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600 focus-ring disabled:opacity-60">
                        <template x-if="loading"><span class="h-4 w-4 animate-spin rounded-full border-2 border-white/30 border-t-white"></span></template>
                        <template x-if="!loading"><span x-text="$t('auth.registerCta')"></span></template>
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-sm text-muted">
                <span x-text="$t('auth.haveAccount')"></span>
                <a href="{{ route('login') }}" class="font-medium text-brand-500 hover:text-brand-600" x-text="$t('auth.loginCta')"></a>
            </p>
            <p class="mt-6 text-center text-xs text-muted">
                <a href="{{ route('home') }}" class="hover:text-brand-500">← <span x-text="$t('brand')"></span></a>
            </p>
        </div>
    </div>
</x-layout.blank>
