<!DOCTYPE html>
<html>
<head>
    <title>Production Dashboard</title>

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
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #222;
            margin-bottom: 30px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }

        .card h2 {
            margin: 0;
            font-size: 34px;
            color: #0d6efd;
        }

        .card p {
            margin: 8px 0 0;
            color: #555;
            font-size: 15px;
        }

        .links {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.08);
        }

        .btn {
            padding: 10px 16px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-right: 10px;
            color: white;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: #0d6efd;
        }

        .btn-success {
            background: #198754;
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
    <h1>Production Dashboard</h1>

    <div class="cards">
        <div class="card">
            <h2>{{ $machineCount }}</h2>
            <p>Total Machines</p>
        </div>

        <div class="card">
            <h2>{{ $workOrderCount }}</h2>
            <p>Total Work Orders</p>
        </div>

        <div class="card">
            <h2>{{ $inProgressCount }}</h2>
            <p>In Progress</p>
        </div>

        <div class="card">
            <h2>{{ $completedCount }}</h2>
            <p>Completed</p>
        </div>
    </div>

    <div class="links">
        <h2>Quick Actions</h2>

        <a href="/work-orders" class="btn btn-primary">View Work Orders</a>
        <a href="/work-orders/create" class="btn btn-success">Create Work Order</a>
        <a href="/machines" class="btn btn-primary">View Machines</a>
    </div>
</div>

</body>
</html>