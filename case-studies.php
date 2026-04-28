<?php
$page_title = 'Case Studies';
$page_desc  = 'See how dental practices use Praxis AI to answer every call, rank higher on Google, and close more cases.';
$page_styles = <<<'CSS'

    /* ===== Case Studies page ===== */
    .cs-hero {
      padding: 160px 0 100px;
      background: var(--ink);
      position: relative;
      overflow: hidden;
    }
    .cs-hero::after {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 55% 60% at 75% 30%, rgba(255,106,0,0.10), transparent 65%),
        radial-gradient(ellipse 40% 50% at 20% 75%, rgba(43,91,255,0.10), transparent 70%);
      pointer-events: none;
    }
    .cs-hero .wrap { position: relative; z-index: 1; }
    .cs-hero .eyebrow { color: rgba(249,247,245,0.50); }
    .cs-hero .eyebrow::before { background: rgba(249,247,245,0.50); opacity: 1; }
    .cs-hero h1 { margin: 20px 0 0; font-size: clamp(52px, 8vw, 108px); color: var(--cream-on-ink); }
    .cs-hero .lede {
      max-width: 560px;
      margin: 32px 0 0;
      font-size: 20px;
      line-height: 1.45;
      color: rgba(249,247,245,0.60);
    }

    /* Stats bar */
    .cs-stats {
      padding: 72px 0;
      background: var(--canvas-2);
      border-bottom: 1px solid var(--line);
    }
    .cs-stats-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0;
    }
    .cs-stat {
      text-align: center;
      padding: 0 40px;
      border-right: 1px solid var(--line);
    }
    .cs-stat:last-child { border-right: none; }
    .cs-stat .big {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(48px, 6vw, 80px);
      letter-spacing: -0.04em;
      line-height: 1;
      color: var(--voice);
    }
    .cs-stat .label {
      margin-top: 8px;
      font-size: 15px;
      color: var(--ink-muted);
    }

    /* Case study cards */
    .cs-section { padding: 100px 0; }
    .cs-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
      margin-top: 56px;
    }
    .cs-card {
      border: 1px solid var(--line);
      border-radius: 16px;
      overflow: hidden;
      background: var(--canvas);
      transition: border-color .2s, box-shadow .2s;
    }
    .cs-card:hover { border-color: var(--line-strong); box-shadow: 0 4px 32px rgba(18,18,18,0.07); }
    .cs-card-head {
      padding: 32px;
      border-bottom: 1px solid var(--line);
      background: var(--canvas-2);
    }
    .cs-card-head .cs-tag {
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--voice);
      margin-bottom: 12px;
    }
    .cs-card-head h3 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: 22px;
      letter-spacing: -0.03em;
      line-height: 1.15;
      margin: 0 0 8px;
    }
    .cs-card-head .cs-location {
      font-size: 13px;
      color: var(--ink-faint);
    }
    .cs-card-body { padding: 28px 32px; }
    .cs-result {
      display: flex;
      align-items: baseline;
      gap: 10px;
      margin-bottom: 20px;
    }
    .cs-result .num {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: 40px;
      letter-spacing: -0.04em;
      line-height: 1;
      color: var(--voice);
    }
    .cs-result .desc { font-size: 14px; color: var(--ink-muted); max-width: 220px; line-height: 1.4; }
    .cs-card-body blockquote {
      border-left: 3px solid var(--voice);
      margin: 20px 0;
      padding: 4px 0 4px 16px;
      font-size: 14px;
      font-style: italic;
      color: var(--ink-muted);
      line-height: 1.65;
    }
    .cs-card-body .cs-author {
      font-size: 12px;
      color: var(--ink-faint);
      margin-top: 6px;
      font-style: normal;
    }
    .cs-card-footer {
      padding: 20px 32px;
      border-top: 1px solid var(--line);
      display: flex;
      gap: 12px;
    }

    /* CTA */
    .cs-cta { padding: 100px 0; background: var(--canvas-2); }
    .cs-cta h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 5vw, 64px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 20px 0 16px;
    }
    .cs-cta p { font-size: 18px; color: var(--ink-muted); max-width: 480px; margin: 0 0 36px; }

    @media (max-width: 900px) {
      .cs-stats-grid { grid-template-columns: 1fr; gap: 32px; }
      .cs-stat { border-right: none; border-bottom: 1px solid var(--line); padding: 0 0 32px; }
      .cs-stat:last-child { border-bottom: none; padding-bottom: 0; }
      .cs-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 480px) {
      .cs-hero { padding: 130px 0 72px; }
    }
CSS;
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= HERO ========================= -->
  <section class="cs-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Case studies</span>
      <h1 class="display reveal">Real practices.<br/>Real results.</h1>
      <p class="lede reveal">See how dental practices across the US are using Praxis AI to recover lost revenue, rank higher, and close more cases.</p>
    </div>
  </section>

  <!-- ========================= STATS ========================= -->
  <section class="cs-stats">
    <div class="wrap">
      <div class="cs-stats-grid reveal">
        <div class="cs-stat">
          <div class="big">+27</div>
          <div class="label">Average new patient appointments recovered per month</div>
        </div>
        <div class="cs-stat">
          <div class="big">3×</div>
          <div class="label">Lift in cosmetic case acceptance using Smile Simulator</div>
        </div>
        <div class="cs-stat">
          <div class="big">Top 3</div>
          <div class="label">Local Google ranking within 90 days for most practices</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ========================= CASE STUDIES ========================= -->
  <section class="cs-section">
    <div class="wrap">
      <span class="eyebrow reveal">Stories</span>

      <div class="cs-grid">

        <!-- Case study 1 -->
        <div class="cs-card reveal">
          <div class="cs-card-head">
            <div class="cs-tag">Voice Agent</div>
            <h3>Coral Ridge Family Dentistry</h3>
            <div class="cs-location">Fort Lauderdale, FL &nbsp;·&nbsp; General practice &nbsp;·&nbsp; 2 providers</div>
          </div>
          <div class="cs-card-body">
            <div class="cs-result">
              <div class="num">+34</div>
              <div class="desc">new patient appointments booked in first 60 days</div>
            </div>
            <blockquote>
              "We were missing almost 40 calls a week after 5pm. Praxis AI answers all of them and books directly into Dentrix. It paid for itself in the first week."
              <div class="cs-author">— Dr. Amanda K., Owner</div>
            </blockquote>
          </div>
          <div class="cs-card-footer">
            <a href="/pricing" class="btn btn-ink">Get started</a>
            <a href="/voice-agent" class="btn btn-ghost">Learn about Voice Agent</a>
          </div>
        </div>

        <!-- Case study 2 -->
        <div class="cs-card reveal">
          <div class="cs-card-head">
            <div class="cs-tag">SEO Agent</div>
            <h3>Brickell Dental Studio</h3>
            <div class="cs-location">Miami, FL &nbsp;·&nbsp; Cosmetic &amp; general &nbsp;·&nbsp; 1 provider</div>
          </div>
          <div class="cs-card-body">
            <div class="cs-result">
              <div class="num">#1</div>
              <div class="desc">ranking for "cosmetic dentist Miami" within 90 days</div>
            </div>
            <blockquote>
              "We went from page 3 to the top of Google Maps in less than three months. Organic appointment requests have nearly doubled."
              <div class="cs-author">— Dr. Marco R., Owner</div>
            </blockquote>
          </div>
          <div class="cs-card-footer">
            <a href="/pricing" class="btn btn-ink">Get started</a>
            <a href="/seo-agent" class="btn btn-ghost">Learn about SEO Agent</a>
          </div>
        </div>

        <!-- Case study 3 -->
        <div class="cs-card reveal">
          <div class="cs-card-head">
            <div class="cs-tag">Smile Simulator</div>
            <h3>Sunrise Orthodontics</h3>
            <div class="cs-location">Orlando, FL &nbsp;·&nbsp; Orthodontics &nbsp;·&nbsp; 3 providers</div>
          </div>
          <div class="cs-card-body">
            <div class="cs-result">
              <div class="num">68%</div>
              <div class="desc">of simulation users booked a consultation same day</div>
            </div>
            <blockquote>
              "Patients see their smile transformation before we even meet. By the time they come in for a consult, they're already sold on treatment."
              <div class="cs-author">— Dr. Lisa T., Clinical Director</div>
            </blockquote>
          </div>
          <div class="cs-card-footer">
            <a href="/pricing" class="btn btn-ink">Get started</a>
            <a href="/smile-simulator" class="btn btn-ghost">Learn about Smile Simulator</a>
          </div>
        </div>

        <!-- Case study 4 -->
        <div class="cs-card reveal">
          <div class="cs-card-head">
            <div class="cs-tag">Full Platform</div>
            <h3>Sunshine Dental Group</h3>
            <div class="cs-location">Tampa, FL &nbsp;·&nbsp; Multi-location DSO &nbsp;·&nbsp; 6 locations</div>
          </div>
          <div class="cs-card-body">
            <div class="cs-result">
              <div class="num">+$180K</div>
              <div class="desc">estimated annual revenue recovered across 6 locations</div>
            </div>
            <blockquote>
              "Rolling out Praxis AI across all six offices took less than a week. The dashboard makes it easy to see which locations are performing and where to focus."
              <div class="cs-author">— Operations Director</div>
            </blockquote>
          </div>
          <div class="cs-card-footer">
            <a href="/pricing" class="btn btn-ink">Get started</a>
            <a href="/pricing" class="btn btn-ghost">See group pricing</a>
          </div>
        </div>

      </div><!-- /.cs-grid -->
    </div>
  </section>

  <!-- ========================= CTA ========================= -->
  <section class="cs-cta">
    <div class="wrap">
      <span class="eyebrow reveal">Your practice is next</span>
      <h2 class="display reveal">See what Praxis AI<br/>does for yours.</h2>
      <p class="reveal">Book a 20-minute demo and we'll show you exactly what results to expect based on your practice type and location.</p>
      <a href="/pricing" class="btn btn-ink reveal">Book a demo →</a>
    </div>
  </section>

<?php include '_inc/footer.php'; ?>
