<?php
$page_title = 'Smile Simulator';
$page_desc  = 'Praxis AI Smile Simulator lets patients see their results before treatment — veneers, aligners, whitening, and implants visualised in seconds to boost case acceptance 2.4×.';
$page_styles = <<<'CSS'

    /* ===== Smile Simulator page ===== */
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
        radial-gradient(ellipse 55% 65% at 80% 40%, rgba(255,79,122,0.20), transparent 65%),
        radial-gradient(ellipse 35% 50% at 15% 80%, rgba(255,79,122,0.10), transparent 70%);
      pointer-events: none;
    }
    .product-hero .wrap { position: relative; z-index: 1; }
    .product-hero .eyebrow { color: var(--smile); }
    .product-hero .eyebrow::before { background: var(--smile); opacity: 0.8; }
    .product-hero h1 { margin: 20px 0 0; font-size: clamp(52px, 8vw, 110px); color: var(--cream-on-ink); }
    .product-hero .hero-sub { max-width: 600px; margin: 28px 0 0; font-size: 19px; line-height: 1.45; color: rgba(249,247,245,0.65); }
    .product-hero .hero-ctas { margin-top: 36px; display: flex; gap: 10px; flex-wrap: wrap; }
    .hero-stat-row { display: flex; gap: 48px; margin-top: 64px; padding-top: 40px; border-top: 1px solid rgba(249,247,245,0.10); }
    .hero-stat .n { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: 42px; letter-spacing: -0.04em; color: var(--cream-on-ink); }
    .hero-stat .l { font-size: 13px; color: rgba(249,247,245,0.45); margin-top: 4px; max-width: 160px; line-height: 1.4; }

    /* Video demo */
    .demo-section { padding: 100px 0; background: var(--canvas-2); }
    .demo-layout { display: grid; grid-template-columns: 1fr 1fr; gap: 72px; align-items: center; }
    .demo-copy h2 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: clamp(32px,4vw,48px); letter-spacing: -0.03em; line-height: 1.05; margin: 0 0 20px; }
    .demo-copy p { font-size: 16px; color: var(--ink-muted); line-height: 1.65; margin-bottom: 16px; }
    .demo-copy ul { list-style: none; padding: 0; margin: 0 0 32px; }
    .demo-copy ul li { padding: 10px 0; border-bottom: 1px solid var(--line); font-size: 15px; color: var(--ink-muted); display: flex; align-items: flex-start; gap: 10px; }
    .demo-copy ul li::before { content: "→"; color: var(--smile); font-weight: 600; flex-shrink: 0; margin-top: 1px; }
    .demo-copy .eyebrow { margin-bottom: 20px; }

    .video-panel {
      background: var(--ink);
      border-radius: 14px;
      overflow: hidden;
      border: 1px solid rgba(249,247,245,0.08);
      box-shadow: 0 24px 64px -16px rgba(18,18,18,0.5), 0 0 0 1px rgba(255,79,122,0.15);
    }
    .video-header {
      display: flex; justify-content: space-between; align-items: center;
      padding: 12px 18px;
      background: rgba(255,255,255,0.04);
      border-bottom: 1px solid rgba(255,255,255,0.06);
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px; letter-spacing: 0.18em;
      color: rgba(249,247,245,0.45);
    }
    .case-badge {
      background: var(--smile-soft);
      color: var(--smile);
      font-size: 10px; font-weight: 600;
      padding: 3px 8px; border-radius: 999px;
      letter-spacing: 0.10em;
    }
    .video-embed { position: relative; padding-bottom: 56.25%; height: 0; }
    .video-embed iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
    .video-footer {
      display: flex; justify-content: space-between; align-items: center;
      padding: 14px 18px;
      border-top: 1px solid rgba(255,255,255,0.06);
    }
    .video-footer span { font-size: 13px; color: rgba(249,247,245,0.45); }
    .video-footer strong { font-family: 'Bricolage Grotesque', sans-serif; font-size: 22px; font-weight: 800; letter-spacing: -0.03em; color: var(--cream-on-ink); }

    /* Case types */
    .cases-section { padding: 100px 0; }
    .cases-section h2 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: clamp(36px,4.5vw,56px); letter-spacing: -0.03em; line-height: 0.95; text-transform: uppercase; margin: 20px 0 56px; }
    .cases-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
    .case-card {
      padding: 28px 24px;
      border: 1px solid var(--line);
      border-radius: 12px;
      background: var(--canvas);
      transition: border-color .2s, transform .2s;
    }
    .case-card:hover { border-color: var(--smile); transform: translateY(-2px); }
    .case-card .ic {
      width: 48px; height: 48px;
      border-radius: 10px;
      background: var(--smile-soft);
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 16px;
      color: var(--smile);
    }
    .case-card h4 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 17px; letter-spacing: -0.02em; margin: 0 0 8px; }
    .case-card p { font-size: 14px; color: var(--ink-muted); line-height: 1.55; margin: 0; }

    /* Features grid */
    .features-section { padding: 100px 0; background: var(--canvas-2); }
    .features-section h2 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 800; font-size: clamp(36px,4.5vw,56px); letter-spacing: -0.03em; line-height: 0.95; text-transform: uppercase; margin: 20px 0 56px; }
    .feature-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1px; background: var(--line); border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
    .feature-card { background: var(--canvas-2); padding: 32px 28px; transition: background .2s; }
    .feature-card:hover { background: var(--canvas-3); }
    .feature-card .icon { width: 44px; height: 44px; border-radius: 10px; background: var(--smile-soft); display: flex; align-items: center; justify-content: center; margin-bottom: 20px; color: var(--smile); }
    .feature-card h4 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 17px; letter-spacing: -0.02em; margin: 0 0 10px; }
    .feature-card p { font-size: 14px; color: var(--ink-muted); line-height: 1.6; margin: 0; }

    /* CTA */
    .product-cta { padding: 100px 0; background: var(--canvas); text-align: center; }
    .product-cta h2 { font-size: clamp(36px, 5vw, 64px); letter-spacing: -0.03em; line-height: 0.95; margin: 16px 0 32px; }
    .product-cta .cta-btns { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }

    @media (max-width: 960px) {
      .demo-layout { grid-template-columns: 1fr; }
      .cases-grid { grid-template-columns: 1fr 1fr; }
      .feature-grid { grid-template-columns: 1fr 1fr; }
      .hero-stat-row { gap: 32px; flex-wrap: wrap; }
    }
    @media (max-width: 480px) {
      .product-hero { padding: 130px 0 72px; }
      .cases-grid { grid-template-columns: 1fr; }
      .feature-grid { grid-template-columns: 1fr; }
    }
CSS;
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= HERO ========================= -->
  <section class="product-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Smile Simulator</span>
      <h1 class="display reveal">Close the<br/>consult first.</h1>
      <p class="hero-sub reveal">Patients see their result before treatment begins. A selfie becomes a before/after simulation in seconds — and most book before they close the tab.</p>
      <div class="hero-ctas reveal">
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-cream">Book a demo <span class="arr">→</span></a>
        <a href="#how-it-works" class="btn btn-ghost-on-ink" style="border-color:rgba(249,247,245,0.22);color:var(--cream-on-ink);">See it in action</a>
      </div>
      <div class="hero-stat-row reveal">
        <div class="hero-stat"><div class="n">2.4×</div><div class="l">Case acceptance vs. no simulation</div></div>
        <div class="hero-stat"><div class="n">&lt;10s</div><div class="l">Time to generate a simulation</div></div>
        <div class="hero-stat"><div class="n">4 types</div><div class="l">Aligners, veneers, whitening, implants</div></div>
        <div class="hero-stat"><div class="n">Day 1</div><div class="l">Live in your workflow from day one</div></div>
      </div>
    </div>
  </section>

  <!-- ========================= DEMO ========================= -->
  <section class="demo-section" id="how-it-works">
    <div class="wrap">
      <div class="demo-layout reveal">
        <div class="video-panel">
          <div class="video-header">
            <span>CASE · COSMETIC DENTISTRY</span>
            <span class="case-badge">Smile Simulator</span>
          </div>
          <div class="video-embed">
            <iframe src="https://player.vimeo.com/video/1185512968?" frameborder="0" allow="autoplay; fullscreen; picture-in-picture; clipboard-write; encrypted-media; web-share" referrerpolicy="strict-origin-when-cross-origin" title="Smile Simulator"></iframe>
          </div>
          <div class="video-footer">
            <span>Acceptance lift</span>
            <strong>2.4×</strong>
          </div>
        </div>
        <div class="demo-copy">
          <span class="eyebrow smile">Close before they leave the chair</span>
          <h2>The conversation shifts from "should I?" to "when can you start?"</h2>
          <p>Patient takes a selfie. We render the aligner, veneer, implant, or whitening result in a few seconds — text it, email it, or pull it up on the in-op tablet. The case sells itself.</p>
          <ul>
            <li>Upload a photo or snap one in the op — no special equipment needed</li>
            <li>Share instantly by text, email, or on-screen</li>
            <li>Consent language and disclaimers reviewed by legal counsel</li>
            <li>Hooks into your CRM and scheduler</li>
            <li>HIPAA-compliant image handling with automatic retention controls</li>
          </ul>
          <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ink">See a live demo <span class="arr">→</span></a>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= CASE TYPES ========================= -->
  <section class="cases-section">
    <div class="wrap">
      <span class="eyebrow reveal">Supported treatments</span>
      <h2 class="display reveal">Four simulations.<br/>Endless cases.</h2>
      <div class="cases-grid reveal">
        <div class="case-card">
          <div class="ic">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10 10-4.5 10-10"/><path d="M12 8v4l3 3"/></svg>
          </div>
          <h4>Aligners</h4>
          <p>Show patients the straighter smile waiting on the other side of treatment. Perfect for Invisalign and clear aligner consults.</p>
        </div>
        <div class="case-card">
          <div class="ic">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 10c0 3 3 7 8 7s8-4 8-7-2-5-4-5-3 2-4 2-2-2-4-2-4 2-4 5z"/><path d="M9 13c.8 1 2 1.5 3 1.5s2.2-.5 3-1.5"/></svg>
          </div>
          <h4>Veneers</h4>
          <p>Render a full veneer smile in seconds. Patients see the shape, size, and brightness before a single tooth is prepped.</p>
        </div>
        <div class="case-card">
          <div class="ic">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="5"/><path d="M12 2v2M12 20v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M2 12h2M20 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>
          </div>
          <h4>Whitening</h4>
          <p>Demonstrate the difference a shade or two makes. An easy upsell tool for hygiene appointments and new patient exams.</p>
        </div>
        <div class="case-card">
          <div class="ic">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0110 0v4"/></svg>
          </div>
          <h4>Implants</h4>
          <p>Show full mouth reconstruction results before surgery is scheduled. Removes hesitation for complex, high-value cases.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= FEATURES ========================= -->
  <section class="features-section">
    <div class="wrap">
      <span class="eyebrow reveal">Platform features</span>
      <h2 class="display reveal">Everything your<br/>team needs.</h2>
      <div class="feature-grid reveal">
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
          </div>
          <h4>In-Op Tablet Mode</h4>
          <p>Designed for the consultation room — full-screen before/after view optimised for iPad and tablet displays.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 013.07 9.81a19.79 19.79 0 01-3.07-8.67A2 2 0 012 .84h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L6.09 8.91a16 16 0 006 6l1.23-1.23a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7a2 2 0 011.72 2z"/></svg>
          </div>
          <h4>SMS &amp; Email Share</h4>
          <p>Text or email the simulation to the patient on the spot. They leave with a visual — and their spouse can see it before the next appointment.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
          </div>
          <h4>HIPAA-Compliant Images</h4>
          <p>Patient photos are encrypted at rest and in transit. Configurable retention periods keep you compliant with your practice policy.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/></svg>
          </div>
          <h4>Patient Consent Built In</h4>
          <p>Consent disclosures and legal disclaimers are shown before every simulation and digitally signed by the patient.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
          </div>
          <h4>CRM &amp; Scheduler Integration</h4>
          <p>Simulations automatically attach to the patient record in your CRM. If they're ready to book, Voice Agent or your front desk can take it from there.</p>
        </div>
        <div class="feature-card">
          <div class="icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
          </div>
          <h4>Case Acceptance Reporting</h4>
          <p>Track which simulation types convert best, by provider and treatment, in a monthly report delivered to your inbox.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= CTA ========================= -->
  <section class="product-cta">
    <div class="wrap">
      <span class="eyebrow">Ready when you are</span>
      <h2 class="display">Show them the<br/>smile. Close the case.</h2>
      <div class="cta-btns">
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ink">Book a demo <span class="arr">→</span></a>
        <a href="/pricing.php" class="btn btn-ghost">View pricing</a>
      </div>
    </div>
  </section>

<?php include '_inc/footer.php'; ?>
