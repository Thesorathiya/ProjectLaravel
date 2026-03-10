<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::latest()->get();

        return view('employees.index', compact('employees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'role' => 'required',
            'email' => 'required|email|unique:employees',
            'phone' => 'required',
            'status' => 'required'
        ]);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars','public');
        }

        Employee::create($data);

        return back();
    }

    public function update(Request $request, Employee $employee)
    {
        $employee->update($request->all());
        return back();
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return back();
    }
}