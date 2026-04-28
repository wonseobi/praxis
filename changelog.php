<?php
$page_title = 'Changelog';
$page_desc  = 'Product updates, new features, and improvements to Praxis AI — Voice Agent, SEO Agent, and Smile Simulator.';
$page_styles = <<<'CSS'

    /* ===== Changelog page ===== */
    .cl-hero {
      padding: 160px 0 100px;
      background: var(--ink);
      position: relative;
      overflow: hidden;
    }
    .cl-hero::after {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 50% 55% at 80% 35%, rgba(228,255,59,0.10), transparent 65%),
        radial-gradient(ellipse 40% 45% at 15% 80%, rgba(43,91,255,0.10), transparent 70%);
      pointer-events: none;
    }
    .cl-hero .wrap { position: relative; z-index: 1; }
    .cl-hero .eyebrow { color: rgba(249,247,245,0.50); }
    .cl-hero .eyebrow::before { background: rgba(249,247,245,0.50); opacity: 1; }
    .cl-hero h1 { margin: 20px 0 0; font-size: clamp(52px, 8vw, 108px); color: var(--cream-on-ink); }
    .cl-hero .lede {
      max-width: 540px;
      margin: 32px 0 0;
      font-size: 20px;
      line-height: 1.45;
      color: rgba(249,247,245,0.60);
    }

    /* Entries */
    .cl-section { padding: 100px 0; }
    .cl-layout {
      display: grid;
      grid-template-columns: 200px 1fr;
      gap: 0 56px;
      max-width: 900px;
    }
    .cl-date-col { padding-top: 4px; }
    .cl-date {
      font-family: 'JetBrains Mono', monospace;
      font-size: 12px;
      letter-spacing: 0.12em;
      color: var(--ink-faint);
      text-transform: uppercase;
      position: sticky;
      top: 100px;
    }
    .cl-entry {
      padding-bottom: 72px;
      border-left: 2px solid var(--line);
      padding-left: 32px;
      position: relative;
    }
    .cl-entry::before {
      content: "";
      position: absolute;
      left: -5px;
      top: 6px;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--voice);
    }
    .cl-version {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      letter-spacing: 0.16em;
      color: var(--voice);
      text-transform: uppercase;
      margin-bottom: 10px;
    }
    .cl-entry h3 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 700;
      font-size: 22px;
      letter-spacing: -0.02em;
      margin: 0 0 16px;
    }
    .cl-entry p { font-size: 15px; color: var(--ink-muted); line-height: 1.70; margin-bottom: 16px; }
    .cl-entry p:last-of-type { margin-bottom: 0; }
    .change-list { list-style: none; padding: 0; margin: 16px 0; display: flex; flex-direction: column; gap: 10px; }
    .change-list li {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      font-size: 14px;
      color: var(--ink-muted);
      line-height: 1.55;
    }
    .change-tag {
      font-family: 'JetBrains Mono', monospace;
      font-size: 9px;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      padding: 3px 7px;
      border-radius: 4px;
      flex-shrink: 0;
      margin-top: 1px;
    }
    .change-tag.new { background: rgba(43,91,255,0.10); color: var(--voice); }
    .change-tag.imp { background: rgba(18,18,18,0.06); color: var(--ink-muted); }
    .change-tag.fix { background: rgba(255,106,0,0.08); color: var(--seo); }

    /* CTA */
    .cl-cta { padding: 100px 0; background: var(--canvas-2); }
    .cl-cta h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 5vw, 64px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      margin: 20px 0 16px;
    }
    .cl-cta p { font-size: 18px; color: var(--ink-muted); max-width: 440px; margin: 0 0 36px; }

    @media (max-width: 760px) {
      .cl-layout { grid-template-columns: 1fr; gap: 0; }
      .cl-date-col { padding-bottom: 12px; }
      .cl-date { position: static; }
    }
    @media (max-width: 480px) {
      .cl-hero { padding: 130px 0 72px; }
    }
CSS;
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= HERO ========================= -->
  <section class="cl-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Changelog</span>
      <h1 class="display reveal">What's<br/>new.</h1>
      <p class="lede reveal">Every product update, improvement, and fix — in one place. We ship fast and document everything.</p>
    </div>
  </section>

  <!-- ========================= ENTRIES ========================= -->
  <section class="cl-section">
    <div class="wrap">

      <!-- April 2026 -->
      <div class="cl-layout reveal">
        <div class="cl-date-col">
          <div class="cl-date">April 2026</div>
        </div>
        <div>

          <div class="cl-entry">
            <div class="cl-version">v1.4.0</div>
            <h3>Voice Agent: Voicemail Transcription & Smart Callbacks</h3>
            <p>The Voice Agent can now transcribe voicemails left outside of business hours and automatically flag patients who need callbacks — directly in your PMS.</p>
            <ul class="change-list">
              <li><span class="change-tag new">New</span> Voicemail transcription with patient intent detection</li>
              <li><span class="change-tag new">New</span> Smart callback queue visible in the practice dashboard</li>
              <li><span class="change-tag imp">Improved</span> Spanish-language call handling accuracy (+12%)</li>
              <li><span class="change-tag fix">Fix</span> Resolved rare issue with Eaglesoft appointment sync</li>
            </ul>
          </div>

          <div class="cl-entry">
            <div class="cl-version">v1.3.5</div>
            <h3>SEO Agent: Google Business Profile Automation</h3>
            <p>The SEO Agent now manages your Google Business Profile automatically — publishing weekly posts, updating hours, responding to common Q&As, and flagging review alerts.</p>
            <ul class="change-list">
              <li><span class="change-tag new">New</span> Automated weekly Google Business Profile posts</li>
              <li><span class="change-tag new">New</span> Review alert notifications via email and SMS</li>
              <li><span class="change-tag imp">Improved</span> Local citation builder now covers 80+ directories</li>
            </ul>
          </div>

        </div>
      </div>

      <!-- March 2026 -->
      <div class="cl-layout reveal">
        <div class="cl-date-col">
          <div class="cl-date">March 2026</div>
        </div>
        <div>

          <div class="cl-entry">
            <div class="cl-version">v1.3.0</div>
            <h3>Smile Simulator: Before/After Share Links</h3>
            <p>Patients can now share their smile simulation results via a private link — making it easy to consult with family before booking a consultation.</p>
            <ul class="change-list">
              <li><span class="change-tag new">New</span> Private share link generation for patient simulations</li>
              <li><span class="change-tag new">New</span> Embed widget for practice website (iframe + script options)</li>
              <li><span class="change-tag imp">Improved</span> Simulation rendering quality for darker skin tones</li>
              <li><span class="change-tag fix">Fix</span> Fixed mobile camera upload on Safari iOS 17</li>
            </ul>
          </div>

          <div class="cl-entry">
            <div class="cl-version">v1.2.8</div>
            <h3>Dashboard: Multi-Location View & Weekly Digests</h3>
            <p>Group practices can now view performance metrics across all locations in a single unified dashboard view, with weekly digest emails per location.</p>
            <ul class="change-list">
              <li><span class="change-tag new">New</span> Multi-location unified dashboard</li>
              <li><span class="change-tag new">New</span> Weekly performance digest emails per location</li>
              <li><span class="change-tag imp">Improved</span> Call volume chart granularity (hourly breakdown)</li>
            </ul>
          </div>

        </div>
      </div>

      <!-- February 2026 -->
      <div class="cl-layout reveal">
        <div class="cl-date-col">
          <div class="cl-date">February 2026</div>
        </div>
        <div>

          <div class="cl-entry">
            <div class="cl-version">v1.2.0</div>
            <h3>Launch: Curve Dental & Denticon Integrations</h3>
            <p>Praxis AI now natively integrates with Curve Dental and Denticon, bringing our total PMS integrations to eight.</p>
            <ul class="change-list">
              <li><span class="change-tag new">New</span> Curve Dental two-way sync (appointments, patient records)</li>
              <li><span class="change-tag new">New</span> Denticon two-way sync (appointments, patient records)</li>
              <li><span class="change-tag imp">Improved</span> Onboarding flow — average setup time now under 20 minutes</li>
              <li><span class="change-tag fix">Fix</span> Corrected timezone handling for Mountain Time practices</li>
            </ul>
          </div>

        </div>
      </div>

      <!-- January 2026 -->
      <div class="cl-layout reveal">
        <div class="cl-date-col">
          <div class="cl-date">January 2026</div>
        </div>
        <div>

          <div class="cl-entry">
            <div class="cl-version">v1.0.0</div>
            <h3>Praxis AI Launches</h3>
            <p>We launched Praxis AI with three core products: Voice Agent, SEO Agent, and Smile Simulator — integrated on a single HIPAA-compliant platform for dental practices.</p>
            <ul class="change-list">
              <li><span class="change-tag new">New</span> Voice Agent with 24/7 answering and PMS booking</li>
              <li><span class="change-tag new">New</span> SEO Agent with local keyword targeting and citation building</li>
              <li><span class="change-tag new">New</span> Smile Simulator with AI-generated cosmetic previews</li>
              <li><span class="change-tag new">New</span> Integrations: Dentrix, Open Dental, Eaglesoft, Dolphin</li>
            </ul>
          </div>

        </div>
      </div>

    </div>
  </section>

  <!-- ========================= CTA ========================= -->
  <section class="cl-cta">
    <div class="wrap">
      <span class="eyebrow reveal">Stay current</span>
      <h2 class="display reveal">Try every<br/>new feature.</h2>
      <p class="reveal">All updates are automatically available to every Praxis AI customer — no manual upgrades required.</p>
      <a href="/pricing" class="btn btn-ink reveal">Book a demo →</a>
    </div>
  </section>

<?php include '_inc/footer.php'; ?>
