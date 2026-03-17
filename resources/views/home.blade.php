@extends('layouts.app')
@section('title', 'Builder Ops — Website Audit Agency')
@section('content')

<!-- ==============================
     NAVIGATION
============================== -->
<header role="banner">
  <nav id="navbar" aria-label="Main navigation">
    <div class="nav-inner">
      <a href="/" class="nav-logo" aria-label="Builder Ops Home">
        <div class="nav-logo-icon" aria-hidden="true">BO</div>
        <span class="nav-logo-text">Builder<span>Ops</span></span>
      </a>
      <ul class="nav-links" role="list">
        <li><a href="#process">How It Works</a></li>
        <li><a href="#services">Services</a></li>
        <li><a href="#seo-performance">SEO & Performance</a></li>
        <li><a href="#pricing">Pricing</a></li>
        <li><a href="#testimonials">Results</a></li>
      </ul>
      <div class="nav-actions">
        <span class="nav-audit-badge">Free Audit</span>
        <a href="#cta-section" class="btn btn-primary">Get Free Audit <span class="arrow">→</span></a>
      </div>
    </div>
  </nav>
</header>

<main id="main-content">

<!-- ==============================
     HERO
============================== -->
<section id="hero" aria-labelledby="hero-heading">
  <div class="hero-bg" aria-hidden="true">
    <div class="hero-grid"></div>
    <div class="hero-glow-1"></div>
    <div class="hero-glow-2"></div>
  </div>
  <div class="hero-inner">
    <div class="hero-left">
      <div class="hero-badge">
        <div class="badge"><span class="dot"></span>Website Audit &amp; Development Agency</div>
      </div>
      <h1 id="hero-heading" class="h-display hero-title">
        <span class="line">Your website is</span>
        <span class="line"><em class="text-gradient">losing customers</em></span>
        <span class="line">right now.</span>
      </h1>
      <p class="hero-sub">
        Builder Ops finds every error, performance failure, and UX problem on your website — then contacts you directly with a full fix plan. Zero errors. Zero guesswork.
      </p>
      <div class="hero-actions">
        <a href="#cta-section" class="btn btn-primary btn-lg">Get Free Audit <span class="arrow">→</span></a>
        <a href="#process" class="btn btn-outline btn-lg">See How It Works</a>
      </div>
      <div class="hero-trust">
        <div class="trust-item"><div class="trust-icon">✓</div>No credit card</div>
        <div class="trust-item"><div class="trust-icon">⚡</div>24-hour report</div>
        <div class="trust-item"><div class="trust-icon">🔒</div>100% confidential</div>
      </div>
    </div>
    <div class="hero-right" aria-hidden="true">
      <div style="position:relative;">
        <div class="float-badge float-badge-1">
          <div class="fb-icon green">✅</div>
          <div class="fb-text"><strong>Audit Complete</strong><span>12 issues found — report ready</span></div>
        </div>
        <div class="dashboard-card">
          <div class="dashboard-header">
            <div class="dh-left">
              <div class="dh-dots"><div class="dh-dot"></div><div class="dh-dot"></div><div class="dh-dot"></div></div>
              <span class="dh-title">BuilderOps Audit Engine v3.1</span>
            </div>
            <span class="dh-status">Live Scanning</span>
          </div>
          <div class="dashboard-body">
            <div class="db-url-bar">
              <span class="db-url-icon">🌐</span>
              <span class="db-url-text">yoursite.com — scanning 47 pages…</span>
              <span class="db-url-tag">In Progress</span>
            </div>
            <div class="db-score-row">
              <div class="score-ring">
                <svg width="68" height="68" viewBox="0 0 68 68">
                  <circle cx="34" cy="34" r="28" fill="none" stroke="#fee2e2" stroke-width="6"/>
                  <circle cx="34" cy="34" r="28" fill="none" stroke="#ef4444" stroke-width="6" stroke-dasharray="175.9" stroke-dashoffset="123" stroke-linecap="round"/>
                </svg>
                <div class="score-ring-num">38</div>
              </div>
              <div class="db-score-info">
                <h4>Health Score: Critical</h4>
                <p>Multiple high-priority issues detected</p>
                <div class="db-score-bars">
                  <div class="score-bar bad"></div><div class="score-bar bad"></div>
                  <div class="score-bar warn"></div><div class="score-bar ok"></div><div class="score-bar ok"></div>
                </div>
              </div>
            </div>
            <div class="db-issues">
              <div class="db-issue critical"><span class="issue-icon">⛔</span><span class="issue-label">Contact form — 500 server error</span><span class="issue-sev">Critical</span></div>
              <div class="db-issue critical"><span class="issue-icon">⛔</span><span class="issue-label">LCP: 7.8s — fails Core Web Vitals</span><span class="issue-sev">Critical</span></div>
              <div class="db-issue warning"><span class="issue-icon">⚠️</span><span class="issue-label">No SSL on 4 internal pages</span><span class="issue-sev">Warning</span></div>
              <div class="db-issue warning"><span class="issue-icon">⚠️</span><span class="issue-label">17 pages missing meta descriptions</span><span class="issue-sev">Warning</span></div>
              <div class="db-issue info"><span class="issue-icon">ℹ️</span><span class="issue-label">No schema markup found</span><span class="issue-sev">Improve</span></div>
            </div>
          </div>
          <div class="db-footer">
            <p class="db-footer-text">Report ready — 12 issues across 5 categories</p>
            <button class="db-footer-btn" type="button">View Full Report →</button>
          </div>
        </div>
        <div class="float-badge float-badge-2">
          <div class="fb-icon blue">📈</div>
          <div class="fb-text"><strong>+147% more leads</strong><span>After fixing critical errors</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS BAR -->
<div class="hero-stats-bar">
  <div class="stats-inner">
    <div class="stat-box"><div class="stat-number" data-target="340" data-suffix="+">0+</div><div class="stat-label">Sites Audited</div></div>
    <div class="stat-box"><div class="stat-number" data-target="94" data-suffix="%">0%</div><div class="stat-label">Client Retention Rate</div></div>
    <div class="stat-box"><div class="stat-number" data-target="2400" data-suffix="+">0+</div><div class="stat-label">Errors Fixed</div></div>
    <div class="stat-box"><div class="stat-number" data-target="48" data-suffix="hr">0hr</div><div class="stat-label">Avg. Report Delivery</div></div>
  </div>
</div>

<!-- TICKER -->
<div class="ticker-wrap" aria-hidden="true">
  <div class="ticker-track">
    <span class="ticker-item">Broken Contact Forms</span><span class="ticker-item">Slow Core Web Vitals</span>
    <span class="ticker-item">Missing SSL Certificates</span><span class="ticker-item">404 Dead Links</span>
    <span class="ticker-item">Poor Mobile UX</span><span class="ticker-item">No Schema Markup</span>
    <span class="ticker-item">Missing Meta Tags</span><span class="ticker-item">PHP Security Vulnerabilities</span>
    <span class="ticker-item">Broken Contact Forms</span><span class="ticker-item">Slow Core Web Vitals</span>
    <span class="ticker-item">Missing SSL Certificates</span><span class="ticker-item">404 Dead Links</span>
    <span class="ticker-item">Poor Mobile UX</span><span class="ticker-item">No Schema Markup</span>
    <span class="ticker-item">Missing Meta Tags</span><span class="ticker-item">PHP Security Vulnerabilities</span>
  </div>
</div>

<!-- ==============================
     PROCESS
============================== -->
<section id="process" class="section-pad" aria-labelledby="process-heading">
  <div class="container">
    <div class="process-header reveal">
      <div class="badge"><span class="dot"></span>How It Works</div>
      <h2 id="process-heading" class="h-section" style="margin-top:1.25rem;">From <span class="text-blue">broken</span> to converting<br>in four clear steps</h2>
      <p>We handle everything — from finding your website to fixing it and managing it long-term.</p>
    </div>
    <div class="process-steps">
      <div class="process-line" aria-hidden="true"></div>
      <div class="process-step reveal">
        <div class="step-icon-wrap"><div class="step-num">1</div>🔍</div>
        <h3>We Discover</h3>
        <p>We proactively search for business websites with problems — poor performance, broken functionality, bad UX.</p>
      </div>
      <div class="process-step reveal reveal-delay-1">
        <div class="step-icon-wrap"><div class="step-num">2</div>🧪</div>
        <h3>Deep Audit</h3>
        <p>Full technical crawl, Core Web Vitals, SEO analysis, UX review, security check, mobile responsiveness.</p>
      </div>
      <div class="process-step reveal reveal-delay-2">
        <div class="step-icon-wrap"><div class="step-num">3</div>📬</div>
        <h3>We Contact You</h3>
        <p>You receive a detailed report showing exactly what's wrong, why it matters, and what it's costing you.</p>
      </div>
      <div class="process-step reveal reveal-delay-3">
        <div class="step-icon-wrap"><div class="step-num">4</div>🚀</div>
        <h3>We Fix &amp; Manage</h3>
        <p>Our expert team fixes everything — Laravel backend, React frontend, SEO, security, performance.</p>
      </div>
    </div>
  </div>
</section>

<!-- TECH STRIP -->
<div class="tech-strip">
  <div class="tech-inner">
    <span class="tech-label">Built with</span>
    <div class="tech-logos">
      <span class="tech-pill"><span class="tech-dot" style="background:#ff2d20;"></span>Laravel PHP</span>
      <span class="tech-pill"><span class="tech-dot" style="background:#61dafb;"></span>React.js</span>
      <span class="tech-pill"><span class="tech-dot" style="background:#000000;"></span>Three.js</span>
      <span class="tech-pill"><span class="tech-dot" style="background:#4285f4;"></span>Core Web Vitals</span>
      <span class="tech-pill"><span class="tech-dot" style="background:#f05340;"></span>Redis Cache</span>
      <span class="tech-pill"><span class="tech-dot" style="background:#336791;"></span>MySQL</span>
      <span class="tech-pill"><span class="tech-dot" style="background:#00d09c;"></span>REST API</span>
    </div>
  </div>
</div>

<!-- ==============================
     SERVICES
============================== -->
<section id="services" class="section-pad" aria-labelledby="services-heading">
  <div class="container">
    <div class="services-header">
      <div>
        <div class="badge reveal"><span class="dot"></span>What We Deliver</div>
        <h2 id="services-heading" class="h-section reveal" style="margin-top:1.25rem;">Every service your<br><span class="text-blue">website actually needs</span></h2>
      </div>
      <p class="reveal">We don't sell cookie-cutter retainers. We audit, diagnose, then build precisely what your business needs using the most reliable, modern technology stack.</p>
    </div>
    <div class="services-grid">
      <article class="service-card reveal"><span class="sc-tag free">Free</span><div class="sc-icon">🔎</div><h3>Full Technical Audit</h3><p>Deep crawl covering 200+ technical checkpoints — broken links, response errors, redirect chains, missing tags, and security vulnerabilities.</p><a href="#cta-section" class="sc-link">Start Free Audit →</a></article>
      <article class="service-card reveal reveal-delay-1"><span class="sc-tag core">Core</span><div class="sc-icon">📱</div><h3>UX &amp; Mobile Review</h3><p>Heatmap analysis, conversion funnel review, mobile usability testing, CTA placement, and form functionality across all devices.</p><a href="#cta-section" class="sc-link">Learn More →</a></article>
      <article class="service-card reveal reveal-delay-2"><span class="sc-tag growth">Growth</span><div class="sc-icon">📊</div><h3>SEO Structure Overhaul</h3><p>Technical SEO audit, schema markup, meta data optimisation, page speed improvements, and Core Web Vitals fixes.</p><a href="#cta-section" class="sc-link">Learn More →</a></article>
      <article class="service-card reveal reveal-delay-3"><span class="sc-tag core">Core</span><div class="sc-icon">⚙️</div><h3>Laravel PHP Development</h3><p>Clean MVC architecture, database optimisation, API integrations, admin panels, and full backend rebuilds using Laravel best practices.</p><a href="#cta-section" class="sc-link">Learn More →</a></article>
      <article class="service-card reveal reveal-delay-4"><span class="sc-tag core">Core</span><div class="sc-icon">⚛️</div><h3>React &amp; Three.js Frontend</h3><p>High-performance, animated, interactive frontends using React with Three.js for rich visual experiences that convert and impress.</p><a href="#cta-section" class="sc-link">Learn More →</a></article>
      <article class="service-card reveal reveal-delay-5"><span class="sc-tag growth">Retainer</span><div class="sc-icon">🛡️</div><h3>Ongoing Management</h3><p>Monthly monitoring, proactive bug fixing, security patching, performance checks, backups, and priority support.</p><a href="#cta-section" class="sc-link">Learn More →</a></article>
    </div>
  </div>
</section>

<!-- ==============================
     PROBLEMS
============================== -->
<section id="problems" class="section-pad" aria-labelledby="problems-heading">
  <div class="container">
    <div class="problems-layout">
      <div class="problems-left">
        <div class="badge reveal"><span class="dot"></span>Issues We Eliminate</div>
        <h2 id="problems-heading" class="h-section reveal" style="margin-top:1.25rem;">Why visitors leave<br><span class="text-blue">without contacting you</span></h2>
        <p class="reveal">Most business owners don't realise their website is silently losing them customers every single day.</p>
        <div class="problem-list">
          <div class="prob-item reveal"><div class="prob-dot red"></div><div class="prob-content"><h4>Broken Contact Forms</h4><p>Server errors prevent leads from reaching you. The most common — and costliest — issue we find.</p></div><span class="prob-badge critical">Critical</span></div>
          <div class="prob-item reveal reveal-delay-1"><div class="prob-dot red"></div><div class="prob-content"><h4>Critical Page Speed Failures</h4><p>Pages loading over 3 seconds lose 53% of mobile visitors and tank Google rankings.</p></div><span class="prob-badge critical">Critical</span></div>
          <div class="prob-item reveal reveal-delay-2"><div class="prob-dot amber"></div><div class="prob-content"><h4>Missing SSL &amp; Security Headers</h4><p>Browsers mark your site as "Not Secure." Google demotes it. Visitors leave immediately.</p></div><span class="prob-badge high">High</span></div>
          <div class="prob-item reveal reveal-delay-3"><div class="prob-dot amber"></div><div class="prob-content"><h4>Poor Mobile Experience</h4><p>60%+ of traffic is mobile. Broken forms on mobile cost you the majority of your leads.</p></div><span class="prob-badge high">High</span></div>
          <div class="prob-item reveal reveal-delay-4"><div class="prob-dot blue"></div><div class="prob-content"><h4>Zero SEO Structure</h4><p>Missing meta descriptions, no schema markup, duplicate H1 tags — invisible to search engines.</p></div><span class="prob-badge medium">Medium</span></div>
        </div>
      </div>
      <div>
        <div class="report-visual reveal">
          <div class="rv-header"><h4>Builder Ops Audit Report</h4><p>acmeplumbing.pk — Generated 2 minutes ago</p></div>
          <div class="rv-body">
            <div class="rv-metrics">
              <div class="rv-metric"><div class="rv-metric-num red">8</div><div class="rv-metric-label">Critical</div></div>
              <div class="rv-metric"><div class="rv-metric-num amber">14</div><div class="rv-metric-label">Warnings</div></div>
              <div class="rv-metric"><div class="rv-metric-num blue">6</div><div class="rv-metric-label">Improvements</div></div>
            </div>
            <div class="rv-issues">
              <div class="rv-issue-row"><div class="rv-progress-wrap"><div class="rv-progress-label"><span>Page Speed (Mobile)</span><strong>8.4s</strong></div><div class="rv-bar"><div class="rv-fill red" style="width:84%"></div></div></div></div>
              <div class="rv-issue-row"><div class="rv-progress-wrap"><div class="rv-progress-label"><span>SEO Score</span><strong>32/100</strong></div><div class="rv-bar"><div class="rv-fill amber" style="width:32%"></div></div></div></div>
              <div class="rv-issue-row"><div class="rv-progress-wrap"><div class="rv-progress-label"><span>Accessibility</span><strong>58/100</strong></div><div class="rv-bar"><div class="rv-fill amber" style="width:58%"></div></div></div></div>
              <div class="rv-issue-row"><div class="rv-progress-wrap"><div class="rv-progress-label"><span>Security Rating</span><strong>D Grade</strong></div><div class="rv-bar"><div class="rv-fill red" style="width:25%"></div></div></div></div>
            </div>
          </div>
          <div class="rv-footer"><div class="rv-footer-icon">📋</div><div><strong>Full report delivered to your inbox</strong><span>Includes video walkthrough + fix priority list</span></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ==============================
     SEO PERFORMANCE
============================== -->
<section id="seo-performance" class="section-pad" aria-labelledby="seo-heading">
  <div class="container">
    <div class="seo-header reveal">
      <div class="badge"><span class="dot"></span>SEO &amp; Performance Experts</div>
      <h2 id="seo-heading" style="margin-top:1.25rem;">We don't just build websites.<br>We build websites that rank and convert.</h2>
      <p>Every site we touch is fully optimised for search engines, speed, and user experience.</p>
    </div>
    <div class="seo-grid">
      <div class="seo-card reveal"><div class="seo-card-icon">🎯</div><h3>Technical SEO Mastery</h3><p>We implement full technical SEO — every page properly structured for maximum visibility.</p><div class="seo-check-list"><div class="seo-check">Schema.org structured data markup</div><div class="seo-check">Canonical tags &amp; duplicate content fix</div><div class="seo-check">XML sitemaps &amp; robots.txt optimisation</div><div class="seo-check">Open Graph &amp; Twitter Card meta tags</div><div class="seo-check">Proper heading hierarchy (H1–H6)</div></div></div>
      <div class="seo-card reveal reveal-delay-1"><div class="seo-card-icon">⚡</div><h3>Core Web Vitals Optimisation</h3><p>We target perfect scores on every Google performance metric that affects rankings.</p><div class="seo-check-list"><div class="seo-check">LCP under 2.5s on all devices</div><div class="seo-check">FID / INP below 100ms threshold</div><div class="seo-check">CLS score at 0 — zero layout shift</div><div class="seo-check">Image compression &amp; WebP conversion</div><div class="seo-check">Lazy loading &amp; code splitting</div></div></div>
      <div class="seo-card reveal reveal-delay-2"><div class="seo-card-icon">🛡️</div><h3>Zero-Error Standards</h3><p>Every project held to the strictest quality standard — zero broken links, zero console errors.</p><div class="seo-check-list"><div class="seo-check">W3C HTML &amp; CSS validation passed</div><div class="seo-check">WCAG 2.1 AA accessibility compliance</div><div class="seo-check">Zero JavaScript console errors</div><div class="seo-check">Security headers (A+ rating)</div><div class="seo-check">Cross-browser &amp; device testing</div></div></div>
    </div>
  </div>
</section>

<!-- ==============================
     PRICING — buttons now go to checkout
============================== -->
<section id="pricing" class="section-pad" aria-labelledby="pricing-heading">
  <div class="container">
    <div class="pricing-header">
      <div class="badge reveal"><span class="dot"></span>Transparent Pricing</div>
      <h2 id="pricing-heading" class="h-section reveal" style="margin-top:1.25rem;">Simple plans.<br><span class="text-blue">No hidden fees. Ever.</span></h2>
      <p class="reveal">Every plan starts with a free audit. No lock-in contracts. Cancel anytime.</p>
    </div>
    <div class="pricing-grid">

      {{-- ===== STARTER ===== --}}
      <article class="plan-card reveal">
        <div class="plan-name">Starter</div>
        <div class="plan-price">
          <span class="plan-currency">$</span>
          <span class="plan-amount">299</span>
        </div>
        <p class="plan-desc">Full audit + detailed report with video walkthrough.</p>
        <ul class="plan-features">
          <li class="plan-feat"><span class="feat-check">✓</span>200+ point technical audit</li>
          <li class="plan-feat"><span class="feat-check">✓</span>UX &amp; mobile review</li>
          <li class="plan-feat"><span class="feat-check">✓</span>SEO health check</li>
          <li class="plan-feat"><span class="feat-check">✓</span>Written report + video walkthrough</li>
          <li class="plan-feat"><span class="feat-check">✓</span>1 strategy call (30 min)</li>
        </ul>
        {{-- ✅ UPDATED: goes to checkout page --}}
        <a href="{{ route('checkout', 'starter') }}" class="btn btn-outline" style="display:block;text-align:center;">
          Get Started
        </a>
      </article>

      {{-- ===== FIX & LAUNCH (POPULAR) ===== --}}
      <article class="plan-card popular reveal reveal-delay-1">
        <div class="popular-badge">Most Popular</div>
        <div class="plan-name">Fix &amp; Launch</div>
        <div class="plan-price">
          <span class="plan-currency">$</span>
          <span class="plan-amount">1,299</span>
        </div>
        <p class="plan-desc">We audit it, fix every issue, and launch a fully optimised website.</p>
        <ul class="plan-features">
          <li class="plan-feat"><span class="feat-check">✓</span>Everything in Starter</li>
          <li class="plan-feat"><span class="feat-check">✓</span>All bugs fixed &amp; errors resolved</li>
          <li class="plan-feat"><span class="feat-check">✓</span>Laravel / PHP backend repair</li>
          <li class="plan-feat"><span class="feat-check">✓</span>React frontend improvements</li>
          <li class="plan-feat"><span class="feat-check">✓</span>Full SEO implementation</li>
          <li class="plan-feat"><span class="feat-check">✓</span>2 weeks post-launch support</li>
        </ul>
        {{-- ✅ UPDATED: goes to checkout page --}}
        <a href="{{ route('checkout', 'fix-and-launch') }}" class="btn btn-primary" style="display:block;text-align:center;">
          Get Started
        </a>
      </article>

      {{-- ===== MANAGED ===== --}}
      <article class="plan-card reveal reveal-delay-2">
        <div class="plan-name">Managed</div>
        <div class="plan-price">
          <span class="plan-currency">$</span>
          <span class="plan-amount">399</span>
          <span class="plan-period">/mo</span>
        </div>
        <p class="plan-desc">Ongoing management, monitoring, and continuous improvement.</p>
        <ul class="plan-features">
          <li class="plan-feat"><span class="feat-check">✓</span>Monthly audit &amp; health report</li>
          <li class="plan-feat"><span class="feat-check">✓</span>Unlimited bug fixes</li>
          <li class="plan-feat"><span class="feat-check">✓</span>Security &amp; PHP updates</li>
          <li class="plan-feat"><span class="feat-check">✓</span>Hosting &amp; backup management</li>
          <li class="plan-feat"><span class="feat-check">✓</span>Priority WhatsApp support</li>
        </ul>
        {{-- ✅ UPDATED: goes to checkout page --}}
        <a href="{{ route('checkout', 'managed') }}" class="btn btn-outline" style="display:block;text-align:center;">
          Get Started
        </a>
      </article>

    </div>
  </div>
</section>

<!-- ==============================
     TESTIMONIALS
============================== -->
<section id="testimonials" class="section-pad" aria-labelledby="testimonials-heading">
  <div class="container">
    <div class="testimonials-header">
      <div>
        <div class="badge reveal"><span class="dot"></span>Client Results</div>
        <h2 id="testimonials-heading" class="h-section reveal">Real businesses.<br><span class="text-blue">Real results.</span></h2>
      </div>
      <div class="rating-summary reveal">
        <div class="rating-stars">★★★★★</div>
        <div class="rating-text">5.0 from 47 verified reviews</div>
      </div>
    </div>
    <div class="testimonials-grid">
      <article class="testi-card reveal"><div class="testi-stars">★★★★★</div><blockquote class="testi-quote">They emailed us showing our contact form was throwing a 500 error. We had zero idea — we'd lost 3 weeks of leads. Fixed in one day. Absolute professionals.</blockquote><div class="testi-author"><div class="testi-avatar">AR</div><div class="testi-info"><strong>Ahmed Raza</strong><span>Owner, Raza HVAC Services</span><div class="testi-result">3x more enquiries</div></div></div></article>
      <article class="testi-card reveal reveal-delay-1"><div class="testi-stars">★★★★★</div><blockquote class="testi-quote">Page load went from 8.2 seconds to under 1.4s. Our Google ranking moved up two positions that same month. The ROI was immediate and undeniable.</blockquote><div class="testi-author"><div class="testi-avatar">SK</div><div class="testi-info"><strong>Sarah Khan</strong><span>Director, Khan Legal Associates</span><div class="testi-result">Page 1 on Google</div></div></div></article>
      <article class="testi-card reveal reveal-delay-2"><div class="testi-stars">★★★★★</div><blockquote class="testi-quote">The audit report was incredibly thorough — 28 specific issues with exact fixes documented. We signed up the same day. Best investment of the year.</blockquote><div class="testi-author"><div class="testi-avatar">BH</div><div class="testi-info"><strong>Bilal Hassan</strong><span>MD, Hassan Logistics Co.</span><div class="testi-result">+147% leads</div></div></div></article>
    </div>
  </div>
</section>

<!-- ==============================
     CTA FORM — CONNECTED TO LARAVEL
============================== -->
<section id="cta-section" aria-labelledby="cta-heading">
  <div class="cta-bg-pattern" aria-hidden="true"></div>
  <div class="cta-inner">
    <div class="badge" style="margin-bottom:1.5rem;"><span class="dot"></span>Start Today — It's Free</div>
    <h2 id="cta-heading">Enter your URL.<br>We'll handle the rest.</h2>
    <p>Free audit. No account required. Full report within 24 hours — completely free.</p>

    <form id="audit-form" action="{{ route('audit.store') }}" method="POST">
      @csrf
      <div class="cta-form-wrap">

        <label for="audit-url" class="sr-only">Your website URL</label>
        <input
          type="url"
          id="audit-url"
          name="website_url"
          class="cta-input"
          placeholder="https://yourbusiness.com"
          required
        >

        <label for="audit-email" class="sr-only">Your email address</label>
        <input
          type="email"
          id="audit-email"
          name="email"
          class="cta-input"
          placeholder="your@email.com"
          style="max-width:220px;"
          required
        >

        <button type="submit" id="audit-btn" class="btn btn-white btn-lg">
          Audit My Site <span class="arrow">→</span>
        </button>

      </div>

      @if($errors->any())
        <p style="color:#fee2e2;margin-top:1rem;font-size:0.85rem;">
          {{ $errors->first() }}
        </p>
      @endif

      @if(session('success'))
        <p style="color:#4ade80;margin-top:1rem;font-size:0.85rem;">
          ✓ {{ session('success') }}
        </p>
      @endif

    </form>

    <div class="cta-trust-pills" style="margin-top:1.5rem;">
      <span class="trust-pill">No credit card required</span>
      <span class="trust-pill">100% confidential</span>
      <span class="trust-pill">Report in 24 hours</span>
    </div>
  </div>
</section>

</main>

<!-- ==============================
     FOOTER
============================== -->
<footer role="contentinfo">
  <div class="footer-top">
    <div class="footer-brand">
      <a href="/" class="nav-logo"><div class="nav-logo-icon">BO</div><span class="nav-logo-text">Builder<span>Ops</span></span></a>
      <p class="footer-desc">We find broken websites, audit them thoroughly, and contact business owners with a clear plan to fix what's costing them customers.</p>
      <div class="footer-socials">
        <a href="#" class="social-btn" aria-label="LinkedIn">in</a>
        <a href="#" class="social-btn" aria-label="Twitter">X</a>
        <a href="#" class="social-btn" aria-label="WhatsApp">W</a>
      </div>
    </div>
    <nav aria-label="Services footer navigation">
      <div class="footer-col"><h5>Services</h5><ul><li><a href="#services">Free Website Audit</a></li><li><a href="#services">Bug &amp; Error Fixing</a></li><li><a href="#services">Laravel Development</a></li><li><a href="#services">React Frontend</a></li><li><a href="#services">SEO Optimisation</a></li></ul></div>
    </nav>
    <nav aria-label="Company footer navigation">
      <div class="footer-col"><h5>Company</h5><ul><li><a href="#">About Builder Ops</a></li><li><a href="#">Case Studies</a></li><li><a href="#pricing">Pricing</a></li><li><a href="#">Blog</a></li><li><a href="#">Privacy Policy</a></li></ul></div>
    </nav>
    <div class="footer-col"><h5>Contact</h5><ul><li><a href="mailto:jazzionfire5115@gmail.com">jazzionfire5115@gmail.com</a></li><li><a href="tel:+923060927846">+92 306 092 7846</a></li><li><a href="#">WhatsApp</a></li><li><a href="#">Islamabad, Pakistan</a></li></ul></div>
  </div>
  <div class="footer-bottom">
    <p>© 2025 Builder Ops. All rights reserved.</p>
    <div class="footer-tech-badges"><span class="ft-badge">Laravel</span><span class="ft-badge">React</span><span class="ft-badge">MySQL</span></div>
  </div>
</footer>

{{-- ==============================
     JAVASCRIPT
============================== --}}
<script>
  // NAV scroll effect
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
  }, { passive: true });

  // Smooth scroll for anchor links
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        window.scrollTo({ top: target.getBoundingClientRect().top + window.pageYOffset - 80, behavior: 'smooth' });
      }
    });
  });

  // Scroll reveal animation
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });
  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

  // Counter animation
  function animateCounter(el, target, suffix, duration) {
    const start = performance.now();
    function update(now) {
      const progress = Math.min((now - start) / duration, 1);
      const ease = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.round(target * ease).toLocaleString() + suffix;
      if (progress < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
  }
  const statObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el = entry.target;
        animateCounter(el, parseFloat(el.dataset.target), el.dataset.suffix || '', 1800);
        statObserver.unobserve(el);
      }
    });
  }, { threshold: 0.5 });
  document.querySelectorAll('[data-target]').forEach(el => statObserver.observe(el));

  // AJAX form submission — no page reload
  document.getElementById('audit-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const btn = document.getElementById('audit-btn');
    const formData = new FormData(this);

    btn.textContent = 'Scanning...';
    btn.disabled = true;

    try {
      const res = await fetch('{{ route("audit.store") }}', {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': '{{ csrf_token() }}',
          'Accept': 'application/json',
        },
        body: formData,
      });
      const data = await res.json();
      if (data.success) {
        btn.textContent = '✓ Report Sent!';
        btn.style.background = '#ecfdf5';
        btn.style.color = '#065f46';
        document.getElementById('audit-url').value = '';
        document.getElementById('audit-email').value = '';
      } else {
        btn.textContent = 'Try Again';
        btn.disabled = false;
      }
    } catch (err) {
      btn.textContent = 'Try Again';
      btn.disabled = false;
    }
  });
</script>

@endsection