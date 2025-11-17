<?php

namespace App\Http\Controllers;

use App\Http\Requests\EmployeeRequest;
use App\Models\Company;
use App\Models\Employee;
use App\Notifications\NewEmployeeAdded;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class EmployeeController extends Controller
{
    public function index(Request $request): Response
    {
        $employees = Employee::with('company')->latest();

        if ($request->first_name) {
            $employees->where('first_name', 'LIKE', '%' . $request->first_name . '%');
        }

        if ($request->last_name) {
            $employees->where('last_name', 'LIKE', '%' . $request->last_name . '%');
        }

        if ($request->email) {
            $employees->where('email', 'LIKE', '%' . $request->email . '%');
        }

        if ($request->company) {
            $employees->whereHas('company', function ($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->company . '%');
            });
        }

        if ($request->start_date && $request->end_date) {
            $employees->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59',
            ]);
        }


        return Inertia::render('Employee/Index', [
            'employees' => $employees->paginate(2)->withQueryString(),
            'companies' => Company::select(['id', 'name'])->latest()->get()->map(function ($company) {
                return [
                    'label' => $company->name,
                    'value' => $company->id,
                ];
            }),
            'filters' => [
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'company' => $request->company,
            ]
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Employee/Create', [
            'companies' => Company::select(['id', 'name'])->latest()->get()->map(function ($company) {
                return [
                    'label' => $company->name,
                    'value' => $company->id,
                ];
            }),
        ]);
    }

    public function store(EmployeeRequest $request): RedirectResponse
    {
        $employee = Employee::create($request->all());

        $employee->company->notify(new NewEmployeeAdded($employee));

        return Redirect::route('employee.index')->with('success', 'Employee created successfully');
    }

    public function update(Employee $employee, EmployeeRequest $request): RedirectResponse
    {
        $employee->update($request->all());
        return Redirect::back()->with('success', 'Employee updated successfuly');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();
        return Redirect::back()->with('success', 'Employee deleted successfuly');
    }
}
