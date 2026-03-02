<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="MoMo Truck - Premium software licensing and device management for modern developers.">
    <title>MoMo Truck | Premium Licensing System</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@700;800&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --bg: #0b0e14;
            --surface: #12161f;
            --primary: #6366f1;
            --primary-hover: #4f46e5;
            --accent: #10b981;
            --text-main: #f3f4f6;
            --text-dim: #9ca3af;
            --border: #1f2937;
            --glass: rgba(255, 255, 255, 0.03);
            --glass-border: rgba(255, 255, 255, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            background-color: var(--bg);
            color: var(--text-main);
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* Navigation */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem 5%;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
            background: rgba(11, 14, 20, 0.8);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
        }

        .logo {
            font-family: 'Outfit', sans-serif;
            font-size: 1.75rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff 0%, #6366f1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 2.5rem;
            list-style: none;
        }

        .nav-links a {
            color: var(--text-dim);
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
            font-size: 0.95rem;
        }

        .nav-links a:hover,
        .nav-links a.active {
            color: var(--text-main);
        }

        .nav-cta {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        /* Buttons */
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 0.95rem;
            cursor: pointer;
            border: none;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(99, 102, 241, 0.4);
        }

        .btn-outline {
            background: transparent;
            color: var(--text-main);
            border: 1px solid var(--border);
        }

        .btn-outline:hover {
            background: var(--glass);
            border-color: var(--text-dim);
        }

        /* Hero Layout */
        main {
            padding-top: 80px;
        }

        section {
            padding: 100px 5%;
        }

        /* Footer */
        footer {
            padding: 4rem 5%;
            background: var(--surface);
            border-top: 1px solid var(--border);
            margin-top: 4rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 4rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .footer-section h4 {
            font-family: 'Outfit', sans-serif;
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 0.75rem;
        }

        .footer-section ul a {
            color: var(--text-dim);
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section ul a:hover {
            color: var(--text-main);
        }

        .copyright {
            text-align: center;
            padding-top: 4rem;
            color: var(--text-dim);
            font-size: 0.875rem;
        }

        /* Utilities */
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .text-gradient {
            background: linear-gradient(135deg, #fff 0%, #6366f1 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .footer-content {
                grid-template-columns: 1fr 1fr;
            }
        }
    </style>
</head>

<body>
    <nav>
        <a href="{{ route('home') }}" class="logo">MoMo Truck</a>
        <ul class="nav-links">
            <li><a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('services') }}"
                    class="{{ request()->routeIs('services') ? 'active' : '' }}">Services</a></li>
            <li><a href="{{ route('plans') }}" class="{{ request()->routeIs('plans') ? 'active' : '' }}">Plans</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
            <li><a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
            </li>
            @auth
                <li><a href="{{ route('user.dashboard') }}" class="btn-primary"
                        style="padding: 0.6rem 1.2rem; font-size: 0.9rem;">Dashboard</a></li>
            @else
                <li><a href="{{ route('login') }}" style="opacity: 0.8;">Login</a></li>
                <li><a href="{{ route('signup') }}" class="btn-primary"
                        style="padding: 0.6rem 1.2rem; font-size: 0.9rem;">Sign Up</a></li>
            @endauth
        </ul>
        <div class="nav-cta">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Admin Panel</a>
            <a href="{{ route('plans') }}" class="btn btn-primary">Get Started</a>
        </div>
    </nav>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <a href="#" class="logo" style="margin-bottom: 1rem; display: block;">MoMo Truck</a>
                <p style="color: var(--text-dim); max-width: 300px;">
                    Next-generation licensing infrastructure for high-performance desktop and SaaS applications. Secure,
                    fast, and resilient.
                </p>
            </div>
            <div class="footer-section">
                <h4>Product</h4>
                <ul>
                    <li><a href="{{ route('services') }}">Features</a></li>
                    <li><a href="{{ route('plans') }}">Pricing</a></li>
                    <li><a href="#">Documentation</a></li>
                    <li><a href="#">API Reference</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Company</h4>
                <ul>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h4>Support</h4>
                <ul>
                    <li><a href="{{ route('contact') }}">Contact Sales</a></li>
                    <li><a href="#">Technical Support</a></li>
                    <li><a href="#">Service Status</a></li>
                </ul>
            </div>
        </div>
        <div class="copyright">
            &copy; {{ date('Y') }} MoMo Truck Systems. All rights reserved.
        </div>
    </footer>
</body>

</html>