<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$flash = $_SESSION['access_message'] ?? null;
unset($_SESSION['access_message']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? "Ruine's Student Hub"); ?></title>
    <link rel="shortcut icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%8E%A7%3C/text%3E%3C/svg%3E" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --amber: #f5a623;
            --amber-dim: #c9820f;
            --crimson: #d1392b;
            --violet: #8b6bd1;
            --bg: #0c0a09;
            --bg2: #161311;
            --bg3: #1f1a17;
            --border: rgba(245,166,35,0.14);
            --border-hot: rgba(245,166,35,0.4);
            --text: #f5f1ea;
            --text-muted: #a89b8c;
            --sans: 'Space Grotesk', sans-serif;
            --mono: 'JetBrains Mono', monospace;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--sans);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 60% 45% at 50% 0%, rgba(245,166,35,0.14) 0%, transparent 65%),
                radial-gradient(ellipse 50% 40% at 85% 100%, rgba(139,107,209,0.10) 0%, transparent 65%);
            pointer-events: none;
            z-index: 0;
        }

        /* faint groove rings like a vinyl record, top-right */
        body::after {
            content: '';
            position: fixed;
            top: -22%; right: -15%;
            width: 700px; height: 700px;
            border-radius: 50%;
            border: 1px solid rgba(245,166,35,0.06);
            box-shadow: 0 0 0 40px rgba(245,166,35,0.03), 0 0 0 90px rgba(245,166,35,0.02), 0 0 0 140px rgba(139,107,209,0.02);
            pointer-events: none;
            z-index: 0;
        }

        .wrap { position: relative; z-index: 1; max-width: 980px; margin: 0 auto; padding: 0 2rem; }

        nav {
            position: relative; z-index: 10;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.4rem 2rem;
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(10px);
            background: rgba(12,10,9,0.6);
        }

        .nav-logo {
            display: flex; align-items: center; gap: 0.65rem;
            font-weight: 700; font-size: 1.05rem; letter-spacing: -0.01em;
            color: var(--text); text-decoration: none;
        }
        .nav-logo .avatar-thumb {
            width: 32px; height: 32px; border-radius: 50%;
            object-fit: cover; object-position: center 15%;
            border: 2px solid var(--amber);
            box-shadow: 0 0 14px rgba(245,166,35,0.35);
        }

        .nav-links { display: flex; align-items: center; gap: 0.3rem; }
        .nav-links a {
            color: var(--text-muted); text-decoration: none; font-size: 0.85rem; font-weight: 500;
            padding: 0.45rem 0.9rem; border-radius: 7px; transition: all 0.2s;
        }
        .nav-links a:hover { color: var(--text); background: var(--bg3); }
        .nav-links .btn-nav {
            color: #1a1310; background: var(--amber); font-weight: 700;
        }
        .nav-links .btn-nav:hover { background: #ffb84d; box-shadow: 0 0 22px rgba(245,166,35,0.4); }

        .flash {
            max-width: 980px; margin: 1.5rem auto 0; padding: 0 2rem;
            position: relative; z-index: 1;
        }
        .flash-inner {
            background: rgba(209,57,43,0.12);
            border: 1px solid rgba(209,57,43,0.4);
            color: #ffb4ab;
            padding: 0.8rem 1.1rem;
            border-radius: 10px;
            font-size: 0.88rem;
            font-family: var(--mono);
        }

        .hero {
            padding: 4.5rem 2rem 3rem;
            position: relative; z-index: 1;
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 2.8rem;
            align-items: center;
        }

        .portrait-wrap {
            position: relative;
            width: 190px; height: 190px;
            flex-shrink: 0;
            justify-self: center;
        }
        .eq-ring {
            position: absolute; inset: -14px;
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
        }
        .eq-ring svg { width: 100%; height: 100%; }
        .portrait {
            position: relative;
            width: 190px; height: 190px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid var(--amber);
            box-shadow: 0 0 0 6px rgba(245,166,35,0.08), 0 0 40px rgba(245,166,35,0.25);
            z-index: 2;
        }
        .portrait img {
            width: 100%; height: 100%; object-fit: cover; object-position: center 12%;
            display: block;
        }
        .note-pop {
            position: absolute;
            font-size: 1.3rem;
            filter: drop-shadow(0 0 6px rgba(245,166,35,0.5));
            animation: floaty 3.2s ease-in-out infinite;
            z-index: 3;
        }
        .note-1 { top: -6px; right: -10px; animation-delay: 0s; }
        .note-2 { bottom: 6px; left: -16px; animation-delay: 1.1s; font-size: 1rem; opacity: 0.85; }
        @keyframes floaty {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-9px) rotate(8deg); }
        }

        .hero-text { text-align: left; }

        .badge {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: rgba(245,166,35,0.1); border: 1px solid var(--border-hot);
            color: var(--amber); font-size: 0.7rem; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase;
            padding: 0.35rem 0.9rem; border-radius: 999px; margin-bottom: 1.4rem;
            font-family: var(--mono);
        }
        .badge::before {
            content: ''; width: 6px; height: 6px; background: var(--amber);
            border-radius: 50%; box-shadow: 0 0 8px var(--amber);
            animation: pulse 1.6s ease-in-out infinite;
        }
        @keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: 0.4; } }

        .hero h1 {
            font-size: clamp(2rem, 5.5vw, 3.3rem);
            font-weight: 700; line-height: 1.08; letter-spacing: -0.03em;
            margin-bottom: 1rem;
        }
        .hero h1 .accent { color: var(--amber); }

        .hero-sub {
            font-size: 1.02rem; color: var(--text-muted);
            max-width: 480px; margin-bottom: 1.8rem; line-height: 1.7;
        }

        .hero-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; }

        .btn {
            display: inline-flex; align-items: center; gap: 0.5rem;
            padding: 0.75rem 1.6rem; border-radius: 9px; font-family: var(--sans);
            font-size: 0.9rem; font-weight: 700; text-decoration: none;
            transition: all 0.2s; border: none; cursor: pointer;
        }
        .btn-primary { background: var(--amber); color: #1a1310; }
        .btn-primary:hover { background: #ffb84d; box-shadow: 0 0 28px rgba(245,166,35,0.35); transform: translateY(-1px); }

        /* Waveform strip */
        .waveform {
            display: flex; align-items: flex-end; gap: 3px;
            height: 46px; margin-top: 2.2rem;
        }
        .waveform span {
            display: block; width: 4px; border-radius: 3px;
            background: linear-gradient(180deg, var(--amber), var(--violet));
            animation: wave 1.4s ease-in-out infinite;
            opacity: 0.85;
        }

        @keyframes wave {
            0%, 100% { height: 20%; }
            50% { height: 100%; }
        }

        .divider { height: 1px; background: linear-gradient(90deg, transparent, var(--border), transparent); margin: 0 2rem; position: relative; z-index: 1; }

        section { padding: 4rem 2rem; position: relative; z-index: 1; }

        .section-label {
            font-family: var(--mono); font-size: 0.7rem; color: var(--amber);
            text-transform: uppercase; letter-spacing: 0.12em; margin-bottom: 0.7rem;
        }
        .section-title { font-size: clamp(1.6rem, 4vw, 2.2rem); font-weight: 700; letter-spacing: -0.02em; margin-bottom: 2.2rem; }

        .info-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 1px; background: var(--border); border: 1px solid var(--border);
            border-radius: 14px; overflow: hidden;
        }
        .info-cell { background: var(--bg); padding: 1.5rem; transition: background 0.2s; }
        .info-cell:hover { background: var(--bg2); }
        .info-cell .icon { font-size: 1.3rem; margin-bottom: 0.6rem; }
        .info-cell .label { font-family: var(--mono); font-size: 0.68rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.3rem; }
        .info-cell .value { font-size: 0.95rem; font-weight: 600; }

        footer { border-top: 1px solid var(--border); padding: 1.8rem 2rem; position: relative; z-index: 1; }
        .footer-inner { max-width: 980px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 1rem; }
        .footer-meta { font-family: var(--mono); font-size: 0.72rem; color: var(--text-muted); display: flex; gap: 1.2rem; flex-wrap: wrap; }
        .footer-meta .dot-live { color: var(--amber); }

        @media (max-width: 640px) {
            nav { padding: 1rem 1.4rem; }
            .nav-links a:not(.btn-nav) { display: none; }
            section { padding: 3rem 1.4rem; }
            .hero { grid-template-columns: 1fr; text-align: center; padding-top: 3rem; }
            .hero-text { text-align: center; }
            .hero-sub { margin-left: auto; margin-right: auto; }
            .hero-actions { justify-content: center; }
            .waveform { justify-content: center; }
        }
    </style>
</head>
<body>

<nav>
    <a class="nav-logo" href="<?= site_url('student'); ?>">
        <img class="avatar-thumb" src="<?= base_url('assets/img/profile.jpg'); ?>" alt="Ruine">
        Ruine's Hub
    </a>
    <div class="nav-links">
        <a href="<?= site_url('student'); ?>">Home</a>
        <a href="<?= site_url('student/profile'); ?>" class="btn-nav">Student Profile</a>
    </div>
</nav>

<?php if ($flash): ?>
<div class="flash">
    <div class="flash-inner">⚠ <?= htmlspecialchars($flash); ?></div>
</div>
<?php endif; ?>

<div class="hero wrap">
    <div class="portrait-wrap">
        <div class="eq-ring">
            <svg viewBox="0 0 200 200">
                <circle cx="100" cy="100" r="97" fill="none" stroke="rgba(245,166,35,0.25)" stroke-width="1.5" stroke-dasharray="2 6"/>
            </svg>
        </div>
        <div class="portrait">
            <img src="<?= base_url('assets/img/profile.jpg'); ?>" alt="Ruine David M. Arandia">
        </div>
        <span class="note-pop note-1">🎵</span>
        <span class="note-pop note-2">🎶</span>
    </div>

    <div class="hero-text">
        <div class="badge">Web Systems &amp; Technologies — Lab Activity 3</div>
        <h1>Hey, I'm <span class="accent">Ruine</span>.<br>Welcome to my student hub.</h1>
        <p class="hero-sub">
            A simple Student Information portal I built myself — with a custom
            route, controller, view, and a middleware guarding my profile page.
            When I'm not coding, I'm behind a drum kit.
        </p>
        <div class="hero-actions">
            <a href="<?= site_url('student/profile'); ?>" class="btn btn-primary">View My Profile →</a>
        </div>
        <div class="waveform" aria-hidden="true">
            <span style="animation-delay:0s"></span>
            <span style="animation-delay:0.1s"></span>
            <span style="animation-delay:0.2s"></span>
            <span style="animation-delay:0.3s"></span>
            <span style="animation-delay:0.15s"></span>
            <span style="animation-delay:0.35s"></span>
            <span style="animation-delay:0.05s"></span>
            <span style="animation-delay:0.25s"></span>
            <span style="animation-delay:0.4s"></span>
            <span style="animation-delay:0.2s"></span>
            <span style="animation-delay:0.1s"></span>
            <span style="animation-delay:0.3s"></span>
        </div>
    </div>
</div>

<div class="divider"></div>

<section>
    <div class="wrap">
        <div class="section-label">// quick facts</div>
        <h2 class="section-title">A little about me</h2>
        <div class="info-grid">
            <div class="info-cell">
                <div class="icon">🎓</div>
                <div class="label">Program</div>
                <div class="value">BSIT 3 - F1</div>
            </div>
            <div class="info-cell">
                <div class="icon">📍</div>
                <div class="label">Based in</div>
                <div class="value">Calapan City, Oriental Mindoro</div>
            </div>
            <div class="info-cell">
                <div class="icon">🥁</div>
                <div class="label">Off the clock</div>
                <div class="value">Playing the drums</div>
            </div>
            <div class="info-cell">
                <div class="icon">🔒</div>
                <div class="label">Profile page</div>
                <div class="value">Middleware protected</div>
            </div>
        </div>
    </div>
</section>

<footer>
    <div class="footer-inner">
        <div class="footer-meta">
            <span>rendered in <?php echo lava_instance()->performance->elapsed_time('lavalust'); ?>s</span>
            <span>memory <?php echo lava_instance()->performance->memory_usage(); ?></span>
            <span class="dot-live">● session access granted</span>
        </div>
        <div class="footer-meta">
            <span>StudentController → student_home view</span>
        </div>
    </div>
</footer>

</body>
</html>
