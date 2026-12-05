@extends('layouts.app')

@section('title', $resource->name . ' - Resource #' . $resource->id)

@section('content')
    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Top Navigation & Actions --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <a href="{{ route('resources.index') }}"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-abyss-muted transition hover:text-abyss-accent">
                    ← Back to Resources
                </a>

                <div class="mt-2 flex flex-wrap items-center gap-3">
                    <h1 class="text-2xl font-semibold tracking-tight text-abyss-text">
                        {{ $resource->name }}
                    </h1>
                    <span
                        class="rounded-md border border-abyss-border bg-abyss-elevated px-2.5 py-0.5 font-mono text-xs text-abyss-muted">
                        #{{ $resource->id }}
                    </span>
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
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('resources.edit', $resource->id) }}"
                    class="rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2 text-xs font-medium text-abyss-text transition hover:border-abyss-accent">
                    Edit Resource
                </a>

                <form method="POST" action="{{ route('resources.destroy', $resource->id) }}"
                    onsubmit="return confirm('Delete resource {{ addslashes($resource->name) }}?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="rounded-lg border border-rose-500/40 bg-rose-950/40 px-3.5 py-2 text-xs font-medium text-rose-300 transition hover:bg-rose-900/50">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        {{-- Flash Feedback --}}
        @if (session('success'))
            <div
                class="mt-5 rounded-lg border border-abyss-accent/40 bg-abyss-accent/10 px-4 py-3 text-sm text-abyss-accent">
                {{ session('success') }}
            </div>
        @endif

        {{-- Compute Capacity Strip --}}
        <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="rounded-xl border border-abyss-border bg-abyss-surface p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-abyss-muted">CPU Cores</p>
                <p class="mt-1 text-xl font-semibold text-abyss-text">{{ $resource->cpu_cores }} cores</p>
            </div>

            <div class="rounded-xl border border-abyss-border bg-abyss-surface p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-abyss-muted">Memory (RAM)</p>
                <p class="mt-1 text-xl font-semibold text-abyss-text">{{ $resource->memory_mb }} MB</p>
            </div>

            <div class="rounded-xl border border-abyss-border bg-abyss-surface p-4">
                <p class="text-xs font-medium uppercase tracking-wider text-abyss-muted">Storage</p>
                <p class="mt-1 text-xl font-semibold text-abyss-text">{{ $resource->storage_gb }} GB</p>
            </div>
        </div>

        {{-- Configuration & Metadata Panel --}}
        <div class="mt-6 rounded-xl border border-abyss-border bg-abyss-surface p-6">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-abyss-muted">
                Configuration & Environment
            </h2>

            @if (!empty($resource->description))
                <p class="mt-3 rounded-lg border border-abyss-border bg-abyss-elevated/60 p-3.5 text-sm text-abyss-text">
                    {{ $resource->description }}
                </p>
            @endif

            <dl class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg border border-abyss-border bg-abyss-elevated p-3.5">
                    <dt class="text-xs text-abyss-muted">Resource ID</dt>
                    <dd class="mt-1 font-mono text-sm font-medium text-abyss-text">{{ $resource->id }}</dd>
                </div>

                <div class="rounded-lg border border-abyss-border bg-abyss-elevated p-3.5">
                    <dt class="text-xs text-abyss-muted">Type</dt>
                    <dd class="mt-1 text-sm font-medium capitalize text-abyss-text">{{ $resource->type }}</dd>
                </div>

                <div class="rounded-lg border border-abyss-border bg-abyss-elevated p-3.5">
                    <dt class="text-xs text-abyss-muted">Provider</dt>
                    <dd class="mt-1 text-sm font-medium uppercase text-abyss-text">{{ $resource->provider }}</dd>
                </div>

                <div class="rounded-lg border border-abyss-border bg-abyss-elevated p-3.5">
                    <dt class="text-xs text-abyss-muted">Region</dt>
                    <dd class="mt-1 font-mono text-sm font-medium text-abyss-text">{{ $resource->region }}</dd>
                </div>

                <div class="rounded-lg border border-abyss-border bg-abyss-elevated p-3.5 sm:col-span-2">
                    <dt class="text-xs text-abyss-muted">Operating System</dt>
                    <dd class="mt-1 text-sm font-medium text-abyss-text">{{ $resource->os }}</dd>
                </div>

                <div class="rounded-lg border border-abyss-border bg-abyss-elevated p-3.5 sm:col-span-2">
                    <dt class="text-xs text-abyss-muted">Current Status</dt>
                    <dd class="mt-1 text-sm font-medium capitalize text-abyss-text">{{ $resource->status }}</dd>
                </div>
            </dl>
        </div>
    </main>
@endsection
