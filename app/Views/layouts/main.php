<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8'); ?></title>
    <style>
        :root {
            --bg: #f7f8fc;
            --panel: #ffffff;
            --text: #1f2937;
            --accent: #005f73;
            --accent-soft: #e6f3f6;
            --danger: #b91c1c;
            --border: #dbe3ea;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text);
            background: radial-gradient(circle at 0 0, #dff2f7, transparent 35%), var(--bg);
        }

        .container {
            width: min(1000px, 92vw);
            margin: 0 auto;
        }

        header {
            border-bottom: 1px solid var(--border);
            background: #fff;
            position: sticky;
            top: 0;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 14px 0;
        }

        .brand {
            font-weight: 700;
            color: var(--accent);
            text-decoration: none;
        }

        .menu {
            display: flex;
            gap: 12px;
            align-items: center;
        }

        a.btn, button.btn {
            border: 1px solid var(--accent);
            color: var(--accent);
            background: #fff;
            text-decoration: none;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
        }

        a.btn.primary {
            background: var(--accent);
            color: #fff;
        }

        main {
            padding: 26px 0 40px;
        }

        .card {
            background: var(--panel);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px;
        }

        .alert {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: var(--danger);
            padding: 10px 12px;
            border-radius: 8px;
            margin-bottom: 12px;
        }

        form {
            display: grid;
            gap: 10px;
        }

        input {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 10px;
            font-size: 14px;
        }

        footer {
            border-top: 1px solid var(--border);
            padding: 14px 0;
            color: #6b7280;
            font-size: 14px;
            background: #fff;
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a class="brand" href="/">WebCompanyMVC</a>
                <div class="menu">
                    <a class="btn" href="/">Trang chu</a>
                    <?php if (isset($_SESSION['user'])): ?>
                        <a class="btn" href="/dashboard">Dashboard</a>
                        <form method="post" action="/logout" style="display:inline;">
                            <button class="btn" type="submit">Dang xuat</button>
                        </form>
                    <?php else: ?>
                        <a class="btn" href="/login">Dang nhap</a>
                        <a class="btn primary" href="/register">Dang ky</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <main>
        <div class="container">
            <?php if (!empty($_SESSION['error'])): ?>
                <div class="alert"><?= htmlspecialchars((string) $_SESSION['error'], ENT_QUOTES, 'UTF-8'); ?></div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>
            <?= $content; ?>
        </div>
    </main>

    <footer>
        <div class="container">MVC skeleton for group project - PHP 7+.</div>
    </footer>
</body>
</html>
