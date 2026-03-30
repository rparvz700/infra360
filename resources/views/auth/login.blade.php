<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — AssetFlow</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.min.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg:     #080d1a;
            --card:   #0f1629;
            --border: #1a2540;
            --accent: #00d4ff;
            --text:   #e8edf8;
            --muted:  #8899bb;
            --mono:   'JetBrains Mono', monospace;
        }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Left Panel ─────────────────────────────────────────────── */
        .left-panel {
            background: linear-gradient(135deg, #060b18 0%, #0a1428 50%, #071020 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px 56px;
            position: relative;
            overflow: hidden;
            border-right: 1px solid var(--border);
        }
        .left-panel::before {
            content: '';
            position: absolute;
            top: -20%;
            right: -20%;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(0,212,255,0.06) 0%, transparent 70%);
            pointer-events: none;
        }
        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -10%;
            left: -10%;
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(167,139,250,0.05) 0%, transparent 70%);
            pointer-events: none;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            position: relative;
            z-index: 1;
        }
        .brand-icon {
            width: 42px; height: 42px;
            background: linear-gradient(135deg, #00d4ff, #0099bb);
            border-radius: 11px;
            display: grid;
            place-items: center;
            box-shadow: 0 0 30px rgba(0,212,255,0.3);
        }
        .brand-name {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, #fff 40%, #00d4ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-text {
            position: relative;
            z-index: 1;
        }
        .hero-eyebrow {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 16px;
            font-family: var(--mono);
        }
        .hero-title {
            font-size: 40px;
            font-weight: 700;
            line-height: 1.15;
            letter-spacing: -1px;
            margin-bottom: 20px;
        }
        .hero-title span {
            background: linear-gradient(135deg, var(--accent), #6ee7f7);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero-desc {
            font-size: 15px;
            color: var(--muted);
            line-height: 1.7;
            max-width: 380px;
        }
        .feature-list {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13.5px;
            color: #a0b0cc;
        }
        .feature-check {
            width: 22px; height: 22px;
            background: rgba(0,212,255,0.12);
            border: 1px solid rgba(0,212,255,0.3);
            border-radius: 6px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        /* ── Right Panel (Form) ─────────────────────────────────────── */
        .right-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: var(--bg);
        }
        .login-card {
            width: 100%;
            max-width: 420px;
        }
        .login-title {
            font-size: 26px;
            font-weight: 700;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }
        .login-subtitle {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 36px;
        }
        .form-group { margin-bottom: 18px; }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #a0b0cc;
            margin-bottom: 7px;
        }
        .form-control {
            width: 100%;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 12px 16px;
            color: var(--text);
            font-size: 14px;
            font-family: 'DM Sans', sans-serif;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            border-color: rgba(0,212,255,0.5);
            box-shadow: 0 0 0 3px rgba(0,212,255,0.12);
        }
        .form-control::placeholder { color: #3a4d6a; }
        .input-wrap { position: relative; }
        .input-icon {
            position: absolute;
            left: 14px; top: 50%;
            transform: translateY(-50%);
            color: #3a4d6a;
            width: 16px; height: 16px;
        }
        .input-icon ~ .form-control { padding-left: 42px; }
        .password-toggle {
            position: absolute;
            right: 14px; top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #3a4d6a;
            padding: 0;
            display: grid;
            place-items: center;
            transition: color 0.15s;
        }
        .password-toggle:hover { color: var(--muted); }
        .forgot-link {
            font-size: 12.5px;
            color: var(--accent);
            text-decoration: none;
            transition: opacity 0.15s;
        }
        .forgot-link:hover { opacity: 0.8; }
        .btn-login {
            width: 100%;
            padding: 13px;
            background: var(--accent);
            color: #000;
            border: none;
            border-radius: 9px;
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.2s;
            box-shadow: 0 0 30px rgba(0,212,255,0.2);
            margin-top: 6px;
        }
        .btn-login:hover {
            background: #33ddff;
            box-shadow: 0 0 40px rgba(0,212,255,0.35);
            transform: translateY(-1px);
        }
        .alert-error {
            background: rgba(255,77,109,0.08);
            border: 1px solid rgba(255,77,109,0.3);
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 13.5px;
            color: #ff4d6d;
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
        }
        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: var(--muted);
            cursor: pointer;
        }
        .remember-label input { accent-color: var(--accent); }
        .divider-line {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 24px 0;
            color: #3a4d6a;
            font-size: 12px;
        }
        .divider-line::before, .divider-line::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }
        .footer-text {
            text-align: center;
            font-size: 12px;
            color: #3a4d6a;
            margin-top: 32px;
        }

        @keyframes fadeIn { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
        .login-card { animation: fadeIn 0.4s ease both; }

        @media (max-width: 768px) {
            body { grid-template-columns: 1fr; }
            .left-panel { display: none; }
        }
    </style>
</head>
<body>

    {{-- Left Panel --}}
    <div class="left-panel">
        <div class="brand">
            <div class="brand-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><path d="M7 8h10M7 11h6"/></svg>
            </div>
            <span class="brand-name">AssetFlow</span>
        </div>

        <div class="hero-text">
            <div class="hero-eyebrow">IT Asset Management</div>
            <h1 class="hero-title">
                Total control of<br>your <span>IT inventory</span>
            </h1>
            <p class="hero-desc">
                Track, manage and assign every piece of hardware and software in your organisation. GLPI-inspired, built for teams.
            </p>
        </div>

        <div class="feature-list">
            @foreach([
                'Full asset lifecycle tracking',
                'Dynamic category attributes',
                'Bulk import & export via Excel',
                'Integrated ticket system',
                'Comprehensive audit logging',
            ] as $f)
            <div class="feature-item">
                <div class="feature-check">
                    <i data-lucide="check" style="width:12px;height:12px;color:var(--accent);"></i>
                </div>
                {{ $f }}
            </div>
            @endforeach
        </div>
    </div>

    {{-- Right Panel --}}
    <div class="right-panel">
        <div class="login-card">
            <h2 class="login-title">Sign in</h2>
            <p class="login-subtitle">Enter your credentials to access AssetFlow</p>

            @if($errors->any())
            <div class="alert-error">
                <i data-lucide="alert-circle" style="width:16px;height:16px;flex-shrink:0;margin-top:1px;"></i>
                <div>{{ $errors->first() }}</div>
            </div>
            @endif

            @if(session('status'))
            <div style="background:rgba(0,229,160,0.08);border:1px solid rgba(0,229,160,0.3);border-radius:8px;padding:12px 14px;font-size:13.5px;color:#00e5a0;margin-bottom:20px;">
                {{ session('status') }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}" x-data="{ showPw: false }">
                @csrf

                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-wrap">
                        <i data-lucide="mail" class="input-icon"></i>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="you@company.com" required autofocus autocomplete="email">
                    </div>
                </div>

                <div class="form-group">
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:7px;">
                        <label class="form-label" style="margin-bottom:0;">Password</label>
                        @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">Forgot password?</a>
                        @endif
                    </div>
                    <div class="input-wrap" x-data>
                        <i data-lucide="lock" class="input-icon"></i>
                        <input :type="showPw ? 'text' : 'password'" name="password" class="form-control" placeholder="••••••••" required autocomplete="current-password">
                        <button type="button" class="password-toggle" @click="showPw = !showPw">
                            <i :data-lucide="showPw ? 'eye-off' : 'eye'" style="width:16px;height:16px;" x-effect="$nextTick(()=>lucide.createIcons())"></i>
                        </button>
                    </div>
                </div>

                <div class="remember-row">
                    <label class="remember-label">
                        <input type="checkbox" name="remember">
                        Keep me signed in
                    </label>
                </div>

                <button type="submit" class="btn-login">
                    <i data-lucide="log-in" style="width:18px;height:18px;"></i>
                    Sign in to AssetFlow
                </button>
            </form>

            <div class="footer-text">
                AssetFlow IT Asset Management &copy; {{ date('Y') }}
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
        // Alpine.js for password toggle
        document.addEventListener('alpine:init', () => {});
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
