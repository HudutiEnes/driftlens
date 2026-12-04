@extends('layouts.app')

@section('title', 'Create Resource')

@section('content')
    <main class="mx-auto max-w-2xl px-4 py-10">
        <div class="rounded-xl border border-abyss-border bg-abyss-surface p-6 sm:p-8">
            <h1 class="text-xl font-semibold text-abyss-text">Create Resource</h1>
            <p class="mt-1 text-sm text-abyss-muted">Configure compute, location, and state parameters.</p>

            <form method="POST" action="{{ route('resources.store') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-abyss-text">Name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                        class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">
                    @error('name')
                        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-abyss-text">Description</label>
                    <textarea id="description" name="description" rows="4"
                        class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div>
                        <label for="provider" class="block text-sm font-medium text-abyss-text">Provider</label>
                        <select id="provider" name="provider"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text focus:border-abyss-accent focus:outline-none">
                            <option value="">Select provider</option>
                            @foreach ($providers ?? ['aws', 'gcp', 'azure', 'ibm', 'oracle'] as $provider)
                                <option value="{{ $provider }}" @selected(old('provider') === $provider)>
                                    {{ strtoupper($provider) }}
                                </option>
                            @endforeach
                        </select>
                        @error('provider')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="region" class="block text-sm font-medium text-abyss-text">Region</label>
                        <input id="region" type="text" name="region" value="{{ old('region') }}"
                            placeholder="e.g. eu-central-1"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">
                        @error('region')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="os" class="block text-sm font-medium text-abyss-text">OS</label>
                        <input id="os" type="text" name="os" value="{{ old('os') }}"
                            placeholder="e.g. Ubuntu 24.04 LTS"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">
                        @error('os')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div>
                        <label for="cpu_cores" class="block text-sm font-medium text-abyss-text">CPU Cores</label>
                        <input id="cpu_cores" type="number" name="cpu_cores" value="{{ old('cpu_cores') }}" min="1"
                            step="1"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">
                        @error('cpu_cores')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="memory_mb" class="block text-sm font-medium text-abyss-text">Memory (MB)</label>
                        <input id="memory_mb" type="number" name="memory_mb" value="{{ old('memory_mb') }}" min="128"
                            step="1"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">
                        @error('memory_mb')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="storage_gb" class="block text-sm font-medium text-abyss-text">Storage (GB)</label>
                        <input id="storage_gb" type="number" name="storage_gb" value="{{ old('storage_gb') }}"
                            min="1" step="1"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text placeholder:text-abyss-muted focus:border-abyss-accent focus:outline-none">
                        @error('storage_gb')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                    <div>
                        <label for="type" class="block text-sm font-medium text-abyss-text">Type</label>
                        <select id="type" name="type"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text focus:border-abyss-accent focus:outline-none">
                            <option value="">Select type</option>
                            @foreach ($types ?? ['virtual machine', 'database', 'storage'] as $type)
                                <option value="{{ $type }}" @selected(old('type') === $type)>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-medium text-abyss-text">Status</label>
                        <select id="status" name="status"
                            class="mt-1.5 block w-full rounded-lg border border-abyss-border bg-abyss-elevated px-3.5 py-2.5 text-sm text-abyss-text focus:border-abyss-accent focus:outline-none">
                            <option value="">Select status</option>
                            @foreach ($statuses ?? ['running', 'stopped', 'terminated'] as $status)
                                <option value="{{ $status }}" @selected(old('status') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                        @error('status')
                            <p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="rounded-lg bg-abyss-accent px-5 py-2.5 text-sm font-semibold text-abyss-canvas transition hover:opacity-90 focus:outline-none">
                        Create Resource
                    </button>
                </div>
            </form>
        </div>
    </main>
@endsection
