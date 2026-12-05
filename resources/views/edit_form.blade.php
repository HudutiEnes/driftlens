@extends('layouts.app')

@section('title', 'Edit Resource #' . $resource->id)

@section('content')
    <main class="mx-auto max-w-2xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-4">
            <a href="{{ route('resources.index') }}"
                class="inline-flex items-center gap-1.5 text-xs font-medium text-abyss-muted transition hover:text-abyss-accent">
                ← Back to Resources
            </a>
        </div>

        <div class="rounded-xl border border-abyss-border bg-abyss-surface p-6 sm:p-8">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h1 class="text-xl font-semibold text-abyss-text">Edit Resource</h1>
                    <p class="mt-1 text-sm text-abyss-muted">
                        Updating <span class="font-medium text-abyss-text">{{ $resource->name }}</span>
                        (#{{ $resource->id }}).
                    </p>
                </div>
                <span
                    class="rounded-md border border-abyss-border bg-abyss-elevated px-2.5 py-1 font-mono text-xs text-abyss-muted">
                    ID: {{ $resource->id }}
                </span>
            </div>

            @if ($errors->any())
                <div class="mt-5 rounded-lg border border-rose-500/40 bg-rose-950/40 p-3.5 text-xs text-rose-300">
                    <ul class="list-disc space-y-1 pl-4">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('resources.update', $resource->id) }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-abyss-text">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $resource->name) }}"
                        class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">
                    @error('name')
                        <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-abyss-text">Description</label>
                    <textarea id="description" name="description" rows="4"
                        class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">{{ old('description', $resource->description) }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div>
                        <label for="provider" class="block text-sm font-medium text-abyss-text">Provider</label>
                        <select id="provider" name="provider"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text focus:border-abyss-accent focus:outline-none">
                            @php
                                $selectedProvider = old('provider', $resource->provider);
                            @endphp
                            <option value="aws" @selected($selectedProvider === 'aws')>AWS</option>
                            <option value="gcp" @selected($selectedProvider === 'gcp')>Google Cloud</option>
                            <option value="azure" @selected($selectedProvider === 'azure')>Azure</option>
                            <option value="oracle" @selected($selectedProvider === 'oracle')>Oracle</option>
                            <option value="ibm" @selected($selectedProvider === 'ibm')>IBM</option>
                        </select>
                        @error('provider')
                            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="region" class="block text-sm font-medium text-abyss-text">Region</label>
                        <input id="region" type="text" name="region" value="{{ old('region', $resource->region) }}"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">
                        @error('region')
                            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="os" class="block text-sm font-medium text-abyss-text">Operating System</label>
                        <input id="os" type="text" name="os" value="{{ old('os', $resource->os) }}"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">
                        @error('os')
                            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div>
                        <label for="cpu_cores" class="block text-sm font-medium text-abyss-text">CPU Cores</label>
                        <input id="cpu_cores" type="number" name="cpu_cores"
                            value="{{ old('cpu_cores', $resource->cpu_cores) }}"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">
                        @error('cpu_cores')
                            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="memory_mb" class="block text-sm font-medium text-abyss-text">Memory (MB)</label>
                        <input id="memory_mb" type="number" name="memory_mb"
                            value="{{ old('memory_mb', $resource->memory_mb) }}"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">
                        @error('memory_mb')
                            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="storage_gb" class="block text-sm font-medium text-abyss-text">Storage (GB)</label>
                        <input id="storage_gb" type="number" name="storage_gb"
                            value="{{ old('storage_gb', $resource->storage_gb) }}"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">
                        @error('storage_gb')
                            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="type" class="block text-sm font-medium text-abyss-text">Type</label>
                        <select id="type" name="type"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text focus:border-abyss-accent focus:outline-none">
                            @php
                                $selectedType = old('type', $resource->type);
                            @endphp
                            <option value="vm" @selected($selectedType === 'virtual machine' || $selectedType === 'vm')>
                                Virtual Machine
                            </option>
                            <option value="database" @selected($selectedType === 'database')>Database</option>
                            <option value="storage" @selected($selectedType === 'storage')>Storage</option>
                        </select>
                        @error('type')
                            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-abyss-text">Status</label>
                        <select id="status" name="status"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text focus:border-abyss-accent focus:outline-none">
                            @php
                                $selectedStatus = old('status', $resource->status);
                            @endphp
                            <option value="running" @selected($selectedStatus === 'running')>Running</option>
                            <option value="stopped" @selected($selectedStatus === 'stopped')>Stopped</option>
                            <option value="terminated" @selected($selectedStatus === 'terminated')>Terminated</option>
                        </select>
                        @error('status')
                            <p class="mt-1.5 text-xs text-rose-300">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('resources.index') }}"
                        class="rounded-lg border border-abyss-border bg-abyss-elevated px-4 py-2.5 text-sm font-medium text-abyss-text transition hover:border-abyss-accent">
                        Cancel
                    </a>
                    <button type="submit"
                        class="rounded-lg bg-abyss-accent px-5 py-2.5 text-sm font-semibold text-abyss-canvas transition hover:opacity-90">
                        Update Resource
                    </button>
                </div>
            </form>
        </div>
    </main>
@endsection
