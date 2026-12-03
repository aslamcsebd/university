<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index(Request $request)
    {
        $query = Faculty::withCount(['departments', 'programs'])->latest()->orderByDesc('id');
        if ($request->filled('search')) { $query->where('name', 'like', '%'.$request->search.'%'); }
        $faculties = $query->paginate($this->adminRowsPerPage())->withQueryString();
        $allFaculties = Faculty::orderBy('name')->get(['id', 'name']);
        return view('academic.faculties.index', compact('faculties', 'allFaculties'));
    }

    public function check(Request $request)
    {
        $id = $request->query('id');
        $exists = function (string $field, string $value) use ($id) {
            if ($value === '') { return false; }
            return Faculty::where($field, $value)
                ->when($id, fn ($query) => $query->where('id', '!=', $id))
                ->exists();
        };

        return response()->json([
            'name' => $exists('name', trim((string) $request->query('name'))),
            'short_name' => $exists('short_name', trim((string) $request->query('short_name'))),
            'code' => $exists('code', trim((string) $request->query('code'))),
        ]);
    }

    public function create() { return view('academic.faculties.create'); }

    public function store(Request $request)
    {
        $shortName = $request->input('short_name');
        if (! $request->filled('code') && is_string($shortName) && $shortName !== '') {
            $request->merge(['code' => strtoupper($shortName)]);
        }
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:faculties,name',
            'short_name'  => 'required|string|max:10|unique:faculties,short_name',
            'code'        => 'nullable|string|max:20|unique:faculties,code',
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        Faculty::create($validated);
        return redirect()->route('faculties.index')->with('success', 'Faculty created successfully.');
    }

    public function edit(Faculty $faculty)
    {
        return view('academic.faculties.edit', compact('faculty'));
    }

    public function update(Request $request, Faculty $faculty)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255|unique:faculties,name,'.$faculty->id,
            'short_name'  => 'required|string|max:10|unique:faculties,short_name,'.$faculty->id,
            'code'        => 'nullable|string|max:20|unique:faculties,code,'.$faculty->id,
            'description' => 'nullable|string',
            'is_active'   => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        $faculty->update($validated);
        return redirect()->route('faculties.index')->with('success', 'Faculty updated successfully.');
    }

    public function destroy(Faculty $faculty)
    {
        if ($faculty->departments()->count() > 0) {
            return back()->with('error', 'Cannot delete faculty with departments.');
        }
        $faculty->delete();
        return redirect()->route('faculties.index')->with('success', 'Faculty deleted.');
    }
}
