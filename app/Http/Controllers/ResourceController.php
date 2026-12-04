<?php

namespace App\Http\Controllers;

use App\Models\Resource;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;
use Laravel\Mcp\Request;

class ResourceController extends Controller
{
    public function index(): View
    {
        $resources = Resource::all();

        return view('resource', ['resources' => $resources]);
    }

    public function create(): View
    {
        return view('create_form');
    }

    public function store(Request $request) : RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'description' => ['nullable','string'],
            'provider' => ['required', 'string', Rule::in(['aws', 'gcp', 'azure', 'oracle', 'ibm'])],
            'region' => ['required', 'string'],
            'os' => ['required', 'string'],
            'cpu_cores' => ['required', 'integer', 'min:1'],
            'memory_mb' => ['required', 'integer', 'min:1'],
            'storage_gb' => ['required', 'integer', 'min:1'],
            'type' => ['required', 'string', Rule::in(['virtual machine', 'database', 'storage'])],
            'status' => ['required', 'string', Rule::in(['running', 'stopped', 'terminated'])],
        ]);

        Resource::create($validated);

        return redirect()->route('resources.index')->with('success', 'Resource created successfully.');
    }
}
