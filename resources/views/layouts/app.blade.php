<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My University</title>
    <style>
        /* Formal institutional theme */
        * { box-sizing: border-box; }
        body { font-family: "Segoe UI", Tahoma, Arial, sans-serif; margin: 0; background: #eceff3; color: #1c2733; line-height: 1.55; }
        header { background: #0f2a44; color: #fff; padding: 18px 32px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; border-bottom: 4px solid #c5a253; }
        header h1 { margin: 0; font-family: Georgia, "Times New Roman", serif; font-size: 24px; font-weight: normal; letter-spacing: .5px; }
        nav a { color: #cfdae6; text-decoration: none; margin-left: 26px; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 1.2px; }
        nav a:hover { color: #c5a253; }
        main { max-width: 1040px; margin: 32px auto; padding: 0 20px 48px; }
        .card { background: #fff; border: 1px solid #d4dbe3; border-top: 3px solid #0f2a44; border-radius: 2px; padding: 26px 30px; margin-bottom: 28px; box-shadow: 0 2px 6px rgba(15,42,68,.07); }
        h2 { margin-top: 0; font-family: Georgia, "Times New Roman", serif; font-weight: normal; color: #0f2a44; border-bottom: 1px solid #d4dbe3; padding-bottom: 10px; }
        h3 { color: #0f2a44; font-size: 16px; text-transform: uppercase; letter-spacing: .8px; }
        label { display: block; font-weight: 600; font-size: 14px; color: #33475e; margin: 14px 0 5px; }
        input[type=text], input[type=email], input[type=number], input[type=date], input[type=file], input[type=search] {
            width: 100%; padding: 10px 12px; border: 1px solid #b9c4d0; border-radius: 2px; font-size: 15px; background: #fdfdfe; color: #1c2733;
        }
        input:focus { outline: none; border-color: #0f2a44; box-shadow: 0 0 0 2px rgba(15,42,68,.15); }
        .error { color: #9b1c1c; font-size: 13.5px; }
        .success { background: #e8f2e9; color: #1e5631; border-left: 4px solid #1e5631; padding: 11px 16px; border-radius: 2px; }
        button, .btn { display: inline-block; background: #0f2a44; color: #fff; border: 1px solid #0f2a44; border-radius: 2px;
            padding: 10px 22px; font-size: 14px; font-weight: 600; letter-spacing: .6px; text-transform: uppercase; cursor: pointer; text-decoration: none; margin-top: 18px; }
        button:hover, .btn:hover { background: #1b3f63; }
        .btn-secondary { background: #fff; color: #0f2a44; }
        .btn-secondary:hover { background: #eef2f6; }
        .btn-danger { background: #fff; color: #9b1c1c; border-color: #9b1c1c; }
        .btn-danger:hover { background: #9b1c1c; color: #fff; }
        .btn-small { padding: 5px 13px; font-size: 12.5px; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; background: #fff; font-size: 14.5px; }
        th, td { border: 1px solid #d4dbe3; padding: 10px 12px; text-align: left; vertical-align: middle; }
        th { background: #0f2a44; color: #fff; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: .7px; }
        tr:nth-child(even) td { background: #f4f7fa; }
        tr:hover td { background: #eaf0f6; }
        .course-img { width: 92px; height: 58px; object-fit: cover; border: 1px solid #d4dbe3; border-radius: 2px; display: block; }
        .course-img-large { width: 100%; max-width: 520px; border: 1px solid #d4dbe3; border-radius: 2px; display: block; margin-bottom: 18px; }
        .search-form { display: flex; gap: 10px; margin-bottom: 18px; }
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
