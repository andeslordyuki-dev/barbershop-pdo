<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barbershop Management System</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f4f4; color: #333; }
        nav {
            background: #1a1a2e; color: white; padding: 14px 24px;
            display: flex; align-items: center; justify-content: space-between;
        }
        nav h1 { font-size: 1.2rem; }
        nav a { color: #e0c97f; text-decoration: none; margin-left: 18px; font-size: 0.95rem; }
        nav a:hover { text-decoration: underline; }
        .container { max-width: 960px; margin: 30px auto; padding: 0 16px; }
        h2 { margin-bottom: 18px; color: #1a1a2e; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 6px; overflow: hidden; }
        th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #eee; }
        th { background: #1a1a2e; color: #e0c97f; }
        tr:hover { background: #fafafa; }
        .btn {
            display: inline-block; padding: 7px 14px; border-radius: 4px;
            text-decoration: none; font-size: 0.85rem; cursor: pointer; border: none;
        }
        .btn-primary { background: #1a1a2e; color: #e0c97f; }
        .btn-success { background: #28a745; color: white; }
        .btn-warning { background: #e0c97f; color: #1a1a2e; }
        .btn-danger  { background: #dc3545; color: white; }
        .btn:hover { opacity: 0.88; }
        form label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 0.9rem; }
        form input, form select {
            width: 100%; padding: 9px 12px; margin-bottom: 14px;
            border: 1px solid #ccc; border-radius: 4px; font-size: 0.95rem;
        }
        .card { background: white; padding: 24px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,.07); }
        .alert { padding: 10px 16px; border-radius: 4px; margin-bottom: 16px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-danger   { background: #f8d7da; color: #721c24; }
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 12px; font-size: 0.78rem; font-weight: bold; }
        .badge-pending   { background: #fff3cd; color: #856404; }
        .badge-done      { background: #d4edda; color: #155724; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
<nav>
    <h1>✂️ Barbershop Manager</h1>
    <div>
        <a href="/barbershop/index.php">Home</a>
        <a href="/barbershop/barbers/index.php">Barbers</a>
    </div>
</nav>
<div class="container">
