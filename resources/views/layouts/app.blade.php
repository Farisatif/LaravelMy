<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My University</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: Arial, Helvetica, sans-serif; margin: 0; background: #f3f4f6; color: #111827; }
        header { background: #1f2937; color: #fff; padding: 16px 24px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; }
        header h1 { margin: 0; font-size: 22px; }
        nav a { color: #d1d5db; text-decoration: none; margin-left: 18px; font-weight: bold; }
        nav a:hover { color: #fff; }
        main { max-width: 1000px; margin: 24px auto; padding: 0 16px 40px; }
        .card { background: #fff; border-radius: 10px; padding: 20px; margin-bottom: 24px; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        h2 { margin-top: 0; }
        label { display: block; font-weight: bold; margin: 12px 0 4px; }
        input[type=text], input[type=email], input[type=number], input[type=date], input[type=file], input[type=search] {
            width: 100%; padding: 9px 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 15px; background: #fff;
        }
        input:focus { outline: 2px solid #2563eb; border-color: #2563eb; }
        .error { color: #dc2626; font-size: 14px; }
        .success { background: #dcfce7; color: #166534; padding: 10px 14px; border-radius: 6px; }
        button, .btn { display: inline-block; background: #2563eb; color: #fff; border: 0; border-radius: 6px;
            padding: 9px 18px; font-size: 15px; cursor: pointer; text-decoration: none; margin-top: 16px; }
        button:hover, .btn:hover { background: #1d4ed8; }
        .btn-secondary { background: #6b7280; }
        .btn-danger { background: #dc2626; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-small { padding: 5px 12px; font-size: 14px; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; background: #fff; }
        th, td { border: 1px solid #e5e7eb; padding: 9px 10px; text-align: left; vertical-align: middle; }
        th { background: #f9fafb; }
        tr:nth-child(even) td { background: #f9fafb; }
        .course-img { width: 90px; height: 56px; object-fit: cover; border-radius: 6px; display: block; }
        .course-img-large { width: 100%; max-width: 480px; border-radius: 10px; display: block; margin-bottom: 16px; }
        .search-form { display: flex; gap: 10px; margin-bottom: 16px; }
        .search-form input[type=search] { flex: 1; }
        .search-form button, .search-form .btn { margin-top: 0; }
        .actions { white-space: nowrap; }
        .actions form { display: inline; }
        .actions .btn, .actions button { margin: 0 2px; }
    </style>
</head>
<body>

    <header>
        <h1>University System</h1>

        <nav>
            <a href="/">Home</a>
            <a href="/student">Student</a>
            <a href="/course">Course</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

</body>
</html>
