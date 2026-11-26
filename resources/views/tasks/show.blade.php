<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Details - TSA4</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        nav a {
            margin-right: 15px;
            color: #2563eb;
            text-decoration: none;
        }

        h1 {
            margin-top: 25px;
        }

        .detail {
            margin: 20px 0;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .label {
            font-weight: bold;
            display: block;
            margin-bottom: 7px;
        }

        .pending {
            color: #d97706;
            font-weight: bold;
        }

        .completed {
            color: #16a34a;
            font-weight: bold;
        }

        .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 16px;
            border-radius: 5px;
            text-decoration: none;
            margin-top: 15px;
        }

        .back {
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">

    <nav>
        <a href="/">Home</a>
        <a href="{{ route('tasks.index') }}">Task List</a>
        <a href="/about">About</a>
    </nav>

    <h1>Task Details</h1>
    <p>View the complete information for this task.</p>

    <div class="detail">
        <span class="label">Task Title</span>
        {{ $task->title }}
    </div>

    <div class="detail">
        <span class="label">Description</span>
        {{ $task->description ?? 'No description provided.' }}
    </div>

    <div class="detail">
        <span class="label">Task Date</span>
        {{ $task->task_date->format('F d, Y') }}
    </div>

    <div class="detail">
        <span class="label">Status</span>
        <span class="{{ $task->status }}">
            {{ ucfirst($task->status) }}
        </span>
    </div>

    <a href="{{ route('tasks.edit', $task) }}" class="button">Edit Task</a>

    <p>
        <a href="{{ route('tasks.index') }}" class="back">← Back to Task List</a>
    </p>

</div>

</body>
</html>
