<?php

namespace App\Http\Controllers;

use App\Models\Career;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index()
    {
        $careers = Career::visible()->latest()->paginate(10);
        return view('backend.carees.index', compact('careers'));
    }

    public function create()
    {
        return view('backend.carees.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category'    => ['required', 'string', 'max:255'],
            'type'        => ['required', 'string', 'max:255'],
            'location'    => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status'      => ['required', 'in:0,1'],
        ]);

        Career::create($validated);

        return redirect()->route('backend.careers.index')
            ->with('success', 'Career opening created successfully.');
    }

    public function toggleStatus(Career $career): RedirectResponse
    {
        $newStatus = (int) $career->status === Career::STATUS_ACTIVE
            ? Career::STATUS_INACTIVE
            : Career::STATUS_ACTIVE;

        $career->update(['status' => $newStatus]);

        return redirect()->route('backend.careers.index')
            ->with('success', 'Career status updated successfully.');
    }

    public function edit(Career $career)
    {
        return view('backend.carees.edit', compact('career'));
    }

    public function update(Request $request, Career $career): RedirectResponse
    {
        $validated = $request->validate([
            'category'    => ['required', 'string', 'max:255'],
            'type'        => ['required', 'string', 'max:255'],
            'location'    => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status'      => ['required', 'in:0,1,2'],
        ]);

        $career->update($validated);

        return redirect()->route('backend.careers.index')
            ->with('success', 'Career updated successfully.');
    }

    public function destroy(Career $career): RedirectResponse
    {
        $career->update(['status' => Career::STATUS_DELETED]);

        return redirect()->route('backend.careers.index')
            ->with('success', 'Career deleted successfully.');
    }
}
