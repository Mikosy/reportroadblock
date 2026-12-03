<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Office;
use App\Models\State;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OfficeController extends Controller
{
    public function index(): View
    {
        $offices = Office::query()
            ->with(['state:id,name', 'lga:id,name'])
            ->orderBy('name')
            ->paginate(20);

        return view('staff.offices.index', ['offices' => $offices]);
    }

    public function create(): View
    {
        return view('staff.offices.create', [
            'states' => State::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'lga_id' => ['nullable', 'integer', 'exists:lgas,id'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $office = Office::create([
            ...$validated,
            'lga_id' => $validated['lga_id'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('staff.offices.show', $office)->with('status', 'Office created.');
    }

    public function show(Office $office): View
    {
        $office->load(['state', 'lga']);

        return view('staff.offices.show', ['office' => $office]);
    }

    public function edit(Office $office): View
    {
        return view('staff.offices.edit', [
            'office' => $office,
            'states' => State::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(Request $request, Office $office): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'state_id' => ['required', 'integer', 'exists:states,id'],
            'lga_id' => ['nullable', 'integer', 'exists:lgas,id'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:150'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $office->update([
            ...$validated,
            'lga_id' => $validated['lga_id'] ?? null,
            'is_active' => $request->boolean('is_active', false),
        ]);

        return redirect()->route('staff.offices.show', $office)->with('status', 'Office updated.');
    }

    public function destroy(Request $request, Office $office): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        $office->delete();

        return redirect()->route('staff.offices.index')->with('status', 'Office deleted.');
    }
}