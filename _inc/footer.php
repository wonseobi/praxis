  <!-- ========================= FOOTER ========================= -->
  <footer class="site">
    <div class="wrap">
      <div class="foot-grid">
        <div class="foot-brand">
          <a href="/" class="nav-logo" aria-label="Praxis AI">
            <img src="/images/logo.svg" alt="Praxis AI">
          </a>
        </div>
        <div class="foot-col">
          <h5>Product</h5>
          <a href="/voice-agent">Voice Agent</a>
          <a href="/seo-agent">SEO Agent</a>
          <a href="/smile-simulator">Smile Simulator</a>
          <a href="/pricing">Pricing</a>
        </div>
        <div class="foot-col">
          <h5>Company</h5>
          <a href="/about">About</a>
          <a href="/careers">Careers</a>
          <a href="/customers">Customers</a>
          <a href="/press">Press</a>
        </div>
        <div class="foot-col">
          <h5>Resources</h5>
          <a href="/blog">Blog</a>
          <a href="/case-studies">Case studies</a>
          <a href="/security">Security</a>
          <a href="/changelog">Changelog</a>
        </div>
        <div class="foot-col">
          <h5>Legal</h5>
          <a href="/privacy">Privacy</a>
          <a href="/terms">Terms</a>
          <a href="/baa">BAA</a>
          <a href="/hipaa">HIPAA</a>
        </div>
      </div>
      <div class="foot-bottom">
        <div>© 2026 Praxis AI, Inc.</div>
        <div>Miami, FL</div>
      </div>
    </div>
  </footer>

  <script>
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) { e.target.classList.add('is-visible'); io.unobserve(e.target); }
      });
    }, { threshold: 0.08 });
    document.querySelectorAll('.reveal').forEach(el => io.observe(el));
  </script>
</body>
</html>
