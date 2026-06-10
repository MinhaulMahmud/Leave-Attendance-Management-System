<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }} - Leave & Attendance Management</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0f0c29, #302b63, #24243e);
            color: #fff;
        }
        .hero {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 50%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 70% 50%, rgba(168, 85, 247, 0.1) 0%, transparent 50%);
            animation: float 20s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(2%, -2%) rotate(1deg); }
            66% { transform: translate(-2%, 2%) rotate(-1deg); }
        }
        .hero-content { position: relative; z-index: 1; max-width: 800px; width: 100%; }
        .logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 72px;
            height: 72px;
            border-radius: 20px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            margin-bottom: 1.5rem;
            font-size: 2rem;
            box-shadow: 0 8px 32px rgba(99, 102, 241, 0.3);
        }
        h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 800;
            line-height: 1.15;
            margin-bottom: 1rem;
            background: linear-gradient(135deg, #fff, #c4b5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .subtitle {
            font-size: clamp(1rem, 2vw, 1.2rem);
            color: rgba(255,255,255,0.7);
            max-width: 560px;
            margin: 0 auto 2rem;
            line-height: 1.7;
        }
        .buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }
        .btn-primary {
            padding: 0.85rem 2rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.2s;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
            border: none;
            box-shadow: 0 4px 16px rgba(99, 102, 241, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(99, 102, 241, 0.4);
        }
        .btn-secondary {
            padding: 0.85rem 2rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.2s;
            background: rgba(255,255,255,0.1);
            color: #fff;
            border: 1px solid rgba(255,255,255,0.2);
            backdrop-filter: blur(4px);
        }
        .btn-secondary:hover {
            background: rgba(255,255,255,0.18);
            border-color: rgba(255,255,255,0.3);
        }
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.25rem;
            margin-top: 4rem;
            max-width: 800px;
            width: 100%;
            position: relative;
            z-index: 1;
        }
        .feature-card {
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 1.5rem 1.25rem;
            text-align: left;
            backdrop-filter: blur(8px);
            transition: all 0.25s;
        }
        .feature-card:hover {
            background: rgba(255,255,255,0.1);
            transform: translateY(-3px);
            border-color: rgba(99, 102, 241, 0.4);
        }
        .feature-icon {
            font-size: 1.5rem;
            margin-bottom: 0.75rem;
            display: inline-block;
        }
        .feature-card h3 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 0.4rem;
        }
        .feature-card p {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.6);
            line-height: 1.5;
        }
        .footer {
            position: relative;
            z-index: 1;
            margin-top: 4rem;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.4);
            text-align: center;
        }
        .footer a {
            color: rgba(255,255,255,0.6);
            text-decoration: none;
        }
        .footer a:hover { color: #a78bfa; }
        .nav-links {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem 2rem;
        }
        .nav-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 600;
            transition: color 0.2s;
        }
        .nav-links a:hover { color: #fff; }
        .nav-links a.nav-btn {
            padding: 0.5rem 1.25rem;
            border-radius: 10px;
            background: rgba(255,255,255,0.1);
            border: 1px solid rgba(255,255,255,0.15);
        }
        .nav-links a.nav-btn:hover {
            background: rgba(255,255,255,0.18);
        }
        @media (max-width: 640px) {
            .hero { padding: 5rem 1.25rem 3rem; justify-content: flex-start; }
            .features { grid-template-columns: 1fr; margin-top: 3rem; }
            .nav-links { padding: 1rem 1.25rem; }
        }
    </style>
</head>
<body>
    @if (Route::has('login'))
    <div class="nav-links">
        @auth
            <a href="{{ url('/dashboard') }}" class="nav-btn">Dashboard</a>
        @else
            <a href="{{ route('login') }}" class="nav-btn">Log in</a>
        @endauth
    </div>
    @endif

    <div class="hero">
        <div class="hero-content">
            <div class="logo">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                    <rect x="9" y="3" width="6" height="4" rx="1"/>
                    <path d="M9 14l2 2 4-4"/>
                </svg>
            </div>
            <h1>{{ config('app.name', 'Laravel') }}</h1>
            <p class="subtitle">
                Streamline your workforce with intelligent leave requests, real-time attendance tracking, and insightful reports — all in one place.
            </p>
            <div class="buttons">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn-primary">Go to Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-primary">Get Started</a>
                @endauth
            </div>
        </div>

        <div class="features">
            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Leave Management</h3>
                <p>Apply, approve, or reject leave requests with ease. Track balances for each leave type.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⏱️</div>
                <h3>Attendance Tracking</h3>
                <p>Check in & out daily. Automatic late detection and absentee tracking for your team.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Reports & Analytics</h3>
                <p>Generate detailed leave and attendance reports. Filter by date, department, or employee.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">🔐</div>
                <h3>Role-Based Access</h3>
                <p>Four tiers — Admin, HR, Manager, Employee — each with tailored permissions and views.</p>
            </div>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }} &middot; v{{ app()->version() }}</p>
        </div>
    </div>
</body>
</html>
