<?php
$page_title = 'Careers';
$page_desc  = 'Join Praxis AI and help build the growth infrastructure layer for dental practices. View open roles in AI, engineering, and growth.';
$page_styles = <<<'CSS'

    /* ===== Careers page ===== */
    .careers-hero {
      padding: 160px 0 100px;
      background: var(--ink);
      position: relative;
      overflow: hidden;
    }
    .careers-hero::after {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 50% 65% at 85% 40%, rgba(228,255,59,0.10), transparent 65%),
        radial-gradient(ellipse 40% 50% at 10% 75%, rgba(43,91,255,0.10), transparent 70%);
      pointer-events: none;
    }
    .careers-hero .wrap { position: relative; z-index: 1; }
    .careers-hero .eyebrow { color: rgba(249,247,245,0.50); }
    .careers-hero .eyebrow::before { background: rgba(249,247,245,0.50); opacity: 1; }
    .careers-hero h1 { margin: 20px 0 0; font-size: clamp(52px, 8vw, 108px); color: var(--cream-on-ink); }
    .careers-hero .lede {
      max-width: 600px;
      margin: 32px 0 0;
      font-size: 20px;
      line-height: 1.45;
      color: rgba(249,247,245,0.60);
    }

    /* Why join */
    .why-section { padding: 100px 0; }
    .why-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 52px;
    }
    .perks-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1px;
      background: var(--line);
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
    }
    .perk-card { background: var(--canvas); padding: 32px 28px; }
    .perk-card .icon {
      width: 44px; height: 44px;
      border-radius: 10px;
      background: var(--canvas-2);
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 18px;
      color: var(--ink);
    }
    .perk-card h4 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 17px; letter-spacing: -0.02em; margin: 0 0 10px; }
    .perk-card p { font-size: 14px; color: var(--ink-muted); line-height: 1.6; margin: 0; }

    /* Open roles */
    .roles-section { padding: 80px 0 100px; background: var(--canvas-2); }
    .roles-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 52px;
    }
    .roles-list { display: flex; flex-direction: column; gap: 12px; max-width: 860px; }
    .role-card {
      display: flex;
      align-items: center;
      gap: 20px;
      padding: 24px 28px;
      border: 1px solid var(--line);
      border-radius: 10px;
      background: var(--canvas);
      text-decoration: none;
      transition: border-color .2s, transform .2s, box-shadow .2s;
    }
    .role-card:hover {
      border-color: var(--line-strong);
      transform: translateY(-1px);
      box-shadow: 0 6px 20px -6px rgba(18,18,18,0.08);
    }
    .role-dept {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--ink-faint);
      min-width: 100px;
      flex-shrink: 0;
    }
    .role-info { flex: 1; }
    .role-info h4 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 17px; letter-spacing: -0.02em; margin: 0 0 4px; color: var(--ink); }
    .role-info .meta { font-size: 13px; color: var(--ink-muted); }
    .role-arr { color: var(--ink-faint); transition: transform .2s, color .2s; }
    .role-card:hover .role-arr { transform: translateX(4px); color: var(--ink); }

    .no-roles {
      padding: 60px 0;
      text-align: center;
    }
    .no-roles p { font-size: 17px; color: var(--ink-muted); line-height: 1.6; margin-bottom: 24px; }

    /* Values strip */
    .culture-section { padding: 80px 0 100px; background: var(--ink); }
    .culture-section .eyebrow { color: rgba(249,247,245,0.45); }
    .culture-section .eyebrow::before { background: rgba(249,247,245,0.45); opacity: 1; }
    .culture-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      color: var(--cream-on-ink);
      margin: 16px 0 16px;
    }
    .culture-section .sub { max-width: 560px; font-size: 17px; color: rgba(249,247,245,0.50); line-height: 1.6; margin-bottom: 48px; }
    .culture-list { display: flex; flex-direction: column; gap: 0; max-width: 680px; }
    .culture-item {
      display: flex;
      gap: 24px;
      padding: 24px 0;
      border-bottom: 1px solid rgba(249,247,245,0.08);
      align-items: flex-start;
    }
    .culture-item .ci-num {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      letter-spacing: 0.18em;
      color: rgba(249,247,245,0.30);
      flex-shrink: 0;
      padding-top: 3px;
    }
    .culture-item h4 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 17px; letter-spacing: -0.02em; color: var(--cream-on-ink); margin: 0 0 6px; }
    .culture-item p { font-size: 14px; color: rgba(249,247,245,0.50); line-height: 1.6; margin: 0; }

    /* CTA */
    .careers-cta { padding: 100px 0; text-align: center; }
    .careers-cta h2 { font-size: clamp(36px, 5vw, 64px); letter-spacing: -0.03em; line-height: 0.95; margin: 16px 0 14px; }
    .careers-cta p { font-size: 17px; color: var(--ink-muted); margin-bottom: 32px; }
    .careers-cta .cta-btns { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }

    @media (max-width: 960px) {
      .perks-grid { grid-template-columns: 1fr 1fr; }
      .role-card { flex-wrap: wrap; gap: 12px; }
    }
    @media (max-width: 480px) {
      .careers-hero { padding: 130px 0 72px; }
      .perks-grid { grid-template-columns: 1fr; }
      .role-dept { min-width: auto; }
    }
CSS;
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= HERO ========================= -->
  <section class="careers-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Careers</span>
      <h1 class="display reveal">Build the<br/>future of<br/>dental AI.</h1>
      <p class="lede reveal">We're a small team doing ambitious work. If you want to build AI that genuinely changes how practices grow — not another SaaS dashboard — this is the place.</p>
    </div>
  </section>

  <!-- ========================= WHY JOIN ========================= -->
  <section class="why-section">
    <div class="wrap">
      <span class="eyebrow reveal">Why Praxis</span>
      <h2 class="display reveal">What you get<br/>working here.</h2>
      <div class="perks-grid reveal">
        <div class="perk-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/></svg>
          </div>
          <h4>Real ownership</h4>
          <p>Competitive equity for every full-time hire. We're building something substantial and we want the people building it to share in the outcome.</p>
        </div>
        <div class="perk-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          </div>
          <h4>Async by default</h4>
          <p>We work remotely with no mandatory meeting hours. Write clearly, ship consistently, and get your work done on your schedule.</p>
        </div>
        <div class="perk-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
          <h4>Full health coverage</h4>
          <p>Medical, dental, and vision for you and dependents. Yes, dental — we work with dentists, so that one felt important.</p>
        </div>
        <div class="perk-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
          </div>
          <h4>Home office stipend</h4>
          <p>$1,500 to set up a workspace that lets you do your best work. Laptop, monitor, chair — your choice.</p>
        </div>
        <div class="perk-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 19.5A2.5 2.5 0 016.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 014 19.5v-15A2.5 2.5 0 016.5 2z"/></svg>
          </div>
          <h4>Learning budget</h4>
          <p>$1,000/year for courses, conferences, and books. We expect you to keep growing — and we'll invest in that alongside you.</p>
        </div>
        <div class="perk-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M3 9l9-7 9 7v11a2 2 0 01-2 2H5a2 2 0 01-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
          </div>
          <h4>Unlimited PTO</h4>
          <p>We track output, not hours. Take the time you need. We do ask that everyone takes at least 15 days a year.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= OPEN ROLES ========================= -->
  <section class="roles-section">
    <div class="wrap">
      <span class="eyebrow reveal">Open roles</span>
      <h2 class="display reveal">Where we're<br/>hiring.</h2>

      <div class="roles-list reveal">
        <a href="mailto:careers@itspraxis.ai?subject=Application — AI Engineer" class="role-card">
          <span class="role-dept">Engineering</span>
          <div class="role-info">
            <h4>AI Engineer</h4>
            <div class="meta">Remote · Full-time</div>
          </div>
          <span class="role-arr">→</span>
        </a>
        <a href="mailto:careers@itspraxis.ai?subject=Application — Full-Stack Engineer" class="role-card">
          <span class="role-dept">Engineering</span>
          <div class="role-info">
            <h4>Full-Stack Engineer</h4>
            <div class="meta">Remote · Full-time</div>
          </div>
          <span class="role-arr">→</span>
        </a>
        <a href="mailto:careers@itspraxis.ai?subject=Application — Dental Success Manager" class="role-card">
          <span class="role-dept">Customer</span>
          <div class="role-info">
            <h4>Dental Success Manager</h4>
            <div class="meta">Remote · Full-time</div>
          </div>
          <span class="role-arr">→</span>
        </a>
        <a href="mailto:careers@itspraxis.ai?subject=Application — Growth Marketer" class="role-card">
          <span class="role-dept">Growth</span>
          <div class="role-info">
            <h4>Growth Marketer</h4>
            <div class="meta">Remote · Full-time</div>
          </div>
          <span class="role-arr">→</span>
        </a>
      </div>

      <div style="margin-top:32px;">
        <p style="font-size:14px;color:var(--ink-muted);">Don't see your role? Send us a note anyway — <a href="mailto:careers@itspraxis.ai" style="color:var(--voice);text-decoration:underline;text-underline-offset:3px;">careers@itspraxis.ai</a></p>
      </div>
    </div>
  </section>

  <!-- ========================= CULTURE ========================= -->
  <section class="culture-section">
    <div class="wrap">
      <span class="eyebrow reveal">How we work</span>
      <h2 class="display reveal">The way we<br/>operate.</h2>
      <p class="sub reveal">A few things that define the culture at Praxis AI — written plainly, not as aspirational poster copy.</p>
      <div class="culture-list reveal">
        <div class="culture-item">
          <span class="ci-num">01</span>
          <div>
            <h4>We write, not talk</h4>
            <p>Decisions get documented. Context lives in Notion, not Slack DMs. If it's not written down, it didn't happen.</p>
          </div>
        </div>
        <div class="culture-item">
          <span class="ci-num">02</span>
          <div>
            <h4>We ship, then iterate</h4>
            <p>A working thing in production beats a perfect thing in staging. We move fast, learn from real usage, and fix what needs fixing.</p>
          </div>
        </div>
        <div class="culture-item">
          <span class="ci-num">03</span>
          <div>
            <h4>We own our mistakes</h4>
            <p>When something breaks, we fix it and do a post-mortem — no blame, no politics. The goal is not to make the same mistake twice.</p>
          </div>
        </div>
        <div class="culture-item">
          <span class="ci-num">04</span>
          <div>
            <h4>We question everything (once)</h4>
            <p>Decisions are open for debate before they're made. After the call, we commit and move. Revisiting settled decisions wastes everyone's time.</p>
          </div>
        </div>
        <div class="culture-item">
          <span class="ci-num">05</span>
          <div>
            <h4>The customer is always in the room</h4>
            <p>When we make product decisions, we ask: what does this mean for a busy dental practice trying to grow? That question cuts through most arguments.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= CTA ========================= -->
  <section class="careers-cta">
    <div class="wrap">
      <span class="eyebrow">Apply</span>
      <h2 class="display">Interested?<br/>Let's talk.</h2>
      <p>Send your resume and a note about why Praxis to <a href="mailto:careers@itspraxis.ai" style="color:var(--voice);text-decoration:underline;text-underline-offset:3px;">careers@itspraxis.ai</a>. We read every one.</p>
      <div class="cta-btns">
        <a href="mailto:careers@itspraxis.ai" class="btn btn-ink">Email us <span class="arr">→</span></a>
        <a href="/about" class="btn btn-ghost">About Praxis</a>
      </div>
    </div>
  </section>

<?php include '_inc/footer.php'; ?>
