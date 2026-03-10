<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

<!-- Navbar -->
<div class="navbar">
    <div class="logo">ERP Dashboard</div>

    <ul class="nav-links">
        <li><a href="#">Employee</a></li>
        <li><a href="#">Project Details</a></li>
        <li><a href="#">Today Task Submission</a></li>
        <li><a href="#">User Profile</a></li>
    </ul>

    <form method="POST" action="/logout">
        @csrf
        <button type="submit" class="logout-btn">Logout</button>
    </form>
</div>

<!-- Main Content -->
<div class="container">
    
    <div class="card">
        <a href="{{ route('employees.index') }}" class="card-link">
            <div class="card-content">
                <h3>Employee</h3>
                <p>Manage all employee records and information.</p>
            </div>
        </a>
    </div>

    <div class="card">
        <h3>Project Details</h3>
        <p>View and manage ongoing and completed projects.</p>
    </div>

    <div class="card">
        <h3>Today Task Submission</h3>
        <p>Track daily submitted tasks from employees.</p>
    </div>

    <div class="card">
        <h3>User Profile</h3>
        <p>View and update your account information.</p>
    </div>

</div>

</body>
</html>