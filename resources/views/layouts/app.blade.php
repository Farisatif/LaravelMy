<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My University</title>
    <style>
        /* Modern official theme, mobile-first */
        :root {
            --navy: #0f2a44; --navy-2: #1b3f63; --gold: #c5a253;
            --bg: #eef1f6; --card: #fff; --ink: #1c2733; --muted: #5b6b7d;
            --line: #d9e1ea; --danger: #b42318; --ok-bg: #e7f4ec; --ok: #17663a;
            --radius: 14px; --shadow: 0 6px 24px rgba(15,42,68,.08);
        }
        * { box-sizing: border-box; }
        body { font-family: system-ui, "Segoe UI", Tahoma, Arial, sans-serif; margin: 0; background: var(--bg); color: var(--ink); line-height: 1.55; }
        header { position: sticky; top: 0; z-index: 10; background: linear-gradient(135deg, var(--navy), var(--navy-2)); color: #fff;
            padding: 14px 20px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
            border-bottom: 3px solid var(--gold); box-shadow: var(--shadow); }
        header h1 { margin: 0; font-size: 20px; font-weight: 700; letter-spacing: .3px; }
        nav { display: flex; gap: 6px; flex-wrap: wrap; }
        nav a { color: #dbe6f2; text-decoration: none; font-size: 14px; font-weight: 600; padding: 7px 14px; border-radius: 999px; }
        nav a:hover, nav a.active { background: rgba(255,255,255,.14); color: #fff; }
        main { max-width: 1060px; margin: 22px auto; padding: 0 14px 48px; }
        .card { background: var(--card); border: 1px solid var(--line); border-radius: var(--radius); padding: 22px; margin-bottom: 22px; box-shadow: var(--shadow); }
        h2 { margin: 0 0 6px; font-size: 24px; color: var(--navy); }
        h3 { color: var(--navy); font-size: 16px; margin: 18px 0 12px; }
        .subtitle { color: var(--muted); margin: 0 0 8px; }
        label { display: block; font-weight: 600; font-size: 14px; color: #33475e; margin: 0 0 6px; }
        input[type=text], input[type=email], input[type=number], input[type=date], input[type=file], input[type=search] {
            width: 100%; padding: 11px 13px; border: 1.5px solid var(--line); border-radius: 10px; font-size: 16px; background: #fbfcfe; color: var(--ink);
        }
        input:focus { outline: none; border-color: var(--navy); box-shadow: 0 0 0 3px rgba(15,42,68,.14); background: #fff; }
        .form-grid { display: grid; grid-template-columns: 1fr; gap: 16px; }
        .error { color: var(--danger); font-size: 13.5px; display: block; margin-top: 5px; }
        .success { background: var(--ok-bg); color: var(--ok); border: 1px solid #bfe3cd; padding: 12px 16px; border-radius: 10px; font-weight: 600; }
        button, .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; background: var(--navy); color: #fff;
            border: 1.5px solid var(--navy); border-radius: 10px; padding: 11px 22px; font-size: 15px; font-weight: 600;
            cursor: pointer; text-decoration: none; min-height: 44px; }
        button:hover, .btn:hover { background: var(--navy-2); }
        .btn-secondary { background: #fff; color: var(--navy); }
        .btn-secondary:hover { background: #eef2f6; }
        .btn-danger { background: #fff; color: var(--danger); border-color: var(--danger); }
        .btn-danger:hover { background: var(--danger); color: #fff; }
        .btn-small { padding: 7px 14px; font-size: 13.5px; min-height: 36px; border-radius: 8px; }
        .form-actions { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; font-size: 14.5px; }
        th, td { padding: 11px 12px; text-align: left; vertical-align: middle; border-bottom: 1px solid var(--line); }
        th { color: var(--muted); font-size: 12.5px; text-transform: uppercase; letter-spacing: .7px; }
        tbody tr:hover td { background: #f4f7fb; }
        .course-img { width: 92px; height: 58px; object-fit: cover; border: 1px solid var(--line); border-radius: 8px; display: block; }
        .course-img-large { width: 100%; max-width: 560px; aspect-ratio: 16/9; object-fit: cover; border: 1px solid var(--line); border-radius: var(--radius); display: block; margin-bottom: 18px; }
        .search-form { display: flex; gap: 10px; margin-bottom: 18px; }
        .search-form input[type=search] { flex: 1; min-width: 0; }
        .actions { white-space: nowrap; }
        .actions form { display: inline; }
        .actions .btn, .actions button { margin: 2px; }
        .detail p { margin: 8px 0; }
        .home-links { display: grid; grid-template-columns: 1fr; gap: 16px; margin-top: 18px; }
        .home-links a { display: block; background: var(--card); border: 1px solid var(--line); border-radius: var(--radius);
            padding: 24px; text-decoration: none; color: var(--navy); font-size: 19px; font-weight: 700; box-shadow: var(--shadow); }
        .home-links a span { display: block; font-size: 14px; font-weight: 400; color: var(--muted); margin-top: 5px; }
        .home-links a:hover { border-color: var(--gold); }

        @media (min-width: 720px) {
            .form-grid { grid-template-columns: 1fr 1fr; }
            .form-grid .field-wide { grid-column: 1 / -1; }
            .home-links { grid-template-columns: 1fr 1fr; }
            main { padding: 0 20px 56px; }
        }

        /* Phones: tables become cards, everything stacks */
        @media (max-width: 719px) {
            header { padding: 12px 14px; }
            header h1 { font-size: 18px; }
            nav a { padding: 6px 11px; font-size: 13.5px; }
            .card { padding: 18px 16px; border-radius: 12px; }
            h2 { font-size: 21px; }
            .search-form { flex-wrap: wrap; }
            .search-form input[type=search] { flex: 1 1 100%; }
            .search-form button, .search-form .btn { flex: 1; }
            .form-actions button, .form-actions .btn { flex: 1; }
            table, tbody, tr, td { display: block; width: 100%; }
            thead { display: none; }
            tbody tr { border: 1px solid var(--line); border-radius: 12px; padding: 10px 14px; margin-bottom: 14px; background: #fff; }
            td { border: none; padding: 6px 0; display: flex; justify-content: space-between; align-items: center; gap: 14px; text-align: right; word-break: break-word; }
            td::before { content: attr(data-label); font-weight: 700; color: var(--muted); font-size: 12.5px; text-transform: uppercase; letter-spacing: .6px; text-align: left; }
            td.actions { justify-content: flex-start; flex-wrap: wrap; white-space: normal; padding-top: 10px; }
            td.actions::before { content: none; }
            td .course-img { width: 100%; height: 150px; }
            td[data-label="Image"] { flex-direction: column; align-items: stretch; text-align: left; }
            .empty-row td { justify-content: center; text-align: center; }
            .empty-row td::before { content: none; }
        }
    </style>
</head>
<body>

    <header>
        <h1>University System</h1>

        <nav>
            <a href="/" class="{{ request()->is('/') ? 'active' : '' }}">Home</a>
            <a href="/student" class="{{ request()->is('student*') ? 'active' : '' }}">Student</a>
            <a href="/course" class="{{ request()->is('course*') ? 'active' : '' }}">Course</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

</body>
</html>
