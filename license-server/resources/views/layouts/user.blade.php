<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MoMo Truck | User Panel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg: #0f172a;
            --surface: #1e293b;
            --border: #334155;
            --accent: #6366f1;
            --text-main: #f8fafc;
            --text-dim: #94a3b8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: var(--bg);
            color: var(--text-main);
            font-family: 'Inter', sans-serif;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 280px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 2rem;
            display: flex;
            flex-direction: column;
        }

        .logo {
            font-family: 'Outfit', sans-serif;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 3rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }

        .nav-links {
            list-style: none;
            flex: 1;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.8rem 1rem;
            color: var(--text-dim);
            text-decoration: none;
            border-radius: 0.8rem;
            transition: all 0.2s;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(99, 102, 241, 0.1);
            color: var(--accent);
        }

        .main-content {
            flex: 1;
            padding: 3rem;
            overflow-y: auto;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .btn-primary {
            background: var(--accent);
            color: #fff;
            padding: 0.8rem 1.5rem;
            border-radius: 0.8rem;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
        }
    </style>
</head>

<body>
    <aside class="sidebar">
        <div class="logo">
            <span>🚛</span> MoMo Truck
        </div>
        <ul class="nav-links">
            <li class="nav-item">
                <a href="{{ route('user.dashboard') }}"
                    class="nav-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('vehicles.index') }}"
                    class="nav-link {{ request()->routeIs('vehicles.*') ? 'active' : '' }}">
                    <span>Fleet Management</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('drivers.index') }}"
                    class="nav-link {{ request()->routeIs('drivers.*') ? 'active' : '' }}">
                    <span>Drivers</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('invoices.index') }}"
                    class="nav-link {{ request()->routeIs('invoices.*') ? 'active' : '' }}">
                    <span>Billing & Invoices</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('documents.index') }}"
                    class="nav-link {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                    <span>Document Center</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('lorry-receipts.index') }}"
                    class="nav-link {{ request()->routeIs('lorry-receipts.*') ? 'active' : '' }}">
                    <span>Lorry Receipts (LR)</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('expenses.index') }}"
                    class="nav-link {{ request()->routeIs('expenses.*') ? 'active' : '' }}">
                    <span>Expenses & ROI</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('loans.index') }}"
                    class="nav-link {{ request()->routeIs('loans.*') ? 'active' : '' }}">
                    <span>EMI & Loans</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('plans') }}" class="nav-link {{ request()->routeIs('plans') ? 'active' : '' }}">
                    <span>Subscription Plans</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">
                    <span>Support</span>
                </a>
            </li>
        </ul>
        <div style="margin-top: auto; padding-top: 2rem; border-top: 1px solid var(--border);">
            <div style="margin-bottom: 1.5rem;">
                <p style="font-size: 0.9rem; font-weight: 600;">{{ auth()->user()->name }}</p>
                <p style="font-size: 0.8rem; color: var(--text-dim);">Customer</p>
            </div>
            <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                style="color: var(--accent); text-decoration: none; font-size: 0.9rem; font-weight: 600;">Logout</a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
        </div>
    </aside>

    <main class="main-content">
        <div class="container">
            @yield('content')
        </div>
    </main>
</body>

</html>