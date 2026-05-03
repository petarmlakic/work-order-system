<!DOCTYPE html>
<html>
<head>
    <title>Work Orders</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 40px;
        }

        .navbar {
            background: #222;
            padding: 15px 40px;
            margin: -40px -40px 40px -40px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .navbar form {
            margin-left: auto;
        }

        .navbar button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 5px;
            cursor: pointer;
        }

        .container {
            max-width: 1200px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }

        h1 {
            margin-bottom: 20px;
            color: #222;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .filter-form {
            display: flex;
            gap: 10px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }

        .filter-form input,
        .filter-form select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
            min-width: 170px;
        }

        .btn {
            padding: 8px 14px;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
            display: inline-block;
        }

        .btn-primary {
            background: #0d6efd;
            color: white;
        }

        .btn-warning {
            background: #ffc107;
            color: black;
        }

        .btn-danger {
            background: #dc3545;
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #222;
            color: white;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        .empty-message {
            text-align: center;
            padding: 20px;
            color: #666;
        }

        .status-pending {
            color: #856404;
            font-weight: bold;
        }

        .status-progress {
            color: #0d6efd;
            font-weight: bold;
        }

        .status-completed {
            color: #198754;
            font-weight: bold;
        }
    </style>
</head>

<body>

<nav class="navbar">
    <a href="/dashboard">Dashboard</a>
    <a href="/work-orders">Work Orders</a>
    <a href="/machines">Machines</a>

    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Logout</button>
    </form>
</nav>

<div class="container">

    <div class="top-bar">
        <h1>Work Orders</h1>
        <a href="/work-orders/create" class="btn btn-primary">Create Work Order</a>
    </div>

    <form method="GET" action="/work-orders" class="filter-form">
        <input 
            type="text" 
            name="search" 
            placeholder="Search product..." 
            value="{{ request('search') }}"
        >

        <select name="status">
            <option value="">All Statuses</option>
            <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="In Progress" {{ request('status') == 'In Progress' ? 'selected' : '' }}>In Progress</option>
            <option value="Completed" {{ request('status') == 'Completed' ? 'selected' : '' }}>Completed</option>
        </select>

        <select name="machine_id">
            <option value="">All Machines</option>
            @foreach($machines as $machine)
                <option value="{{ $machine->id }}" {{ request('machine_id') == $machine->id ? 'selected' : '' }}>
                    {{ $machine->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="/work-orders" class="btn btn-secondary">Reset</a>
    </form>

    <table>
        <tr>
            <th>ID</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Machine</th>
            <th>Status</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Actions</th>
        </tr>

        @forelse($workOrders as $workOrder)
            <tr>
                <td>{{ $workOrder->id }}</td>
                <td>{{ $workOrder->product_name }}</td>
                <td>{{ $workOrder->quantity }}</td>
                <td>{{ $workOrder->machine->name }}</td>

                <td>
                    @if($workOrder->status == 'Pending')
                        <span class="status-pending">{{ $workOrder->status }}</span>
                    @elseif($workOrder->status == 'In Progress')
                        <span class="status-progress">{{ $workOrder->status }}</span>
                    @elseif($workOrder->status == 'Completed')
                        <span class="status-completed">{{ $workOrder->status }}</span>
                    @else
                        {{ $workOrder->status }}
                    @endif
                </td>

                <td>{{ $workOrder->start_date }}</td>
                <td>{{ $workOrder->end_date }}</td>

                <td>
                    <a href="/work-orders/{{ $workOrder->id }}/edit" class="btn btn-warning">Edit</a>

                    <form action="/work-orders/{{ $workOrder->id }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8" class="empty-message">No work orders found.</td>
            </tr>
        @endforelse
    </table>

</div>

</body>
</html>