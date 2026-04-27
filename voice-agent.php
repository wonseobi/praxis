<?php
$page_title = 'Voice Agent';
$page_desc  = 'Praxis AI Voice Agent answers every call, books appointments, and handles patient questions 24/7 — HIPAA-compliant and trained on real dental conversations.';
$page_styles = <<<'CSS'

    /* ===== Voice Agent page ===== */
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
        radial-gradient(ellipse 60% 70% at 80% 40%, rgba(43,91,255,0.22), transparent 65%),
        radial-gradient(ellipse 40% 50% at 10% 80%, rgba(43,91,255,0.10), transparent 70%);
      pointer-events: none;
    }
    .product-hero .wrap { position: relative; z-index: 1; }
    .product-hero .eyebrow { color: var(--voice); }
    .product-hero .eyebrow::before { background: var(--voice); opacity: 0.8; }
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
    .product-hero .hero-ctas {
      margin-top: 36px;
      display: flex; gap: 10px; flex-wrap: wrap;
    }
    .hero-stat-row {
      display: flex;
      gap: 48px;
      margin-top: 64px;
      padding-top: 40px;
      border-top: 1px solid rgba(249,247,245,0.10);
    }
    .hero-stat .n {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: 42px;
      letter-spacing: -0.04em;
      color: var(--cream-on-ink);
    }
    .hero-stat .l {
      font-size: 13px;
      color: rgba(249,247,245,0.45);
      margin-top: 4px;
      max-width: 160px;
      line-height: 1.4;
    }

    /* Demo visual */
    .demo-section {
      padding: 100px 0;
      background: var(--canvas-2);
    }
    .demo-layout {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 72px;
      align-items: center;
    }
    .demo-copy .eyebrow { margin-bottom: 20px; }
    .demo-copy h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 700;
      font-size: clamp(32px, 4vw, 48px);
      letter-spacing: -0.03em;
      line-height: 1.05;
      margin: 0 0 20px;
    }
    .demo-copy p {
      font-size: 16px;
      color: var(--ink-muted);
      line-height: 1.65;
      margin-bottom: 16px;
    }
    .demo-copy ul {
      list-style: none;
      padding: 0; margin: 0 0 32px;
    }
    .demo-copy ul li {
      padding: 10px 0;
      border-bottom: 1px solid var(--line);
      font-size: 15px;
      color: var(--ink-muted);
      display: flex;
      align-items: flex-start;
      gap: 10px;
    }
    .demo-copy ul li::before {
      content: "→";
      color: var(--voice);
      font-weight: 600;
      flex-shrink: 0;
      margin-top: 1px;
    }
    /* Live call panel */
    .v-panel {
      background: var(--ink);
      border-radius: 14px;
      overflow: hidden;
      border: 1px solid rgba(249,247,245,0.08);
      box-shadow: 0 24px 64px -16px rgba(18,18,18,0.5), 0 0 0 1px rgba(43,91,255,0.15);
    }
    .v-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 12px 18px;
      background: rgba(255,255,255,0.04);
      border-bottom: 1px solid rgba(255,255,255,0.06);
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.18em;
      color: rgba(249,247,245,0.45);
    }
    .live-pill {
      background: var(--voice);
      color: #fff;
      font-size: 10px;
      font-weight: 600;
      padding: 3px 8px;
      border-radius: 999px;
      letter-spacing: 0.1em;
    }
    .v-wave {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 4px;
      padding: 24px 18px;
      border-bottom: 1px solid rgba(255,255,255,0.06);
    }
    .v-wave i {
      display: block;
      width: 3px;
      border-radius: 2px;
      background: var(--voice);
      opacity: 0.8;
      animation: vBar 1.2s ease-in-out infinite;
    }
    .v-wave i:nth-child(1)  { height:10px; animation-delay:0s; }
    .v-wave i:nth-child(2)  { height:20px; animation-delay:.08s; }
    .v-wave i:nth-child(3)  { height:30px; animation-delay:.16s; }
    .v-wave i:nth-child(4)  { height:22px; animation-delay:.24s; }
    .v-wave i:nth-child(5)  { height:36px; animation-delay:.32s; }
    .v-wave i:nth-child(6)  { height:28px; animation-delay:.40s; }
    .v-wave i:nth-child(7)  { height:40px; animation-delay:.48s; }
    .v-wave i:nth-child(8)  { height:24px; animation-delay:.56s; }
    .v-wave i:nth-child(9)  { height:18px; animation-delay:.64s; }
    .v-wave i:nth-child(10) { height:32px; animation-delay:.72s; }
    .v-wave i:nth-child(11) { height:14px; animation-delay:.80s; }
    .v-wave i:nth-child(12) { height:26px; animation-delay:.88s; }
    .v-wave i:nth-child(13) { height:38px; animation-delay:.96s; }
    .v-wave i:nth-child(14) { height:20px; animation-delay:1.04s; }
    .v-wave i:nth-child(15) { height:30px; animation-delay:1.12s; }
    .v-wave i:nth-child(16) { height:12px; animation-delay:1.20s; }
    .v-wave i:nth-child(17) { height:24px; animation-delay:1.28s; }
    .v-wave i:nth-child(18) { height:34px; animation-delay:1.36s; }
    .v-wave i:nth-child(19) { height:16px; animation-delay:1.44s; }
    .v-wave i:nth-child(20) { height:28px; animation-delay:1.52s; }
    @keyframes vBar {
      0%,100% { transform: scaleY(0.4); opacity: 0.4; }
      50%      { transform: scaleY(1);   opacity: 1; }
    }
    .v-transcript {
      padding: 20px 18px;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }
    .v-line {
      display: flex;
      gap: 12px;
      font-size: 13.5px;
      color: rgba(249,247,245,0.70);
      line-height: 1.5;
    }
    .v-line.ai { color: rgba(249,247,245,0.92); }
    .v-line .who {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.1em;
      color: rgba(249,247,245,0.35);
      flex-shrink: 0;
      padding-top: 2px;
      min-width: 40px;
    }
    .v-line.ai .who { color: var(--voice); }

    /* Feature grid */
    .features-section { padding: 100px 0; }
    .features-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 20px 0 56px;
    }
    .feature-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 1px;
      background: var(--line);
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
    }
    .feature-card {
      background: var(--canvas);
      padding: 32px 28px;
      transition: background .2s;
    }
    .feature-card:hover { background: var(--canvas-2); }
    .feature-card .icon {
      width: 44px; height: 44px;
      border-radius: 10px;
      background: var(--voice-soft);
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 20px;
      color: var(--voice);
    }
    .feature-card h4 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 700;
      font-size: 17px;
      letter-spacing: -0.02em;
      margin: 0 0 10px;
    }
    .feature-card p {
      font-size: 14px;
      color: var(--ink-muted);
      line-height: 1.6;
      margin: 0;
    }

    /* Integrations strip */
    .integrations-strip {
      padding: 64px 0;
      background: var(--ink);
    }
    .integrations-strip .eyebrow { color: rgba(249,247,245,0.45); }
    .integrations-strip .eyebrow::before { background: rgba(249,247,245,0.45); opacity: 1; }
    .integrations-strip h3 {
      margin: 16px 0 36px;
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 700;
      font-size: 28px;
      letter-spacing: -0.025em;
      color: var(--cream-on-ink);
    }
    .pms-chips {
      display: flex; flex-wrap: wrap; gap: 10px;
    }
    .pms-chip {
      padding: 8px 16px;
      border-radius: 999px;
      border: 1px solid rgba(249,247,245,0.14);
      font-size: 13.5px;
      color: rgba(249,247,245,0.75);
      background: rgba(249,247,245,0.04);
    }

    /* HIPAA badge */
    .hipaa-row {
      display: flex;
      align-items: center;
      gap: 16px;
      margin-top: 40px;
      padding: 20px 24px;
      border: 1px solid rgba(249,247,245,0.10);
      border-radius: 10px;
      background: rgba(249,247,245,0.04);
    }
    .hipaa-row .badge {
      flex-shrink: 0;
      width: 44px; height: 44px;
      border-radius: 8px;
      background: rgba(34,197,94,0.14);
      display: flex; align-items: center; justify-content: center;
      color: #4ade80;
    }
    .hipaa-row p {
      font-size: 13.5px;
      color: rgba(249,247,245,0.55);
      line-height: 1.5;
      margin: 0;
    }
    .hipaa-row a { color: rgba(43,91,255,0.9); text-decoration: underline; text-underline-offset: 2px; }

    /* CTA */
    .product-cta {
      padding: 100px 0;
      background: var(--canvas-2);
      text-align: center;
    }
    .product-cta h2 {
      font-size: clamp(36px, 5vw, 64px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      margin: 16px 0 32px;
    }
    .product-cta .cta-btns { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }

    /* Responsive */
    @media (max-width: 960px) {
      .demo-layout { grid-template-columns: 1fr; }
      .feature-grid { grid-template-columns: 1fr 1fr; }
      .hero-stat-row { gap: 32px; flex-wrap: wrap; }
    }
    @media (max-width: 480px) {
      .product-hero { padding: 130px 0 72px; }
      .feature-grid { grid-template-columns: 1fr; }
      .hero-stat-row { gap: 24px; }
    }
CSS;
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= HERO ========================= -->
  <section class="product-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Voice Agent</span>
      <h1 class="display reveal">Every call.<br/>Every hour.</h1>
      <p class="hero-sub reveal">A 24/7 AI phone agent trained on real dental conversations — books appointments, answers insurance questions, and hands off to your team only when it matters.</p>
      <div class="hero-ctas reveal">
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-cream">Book a demo <span class="arr">→</span></a>
        <a href="#how-it-works" class="btn btn-ghost-on-ink" style="border-color:rgba(249,247,245,0.22);color:var(--cream-on-ink);">See how it works</a>
      </div>
      <div class="hero-stat-row reveal">
        <div class="hero-stat"><div class="n">100%</div><div class="l">Calls answered, any hour</div></div>
        <div class="hero-stat"><div class="n">72%</div><div class="l">After-hours bookings with no human needed</div></div>
        <div class="hero-stat"><div class="n">&lt;2s</div><div class="l">Average answer time</div></div>
        <div class="hero-stat"><div class="n">14.2×</div><div class="l">Average first-year ROI</div></div>
      </div>
    </div>
  </section>

  <!-- ========================= DEMO ========================= -->
  <section class="demo-section" id="how-it-works">
    <div class="wrap">
      <div class="demo-layout reveal">
        <div class="demo-copy">
          <span class="eyebrow voice">Your front desk, after hours</span>
          <h2>Sounds like your practice. Works like a full team.</h2>
          <p>Voice is trained on your schedule, your insurance network, and your brand voice. It picks up in seconds, confirms bookings with your PMS in real time, and texts patients their confirmation automatically.</p>
          <ul>
            <li>Voice models trained on real dental calls, not sales scripts</li>
            <li>Two-way sync with your PMS — no double entry</li>
            <li>Live transcripts and smart escalation to your team</li>
            <li>Custom call flows per provider, location, and service</li>
            <li>After-hours intake, rescheduling, and insurance verification</li>
          </ul>
          <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ink">See a live demo <span class="arr">→</span></a>
        </div>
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
            <div class="v-line"><span class="who">Caller</span><span>Do you take Delta Dental?</span></div>
            <div class="v-line ai"><span class="who">Praxis</span><span>Yes, we're in-network with Delta Dental PPO. I've noted that on your file.</span></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= FEATURES ========================= -->
  <section class="features-section">
    <div class="wrap">
      <span class="eyebrow reveal">What Voice does</span>
      <h2 class="display reveal">Built for dental.<br/>Not retrofitted.</h2>
      <div class="feature-grid reveal">
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.67A2 2 0 012 .84h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 8.91a16 16 0 006 6l1.23-1.23a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7a2 2 0 011.72 2z"/></svg>
          </div>
          <h4>Inbound &amp; Outbound</h4>
          <p>Handles incoming calls 24/7 and places outbound recall and reactivation calls on your behalf — without anyone touching a phone.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
          </div>
          <h4>Real-Time Scheduling</h4>
          <p>Checks live availability in your PMS and books the appointment in real time — no callback needed, no manual entry for your front desk.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2z"/></svg>
          </div>
          <h4>SMS Confirmations</h4>
          <p>Sends instant confirmation texts after booking and automated reminders 48 hours and 2 hours before every appointment.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
          </div>
          <h4>After-Hours Coverage</h4>
          <p>Never lose a patient to voicemail again. Voice handles evenings, weekends, and holidays with the same quality as business hours.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
          </div>
          <h4>Full Call Transcripts</h4>
          <p>Every call is transcribed, summarised, and stored. Your team can review any call in seconds from the dashboard — searchable by patient name.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
          </div>
          <h4>Smart Escalation</h4>
          <p>Knows when to transfer to a human. Urgent calls, complex billing questions, and specific patient requests are escalated immediately — with full context handed to your team.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= INTEGRATIONS ========================= -->
  <section class="integrations-strip">
    <div class="wrap">
      <span class="eyebrow reveal">PMS integrations</span>
      <h3 class="reveal">Plugs into the system you already run.</h3>
      <div class="pms-chips reveal">
        <span class="pms-chip">Dentrix</span>
        <span class="pms-chip">Open Dental</span>
        <span class="pms-chip">Eaglesoft</span>
        <span class="pms-chip">Curve Dental</span>
        <span class="pms-chip">Denticon</span>
        <span class="pms-chip">Carestream</span>
        <span class="pms-chip">Dolphin</span>
        <span class="pms-chip">Practice-Web</span>
      </div>
      <div class="hipaa-row reveal">
        <div class="badge">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <p>All call data is encrypted at rest (AES-256) and in transit (TLS 1.2+). We sign a BAA with every customer by default. <a href="/hipaa.php">Read our HIPAA compliance overview →</a></p>
      </div>
    </div>
  </section>

  <!-- ========================= CTA ========================= -->
  <section class="product-cta">
    <div class="wrap">
      <span class="eyebrow">Ready when you are</span>
      <h2 class="display">Stop losing calls.<br/>Start keeping patients.</h2>
      <div class="cta-btns">
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ink">Book a demo <span class="arr">→</span></a>
        <a href="/pricing.php" class="btn btn-ghost">View pricing</a>
      </div>
    </div>
  </section>

<?php include '_inc/footer.php'; ?>
