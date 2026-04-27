<?php
$page_title = 'Pricing';
$page_desc  = 'Simple, month-to-month pricing for Praxis AI. One plan includes all three agents — Voice, SEO, and Smile Simulator. No setup fees, no contracts.';
$page_styles = <<<'CSS'

    /* ===== Pricing page ===== */
    .pricing-hero {
      padding: 160px 0 80px;
      background: var(--ink);
      position: relative;
      overflow: hidden;
    }
    .pricing-hero::after {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 50% 60% at 75% 40%, rgba(43,91,255,0.14), transparent 65%),
        radial-gradient(ellipse 40% 50% at 25% 75%, rgba(255,79,122,0.10), transparent 70%);
      pointer-events: none;
    }
    .pricing-hero .wrap { position: relative; z-index: 1; }
    .pricing-hero .eyebrow { color: rgba(249,247,245,0.50); }
    .pricing-hero .eyebrow::before { background: rgba(249,247,245,0.50); opacity: 1; }
    .pricing-hero h1 { margin: 20px 0 0; font-size: clamp(52px, 8vw, 100px); color: var(--cream-on-ink); }
    .pricing-hero .sub {
      max-width: 560px;
      margin-top: 24px;
      font-size: 18px;
      color: rgba(249,247,245,0.55);
      line-height: 1.5;
    }

    /* Tiers */
    .tiers-section { padding: 80px 0 100px; }
    .tiers {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-top: 56px;
    }
    .tier {
      border: 1px solid var(--line);
      border-radius: 14px;
      padding: 36px 32px;
      background: var(--canvas);
      display: flex;
      flex-direction: column;
      gap: 0;
      transition: box-shadow .25s ease;
    }
    .tier:hover { box-shadow: 0 8px 32px -8px rgba(18,18,18,0.10); }
    .tier.featured {
      border-color: var(--ink);
      background: var(--ink);
      color: var(--cream-on-ink);
      position: relative;
    }
    .tier-name {
      font-family: 'JetBrains Mono', monospace;
      font-size: 11px;
      font-weight: 500;
      letter-spacing: 0.2em;
      text-transform: uppercase;
      color: var(--ink-faint);
      display: flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 20px;
    }
    .tier.featured .tier-name { color: rgba(249,247,245,0.45); }
    .tier-badge {
      background: var(--mark);
      color: var(--ink);
      font-size: 10px;
      font-weight: 700;
      padding: 3px 8px;
      border-radius: 999px;
      letter-spacing: 0.1em;
    }
    .price {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: 56px;
      letter-spacing: -0.04em;
      line-height: 1;
      color: var(--ink);
    }
    .tier.featured .price { color: var(--cream-on-ink); }
    .per {
      font-size: 13px;
      color: var(--ink-faint);
      margin-top: 6px;
      margin-bottom: 24px;
    }
    .tier.featured .per { color: rgba(249,247,245,0.40); }
    .tier-desc {
      font-size: 14.5px;
      color: var(--ink-muted);
      line-height: 1.55;
      margin: 0 0 28px;
      padding-bottom: 28px;
      border-bottom: 1px solid var(--line);
    }
    .tier.featured .tier-desc { color: rgba(249,247,245,0.60); border-color: rgba(249,247,245,0.10); }
    .tier ul {
      list-style: none;
      padding: 0;
      margin: 0 0 32px;
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 12px;
    }
    .tier ul li {
      font-size: 14.5px;
      color: var(--ink-muted);
      display: flex;
      align-items: flex-start;
      gap: 10px;
      line-height: 1.4;
    }
    .tier.featured ul li { color: rgba(249,247,245,0.65); }
    .tier ul li::before {
      content: "✓";
      color: var(--voice);
      font-weight: 700;
      flex-shrink: 0;
    }
    .tier.featured ul li::before { color: var(--mark); }
    .tier .btn { width: 100%; justify-content: center; margin-top: auto; }
    .tier .btn-ghost { border-color: var(--line-strong); }
    .tier.featured .btn-cream { background: var(--canvas); color: var(--ink); border: none; }
    .tier.featured .btn-cream:hover { background: var(--canvas-2); }

    /* What's included */
    .included-section { padding: 80px 0 100px; background: var(--canvas-2); }
    .included-section h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800; font-size: clamp(36px,4.5vw,56px);
      letter-spacing: -0.03em; line-height: 0.95; text-transform: uppercase;
      margin: 20px 0 52px;
    }
    .included-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1px; background: var(--line); border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
    .included-card { background: var(--canvas-2); padding: 32px 28px; }
    .included-card .accent {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px; letter-spacing: 0.18em; text-transform: uppercase;
      font-weight: 500;
      margin-bottom: 16px;
    }
    .included-card.voice .accent { color: var(--voice); }
    .included-card.seo   .accent { color: var(--seo);   }
    .included-card.smile .accent { color: var(--smile);  }
    .included-card h4 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 700; font-size: 20px; letter-spacing: -0.02em; margin: 0 0 16px; }
    .included-card ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; }
    .included-card ul li { font-size: 14px; color: var(--ink-muted); display: flex; gap: 8px; align-items: flex-start; }
    .included-card ul li::before { content: "→"; flex-shrink: 0; }
    .included-card.voice ul li::before { color: var(--voice); }
    .included-card.seo   ul li::before { color: var(--seo);   }
    .included-card.smile ul li::before { color: var(--smile);  }

    /* FAQ */
    .faq-section { padding: 80px 0 100px; }
    .faq-section h2 { font-family: 'Bricolage Grotesque', sans-serif; font-weight: 400; font-size: clamp(36px,5vw,64px); letter-spacing: -0.025em; text-transform: uppercase; line-height: 1.0; margin: 20px 0 52px; }
    .faq-list { max-width: 720px; display: flex; flex-direction: column; }
    details {
      border-bottom: 1px solid var(--line);
    }
    summary {
      padding: 20px 0;
      font-size: 16px;
      font-weight: 500;
      cursor: pointer;
      list-style: none;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
    }
    summary::-webkit-details-marker { display: none; }
    summary::after {
      content: "+";
      font-size: 20px;
      font-weight: 300;
      color: var(--ink-faint);
      flex-shrink: 0;
      transition: transform .2s;
    }
    details[open] summary::after { transform: rotate(45deg); }
    details p { margin: 0 0 20px; color: var(--ink-muted); font-size: 15px; line-height: 1.65; max-width: 640px; }

    /* CTA */
    .pricing-cta {
      padding: 100px 0;
      background: var(--ink);
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .pricing-cta::after {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 60% 70% at 50% 50%, rgba(43,91,255,0.12), transparent 70%);
      pointer-events: none;
    }
    .pricing-cta .wrap { position: relative; z-index: 1; }
    .pricing-cta .eyebrow { color: rgba(249,247,245,0.45); }
    .pricing-cta .eyebrow::before { background: rgba(249,247,245,0.45); opacity: 1; }
    .pricing-cta h2 { font-size: clamp(36px,5vw,72px); letter-spacing: -0.03em; line-height: 0.95; color: var(--cream-on-ink); margin: 16px 0 32px; }
    .pricing-cta .cta-btns { display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }

    @media (max-width: 960px) {
      .tiers { grid-template-columns: 1fr; max-width: 480px; margin-left: auto; margin-right: auto; }
      .included-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 480px) {
      .pricing-hero { padding: 130px 0 56px; }
      .tiers { max-width: 100%; }
    }
CSS;
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= HERO ========================= -->
  <section class="pricing-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Pricing</span>
      <h1 class="display reveal">Pick the pack<br/>that fits.</h1>
      <p class="sub reveal">Month-to-month, per location. No per-seat games, no mid-contract price hikes, no mystery enterprise quote. Cancel any time with 30 days' notice.</p>
    </div>
  </section>

  <!-- ========================= TIERS ========================= -->
  <section class="tiers-section">
    <div class="wrap">
      <div class="tiers reveal">

        <div class="tier">
          <span class="tier-name">Starter</span>
          <div class="price">$247</div>
          <div class="per">per location · per month</div>
          <p class="tier-desc">Pick one agent. For practices that want to try AI on a single problem first.</p>
          <ul>
            <li>Choose <strong>one</strong> agent:</li>
            <li>SEO Agent — 1 market, 5 blog tokens/month</li>
            <li>Voice Agent — 250 tokens/month</li>
            <li>Smile Simulator — 75 tokens/month</li>
            <li>Email support</li>
          </ul>
          <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ghost">Start with Starter <span class="arr">→</span></a>
        </div>

        <div class="tier featured">
          <span class="tier-name">Practice <span class="tier-badge">Most popular</span></span>
          <div class="price">$497</div>
          <div class="per">per location · per month</div>
          <p class="tier-desc">All three agents. What most of our customers run — calls, site, and consults covered.</p>
          <ul>
            <li>All three agents included</li>
            <li>SEO Agent — 10 blog tokens/month</li>
            <li>Voice Agent — 500 tokens/month</li>
            <li>Smile Simulator — 100 tokens/month</li>
            <li>Priority support &amp; quarterly reviews</li>
          </ul>
          <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-cream">Book a demo <span class="arr">→</span></a>
        </div>

        <div class="tier">
          <span class="tier-name">Scale</span>
          <div class="price">$997</div>
          <div class="per">per location · per month</div>
          <p class="tier-desc">For growing practices and multi-location groups that need serious throughput.</p>
          <ul>
            <li>All three agents included</li>
            <li>SEO Agent — 20 blog tokens/month</li>
            <li>Voice Agent — 1,000 tokens/month</li>
            <li>Smile Simulator — 200 tokens/month</li>
            <li>Dedicated AI account team</li>
          </ul>
          <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ghost">Talk to sales <span class="arr">→</span></a>
        </div>

      </div>
    </div>
  </section>

  <!-- ========================= WHAT'S INCLUDED ========================= -->
  <section class="included-section">
    <div class="wrap">
      <span class="eyebrow reveal">What you get</span>
      <h2 class="display reveal">Every agent.<br/>Every plan.</h2>
      <div class="included-grid reveal">

        <div class="included-card voice">
          <div class="accent">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 3v18"/><path d="M8 6v12"/><path d="M4 9v6"/><path d="M16 6v12"/><path d="M20 9v6"/></svg>
            Voice Agent
          </div>
          <h4>Inbound &amp; Outbound Calls</h4>
          <ul>
            <li>24/7 inbound call handling</li>
            <li>Real-time PMS scheduling</li>
            <li>SMS appointment confirmations</li>
            <li>After-hours intake &amp; rescheduling</li>
            <li>Full call transcripts &amp; smart escalation</li>
            <li>HIPAA-compliant with BAA included</li>
          </ul>
        </div>

        <div class="included-card seo">
          <div class="accent">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="6"/><path d="m20 20-4.35-4.35"/></svg>
            SEO Agent
          </div>
          <h4>Search &amp; Content Growth</h4>
          <ul>
            <li>Daily site audit &amp; technical fixes</li>
            <li>Treatment &amp; location pages written and published</li>
            <li>Review replies drafted for your approval</li>
            <li>Keyword rank tracking by location</li>
            <li>Internal linking &amp; schema markup</li>
            <li>Weekly performance digest</li>
          </ul>
        </div>

        <div class="included-card smile">
          <div class="accent">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 10c0 3 3 7 8 7s8-4 8-7-2-5-4-5-3 2-4 2-2-2-4-2-4 2-4 5z"/><path d="M9 13c.8 1 2 1.5 3 1.5s2.2-.5 3-1.5"/></svg>
            Smile Simulator
          </div>
          <h4>Case Acceptance Tool</h4>
          <ul>
            <li>Aligners, veneers, whitening, implants</li>
            <li>Results in under 10 seconds</li>
            <li>SMS &amp; email share built in</li>
            <li>Digital consent &amp; disclaimers</li>
            <li>CRM &amp; scheduler integration</li>
            <li>HIPAA-compliant image handling</li>
          </ul>
        </div>

      </div>
    </div>
  </section>

  <!-- ========================= FAQ ========================= -->
  <section class="faq-section">
    <div class="wrap">
      <span class="eyebrow reveal">Questions</span>
      <h2 class="display-light reveal">Things practices<br/>ask us.</h2>
      <div class="faq-list reveal">
        <details>
          <summary>How long does onboarding really take?</summary>
          <p>Most practices go live in less than a week. We handle the connection to your PMS and phones, calibrate the voice, and you approve before anything ships.</p>
        </details>
        <details>
          <summary>Does Praxis replace my front desk?</summary>
          <p>No. Praxis handles the calls humans shouldn't need to — rescheduling, insurance questions, after-hours intake — so your team spends their energy on patients in the chair.</p>
        </details>
        <details>
          <summary>What about HIPAA?</summary>
          <p>Every agent runs on HIPAA-compliant infrastructure and we sign a BAA by default. Call recordings, transcripts, and patient data are encrypted at rest and in transit. <a href="/hipaa.php">Read our full HIPAA compliance overview →</a></p>
        </details>
        <details>
          <summary>Can I buy just one agent?</summary>
          <p>The Starter plan lets you pick one agent to begin with. That said, the three agents are designed to work together — a call answered by Voice ends up in SEO's content priorities, and a Smile Simulator case books into the schedule Voice is managing. The Practice plan gets you all three for the best compounding effect.</p>
        </details>
        <details>
          <summary>What PMS systems do you support?</summary>
          <p>Dentrix, Open Dental, Eaglesoft, Curve Dental, Denticon, Carestream, Dolphin, and Practice-Web today. New integrations ship roughly every 6 weeks.</p>
        </details>
        <details>
          <summary>Is there a contract?</summary>
          <p>Month-to-month, 30-day cancellation. No setup fees. We think your results should keep you, not the paperwork.</p>
        </details>
        <details>
          <summary>Do you work with multi-location practices?</summary>
          <p>Yes — pricing is per location per month. Groups with 5+ locations get a dedicated account team and can request a custom quote at <a href="mailto:sales@itspraxis.ai">sales@itspraxis.ai</a>.</p>
        </details>
      </div>
    </div>
  </section>

  <!-- ========================= CTA ========================= -->
  <section class="pricing-cta">
    <div class="wrap">
      <span class="eyebrow">Ready when you are</span>
      <h2 class="display">See what Praxis<br/>does for a practice<br/>like yours.</h2>
      <div class="cta-btns">
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-cream">Book a demo <span class="arr">→</span></a>
        <a href="https://api.leadconnectorhq.com/widget/booking/saM28Rl1A9KH4KkDgY8d" target="_blank" class="btn btn-ghost-on-ink" style="border-color:rgba(249,247,245,0.22);color:var(--cream-on-ink);">Talk to sales</a>
      </div>
    </div>
  </section>

<?php include '_inc/footer.php'; ?>
