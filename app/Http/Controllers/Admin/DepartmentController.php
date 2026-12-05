<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
   public function index(Request $request)
{
    $allDepartments = Department::all();   // KPI গণনার জন্য

    $departments = Department::query()
        ->when(in_array($request->status, ['active', 'inactive']),
            fn ($q) => $q->where('status', $request->status))
        ->latest()
        ->get();

    return view('admin.department.index', [
        'departments'    => $departments,
        'activeCount'    => $allDepartments->where('status', 'active')->count(),
        'inactiveCount'  => $allDepartments->where('status', 'inactive')->count(),
        'totalCount'     => $allDepartments->count(),
        'currentStatus'  => $request->status,
    ]);
}

public function toggleStatus(int $id)
{
    $department = Department::findOrFail($id);
    $department->update([
        'status' => $department->status === 'active' ? 'inactive' : 'active',
    ]);

    return back()->with('success', 'Department status updated.');
}

    public function create()
    {
        return view('admin.department.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'nullable|in:active,inactive',
        ]);

        $validated['status'] = $validated['status'] ?? 'active';

        Department::create($validated);

        return redirect()->route('admin.department.index')
            ->with('success', 'Department created successfully.');
    }

    public function edit(int $id)
    {
        $department = Department::findOrFail($id);
        return view('admin.department.edit', compact('department'));
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:active,inactive',
        ]);

        $department = Department::findOrFail($id);
        $department->update($validated);

        return redirect()->route('admin.department.index')
            ->with('success', 'Department updated successfully.');
    }

    public function destroy(int $id)
    {
        Department::findOrFail($id)->delete();

        return redirect()->route('admin.department.index')
            ->with('success', 'Department deleted successfully.');
    }
}