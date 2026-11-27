{{-- Filter toolbar wired to the persisted legal-store case filters. Mirrors legal/react FilterBar. --}}
@php($areas = ['civel', 'trabalhista', 'criminal', 'tributario', 'familia'])
@php($statuses = ['ativo', 'suspenso', 'arquivado', 'encerrado'])
<div class="surface-card flex flex-wrap items-center gap-2 rounded-xl border p-3" x-data>
    <div class="relative min-w-[180px] flex-1">
        <span class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted">
            <x-icon name="search" :size="16" />
        </span>
        <input x-model="$store.legal.filters.query" :placeholder="$t('filters.search')"
            class="focus-ring h-10 w-full rounded-lg border border-themed bg-transparent py-2 pr-3 pl-9 text-sm text-body" />
    </div>

    <select x-model="$store.legal.filters.area" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
        <option value="" x-text="$t('filters.allAreas')"></option>
        @foreach ($areas as $a)
            <option value="{{ $a }}" x-text="$t('area.{{ $a }}')"></option>
        @endforeach
    </select>

    <select x-model="$store.legal.filters.status" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
        <option value="" x-text="$t('filters.allStatus')"></option>
        @foreach ($statuses as $s)
            <option value="{{ $s }}" x-text="$t('caseStatus.{{ $s }}')"></option>
        @endforeach
    </select>

    <select x-model="$store.legal.filters.responsibleId" class="focus-ring h-10 rounded-lg border border-themed bg-transparent px-3 text-sm text-body">
        <option value="" x-text="$t('filters.allLawyers')"></option>
        <template x-for="l in $store.legal.lawyers" :key="l.id">
            <option :value="l.id" x-text="l.name"></option>
        </template>
    </select>

    <button type="button" @click="$store.legal.resetFilters()"
        class="focus-ring inline-flex h-10 items-center gap-1.5 rounded-lg border border-themed px-3 text-sm text-muted transition hover:text-body">
        <x-icon name="refresh-cw" :size="15" /> <span x-text="$t('filters.clear')"></span>
    </button>
</div>
