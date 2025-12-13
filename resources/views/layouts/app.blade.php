<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Laravel LMS' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <style>
        body {
            background: #eef1f7;
            font-family: "Inter", Arial, sans-serif;
        }

        .navbar-custom {
            background: linear-gradient(90deg, #6a11cb, #2575fc);
            padding: 15px 0;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 22px;
            color: #fff !important;
            letter-spacing: 0.6px;
        }

        .nav-btn {
            border-radius: 20px;
            padding: 6px 16px;
            border: none;
            font-weight: 500;
        }

        .nav-btn:hover {
            background: rgba(255,255,255,0.2) !important;
        }

        .content-wrapper {
            margin-top: 40px;
            margin-bottom: 40px;
        }

        .content-card {
            background: #ffffff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
        }

        footer {
            margin-top: 40px;
            padding: 20px 0;
            background: #2c2f33;
            color: #ccc;
            text-align: center;
            font-size: 14px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-custom shadow-sm">
    <div class="container">

        <a class="navbar-brand" href="/">Laravel LMS</a>

        <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto gap-3">
                <li class="nav-item">
                    <a class="btn btn-light nav-btn" href="{{ route('students.index') }}">Students</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-light nav-btn" href="{{ route('courses.index') }}">Courses</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-light nav-btn" href="{{ route('professors.index') }}">Professors</a>
                </li>
            </ul>
        </div>

    </div>
</nav>

<div class="container content-wrapper">
    <div class="content-card">
        @yield('content')
    </div>
</div>

<footer>
    Laravel LMS © 2025
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
