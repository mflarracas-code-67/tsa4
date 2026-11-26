<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Task Completed Notification</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">

    <h2>Task Completed!</h2>

    <p>Hello,</p>

    <p>A task has been successfully marked as completed in your Tasks for Today Management System.</p>

    <h3>Task Details</h3>

    <p><strong>Task:</strong> {{ $task->title }}</p>

    <p><strong>Description:</strong> {{ $task->description ?? 'No description provided.' }}</p>

    <p><strong>Date:</strong> {{ $task->task_date->format('F d, Y') }}</p>

    <p><strong>Status:</strong> {{ ucfirst($task->status) }}</p>

    <p>Congratulations on completing your task!</p>

    <p>
        Regards,<br>
        Tasks for Today Management System
    </p>

</body>
</html>
