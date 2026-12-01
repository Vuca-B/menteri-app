<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Menteri RI</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #f8fafc;
            color: #0f172a;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .card {
            max-width: 640px;
            width: 100%;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.06);
        }
        .badge {
            display: inline-block;
            background: #eff6ff;
            color: #1d4ed8;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 6px 12px;
            border-radius: 999px;
            margin-bottom: 16px;
        }
        h1 { font-size: 2rem; margin-bottom: 12px; letter-spacing: -0.02em; }
        p { color: #475569; line-height: 1.65; margin-bottom: 28px; }
        .btn {
            display: inline-block;
            background: #0f172a;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
            padding: 12px 22px;
            border-radius: 10px;
        }
        .btn:hover { background: #1e293b; }
    </style>
</head>
<body>
    <main class="card">
        <span class="badge">Sistem Informasi Kabinet</span>
        <h1>Data Menteri RI</h1>
        <p>
            Portal pengelolaan data menteri Republik Indonesia berbasis Laravel.
            Gunakan halaman manajemen untuk menambah, memperbarui, dan menghapus data menteri secara terstruktur.
        </p>
        <a href="{{ route('menteri.index') }}" class="btn">Kelola Data Menteri</a>
    </main>
</body>
</html>
