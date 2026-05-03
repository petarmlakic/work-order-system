<?php

namespace App\Http\Controllers;

use App\Models\Machine;
use App\Models\WorkOrder;

class DashboardController extends Controller
{
    public function index()
    {
        $machineCount = Machine::count();
        $workOrderCount = WorkOrder::count();
        $completedCount = WorkOrder::where('status', 'Completed')->count();
        $inProgressCount = WorkOrder::where('status', 'In Progress')->count();

        return view('dashboard', compact(
            'machineCount',
            'workOrderCount',
            'completedCount',
            'inProgressCount'
        ));
    }
}