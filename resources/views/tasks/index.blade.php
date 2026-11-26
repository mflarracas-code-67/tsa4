<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task List - TSA4</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        nav {
            margin-bottom: 25px;
        }

        nav a {
            margin-right: 18px;
            text-decoration: none;
            color: #2563eb;
        }

        h1 {
            margin-bottom: 10px;
        }

        .button {
            display: inline-block;
            background: #2563eb;
            color: white;
            padding: 10px 16px;
            border-radius: 5px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }

        .pending {
            color: #d97706;
            font-weight: bold;
        }

        .completed {
            color: #16a34a;
            font-weight: bold;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 5px;
            margin: 15px 0;
        }

        .actions a {
            margin-right: 8px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #777;
        }
    </style>
</head>
<body>

<div class="container">

    <nav>
        <a href="/">Home</a>
        <a href="/tasks">Task List</a>
        <a href="/about">About</a>
        <a href="/profile">Profile</a>

        @guest
            <a href="/login">Login</a>
            <a href="/register">Register</a>
        @else
            <span>Welcome, {{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endguest
    </nav>

    <h1>Tasks for Today Management System</h1>
    <p>View and manage your daily tasks.</p>

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @auth
        <a href="{{ route('tasks.create') }}" class="button">+ Add New Task</a>
    @else
        <p><a href="{{ route('login') }}">Login</a> to create and manage tasks.</p>
    @endauth

    <table>
        <thead>
            <tr>
                <th>Task</th>
                <th>Description</th>
                <th>Date</th>
                <th>Status</th>
                @auth
                    <th>Actions</th>
                @endauth
            </tr>
        </thead>

        <tbody>
            @forelse($tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->description ?? 'No description' }}</td>
                    <td>{{ $task->task_date->format('M d, Y') }}</td>
                    <td class="{{ $task->status }}">
                        {{ ucfirst($task->status) }}
                    </td>

                    @auth
                        <td class="actions">
                            <a href="{{ route('tasks.show', $task) }}">View</a>
                            <a href="{{ route('tasks.edit', $task) }}">Edit</a>

                            <form action="{{ route('tasks.destroy', $task) }}"
                                  method="POST"
                                  style="display:inline;"
                                  onsubmit="return confirm('Are you sure you want to archive this task?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Archive</button>
                            </form>
                        </td>
                    @endauth
                </tr>
            @empty
                <tr>
                    <td colspan="@auth 5 @else 4 @endauth" class="empty">
                        No active tasks available.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
