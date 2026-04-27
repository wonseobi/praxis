<?php
$page_title = $page_title ?? 'Praxis AI';
$page_desc  = $page_desc  ?? 'Praxis AI — 24/7 Voice Agent, SEO Agent and smile simulator for dental practices.';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= htmlspecialchars($page_title) ?> — Praxis AI</title>
  <meta name="description" content="<?= htmlspecialchars($page_desc) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,600;12..96,700;12..96,800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" />
  <style>
    /* =========================================================
       Praxis AI — Shared styles
       ========================================================= */
    :root {
      --canvas:       #F9F7F5;
      --canvas-2:     #EFEDEB;
      --canvas-3:     #E6E3DF;
      --ink:          #121212;
      --ink-2:        #1F1F1F;
      --ink-muted:    rgba(18,18,18,0.60);
      --ink-faint:    rgba(18,18,18,0.38);
      --line:         rgba(18,18,18,0.10);
      --line-strong:  rgba(18,18,18,0.22);
      --cream-on-ink: #F9F7F5;
      --voice:        #2B5BFF;
      --voice-soft:   rgba(43,91,255,0.08);
      --voice-glow:   rgba(43,91,255,0.28);
      --seo:          #FF6A00;
      --smile:        #FF4F7A;
      --smile-glow:   rgba(255,79,122,0.30);
      --mark:         #E4FF3B;
    }

    *,*::before,*::after { box-sizing: border-box; }
    html { scroll-behavior: smooth; background: var(--canvas); }
    body {
      margin: 0;
      background: var(--canvas);
      color: var(--ink);
      font-family: 'Inter', system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
      font-size: 16px;
      line-height: 1.55;
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
      overflow-x: hidden;
    }
    ::selection { background: #121212; color: #F9F7F5; }
    ::-webkit-scrollbar { width: 10px; height: 10px; }
    ::-webkit-scrollbar-track { background: var(--canvas); }
    ::-webkit-scrollbar-thumb { background: #D7D3CE; border-radius: 8px; }
    ::-webkit-scrollbar-thumb:hover { background: #C2BDB7; }
    a { color: inherit; text-decoration: none; }
    img, svg { display: block; max-width: 100%; }
    .wrap { max-width: 1320px; margin: 0 auto; padding: 0 28px; }

    /* ---------- Typography ---------- */
    .display {
      font-family: 'Bricolage Grotesque', 'Inter', system-ui, sans-serif;
      font-weight: 800;
      letter-spacing: -0.03em;
      line-height: 0.92;
      text-transform: uppercase;
      font-variation-settings: "opsz" 96;
    }
    .display-light {
      font-family: 'Bricolage Grotesque', 'Inter', system-ui, sans-serif;
      font-weight: 400;
      letter-spacing: -0.02em;
      line-height: 1.00;
      text-transform: uppercase;
      font-variation-settings: "opsz" 72;
    }
    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-family: 'JetBrains Mono', ui-monospace, monospace;
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.22em;
      text-transform: uppercase;
      color: var(--ink);
    }
    .eyebrow::before {
      content: "";
      width: 22px; height: 1px;
      background: var(--ink);
      opacity: 0.55;
    }

    /* ---------- Buttons ---------- */
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 14px 22px;
      border-radius: 5px;
      font-family: 'Inter', sans-serif;
      font-size: 14.5px;
      font-weight: 500;
      letter-spacing: -0.01em;
      transition: transform .22s ease, background .22s ease, color .22s ease, border-color .22s ease, box-shadow .22s ease;
      cursor: pointer;
      border: 0;
      white-space: nowrap;
      text-decoration: none;
    }
    .btn-ink { background: var(--ink); color: var(--cream-on-ink); }
    .btn-ink:hover { background: #000; transform: translateY(-1px); box-shadow: 0 12px 24px -12px rgba(18,18,18,0.6); }
    .btn-cream { background: var(--canvas); color: var(--ink); border: 1px solid var(--line); }
    .btn-cream:hover { background: var(--canvas-2); border-color: var(--line-strong); }
    .btn-ghost { background: transparent; color: var(--ink); border: 1px solid var(--line-strong); }
    .btn-ghost:hover { background: rgba(18,18,18,0.04); }
    .btn .arr { transition: transform .22s ease; display: inline-block; }
    .btn:hover .arr { transform: translateX(3px); }

    /* ---------- Nav ---------- */
    a.nav-logo img { max-width: 200px; height: auto; width: 100%; }
    .nav {
      position: fixed; top: 0; left: 0; right: 0; z-index: 50;
      padding: 14px 20px 0;
    }
    .nav-inner {
      display: flex; align-items: center; gap: 16px;
      max-width: 1600px; margin: 0 auto;
      padding: 8px 18px;
      background: rgba(249,247,245,0.85);
      backdrop-filter: saturate(140%) blur(14px);
      -webkit-backdrop-filter: saturate(140%) blur(14px);
      border-radius: 10px;
      border: 1px solid var(--line);
    }
    .nav-logo {
      display: inline-flex; align-items: center;
      padding: 4px 6px;
      transition: opacity .2s ease;
    }
    .nav-logo:hover { opacity: 0.85; }
    .nav-logo svg { height: 50px; width: auto; display: block; }
    .nav-links { display: flex; gap: 4px; margin-left: 18px; }
    .nav-links a {
      padding: 8px 14px; border-radius: 6px;
      font-size: 14.5px; font-weight: 500;
      color: var(--ink); opacity: 0.85;
    }
    .nav-links a:hover { opacity: 1; background: rgba(18,18,18,0.05); }
    .nav-cta { margin-left: auto; display: flex; gap: 8px; align-items: center; }
    .nav-signin { padding: 8px 14px; font-size: 14.5px; font-weight: 500; color: var(--ink); }
    .nav-signin:hover { opacity: 0.7; }
    .nav-btn {
      position: relative;
      isolation: isolate;
      padding: 10px 18px; border-radius: 6px;
      background: var(--ink);
      color: var(--cream-on-ink);
      font-size: 14px; font-weight: 500;
      box-shadow:
        0 1px 0 rgba(255,255,255,0.10) inset,
        0 0 0 1px rgba(255,255,255,0.08) inset,
        0 4px 16px -4px rgba(43,91,255,0.38),
        0 8px 22px -10px rgba(255,79,122,0.32);
      transition: box-shadow .3s ease, transform .2s ease;
    }
    .nav-btn::before {
      content: "";
      position: absolute; inset: -6px; z-index: -2;
      border-radius: 10px;
      background: conic-gradient(
        from 0deg,
        rgba(43,91,255,0.22), rgba(110,231,255,0.14), rgba(228,255,59,0.14),
        rgba(255,106,0,0.22), rgba(255,79,122,0.24), rgba(110,80,255,0.18), rgba(43,91,255,0.22)
      );
      filter: blur(16px);
      opacity: 0.45;
      animation: navHoloSpin 12s linear infinite;
      pointer-events: none;
    }
    .nav-btn::after {
      content: "";
      position: absolute; inset: 0; z-index: 0;
      border-radius: inherit;
      background: linear-gradient(100deg, transparent 40%, rgba(255,255,255,0.10) 48%, rgba(255,255,255,0.22) 50%, rgba(255,255,255,0.10) 52%, transparent 60%);
      background-size: 260% 100%;
      background-position: -60% 0;
      mix-blend-mode: screen;
      animation: navHoloSweep 6.5s ease-in-out infinite;
      pointer-events: none;
    }
    .nav-btn > * { position: relative; z-index: 1; }
    .nav-btn:hover {
      transform: translateY(-0.5px);
      box-shadow:
        0 1px 0 rgba(255,255,255,0.12) inset,
        0 0 0 1px rgba(255,255,255,0.10) inset,
        0 4px 18px -4px rgba(43,91,255,0.48),
        0 10px 26px -10px rgba(255,79,122,0.38);
    }
    .nav-btn:hover::before { opacity: 0.65; animation-duration: 8s; filter: blur(14px); inset: -9px; }
    .nav-btn:hover::after  { animation-duration: 3.8s; }
    @keyframes navHoloSpin  { to { transform: rotate(360deg); } }
    @keyframes navHoloSweep {
      0%   { background-position: -60% 0; }
      55%  { background-position: 160% 0; }
      100% { background-position: 160% 0; }
    }
    @media (prefers-reduced-motion: reduce) {
      .nav-btn::before, .nav-btn::after { animation: none; }
    }

    /* ---------- Legal Hero ---------- */
    .legal-hero {
      padding: 160px 0 80px;
      background: var(--ink);
      color: var(--cream-on-ink);
      position: relative;
      overflow: hidden;
    }
    .legal-hero::after {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 55% 70% at 85% 50%, rgba(43,91,255,0.14), transparent 70%),
        radial-gradient(ellipse 40% 50% at 15% 80%, rgba(255,79,122,0.11), transparent 70%);
      pointer-events: none;
    }
    .legal-hero .wrap { position: relative; z-index: 1; }
    .legal-hero .eyebrow { color: rgba(249,247,245,0.50); }
    .legal-hero .eyebrow::before { background: rgba(249,247,245,0.50); opacity: 1; }
    .legal-hero h1 {
      margin: 20px 0 0;
      font-size: clamp(48px, 7vw, 96px);
      color: var(--cream-on-ink);
    }
    .legal-hero .meta {
      margin-top: 24px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: rgba(249,247,245,0.40);
    }

    /* ---------- Legal Body ---------- */
    .legal-body { padding: 80px 0 120px; }
    .legal-layout {
      display: grid;
      grid-template-columns: 1fr 200px;
      gap: 72px;
      align-items: start;
    }
    .legal-content h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 700;
      font-size: 20px;
      letter-spacing: -0.02em;
      margin: 52px 0 14px;
      color: var(--ink);
      padding-top: 36px;
      border-top: 1px solid var(--line);
    }
    .legal-content h2:first-child { margin-top: 0; padding-top: 0; border-top: none; }
    .legal-content h3 {
      font-family: 'Inter', sans-serif;
      font-weight: 600;
      font-size: 15.5px;
      margin: 28px 0 8px;
      color: var(--ink);
    }
    .legal-content p {
      margin: 0 0 16px;
      color: var(--ink-muted);
      font-size: 15px;
      line-height: 1.68;
    }
    .legal-content ul, .legal-content ol {
      margin: 0 0 16px;
      padding-left: 22px;
      color: var(--ink-muted);
      font-size: 15px;
      line-height: 1.68;
    }
    .legal-content li { margin-bottom: 6px; }
    .legal-content a { color: var(--voice); text-decoration: underline; text-underline-offset: 3px; }
    .legal-content a:hover { opacity: 0.75; }
    .legal-content strong { color: var(--ink); font-weight: 600; }
    .legal-content .callout {
      background: var(--voice-soft);
      border: 1px solid rgba(43,91,255,0.16);
      border-radius: 8px;
      padding: 18px 22px;
      margin: 24px 0;
    }
    .legal-content .callout.green {
      background: rgba(34,197,94,0.06);
      border-color: rgba(34,197,94,0.18);
    }
    .legal-content .callout p { margin-bottom: 0; }

    /* ---------- TOC Sidebar ---------- */
    .legal-toc {
      position: sticky;
      top: 100px;
    }
    .legal-toc h6 {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.22em;
      text-transform: uppercase;
      color: var(--ink-faint);
      margin: 0 0 12px;
      font-weight: 500;
    }
    .legal-toc ul { list-style: none; padding: 0; margin: 0; }
    .legal-toc li { margin-bottom: 2px; }
    .legal-toc a {
      font-size: 13px;
      color: var(--ink-muted);
      padding: 4px 0;
      display: block;
      transition: color .2s;
    }
    .legal-toc a:hover { color: var(--ink); text-decoration: none; }

    /* ---------- Footer ---------- */
    footer.site { padding: 72px 0 28px; background: var(--canvas); }
    .foot-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
      gap: 40px;
      padding-bottom: 56px;
      border-bottom: 1px solid var(--line);
    }
    .foot-brand .nav-logo { padding: 0; }
    .foot-brand p {
      margin: 16px 0 0;
      font-size: 14px; color: var(--ink-muted); max-width: 280px;
      line-height: 1.5;
    }
    .foot-col h5 {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px; letter-spacing: 0.2em;
      text-transform: uppercase; color: var(--ink-faint);
      margin: 0 0 16px;
      font-weight: 500;
    }
    .foot-col a {
      display: block;
      font-size: 14.5px;
      padding: 4px 0;
      color: var(--ink);
      opacity: 0.82;
    }
    .foot-col a:hover { opacity: 1; }
    .foot-bottom {
      margin-top: 28px;
      display: flex; justify-content: space-between; align-items: center;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px; letter-spacing: 0.18em;
      text-transform: uppercase; color: var(--ink-faint);
    }

    /* ---------- Reveal ---------- */
    .reveal { opacity: 0; transform: translateY(18px); transition: opacity .8s ease, transform .8s ease; }
    .reveal.is-visible { opacity: 1; transform: none; }
    @media (prefers-reduced-motion: reduce) {
      .reveal { opacity: 1; transform: none; transition: none; }
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 960px) {
      .nav-links { display: none; }
      .foot-grid { grid-template-columns: 1fr 1fr; }
      .legal-layout { grid-template-columns: 1fr; }
      .legal-toc { display: none; }
    }
    @media (max-width: 480px) {
      .nav { padding: 10px 12px 0; }
      .nav-inner { padding: 6px 10px; gap: 8px; }
      .nav-signin { padding: 6px 10px; font-size: 13px; }
      .nav-btn { padding: 8px 12px; font-size: 13px; }
      a.nav-logo img { max-width: 130px; }
      .legal-hero { padding: 130px 0 56px; }
      .wrap { padding: 0 18px; }
      .legal-body { padding: 56px 0 80px; }
    }
    <?= $page_styles ?? '' ?>
  </style>
</head>
<body>
