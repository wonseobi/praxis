<?php
$page_title = 'Blog';
$page_desc  = 'Insights, guides, and news from the Praxis AI team — helping dental practices grow with AI.';
$page_styles = <<<'CSS'

    /* ===== Blog page ===== */
    .blog-hero {
      padding: 160px 0 100px;
      background: var(--ink);
      position: relative;
      overflow: hidden;
    }
    .blog-hero::after {
      content: "";
      position: absolute; inset: 0;
      background:
        radial-gradient(ellipse 55% 60% at 80% 35%, rgba(43,91,255,0.12), transparent 65%),
        radial-gradient(ellipse 40% 50% at 15% 80%, rgba(228,255,59,0.08), transparent 70%);
      pointer-events: none;
    }
    .blog-hero .wrap { position: relative; z-index: 1; }
    .blog-hero .eyebrow { color: rgba(249,247,245,0.50); }
    .blog-hero .eyebrow::before { background: rgba(249,247,245,0.50); opacity: 1; }
    .blog-hero h1 { margin: 20px 0 0; font-size: clamp(52px, 8vw, 108px); color: var(--cream-on-ink); }
    .blog-hero .lede {
      max-width: 560px;
      margin: 32px 0 0;
      font-size: 20px;
      line-height: 1.45;
      color: rgba(249,247,245,0.60);
    }

    /* Posts grid */
    .posts-section { padding: 100px 0; }
    .posts-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-top: 56px;
    }
    .post-card {
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
      background: var(--canvas);
      cursor: pointer;
      transition: border-color .2s, box-shadow .2s;
    }
    .post-card:hover { border-color: var(--line-strong); box-shadow: 0 4px 24px rgba(18,18,18,0.07); }
    .post-card.is-open { border-color: var(--voice); }
    .post-thumb {
      height: 180px;
      background: var(--canvas-2);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 40px;
      border-bottom: 1px solid var(--line);
      transition: background .2s;
    }
    .post-card.is-open .post-thumb { background: var(--voice-soft); }
    .post-card-body { padding: 24px; }
    .post-tag {
      display: inline-block;
      font-family: 'JetBrains Mono', monospace;
      font-size: 10px;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--voice);
      margin-bottom: 10px;
    }
    .post-card-body h3 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 700;
      font-size: 18px;
      letter-spacing: -0.02em;
      line-height: 1.25;
      margin: 0 0 10px;
    }
    .post-card-body .post-meta {
      font-size: 12px;
      color: var(--ink-faint);
      margin-bottom: 14px;
    }
    .post-card-body p { font-size: 14px; color: var(--ink-muted); line-height: 1.65; margin: 0 0 14px; }
    .read-link {
      font-size: 13px;
      font-weight: 500;
      color: var(--voice);
    }
    /* Expanded article */
    .post-article {
      display: none;
      padding: 0 24px 24px;
      border-top: 1px solid var(--line);
      margin-top: 0;
    }
    .post-card.is-open .post-article { display: block; }
    .post-article p {
      font-size: 14px;
      color: var(--ink-muted);
      line-height: 1.70;
      margin: 20px 0 16px;
    }
    .post-close {
      background: none;
      border: 1px solid var(--line);
      border-radius: 6px;
      padding: 6px 14px;
      font-size: 12px;
      color: var(--ink-muted);
      cursor: pointer;
      transition: border-color .2s, color .2s;
    }
    .post-close:hover { border-color: var(--line-strong); color: var(--ink); }

    /* CTA */
    .blog-cta {
      padding: 100px 0;
      background: var(--ink);
      text-align: center;
    }
    .blog-cta .eyebrow { color: rgba(249,247,245,0.45); }
    .blog-cta .eyebrow::before { background: rgba(249,247,245,0.45); opacity: 1; }
    .blog-cta h2 {
      font-family: 'Bricolage Grotesque', sans-serif;
      font-weight: 800;
      font-size: clamp(36px, 5vw, 64px);
      letter-spacing: -0.03em;
      line-height: 0.95;
      text-transform: uppercase;
      color: var(--cream-on-ink);
      margin: 20px 0 16px;
    }
    .blog-cta p { font-size: 18px; color: rgba(249,247,245,0.55); max-width: 440px; margin: 0 auto 36px; }

    @media (max-width: 960px) {
      .posts-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 560px) {
      .blog-hero { padding: 130px 0 72px; }
      .posts-grid { grid-template-columns: 1fr; }
    }
CSS;
include '_inc/head.php';
include '_inc/nav.php';
?>

  <!-- ========================= HERO ========================= -->
  <section class="blog-hero">
    <div class="wrap">
      <span class="eyebrow reveal">Blog</span>
      <h1 class="display reveal">Insights &amp;<br/>ideas.</h1>
      <p class="lede reveal">Guides, product updates, and industry thinking to help your dental practice grow.</p>
    </div>
  </section>

  <!-- ========================= POSTS ========================= -->
  <section class="posts-section">
    <div class="wrap">
      <span class="eyebrow reveal">Latest posts</span>

      <div class="posts-grid">

        <!-- Post 1 -->
        <div class="post-card reveal" onclick="togglePost(this)">
          <div class="post-thumb"></div>
          <div class="post-card-body">
            <span class="post-tag">Voice Agent</span>
            <h3>Why Your Practice Is Losing Patients After Hours</h3>
            <div class="post-meta">April 15, 2026 &nbsp;·&nbsp; 4 min read</div>
            <p>Missed calls are the #1 source of lost new-patient revenue for dental practices. Here's what the data says.</p>
            <span class="read-link">Read →</span>
          </div>
          <div class="post-article">
            <p>Studies show that over 60% of new dental patient calls go unanswered outside of business hours — and 85% of those callers never call back. Praxis AI's Voice Agent answers every call 24/7, books appointments directly into your PMS, and follows up with patients who didn't complete scheduling. Practices that deploy a voice AI typically recover 15–30 new patient appointments per month within the first 90 days.</p>
            <button class="post-close" onclick="event.stopPropagation(); togglePost(this.closest('.post-card'))">↑ Collapse</button>
          </div>
        </div>

        <!-- Post 2 -->
        <div class="post-card reveal" onclick="togglePost(this)">
          <div class="post-thumb"></div>
          <div class="post-card-body">
            <span class="post-tag">SEO Agent</span>
            <h3>The Local SEO Checklist Every Dental Practice Needs in 2026</h3>
            <div class="post-meta">April 8, 2026 &nbsp;·&nbsp; 6 min read</div>
            <p>Google's local pack drives more than half of new dental patient searches. Are you showing up — or sending patients to your competitors?</p>
            <span class="read-link">Read →</span>
          </div>
          <div class="post-article">
            <p>Ranking in Google's local 3-pack for searches like "dentist near me" can drive 40–70 new patient inquiries per month for a single-location practice. Praxis AI's SEO Agent automatically publishes geo-targeted service pages, optimizes your Google Business Profile, builds local citations, and monitors keyword rankings weekly — all without requiring any action from your front desk team.</p>
            <button class="post-close" onclick="event.stopPropagation(); togglePost(this.closest('.post-card'))">↑ Collapse</button>
          </div>
        </div>

        <!-- Post 3 -->
        <div class="post-card reveal" onclick="togglePost(this)">
          <div class="post-thumb"></div>
          <div class="post-card-body">
            <span class="post-tag">Smile Simulator</span>
            <h3>How AI Smile Previews Are Closing More Cosmetic Cases</h3>
            <div class="post-meta">March 28, 2026 &nbsp;·&nbsp; 5 min read</div>
            <p>Patients who see a simulation of their smile are 3× more likely to accept a cosmetic treatment plan on the same day.</p>
            <span class="read-link">Read →</span>
          </div>
          <div class="post-article">
            <p>The Praxis AI Smile Simulator lets patients upload a selfie and see a realistic AI-generated preview of veneers, whitening, or orthodontic results before committing to treatment. Practices using the simulator report a 3× lift in same-day case acceptance for cosmetic procedures and a significant reduction in the number of consultations needed to close a case — saving both the patient's and provider's time.</p>
            <button class="post-close" onclick="event.stopPropagation(); togglePost(this.closest('.post-card'))">↑ Collapse</button>
          </div>
        </div>

        <!-- Post 4 -->
        <div class="post-card reveal" onclick="togglePost(this)">
          <div class="post-thumb"></div>
          <div class="post-card-body">
            <span class="post-tag">Growth</span>
            <h3>From Single Location to DSO: How AI Scales With Your Practice</h3>
            <div class="post-meta">March 18, 2026 &nbsp;·&nbsp; 7 min read</div>
            <p>Dental groups using centralized AI infrastructure grow faster, spend less on staffing, and deliver a more consistent patient experience.</p>
            <span class="read-link">Read →</span>
          </div>
          <div class="post-article">
            <p>Multi-location dental groups that deploy Praxis AI across all locations benefit from a single dashboard to monitor call volumes, SEO rankings, and case acceptance rates by location. Group administrators can configure brand guidelines and scripts once and push them across every location instantly — eliminating the inconsistency that typically comes with rapid expansion and reducing the administrative overhead of managing multiple front desk teams.</p>
            <button class="post-close" onclick="event.stopPropagation(); togglePost(this.closest('.post-card'))">↑ Collapse</button>
          </div>
        </div>

        <!-- Post 5 -->
        <div class="post-card reveal" onclick="togglePost(this)">
          <div class="post-thumb"></div>
          <div class="post-card-body">
            <span class="post-tag">Compliance</span>
            <h3>HIPAA and AI: What Dental Practices Need to Know</h3>
            <div class="post-meta">March 5, 2026 &nbsp;·&nbsp; 5 min read</div>
            <p>Using AI tools in a healthcare setting isn't inherently risky — but it does require the right infrastructure and agreements in place.</p>
            <span class="read-link">Read →</span>
          </div>
          <div class="post-article">
            <p>Any AI vendor that handles protected health information (PHI) on behalf of a dental practice must sign a Business Associate Agreement (BAA) and operate on HIPAA-compliant infrastructure. Praxis AI includes a BAA with every plan, encrypts all data at rest with AES-256 and in transit with TLS 1.2+, and maintains a SOC 2 Type II audit program. Our call recordings and AI transcripts are stored for 90 days by default, with configurable shorter retention available in account settings.</p>
            <button class="post-close" onclick="event.stopPropagation(); togglePost(this.closest('.post-card'))">↑ Collapse</button>
          </div>
        </div>

        <!-- Post 6 -->
        <div class="post-card reveal" onclick="togglePost(this)">
          <div class="post-thumb"></div>
          <div class="post-card-body">
            <span class="post-tag">Product</span>
            <h3>Introducing the Praxis AI Practice Dashboard</h3>
            <div class="post-meta">February 20, 2026 &nbsp;·&nbsp; 3 min read</div>
            <p>One place to see your call volume, SEO rankings, and smile simulation conversions — with weekly email digests included.</p>
            <span class="read-link">Read →</span>
          </div>
          <div class="post-article">
            <p>The Praxis AI dashboard gives practice owners and office managers a unified view of performance across all three AI agents. See how many calls were answered, how many appointments were booked, which keywords you rank for, and how many smile simulations converted to consultations — all in one place. Weekly digest emails surface the most important metrics automatically so you stay informed without logging in every day.</p>
            <button class="post-close" onclick="event.stopPropagation(); togglePost(this.closest('.post-card'))">↑ Collapse</button>
          </div>
        </div>

      </div><!-- /.posts-grid -->
    </div>
  </section>

  <!-- ========================= CTA ========================= -->
  <section class="blog-cta">
    <div class="wrap">
      <span class="eyebrow reveal">Ready to grow?</span>
      <h2 class="display reveal">See it in<br/>action.</h2>
      <p class="reveal">Book a 20-minute demo and see exactly how Praxis AI works for your practice.</p>
      <a href="/pricing" class="btn btn-cream reveal">Book a demo →</a>
    </div>
  </section>

  <script>
    function togglePost(card) {
      const isOpen = card.classList.contains('is-open');
      document.querySelectorAll('.post-card.is-open').forEach(c => c.classList.remove('is-open'));
      if (!isOpen) { card.classList.add('is-open'); }
    }
  </script>

<?php include '_inc/footer.php'; ?>
