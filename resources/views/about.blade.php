<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - TSA4</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 35px;
            border-radius: 10px;
        }

        nav {
            margin-bottom: 30px;
        }

        nav a {
            margin-right: 18px;
            text-decoration: none;
            color: #2563eb;
        }

        h1 {
            color: #1e293b;
        }

        h2 {
            margin-top: 30px;
            color: #2563eb;
        }

        p, li {
            line-height: 1.7;
        }

        .footer {
            margin-top: 35px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            color: #777;
            font-size: 14px;
        }
    </style>
</head>
<body>

<div class="container">

    <nav>
        <a href="/">Home</a>
        <a href="{{ route('tasks.index') }}">Task List</a>
        <a href="/about">About</a>
        <a href="/profile">Profile</a>
    </nav>

    <h1>About the Tasks for Today Management System</h1>

    <p>
        The Tasks for Today Management System is a web-based application
        designed to help users organize, monitor, and manage their daily
        activities efficiently.
    </p>

    <h2>Purpose of the System</h2>

    <p>
        This system provides a simple platform for recording tasks,
        updating task information, tracking completion status, and
        organizing daily responsibilities.
    </p>

    <h2>System Features</h2>

    <ul>
        <li>Create and manage tasks.</li>
        <li>View task details.</li>
        <li>Update task information and status.</li>
        <li>Archive tasks without permanently deleting them.</li>
        <li>User registration and login.</li>
        <li>Email notification when a task is marked as completed.</li>
    </ul>

    <h2>Technologies Used</h2>

    <ul>
        <li>Laravel Framework</li>
        <li>PHP</li>
        <li>SQLite Database</li>
        <li>HTML and CSS</li>
        <li>JavaScript and Vite</li>
    </ul>

    <div class="footer">
        <p>Tasks for Today Management System | TSA4</p>
    </div>

</div>

</body>
</html>
