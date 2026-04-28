<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>24/7 Voice Agent, SEO Agent and smile simulator for dental practices</title>
  <meta name="description" content="Boost your dental practice with Praxis AI’s 24/7 voice agent and SEO automation. Capture more leads, book more patients, and scale your growth effortlessly.">
  <link rel="icon" type="image/svg+xml" href="assets/favicon.svg" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,600;12..96,700;12..96,800&family=Inter:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" />
  <style>
    /* =========================================================
       Praxis AI — Overjet-inspired preview, v2
       Palette: cream canvas + charcoal + per-product accents
       ========================================================= */
    :root {
      /* base */
      --canvas:        #F9F7F5;
      --canvas-2:      #EFEDEB;
      --canvas-3:      #E6E3DF;
      --ink:           #121212;
      --ink-2:         #1F1F1F;
      --ink-muted:     rgba(18,18,18,0.60);
      --ink-faint:     rgba(18,18,18,0.38);
      --line:          rgba(18,18,18,0.10);
      --line-strong:   rgba(18,18,18,0.22);
      --cream-on-ink:  #F9F7F5;

      /* product accents */
      --voice:         #2B5BFF;
      --voice-soft:    rgba(43,91,255,0.08);
      --voice-tint:    #E6EEFF;
      --voice-glow:    rgba(43,91,255,0.28);

      --seo:           #FF6A00;
      --seo-soft:      rgba(255,106,0,0.10);
      --seo-tint:      #FFE9D5;
      --seo-glow:      rgba(255,106,0,0.30);

      --smile:         #FF4F7A;
      --smile-soft:    rgba(255,79,122,0.10);
      --smile-tint:    #FFE0E8;
      --smile-glow:    rgba(255,79,122,0.30);

      --mark:          #E4FF3B;
      --mark-deep:     #C7E200;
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

    /* ---------- Layout ---------- */
    .wrap {
      max-width: 1320px;
      margin: 0 auto;
      padding: 0 28px;
    }

    /* ---------- Type ---------- */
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
    .eyebrow.on-ink { color: var(--cream-on-ink); }
    .eyebrow.on-ink::before { background: var(--cream-on-ink); opacity: 0.55; }
    .eyebrow.voice { color: var(--voice); }
    .eyebrow.voice::before { background: var(--voice); opacity: 0.8; }
    .eyebrow.seo { color: var(--seo); }
    .eyebrow.seo::before { background: var(--seo); opacity: 0.8; }
    .eyebrow.smile { color: var(--smile); }
    .eyebrow.smile::before { background: var(--smile); opacity: 0.8; }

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
    .btn-ghost-on-ink { background: transparent; color: var(--cream-on-ink); border: 1px solid rgba(249,247,245,0.25); }
    .btn-ghost-on-ink:hover { background: rgba(249,247,245,0.06); }
    .btn .arr { transition: transform .22s ease; display: inline-block; }
    .btn:hover .arr { transform: translateX(3px); }

    /* ---------- Nav ---------- */
    a.nav-logo img {
        max-width: 200px;
        height: auto;
        width: 100%;
    }
    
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
    .nav-logo svg {
      height: 50px;
      width: auto;
      display: block;
    }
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
    /* Subtle iridescent halo — sits OUTSIDE the button edges */
    .nav-btn::before {
      content: "";
      position: absolute;
      inset: -6px;
      z-index: -2;
      border-radius: 10px;
      background: conic-gradient(
        from 0deg,
        rgba(43,91,255,0.22),
        rgba(110,231,255,0.14),
        rgba(228,255,59,0.14),
        rgba(255,106,0,0.22),
        rgba(255,79,122,0.24),
        rgba(110,80,255,0.18),
        rgba(43,91,255,0.22)
      );
      filter: blur(16px);
      opacity: 0.45;
      animation: navHoloSpin 12s linear infinite;
      pointer-events: none;
    }
    /* Soft light sweep INSIDE the button, clipped to the rounded rect */
    .nav-btn::after {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 0;
      border-radius: inherit;
      background: linear-gradient(
        100deg,
        transparent 40%,
        rgba(255,255,255,0.10) 48%,
        rgba(255,255,255,0.22) 50%,
        rgba(255,255,255,0.10) 52%,
        transparent 60%
      );
      background-size: 260% 100%;
      background-position: -60% 0;
      mix-blend-mode: screen;
      animation: navHoloSweep 6.5s ease-in-out infinite;
      pointer-events: none;
    }
    /* Ensure the label sits above the sweep */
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
    .nav-btn:hover::after { animation-duration: 3.8s; }
    @keyframes navHoloSpin {
      to { transform: rotate(360deg); }
    }
    @keyframes navHoloSweep {
      0%   { background-position: -60% 0; }
      55%  { background-position: 160% 0; }
      100% { background-position: 160% 0; }
    }
    @media (prefers-reduced-motion: reduce) {
      .nav-btn::before, .nav-btn::after { animation: none; }
    }

    /* ---------- Announcement strip ---------- */
    .strip-row {
      display: inline-flex; align-items: center; gap: 14px;
      padding: 8px 14px 8px 10px; border: 1px solid var(--line);
      border-radius: 999px;
      background: rgba(249,247,245,0.8);
      font-size: 13px; color: var(--ink-muted);
      box-shadow: 0 2px 8px -4px rgba(18,18,18,0.06);
    }
    .strip-row .live-dot {
      display: inline-block;
      width: 8px; height: 8px; border-radius: 50%;
      background: var(--voice);
      position: relative;
      box-shadow: 0 0 0 0 var(--voice-glow);
      animation: liveDot 2.4s ease-in-out infinite;
    }
    @keyframes liveDot {
      0%, 100% { box-shadow: 0 0 0 0 var(--voice-glow); }
      50%      { box-shadow: 0 0 0 8px rgba(43,91,255,0); }
    }
    .strip-row strong {
      font-weight: 600; color: var(--ink);
      text-transform: uppercase; letter-spacing: 0.14em; font-size: 11px;
      padding: 4px 8px; background: var(--ink); color: var(--cream-on-ink);
      border-radius: 4px;
    }

    /* ---------- Hero ---------- */
    .hero {
      padding: 120px 0 120px;
      position: relative;
      overflow: hidden;
    }
    .hero-blobs {
      position: absolute; inset: 0; z-index: 0;
      pointer-events: none;
      overflow: hidden;
    }
    .blob {
      position: absolute;
      border-radius: 50%;
      filter: blur(80px);
      opacity: 0.7;
      will-change: transform;
    }
    .blob.b1 {
      top: -15%; left: 15%;
      width: 520px; height: 520px;
      background: radial-gradient(circle, var(--voice-glow), transparent 70%);
      animation: drift 28s ease-in-out infinite;
    }
    .blob.b2 {
      top: 10%; right: -8%;
      width: 480px; height: 480px;
      background: radial-gradient(circle, var(--seo-glow), transparent 70%);
      animation: drift 34s ease-in-out infinite reverse;
    }
    .blob.b3 {
      bottom: -10%; left: 35%;
      width: 440px; height: 440px;
      background: radial-gradient(circle, var(--smile-glow), transparent 70%);
      animation: drift 42s ease-in-out infinite;
    }
    @keyframes drift {
      0%,100% { transform: translate(0,0) scale(1); }
      33%     { transform: translate(40px,-30px) scale(1.08); }
      66%     { transform: translate(-30px,40px) scale(0.95); }
    }
    .hero .wrap { position: relative; z-index: 1; }
    .hero h1 {
      margin: 28px 0 0;
      font-size: clamp(56px, 8.6vw, 132px);
      color: var(--ink);
    }
    .hero h1 em {
      font-style: normal;
      position: relative;
      display: inline-block;
    }
    .hero h1 em::before {
      content: "";
      position: absolute;
      inset: 12% -0.1em 8% -0.1em;
      background: var(--mark);
      z-index: -1;
      transform: skewX(-4deg);
    }
    .hero-sub {
      max-width: 680px;
      margin: 40px 0 0;
      font-size: 19px;
      line-height: 1.45;
      color: var(--ink-muted);
    }
    .hero-ctas { margin-top: 36px; display: flex; gap: 10px; flex-wrap: wrap; }

    /* Hero preview tiles — mini product card strip */
    .hero-previews {
      margin-top: 72px;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px;
    }
    .preview {
      position: relative;
      border: 1px solid var(--line);
      border-radius: 12px;
      padding: 18px;
      background: rgba(249,247,245,0.7);
      backdrop-filter: blur(8px);
      display: flex;
      align-items: center;
      gap: 14px;
      transition: transform .25s ease, border-color .25s ease, background .25s ease;
    }
    .preview:hover {
      transform: translateY(-2px);
      background: var(--canvas);
    }
    .preview.voice:hover { border-color: var(--voice); }
    .preview.seo:hover   { border-color: var(--seo); }
    .preview.smile:hover { border-color: var(--smile); }
    .preview .ic {
      flex: 0 0 56px;
      height: 56px;
      border-radius: 10px;
      display: grid; place-items: center;
    }
    .preview.voice .ic { background: var(--voice-tint); color: var(--voice); }
    .preview.seo   .ic { background: var(--seo-tint);   color: var(--seo); }
    .preview.smile .ic { background: var(--smile-tint); color: var(--smile); }
    .preview .meta {
      flex: 1;
      display: flex;
      flex-direction: column;
      min-width: 0;
    }
    .preview .meta .k {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px; letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--ink-faint);
      margin-bottom: 4px;
    }
    .preview .meta .v {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: 17px; font-weight: 600; letter-spacing: -0.02em;
      color: var(--ink);
    }
    .preview .live {
      position: absolute; top: 14px; right: 14px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 9px; letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--ink-faint);
      display: flex; align-items: center; gap: 6px;
    }
    .preview .live::before {
      content: "";
      width: 6px; height: 6px; border-radius: 50%;
      background: currentColor;
      animation: liveBlink 1.4s ease-in-out infinite;
    }
    .preview.voice .live { color: var(--voice); }
    .preview.seo   .live { color: var(--seo); }
    .preview.smile .live { color: var(--smile); }
    @keyframes liveBlink {
      0%, 60%  { opacity: 1; }
      61%, 100%{ opacity: 0.2; }
    }

    /* Waveform mini (hero preview) */
    .wave-mini {
      display: flex; align-items: center; gap: 3px;
      height: 28px;
    }
    .wave-mini i {
      display: block;
      width: 3px;
      border-radius: 2px;
      background: currentColor;
      animation: waveBar 1.2s ease-in-out infinite;
    }
    .wave-mini i:nth-child(1){ animation-delay: .0s; height: 40%; }
    .wave-mini i:nth-child(2){ animation-delay: .1s; height: 70%; }
    .wave-mini i:nth-child(3){ animation-delay: .2s; height: 90%; }
    .wave-mini i:nth-child(4){ animation-delay: .3s; height: 60%; }
    .wave-mini i:nth-child(5){ animation-delay: .4s; height: 80%; }
    @keyframes waveBar {
      0%, 100% { transform: scaleY(0.35); }
      50%      { transform: scaleY(1); }
    }

    /* SEO mini sparkline (hero preview) */
    .spark {
      width: 56px; height: 28px;
    }
    .spark path.base { stroke: currentColor; stroke-opacity: 0.25; }
    .spark path.line {
      stroke: currentColor;
      stroke-width: 1.8;
      fill: none;
      stroke-dasharray: 120;
      stroke-dashoffset: 120;
      animation: drawLine 3.4s ease-in-out infinite;
    }
    .spark circle {
      fill: currentColor;
      animation: dotPop 3.4s ease-in-out infinite;
    }
    @keyframes drawLine {
      0%   { stroke-dashoffset: 120; }
      60%  { stroke-dashoffset: 0; }
      100% { stroke-dashoffset: 0; }
    }
    @keyframes dotPop {
      0%, 55% { r: 0; }
      60%     { r: 3; }
      100%    { r: 2.3; }
    }

    /* Smile mini sparkle */
    .sparkle {
      width: 56px; height: 28px;
      position: relative;
      display: grid; place-items: center;
      color: currentColor;
    }
    .sparkle svg { animation: sparkleSpin 4.8s linear infinite; }
    @keyframes sparkleSpin {
      0% { transform: rotate(0deg) scale(1); }
      50% { transform: rotate(180deg) scale(1.12); }
      100% { transform: rotate(360deg) scale(1); }
    }

    /* ---------- Product suite ---------- */
    .suite {
      padding: 100px 0;
      border-top: 1px solid var(--line);
    }
    .suite-head {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      margin-bottom: 64px;
      align-items: end;
    }
    .suite-head h2 {
      margin: 20px 0 0;
      font-size: clamp(36px, 4.5vw, 64px);
    }
    .suite-head .lede {
      max-width: 460px;
      font-size: 17px; line-height: 1.5; color: var(--ink-muted);
    }
    .suite-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px;
    }
    .product {
      background: var(--canvas);
      padding: 32px 28px 28px;
      display: flex; flex-direction: column; gap: 14px;
      min-height: 420px;
      position: relative;
      border-radius: 14px;
      border: 1px solid var(--line);
      transition: transform .28s ease, border-color .28s ease, box-shadow .28s ease;
      overflow: hidden;
    }
    .product::before {
      content: "";
      position: absolute; inset: 0 0 auto 0;
      height: 3px;
      background: currentColor;
      opacity: 0.9;
    }
    .product:hover {
      transform: translateY(-3px);
      box-shadow: 0 24px 48px -24px currentColor;
    }
    .product.voice { color: var(--voice); }
    .product.voice:hover { border-color: var(--voice); }
    .product.seo   { color: var(--seo); }
    .product.seo:hover   { border-color: var(--seo); }
    .product.smile { color: var(--smile); }
    .product.smile:hover { border-color: var(--smile); }

    .product .icon-chip {
      width: 54px; height: 54px;
      border-radius: 12px;
      display: grid; place-items: center;
      color: currentColor;
    }
    .product.voice .icon-chip { background: var(--voice-tint); }
    .product.seo   .icon-chip { background: var(--seo-tint); }
    .product.smile .icon-chip { background: var(--smile-tint); }

    .product .name {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: 26px;
      font-weight: 700;
      letter-spacing: -0.02em;
      line-height: 1.05;
      margin-top: 12px;
      color: var(--ink);
    }
    .product .desc {
      color: var(--ink-muted);
      font-size: 15.5px;
      line-height: 1.5;
      flex: 1;
    }
    .product .metric {
      margin-top: 16px;
      padding-top: 16px;
      border-top: 1px dashed var(--line-strong);
      display: flex; justify-content: space-between; align-items: baseline;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px; letter-spacing: 0.14em;
      text-transform: uppercase; color: var(--ink-faint);
    }
    .product .metric strong {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: 28px; font-weight: 700; letter-spacing: -0.02em;
      color: currentColor;
    }
    .product .arrow {
      position: absolute; top: 32px; right: 28px;
      color: var(--ink-faint);
      transition: color .2s, transform .2s;
    }
    .product:hover .arrow { color: currentColor; transform: translate(2px, -2px); }
    .product .tag {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px; letter-spacing: 0.18em;
      text-transform: uppercase;
      color: currentColor;
      margin-bottom: 2px;
    }

    /* ---------- Logo grid (replaces text marquee) ---------- */
    .logos {
      padding: 84px 0;
      background: var(--canvas-2);
      border-top: 1px solid var(--line);
      border-bottom: 1px solid var(--line);
    }
    .logos-head {
      text-align: center;
      max-width: 720px;
      margin: 0 auto 44px;
    }
    .logos-head h3 {
      margin: 20px 0 0;
      font-size: clamp(28px, 3.4vw, 48px);
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 500;
      letter-spacing: -0.02em;
      line-height: 1.1;
    }
    /* Swivelling logo marquee — seamless infinite scroll */
    .logos-marquee {
      position: relative;
      overflow: hidden;
      max-width: 1240px;
      margin: 0 auto;
      padding: 18px 0;
      -webkit-mask-image: linear-gradient(90deg, transparent 0, #000 8%, #000 92%, transparent 100%);
              mask-image: linear-gradient(90deg, transparent 0, #000 8%, #000 92%, transparent 100%);
    }
    .logos-track {
      display: flex;
      align-items: center;
      gap: 88px;
      width: max-content;
      animation: logosScroll 56s linear infinite;
      will-change: transform;
    }
    .logos-marquee:hover .logos-track { animation-play-state: paused; }
    @keyframes logosScroll {
      from { transform: translateX(0); }
      to   { transform: translateX(-50%); }
    }
    .logo-cell {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 10px;
      padding: 10px 16px;
      flex-shrink: 0;
      position: relative;
      transition: transform .25s ease;
    }
    .logo-cell:hover { transform: translateY(-2px); }
    .logo-cell img,
    .logo-cell .logo-mark {
      height: 56px;
      width: auto;
      max-width: 300px;
      object-fit: contain;
      opacity: 1;
      transition: transform .3s ease, filter .3s ease;
    }
    .logo-cell:hover img,
    .logo-cell:hover .logo-mark { filter: drop-shadow(0 6px 16px rgba(0,0,0,0.12)); }
    .logo-cell .caption {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px; letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--ink-faint);
      opacity: 0;
      transform: translateY(-2px);
      transition: opacity .2s ease, transform .2s ease;
      white-space: nowrap;
    }
    .logo-cell:hover .caption { opacity: 0.85; transform: none; }
    @media (prefers-reduced-motion: reduce) {
      .logos-track { animation: none; }
    }

    /* ---------- Numbers ---------- */
    .numbers {
      padding: 100px 0;
      background: var(--ink);
      color: var(--cream-on-ink);
      position: relative;
      overflow: hidden;
    }
    .numbers::before {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(800px 400px at 10% 0%, rgba(43,91,255,0.12), transparent 60%),
        radial-gradient(700px 360px at 90% 100%, rgba(255,79,122,0.10), transparent 60%);
      pointer-events: none;
    }
    .numbers .wrap { position: relative; }
    .numbers h2 {
      max-width: 980px;
      font-size: clamp(44px, 6.5vw, 92px);
      margin: 20px 0 60px;
    }
    .numbers-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 40px 56px;
    }
    .stat {
      padding: 28px 0 0 0;
      position: relative;
    }
    .stat::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 44px; height: 3px;
      background: var(--mark);
      border-radius: 2px;
    }
    .stat:nth-child(2)::before { background: var(--voice); }
    .stat:nth-child(3)::before { background: var(--seo); }
    .stat:nth-child(4)::before { background: var(--smile); }
    .stat .n {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: clamp(48px, 5.5vw, 84px);
      font-weight: 800; letter-spacing: -0.03em; line-height: 0.95;
    }
    .stat .l {
      margin-top: 12px;
      font-size: 14.5px;
      color: rgba(249,247,245,0.65);
      max-width: 220px;
      line-height: 1.4;
    }

    /* ---------- Deep dive ---------- */
    .deepdive {
      padding: 120px 0 80px;
    }
    .dd-head {
      max-width: 800px;
      margin-bottom: 80px;
    }
    .dd-head h2 {
      margin: 20px 0 0;
      font-size: clamp(40px, 5vw, 72px);
    }
    .dd-row {
      display: grid;
      grid-template-columns: 1fr 1.15fr;
      gap: 80px;
      padding: 72px 0;
      border-top: 1px solid var(--line);
      align-items: start;
    }
    .dd-row:last-of-type { border-bottom: 1px solid var(--line); }
    .dd-row.reverse { grid-template-columns: 1.15fr 1fr; }
    .dd-row.reverse .dd-copy { order: 2; }
    .dd-row.reverse .dd-visual { order: 1; }
    .dd-index {
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px; letter-spacing: 0.2em;
      text-transform: uppercase;
      margin-bottom: 16px;
    }
    .dd-row.voice .dd-index { color: var(--voice); }
    .dd-row.seo   .dd-index { color: var(--seo); }
    .dd-row.smile .dd-index { color: var(--smile); }
    .dd-row h3 {
      margin: 0 0 18px;
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: clamp(28px, 3.2vw, 44px);
      font-weight: 700; letter-spacing: -0.02em; line-height: 1.05;
    }
    .dd-row p {
      color: var(--ink-muted);
      font-size: 17px;
      line-height: 1.5;
      margin: 0 0 24px;
      max-width: 520px;
    }
    .dd-row ul { list-style: none; padding: 0; margin: 0 0 28px; }
    .dd-row li {
      display: grid;
      grid-template-columns: 16px 1fr;
      gap: 14px;
      padding: 14px 0;
      border-top: 1px dashed var(--line);
      font-size: 15.5px;
    }
    .dd-row li::before {
      content: "";
      width: 8px; height: 8px;
      margin-top: 8px;
      border-radius: 2px;
      background: currentColor;
    }
    .dd-row.voice li::before { background: var(--voice); }
    .dd-row.seo   li::before { background: var(--seo); }
    .dd-row.smile li::before { background: var(--smile); }

    /* Visual panel base */
    .dd-visual {
      background: var(--canvas-2);
      border: 1px solid var(--line);
      border-radius: 14px;
      aspect-ratio: 5/4.5;
      position: relative;
      overflow: hidden;
    }
    .smile-video {
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        background-image: url("/images/thumb-img.jpg");
        border-radius: 14px;
        height: 100%;
    }
    .smile-video > div {
        backdrop-filter: blur(6px) grayscale(0.4);
        border-radius: 14px;
        height: 100%;
    }
    .dd-visual.voice { background: linear-gradient(165deg, var(--voice-tint) 0%, #F5F8FF 60%, var(--canvas) 100%); }
    .dd-visual.seo   { background: linear-gradient(165deg, var(--seo-tint)   0%, #FFF5E8 60%, var(--canvas) 100%); }
    .dd-visual.smile { background: linear-gradient(165deg, var(--smile-tint) 0%, #FFF0F4 60%, var(--canvas) 100%); }

    /* ---------- Voice viz ---------- */
    .v-panel {
      position: absolute; inset: 24px;
      display: flex; flex-direction: column; gap: 14px;
    }
    .v-header {
      display: flex; justify-content: space-between; align-items: center;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px; letter-spacing: 0.2em; text-transform: uppercase;
      color: var(--ink-muted);
    }
    .v-header .live-pill {
      display: inline-flex; align-items: center; gap: 6px;
      padding: 4px 10px;
      background: var(--voice);
      color: #fff;
      border-radius: 999px;
      font-size: 9px; letter-spacing: 0.2em;
    }
    .v-header .live-pill::before {
      content: ""; width: 5px; height: 5px; border-radius: 50%;
      background: #fff;
      animation: liveBlink 1.4s ease-in-out infinite;
    }
    .v-wave {
      display: flex; align-items: center; justify-content: center;
      gap: 4px;
      height: 92px;
      padding: 0 12px;
      position: relative;
    }
    .v-wave::before {
      content: "";
      position: absolute;
      inset: 20% 8%;
      background: radial-gradient(ellipse at center, rgba(43,91,255,0.18), transparent 70%);
      filter: blur(14px);
      animation: vGlow 2.8s ease-in-out infinite;
      pointer-events: none;
    }
    .v-wave i {
      display: block;
      width: 5px;
      min-height: 8%;
      border-radius: 3px;
      background: linear-gradient(180deg,
        rgba(43,91,255,0.55) 0%,
        var(--voice) 45%,
        #1a3fcc 100%);
      box-shadow: 0 0 10px rgba(43,91,255,0.35);
      transform-origin: center;
      animation: vBar 1.6s cubic-bezier(.45,.02,.35,1) infinite;
      will-change: transform, opacity;
    }
    /* Staggered phase offsets — simulates an audio envelope rippling across the bars */
    .v-wave i:nth-child(1)  { animation-delay: -1.52s; height: 38%; }
    .v-wave i:nth-child(2)  { animation-delay: -1.36s; height: 56%; }
    .v-wave i:nth-child(3)  { animation-delay: -1.20s; height: 72%; }
    .v-wave i:nth-child(4)  { animation-delay: -1.04s; height: 48%; }
    .v-wave i:nth-child(5)  { animation-delay: -0.88s; height: 82%; }
    .v-wave i:nth-child(6)  { animation-delay: -0.72s; height: 94%; }
    .v-wave i:nth-child(7)  { animation-delay: -0.56s; height: 66%; }
    .v-wave i:nth-child(8)  { animation-delay: -0.40s; height: 84%; }
    .v-wave i:nth-child(9)  { animation-delay: -0.24s; height: 96%; }
    .v-wave i:nth-child(10) { animation-delay: -0.08s; height: 78%; }
    .v-wave i:nth-child(11) { animation-delay:  0.08s; height: 88%; }
    .v-wave i:nth-child(12) { animation-delay:  0.24s; height: 52%; }
    .v-wave i:nth-child(13) { animation-delay:  0.40s; height: 70%; }
    .v-wave i:nth-child(14) { animation-delay:  0.56s; height: 36%; }
    .v-wave i:nth-child(15) { animation-delay:  0.72s; height: 74%; }
    .v-wave i:nth-child(16) { animation-delay:  0.88s; height: 58%; }
    .v-wave i:nth-child(17) { animation-delay:  1.04s; height: 90%; }
    .v-wave i:nth-child(18) { animation-delay:  1.20s; height: 62%; }
    .v-wave i:nth-child(19) { animation-delay:  1.36s; height: 76%; }
    .v-wave i:nth-child(20) { animation-delay:  1.52s; height: 44%; }
    /* Bars driven by an organic, asymmetric envelope — long rises and quick falls,
       with small opacity/scale micro-modulation so it reads as a real voice. */
    @keyframes vBar {
      0%   { transform: scaleY(0.32); opacity: .55; }
      18%  { transform: scaleY(0.58); opacity: .80; }
      36%  { transform: scaleY(0.98); opacity: 1;   }
      48%  { transform: scaleY(1.08); opacity: 1;   }
      62%  { transform: scaleY(0.86); opacity: .92; }
      78%  { transform: scaleY(0.48); opacity: .72; }
      100% { transform: scaleY(0.32); opacity: .55; }
    }
    @keyframes vGlow {
      0%, 100% { opacity: 0.55; transform: scale(0.92); }
      50%      { opacity: 1;    transform: scale(1.08); }
    }
    .v-transcript {
      flex: 1;
      background: rgba(255,255,255,0.72);
      border: 1px solid rgba(43,91,255,0.18);
      border-radius: 10px;
      padding: 14px 16px;
      overflow: hidden;
      display: flex; flex-direction: column; gap: 10px;
    }
    .v-line {
      display: grid;
      grid-template-columns: 48px 1fr;
      gap: 10px;
      font-size: 12.5px;
      line-height: 1.4;
      color: var(--ink);
      opacity: 0;
      animation: vFade 12s ease-in-out infinite;
    }
    .v-line .who {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px; letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--ink-muted);
      padding-top: 2px;
    }
    .v-line.ai .who { color: var(--voice); }
    .v-line:nth-child(1) { animation-delay: 0.2s; }
    .v-line:nth-child(2) { animation-delay: 2.2s; }
    .v-line:nth-child(3) { animation-delay: 4.2s; }
    .v-line:nth-child(4) { animation-delay: 6.2s; }
    @keyframes vFade {
      0%, 5%   { opacity: 0; transform: translateY(4px); }
      8%, 80%  { opacity: 1; transform: none; }
      92%, 100%{ opacity: 0.2; }
    }

    /* ---------- SEO viz ---------- */
    .s-panel {
      position: absolute; inset: 24px;
      display: flex; flex-direction: column; gap: 16px;
    }
    .s-chart {
      flex: 1;
      background: rgba(255,255,255,0.65);
      border: 1px solid rgba(255,106,0,0.18);
      border-radius: 10px;
      padding: 16px;
      position: relative;
    }
    .s-chart svg { width: 100%; height: 100%; overflow: visible; }
    .s-chart .grid line {
      stroke: rgba(18,18,18,0.08); stroke-dasharray: 2 3;
      opacity: 0;
      animation: gridFade 7s cubic-bezier(.4,.0,.2,1) infinite;
      animation-delay: calc(var(--i) * 0.15s);
    }
    .s-chart path.area {
      fill: url(#areaGrad);
      opacity: 0;
      animation: fadeArea 7s cubic-bezier(.4,.0,.2,1) infinite;
    }
    .s-chart path.line {
      fill: none;
      stroke: url(#lineGrad);
      stroke-width: 2.8;
      stroke-linecap: round; stroke-linejoin: round;
      stroke-dasharray: 560;
      stroke-dashoffset: 560;
      animation: drawSLine 7s cubic-bezier(.65,.0,.35,1) infinite;
    }
    .s-chart line.scan {
      stroke: rgba(255,106,0,0.38);
      stroke-width: 1.2;
      stroke-dasharray: 3 4;
      opacity: 0;
      animation: scanSweep 7s cubic-bezier(.65,.0,.35,1) infinite;
    }
    .s-chart .data-pts .pt {
      fill: #FFF;
      stroke: var(--seo);
      stroke-width: 1.6;
      opacity: 0;
      transform-box: fill-box;
      transform-origin: center;
      animation: ptPop 7s cubic-bezier(.65,.0,.35,1) infinite;
      animation-delay: calc(var(--i) * 0.32s);
    }
    .s-chart circle.halo {
      fill: none;
      stroke: var(--seo);
      stroke-width: 1.6;
      opacity: 0;
      transform-box: fill-box;
      transform-origin: center;
      animation: haloPulse 7s cubic-bezier(.4,.0,.2,1) infinite;
    }
    .s-chart circle.dot {
      fill: var(--seo);
      opacity: 0;
      transform-box: fill-box;
      transform-origin: center;
      filter: drop-shadow(0 0 4px rgba(255,106,0,0.55));
      animation: dotFlash 7s cubic-bezier(.34,1.56,.64,1) infinite;
    }
    .s-chart .label {
      position: absolute;
      font-family: 'JetBrains Mono', monospace;
      font-size: 9.5px; letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--ink-muted);
    }
    .s-chart .label.yt { top: 12px; left: 14px; }
    .s-chart .label.xb {
      bottom: 10px; right: 14px;
      color: var(--seo); font-weight: 600;
      display: inline-flex; align-items: baseline; gap: 1px;
    }
    .s-chart .label.xb .pct { font-variant-numeric: tabular-nums; }
    @keyframes drawSLine {
      0%   { stroke-dashoffset: 560; opacity: 1; }
      55%  { stroke-dashoffset: 0;   opacity: 1; }
      88%  { stroke-dashoffset: 0;   opacity: 1; }
      96%  { stroke-dashoffset: 0;   opacity: 0; }
      100% { stroke-dashoffset: 560; opacity: 0; }
    }
    @keyframes fadeArea {
      0%, 10% { opacity: 0; }
      60%     { opacity: 0.85; }
      88%     { opacity: 0.85; }
      96%, 100% { opacity: 0; }
    }
    @keyframes gridFade {
      0%, 5%  { opacity: 0; transform: translateX(-6px); }
      22%     { opacity: 1; transform: none; }
      88%     { opacity: 1; }
      96%,100%{ opacity: 0; }
    }
    @keyframes scanSweep {
      0%, 10% { transform: translateX(5px);   opacity: 0; }
      20%     { opacity: 0.6; }
      55%     { transform: translateX(255px); opacity: 0.6; }
      62%     { transform: translateX(255px); opacity: 0; }
      100%    { transform: translateX(255px); opacity: 0; }
    }
    @keyframes ptPop {
      0%, 8%  { opacity: 0; transform: scale(0.1); }
      12%     { opacity: 1; transform: scale(1.35); }
      16%     { opacity: 1; transform: scale(1); }
      88%     { opacity: 1; }
      96%,100%{ opacity: 0; transform: scale(1); }
    }
    @keyframes haloPulse {
      0%, 55%  { opacity: 0; transform: scale(1); }
      58%      { opacity: 0.9; transform: scale(1); }
      78%      { opacity: 0;   transform: scale(3.2); }
      82%      { opacity: 0.7; transform: scale(1); }
      96%      { opacity: 0;   transform: scale(2.4); }
      100%     { opacity: 0;   transform: scale(1); }
    }
    @keyframes dotFlash {
      0%, 52% { opacity: 0; transform: scale(0.2); }
      58%     { opacity: 1; transform: scale(1.3); }
      64%     { opacity: 1; transform: scale(1); }
      88%     { opacity: 1; transform: scale(1); }
      96%,100%{ opacity: 0; transform: scale(1); }
    }
    .s-results {
      display: flex; flex-direction: column; gap: 6px;
    }
    .s-row {
      display: grid;
      grid-template-columns: 28px 1fr auto;
      gap: 10px; align-items: center;
      background: rgba(255,255,255,0.7);
      border: 1px solid rgba(18,18,18,0.06);
      border-radius: 8px;
      padding: 8px 12px;
      font-size: 12px;
      transition: transform .4s ease;
    }
    .s-row .rank {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: 15px; font-weight: 700;
      color: var(--seo);
    }
    .s-row .term { color: var(--ink); font-weight: 500; }
    .s-row .delta {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px; letter-spacing: 0.1em;
      color: var(--seo); font-weight: 600;
    }

    /* ---------- Smile viz ---------- */
    .m-panel {
      position: absolute; inset: 24px;
      display: flex; flex-direction: column; gap: 12px;
    }
    .m-header {
      display: flex; justify-content: space-between; align-items: center;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px; letter-spacing: 0.2em; text-transform: uppercase;
      color: var(--ink-muted);
    }
    .m-stage {
      flex: 1;
      position: relative;
      border-radius: 10px;
      overflow: hidden;
      border: 1px solid rgba(255,79,122,0.18);
      background: #FAFAF8;
    }
    .m-side {
      position: absolute; inset: 0;
      display: grid; place-items: center;
      color: var(--ink-muted);
    }
    .m-side.before { background: #F2EFEC; }
    .m-side.after  {
      background:
        radial-gradient(circle at 50% 70%, rgba(255,79,122,0.14), transparent 70%),
        #FDFBF8;
      clip-path: polygon(var(--x, 50%) 0, 100% 0, 100% 100%, var(--x, 50%) 100%);
      animation: mSweep 6s ease-in-out infinite;
    }
    @keyframes mSweep {
      0%, 100% { --x: 28%; clip-path: polygon(28% 0, 100% 0, 100% 100%, 28% 100%); }
      50%      { --x: 82%; clip-path: polygon(82% 0, 100% 0, 100% 100%, 82% 100%); }
    }
    .m-divider {
      position: absolute; top: 0; bottom: 0;
      width: 2px;
      z-index: 3;
      background: var(--smile);
      left: 50%;
      animation: mDivider 6s ease-in-out infinite;
      box-shadow: 0 0 20px var(--smile-glow);
    }
    @keyframes mDivider {
      0%, 100% { left: 28%; }
      50%      { left: 82%; }
    }
    .m-divider::before, .m-divider::after {
      content: "";
      position: absolute;
      left: 50%; transform: translateX(-50%);
      width: 26px; height: 26px;
      border-radius: 50%;
      background: #fff;
      border: 2px solid var(--smile);
      box-shadow: 0 2px 6px rgba(18,18,18,0.08);
    }
    .m-divider::before { top: -13px; }
    .m-divider::after  { bottom: -13px; }
    .m-tag {
      position: absolute; top: 14px;
      z-index: 4;
      font-family: 'JetBrains Mono', monospace;
      font-size: 9.5px; letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--ink);
      background: rgba(255,255,255,0.92);
      padding: 4px 10px;
      border-radius: 4px;
      box-shadow: 0 2px 8px rgba(18,18,18,0.06);
    }
    .m-tag.bf { left: 14px; }
    .m-tag.af { right: 14px; color: var(--smile); }
    .m-teeth {
      position: absolute; left: 50%; top: 50%;
      transform: translate(-50%, -50%);
      display: flex; gap: 4px;
      align-items: end;
      pointer-events: none;
    }
    .m-teeth i {
      display: block;
      width: 14px;
      background: currentColor;
      border-radius: 3px 3px 6px 6px;
    }
    .m-teeth.b { color: #D9D3CA; }
    .m-teeth.a { color: #FFF; filter: drop-shadow(0 0 8px rgba(255,255,255,0.9)); }
    .m-teeth i:nth-child(1){ height: 20px; }
    .m-teeth i:nth-child(2){ height: 24px; }
    .m-teeth i:nth-child(3){ height: 28px; }
    .m-teeth i:nth-child(4){ height: 26px; }
    .m-teeth i:nth-child(5){ height: 28px; }
    .m-teeth i:nth-child(6){ height: 24px; }
    .m-teeth i:nth-child(7){ height: 20px; }

    .m-meta {
      display: flex; justify-content: space-between; align-items: center;
      padding: 0 6px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px; letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--ink-muted);
    }
    .m-meta .big {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: 26px; font-weight: 800; letter-spacing: -0.03em;
      color: var(--smile);
      text-transform: none;
    }

    /* ---------- How ---------- */
    .how {
      padding: 100px 0;
      background: var(--canvas-2);
      border-top: 1px solid var(--line);
      border-bottom: 1px solid var(--line);
    }
    .how h2 {
      max-width: 880px;
      font-size: clamp(40px, 5vw, 72px);
      margin: 20px 0 64px;
    }
    .how-grid {
      display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;
    }
    .step {
      background: var(--canvas);
      border: 1px solid var(--line);
      padding: 28px;
      border-radius: 12px;
      min-height: 280px;
      display: flex; flex-direction: column;
      position: relative;
      overflow: hidden;
    }
    .step::before {
      content: "";
      position: absolute; inset: 0 auto 0 0;
      width: 3px;
      background: currentColor;
    }
    .step.s1 { color: var(--voice); }
    .step.s2 { color: var(--seo); }
    .step.s3 { color: var(--smile); }
    .step .num {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: 72px; font-weight: 800; letter-spacing: -0.04em;
      line-height: 0.9;
      margin-bottom: 24px;
      color: currentColor;
    }
    .step h4 {
      margin: 0 0 10px;
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: 22px; font-weight: 700; letter-spacing: -0.02em;
      color: var(--ink);
    }
    .step p { color: var(--ink-muted); font-size: 15px; line-height: 1.5; margin: 0; }

    /* ---------- Testimonials ---------- */
    .testi { padding: 140px 0 120px; }
    .testi h2 {
      font-size: clamp(56px, 8.5vw, 132px);
      margin: 20px 0 72px;
      max-width: 1100px;
    }
    .testi-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 14px;
    }
    .quote {
      background: var(--canvas);
      padding: 32px 28px 24px;
      display: flex; flex-direction: column;
      min-height: auto;
      border-radius: 12px;
      border: 1px solid var(--line);
      position: relative;
    }
    .quote::before {
      content: "“";
      position: absolute; top: 14px; right: 24px;
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: 80px;
      line-height: 0.8;
      color: currentColor;
      opacity: 0.18;
    }
    .quote.q1 { color: var(--voice); }
    .quote.q2 { color: var(--seo); }
    .quote.q3 { color: var(--smile); }
    .quote p {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 500;
      font-size: 22px;
      line-height: 1.2;
      letter-spacing: -0.02em;
      color: var(--ink);
      margin: 0 0 auto;
    }
    .quote footer {
      margin-top: 32px;
      padding-top: 20px;
      border-top: 1px solid var(--line);
      display: flex; align-items: center; gap: 12px;
    }
    .quote .avatar {
      width: 38px; height: 38px; border-radius: 50%;
      background: currentColor;
      color: #fff;
      display: grid; place-items: center;
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 700; font-size: 14px;
    }
    .quote .who { font-size: 14px; line-height: 1.3; }
    .quote .who strong { display: block; font-weight: 600; color: var(--ink); }
    .quote .who span { color: var(--ink-muted); font-size: 13px; }

    /* ---------- Pricing ---------- */
    .pricing {
      padding: 120px 0 100px;
      border-top: 1px solid var(--line);
    }
    .pricing-head {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      margin-bottom: 64px;
      align-items: end;
    }
    .pricing-head h2 {
      margin: 20px 0 0;
      font-size: clamp(40px, 5vw, 72px);
    }
    .pricing-head .lede {
      font-size: 17px; line-height: 1.5; color: var(--ink-muted); max-width: 460px;
    }
    .tiers { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .tier {
      background: var(--canvas);
      border: 1px solid var(--line);
      border-radius: 12px;
      padding: 32px 28px;
      display: flex; flex-direction: column;
      position: relative;
    }
    .tier.featured {
      background: var(--ink);
      color: var(--cream-on-ink);
      border-color: var(--ink);
      overflow: hidden;
    }
    .tier.featured::before {
      content: "";
      position: absolute; inset: 0 0 auto 0;
      height: 3px;
      background: linear-gradient(90deg, var(--voice), var(--seo), var(--smile));
    }
    .tier .tier-name {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px; letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--ink-muted);
    }
    .tier.featured .tier-name { color: rgba(249,247,245,0.55); }
    .tier .price {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: 60px; font-weight: 800; letter-spacing: -0.03em;
      line-height: 1;
      margin: 20px 0 4px;
    }
    .tier .per { font-size: 13.5px; color: var(--ink-muted); margin-bottom: 28px; }
    .tier.featured .per { color: rgba(249,247,245,0.6); }
    .tier .tier-desc {
      font-size: 15px; color: var(--ink-muted); margin-bottom: 28px; line-height: 1.5;
    }
    .tier.featured .tier-desc { color: rgba(249,247,245,0.72); }
    .tier ul { list-style: none; padding: 0; margin: 0 0 28px; flex: 1; }
    .tier li {
      padding: 10px 0;
      border-top: 1px dashed var(--line);
      font-size: 14.5px;
      display: grid; grid-template-columns: 14px 1fr; gap: 12px;
    }
    .tier.featured li { border-top-color: rgba(249,247,245,0.15); }
    .tier li::before {
      content: "✓"; color: var(--ink); font-size: 13px;
    }
    .tier.featured li::before { color: var(--mark); }
    .tier .btn { width: 100%; justify-content: center; }
    .tier-badge {
      display: inline-block;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px; letter-spacing: 0.2em;
      text-transform: uppercase;
      padding: 3px 8px;
      background: var(--mark);
      color: var(--ink);
      border-radius: 3px;
      margin-left: 10px;
      vertical-align: middle;
    }

    /* ---------- FAQ ---------- */
    .faq {
      padding: 100px 0;
      border-top: 1px solid var(--line);
    }
    .faq-head {
      display: grid;
      grid-template-columns: 1fr 1.4fr;
      gap: 80px;
      align-items: start;
    }
    .faq-head h2 {
      font-size: clamp(40px, 5vw, 72px);
      margin: 20px 0 0;
    }
    details { border-top: 1px solid var(--line); padding: 22px 0; }
    details:last-of-type { border-bottom: 1px solid var(--line); }
    summary {
      list-style: none;
      cursor: pointer;
      display: flex; justify-content: space-between; align-items: center;
      font-family: 'Bricolage Grotesque', sans-serif;
      font-size: 19px;
      font-weight: 500;
      letter-spacing: -0.01em;
      color: var(--ink);
    }
    summary::-webkit-details-marker { display: none; }
    summary::after {
      content: "+";
      font-family: 'JetBrains Mono', monospace;
      font-size: 20px;
      color: var(--ink-muted);
      transition: transform .3s;
    }
    details[open] summary::after { content: "−"; color: var(--voice); }
    details p {
      margin: 16px 0 0;
      max-width: 640px;
      font-size: 15.5px;
      line-height: 1.55;
      color: var(--ink-muted);
    }

    /* ---------- CTA ---------- */
    .cta {
      padding: 140px 0;
      background: var(--ink);
      color: var(--cream-on-ink);
      text-align: left;
      position: relative;
      overflow: hidden;
    }
    .cta::before {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(600px 400px at 20% 40%, rgba(43,91,255,0.18), transparent 60%),
        radial-gradient(500px 300px at 80% 70%, rgba(255,79,122,0.15), transparent 60%),
        radial-gradient(400px 260px at 60% 20%, rgba(255,106,0,0.12), transparent 60%);
      pointer-events: none;
    }
    .cta .wrap { position: relative; }
    .cta h2 {
      font-size: clamp(56px, 8vw, 128px);
      margin: 24px 0 48px;
      max-width: 1100px;
    }
    .cta-ctas { display: flex; gap: 10px; flex-wrap: wrap; }
    .cta-foot {
      margin-top: 72px;
      padding-top: 32px;
      border-top: 1px solid rgba(249,247,245,0.15);
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 32px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px; letter-spacing: 0.2em; text-transform: uppercase;
      color: rgba(249,247,245,0.55);
    }
    .cta-foot strong {
      font-family: 'Bricolage Grotesque', sans-serif;
      display: block;
      font-size: 20px; font-weight: 600; letter-spacing: -0.02em;
      text-transform: none;
      color: var(--cream-on-ink);
      margin-top: 6px;
    }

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
    .foot-brand .nav-logo svg { height: 64px; }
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
      .v-wave i, .wave-mini i, .spark path.line, .spark circle,
      .m-side.after, .m-divider, .s-chart path.line, .s-chart path.area,
      .s-chart circle.dot, .blob, .v-line, .nav-dot::after, .strip-row .live-dot,
      .sparkle svg { animation: none !important; }
    }

    /* ---------- Responsive ---------- */
    @media (max-width: 960px) {
      .suite-head, .pricing-head, .faq-head { grid-template-columns: 1fr; gap: 28px; }
      .suite-grid, .testi-grid, .how-grid, .tiers { grid-template-columns: 1fr; }
      .numbers-grid { grid-template-columns: repeat(2, 1fr); gap: 36px 40px; }
      .dd-row, .dd-row.reverse { grid-template-columns: 1fr; gap: 28px; }
      .dd-row.reverse .dd-copy { order: 1; }
      .dd-row.reverse .dd-visual { order: 2; }
      .hero-previews { grid-template-columns: 1fr; }
      .logos-grid { grid-template-columns: repeat(2, 1fr); }
      .foot-grid { grid-template-columns: 1fr 1fr; }
      .nav-links { display: none; }
      /* Logos: static 2-col grid on tablet/mobile — no carousel */
      .logos-marquee {
        overflow: visible;
        -webkit-mask-image: none;
        mask-image: none;
        padding: 0;
      }
      .logos-track {
        animation: none;
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 12px;
        width: auto;
      }
      .logos-track .logo-cell[aria-hidden="true"] { display: none; }
      .logo-cell {
        display: grid;
        place-items: center;
        padding: 20px 16px;
        background: var(--canvas-2);
        border: 1px solid var(--line);
        border-radius: 10px;
        min-height: 80px;
      }
      .logo-cell img, .logo-cell .logo-mark {
        width: auto;
        height: 34px;
        max-width: 100%;
      }
      .logo-cell .caption { display: none; }
    }
    /* Nav responsiveness on small mobile */
    @media (max-width: 480px) {
      .nav { padding: 10px 12px 0; }
      .nav-inner { padding: 6px 10px; gap: 8px; }
      .nav-signin { padding: 6px 10px; font-size: 13px; }
      .nav-btn { padding: 8px 12px; font-size: 13px; }
      .nav-logo svg { height: 38px; }
      a.nav-logo img { max-width: 130px; }
    }
    @media (max-width: 360.98px){
        .dd-visual.smile{
            aspect-ratio: 5 / 5.2;
        }
    }
  </style>
</head>
<body>

  <!-- ========================= NAV ========================= -->
  <nav class="nav">
    <div class="nav-inner">
      <a href="#" class="nav-logo" aria-label="Praxis AI">
       <img src="/images/logo.svg" alt="Praxis AI">
      </a>
      <div class="nav-links">
        <a href="#products">Products</a>
        <a href="#how">How it works</a>
        <a href="#pricing">Pricing</a>
        <a href="#faq">FAQ</a>
      </div>
      <div class="nav-cta">
        <a href="https://dashboard.itspraxis.ai/" class="nav-signin">Sign in</a>
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="nav-btn">Book a demo</a>
      </div>
    </div>
  </nav>

  <!-- ========================= HERO ========================= -->
  <section class="hero">
    <div class="hero-blobs">
      <div class="blob b1"></div>
      <div class="blob b2"></div>
      <div class="blob b3"></div>
    </div>
    <div class="wrap">
      <div class="reveal">
        <span class="eyebrow">Dental AI / Growth infrastructure</span>
      </div>

      <h1 class="display reveal">
        Every call answered.<br/>
        Every page ranking.<br/>
        <em>Every consult closed.</em>
      </h1>

      <p class="hero-sub reveal">
        Praxis picks up the phones, ranks your site, and turns consults into booked cases.
        Three AI agents working in sync — built for dental, not retrofit from a generic
        chatbot. One login. One monthly bill.
      </p>

      <div class="hero-ctas reveal">
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ink">Book a demo <span class="arr">→</span></a>
        <a href="#products" class="btn btn-ghost">See the platform</a>
      </div>

      <!-- Mini live product tiles -->
      <div class="hero-previews reveal">
        <a href="#products" class="preview voice">
          <span class="live">Live</span>
          <div class="ic">
            <!-- voice icon -->
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
              <path d="M12 3v18"/><path d="M8 6v12"/><path d="M4 9v6"/><path d="M16 6v12"/><path d="M20 9v6"/>
            </svg>
          </div>
          <div class="meta">
            <span class="k">Voice Agent</span>
            <span class="v">Now on a call · 0:42</span>
            <div class="wave-mini" style="margin-top:6px;"><i></i><i></i><i></i><i></i><i></i></div>
          </div>
        </a>
        <a href="#products" class="preview seo">
          <span class="live">Live</span>
          <div class="ic">
            <!-- seo icon -->
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="6"/><path d="m20 20-4.35-4.35"/><path d="M8 12l2 2 4-5"/>
            </svg>
          </div>
          <div class="meta">
            <span class="k">SEO Agent</span>
            <span class="v">Ranking climbed +14</span>
            <svg class="spark" viewBox="0 0 56 28" style="margin-top:6px;">
              <path class="base" d="M2 22 L10 18 L20 20 L30 12 L40 14 L54 6" fill="none" stroke-width="1.2"/>
              <path class="line" d="M2 22 L10 18 L20 20 L30 12 L40 14 L54 6"/>
              <circle class="d" cx="54" cy="6" r="2.3"/>
            </svg>
          </div>
        </a>
        <a href="#products" class="preview smile">
          <span class="live">Live</span>
          <div class="ic">
            <!-- smile icon -->
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 10c0 3 3 7 8 7s8-4 8-7-2-5-4-5-3 2-4 2-2-2-4-2-4 2-4 5z"/>
              <path d="M9 13c.8 1 2 1.5 3 1.5s2.2-.5 3-1.5"/>
            </svg>
          </div>
          <div class="meta">
            <span class="k">Smile Simulator</span>
            <span class="v">Case accepted · Full Mouth Reconstruction</span>
            <div class="sparkle" style="margin-top:6px;">
              <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 0 L12 8 L20 10 L12 12 L10 20 L8 12 L0 10 L8 8 Z"/>
              </svg>
            </div>
          </div>
        </a>
      </div>
    </div>
  </section>

  <!-- ========================= PRODUCT SUITE ========================= -->
  <section id="products" class="suite">
    <div class="wrap">
      <div class="suite-head reveal">
        <div>
          <span class="eyebrow">Product suite</span>
          <h2 class="display-light">Three agents.<br/>One platform.</h2>
        </div>
        <p class="lede">
          Each one does a different job. But they talk to each other — so a missed
          call on Tuesday shows up in the SEO priorities on Friday, and a case booked
          through Smile Simulator is on the schedule before you log in.
        </p>
      </div>

      <div class="suite-grid reveal">
        <!-- VOICE -->
        <div class="product voice">
          <div class="icon-chip">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
              <path d="M12 3v18"/><path d="M8 6v12"/><path d="M4 9v6"/><path d="M16 6v12"/><path d="M20 9v6"/>
            </svg>
          </div>
          <svg class="arrow" width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 14 L14 4 M7 4 H14 V11"/></svg>
          <div class="tag">Voice</div>
          <div class="name">Voice Agent</div>
          <div class="desc">Picks up the phones — every call, every hour. Books, reschedules, answers insurance questions, and routes the ones your front desk actually needs to take.</div>
          <div class="metric">
            <span>Calls answered</span>
            <strong>100%</strong>
          </div>
        </div>

        <!-- SEO -->
        <div class="product seo">
          <div class="icon-chip">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="11" cy="11" r="6"/><path d="m20 20-4.35-4.35"/><path d="M8 12l2 2 4-5"/>
            </svg>
          </div>
          <svg class="arrow" width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 14 L14 4 M7 4 H14 V11"/></svg>
          <div class="tag">SEO</div>
          <div class="name">SEO Agent</div>
          <div class="desc">Audits, writes, and ships — location pages, treatment pages, review replies. The work a good agency does, minus the retainer and the monthly status call.</div>
          <div class="metric">
            <span>Organic lift</span>
            <strong>+237%</strong>
          </div>
        </div>

        <!-- SMILE -->
        <div class="product smile">
          <div class="icon-chip">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 10c0 3 3 7 8 7s8-4 8-7-2-5-4-5-3 2-4 2-2-2-4-2-4 2-4 5z"/>
              <path d="M9 13c.8 1 2 1.5 3 1.5s2.2-.5 3-1.5"/>
              <path d="M18 3 L19 6 L22 7 L19 8 L18 11 L17 8 L14 7 L17 6 Z" fill="currentColor" stroke="none"/>
            </svg>
          </div>
          <svg class="arrow" width="18" height="18" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 14 L14 4 M7 4 H14 V11"/></svg>
          <div class="tag">Imaging</div>
          <div class="name">Smile Simulator</div>
          <div class="desc">Patients snap a selfie. We render the aligner, veneer, AOX or whitening result in a few seconds — and most of them book before they close the tab.</div>
          <div class="metric">
            <span>Case acceptance</span>
            <strong>2.4×</strong>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= LOGOS GRID ========================= -->
  <section class="logos">
    <div class="wrap">
      <div class="logos-head reveal">
        <span class="eyebrow">Integrations</span>
        <h3>Plugs into the PMS<br/>you already run.</h3>
      </div>
      <div class="logos-marquee reveal" aria-label="PMS integrations">
        <div class="logos-track">
          <!-- First pass -->
          <div class="logo-cell">
            <img src="https://www.dentrix.com/globalassets/images/website-logos/dentrix-logo_invert-1.svg" alt="Dentrix" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
            <svg class="logo-mark" style="display:none" viewBox="0 0 220 44" xmlns="http://www.w3.org/2000/svg" aria-label="Dentrix"><text x="0" y="30" font-family="'Inter',sans-serif" font-size="28" font-weight="800" letter-spacing="-0.03em" fill="#002E6D">Dentrix</text></svg>
            <span class="caption">Henry Schein One</span>
          </div>
          <div class="logo-cell">
            <img src="https://www.opendental.com/images/logos/logo.png" alt="Open Dental" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
            <svg class="logo-mark" style="display:none" viewBox="0 0 240 44" xmlns="http://www.w3.org/2000/svg" aria-label="Open Dental"><text x="0" y="30" font-family="'Inter',sans-serif" font-size="26" font-weight="700" letter-spacing="-0.02em" fill="#1F5FAE">Open Dental</text></svg>
            <span class="caption">Open-source PMS</span>
          </div>
          <div class="logo-cell">
            <svg class="logo-mark" viewBox="0 0 230 56" xmlns="http://www.w3.org/2000/svg" aria-label="Eaglesoft">
              <path d="M8 38 L22 14 L36 38 L30 38 L22 24 L14 38 Z" fill="#003DA5"/>
              <text x="44" y="38" font-family="'Inter',sans-serif" font-size="30" font-weight="800" letter-spacing="-0.035em" fill="#003DA5">eagle<tspan fill="#121212" font-weight="400">soft</tspan></text>
            </svg>
            <span class="caption">Patterson Dental</span>
          </div>
          <div class="logo-cell">
            <svg class="logo-mark" viewBox="0 0 230 56" xmlns="http://www.w3.org/2000/svg" aria-label="Curve Dental">
              <path d="M6 42 Q22 6 40 42" stroke="#00B2A9" stroke-width="4.5" fill="none" stroke-linecap="round"/>
              <text x="50" y="38" font-family="'Inter',sans-serif" font-size="28" font-weight="700" letter-spacing="-0.02em" fill="#121212">Curve<tspan dx="6" font-weight="300" fill="#6e6e6e">DENTAL</tspan></text>
            </svg>
            <span class="caption">Cloud PMS</span>
          </div>
          <div class="logo-cell">
            <svg class="logo-mark" viewBox="0 0 230 56" xmlns="http://www.w3.org/2000/svg" aria-label="Denticon">
              <circle cx="20" cy="28" r="14" fill="#005BBB" opacity="0.15"/>
              <circle cx="20" cy="28" r="7" fill="#005BBB"/>
              <text x="42" y="38" font-family="'Inter',sans-serif" font-size="28" font-weight="800" letter-spacing="-0.03em" fill="#121212">Denticon</text>
            </svg>
            <span class="caption">Planet DDS</span>
          </div>
          <div class="logo-cell">
            <img src="https://www.carestreamdental.com/globalassets/csd_logo_with_dropshadow_286x68.png" alt="Carestream Dental" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
            <svg class="logo-mark" style="display:none" viewBox="0 0 260 56" xmlns="http://www.w3.org/2000/svg" aria-label="Carestream Dental">
              <rect x="4" y="14" width="28" height="28" rx="3" fill="#D9272E"/>
              <path d="M12 28 h12 M18 22 v12" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>
              <text x="40" y="38" font-family="'Inter',sans-serif" font-size="26" font-weight="700" letter-spacing="-0.02em" fill="#121212">Carestream</text>
            </svg>
            <span class="caption">Imaging + PMS</span>
          </div>
          <div class="logo-cell">
            <svg class="logo-mark" viewBox="0 0 230 56" xmlns="http://www.w3.org/2000/svg" aria-label="Dolphin Imaging">
              <path d="M6 30 C14 10, 32 10, 42 28 C38 38, 22 42, 10 36 L14 30 Z" fill="#1C6FB8"/>
              <circle cx="32" cy="22" r="2" fill="#fff"/>
              <text x="50" y="38" font-family="'Inter',sans-serif" font-style="italic" font-size="28" font-weight="700" letter-spacing="-0.015em" fill="#1C6FB8">Dolphin</text>
            </svg>
            <span class="caption">Imaging platform</span>
          </div>
          <div class="logo-cell">
            <svg class="logo-mark" viewBox="0 0 260 56" xmlns="http://www.w3.org/2000/svg" aria-label="Practice-Web">
              <rect x="4" y="14" width="28" height="28" rx="4" fill="none" stroke="#2E4A7D" stroke-width="3.5"/>
              <path d="M12 28 h12 M18 22 v12" stroke="#2E4A7D" stroke-width="2.5" stroke-linecap="round"/>
              <text x="40" y="38" font-family="'Inter',sans-serif" font-size="26" font-weight="700" letter-spacing="-0.02em" fill="#2E4A7D">Practice<tspan fill="#121212" font-weight="400">-Web</tspan></text>
            </svg>
            <span class="caption">Web-based PMS</span>
          </div>
          <!-- Second pass (identical — enables seamless -50% loop) -->
          <div class="logo-cell" aria-hidden="true">
            <img src="https://www.dentrix.com/globalassets/images/website-logos/dentrix-logo_invert-1.svg" alt="" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
            <svg class="logo-mark" style="display:none" viewBox="0 0 220 44" xmlns="http://www.w3.org/2000/svg"><text x="0" y="30" font-family="'Inter',sans-serif" font-size="28" font-weight="800" letter-spacing="-0.03em" fill="#002E6D">Dentrix</text></svg>
            <span class="caption">Henry Schein One</span>
          </div>
          <div class="logo-cell" aria-hidden="true">
            <img src="https://www.opendental.com/images/logos/logo.png" alt="" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
            <svg class="logo-mark" style="display:none" viewBox="0 0 240 44" xmlns="http://www.w3.org/2000/svg"><text x="0" y="30" font-family="'Inter',sans-serif" font-size="26" font-weight="700" letter-spacing="-0.02em" fill="#1F5FAE">Open Dental</text></svg>
            <span class="caption">Open-source PMS</span>
          </div>
          <div class="logo-cell" aria-hidden="true">
            <svg class="logo-mark" viewBox="0 0 230 56" xmlns="http://www.w3.org/2000/svg">
              <path d="M8 38 L22 14 L36 38 L30 38 L22 24 L14 38 Z" fill="#003DA5"/>
              <text x="44" y="38" font-family="'Inter',sans-serif" font-size="30" font-weight="800" letter-spacing="-0.035em" fill="#003DA5">eagle<tspan fill="#121212" font-weight="400">soft</tspan></text>
            </svg>
            <span class="caption">Patterson Dental</span>
          </div>
          <div class="logo-cell" aria-hidden="true">
            <svg class="logo-mark" viewBox="0 0 230 56" xmlns="http://www.w3.org/2000/svg">
              <path d="M6 42 Q22 6 40 42" stroke="#00B2A9" stroke-width="4.5" fill="none" stroke-linecap="round"/>
              <text x="50" y="38" font-family="'Inter',sans-serif" font-size="28" font-weight="700" letter-spacing="-0.02em" fill="#121212">Curve<tspan dx="6" font-weight="300" fill="#6e6e6e">DENTAL</tspan></text>
            </svg>
            <span class="caption">Cloud PMS</span>
          </div>
          <div class="logo-cell" aria-hidden="true">
            <svg class="logo-mark" viewBox="0 0 230 56" xmlns="http://www.w3.org/2000/svg">
              <circle cx="20" cy="28" r="14" fill="#005BBB" opacity="0.15"/>
              <circle cx="20" cy="28" r="7" fill="#005BBB"/>
              <text x="42" y="38" font-family="'Inter',sans-serif" font-size="28" font-weight="800" letter-spacing="-0.03em" fill="#121212">Denticon</text>
            </svg>
            <span class="caption">Planet DDS</span>
          </div>
          <div class="logo-cell" aria-hidden="true">
            <img src="https://www.carestreamdental.com/globalassets/csd_logo_with_dropshadow_286x68.png" alt="" loading="lazy" onerror="this.style.display='none';this.nextElementSibling.style.display='block'">
            <svg class="logo-mark" style="display:none" viewBox="0 0 260 56" xmlns="http://www.w3.org/2000/svg">
              <rect x="4" y="14" width="28" height="28" rx="3" fill="#D9272E"/>
              <path d="M12 28 h12 M18 22 v12" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/>
              <text x="40" y="38" font-family="'Inter',sans-serif" font-size="26" font-weight="700" letter-spacing="-0.02em" fill="#121212">Carestream</text>
            </svg>
            <span class="caption">Imaging + PMS</span>
          </div>
          <div class="logo-cell" aria-hidden="true">
            <svg class="logo-mark" viewBox="0 0 230 56" xmlns="http://www.w3.org/2000/svg">
              <path d="M6 30 C14 10, 32 10, 42 28 C38 38, 22 42, 10 36 L14 30 Z" fill="#1C6FB8"/>
              <circle cx="32" cy="22" r="2" fill="#fff"/>
              <text x="50" y="38" font-family="'Inter',sans-serif" font-style="italic" font-size="28" font-weight="700" letter-spacing="-0.015em" fill="#1C6FB8">Dolphin</text>
            </svg>
            <span class="caption">Imaging platform</span>
          </div>
          <div class="logo-cell" aria-hidden="true">
            <svg class="logo-mark" viewBox="0 0 260 56" xmlns="http://www.w3.org/2000/svg">
              <rect x="4" y="14" width="28" height="28" rx="4" fill="none" stroke="#2E4A7D" stroke-width="3.5"/>
              <path d="M12 28 h12 M18 22 v12" stroke="#2E4A7D" stroke-width="2.5" stroke-linecap="round"/>
              <text x="40" y="38" font-family="'Inter',sans-serif" font-size="26" font-weight="700" letter-spacing="-0.02em" fill="#2E4A7D">Practice<tspan fill="#121212" font-weight="400">-Web</tspan></text>
            </svg>
            <span class="caption">Web-based PMS</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= NUMBERS ========================= -->
  <section class="numbers">
    <div class="wrap">
      <div class="reveal">
        <span class="eyebrow on-ink">Proof in the data</span>
        <h2 class="display">Numbers from real<br/>Praxis practices.</h2>
      </div>
      <div class="numbers-grid reveal">
        <div class="stat">
          <div class="n">14.2×</div>
          <div class="l">Average ROI across first year of deployment</div>
        </div>
        <div class="stat">
          <div class="n">72%</div>
          <div class="l">Of after-hours calls booked without a human in the loop</div>
        </div>
        <div class="stat">
          <div class="n">237%</div>
          <div class="l">Organic search traffic lift within 90 days</div>
        </div>
        <div class="stat">
          <div class="n">2.4×</div>
          <div class="l">Case acceptance when patients use Smile Simulator</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= DEEP DIVE ========================= -->
  <section class="deepdive">
    <div class="wrap">
      <div class="dd-head reveal">
        <span class="eyebrow">How Praxis works</span>
        <h2 class="display-light">The growth work,<br/>handled quietly.</h2>
      </div>

      <!-- Voice row -->
      <div class="dd-row voice reveal">
        <div class="dd-copy">
          <div class="dd-index">01 / Voice Agent</div>
          <h3>Your front desk, after hours.</h3>
          <p>Voice picks up in your tone and at your pace. It knows your schedule, the insurance plans you accept, and who does what — and it hands off to your team only when a human really needs to be on the line.</p>
          <ul>
            <li>Voice models trained on real dental calls, not sales scripts</li>
            <li>Two-way sync with Dentrix, Open Dental, Eaglesoft, Curve</li>
            <li>Live transcripts and smart handoffs to your team</li>
            <li>HIPAA-compliant with a full audit trail on every call</li>
          </ul>
          <a href="/voice-agent" class="btn btn-ghost">Explore Voice Agent <span class="arr">→</span></a>
        </div>
        <div class="dd-visual voice">
          <div class="v-panel">
            <div class="v-header">
              <span>CALL · INBOUND</span>
              <span class="live-pill">Live</span>
            </div>
            <div class="v-wave">
              <i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
              <i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
            </div>
            <div class="v-transcript">
              <div class="v-line"><span class="who">Caller</span><span>Hi, I was hoping to book a cleaning for next week.</span></div>
              <div class="v-line ai"><span class="who">Praxis</span><span>Of course — I have Tuesday at 10:15am or Thursday at 3:45pm. Which works?</span></div>
              <div class="v-line"><span class="who">Caller</span><span>Thursday sounds good.</span></div>
              <div class="v-line ai"><span class="who">Praxis</span><span>Booked. You'll get a confirmation text shortly. Anything else?</span></div>
            </div>
          </div>
        </div>
      </div>

      <!-- SEO row (reversed) -->
      <div class="dd-row seo reverse reveal">
        <div class="dd-visual seo">
          <div class="s-panel">
            <div class="s-chart">
              <span class="label yt">Organic traffic</span>
              <span class="label xb"><span class="pct" data-target="237">0</span>% · 90d</span>
              <svg viewBox="0 0 260 150" preserveAspectRatio="none">
                <defs>
                  <linearGradient id="areaGrad" x1="0" x2="0" y1="0" y2="1">
                    <stop offset="0%" stop-color="#FF6A00" stop-opacity="0.32"/>
                    <stop offset="100%" stop-color="#FF6A00" stop-opacity="0"/>
                  </linearGradient>
                  <linearGradient id="lineGrad" x1="0" x2="1" y1="0.5" y2="0.5">
                    <stop offset="0%"   stop-color="#FF8A3D"/>
                    <stop offset="55%"  stop-color="#FF6A00"/>
                    <stop offset="100%" stop-color="#FF4F7A"/>
                  </linearGradient>
                  <filter id="lineGlow" x="-20%" y="-60%" width="140%" height="220%">
                    <feGaussianBlur stdDeviation="2.2" result="blur"/>
                    <feMerge>
                      <feMergeNode in="blur"/>
                      <feMergeNode in="SourceGraphic"/>
                    </feMerge>
                  </filter>
                </defs>
                <g class="grid">
                  <line x1="0" x2="260" y1="30"  y2="30"  style="--i:0"/>
                  <line x1="0" x2="260" y1="70"  y2="70"  style="--i:1"/>
                  <line x1="0" x2="260" y1="110" y2="110" style="--i:2"/>
                </g>
                <path class="area" d="M5 125 L40 118 L75 108 L110 92 L145 72 L180 48 L215 30 L255 18 L255 145 L5 145 Z"/>
                <path class="line" d="M5 125 L40 118 L75 108 L110 92 L145 72 L180 48 L215 30 L255 18" filter="url(#lineGlow)"/>
                <line class="scan" x1="0" x2="0" y1="4" y2="146"/>
                <g class="data-pts">
                  <circle class="pt" cx="40"  cy="118" r="2.2" style="--i:0"/>
                  <circle class="pt" cx="75"  cy="108" r="2.2" style="--i:1"/>
                  <circle class="pt" cx="110" cy="92"  r="2.2" style="--i:2"/>
                  <circle class="pt" cx="145" cy="72"  r="2.2" style="--i:3"/>
                  <circle class="pt" cx="180" cy="48"  r="2.2" style="--i:4"/>
                  <circle class="pt" cx="215" cy="30"  r="2.2" style="--i:5"/>
                </g>
                <circle class="halo" cx="255" cy="18" r="4"/>
                <circle class="dot"  cx="255" cy="18" r="4"/>
              </svg>
            </div>
            <div class="s-results">
              <div class="s-row"><span class="rank">#1</span><span class="term">dentist near me — 90210</span><span class="delta">↑14</span></div>
              <div class="s-row"><span class="rank">#2</span><span class="term">invisalign beverly hills</span><span class="delta">↑9</span></div>
              <div class="s-row"><span class="rank">#3</span><span class="term">emergency dentist la</span><span class="delta">↑22</span></div>
            </div>
          </div>
        </div>
        <div class="dd-copy">
          <div class="dd-index">02 / SEO Agent</div>
          <h3>Show up first when patients search.</h3>
          <p>SEO checks your site every morning, writes the pages that rank for what your patients actually type into Google, and replies to reviews before dinner. Less keyword chasing, more real traffic.</p>
          <ul>
            <li>Location and treatment pages written and shipped for you</li>
            <li>Review replies drafted — you approve before they go out</li>
            <li>Schema, internal links, and Core Web Vitals kept in shape</li>
            <li>Weekly digest of exactly what changed and why</li>
          </ul>
          <a href="/seo-agent" class="btn btn-ghost">Explore SEO Agent <span class="arr">→</span></a>
        </div>
      </div>

      <!-- Smile row -->
      <div class="dd-row smile reveal">
        <div class="dd-copy">
          <div class="dd-index">03 / Smile Simulator</div>
          <h3>Close the consult before they leave.</h3>
          <p>Patient takes a selfie — we render the before/after in a few seconds. Text it, email it, or pull it up in the op. The conversation shifts from "should I?" to "when can you start?"</p>
          <ul>
            <li>Aligners, Veneers, Implants & Whitening</li>
            <li>Share by text, email, or on the in-op tablet</li>
            <li>Consent and disclaimers included and reviewed by counsel</li>
            <li>Hooks into your CRM and scheduler</li>
          </ul>
          <a href="/smile-simulator" class="btn btn-ghost">Explore Smile Simulator <span class="arr">→</span></a>
        </div>
        <div class="dd-visual smile">
          <div class="m-panel">
            <div class="m-header">
              <span>CASE · COSMETIC DENTISTRY</span>
            </div>
            <div class="smile-video">
                <div><iframe src="https://player.vimeo.com/video/1185512968?" frameborder="0" allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share" referrerpolicy="strict-origin-when-cross-origin" style="width: 100%;height: 100%;display: block;" title="Smile Simulator"></iframe></div>
            </div>
            <!-- <div class="m-stage">
              <div class="m-tag bf">Before</div>
              <div class="m-tag af">After</div>
              <div class="m-side before">
                <div class="m-teeth b"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
              </div>
              <div class="m-side after">
                <div class="m-teeth a"><i></i><i></i><i></i><i></i><i></i><i></i><i></i></div>
              </div>
              <div class="m-divider"></div>
            </div> -->
            <div class="m-meta">
              <span>Acceptance lift</span>
              <span class="big">2.4×</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= HOW IT WORKS ========================= -->
  <section id="how" class="how">
    <div class="wrap">
      <div class="reveal">
        <span class="eyebrow">Onboarding</span>
        <h2 class="display-light">Live in 14 days.<br/>Not 14 months.</h2>
      </div>
      <div class="how-grid reveal">
        <div class="step s1">
          <div class="num">01</div>
          <h4>Connect</h4>
          <p>We plug into your practice management system, your phones, and your site. No data migration, no downtime.</p>
        </div>
        <div class="step s2">
          <div class="num">02</div>
          <h4>Calibrate</h4>
          <p>Praxis learns your voice, your treatment menu, your insurance network, and your brand. You approve before anything goes live.</p>
        </div>
        <div class="step s3">
          <div class="num">03</div>
          <h4>Launch</h4>
          <p>Voice, SEO, and Simulator go live at once. You get a weekly digest showing every action Praxis took on your behalf.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= TESTIMONIALS ========================= -->
  <section class="testi">
    <div class="wrap">
      <div class="reveal">
        <span class="eyebrow">What our customers say</span>
        <h2 class="display">Thousands of dental<br/>pros trust Praxis.</h2>
      </div>
      <div class="testi-grid reveal">
        <blockquote class="quote q1">
          <p>"Praxis Voice books more after-hours appointments than our entire evening team used to. It paid for itself right away."</p>
        </blockquote>
        <blockquote class="quote q2">
          <p>"We tried three SEO agencies before Praxis. This is the first time we actually rank for the terms that bring real patients in."</p>
        </blockquote>
        <blockquote class="quote q3">
          <p>"The Smile Simulator is the best consult tool I've used in 20 years. Patients see it and they're in — it changed the economics of our practice."</p>
        </blockquote>
      </div>
    </div>
  </section>

  <!-- ========================= PRICING ========================= -->
  <section id="pricing" class="pricing">
    <div class="wrap">
      <div class="pricing-head reveal">
        <div>
          <span class="eyebrow">Pricing</span>
          <h2 class="display-light">Pick the pack<br/>that fits.</h2>
        </div>
        <p class="lede">
          Month-to-month, per location. Start with one agent or run all three. No per-seat games, no mid-contract price hikes, no "enterprise tier" mystery quote.
        </p>
      </div>

      <div class="tiers reveal">
        <div class="tier">
          <span class="tier-name">Starter</span>
          <div class="price">$247</div>
          <div class="per">per location · per month</div>
          <p class="tier-desc">Pick one agent. For practices that want to try AI on a single problem first.</p>
          <ul>
            <li>Choose <strong>one</strong> agent:</li>
            <li>SEO Agent — 1 market, 5 blog tokens/month</li>
            <li>Voice Agent — 250 tokens/month</li>
            <li>Smile Simulator — 75 tokens/month</li>
            <li>Email support</li>
          </ul>
          <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ghost">Start with Starter <span class="arr">→</span></a>
        </div>

        <div class="tier featured">
          <span class="tier-name">Practice <span class="tier-badge">Most popular</span></span>
          <div class="price">$497</div>
          <div class="per">per location · per month</div>
          <p class="tier-desc">All three agents. What most of our customers run — calls, site, and consults covered.</p>
          <ul>
            <li>All three agents included</li>
            <li>SEO Agent — 10 blog tokens/month</li>
            <li>Voice Agent — 500 tokens/month</li>
            <li>Smile Simulator — 100 tokens/month</li>
            <li>Priority support & quarterly reviews</li>
          </ul>
          <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-cream">Book a demo <span class="arr">→</span></a>
        </div>

        <div class="tier">
          <span class="tier-name">Scale</span>
          <div class="price">$997</div>
          <div class="per">per location · per month</div>
          <p class="tier-desc">For growing practices and multi-location groups that need serious throughput.</p>
          <ul>
            <li>All three agents included</li>
            <li>SEO Agent — 20 blog tokens/month</li>
            <li>Voice Agent — 1,000 tokens/month</li>
            <li>Smile Simulator — 200 tokens/month</li>
            <li>Dedicated AI account team</li>
          </ul>
          <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ghost">Talk to sales <span class="arr">→</span></a>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= FAQ ========================= -->
  <section id="faq" class="faq">
    <div class="wrap">
      <div class="faq-head reveal">
        <div>
          <span class="eyebrow">Questions</span>
          <h2 class="display-light">Things practices<br/>ask us.</h2>
        </div>
        <div>
          <details>
            <summary>How long does onboarding really take?</summary>
            <p>Most practices go live in less than a week. We handle the connection to your PMS and phones, calibrate the voice, and you approve before anything ships.</p>
          </details>
          <details>
            <summary>Does Praxis replace my front desk?</summary>
            <p>No. Praxis handles the calls humans shouldn't need to — rescheduling, insurance questions, after-hours intake — so your team spends their energy on patients in the chair.</p>
          </details>
          <details>
            <summary>What about HIPAA?</summary>
            <p>Every agent runs on HIPAA-compliant infrastructure and we sign a BAA by default. Call recordings, transcripts, and patient data are encrypted at rest and in transit.</p>
          </details>
          <details>
            <summary>Can I buy just one agent?</summary>
            <p>Every plan includes all three. It's up to you how many credits to use. Practices running just one don't see the compounding effect &mdash; a call answered on Voice ends up in SEO's content plan, a Smile case books into the scheduler Voice is staffing. They work best together, so we don't sell them separately.</p>
          </details>
          <details>
            <summary>What PMS systems do you support?</summary>
            <p>Dentrix, Open Dental, Eaglesoft, Curve Dental, Denticon, Carestream, Dolphin, and Practice-Web today. New integrations ship roughly every 6 weeks.</p>
          </details>
          <details>
            <summary>Is there a contract?</summary>
            <p>Month-to-month, 30-day cancellation. No setup fees. We think your results should keep you, not the paperwork.</p>
          </details>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= CTA ========================= -->
  <section class="cta">
    <div class="wrap">
      <span class="eyebrow on-ink">Ready when you are</span>
      <h2 class="display">See what Praxis<br/>does for a practice<br/>like yours.</h2>
      <div class="cta-ctas">
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-cream">Book a demo <span class="arr">→</span></a>
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ghost-on-ink">Talk to sales</a>
      </div>
      <!--<div class="cta-foot">-->
      <!--  <div>Email<strong>info@itspraxis.ai</strong></div>-->
      <!--</div>-->
    </div>
  </section>

  <!-- ========================= FOOTER ========================= -->
  <footer class="site">
    <div class="wrap">
      <div class="foot-grid">
        <div class="foot-brand">
          <a href="#" class="nav-logo" aria-label="Praxis AI">
       <img src="/images/logo.svg" alt="Praxis AI">
      </a>
        </div>
        <div class="foot-col">
          <h5>Product</h5>
          <a href="/voice-agent">Voice Agent</a>
          <a href="/seo-agent">SEO Agent</a>
          <a href="/smile-simulator">Smile Simulator</a>
          <a href="/pricing">Pricing</a>
        </div>
        <div class="foot-col">
          <h5>Company</h5>
          <a href="/about">About</a>
          <a href="/careers">Careers</a>
          <a href="/customers">Customers</a>
          <a href="/press">Press</a>
        </div>
        <div class="foot-col">
          <h5>Resources</h5>
          <a href="/blog">Blog</a>
          <a href="/case-studies">Case studies</a>
          <a href="/security">Security</a>
          <a href="/changelog">Changelog</a>
        </div>
        <div class="foot-col">
          <h5>Legal</h5>
          <a href="/privacy">Privacy</a>
          <a href="/terms">Terms</a>
          <a href="/baa">BAA</a>
          <a href="/hipaa">HIPAA</a>
        </div>
      </div>
      <div class="foot-bottom">
        <div>© 2026 Praxis AI, Inc.</div>
        <div>Miami, FL</div>
      </div>
    </div>
  </footer>

  <script>
    // Scroll-reveal
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('is-visible');
          io.unobserve(e.target);
        }
      });
    }, { threshold: 0.08 });
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));

    // SEO chart: ticker on +237% synced to the 7s animation loop
    (function () {
      const el = document.querySelector('.s-chart .label.xb .pct');
      if (!el) return;
      const target = parseInt(el.dataset.target, 10) || 0;
      const CYCLE = 7000;   // match CSS animation duration
      const DRAW_END = 0.55; // matches drawSLine end
      const HOLD_END = 0.88;
      const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (reduced) { el.textContent = target; return; }
      let rafId, start = null;
      function step(ts) {
        if (start === null) start = ts;
        const t = ((ts - start) % CYCLE) / CYCLE;
        let v;
        if (t < 0.08) v = 0;
        else if (t < DRAW_END) {
          const p = (t - 0.08) / (DRAW_END - 0.08);
          // ease-out cubic for a data-arriving feel
          const eased = 1 - Math.pow(1 - p, 3);
          v = Math.round(target * eased);
        } else if (t < HOLD_END) {
          v = target;
        } else {
          // brief fade-to-zero in sync with chart reset
          const p = (t - HOLD_END) / (1 - HOLD_END);
          v = Math.round(target * (1 - p));
        }
        el.textContent = v;
        rafId = requestAnimationFrame(step);
      }
      // only run when the chart enters view
      const visIO = new IntersectionObserver((ents) => {
        ents.forEach(e => {
          if (e.isIntersecting && !rafId) { start = null; rafId = requestAnimationFrame(step); }
          else if (!e.isIntersecting && rafId) { cancelAnimationFrame(rafId); rafId = null; }
        });
      }, { threshold: 0.2 });
      visIO.observe(el.closest('.s-chart'));
    })();
  </script>

</body>
</html>
