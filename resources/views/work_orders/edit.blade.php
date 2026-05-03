<!DOCTYPE html>
<html>
<head>
    <title>Edit Work Order</title>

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
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }

        h1 {
            margin-bottom: 25px;
            color: #222;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 6px;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        textarea {
            height: 90px;
        }

        .btn {
            padding: 9px 15px;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-success {
            background: #198754;
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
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
    <h1>Edit Work Order</h1>

    <form action="/work-orders/{{ $workOrder->id }}" method="POST">
        @csrf
        @method('PUT')

        <label>Product Name</label>
        <input type="text" name="product_name" value="{{ $workOrder->product_name }}" required>

        <label>Quantity</label>
        <input type="number" name="quantity" value="{{ $workOrder->quantity }}" required>

        <label>Machine</label>
        <select name="machine_id" required>
            @foreach($machines as $machine)
                <option value="{{ $machine->id }}" {{ $workOrder->machine_id == $machine->id ? 'selected' : '' }}>
                    {{ $machine->name }}
                </option>
            @endforeach
        </select>

        <label>Start Date</label>
        <input type="date" name="start_date" value="{{ $workOrder->start_date }}" required>

        <label>End Date</label>
        <input type="date" name="end_date" value="{{ $workOrder->end_date }}">

        <label>Status</label>
        <select name="status" required>
            <option value="Pending" {{ $workOrder->status == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="In Progress" {{ $workOrder->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
            <option value="Completed" {{ $workOrder->status == 'Completed' ? 'selected' : '' }}>Completed</option>
        </select>

        <label>Description</label>
        <textarea name="description">{{ $workOrder->description }}</textarea>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="/work-orders" class="btn btn-secondary">Back</a>
    </form>
</div>

</body>
</html>