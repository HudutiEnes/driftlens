@extends('layouts.app')

@section('title', 'Resources')

@section('content')
    <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Header & Primary Action --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight text-abyss-text">
                    Resources
                </h1>
                <p class="mt-1 text-sm text-abyss-muted">
                    Compute nodes, regions, operating systems, and capacity across all machines.
                </p>
            </div>

            <a href="{{ route('resources.create') }}"
                class="inline-flex items-center justify-center rounded-lg bg-abyss-accent px-4 py-2.5 text-sm font-semibold text-abyss-canvas transition hover:opacity-90">
                + Create Resource
            </a>
        </div>

        {{-- Flash Feedback --}}
        @if (session('success'))
            <div
                class="mt-5 rounded-lg border border-abyss-accent/40 bg-abyss-accent/10 px-4 py-3 text-sm text-abyss-accent">
                {{ session('success') }}
            </div>
        @endif

        {{-- Summary Strip --}}
        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="rounded-xl border border-abyss-border bg-abyss-surface p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-abyss-muted">Total Machines</p>
                <p class="mt-1 text-xl font-semibold text-abyss-text">{{ $resources->count() }}</p>
            </div>

            <div class="rounded-xl border border-abyss-border bg-abyss-surface p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-abyss-muted">Running</p>
                <p class="mt-1 text-xl font-semibold text-abyss-accent">
                    {{ $resources->where('status', 'running')->count() }}
                </p>
            </div>

            <div class="rounded-xl border border-abyss-border bg-abyss-surface p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-abyss-muted">Total vCPUs</p>
                <p class="mt-1 text-xl font-semibold text-abyss-text">{{ $resources->sum('cpu_cores') }}</p>
            </div>

            <div class="rounded-xl border border-abyss-border bg-abyss-surface p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-abyss-muted">Total Storage</p>
                <p class="mt-1 text-xl font-semibold text-abyss-text">{{ $resources->sum('storage_gb') }} GB</p>
            </div>
        </div>

        @if ($resources->isEmpty())
            <div class="mt-6 rounded-xl border border-abyss-border bg-abyss-surface p-10 text-center">
                <p class="text-base font-medium text-abyss-text">No resources found yet</p>
                <p class="mt-1 text-sm text-abyss-muted">Add your first machine or cloud resource to start tracking it.</p>
                <a href="{{ route('resources.create') }}"
                    class="mt-4 inline-flex items-center rounded-lg bg-abyss-accent px-4 py-2 text-sm font-semibold text-abyss-canvas transition hover:opacity-90">
                    Create Resource
                </a>
            </div>
        @else
            {{-- Mobile Card Layout (< sm) --}}
            <div class="mt-6 space-y-4 md:hidden">
                @foreach ($resources as $resource)
                    <div class="rounded-xl border border-abyss-border bg-abyss-surface p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="text-xs font-mono text-abyss-muted">#{{ $resource->id }}</span>
                                <h2 class="text-base font-semibold text-abyss-text">{{ $resource->name }}</h2>
                                <p class="text-xs text-abyss-muted">
                                    {{ strtoupper($resource->provider) }} · {{ $resource->region }} · {{ $resource->os }}
                                </p>
                            </div>

                            <span @class([
                                'rounded-full px-2.5 py-0.5 text-xs font-medium capitalize',
                                'bg-abyss-accent/15 text-abyss-accent' => $resource->status === 'running',
                                'bg-amber-500/15 text-amber-300' => $resource->status === 'stopped',
                                'bg-rose-500/15 text-rose-300' => !in_array($resource->status, [
                                    'running',
                                    'stopped',
                                ]),
                            ])>
                                {{ $resource->status }}
                            </span>
                        </div>

                        <dl class="mt-4 grid grid-cols-3 gap-2 rounded-lg bg-abyss-elevated p-3 text-center">
                            <div>
                                <dt class="text-[11px] text-abyss-muted">CPU</dt>
                                <dd class="text-sm font-medium text-abyss-text">{{ $resource->cpu_cores }} cores</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] text-abyss-muted">RAM</dt>
                                <dd class="text-sm font-medium text-abyss-text">{{ $resource->memory_mb }} MB</dd>
                            </div>
                            <div>
                                <dt class="text-[11px] text-abyss-muted">Storage</dt>
                                <dd class="text-sm font-medium text-abyss-text">{{ $resource->storage_gb }} GB</dd>
                            </div>
                        </dl>

                        <div class="mt-4 flex items-center justify-end gap-2 border-t border-abyss-border pt-3">
                            <a href="{{ route('resources.show', $resource->id) }}"
                                class="rounded-lg border border-abyss-border bg-abyss-elevated px-3 py-1.5 text-xs font-medium text-abyss-text transition hover:border-abyss-accent">
                                View
                            </a>
                            <a href="{{ route('resources.edit', $resource->id) }}"
                                class="rounded-lg border border-abyss-border bg-abyss-elevated px-3 py-1.5 text-xs font-medium text-abyss-text transition hover:border-abyss-accent">
                                Edit
                            </a>
                            <form method="POST" action="{{ route('resources.destroy', $resource->id) }}"
                                onsubmit="return confirm('Delete resource {{ addslashes($resource->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="rounded-lg border border-rose-500/40 bg-rose-950/40 px-3 py-1.5 text-xs font-medium text-rose-300 transition hover:bg-rose-900/50">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Desktop Table Layout (md+) --}}
            <div class="mt-6 hidden overflow-x-auto rounded-xl border border-abyss-border bg-abyss-surface md:block">
                <table class="min-w-full divide-y divide-abyss-border text-left text-sm">
                    <thead class="bg-abyss-elevated text-xs font-medium uppercase tracking-wider text-abyss-muted">
                        <tr>
                            <th scope="col" class="px-4 py-3.5">ID</th>
                            <th scope="col" class="px-4 py-3.5">Name</th>
                            <th scope="col" class="px-4 py-3.5">Status</th>
                            <th scope="col" class="px-4 py-3.5">OS</th>
                            <th scope="col" class="px-4 py-3.5">Provider</th>
                            <th scope="col" class="px-4 py-3.5">Region</th>
                            <th scope="col" class="px-4 py-3.5">CPU</th>
                            <th scope="col" class="px-4 py-3.5">RAM</th>
                            <th scope="col" class="px-4 py-3.5">Storage</th>
                            <th scope="col" class="px-4 py-3.5 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-abyss-border">
                        @foreach ($resources as $resource)
                            <tr class="transition hover:bg-abyss-elevated/60">
                                <td class="whitespace-nowrap px-4 py-3.5 font-mono text-xs text-abyss-muted">
                                    #{{ $resource->id }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-medium text-abyss-text">
                                    <a href="{{ route('resources.show', $resource->id) }}" class="hover:text-abyss-accent">
                                        {{ $resource->name }}
                                    </a>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5">
                                    <span @class([
                                        'inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium capitalize',
                                        'bg-abyss-accent/15 text-abyss-accent' => $resource->status === 'running',
                                        'bg-amber-500/15 text-amber-300' => $resource->status === 'stopped',
                                        'bg-rose-500/15 text-rose-300' => !in_array($resource->status, [
                                            'running',
                                            'stopped',
                                        ]),
                                    ])>
                                        {{ $resource->status }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-abyss-text">{{ $resource->os }}</td>
                                <td class="whitespace-nowrap px-4 py-3.5 uppercase text-abyss-muted">
                                    {{ $resource->provider }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 font-mono text-xs text-abyss-muted">
                                    {{ $resource->region }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-abyss-text">
                                    {{ $resource->cpu_cores }} cores
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-abyss-text">
                                    {{ $resource->memory_mb }} MB
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-abyss-text">
                                    {{ $resource->storage_gb }} GB
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-2">
                                        <a href="{{ route('resources.show', $resource->id) }}"
                                            class="rounded-md border border-abyss-border bg-abyss-elevated px-2.5 py-1 text-xs font-medium text-abyss-text transition hover:border-abyss-accent">
                                            View
                                        </a>
                                        <a href="{{ route('resources.edit', $resource->id) }}"
                                            class="rounded-md border border-abyss-border bg-abyss-elevated px-2.5 py-1 text-xs font-medium text-abyss-text transition hover:border-abyss-accent">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('resources.destroy', $resource->id) }}"
                                            onsubmit="return confirm('Delete resource {{ addslashes($resource->name) }}?');"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="rounded-md border border-rose-500/40 bg-rose-950/40 px-2.5 py-1 text-xs font-medium text-rose-300 transition hover:bg-rose-900/50">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </main>
@endsection
