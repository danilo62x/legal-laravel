@php($lawyers = \App\Support\LeData::lawyers())
<x-layout.marketing :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8" x-data>
        <div class="mx-auto max-w-2xl text-center">
            <h1 class="text-title-md font-bold text-heading" x-text="$t('teamPage.title')"></h1>
            <p class="mt-4 text-muted" x-text="$t('teamPage.subtitle')"></p>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($lawyers as $lawyer)
                <x-legal.lawyer-card :lawyer="$lawyer" />
            @endforeach
        </div>
    </div>
</x-layout.marketing>
