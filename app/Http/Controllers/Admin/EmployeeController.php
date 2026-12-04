<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(): View
    {
        $employees = User::where('role', 'employee')
            ->latest()
            ->paginate(15);

        return view('admin.employees.index', compact('employees'));
    }

    public function create(): View
    {
        return view('admin.employees.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => ['required', Password::defaults()],
        ]);

        $employee = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'employee',
            'is_active' => true,
        ]);

        ActivityLog::log($request->user()->id, 'create_employee', User::class, $employee->id, [
            'name' => $employee->name,
            'email' => $employee->email,
        ]);

        return redirect()->route('admin.employees.index')->with('success', "Akun pegawai {$employee->name} berhasil dibuat.");
    }

    public function edit(User $employee): View
    {
        if ($employee->role !== 'employee') {
            abort(404);
        }

        return view('admin.employees.edit', compact('employee'));
    }

    public function update(Request $request, User $employee): RedirectResponse
    {
        if ($employee->role !== 'employee') {
            abort(404);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($employee->id)],
            'password' => ['nullable', Password::defaults()],
            'is_active' => 'boolean',
        ]);

        $employee->name = $request->name;
        $employee->email = $request->email;
        $employee->is_active = $request->boolean('is_active');

        if ($request->filled('password')) {
            $employee->password = Hash::make($request->password);
        }

        $employee->save();

        ActivityLog::log($request->user()->id, 'update_employee', User::class, $employee->id, [
            'is_active' => $employee->is_active,
        ]);

        return redirect()->route('admin.employees.index')->with('success', "Data pegawai {$employee->name} berhasil diperbarui.");
    }
}

