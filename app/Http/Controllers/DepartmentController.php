<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepartmentController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status', 'all');
        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $query = Department::withCount(['tenders', 'bills', 'budgetHeads']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('head_of_department', 'like', "%{$search}%");
            });
        }

        if (in_array($status, ['active', 'inactive'], true)) {
            $query->where('status', $status);
        }

        $departments = (clone $query)->orderBy('id', 'asc')->paginate($perPage)->withQueryString();
        $cardDepartments = (clone $query)->orderBy('id', 'asc')->get();

        $totalDepartments = Department::count();
        $activeDepartments = Department::where('status', 'active')->count();
        $activeTrackingPct = $totalDepartments > 0 ? (int) round(($activeDepartments / $totalDepartments) * 100) : 0;

        return view('departments.index', compact(
            'departments',
            'cardDepartments',
            'totalDepartments',
            'activeDepartments',
            'activeTrackingPct',
            'search',
            'status',
            'perPage'
        ));
    }

    public function create()
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized. Only admins can create departments.');
        }

        return view('departments.create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:departments,code',
            'cost_center_description' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'head_of_department' => 'nullable|string|max:255',
            'contact_no' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
        ], [
            'name.required' => 'Department Name is required.',
            'code.required' => 'Cost Center is required.',
            'code.unique' => 'This Cost Center identifier is already registered.',
            'cost_center_description.required' => "Department Name (Bill 'To' Section) is required.",
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));
        $validated['budget_allocated'] = 0;

        $dept = Department::create($validated);

        \App\Models\ActivityLog::record(
            action: 'created',
            module: 'Departments',
            description: "Created department [{$dept->name}] ({$dept->code}).",
            subject: $dept
        );

        return redirect()->route('departments.index')->with('success', "Department '{$dept->name}' ({$dept->code}) created successfully.");
    }

    public function show(Department $department)
    {
        $department->load(['releases.creator', 'bills.vendor', 'budgetHeads']);
        $totalAllocated = $department->originalBudgetTotal();
        $totalReleased = $department->releasedBudgetTotal();
        $totalSpent = $department->expenditureTotal();
        $availableReleased = $department->releasedBalanceTotal();
        $unreleased = max(0, $totalAllocated - $totalReleased);
        $budgetHeads = $department->budgetHeads()->orderBy('head_code')->get();

        return view('departments.show', compact('department', 'totalAllocated', 'totalReleased', 'totalSpent', 'availableReleased', 'unreleased', 'budgetHeads'));
    }

    public function edit(Department $department)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        return view('departments.create', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:departments,code,' . $department->id,
            'cost_center_description' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'head_of_department' => 'nullable|string|max:255',
            'contact_no' => 'nullable|string|max:50',
            'status' => 'required|in:active,inactive',
        ], [
            'name.required' => 'Department Name is required.',
            'code.required' => 'Cost Center is required.',
            'code.unique' => 'This Cost Center identifier is already registered.',
            'cost_center_description.required' => "Department Name (Bill 'To' Section) is required.",
        ]);

        $validated['code'] = strtoupper(trim($validated['code']));

        $department->update($validated);

        \App\Models\ActivityLog::record(
            action: 'updated',
            module: 'Departments',
            description: "Updated department [{$department->name}] ({$department->code}).",
            subject: $department
        );

        return redirect()->route('departments.index')->with('success', "Department '{$department->name}' ({$department->code}) updated successfully.");
    }

    public function destroy(Department $department)
    {
        if (!Auth::user()->isAdmin() && !Auth::user()->hasPermission('departments.manage')) {
            abort(403, 'Unauthorized.');
        }

        $dependencies = [];
        if ($department->budgetHeads()->exists()) {
            $dependencies[] = 'budget allocation heads';
        }
        if ($department->releases()->exists()) {
            $dependencies[] = 'budget releases';
        }
        if ($department->bills()->exists()) {
            $dependencies[] = 'bills/invoices';
        }
        if ($department->tenders()->exists()) {
            $dependencies[] = 'tenders';
        }

        if (!empty($dependencies)) {
            return redirect()->route('departments.index')->with(
                'error',
                "Cannot delete department '{$department->name}' ({$department->code}) because it has associated " . implode(', ', $dependencies) . '.'
            );
        }

        $name = $department->name;
        $code = $department->code;

        try {
            $department->delete();
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('departments.index')->with(
                'error',
                "Cannot delete department '{$name}' ({$code}) because it is referenced by existing financial or operational records."
            );
        }

        \App\Models\ActivityLog::record(
            action: 'deleted',
            module: 'Departments',
            description: "Deleted department [{$name}] ({$code}).",
            properties: ['name' => $name, 'code' => $code]
        );

        return redirect()->route('departments.index')->with('success', "Department '{$name}' deleted successfully.");
    }
}
