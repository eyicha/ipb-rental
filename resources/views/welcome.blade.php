@extends('layouts.guest')
@section('title', 'Beranda')

@push('styles')
<style>
/* ── Typography & Variables ── */
.heading-display {
  font-family: var(--font-display);
}
.heading-body {
  font-family: var(--font-body);
}
.text-primary-dark { color: var(--primary-dark); }
.text-azure-accent { color: var(--azure-accent); }
.bg-warm-white { background-color: var(--warm-white); }
.bg-pure-white { background-color: var(--pure-white); }

.tracking-widest { letter-spacing: 0.1em; }
.tracking-wider { letter-spacing: 0.05em; }

/* ── Hero ── */
.hero-section {
  background: var(--warm-white);
  padding: 100px 0 80px;
  position: relative;
  overflow: hidden;
  min-height: 92vh;
  display: flex;
  align-items: center;
}
/* Giant watermark BG text */
.hero-watermark {
  position: absolute;
  right: -40px;
  top: 50%;
  transform: translateY(-50%);
  font-family: var(--font-display);
  font-size: clamp(180px, 22vw, 320px);
  font-weight: 800;
  color: rgba(46, 65, 86, 0.04);
  line-height: 1;
  letter-spacing: -0.04em;
  pointer-events: none;
  user-select: none;
  white-space: nowrap;
  z-index: 0;
}
/* Decorative orb */
.hero-orb {
  position: absolute;
  border-radius: 50%;
  pointer-events: none;
  z-index: 0;
}
.hero-orb-1 {
  width: 500px; height: 500px;
  top: -200px; right: -100px;
  background: radial-gradient(circle, rgba(86,124,141,0.08) 0%, transparent 70%);
}
.hero-orb-2 {
  width: 300px; height: 300px;
  bottom: -100px; left: 10%;
  background: radial-gradient(circle, rgba(86,124,141,0.05) 0%, transparent 70%);
}
.hero-label {
  color: var(--azure-accent);
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.18em;
  margin-bottom: 28px;
  display: inline-flex;
  align-items: center;
  gap: 10px;
}
.hero-label::before {
  content: '';
  display: inline-block;
  width: 28px;
  height: 1px;
  background: var(--azure-accent);
  opacity: 0.5;
}
.hero-headline {
  font-family: var(--font-display);
  font-size: clamp(60px, 8vw, 100px);
  line-height: 1.0;
  margin-bottom: 28px;
  letter-spacing: -0.02em;
}
.hero-headline .part1 { color: var(--primary-dark); font-weight: 600; display: block; }
.hero-headline .part2 { color: var(--azure-accent); font-weight: 500; font-style: italic; display: block; }

.hero-body {
  font-family: var(--font-body);
  font-size: 17px;
  color: var(--azure-accent);
  line-height: 1.75;
  margin-bottom: 44px;
  max-width: 420px;
  opacity: 0.85;
}
.hero-actions { display: flex; align-items: center; gap: 24px; flex-wrap: wrap; }
.btn-hero-cta {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 18px 44px;
  border: 1.5px solid var(--primary-dark);
  border-radius: 9999px;
  background: transparent;
  color: var(--primary-dark);
  font-family: var(--font-body);
  font-size: 15px;
  font-weight: 600;
  text-decoration: none;
  transition: all 0.25s cubic-bezier(0.16,1,0.3,1);
  position: relative;
  overflow: hidden;
}
.btn-hero-cta::after {
  content: '';
  position: absolute;
  inset: 0;
  background: var(--primary-dark);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.35s cubic-bezier(0.16,1,0.3,1);
  z-index: -1;
}
.btn-hero-cta:hover { color: #fff; border-color: var(--primary-dark); }
.btn-hero-cta:hover::after { transform: scaleX(1); }

.btn-hero-secondary {
  font-family: var(--font-body);
  font-size: 14px;
  font-weight: 600;
  color: var(--azure-accent);
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  opacity: 0.8;
  transition: opacity 0.2s;
}
.btn-hero-secondary:hover { opacity: 1; }

/* Floating trust chips */
.hero-chip {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(255,255,255,0.85);
  backdrop-filter: blur(12px);
  border: 1px solid rgba(86,124,141,0.15);
  border-radius: 9999px;
  padding: 8px 16px;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 600;
  color: var(--primary-dark);
  white-space: nowrap;
  box-shadow: 0 4px 16px rgba(46,65,86,0.06);
}
.hero-chip-dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  background: #16a34a;
  flex-shrink: 0;
  animation: chipPulse 2s ease-in-out infinite;
}
@keyframes chipPulse {
  0%,100% { box-shadow: 0 0 0 0 rgba(22,163,74,0.4); }
  50% { box-shadow: 0 0 0 5px rgba(22,163,74,0); }
}

/* ── Draggable card deck ── */
.hero-polaroid-wrap {
  position: relative;
  width: 100%;
  max-width: 400px;
  height: 440px;
  margin: 0 auto;
  overflow: visible;
}
.polaroid-card {
  position: absolute;
  top: 0; left: 0; right: 0;
  width: 100%; height: 400px;
  background: var(--pure-white);
  border-radius: 16px;
  padding: 12px 12px 48px;
  box-shadow: 0 20px 40px rgba(46,65,86,.14), 0 4px 12px rgba(46,65,86,.06);
  cursor: grab;
  user-select: none;
  touch-action: none;
  transform-origin: bottom center;
  transition: box-shadow .25s ease;
  will-change: transform;
}
.polaroid-card:active { cursor: grabbing; }
.polaroid-card img { width:100%; height:100%; object-fit:cover; border-radius:8px; display:block; pointer-events:none; }
.polaroid-card .p-label { position:absolute; bottom:12px; left:12px; right:12px; font-family:var(--font-display); font-size:16px; font-weight:600; color:var(--primary-dark); text-align:center; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
.polaroid-card .p-price { position:absolute; bottom:-1px; right:16px; background:rgba(255,255,255,.9); backdrop-filter:blur(6px); border:1px solid rgba(86,124,141,.2); border-radius:9999px; padding:4px 14px; font-family:var(--font-body); font-size:12px; font-weight:700; color:var(--azure-accent); }
/* Stack hint */
.deck-hint { text-align:center; margin-top:24px; font-family:var(--font-body); font-size:12px; color:var(--azure-accent); letter-spacing:.08em; opacity:.6; display:flex; align-items:center; justify-content:center; gap:6px; }
.deck-hint::before,.deck-hint::after { content:''; height:1px; width:24px; background:var(--azure-accent); opacity:.4; }
/* (polaroid hover states handled by JS for deck) */

/* Floating stat bubble */
.hero-stat-bubble {
  position: absolute;
  background: var(--primary-dark);
  color: #fff;
  border-radius: 16px;
  padding: 16px 24px;
  box-shadow: 0 16px 40px rgba(46,65,86,0.25);
  z-index: 6;
}
.hero-stat-num {
  font-family: var(--font-display);
  font-size: 36px;
  font-weight: 700;
  color: #fff;
  line-height: 1;
}
.hero-stat-lbl {
  font-family: var(--font-body);
  font-size: 12px;
  color: rgba(255,255,255,0.65);
  margin-top: 4px;
}

.scroll-indicator {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 16px;
  margin-top: 60px;
}
.scroll-text {
  font-family: var(--font-body);
  font-size: 11px;
  letter-spacing: 0.15em;
  color: var(--azure-accent);
  text-transform: uppercase;
}
.scroll-line {
  width: 1px;
  height: 60px;
  background: linear-gradient(to bottom, var(--azure-accent) 0%, transparent 100%);
  opacity: 0.5;
}

/* ── Philosophy ── */
.philosophy-section {
  background: var(--pure-white);
  padding: 120px 0;
  text-align: center;
}
.philosophy-label {
  display: inline-block;
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 600;
  color: var(--azure-accent);
  text-transform: uppercase;
  letter-spacing: 0.1em;
  padding-bottom: 12px;
  border-bottom: 1px solid rgba(86, 124, 141, 0.2);
  margin-bottom: 40px;
}
.philosophy-quote {
  font-family: var(--font-display);
  font-size: clamp(36px, 5vw, 56px);
  line-height: 1.2;
  margin-bottom: 32px;
}
.philosophy-quote .part1 { color: var(--primary-dark); font-weight: 600; }
.philosophy-quote .part2 { color: var(--azure-accent); font-weight: 500; font-style: italic; }

.philosophy-body {
  font-family: var(--font-body);
  font-size: 18px;
  color: var(--azure-accent);
  line-height: 1.8;
  max-width: 680px;
  margin: 0 auto 40px;
}
.philosophy-divider {
  width: 60px;
  height: 1px;
  background: rgba(86, 124, 141, 0.3);
  margin: 0 auto;
}

/* ── Products ── */
.products-section {
  background: var(--pure-white);
  padding: 100px 0;
}
.products-heading {
  font-family: var(--font-display);
  font-size: 40px;
  font-weight: 600;
  color: var(--primary-dark);
}
.products-link {
  font-family: var(--font-body);
  font-size: 15px;
  font-weight: 500;
  color: var(--azure-accent);
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}
.product-card {
  background: var(--warm-white);
  border-radius: 12px;
  padding: 24px;
  height: 100%;
  text-decoration: none;
  display: flex;
  flex-direction: column;
}
.product-img-wrap {
  position: relative;
  margin-bottom: 24px;
  border-radius: 8px;
  overflow: hidden;
  background: var(--pure-white);
}
.product-img {
  width: 100%;
  object-fit: cover;
}
.badge-available {
  background: var(--warm-white);
  color: #16a34a; /* green text only */
  font-family: var(--font-body);
  font-size: 12px;
  font-weight: 600;
  padding: 6px 12px;
  border-radius: 6px;
}
.product-name {
  font-family: var(--font-display);
  font-size: 28px;
  font-weight: 600;
  color: var(--primary-dark);
  margin-bottom: 12px;
}
.product-card.small .product-name {
  font-size: 22px;
}
.product-price {
  font-family: var(--font-body);
  font-size: 16px;
  font-weight: 600;
  color: var(--azure-accent);
  margin-top: auto;
}

/* ── Process ── */
.process-section {
  background: var(--warm-white);
  padding: 120px 0;
  overflow: hidden;
}
.process-label {
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 600;
  color: var(--azure-accent);
  text-transform: uppercase;
  letter-spacing: 0.1em;
  margin-bottom: 16px;
  display: block;
}
.process-heading {
  font-family: var(--font-display);
  font-size: 44px;
  font-weight: 600;
  color: var(--primary-dark);
  margin-bottom: 80px;
  font-style: italic;
}

/* ── Vertical Timeline ── */
.timeline-wrap {
  position: relative;
  max-width: 900px;
  margin: 0 auto;
  padding: 0 20px;
}

/* Track line (background) */
.timeline-track {
  position: absolute;
  left: 50%;
  top: 0;
  bottom: 0;
  width: 2px;
  background: rgba(86, 124, 141, 0.15);
  transform: translateX(-50%);
  z-index: 0;
}

/* Animated fill line */
.timeline-fill {
  position: absolute;
  left: 50%;
  top: 0;
  width: 2px;
  height: 0;
  background: var(--azure-accent);
  transform: translateX(-50%);
  z-index: 1;
  transition: height 0.05s linear;
}

/* Each step row */
.timeline-step {
  position: relative;
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  align-items: center;
  gap: 0;
  margin-bottom: 80px;
  z-index: 2;
}
.timeline-step:last-child { margin-bottom: 0; }

/* Content card */
.timeline-card {
  background: var(--pure-white);
  border: 1px solid rgba(86, 124, 141, 0.12);
  border-radius: 16px;
  padding: 32px 36px;
  box-shadow: 0 4px 20px rgba(46, 65, 86, 0.05);
  transition: box-shadow 0.3s ease, transform 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  position: relative;
}
.timeline-card:hover {
  box-shadow: 0 12px 32px rgba(46, 65, 86, 0.10);
  transform: translateY(-4px);
}

.timeline-card__step {
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
  color: var(--azure-accent);
  letter-spacing: 0.12em;
  text-transform: uppercase;
  margin-bottom: 12px;
  display: flex;
  align-items: center;
  gap: 8px;
}
.timeline-card__step-dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: var(--azure-accent);
  opacity: 0.5;
}
.timeline-card__title {
  font-family: var(--font-display);
  font-size: 28px;
  font-weight: 600;
  color: var(--primary-dark);
  margin-bottom: 12px;
  line-height: 1.2;
}
.timeline-card__desc {
  font-family: var(--font-body);
  font-size: 15px;
  color: var(--azure-accent);
  line-height: 1.65;
  margin: 0;
}
.timeline-card__bar {
  position: absolute;
  bottom: 28px;
  width: 32px;
  height: 3px;
  border-radius: 2px;
  background: rgba(86, 124, 141, 0.3);
}
/* Left card: bar on left side */
.timeline-step--left .timeline-card__bar { left: 36px; }
/* Right card: bar on right side */
.timeline-step--right .timeline-card__bar { right: 36px; }

/* Empty spacer for the other side */
.timeline-spacer { /* just takes up the grid column */ }

/* Center node */
.timeline-node {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 80px;
  flex-shrink: 0;
  position: relative;
  z-index: 3;
}
.timeline-node__circle {
  width: 64px;
  height: 64px;
  border-radius: 50%;
  background: var(--pure-white);
  border: 2px solid rgba(86, 124, 141, 0.3);
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  transition: border-color 0.3s ease, box-shadow 0.3s ease;
}
.timeline-node__circle i {
  font-size: 26px;
  color: var(--azure-accent);
}
.timeline-node__num {
  position: absolute;
  top: -8px;
  right: -8px;
  width: 26px;
  height: 26px;
  background: var(--azure-accent);
  color: #fff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: var(--font-body);
  font-size: 11px;
  font-weight: 700;
}
.timeline-step:hover .timeline-node__circle {
  border-color: var(--azure-accent);
  box-shadow: 0 0 0 6px rgba(86, 124, 141, 0.08);
}

/* Connectors left/right of node */
.timeline-connector {
  height: 1px;
  background: rgba(86, 124, 141, 0.2);
  flex: 1;
  display: none;
}

/* Responsive */
@media (max-width: 768px) {
  .timeline-wrap { padding: 0 16px 0 80px; }
  .timeline-track, .timeline-fill {
    left: 32px;
    transform: translateX(0);
  }
  .timeline-step {
    display: flex;
    flex-direction: row;
    align-items: flex-start;
    gap: 24px;
    margin-bottom: 48px;
  }
  .timeline-spacer { display: none; }
  .timeline-node {
    width: 48px;
    flex-shrink: 0;
    padding-top: 8px;
  }
  .timeline-node__circle {
    width: 48px;
    height: 48px;
  }
  .timeline-node__circle i { font-size: 20px; }
  .timeline-card { flex: 1; }
}

/* ── Stats ── */
.stats-section {
  background: rgba(86, 124, 141, 0.12);
  padding: 80px 0;
}
.stats-heading {
  font-family: var(--font-display);
  font-size: 24px;
  font-weight: 500;
  color: var(--azure-accent);
  text-transform: uppercase;
  letter-spacing: 0.1em;
  margin-bottom: 40px;
}
.stat-block {
  text-align: center;
}
.stat-number-text {
  font-family: var(--font-display);
  font-size: 64px;
  font-weight: 600;
  color: var(--primary-dark);
  line-height: 1;
  margin-bottom: 12px;
}
.stat-label-text {
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 600;
  color: var(--azure-accent);
  text-transform: uppercase;
  letter-spacing: 0.1em;
}
.stats-divider-line {
  width: 1px;
  background: rgba(86, 124, 141, 0.2);
  height: 80px;
}

/* ── CTA ── */
.cta-section {
  background: #2E4156;
  padding: 100px 0;
  text-align: center;
}
.cta-heading {
  margin-bottom: 24px;
  font-size: clamp(36px, 5vw, 56px);
  line-height: 1.2;
}
.cta-heading .part1 {
  color: var(--pure-white);
  font-family: var(--font-display);
  font-weight: 500;
}
.cta-heading .part2 {
  color: var(--warm-white);
  font-family: var(--font-display);
  font-weight: 600;
}
.cta-heading .part3 {
  color: var(--pure-white);
  font-family: var(--font-display);
  font-weight: 500;
}
.cta-subtitle {
  font-family: var(--font-body);
  font-size: 18px;
  color: var(--pure-white);
  margin-bottom: 40px;
  opacity: 0.9;
}
.btn-cta-final {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  padding: 16px 40px;
  border: 1px solid rgba(255, 255, 255, 0.5);
  border-radius: 9999px;
  background: transparent;
  color: var(--pure-white);
  font-family: var(--font-body);
  font-size: 16px;
  font-weight: 500;
  text-decoration: none;
  transition: all 0.2s ease;
}
.btn-cta-final:hover {
  background: rgba(255, 255, 255, 0.1);
  border-color: var(--pure-white);
}
.btn-cta-final .arrow-icon {
  color: var(--azure-accent);
  font-size: 20px;
  transition: transform 0.2s ease;
}
.btn-cta-final:hover .arrow-icon {
  transform: translateX(4px);
}

@media (max-width: 991px) {
  .stats-divider-line { height: 1px; width: 60px; margin: 30px auto; }
}

/* ══════════════════════════════════
   SCROLL ANIMATIONS
   (wrapped in prefers-reduced-motion)
   ══════════════════════════════════ */
@media (prefers-reduced-motion: no-preference) {

  /* ── Global fade-up base state ── */
  .js-reveal {
    opacity: 0;
    transform: translateY(40px);
    transition: opacity 0.7s ease-out, transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
    will-change: transform, opacity;
  }
  .js-reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
  }

  /* ── Stagger delays for siblings ── */
  .js-reveal[data-delay="1"] { transition-delay: 0.10s; }
  .js-reveal[data-delay="2"] { transition-delay: 0.20s; }
  .js-reveal[data-delay="3"] { transition-delay: 0.30s; }
  .js-reveal[data-delay="4"] { transition-delay: 0.40s; }
  .js-reveal[data-delay="5"] { transition-delay: 0.50s; }

  /* ── From-left / from-right ── */
  .js-reveal-left {
    opacity: 0;
    transform: translateX(-48px);
    transition: opacity 0.7s ease-out, transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
    will-change: transform, opacity;
  }
  .js-reveal-left.is-visible {
    opacity: 1;
    transform: translateX(0);
  }
  .js-reveal-right {
    opacity: 0;
    transform: translateX(48px);
    transition: opacity 0.7s ease-out, transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
    will-change: transform, opacity;
  }
  .js-reveal-right.is-visible {
    opacity: 1;
    transform: translateX(0);
  }

  /* ── Scale-in (for philosophy quote) ── */
  .js-reveal-scale {
    opacity: 0;
    transform: scale(0.95);
    transition: opacity 0.8s ease-out, transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
    will-change: transform, opacity;
  }
  .js-reveal-scale.is-visible {
    opacity: 1;
    transform: scale(1);
  }

  /* ── Process step icon pop ── */
  .js-step-icon {
    opacity: 0;
    transform: scale(0.6);
    transition: opacity 0.5s ease-out, transform 0.5s cubic-bezier(0.16, 1, 0.3, 1);
    will-change: transform, opacity;
  }
  .js-step-icon.is-visible {
    opacity: 1;
    transform: scale(1);
  }

  /* ── Process connector line draw ── */
  .process-line {
    transform-origin: left center;
    transform: scaleX(0);
    transition: transform 1.4s cubic-bezier(0.16, 1, 0.3, 1) 0.3s;
    will-change: transform;
  }
  .process-line.is-visible {
    transform: scaleX(1);
  }

  /* ── Hero load animations ── */
  @keyframes heroFadeLeft {
    from { opacity: 0; transform: translateX(-32px); }
    to   { opacity: 1; transform: translateX(0); }
  }
  .hero-label    { animation: heroFadeLeft 0.7s cubic-bezier(0.16,1,0.3,1) 0.1s both; }
  .hero-headline { animation: heroFadeLeft 0.7s cubic-bezier(0.16,1,0.3,1) 0.25s both; }
  .hero-body     { animation: heroFadeLeft 0.7s cubic-bezier(0.16,1,0.3,1) 0.4s both; }
  .btn-hero-cta  { animation: heroFadeLeft 0.7s cubic-bezier(0.16,1,0.3,1) 0.55s both; }

  /* ── Scroll bounce on scroll indicator ── */
  @keyframes scrollBounce {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(8px); }
  }
  .scroll-indicator { animation: scrollBounce 2s ease-in-out infinite; }

  /* ── Hero parallax card ── */
  #heroParallaxCard {
    will-change: transform;
    transition: transform 0s linear;
  }

  /* ── Product card hover lift ── */
  .product-card {
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
  }
  .product-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 24px 48px rgba(46, 65, 86, 0.10);
  }

  /* ── CTA split headline initial states ── */
  .cta-heading .part1 {
    display: inline-block;
    opacity: 0;
    transform: translateX(-40px);
    transition: opacity 0.7s ease-out 0.1s, transform 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.1s;
  }
  .cta-heading .part2 {
    display: inline-block;
    opacity: 0;
    transform: translateX(40px);
    transition: opacity 0.7s ease-out 0.25s, transform 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.25s;
  }
  .cta-heading .part3 {
    display: inline-block;
    opacity: 0;
    transform: translateX(40px);
    transition: opacity 0.7s ease-out 0.4s, transform 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.4s;
  }
  .cta-section.is-visible .cta-heading .part1,
  .cta-section.is-visible .cta-heading .part2,
  .cta-section.is-visible .cta-heading .part3 {
    opacity: 1;
    transform: translateX(0);
  }

} /* end prefers-reduced-motion */
</style>
@endpush

@section('content')
@php
  $catImgMap = [
    'fotografi'  => 'gimbal-dji.jpg',
    'elektronik' => 'proyektor.jpg',
    'audio'      => 'speaker-jbl.jpg',
    'drone'      => 'gimbal-dji.jpg',
    'akademik'   => 'kalkulator.jpg',
    'olahraga'   => 'sepeda-mtb.jpg',
    'perabot'    => 'tenda-camping.jpg',
    'kendaraan'  => 'sepeda-mtb.jpg',
    'lainnya'    => 'proyektor.jpg',
  ];
@endphp

{{-- ── Hero Section ── --}}
<section class="hero-section">
  <!-- Decorative elements -->
  <div class="hero-watermark">RENT</div>
  <div class="hero-orb hero-orb-1"></div>
  <div class="hero-orb hero-orb-2"></div>

  <div class="container" style="max-width:1240px; position:relative; z-index:1;">
    <div class="row align-items-center g-5">

      {{-- Left: Text --}}
      <div class="col-lg-5">
        <span class="hero-label">IPB RENTAL — EST. 2026</span>
        <h1 class="hero-headline">
          <span class="part1">Rent With</span>
          <span class="part2">Intention.</span>
        </h1>
        <p class="hero-body">Platform sewa terverifikasi dirancang untuk kenyamanan dan kepercayaan. Akses lebih penting dari kepemilikan.</p>
        <div class="hero-actions">
          <a href="{{ route('explore') }}" class="btn-hero-cta">Jelajahi Barang</a>
          <a href="{{ route('register') }}" class="btn-hero-secondary">Daftarkan Barang <span>→</span></a>
        </div>
      </div>

      {{-- Right: Card deck — visible on all screens --}}
      <div class="col-lg-7" id="heroParallaxCard" style="display:flex; flex-direction:column; align-items:center; justify-content:center;">
        <div class="hero-polaroid-wrap" id="cardDeck">
          <div class="polaroid-card" data-index="0">
            <img src="{{ asset('images/items/proyektor.jpg') }}" alt="Proyektor">
            <div class="p-label">Epson Projector</div>
            <div class="p-price">Rp 75.000/hari</div>
          </div>
          <div class="polaroid-card" data-index="1">
            <img src="{{ asset('images/items/gimbal-dji.jpg') }}" alt="DJI Gimbal">
            <div class="p-label">DJI Osmo Mobile</div>
            <div class="p-price">Rp 40.000/hari</div>
          </div>
          <div class="polaroid-card" data-index="2">
            <img src="{{ asset('images/items/tenda-camping.jpg') }}" alt="Tenda">
            <div class="p-label">Tenda Eiger 4P</div>
            <div class="p-price">Rp 50.000/hari</div>
          </div>
        </div>
      </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="scroll-indicator d-none d-lg-flex" style="margin-top:48px;">
      <span class="scroll-text">SCROLL</span>
      <div class="scroll-line"></div>
    </div>
  </div>
</section>

{{-- ── Philosophy Section ── --}}
<section class="philosophy-section">
  <div class="container" style="max-width:900px;">
    <span class="philosophy-label js-reveal" data-delay="1">OUR PHILOSOPHY</span>
    <h2 class="philosophy-quote js-reveal-scale" data-delay="2">
      <span class="part1">"Kepemilikan itu Sementara.<br></span>
      <span class="part2">Pengalaman adalah Segalanya."</span>
    </h2>
    <p class="philosophy-body js-reveal" data-delay="3">
      IPB Rental adalah sistem sewa kampus terverifikasi yang dibangun atas prinsip bahwa akses lebih penting dari kepemilikan. Kami menghubungkan mahasiswa dan komunitas kampus melalui platform terkurasi dan terpercaya.
    </p>
    <div class="philosophy-divider js-reveal" data-delay="4"></div>
  </div>
</section>

{{-- ── Featured Products ── --}}
<section class="products-section">
  <div class="container" style="max-width:1200px;">
    <div class="d-flex justify-content-between align-items-end mb-5 js-reveal">
      <h2 class="products-heading mb-0">Featured This Week</h2>
      <a href="{{ route('explore') }}" class="products-link">
        View All Items <i class="mdi mdi-arrow-right"></i>
      </a>
    </div>

    @if(count($featuredItems) > 0)
    <div class="row g-4">
      {{-- Large Left Card (1st item) --}}
      <div class="col-lg-6 js-reveal" data-delay="1">
        <a href="{{ route('items.show', $featuredItems[0]) }}" class="product-card">
          <div class="product-img-wrap" style="height: 300px;">
            <div style="position: absolute; top: 16px; left: 16px; z-index: 2;">
              <span class="badge-available">Available</span>
            </div>
            <img src="{{ $featuredItems[0]->first_foto_url }}" class="product-img h-100" alt="{{ $featuredItems[0]->nama }}"
                 onerror="this.onerror=null; this.src='{{ asset('images/items/' . ($catImgMap[$featuredItems[0]->kategori] ?? 'proyektor.jpg')) }}'">
          </div>
          <h3 class="product-name">{{ $featuredItems[0]->nama }}</h3>
          <div class="product-price">Rp {{ number_format($featuredItems[0]->harga_per_hari, 0, ',', '.') }} / hari</div>
        </a>
      </div>

      {{-- Smaller Right Cards (2nd & 3rd items) --}}
      <div class="col-lg-6">
        <div class="row g-4 h-100" id="smallProductCards">
          @foreach($featuredItems->skip(1)->take(2) as $item)
          <div class="col-md-6 col-lg-12 h-50">
            <a href="{{ route('items.show', $item) }}" class="product-card small">
              <div class="row g-0 h-100 align-items-center">
                <div class="col-5 h-100">
                  <div class="product-img-wrap h-100 mb-0" style="min-height: 140px;">
                    <div style="position: absolute; top: 12px; left: 12px; z-index: 2;">
                      <span class="badge-available" style="padding: 4px 8px; font-size: 10px;">Available</span>
                    </div>
                    <img src="{{ $item->first_foto_url }}" class="product-img h-100" alt="{{ $item->nama }}"
                         onerror="this.onerror=null; this.src='{{ asset('images/items/' . ($catImgMap[$item->kategori] ?? 'proyektor.jpg')) }}'">
                  </div>
                </div>
                <div class="col-7">
                  <div class="ps-4 d-flex flex-column h-100 justify-content-center">
                    <h3 class="product-name" style="font-size: 20px;">{{ Str::limit($item->nama, 35) }}</h3>
                    <div class="product-price" style="font-size: 15px;">Rp {{ number_format($item->harga_per_hari, 0, ',', '.') }} / hari</div>
                  </div>
                </div>
              </div>
            </a>
          </div>
          @endforeach
        </div>
      </div>
    </div>
    @else
    <div class="text-center py-5" style="color: var(--azure-accent);">Belum ada item tersedia.</div>
    @endif
  </div>
</section>

{{-- ── Process ── --}}
<section class="process-section" id="processSection">
  <div class="container" style="max-width:1200px; text-align: center;">
    <span class="process-label js-reveal">THE PROCESS</span>
    <h2 class="process-heading js-reveal" data-delay="1"><em>Simple from Start to Finish</em></h2>
  </div>

  <div class="timeline-wrap" id="timelineWrap">
    <!-- Background track -->
    <div class="timeline-track"></div>
    <!-- Animated fill -->
    <div class="timeline-fill" id="timelineFill"></div>

    <!-- Step 1: LEFT -->
    <div class="timeline-step timeline-step--left js-timeline-step">
      <div class="timeline-card">
        <div class="timeline-card__step"><span class="timeline-card__step-dot"></span>LANGKAH 01</div>
        <h3 class="timeline-card__title">Verifikasi Akun</h3>
        <p class="timeline-card__desc">Submit KTM kamu dan selesaikan proses verifikasi identitas singkat. Hanya butuh 2 menit.</p>
        <div class="timeline-card__bar"></div>
      </div>
      <div class="timeline-node">
        <div class="timeline-node__circle">
          <i class="mdi mdi-shield-check-outline"></i>
          <span class="timeline-node__num">01</span>
        </div>
      </div>
      <div class="timeline-spacer"></div>
    </div>

    <!-- Step 2: RIGHT -->
    <div class="timeline-step timeline-step--right js-timeline-step">
      <div class="timeline-spacer"></div>
      <div class="timeline-node">
        <div class="timeline-node__circle">
          <i class="mdi mdi-magnify"></i>
          <span class="timeline-node__num">02</span>
        </div>
      </div>
      <div class="timeline-card">
        <div class="timeline-card__step"><span class="timeline-card__step-dot"></span>LANGKAH 02</div>
        <h3 class="timeline-card__title">Pilih Barang</h3>
        <p class="timeline-card__desc">Telusuri katalog terkurasi kami. Ribuan barang dari mahasiswa terverifikasi siap untuk disewa.</p>
        <div class="timeline-card__bar"></div>
      </div>
    </div>

    <!-- Step 3: LEFT -->
    <div class="timeline-step timeline-step--left js-timeline-step">
      <div class="timeline-card">
        <div class="timeline-card__step"><span class="timeline-card__step-dot"></span>LANGKAH 03</div>
        <h3 class="timeline-card__title">Bayar DP 50%</h3>
        <p class="timeline-card__desc">Amankan rental dengan membayar DP 50% melalui sistem pembayaran terintegrasi yang aman.</p>
        <div class="timeline-card__bar"></div>
      </div>
      <div class="timeline-node">
        <div class="timeline-node__circle">
          <i class="mdi mdi-credit-card-outline"></i>
          <span class="timeline-node__num">03</span>
        </div>
      </div>
      <div class="timeline-spacer"></div>
    </div>

    <!-- Step 4: RIGHT -->
    <div class="timeline-step timeline-step--right js-timeline-step">
      <div class="timeline-spacer"></div>
      <div class="timeline-node">
        <div class="timeline-node__circle">
          <i class="mdi mdi-handshake-outline"></i>
          <span class="timeline-node__num">04</span>
        </div>
      </div>
      <div class="timeline-card">
        <div class="timeline-card__step"><span class="timeline-card__step-dot"></span>LANGKAH 04</div>
        <h3 class="timeline-card__title">Ambil & Pakai</h3>
        <p class="timeline-card__desc">Hubungi pemilik dan ambil barang langsung di area kampus. Semuanya transparan dan aman.</p>
        <div class="timeline-card__bar"></div>
      </div>
    </div>

    <!-- Step 5: LEFT -->
    <div class="timeline-step timeline-step--left js-timeline-step">
      <div class="timeline-card">
        <div class="timeline-card__step"><span class="timeline-card__step-dot"></span>LANGKAH 05</div>
        <h3 class="timeline-card__title">Kembalikan & Selesai</h3>
        <p class="timeline-card__desc">Setelah selesai, kembalikan barang ke pemilik dan lunasi sisa pembayaran. Sesederhana itu.</p>
        <div class="timeline-card__bar"></div>
      </div>
      <div class="timeline-node">
        <div class="timeline-node__circle">
          <i class="mdi mdi-check-circle-outline"></i>
    </div>
  </div>
</section>

{{-- ── Stats ── --}}
<section class="stats-section" id="statsSection">
  <div class="container" style="max-width:1000px; text-align: center;">
    <h2 class="stats-heading js-reveal">Trusted by the Campus Community</h2>
    <div class="row align-items-center justify-content-center mt-5">
      <div class="col-md-3 stat-block js-reveal" data-delay="1">
        <div class="stat-number-text" data-count="500" data-suffix="++">0</div>
        <div class="stat-label-text">Verified Users</div>
      </div>
      <div class="col-md-1 d-none d-md-flex justify-content-center"><div class="stats-divider-line"></div></div>
      
      <div class="col-md-3 stat-block js-reveal" data-delay="2">
        <div class="stat-number-text" data-count="380" data-suffix="">0</div>
        <div class="stat-label-text">Active Rentals</div>
      </div>
      <div class="col-md-1 d-none d-md-flex justify-content-center"><div class="stats-divider-line"></div></div>
      
      <div class="col-md-3 stat-block js-reveal" data-delay="3">
        <div class="stat-number-text" data-count="98" data-suffix="%">0</div>
        <div class="stat-label-text">Success Rate</div>
      </div>
    </div>
  </div>
</section>

{{-- ── Final CTA ── --}}
<section class="cta-section" id="ctaSection">
  <div class="container" style="max-width:800px;">
    <h2 class="cta-heading">
      <span class="part1">Start Your</span>
      <span class="part2">Rental Journey</span>
      <span class="part3">Today.</span>
    </h2>
    <p class="cta-subtitle">
      Bergabung dengan komunitas rental terbesar di lingkungan kampus. Daftar sekarang juga!
    </p>
    <a href="{{ route('register') }}" class="btn-cta-final">
      Daftar Sekarang <i class="mdi mdi-arrow-right arrow-icon"></i>
    </a>
  </div>
</section>

@push('scripts')
<script>
(function() {
  /* ── Respect prefers-reduced-motion ── */
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ═══════════════════════════════════
     1. INTERSECTION OBSERVER — reveal
     ═══════════════════════════════════ */
  if (!prefersReducedMotion) {
    const revealTargets = document.querySelectorAll(
      '.js-reveal, .js-reveal-left, .js-reveal-right, .js-reveal-scale, .js-step-icon, .process-line'
    );

    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.15 });

    revealTargets.forEach(el => revealObserver.observe(el));

    /* ── CTA section split-headline ── */
    const ctaSection = document.getElementById('ctaSection');
    if (ctaSection) {
      const ctaObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            ctaSection.classList.add('is-visible');
            ctaObserver.unobserve(ctaSection);
          }
        });
      }, { threshold: 0.2 });
      ctaObserver.observe(ctaSection);
    }

    /* ─────────────────────────────────
       2. PRODUCT CARDS — small stagger
       ───────────────────────────────── */
    const smallCards = document.querySelectorAll('#smallProductCards > div');
    smallCards.forEach((card, i) => {
      card.classList.add('js-reveal');
      card.setAttribute('data-delay', String(i + 2));
      revealObserver.observe(card);
    });

    /* ═══════════════════════════════════
       3. STAT COUNTER
       ═══════════════════════════════════ */
    const statEls = document.querySelectorAll('[data-count]');
    let countersDone = false;

    const countUp = (el) => {
      const target = parseInt(el.getAttribute('data-count'), 10);
      const suffix = el.getAttribute('data-suffix') || '';
      const duration = 1800;
      const start = performance.now();

      const tick = (now) => {
        const elapsed = now - start;
        const progress = Math.min(elapsed / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3); /* ease-out cubic */
        const value = Math.round(eased * target);
        el.textContent = value + suffix;
        if (progress < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };

    const statsSection = document.getElementById('statsSection');
    if (statsSection) {
      const statsObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting && !countersDone) {
            countersDone = true;
            statEls.forEach(el => countUp(el));
            statsObserver.unobserve(statsSection);
          }
        });
      }, { threshold: 0.3 });
      statsObserver.observe(statsSection);
    }

    /* ═══════════════════════════════════
       4. HERO PARALLAX
       ═══════════════════════════════════ */
    const heroCard = document.getElementById('heroParallaxCard');
    if (heroCard) {
      const heroBottom = heroCard.closest('.hero-section').getBoundingClientRect().bottom + window.scrollY;
      window.addEventListener('scroll', () => {
        const sy = window.scrollY;
        if (sy < heroBottom) {
          heroCard.style.transform = 'translateY(' + (sy * -0.18) + 'px)';
        }
      }, { passive: true });
    }

    /* ═══════════════════════════════════
       5. TIMELINE SCROLL-DRIVEN FILL
       ═══════════════════════════════════ */
    const timelineWrap = document.getElementById('timelineWrap');
    const timelineFill = document.getElementById('timelineFill');

    if (timelineWrap && timelineFill) {
      /* ─ Reveal each card from its side as user scrolls ─ */
      const timelineSteps = document.querySelectorAll('.js-timeline-step');
      timelineSteps.forEach((step, i) => {
        const card = step.querySelector('.timeline-card');
        const node = step.querySelector('.timeline-node__circle');
        if (!card) return;

        const isLeft = step.classList.contains('timeline-step--left');
        const delay  = i * 0.04;

        card.style.opacity   = '0';
        card.style.transform = isLeft ? 'translateX(-48px)' : 'translateX(48px)';
        card.style.transition = `opacity 0.7s ease-out ${delay}s, transform 0.7s cubic-bezier(0.16,1,0.3,1) ${delay}s`;

        if (node) {
          node.style.opacity   = '0';
          node.style.transform = 'scale(0.5)';
          node.style.transition = `opacity 0.45s ease-out ${delay + 0.1}s, transform 0.45s cubic-bezier(0.16,1,0.3,1) ${delay + 0.1}s`;
        }

        const stepObs = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting) {
              card.style.opacity   = '1';
              card.style.transform = 'translateX(0)';
              if (node) { node.style.opacity = '1'; node.style.transform = 'scale(1)'; }
              stepObs.unobserve(step);
            }
          });
        }, { threshold: 0.25 });
        stepObs.observe(step);
      });

      /* ─ Drive fill-line height with scroll ─ */
      const updateFill = () => {
        const rect     = timelineWrap.getBoundingClientRect();
        const wrapH    = timelineWrap.offsetHeight;
        const winH     = window.innerHeight;
        const start    = rect.top  - winH * 0.8;
        const end      = rect.bottom - winH * 0.25;
        const range    = end - start;
        if (range <= 0) return;
        const progress = Math.min(Math.max(-start / range, 0), 1);
        timelineFill.style.height = (progress * wrapH) + 'px';
      };

      window.addEventListener('scroll', updateFill, { passive: true });
      updateFill();
    }

    /* ═══════════════════════════════════
       6. HERO CARD DECK — AUTO + DRAG
       ═══════════════════════════════════ */
    const deck = document.getElementById('cardDeck');
    if (deck) {
      const cards = Array.from(deck.querySelectorAll('.polaroid-card'));
      const total = cards.length;
      let topIdx = total - 1;
      let isHovered = false;
      let isDragging = false;
      let autoTimer = null;

      /* Arrange stack visually */
      const stack = (animated = true) => {
        cards.forEach((c, i) => {
          const d = (topIdx - i + total) % total; // 0 = top
          const rots = [0, -5, 5];
          const rot = rots[d] ?? (d % 2 === 0 ? -5 : 5);
          const sc = 1 - d * 0.05;
          const ty = d * 10;
          c.style.transition = animated ? 'transform 0.5s cubic-bezier(.16,1,.3,1), box-shadow 0.3s, opacity 0.3s' : 'none';
          c.style.transform = `rotate(${rot}deg) scale(${sc}) translateY(${ty}px)`;
          c.style.zIndex = total - d;
          c.style.opacity = d < total ? '1' : '0';
          c.style.boxShadow = d === 0
            ? '0 28px 56px rgba(46,65,86,.2)'
            : `0 ${8 + d * 6}px ${24 + d * 8}px rgba(46,65,86,${0.05 + d * 0.02})`;
        });
      };
      stack(false);

      /* Fling the top card off to the left, then cycle */
      const swipeNext = () => {
        const top = cards[topIdx];
        top.style.transition = 'transform 0.5s cubic-bezier(.16,1,.3,1), opacity 0.4s';
        top.style.transform = 'translate(-520px, -20px) rotate(-20deg)';
        top.style.opacity = '0';
        top.style.zIndex = 0;
        setTimeout(() => {
          topIdx = (topIdx - 1 + total) % total;
          stack();
        }, 480);
      };

      /* Auto cycle */
      const startAuto = () => {
        clearInterval(autoTimer);
        autoTimer = setInterval(() => {
          if (!isHovered && !isDragging) swipeNext();
        }, 3500);
      };
      startAuto();

      deck.addEventListener('mouseenter', () => { isHovered = true; });
      deck.addEventListener('mouseleave', () => { isHovered = false; });

      /* Manual drag */
      let startX = 0, curCard = null;

      const onStart = x => {
        curCard = cards[topIdx];
        startX = x;
        isDragging = true;
        clearInterval(autoTimer);
        curCard.style.transition = 'box-shadow .2s';
        curCard.style.cursor = 'grabbing';
      };
      const onMove = x => {
        if (!isDragging || !curCard) return;
        const dx = x - startX;
        const rot = dx * 0.07;
        curCard.style.transform = `translate(${dx}px, ${Math.abs(dx) * 0.05}px) rotate(${rot}deg)`;
        curCard.style.boxShadow = '0 36px 72px rgba(46,65,86,.22)';
      };
      const onEnd = x => {
        if (!isDragging || !curCard) return;
        isDragging = false;
        curCard.style.cursor = 'grab';
        const dx = x - startX;
        if (Math.abs(dx) > 80) {
          const dir = dx > 0 ? 1 : -1;
          curCard.style.transition = 'transform .48s cubic-bezier(.16,1,.3,1), opacity .35s';
          curCard.style.transform = `translate(${dir * 560}px, 20px) rotate(${dir * 22}deg)`;
          curCard.style.opacity = '0';
          curCard.style.zIndex = 0;
          setTimeout(() => { topIdx = (topIdx - 1 + total) % total; stack(); startAuto(); }, 460);
        } else {
          stack(); startAuto();
        }
        curCard = null;
      };

      deck.addEventListener('mousedown', e => onStart(e.clientX));
      window.addEventListener('mousemove', e => { if (isDragging) onMove(e.clientX); });
      window.addEventListener('mouseup',   e => onEnd(e.clientX));
      deck.addEventListener('touchstart', e => onStart(e.touches[0].clientX), { passive: true });
      deck.addEventListener('touchmove',  e => { if (isDragging) onMove(e.touches[0].clientX); }, { passive: true });
      deck.addEventListener('touchend',   e => onEnd(e.changedTouches[0].clientX));
    }

  } /* end prefersReducedMotion check */

})();
</script>
@endpush
@endsection
