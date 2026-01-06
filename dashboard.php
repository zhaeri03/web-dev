<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f9;
        }
        .navbar {
            background-color: #333;
            color: white;
            padding: 10px;
            text-align: center;
        }
        .sidebar {
            width: 200px;
            height: 100vh;
            background-color: #2c3e50;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            color: white;
        }
        .sidebar a {
            display: block;
            padding: 10px;
            color: white;
            text-decoration: none;
            margin: 5px 0;
        }
        .sidebar a:hover {
            background-color: #575757;
        }
        .content {
            margin-left: 220px;
            padding: 20px;
        }
        .card {
            background-color: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .card h3 {
            margin-top: 0;
        }
    </style>
</head>
<body>

    <div class="navbar">
        <h1>Simple Dashboard</h1>
    </div>

    <div class="sidebar">
        <a href="#">Dashboard</a>
        <a href="#">Reports</a>
        <a href="#">Settings</a>
        <a href="#">Logout</a>
    </div>

    <div class="content">
        <div class="card">
            <h3>Overview</h3>
            <p>Welcome to the simple dashboard! This section gives you an overview of your data.</p>
        </div>

        <div class="card">
            <h3>Latest Activities</h3>
            <ul>
                <li>Activity 1 - Description</li>
                <li>Activity 2 - Description</li>
                <li>Activity 3 - Description</li>
            </ul>
        </div>

        <div class="card">
            <h3>Statistics</h3>
            <p>Data analysis and reports will appear here in a graphical format.</p>
        </div>
    </div>

</body>
</html>
