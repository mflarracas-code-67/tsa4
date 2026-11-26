<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Tasks for Today</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            color: #333;
        }

        header {
            background: #1e3a8a;
            color: white;
            padding: 20px 40px;
        }

        nav {
            max-width: 1100px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav h2 {
            margin: 0;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 18px;
        }

        nav a:hover {
            text-decoration: underline;
        }

        .hero {
            max-width: 1100px;
            margin: 60px auto;
            padding: 60px 30px;
            text-align: center;
            background: white;
            border-radius: 12px;
        }

        .hero h1 {
            font-size: 38px;
            color: #1e3a8a;
            margin-bottom: 15px;
        }

        .hero p {
            font-size: 17px;
            line-height: 1.7;
            color: #666;
            max-width: 650px;
            margin: 0 auto 25px;
        }

        .button {
            display: inline-block;
            padding: 12px 22px;
            margin: 7px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .primary {
            background: #2563eb;
            color: white;
        }

        .secondary {
            background: #e2e8f0;
            color: #1e293b;
        }

        .features {
            max-width: 1100px;
            margin: 30px auto 60px;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
        }

        .feature {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }

        .feature h3 {
            color: #1e3a8a;
        }

        .feature p {
            color: #666;
            line-height: 1.6;
        }

        footer {
            background: #1e293b;
            color: white;
            text-align: center;
            padding: 20px;
        }

        @media (max-width: 600px) {
            header {
                padding: 20px;
            }

            nav {
                align-items: flex-start;
                flex-direction: column;
            }

            nav a {
                margin: 0 12px 0 0;
            }

            .hero {
                margin: 25px 15px;
                padding: 40px 20px;
            }

            .hero h1 {
                font-size: 29px;
            }
        }
    </style>
</head>
<body>

<header>
    <nav>
        <h2>Tasks for Today</h2>

        <div>
            <a href="/">Home</a>
            <a href="{{ route('tasks.index') }}">Task List</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('profile.edit') }}">Profile</a>

            @guest
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Register</a>
            @else
                <a href="{{ route('dashboard') }}">Dashboard</a>
            @endguest
        </div>
    </nav>
</header>

<main>

    <section class="hero">
        <h1>Welcome to Tasks for Today!</h1>

        <p>
            Organize your daily activities, keep track of your responsibilities,
            and monitor your progress with the Tasks for Today Management System.
        </p>

        <a href="{{ route('tasks.index') }}" class="button primary">
            View Task List
        </a>

        @guest
            <a href="{{ route('login') }}" class="button secondary">
                Get Started
            </a>
        @else
            <a href="{{ route('tasks.create') }}" class="button secondary">
                Add New Task
            </a>
        @endguest
    </section>

    <section class="features">

        <div class="feature">
            <h3>Task Management</h3>
            <p>Create, view, and update your daily tasks in one place.</p>
        </div>

        <div class="feature">
            <h3>Track Progress</h3>
            <p>Monitor pending and completed tasks to stay organized.</p>
        </div>

        <div class="feature">
            <h3>Archive Tasks</h3>
            <p>Keep your task list organized by archiving finished or unnecessary tasks.</p>
        </div>

        <div class="feature">
            <h3>Email Notifications</h3>
            <p>Receive notifications when a task is marked as completed.</p>
        </div>

    </section>

</main>

<footer>
    <p>Tasks for Today Management System | TSA4</p>
</footer>

</body>
</html>
