<?php
$page_title = 'Security';
$page_desc  = 'Praxis AI is built on HIPAA-compliant infrastructure with SOC 2 Type II, AES-256 encryption, and a BAA included with every plan.';
$page_styles = <<<'CSS'

    /* ===== Security page ===== */
    .sec-hero {
      padding: 160px 0 100px;
      background: var(--ink);
      position: relative;
      overflow: hidden;
    }
    .sec-hero::after {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 50% 55% at 78% 30%, rgba(43,91,255,0.14), transparent 65%),
        radial-gradient(ellipse 40% 45% at 18% 78%, rgba(228,255,59,0.07), transparent 70%);
      pointer-events: none;
    }
    .sec-hero .wrap { position: relative; z-index: 1; }
    .sec-hero .eyebrow { color: rgba(249,247,245,0.50); }
    .sec-hero .eyebrow::before { background: rgba(249,247,245,0.50); opacity: 1; }
    .sec-hero h1 { margin: 20px 0 0; font-size: clamp(52px, 8vw, 108px); color: var(--cream-on-ink); }
    .sec-hero .lede {
      max-width: 560px;
      margin: 32px 0 0;
      font-size: 20px;
      line-height: 1.45;
      color: rgba(249,247,245,0.60);
    }

    /* Trust bar */
    .trust-bar {
      background: var(--canvas-2);
      border-bottom: 1px solid var(--line);
      padding: 40px 0;
    }
    .trust-bar-grid {
      display: flex;
      gap: 0;
      flex-wrap: wrap;
    }
    .trust-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 16px 40px;
      border-right: 1px solid var(--line);
      flex: 1;
      min-width: 200px;
    }
    .trust-item:last-child { border-right: none; }
    .trust-icon {
      width: 40px;
      height: 40px;
      border-radius: 8px;
      background: var(--voice);
      display: flex;
      align-items: center;
      justify-content: center;
      flex-shrink: 0;
    }
    .trust-icon svg { width: 20px; height: 20px; }
    .trust-label {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 700;
      font-size: 15px;
      letter-spacing: -0.02em;
    }
    .trust-sub { font-size: 12px; color: var(--ink-faint); margin-top: 2px; }

    /* Pillars */
    .pillars-section { padding: 100px 0; }
    .pillars-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 56px;
    }
    .pillars-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }
    .pillar-card {
      padding: 32px;
      border: 1px solid var(--line);
      border-radius: 14px;
      background: var(--canvas);
    }
    .pillar-icon {
      width: 48px;
      height: 48px;
      border-radius: 10px;
      background: var(--voice-soft);
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 20px;
    }
    .pillar-icon svg { width: 22px; height: 22px; color: var(--voice); }
    .pillar-card h3 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 700;
      font-size: 17px;
      letter-spacing: -0.02em;
      margin: 0 0 10px;
    }
    .pillar-card p { font-size: 14px; color: var(--ink-muted); line-height: 1.65; margin: 0; }

    /* BAA section */
    .baa-section {
      padding: 100px 0;
      background: var(--canvas-2);
    }
    .baa-layout {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      align-items: center;
    }
    .baa-layout h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 24px;
    }
    .baa-layout p { font-size: 16px; color: var(--ink-muted); line-height: 1.70; margin-bottom: 16px; }
    .baa-layout p:last-child { margin-bottom: 0; }
    .baa-checklist { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 14px; }
    .baa-checklist li {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      font-size: 15px;
      color: var(--ink);
    }
    .baa-checklist li::before {
      content: "";
      display: block;
      width: 20px;
      height: 20px;
      border-radius: 50%;
      background: var(--voice);
      flex-shrink: 0;
      margin-top: 1px;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='none' stroke='white' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M4 10l4 4 8-8'/%3E%3C/svg%3E");
      background-size: contain;
    }

    /* CTA */
    .sec-cta {
      padding: 100px 0;
      background: var(--ink);
      text-align: center;
    }
    .sec-cta .eyebrow { color: rgba(249,247,245,0.45); }
    .sec-cta .eyebrow::before { background: rgba(249,247,245,0.45); opacity: 1; }
    .sec-cta h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 5vw, 64px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      color: var(--cream-on-ink);
      margin: 20px 0 16px;
    }
    .sec-cta p { font-size: 18px; color: rgba(249,247,245,0.55); max-width: 440px; margin: 0 auto 36px; }

    @media (max-width: 960px) {
      .trust-item { min-width: 160px; padding: 16px 24px; }
      .pillars-grid { grid-template-columns: 1fr 1fr; }
      .baa-layout { grid-template-columns: 1fr; gap: 40px; }
    }
    @media (max-width: 560px) {
      .sec-hero { padding: 130px 0 72px; }
      .trust-item { flex: 0 0 100%; border-right: none; border-bottom: 1px solid var(--line); }
      .trust-item:last-child { border-bottom: none; }
      .pillars-grid { grid-template-columns: 1fr; }
    }
CSS;
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= HERO ========================= -->
  <section class="sec-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Security</span>
      <h1 class="display reveal">Built for<br/>healthcare.</h1>
      <p class="lede reveal">HIPAA-compliant infrastructure, SOC 2 Type II, AES-256 encryption, and a Business Associate Agreement included with every plan — no extra paperwork required.</p>
    </div>
  </section>

  <!-- ========================= TRUST BAR ========================= -->
  <div class="trust-bar">
    <div class="wrap">
      <div class="trust-bar-grid reveal">
        <div class="trust-item">
          <div class="trust-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
          <div>
            <div class="trust-label">HIPAA Compliant</div>
            <div class="trust-sub">BAA included with every plan</div>
          </div>
        </div>
        <div class="trust-item">
          <div class="trust-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          </div>
          <div>
            <div class="trust-label">AES-256 Encryption</div>
            <div class="trust-sub">At rest and TLS 1.2+ in transit</div>
          </div>
        </div>
        <div class="trust-item">
          <div class="trust-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
          </div>
          <div>
            <div class="trust-label">SOC 2 Type II</div>
            <div class="trust-sub">Annual third-party audit</div>
          </div>
        </div>
        <div class="trust-item">
          <div class="trust-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 8v4l3 3"/></svg>
          </div>
          <div>
            <div class="trust-label">90-Day Retention</div>
            <div class="trust-sub">Configurable shorter periods</div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ========================= PILLARS ========================= -->
  <section class="pillars-section">
    <div class="wrap">
      <span class="eyebrow reveal">How we protect you</span>
      <h2 class="display reveal">Six pillars of<br/>security.</h2>
      <div class="pillars-grid">

        <div class="pillar-card reveal">
          <div class="pillar-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          </div>
          <h3>Encryption Everywhere</h3>
          <p>All data is encrypted at rest using AES-256 and in transit using TLS 1.2 or higher. No plaintext PHI is ever stored or transmitted.</p>
        </div>

        <div class="pillar-card reveal">
          <div class="pillar-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <h3>Access Controls</h3>
          <p>Role-based access and least-privilege principles ensure only authorized personnel and systems can access patient data.</p>
        </div>

        <div class="pillar-card reveal">
          <div class="pillar-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
          <h3>HIPAA & BAA</h3>
          <p>Every Praxis AI customer signs a Business Associate Agreement. Our infrastructure is purpose-built to meet HIPAA Security Rule requirements.</p>
        </div>

        <div class="pillar-card reveal">
          <div class="pillar-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
          </div>
          <h3>Penetration Testing</h3>
          <p>Annual third-party penetration tests and quarterly vulnerability scans identify and remediate security issues before they can be exploited.</p>
        </div>

        <div class="pillar-card reveal">
          <div class="pillar-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
          </div>
          <h3>Uptime & Reliability</h3>
          <p>99.9% uptime SLA backed by redundant infrastructure across multiple availability zones. Status and incident history available at status.itspraxis.ai.</p>
        </div>

        <div class="pillar-card reveal">
          <div class="pillar-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
          </div>
          <h3>Audit Logging</h3>
          <p>Comprehensive audit logs capture all access to patient data and system events, supporting compliance reviews and incident response.</p>
        </div>

      </div>
    </div>
  </section>

  <!-- ========================= BAA ========================= -->
  <section class="baa-section">
    <div class="wrap">
      <div class="baa-layout reveal">
        <div>
          <span class="eyebrow">Business Associate Agreement</span>
          <h2 class="display">BAA included.<br/>Always.</h2>
          <p>Unlike many SaaS vendors who charge extra or require legal review to get a BAA signed, Praxis AI includes a Business Associate Agreement with every plan at no additional cost.</p>
          <p>Our BAA covers all three products — Voice Agent, SEO Agent, and Smile Simulator — under a single agreement.</p>
          <div style="margin-top:32px; display:flex; gap:12px; flex-wrap:wrap;">
            <a href="/baa" class="btn btn-ink">View BAA details</a>
            <a href="/pricing" class="btn btn-ghost">Get started</a>
          </div>
        </div>
        <ul class="baa-checklist">
          <li>Signed automatically when you activate your account</li>
          <li>Covers all Praxis AI products under one agreement</li>
          <li>No legal review or negotiation required</li>
          <li>Updated automatically when regulations change</li>
          <li>Copies available for your compliance records on request</li>
          <li>Subprocessor list maintained and available on request</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- ========================= CTA ========================= -->
  <section class="sec-cta">
    <div class="wrap">
      <span class="eyebrow reveal">Questions?</span>
      <h2 class="display reveal">Talk to our<br/>security team.</h2>
      <p class="reveal">Have specific compliance requirements or questions about our infrastructure? We're happy to get on a call.</p>
      <a href="/pricing" class="btn btn-cream reveal">Book a demo →</a>
    </div>
  </section>

<?php include '_inc/footer.php'; ?>
