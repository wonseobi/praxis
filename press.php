<?php
$page_title = 'Press';
$page_desc  = 'Press resources, media kit, and contact information for Praxis AI. Download logos, brand assets, and company information.';
$page_styles = <<<'CSS'

    /* ===== Press page ===== */
    .press-hero {
      padding: 160px 0 100px;
      background: var(--ink);
      position: relative;
      overflow: hidden;
    }
    .press-hero::after {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 55% 60% at 80% 35%, rgba(228,255,59,0.10), transparent 65%),
        radial-gradient(ellipse 40% 50% at 15% 80%, rgba(43,91,255,0.10), transparent 70%);
      pointer-events: none;
    }
    .press-hero .wrap { position: relative; z-index: 1; }
    .press-hero .eyebrow { color: rgba(249,247,245,0.50); }
    .press-hero .eyebrow::before { background: rgba(249,247,245,0.50); opacity: 1; }
    .press-hero h1 { margin: 20px 0 0; font-size: clamp(52px, 8vw, 108px); color: var(--cream-on-ink); }
    .press-hero .lede {
      max-width: 580px;
      margin: 32px 0 0;
      font-size: 20px;
      line-height: 1.45;
      color: rgba(249,247,245,0.60);
    }

    /* Boilerplate */
    .boilerplate-section { padding: 100px 0; }
    .boilerplate-layout {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      align-items: start;
    }
    .boilerplate-layout h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 52px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 0;
    }
    .boilerplate-body p {
      font-size: 16px;
      color: var(--ink-muted);
      line-height: 1.70;
      margin-bottom: 16px;
    }
    .boilerplate-body p:last-child { margin-bottom: 0; }
    .copy-block {
      margin-top: 28px;
      background: var(--canvas-2);
      border: 1px solid var(--line);
      border-radius: 8px;
      padding: 20px 24px;
      font-size: 14px;
      color: var(--ink-muted);
      line-height: 1.65;
      position: relative;
    }
    .copy-block .copy-label {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--ink-faint);
      margin-bottom: 10px;
    }

    /* Key facts */
    .facts-section { padding: 80px 0 100px; background: var(--canvas-2); }
    .facts-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 52px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 48px;
    }
    .facts-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 0;
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
      max-width: 800px;
    }
    .fact-row {
      display: contents;
    }
    .fact-key, .fact-val {
      padding: 18px 24px;
      border-bottom: 1px solid var(--line);
      font-size: 15px;
    }
    .fact-key {
      font-weight: 600;
      color: var(--ink);
      background: var(--canvas-2);
      border-right: 1px solid var(--line);
    }
    .fact-val {
      color: var(--ink-muted);
      background: var(--canvas);
    }
    .fact-key:last-of-type, .fact-val:last-of-type { border-bottom: none; }

    /* Assets */
    .assets-section { padding: 80px 0 100px; }
    .assets-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 52px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 48px;
    }
    .assets-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
    }
    .asset-card {
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
      background: var(--canvas);
      transition: border-color .2s;
    }
    .asset-card:hover { border-color: var(--line-strong); }
    .asset-preview {
      height: 160px;
      background: var(--canvas-3);
      display: flex;
      align-items: center;
      justify-content: center;
      border-bottom: 1px solid var(--line);
    }
    .asset-preview.dark { background: var(--ink); }
    .asset-info { padding: 18px 20px; }
    .asset-info h4 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 15px; letter-spacing: -0.02em; margin: 0 0 4px; }
    .asset-info .spec { font-size: 12px; color: var(--ink-faint); font-family: 'JetBrains Mono', monospace; letter-spacing: 0.1em; }
    .asset-info a {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-top: 12px;
      font-size: 13px;
      color: var(--voice);
      font-weight: 500;
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    /* Contact */
    .press-contact { padding: 80px 0 100px; background: var(--ink); }
    .press-contact .eyebrow { color: rgba(249,247,245,0.45); }
    .press-contact .eyebrow::before { background: rgba(249,247,245,0.45); opacity: 1; }
    .press-contact h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 52px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      color: var(--cream-on-ink);
      margin: 16px 0 16px;
    }
    .press-contact p { font-size: 17px; color: rgba(249,247,245,0.55); line-height: 1.6; max-width: 520px; margin-bottom: 36px; }
    .contact-cards { display: flex; gap: 16px; flex-wrap: wrap; }
    .contact-card {
      padding: 24px 28px;
      border: 1px solid rgba(249,247,245,0.10);
      border-radius: 10px;
      background: rgba(249,247,245,0.04);
      min-width: 220px;
    }
    .contact-card .cc-label {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: rgba(249,247,245,0.35);
      margin-bottom: 8px;
    }
    .contact-card a {
      font-size: 15px;
      font-weight: 500;
      color: var(--cream-on-ink);
      text-decoration: underline;
      text-underline-offset: 3px;
    }
    .contact-card a:hover { opacity: 0.75; }

    @media (max-width: 960px) {
      .boilerplate-layout { grid-template-columns: 1fr; gap: 40px; }
      .assets-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 480px) {
      .press-hero { padding: 130px 0 72px; }
      .facts-grid { grid-template-columns: 1fr; }
      .fact-key { border-right: none; border-bottom: 1px solid var(--line); }
      .assets-grid { grid-template-columns: 1fr; }
    }
CSS;
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= HERO ========================= -->
  <section class="press-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Press</span>
      <h1 class="display reveal">Media kit &amp;<br/>press room.</h1>
      <p class="lede reveal">Everything journalists and media professionals need to cover Praxis AI — company overview, key facts, brand assets, and press contact.</p>
    </div>
  </section>

  <!-- ========================= BOILERPLATE ========================= -->
  <section class="boilerplate-section">
    <div class="wrap">
      <div class="boilerplate-layout reveal">
        <div>
          <span class="eyebrow">About Praxis AI</span>
          <h2 class="display">Company<br/>overview.</h2>
        </div>
        <div class="boilerplate-body">
          <p>Praxis AI is an artificial intelligence company building growth infrastructure for dental practices. Founded in Miami, FL, Praxis AI provides three AI agents — Voice Agent, SEO Agent, and Smile Simulator — that work together to help practices answer every call, rank higher on Google, and close more cases.</p>
          <p>The company serves single-location practices and multi-location groups across the United States, integrating natively with leading practice management systems including Dentrix, Open Dental, Eaglesoft, and Curve Dental. All products operate on HIPAA-compliant infrastructure and include a Business Associate Agreement by default.</p>
          <div class="copy-block">
            <div class="copy-label">Approved boilerplate (short)</div>
            Praxis AI provides AI-powered growth tools for dental practices — a 24/7 Voice Agent, SEO Agent, and Smile Simulator that work together on a single platform. Headquartered in Miami, FL.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= FACTS ========================= -->
  <section class="facts-section">
    <div class="wrap">
      <span class="eyebrow reveal">Quick reference</span>
      <h2 class="display reveal">Key facts.</h2>
      <div class="facts-grid reveal">
        <div class="fact-key">Founded</div>
        <div class="fact-val">2025</div>
        <div class="fact-key">Headquarters</div>
        <div class="fact-val">Miami, Florida</div>
        <div class="fact-key">Products</div>
        <div class="fact-val">Voice Agent, SEO Agent, Smile Simulator</div>
        <div class="fact-key">Industries served</div>
        <div class="fact-val">Dental practices — general, cosmetic, orthodontic, multi-location groups</div>
        <div class="fact-key">Pricing</div>
        <div class="fact-val">$247–$997/month per location, month-to-month</div>
        <div class="fact-key">PMS integrations</div>
        <div class="fact-val">Dentrix, Open Dental, Eaglesoft, Curve Dental, Denticon, Carestream, Dolphin, Practice-Web</div>
        <div class="fact-key">Compliance</div>
        <div class="fact-val">HIPAA-compliant; BAA signed with all customers</div>
        <div class="fact-key">Press contact</div>
        <div class="fact-val"><a href="mailto:press@itspraxis.ai" style="color:var(--voice);text-decoration:underline;text-underline-offset:3px;">press@itspraxis.ai</a></div>
      </div>
    </div>
  </section>

  <!-- ========================= PRESS CONTACT ========================= -->
  <section class="press-contact">
    <div class="wrap">
      <span class="eyebrow reveal">Get in touch</span>
      <h2 class="display reveal">Press<br/>contact.</h2>
      <p class="reveal">For interview requests, background information, on-the-record quotes, and asset requests — reach us directly. We aim to respond to all media inquiries within one business day.</p>
      <div class="contact-cards reveal">
        <div class="contact-card">
          <div class="cc-label">Press enquiries</div>
          <a href="mailto:press@itspraxis.ai">press@itspraxis.ai</a>
        </div>
        <div class="contact-card">
          <div class="cc-label">General enquiries</div>
          <a href="mailto:hello@itspraxis.ai">hello@itspraxis.ai</a>
        </div>
        <div class="contact-card">
          <div class="cc-label">Headquarters</div>
          <a href="mailto:press@itspraxis.ai">Miami, Florida</a>
        </div>
      </div>
    </div>
  </section>

<?php include '_inc/footer.php'; ?>
