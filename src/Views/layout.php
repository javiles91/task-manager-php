<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:       #0a0a0a;
            --surface:  #111111;
            --border:   #222222;
            --accent:   #e63946;
            --accent2:  #f4a261;
            --text:     #f0f0f0;
            --muted:    #666666;
            --pending:  #3a86ff;
            --progress: #f4a261;
            --done:     #2dc653;
            --high:     #e63946;
            --medium:   #f4a261;
            --low:      #3a86ff;
            --radius:   10px;
        }

        body {
            background: var(--bg);
            color: var(--text);
            font-family: 'DM Mono', monospace;
            font-size: 14px;
            min-height: 100vh;
        }

        a { color: inherit; text-decoration: none; }

        /* NAV */
        nav {
            border-bottom: 1px solid var(--border);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 60px;
            position: sticky;
            top: 0;
            background: var(--bg);
            z-index: 100;
        }

        .nav-logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.3rem;
            letter-spacing: -0.5px;
        }

        .nav-logo span { color: var(--accent); }

        .nav-links { display: flex; align-items: center; gap: 1.5rem; }

        .nav-links a {
            color: var(--muted);
            font-size: 13px;
            transition: color 0.2s;
        }

        .nav-links a:hover { color: var(--text); }

        .nav-user {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-size: 13px;
        }

        .nav-user span { color: var(--muted); }

        .btn-logout {
            color: var(--accent) !important;
            border: 1px solid var(--accent);
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 12px;
            transition: all 0.2s;
        }

        .btn-logout:hover {
            background: var(--accent);
            color: #fff !important;
        }

        /* MAIN */
        main { max-width: 960px; margin: 0 auto; padding: 2.5rem 2rem; }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 20px;
            border-radius: var(--radius);
            font-family: 'DM Mono', monospace;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.15s;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
        }

        .btn-primary:hover { background: #c1121f; }

        .btn-ghost {
            background: transparent;
            color: var(--muted);
            border: 1px solid var(--border);
        }

        .btn-ghost:hover { color: var(--text); border-color: #444; }

        .btn-danger {
            background: transparent;
            color: var(--accent);
            border: 1px solid var(--accent);
        }

        .btn-danger:hover { background: var(--accent); color: #fff; }

        .btn-sm { padding: 6px 12px; font-size: 12px; }

        /* FORMS */
        .form-group { margin-bottom: 1.25rem; }

        label {
            display: block;
            font-size: 12px;
            color: var(--muted);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        input, textarea, select {
            width: 100%;
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            padding: 10px 14px;
            border-radius: var(--radius);
            font-family: 'DM Mono', monospace;
            font-size: 14px;
            transition: border-color 0.2s;
            outline: none;
        }

        input:focus, textarea:focus, select:focus {
            border-color: var(--accent);
        }

        textarea { resize: vertical; min-height: 100px; }

        select option { background: var(--surface); }

        /* ALERTS */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius);
            font-size: 13px;
            margin-bottom: 1.5rem;
            border-left: 3px solid;
        }

        .alert-error { background: #1a0a0a; border-color: var(--accent); color: #ff8080; }
        .alert-success { background: #0a1a0a; border-color: var(--done); color: #80ff80; }

        /* BADGES */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 500;
            letter-spacing: 0.3px;
        }

        .badge-pending  { background: rgba(58,134,255,0.15); color: var(--pending); }
        .badge-progress { background: rgba(244,162,97,0.15); color: var(--progress); }
        .badge-done     { background: rgba(45,198,83,0.15); color: var(--done); }
        .badge-high     { background: rgba(230,57,70,0.15); color: var(--high); }
        .badge-medium   { background: rgba(244,162,97,0.15); color: var(--medium); }
        .badge-low      { background: rgba(58,134,255,0.15); color: var(--low); }

        /* CARD */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.5rem;
        }

        /* PAGE HEADER */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 2rem;
        }

        .page-title {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.8rem;
            letter-spacing: -0.5px;
        }
    </style>
</head>
<body>

<?php if (isset($_SESSION['user_id'])): ?>
<nav>
    <div class="nav-logo">Task<span>Flow</span></div>
    <div class="nav-links">
        <a href="<?= BASE_URL ?>/tasks">Tasks</a>
        <a href="<?= BASE_URL ?>/tasks/create">+ New Task</a>
    </div>
    <div class="nav-user">
        <span><?= htmlspecialchars($_SESSION['user_name']) ?></span>
        <a href="<?= BASE_URL ?>/logout" class="btn-logout">Logout</a>
    </div>
</nav>
<?php endif; ?>

<main>
