<!DOCTYPE html>
<html>
<head>
    <title>Machines</title>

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
            max-width: 1000px;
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
    <h1>Machines</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Machine Name</th>
            <th>Location</th>
            <th>Type</th>
            <th>Status</th>
        </tr>

        @foreach($machines as $machine)
            <tr>
                <td>{{ $machine->id }}</td>
                <td>{{ $machine->name }}</td>
                <td>{{ $machine->location }}</td>
                <td>{{ $machine->type }}</td>
                <td>{{ $machine->status }}</td>
            </tr>
        @endforeach
    </table>
</div>

</body>
</html>