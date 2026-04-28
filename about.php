<?php
$page_title = 'About';
$page_desc  = 'Praxis AI is building the growth infrastructure layer for dental practices — starting with Voice, SEO, and Smile Simulation.';
$page_styles = <<<'CSS'

    /* ===== About page ===== */
    .about-hero {
      padding: 160px 0 100px;
      background: var(--ink);
      position: relative;
      overflow: hidden;
    }
    .about-hero::after {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 55% 65% at 80% 40%, rgba(43,91,255,0.14), transparent 65%),
        radial-gradient(ellipse 40% 50% at 10% 80%, rgba(255,79,122,0.10), transparent 70%);
      pointer-events: none;
    }
    .about-hero .wrap { position: relative; z-index: 1; }
    .about-hero .eyebrow { color: rgba(249,247,245,0.50); }
    .about-hero .eyebrow::before { background: rgba(249,247,245,0.50); opacity: 1; }
    .about-hero h1 { margin: 20px 0 0; font-size: clamp(52px, 8vw, 108px); color: var(--cream-on-ink); }
    .about-hero .lede {
      max-width: 680px;
      margin: 32px 0 0;
      font-size: 21px;
      line-height: 1.45;
      color: rgba(249,247,245,0.60);
      font-weight: 400;
    }

    /* Mission */
    .mission-section { padding: 100px 0; }
    .mission-layout {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      align-items: start;
    }
    .mission-layout h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 0;
    }
    .mission-body p {
      font-size: 17px;
      color: var(--ink-muted);
      line-height: 1.70;
      margin-bottom: 20px;
    }
    .mission-body p:last-child { margin-bottom: 0; }

    /* Values */
    .values-section { padding: 80px 0 100px; background: var(--canvas-2); }
    .values-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 52px;
    }
    .values-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1px;
      background: var(--line);
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
    }
    .value-card { background: var(--canvas-2); padding: 36px 32px; }
    .value-card .num {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      letter-spacing: 0.2em;
      color: var(--ink-faint);
      margin-bottom: 20px;
    }
    .value-card h4 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 700;
      font-size: 20px;
      letter-spacing: -0.02em;
      margin: 0 0 12px;
    }
    .value-card p { font-size: 14.5px; color: var(--ink-muted); line-height: 1.6; margin: 0; }

    /* Numbers */
    .numbers-section { padding: 80px 0 100px; background: var(--ink); }
    .numbers-section .eyebrow { color: rgba(249,247,245,0.45); }
    .numbers-section .eyebrow::before { background: rgba(249,247,245,0.45); opacity: 1; }
    .numbers-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      color: var(--cream-on-ink);
      margin: 16px 0 52px;
    }
    .numbers-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 40px;
    }
    .num-stat .n {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: 48px;
      letter-spacing: -0.04em;
      color: var(--cream-on-ink);
      line-height: 1;
    }
    .num-stat .l {
      font-size: 13.5px;
      color: rgba(249,247,245,0.45);
      margin-top: 8px;
      line-height: 1.4;
    }

    /* Team */
    .team-section { padding: 100px 0; }
    .team-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 52px;
    }
    .team-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
    }
    .team-card {
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
      background: var(--canvas);
      transition: border-color .2s, transform .2s;
    }
    .team-card:hover { border-color: var(--line-strong); transform: translateY(-2px); }
    .team-avatar {
      height: 200px;
      background: var(--canvas-3);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: 40px;
      letter-spacing: -0.04em;
      color: var(--ink-faint);
    }
    .team-info { padding: 20px; }
    .team-info h4 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 17px; letter-spacing: -0.02em; margin: 0 0 4px; }
    .team-info .role { font-size: 13px; color: var(--ink-muted); }

    /* Location */
    .location-section { padding: 80px 0 100px; background: var(--canvas-2); }
    .location-inner {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 72px;
      align-items: center;
    }
    .location-inner h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 52px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 20px;
    }
    .location-inner p { font-size: 16px; color: var(--ink-muted); line-height: 1.65; margin-bottom: 16px; }
    .location-inner a { color: var(--voice); text-decoration: underline; text-underline-offset: 3px; }
    .map-placeholder {
      background: var(--canvas-3);
      border-radius: 12px;
      border: 1px solid var(--line);
      height: 300px;
      display: flex;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 12px;
      color: var(--ink-faint);
    }
    .map-placeholder svg { opacity: 0.4; }
    .map-placeholder span { font-family: 'JetBrains Mono', monospace; font-size: 11px; letter-spacing: 0.18em; text-transform: uppercase; }

    /* CTA */
    .about-cta { padding: 100px 0; text-align: center; }
    .about-cta h2 { font-size: clamp(36px, 5vw, 64px); letter-spacing: -0.03em; line-height: 0.95; margin: 16px 0 32px; }
    .about-cta .cta-btns { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }

    @media (max-width: 960px) {
      .mission-layout { grid-template-columns: 1fr; gap: 40px; }
      .values-grid { grid-template-columns: 1fr 1fr; }
      .numbers-grid { grid-template-columns: repeat(2, 1fr); gap: 32px; }
      .team-grid { grid-template-columns: repeat(2, 1fr); }
      .location-inner { grid-template-columns: 1fr; }
    }
    @media (max-width: 480px) {
      .about-hero { padding: 130px 0 72px; }
      .values-grid { grid-template-columns: 1fr; }
      .team-grid { grid-template-columns: repeat(2, 1fr); }
    }
CSS;
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= HERO ========================= -->
  <section class="about-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Company</span>
      <h1 class="display reveal">Built for<br/>dental.<br/>Full stop.</h1>
      <p class="lede reveal">We're not a generic AI company that landed on dentistry. We started here — because the industry is underserved, and the opportunity to genuinely help practices grow is enormous.</p>
    </div>
  </section>

  <!-- ========================= MISSION ========================= -->
  <section class="mission-section">
    <div class="wrap">
      <div class="mission-layout reveal">
        <div>
          <span class="eyebrow">Our mission</span>
          <h2 class="display">Growth infrastructure<br/>for every practice.</h2>
        </div>
        <div class="mission-body">
          <p>Dental practices are small businesses running complex operations — managing patients, staff, insurance, marketing, and compliance all at once. Most of the tools built for them were designed for enterprises, then shoehorned in.</p>
          <p>Praxis AI is different. We built three AI agents from scratch for the dental industry: a Voice Agent that handles calls the way a great front desk team would, an SEO Agent that does the content and search work a top agency would charge tens of thousands for, and a Smile Simulator that closes cases that would otherwise walk out the door.</p>
          <p>The mission is simple: give every dental practice — not just the ones that can afford a full marketing department — access to AI that actually moves the needle.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= VALUES ========================= -->
  <section class="values-section">
    <div class="wrap">
      <span class="eyebrow reveal">How we operate</span>
      <h2 class="display reveal">What we<br/>believe in.</h2>
      <div class="values-grid reveal">
        <div class="value-card">
          <div class="num">01</div>
          <h4>Dental-first, always</h4>
          <p>Every feature we build is designed for a dental practice. We don't port generic solutions — we start from the workflows, terminology, and patients that define this industry.</p>
        </div>
        <div class="value-card">
          <div class="num">02</div>
          <h4>Results over noise</h4>
          <p>We care about booked appointments, not dashboard vanity metrics. If our agents aren't moving real numbers for your practice, we haven't done our job.</p>
        </div>
        <div class="value-card">
          <div class="num">03</div>
          <h4>Quiet reliability</h4>
          <p>The best infrastructure is the kind you forget is running. Our agents should feel like a seamless extension of your team — not a new tool to manage.</p>
        </div>
        <div class="value-card">
          <div class="num">04</div>
          <h4>Compliance by default</h4>
          <p>HIPAA isn't a checkbox for us. Every feature is designed with patient privacy and regulatory compliance as a starting constraint, not an afterthought.</p>
        </div>
        <div class="value-card">
          <div class="num">05</div>
          <h4>Earn the relationship</h4>
          <p>Month-to-month pricing, 30-day cancellation. We believe our results should keep customers, not contracts. Every renewal is a vote of confidence we have to earn.</p>
        </div>
        <div class="value-card">
          <div class="num">06</div>
          <h4>Move fast, ship carefully</h4>
          <p>We iterate quickly — but in a world where patient data is involved, we test thoroughly before anything ships to a live practice. Speed and care aren't opposites.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= NUMBERS ========================= -->
  <section class="numbers-section">
    <div class="wrap">
      <span class="eyebrow reveal">By the numbers</span>
      <h2 class="display reveal">Praxis by<br/>the numbers.</h2>
      <div class="numbers-grid reveal">
        <div class="num-stat">
          <div class="n">14.2×</div>
          <div class="l">Average first-year ROI across all customers</div>
        </div>
        <div class="num-stat">
          <div class="n">72%</div>
          <div class="l">After-hours calls booked without a human</div>
        </div>
        <div class="num-stat">
          <div class="n">+237%</div>
          <div class="l">Average organic traffic lift in 90 days</div>
        </div>
        <div class="num-stat">
          <div class="n">2.4×</div>
          <div class="l">Case acceptance with Smile Simulator</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= TEAM ========================= -->
  <section class="team-section">
    <div class="wrap">
      <span class="eyebrow reveal">The team</span>
      <h2 class="display reveal">The people<br/>behind Praxis.</h2>
      <div class="team-grid reveal">
        <div class="team-card">
          <div class="team-avatar">CEO</div>
          <div class="team-info">
            <h4>Founder &amp; CEO</h4>
            <div class="role">Coming soon</div>
          </div>
        </div>
        <div class="team-card">
          <div class="team-avatar">AI</div>
          <div class="team-info">
            <h4>Head of AI</h4>
            <div class="role">Coming soon</div>
          </div>
        </div>
        <div class="team-card">
          <div class="team-avatar">EG</div>
          <div class="team-info">
            <h4>Engineering</h4>
            <div class="role">Coming soon</div>
          </div>
        </div>
        <div class="team-card">
          <div class="team-avatar">GX</div>
          <div class="team-info">
            <h4>Growth</h4>
            <div class="role">Coming soon</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= LOCATION ========================= -->
  <section class="location-section">
    <div class="wrap">
      <div class="location-inner reveal">
        <div>
          <span class="eyebrow">Where we are</span>
          <h2 class="display">Miami,<br/>Florida.</h2>
          <p>Praxis AI is headquartered in Miami, FL — in the heart of one of the fastest-growing dental markets in the US.</p>
          <p>We work with practices across the country, and our team operates remotely with roots in Miami. Want to connect? <a href="mailto:hello@itspraxis.ai">hello@itspraxis.ai</a></p>
        </div>
        <div class="map-placeholder">
          <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
          <span>Miami, FL</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= CTA ========================= -->
  <section class="about-cta">
    <div class="wrap">
      <span class="eyebrow">Work with us</span>
      <h2 class="display">Ready to see<br/>Praxis in action?</h2>
      <div class="cta-btns">
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ink">Book a demo <span class="arr">→</span></a>
        <a href="/careers" class="btn btn-ghost">View open roles</a>
      </div>
    </div>
  </section>

<?php include '_inc/footer.php'; ?>
