<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LeaveType;
use Illuminate\Http\Request;

class LeaveTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('role:admin,hr');
    }

    public function index()
    {
        $leaveTypes = LeaveType::all();
        return view('admin.leave-types.index', compact('leaveTypes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'days_allowed' => 'required|integer|min:1',
            'is_paid' => 'boolean',
        ]);

        LeaveType::create($data);

        return redirect()->route('admin.leave-types.index')->with('success', 'Leave type created.');
    }

    public function update(Request $request, LeaveType $leaveType)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'days_allowed' => 'required|integer|min:1',
            'is_paid' => 'boolean',
        ]);

        $leaveType->update($data);

        return redirect()->route('admin.leave-types.index')->with('success', 'Leave type updated.');
    }

    public function destroy(LeaveType $leaveType)
    {
        $leaveType->delete();
        return redirect()->route('admin.leave-types.index')->with('success', 'Leave type deleted.');
    }
}
