<?php
$page_title = 'Customers';
$page_desc  = 'See how dental practices across the US use Praxis AI to answer every call, rank higher on Google, and close more cases.';
$page_styles = <<<'CSS'

    /* ===== Customers page ===== */
    .customers-hero {
      padding: 160px 0 100px;
      background: var(--ink);
      position: relative;
      overflow: hidden;
    }
    .customers-hero::after {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 55% 65% at 80% 40%, rgba(255,79,122,0.16), transparent 65%),
        radial-gradient(ellipse 35% 50% at 10% 80%, rgba(43,91,255,0.10), transparent 70%);
      pointer-events: none;
    }
    .customers-hero .wrap { position: relative; z-index: 1; }
    .customers-hero .eyebrow { color: rgba(249,247,245,0.50); }
    .customers-hero .eyebrow::before { background: rgba(249,247,245,0.50); opacity: 1; }
    .customers-hero h1 { margin: 20px 0 0; font-size: clamp(52px, 8vw, 108px); color: var(--cream-on-ink); }
    .customers-hero .lede {
      max-width: 620px;
      margin: 32px 0 0;
      font-size: 20px;
      line-height: 1.45;
      color: rgba(249,247,245,0.60);
    }

    /* Stats bar */
    .stats-bar { padding: 60px 0; border-bottom: 1px solid var(--line); }
    .stats-row {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 40px;
    }
    .stat-item { text-align: center; }
    .stat-item .n {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: 48px;
      letter-spacing: -0.04em;
      color: var(--ink);
      line-height: 1;
    }
    .stat-item .l { font-size: 13.5px; color: var(--ink-muted); margin-top: 8px; line-height: 1.4; }

    /* Testimonials */
    .testi-section { padding: 100px 0; background: var(--canvas-2); }
    .testi-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 52px;
    }
    .testi-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
    }
    .testi-card {
      background: var(--canvas);
      border: 1px solid var(--line);
      border-radius: 14px;
      padding: 32px 28px;
      display: flex;
      flex-direction: column;
      gap: 20px;
      transition: box-shadow .2s;
    }
    .testi-card:hover { box-shadow: 0 8px 32px -8px rgba(18,18,18,0.10); }
    .testi-tag {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      font-weight: 500;
    }
    .testi-tag.voice { color: var(--voice); }
    .testi-tag.seo   { color: var(--seo);   }
    .testi-tag.smile { color: var(--smile);  }
    .testi-card blockquote {
      margin: 0; padding: 0;
      font-size: 16px;
      line-height: 1.65;
      color: var(--ink);
      flex: 1;
    }
    .testi-card blockquote::before { content: "\201C"; }
    .testi-card blockquote::after  { content: "\201D"; }
    .testi-author .name { font-weight: 600; font-size: 14px; color: var(--ink); }
    .testi-author .practice { font-size: 13px; color: var(--ink-muted); margin-top: 2px; }

    /* Case studies */
    .cases-section { padding: 80px 0 100px; }
    .cases-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 4.5vw, 56px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 16px 0 52px;
    }
    .case-studies { display: flex; flex-direction: column; gap: 20px; }
    .case-study {
      display: grid;
      grid-template-columns: 1fr 2fr 1fr;
      gap: 40px;
      align-items: center;
      padding: 36px 40px;
      border: 1px solid var(--line);
      border-radius: 14px;
      background: var(--canvas);
      transition: border-color .2s;
    }
    .case-study:hover { border-color: var(--line-strong); }
    .case-study .cs-label {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--ink-faint);
      margin-bottom: 8px;
    }
    .case-study h4 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 20px; letter-spacing: -0.02em; margin: 0; }
    .case-study p { font-size: 15px; color: var(--ink-muted); line-height: 1.6; margin: 0; }
    .case-study .result {
      text-align: right;
    }
    .case-study .result .big {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: 42px;
      letter-spacing: -0.04em;
      line-height: 1;
      color: var(--ink);
    }
    .case-study .result .label { font-size: 13px; color: var(--ink-muted); margin-top: 4px; }

    /* CTA */
    .customers-cta { padding: 100px 0; background: var(--ink); text-align: center; position: relative; overflow: hidden; }
    .customers-cta::after {
      content: "";
      position: absolute; inset: 0;
      background: radial-gradient(ellipse 55% 60% at 50% 50%, rgba(255,79,122,0.10), transparent 70%);
      pointer-events: none;
    }
    .customers-cta .wrap { position: relative; z-index: 1; }
    .customers-cta .eyebrow { color: rgba(249,247,245,0.45); }
    .customers-cta .eyebrow::before { background: rgba(249,247,245,0.45); opacity: 1; }
    .customers-cta h2 { font-size: clamp(36px,5vw,72px); letter-spacing: -0.03em; line-height: 0.95; color: var(--cream-on-ink); margin: 16px 0 32px; }
    .customers-cta .cta-btns { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }

    @media (max-width: 960px) {
      .stats-row { grid-template-columns: repeat(2, 1fr); }
      .testi-grid { grid-template-columns: 1fr; max-width: 560px; }
      .case-study { grid-template-columns: 1fr; gap: 16px; }
      .case-study .result { text-align: left; }
    }
    @media (max-width: 480px) {
      .customers-hero { padding: 130px 0 72px; }
      .case-study { padding: 24px; }
    }
CSS;
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= HERO ========================= -->
  <section class="customers-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Customers</span>
      <h1 class="display reveal">Real practices.<br/>Real results.</h1>
      <p class="lede reveal">Thousands of dental professionals trust Praxis AI to answer their phones, rank their sites, and close their consults. Here's what that looks like in practice.</p>
    </div>
  </section>

  <!-- ========================= STATS ========================= -->
  <section class="stats-bar">
    <div class="wrap">
      <div class="stats-row reveal">
        <div class="stat-item">
          <div class="n">14.2×</div>
          <div class="l">Average first-year ROI</div>
        </div>
        <div class="stat-item">
          <div class="n">72%</div>
          <div class="l">After-hours calls booked without a human</div>
        </div>
        <div class="stat-item">
          <div class="n">+237%</div>
          <div class="l">Organic traffic in 90 days</div>
        </div>
        <div class="stat-item">
          <div class="n">2.4×</div>
          <div class="l">Case acceptance with Smile Simulator</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= TESTIMONIALS ========================= -->
  <section class="testi-section">
    <div class="wrap">
      <span class="eyebrow reveal">What practices say</span>
      <h2 class="display reveal">Heard from<br/>the chair.</h2>
      <div class="testi-grid reveal">

        <div class="testi-card">
          <span class="testi-tag voice">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 3v18"/><path d="M8 6v12"/><path d="M4 9v6"/><path d="M16 6v12"/><path d="M20 9v6"/></svg>
            Voice Agent
          </span>
          <blockquote>Praxis Voice books more after-hours appointments than our entire evening team used to. It paid for itself in the first week.</blockquote>
          <div class="testi-author">
            <div class="name">Dr. Sarah M.</div>
            <div class="practice">General Dentistry · Dallas, TX</div>
          </div>
        </div>

        <div class="testi-card">
          <span class="testi-tag seo">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6"/><path d="m20 20-4.35-4.35"/></svg>
            SEO Agent
          </span>
          <blockquote>We tried three SEO agencies before Praxis. This is the first time we actually rank for the terms that bring real patients in the door.</blockquote>
          <div class="testi-author">
            <div class="name">Dr. James K.</div>
            <div class="practice">Cosmetic Dentistry · Austin, TX</div>
          </div>
        </div>

        <div class="testi-card">
          <span class="testi-tag smile">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10c0 3 3 7 8 7s8-4 8-7-2-5-4-5-3 2-4 2-2-2-4-2-4 2-4 5z"/></svg>
            Smile Simulator
          </span>
          <blockquote>The Smile Simulator is the best consult tool I've used in 20 years. Patients see it and they're in — it completely changed the economics of our practice.</blockquote>
          <div class="testi-author">
            <div class="name">Dr. Priya N.</div>
            <div class="practice">Orthodontics · Miami, FL</div>
          </div>
        </div>

        <div class="testi-card">
          <span class="testi-tag voice">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 3v18"/><path d="M8 6v12"/><path d="M4 9v6"/><path d="M16 6v12"/><path d="M20 9v6"/></svg>
            Voice Agent
          </span>
          <blockquote>My front desk used to dread Mondays because of the voicemail backlog. Now the weekend calls are already booked by the time we open. It's a different practice.</blockquote>
          <div class="testi-author">
            <div class="name">Dr. Marcus R.</div>
            <div class="practice">Multi-location Group · Atlanta, GA</div>
          </div>
        </div>

        <div class="testi-card">
          <span class="testi-tag seo">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6"/><path d="m20 20-4.35-4.35"/></svg>
            SEO Agent
          </span>
          <blockquote>In 90 days we went from page 3 to ranking #1 for our main search terms. The weekly digest makes it easy to see exactly what changed and why.</blockquote>
          <div class="testi-author">
            <div class="name">Dr. Lisa T.</div>
            <div class="practice">Family Dentistry · Phoenix, AZ</div>
          </div>
        </div>

        <div class="testi-card">
          <span class="testi-tag smile">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10c0 3 3 7 8 7s8-4 8-7-2-5-4-5-3 2-4 2-2-2-4-2-4 2-4 5z"/></svg>
            Smile Simulator
          </span>
          <blockquote>We used to lose veneer cases because patients couldn't visualise the result. Now they book before they leave the consultation room. Our cosmetic revenue is up 60%.</blockquote>
          <div class="testi-author">
            <div class="name">Dr. Chen W.</div>
            <div class="practice">Cosmetic &amp; Implant · New York, NY</div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ========================= CASE STUDIES ========================= -->
  <section class="cases-section">
    <div class="wrap">
      <span class="eyebrow reveal">Case studies</span>
      <h2 class="display reveal">The numbers,<br/>practice by practice.</h2>
      <div class="case-studies reveal">

        <div class="case-study">
          <div>
            <div class="cs-label">Voice Agent</div>
            <h4>Dallas Family Dental</h4>
          </div>
          <p>A 3-location practice in the DFW area was missing 40% of after-hours calls. Within 30 days of deploying Voice Agent, every call was answered — and appointment volume increased 28% with no additional headcount.</p>
          <div class="result">
            <div class="big">+28%</div>
            <div class="label">Appointment volume in 30 days</div>
          </div>
        </div>

        <div class="case-study">
          <div>
            <div class="cs-label">SEO Agent</div>
            <h4>Bloom Cosmetic Dentistry</h4>
          </div>
          <p>A single-location cosmetic practice in Austin ranked on page 3 for their core search terms. After 90 days with SEO Agent, they held the top 3 positions for 14 high-value keywords and saw a 237% jump in organic visits.</p>
          <div class="result">
            <div class="big">+237%</div>
            <div class="label">Organic traffic in 90 days</div>
          </div>
        </div>

        <div class="case-study">
          <div>
            <div class="cs-label">Smile Simulator</div>
            <h4>Precision Ortho Group</h4>
          </div>
          <p>A 5-location orthodontic group struggled to convert Invisalign consultations. After adding Smile Simulator to every new patient consult, case acceptance for clear aligners increased 2.4× in the first quarter.</p>
          <div class="result">
            <div class="big">2.4×</div>
            <div class="label">Aligner case acceptance</div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ========================= CTA ========================= -->
  <section class="customers-cta">
    <div class="wrap">
      <span class="eyebrow">Join them</span>
      <h2 class="display">Your practice<br/>could be next.</h2>
      <div class="cta-btns">
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-cream">Book a demo <span class="arr">→</span></a>
        <a href="/pricing" class="btn btn-ghost-on-ink" style="border-color:rgba(249,247,245,0.22);color:var(--cream-on-ink);">View pricing</a>
      </div>
    </div>
  </section>

<?php include '_inc/footer.php'; ?>
