<?php
$page_title = 'SEO Agent';
$page_desc  = 'Praxis AI SEO Agent audits, writes, and ships dental SEO content automatically — location pages, treatment pages, review replies, and more.';
$page_styles = <<<'CSS'

    /* ===== SEO Agent page ===== */
    .product-hero {
      padding: 160px 0 100px;
      background: var(--ink);
      position: relative;
      overflow: hidden;
    }
    .product-hero::after {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 55% 65% at 85% 35%, rgba(255,106,0,0.20), transparent 65%),
        radial-gradient(ellipse 35% 45% at 10% 75%, rgba(255,106,0,0.09), transparent 70%);
      pointer-events: none;
    }
    .product-hero .wrap { position: relative; z-index: 1; }
    .product-hero .eyebrow { color: var(--seo); }
    .product-hero .eyebrow::before { background: var(--seo); opacity: 0.8; }
    .product-hero h1 {
      margin: 20px 0 0;
      font-size: clamp(52px, 8vw, 110px);
      color: var(--cream-on-ink);
    }
    .product-hero .hero-sub {
      max-width: 600px;
      margin: 28px 0 0;
      font-size: 19px;
      line-height: 1.45;
      color: rgba(249,247,245,0.65);
    }
    .product-hero .hero-ctas { margin-top: 36px; display: flex; gap: 10px; flex-wrap: wrap; }
    .hero-stat-row {
      display: flex; gap: 48px;
      margin-top: 64px; padding-top: 40px;
      border-top: 1px solid rgba(249,247,245,0.10);
    }
    .hero-stat .n {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800; font-size: 42px;
      letter-spacing: -0.04em; color: var(--cream-on-ink);
    }
    .hero-stat .l { font-size: 13px; color: rgba(249,247,245,0.45); margin-top: 4px; max-width: 160px; line-height: 1.4; }

    /* Chart panel */
    .demo-section { padding: 100px 0; background: var(--canvas-2); }
    .demo-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 72px; align-items: center; }
    .demo-copy .eyebrow { margin-bottom: 20px; }
    .demo-copy h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 700; font-size: clamp(32px, 4vw, 48px);
      letter-spacing: -0.03em; line-height: 1.05; margin: 0 0 20px;
    }
    .demo-copy p { font-size: 16px; color: var(--ink-muted); line-height: 1.65; margin-bottom: 16px; }
    .demo-copy ul { list-style: none; padding: 0; margin: 0 0 32px; }
    .demo-copy ul li {
      padding: 10px 0; border-bottom: 1px solid var(--line);
      font-size: 15px; color: var(--ink-muted);
      display: flex; align-items: flex-start; gap: 10px;
    }
    .demo-copy ul li::before { content: "→"; color: var(--seo); font-weight: 600; flex-shrink: 0; margin-top: 1px; }

    .s-panel {
      background: var(--ink);
      border-radius: 14px;
      overflow: hidden;
      border: 1px solid rgba(249,247,245,0.08);
      box-shadow: 0 24px 64px -16px rgba(18,18,18,0.5), 0 0 0 1px rgba(255,106,0,0.15);
      padding: 24px;
    }
    .s-chart { position: relative; margin-bottom: 20px; }
    .s-chart .label {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px; letter-spacing: 0.12em;
      color: rgba(249,247,245,0.40);
      position: absolute;
    }
    .s-chart .label.yt { top: 0; left: 0; }
    .s-chart .label.xb { bottom: -18px; right: 0; }
    .s-chart .label.xb .pct { font-weight: 700; color: var(--seo); }
    .s-chart svg { width: 100%; height: 150px; display: block; margin-top: 20px; margin-bottom: 28px; }
    .s-chart .grid line { stroke: rgba(249,247,245,0.06); stroke-width: 1; }
    .s-chart .area { fill: url(#areaGradS); }
    .s-chart .line { stroke: url(#lineGradS); stroke-width: 2; fill: none; filter: url(#lineGlowS); }
    .s-chart .dot { fill: var(--seo); }
    .s-chart .halo { fill: var(--seo); opacity: 0.25; animation: sHalo 2s ease-in-out infinite; }
    @keyframes sHalo { 0%,100%{r:4;opacity:0.25} 50%{r:9;opacity:0} }
    .s-results { display: flex; flex-direction: column; gap: 8px; }
    .s-row {
      display: flex; align-items: center; gap: 12px;
      padding: 8px 12px;
      background: rgba(255,255,255,0.04); border-radius: 6px;
      font-size: 13px;
    }
    .s-row .rank { font-family: 'JetBrains Mono', monospace; color: var(--seo); font-weight: 700; min-width: 24px; }
    .s-row .term { flex: 1; color: rgba(249,247,245,0.75); }
    .s-row .delta { color: #4ade80; font-family: 'JetBrains Mono', monospace; font-size: 11px; }

    /* Features */
    .features-section { padding: 100px 0; }
    .features-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800; font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em; line-height: 0.95;
      text-transform: uppercase; margin: 20px 0 56px;
    }
    .feature-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1px; background: var(--line); border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
    .feature-card { background: var(--canvas); padding: 32px 28px; transition: background .2s; }
    .feature-card:hover { background: var(--canvas-2); }
    .feature-card .icon { width: 44px; height: 44px; border-radius: 10px; background: var(--seo-soft); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: var(--seo); }
    .feature-card h4 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 17px; letter-spacing: -0.02em; margin: 0 0 10px; }
    .feature-card p { font-size: 14px; color: var(--ink-muted); line-height: 1.6; margin: 0; }

    /* What we do weekly */
    .weekly-section { padding: 100px 0; background: var(--ink); }
    .weekly-section .eyebrow { color: rgba(249,247,245,0.45); }
    .weekly-section .eyebrow::before { background: rgba(249,247,245,0.45); opacity: 1; }
    .weekly-section h2 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: clamp(36px,4.5vw,56px); letter-spacing: -0.03em; text-transform: uppercase; line-height: 0.95; color: var(--cream-on-ink); margin: 16px 0 48px; }
    .weekly-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
    .weekly-card {
      padding: 28px;
      border: 1px solid rgba(249,247,245,0.08);
      border-radius: 10px;
      background: rgba(255,255,255,0.03);
    }
    .weekly-card .num {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px; letter-spacing: 0.18em;
      color: var(--seo); margin-bottom: 14px;
    }
    .weekly-card h4 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 17px; letter-spacing: -0.02em; color: var(--cream-on-ink); margin: 0 0 8px; }
    .weekly-card p { font-size: 14px; color: rgba(249,247,245,0.50); line-height: 1.6; margin: 0; }

    /* CTA */
    .product-cta { padding: 100px 0; background: var(--canvas-2); text-align: center; }
    .product-cta h2 { font-size: clamp(36px, 5vw, 64px); letter-spacing: -0.03em; line-height: 0.95; margin: 16px 0 32px; }
    .product-cta .cta-btns { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }

    @media (max-width: 960px) {
      .demo-layout { grid-template-columns: 1fr; }
      .feature-grid { grid-template-columns: 1fr 1fr; }
      .weekly-grid { grid-template-columns: 1fr; }
      .hero-stat-row { gap: 32px; flex-wrap: wrap; }
    }
    @media (max-width: 480px) {
      .product-hero { padding: 130px 0 72px; }
      .feature-grid { grid-template-columns: 1fr; }
    }
CSS;
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= HERO ========================= -->
  <section class="product-hero">
    <div class="wrap">
      <span class="eyebrow reveal">SEO Agent</span>
      <h1 class="display reveal">Show up first.<br/>Every search.</h1>
      <p class="hero-sub reveal">An AI that audits your site every morning, writes the pages that rank, and replies to your reviews — so you show up when patients are ready to book.</p>
      <div class="hero-ctas reveal">
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-cream">Book a demo <span class="arr">→</span></a>
        <a href="#how-it-works" class="btn btn-ghost-on-ink" style="border-color:rgba(249,247,245,0.22);color:var(--cream-on-ink);">See how it works</a>
      </div>
      <div class="hero-stat-row reveal">
        <div class="hero-stat"><div class="n">+237%</div><div class="l">Organic traffic lift within 90 days</div></div>
        <div class="hero-stat"><div class="n">#1</div><div class="l">Average Google position for target terms</div></div>
        <div class="hero-stat"><div class="n">Weekly</div><div class="l">Digest of every action taken</div></div>
        <div class="hero-stat"><div class="n">0 hrs</div><div class="l">Of your time required per month</div></div>
      </div>
    </div>
  </section>

  <!-- ========================= DEMO ========================= -->
  <section class="demo-section" id="how-it-works">
    <div class="wrap">
      <div class="demo-layout reveal">
        <div class="s-panel">
          <div class="s-chart">
            <span class="label yt">Organic traffic</span>
            <span class="label xb"><span class="pct" data-target="237">237</span>% · 90d</span>
            <svg viewBox="0 0 260 150" preserveAspectRatio="none">
              <defs>
                <linearGradient id="areaGradS" x1="0" x2="0" y1="0" y2="1">
                  <stop offset="0%" stop-color="#FF6A00" stop-opacity="0.30"/>
                  <stop offset="100%" stop-color="#FF6A00" stop-opacity="0"/>
                </linearGradient>
                <linearGradient id="lineGradS" x1="0" x2="1" y1="0.5" y2="0.5">
                  <stop offset="0%"   stop-color="#FF8A3D"/>
                  <stop offset="55%"  stop-color="#FF6A00"/>
                  <stop offset="100%" stop-color="#FF4F7A"/>
                </linearGradient>
                <filter id="lineGlowS" x="-20%" y="-60%" width="140%" height="220%">
                  <feGaussianBlur stdDeviation="2.2" result="blur"/>
                  <feMerge><feMergeNode in="blur"/><feMergeNode in="SourceGraphic"/></feMerge>
                </filter>
              </defs>
              <g class="grid">
                <line x1="0" x2="260" y1="30"  y2="30"/>
                <line x1="0" x2="260" y1="70"  y2="70"/>
                <line x1="0" x2="260" y1="110" y2="110"/>
              </g>
              <path class="area" d="M5 125 L40 118 L75 108 L110 92 L145 72 L180 48 L215 30 L255 18 L255 145 L5 145 Z"/>
              <path class="line" d="M5 125 L40 118 L75 108 L110 92 L145 72 L180 48 L215 30 L255 18" filter="url(#lineGlowS)"/>
              <circle class="halo" cx="255" cy="18" r="4"/>
              <circle class="dot"  cx="255" cy="18" r="4"/>
            </svg>
            <div class="s-results">
              <div class="s-row"><span class="rank">#1</span><span class="term">dentist near me — 90210</span><span class="delta">↑14</span></div>
              <div class="s-row"><span class="rank">#2</span><span class="term">invisalign beverly hills</span><span class="delta">↑9</span></div>
              <div class="s-row"><span class="rank">#3</span><span class="term">emergency dentist la</span><span class="delta">↑22</span></div>
            </div>
          </div>
        </div>
        <div class="demo-copy">
          <span class="eyebrow seo">Real traffic, not vanity metrics</span>
          <h2>Show up first when patients search.</h2>
          <p>SEO checks your site every morning, writes the pages that rank for what your patients actually type into Google, and replies to reviews before dinner. Less keyword chasing — more patients in the chair.</p>
          <ul>
            <li>Location and treatment pages written and published for you</li>
            <li>Review replies drafted — you approve before they go out</li>
            <li>Schema markup, internal links, and Core Web Vitals kept in shape</li>
            <li>Weekly digest of exactly what changed and why</li>
            <li>No retainer, no status calls, no agency markups</li>
          </ul>
          <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ink">See a live demo <span class="arr">→</span></a>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= FEATURES ========================= -->
  <section class="features-section">
    <div class="wrap">
      <span class="eyebrow reveal">What SEO Agent does</span>
      <h2 class="display reveal">Content that<br/>actually ranks.</h2>
      <div class="feature-grid reveal">
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6"/><path d="m20 20-4.35-4.35"/><path d="M8 12l2 2 4-5"/></svg>
          </div>
          <h4>Daily Site Audit</h4>
          <p>Checks your site every morning for technical issues — broken links, missing meta tags, slow pages, and crawl errors — and fixes what it can automatically.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
          </div>
          <h4>Content Creation</h4>
          <p>Writes and publishes location pages, treatment pages, FAQ content, and blog posts — branded to your practice, targeting keywords with real search volume.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
          </div>
          <h4>Review Management</h4>
          <p>Drafts personalised replies to every Google and Yelp review in your practice voice. You approve with one click before anything goes live.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
          </div>
          <h4>Rank Tracking</h4>
          <p>Monitors your Google rankings for every target keyword — by location and service — and surfaces the biggest opportunities each week in your digest.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M10 13a5 5 0 007.54.54l3-3a5 5 0 00-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 00-7.54-.54l-3 3a5 5 0 007.07 7.07l1.71-1.71"/></svg>
          </div>
          <h4>Internal Linking</h4>
          <p>Automatically links new content to your most important service pages — so Google understands your site structure and patients find what they need.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
          </div>
          <h4>Weekly Digest</h4>
          <p>A plain-English report every Monday — what was published, what moved in rankings, what reviews came in. No dashboards to interpret, no jargon.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= WHAT WE DO WEEKLY ========================= -->
  <section class="weekly-section">
    <div class="wrap">
      <span class="eyebrow reveal">The work, spelled out</span>
      <h2 class="display reveal">What happens<br/>every week.</h2>
      <div class="weekly-grid reveal">
        <div class="weekly-card">
          <div class="num">MON</div>
          <h4>Audit &amp; Prioritise</h4>
          <p>Site crawl runs, ranking changes logged, content calendar updated with the highest-ROI opportunities for the week ahead.</p>
        </div>
        <div class="weekly-card">
          <div class="num">TUE — WED</div>
          <h4>Write &amp; Publish</h4>
          <p>Treatment pages, location pages, and blog posts written, optimised, and published directly to your CMS — no uploads needed.</p>
        </div>
        <div class="weekly-card">
          <div class="num">THU — FRI</div>
          <h4>Reviews &amp; Links</h4>
          <p>New reviews queued for your approval, internal linking updated, and any technical fixes shipped.</p>
        </div>
        <div class="weekly-card">
          <div class="num">MON (your inbox)</div>
          <h4>Digest Delivered</h4>
          <p>A short email with every action taken, every ranking change, and what's planned next. Nothing to log in to review.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= CTA ========================= -->
  <section class="product-cta">
    <div class="wrap">
      <span class="eyebrow">Ready when you are</span>
      <h2 class="display">Rank higher.<br/>Grow faster.</h2>
      <div class="cta-btns">
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ink">Book a demo <span class="arr">→</span></a>
        <a href="/pricing.php" class="btn btn-ghost">View pricing</a>
      </div>
    </div>
  </section>

<?php include '_inc/footer.php'; ?>
