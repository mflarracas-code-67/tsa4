<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Task - TSA4</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 650px;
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

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 100px;
        }

        button {
            margin-top: 22px;
            padding: 11px 18px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .back {
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 5px;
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

    <h1>Edit Task</h1>
    <p>Update the information for this task.</p>

    <form action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="title">Task Title</label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title', $task->title) }}"
            required
        >
        @error('title')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="description">Description</label>
        <textarea
            id="description"
            name="description"
        >{{ old('description', $task->description) }}</textarea>
        @error('description')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="task_date">Task Date</label>
        <input
            type="date"
            id="task_date"
            name="task_date"
            value="{{ old('task_date', $task->task_date->format('Y-m-d')) }}"
            required
        >
        @error('task_date')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="pending" {{ old('status', $task->status) == 'pending' ? 'selected' : '' }}>
                Pending
            </option>
            <option value="completed" {{ old('status', $task->status) == 'completed' ? 'selected' : '' }}>
                Completed
            </option>
        </select>
        @error('status')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Update Task</button>
    </form>

    <p><a href="{{ route('tasks.index') }}" class="back">← Back to Task List</a></p>

</div>

</body>
</html>
