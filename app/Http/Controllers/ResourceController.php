<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResourceController extends Controller
{
    public function index(): View
    {
        $resources = Resource::all();

        return view('resource', ['resources' => $resources]);
    }

    public function fetch_id(string $id): View
    {
        $resource = Resource::findOrFail($id);

        return view('resource_details', compact('resource'));
    }

    public function create(): View
    {
        return view('create_form');
    }

    public function store(Request $request): RedirectResponse
    {

        $validated = $request->validate([
            'name' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'provider' => ['required', 'string', Rule::in(['aws', 'gcp', 'azure', 'oracle', 'ibm'])],
            'region' => ['required', 'string'],
            'os' => ['required', 'string'],
            'cpu_cores' => ['required', 'integer', 'min:1', 'max:128'],
            'memory_mb' => ['required', 'integer', 'min:1', 'max:1,048,576'],
            'storage_gb' => ['required', 'integer', 'min:1', 'max:65,536'],
            'type' => ['required', 'string', Rule::in(['vm', 'database', 'storage'])],
            'status' => ['required', 'string', Rule::in(['running', 'stopped', 'terminated'])],
        ]);

        Resource::create($validated);

        return redirect()->route('resources.index')->with('success', 'Resource created successfully.');
    }

    public function edit(string $id): View
    {
        $resource = Resource::findOrFail($id);

        return view('edit_form', compact('resource'));
    }

    public function update(Request $request, Resource $resource): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'provider' => ['required', 'string', Rule::in(['aws', 'gcp', 'azure', 'oracle', 'ibm'])],
            'region' => ['required', 'string'],
            'os' => ['required', 'string'],
            'cpu_cores' => ['required', 'integer', 'min:1'],
            'memory_mb' => ['required', 'integer', 'min:1'],
            'storage_gb' => ['required', 'integer', 'min:1'],
            'type' => ['required', 'string', Rule::in(['vm', 'database', 'storage'])],
            'status' => ['required', 'string', Rule::in(['running', 'stopped', 'terminated'])],

        ]);

        $resource->update($validated);

        return redirect()->route('resources.index')->with('success', 'Resource updated successfully.');
    }

    public function destroy(string $id): RedirectResponse
    {
        Resource::destroy($id);

        return redirect()->route('resources.index')->with('success', 'Resource deleted successfully');
    }
}
