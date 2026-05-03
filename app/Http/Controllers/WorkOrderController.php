<?php

namespace App\Http\Controllers;

use App\Models\WorkOrder;
use App\Models\Machine;
use Illuminate\Http\Request;

class WorkOrderController extends Controller
{
    public function index(Request $request)
    {
    $query = WorkOrder::with('machine');

    if ($request->search) {
        $query->where('product_name', 'like', '%' . $request->search . '%');
    }

    if ($request->status) {
        $query->where('status', $request->status);
    }

    if ($request->machine_id) {
        $query->where('machine_id', $request->machine_id);
    }

    $workOrders = $query->get();
    $machines = Machine::all();

    return view('work_orders.index', compact('workOrders', 'machines'));
    }

    public function create()
    {
        $machines = Machine::all();

        return view('work_orders.create', compact('machines'));
    }

    public function store(Request $request)
    {
        WorkOrder::create([
            'product_name' => $request->product_name,
            'quantity' => $request->quantity,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
            'description' => $request->description,
            'machine_id' => $request->machine_id,
            'user_id' => 1,
        ]);

        return redirect('/work-orders');
    }

    public function edit(WorkOrder $workOrder)
    {
        $machines = Machine::all();

        return view('work_orders.edit', compact('workOrder', 'machines'));
    }

    public function update(Request $request, WorkOrder $workOrder)
    {
        $workOrder->update([
            'product_name' => $request->product_name,
            'quantity' => $request->quantity,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => $request->status,
            'description' => $request->description,
            'machine_id' => $request->machine_id,
        ]);

        return redirect('/work-orders');
    }

    public function destroy(WorkOrder $workOrder)
    {
        $workOrder->delete();

        return redirect('/work-orders');
    }
}