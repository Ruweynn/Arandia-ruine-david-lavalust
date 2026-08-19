<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title ?? 'Student Profile'); ?></title>
    <link rel="shortcut icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Ctext y='.9em' font-size='90'%3E%F0%9F%8E%A7%3C/text%3E%3C/svg%3E" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --amber: #f5a623;
            --crimson: #d1392b;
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

        body {
            font-family: var(--sans);
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed; inset: 0;
            background: radial-gradient(ellipse 55% 45% at 50% 0%, rgba(245,166,35,0.13) 0%, transparent 65%);
            pointer-events: none; z-index: 0;
        }

        .wrap { position: relative; z-index: 1; max-width: 760px; margin: 0 auto; padding: 0 2rem; }

        nav {
            position: relative; z-index: 10;
            display: flex; align-items: center; justify-content: space-between;
            padding: 1.4rem 2rem;
            border-bottom: 1px solid var(--border);
            backdrop-filter: blur(10px);
            background: rgba(12,10,9,0.6);
        }
        .nav-logo { display: flex; align-items: center; gap: 0.6rem; font-weight: 700; color: var(--text); text-decoration: none; }
        .nav-logo .avatar-thumb {
            width: 32px; height: 32px; border-radius: 50%;
            object-fit: cover; object-position: center 15%;
            border: 2px solid var(--amber);
            box-shadow: 0 0 14px rgba(245,166,35,0.35);
        }
        .nav-links a {
            color: var(--text-muted); text-decoration: none; font-size: 0.85rem; font-weight: 500;
            padding: 0.45rem 0.9rem; border-radius: 7px; transition: all 0.2s;
        }
        .nav-links a:hover { color: var(--text); background: var(--bg3); }

        .content { padding: 3.5rem 2rem; position: relative; z-index: 1; }

        .lock-badge {
            display: inline-flex; align-items: center; gap: 0.5rem;
            background: rgba(245,166,35,0.1); border: 1px solid var(--border-hot);
            color: var(--amber); font-size: 0.7rem; font-weight: 700;
            letter-spacing: 0.1em; text-transform: uppercase;
            padding: 0.35rem 0.9rem; border-radius: 999px; margin-bottom: 1.5rem;
            font-family: var(--mono);
        }

        h1 { font-size: clamp(1.9rem, 5vw, 2.6rem); font-weight: 700; letter-spacing: -0.02em; margin-bottom: 0.4rem; }
        .subtitle { color: var(--text-muted); margin-bottom: 2.5rem; font-size: 0.95rem; }

        .profile-card {
            background: var(--bg2);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            display: flex;
            gap: 1.6rem;
            align-items: center;
            margin-bottom: 2.5rem;
        }
        .avatar {
            width: 84px; height: 84px; border-radius: 50%;
            overflow: hidden; flex-shrink: 0;
            border: 3px solid var(--amber);
            box-shadow: 0 0 0 5px rgba(245,166,35,0.08), 0 0 30px rgba(245,166,35,0.3);
        }
        .avatar img { width: 100%; height: 100%; object-fit: cover; object-position: center 12%; display: block; }
        .mini-eq { display: inline-flex; align-items: flex-end; gap: 2px; height: 12px; margin-left: 0.4rem; vertical-align: middle; }
        .mini-eq span { width: 3px; border-radius: 2px; background: var(--amber); animation: mini-wave 1.1s ease-in-out infinite; }
        @keyframes mini-wave { 0%,100% { height: 30%; } 50% { height: 100%; } }
        .profile-card .p-name { font-size: 1.3rem; font-weight: 700; margin-bottom: 0.2rem; }
        .profile-card .p-role { color: var(--amber); font-family: var(--mono); font-size: 0.8rem; }

        .info-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1px; background: var(--border); border: 1px solid var(--border);
            border-radius: 14px; overflow: hidden;
        }
        .info-cell { background: var(--bg); padding: 1.4rem 1.5rem; transition: background 0.2s; }
        .info-cell:hover { background: var(--bg3); }
        .info-cell .label {
            font-family: var(--mono); font-size: 0.66rem; color: var(--text-muted);
            text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.35rem;
        }
        .info-cell .value { font-size: 0.98rem; font-weight: 600; word-break: break-word; }

        .back-link { margin-top: 2.5rem; display: inline-block; }
        .back-link a {
            color: var(--text-muted); text-decoration: none; font-size: 0.88rem;
            border: 1px solid var(--border); padding: 0.6rem 1.2rem; border-radius: 8px;
            transition: all 0.2s;
        }
        .back-link a:hover { color: var(--text); border-color: var(--border-hot); background: var(--bg3); }

        footer { border-top: 1px solid var(--border); padding: 1.6rem 2rem; text-align: center; }
        .footer-meta { font-family: var(--mono); font-size: 0.72rem; color: var(--text-muted); }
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
        <a href="<?= site_url('student/profile'); ?>">Student Profile</a>
    </div>
</nav>

<div class="wrap content">
    <div class="lock-badge">🔒 Protected by StudentMiddleware</div>
    <h1>Student Information</h1>
    <p class="subtitle">Passed from StudentController::profile() to this view as an associative array.</p>

    <div class="profile-card">
        <div class="avatar"><img src="<?= base_url('assets/img/profile.jpg'); ?>" alt="<?= htmlspecialchars($name); ?>"></div>
        <div>
            <div class="p-name"><?= htmlspecialchars($name); ?></div>
            <div class="p-role"><?= htmlspecialchars($course); ?> · <?= htmlspecialchars($section); ?></div>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-cell">
            <div class="label">Student ID</div>
            <div class="value"><?= htmlspecialchars($student_id); ?></div>
        </div>
        <div class="info-cell">
            <div class="label">Name</div>
            <div class="value"><?= htmlspecialchars($name); ?></div>
        </div>
        <div class="info-cell">
            <div class="label">Course</div>
            <div class="value"><?= htmlspecialchars($course); ?></div>
        </div>
        <div class="info-cell">
            <div class="label">Year Level</div>
            <div class="value"><?= htmlspecialchars($year); ?></div>
        </div>
        <div class="info-cell">
            <div class="label">Section</div>
            <div class="value"><?= htmlspecialchars($section); ?></div>
        </div>
        <div class="info-cell">
            <div class="label">Email</div>
            <div class="value"><?= htmlspecialchars($email); ?></div>
        </div>
        <div class="info-cell">
            <div class="label">Address</div>
            <div class="value"><?= htmlspecialchars($address); ?></div>
        </div>
        <div class="info-cell">
            <div class="label">Contact No.</div>
            <div class="value"><?= htmlspecialchars($contact); ?></div>
        </div>
        <div class="info-cell">
            <div class="label">Hobby</div>
            <div class="value"><?= htmlspecialchars($hobby); ?><span class="mini-eq"><span style="animation-delay:0s"></span><span style="animation-delay:0.2s"></span><span style="animation-delay:0.1s"></span></span></div>
        </div>
    </div>

    <div class="back-link">
        <a href="<?= site_url('student'); ?>">← Back to Home</a>
    </div>
</div>

<footer>
    <div class="footer-meta">
        rendered in <?php echo lava_instance()->performance->elapsed_time('lavalust'); ?>s
        · memory <?php echo lava_instance()->performance->memory_usage(); ?>
    </div>
</footer>

</body>
</html>
