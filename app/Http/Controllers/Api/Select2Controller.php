<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Select2Controller extends Controller
{
    public function employees(Request $request): JsonResponse
    {
        $query = Employee::query()->with(['position', 'department']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('branch_id')) {
            $query->where('branch_id', $request->branch_id);
        }

        $employees = $query->limit($request->get('limit', 50))->get();

        return response()->json($employees->map(fn($e) => [
            'id' => $e->id,
            'text' => "{$e->code} - {$e->full_name}",
            'full_name' => $e->full_name,
            'code' => $e->code,
            'department' => $e->department?->name,
            'position' => $e->position?->name,
        ]));
    }

    public function departments(Request $request): JsonResponse
    {
        $query = Department::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $departments = $query->limit($request->get('limit', 50))->get();

        return response()->json($departments->map(fn($d) => [
            'id' => $d->id,
            'text' => "{$d->code} - {$d->name}",
        ]));
    }

    public function positions(Request $request): JsonResponse
    {
        $query = Position::with('department');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        $positions = $query->limit($request->get('limit', 50))->get();

        return response()->json($positions->map(fn($p) => [
            'id' => $p->id,
            'text' => "{$p->code} - {$p->name}",
            'department' => $p->department?->name,
        ]));
    }

    public function branches(Request $request): JsonResponse
    {
        $query = Branch::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }

        $branches = $query->limit($request->get('limit', 50))->get();

        return response()->json($branches->map(fn($b) => [
            'id' => $b->id,
            'text' => "{$b->code} - {$b->name}",
        ]));
    }
}
