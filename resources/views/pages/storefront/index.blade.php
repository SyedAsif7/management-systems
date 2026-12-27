<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="theme-color" content="#063D2E">
<link rel="icon" type="image/png" href="{{ asset('assets/images/altaqwa-logo-transparent.png') }}">
@include('partials.pwa_head')
<title>AL-TAQWA Institute of Islamic Studies — Global Online Islamic Academy</title>

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('assets/css/altaqwa-theme.css') }}?v=20261215">

<style>
/* ==========================================================================
   AL-TAQWA INSTITUTE — MODERN ISLAMIC ACADEMY DESIGN SYSTEM
   ========================================================================== */
:root {
  --primary: #063D2E;
  --primary-dark: #03251C;
  --primary-light: #0B5742;
  --primary-surface: #F0F6F3;
  --gold: #C9A35A;
  --gold-light: #DFBA6B;
  --gold-dark: #9F7E3A;
  --cream: #FAF9F5;
  --cream-alt: #F3EFE6;
  --white: #FFFFFF;
  --ink: #14261F;
  --ink-soft: #2D433A;
  --muted: #5F7369;
  --border: #E5E0D5;
  --border-light: #EEEAE1;
  --shadow-sm: 0 2px 8px rgba(6, 61, 46, 0.05);
  --shadow-md: 0 8px 24px rgba(6, 61, 46, 0.08);
  --shadow-lg: 0 16px 40px rgba(6, 61, 46, 0.12);
  --radius-sm: 8px;
  --radius-md: 14px;
  --radius-lg: 20px;
  --radius-pill: 9999px;
  --font-serif: "Playfair Display", Georgia, serif;
  --font-arabic: "Amiri", "Traditional Arabic", serif;
  --font-sans: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
}

* { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; font-size: 16px; }
body {
  background-color: var(--cream);
  color: var(--ink);
  font-family: var(--font-sans);
  line-height: 1.6;
  overflow-x: hidden;
  -webkit-font-smoothing: antialiased;
}

a { color: inherit; text-decoration: none; transition: all 0.2s ease; }
button, input, select, textarea { font-family: inherit; font-size: inherit; }
button { cursor: pointer; border: none; background: none; }
img { max-width: 100%; height: auto; display: block; }

.wrap { width: min(1200px, 92%); margin: 0 auto; }

/* ----------------- Header / Navigation ----------------- */
.nav-header {
  background: var(--primary);
  position: sticky;
  top: 0;
  z-index: 1030;
  border-bottom: 2px solid var(--gold);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.25);
  backdrop-filter: blur(8px);
}
.navin {
  display: flex;
  align-items: center;
  justify-content: space-between;
  height: 72px;
  gap: 16px;
}
.brand {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-shrink: 0;
  text-decoration: none;
}
.brandmark {
  width: 60px;
  height: 60px;
  border-radius: 0;
  overflow: visible;
  border: none;
  box-shadow: none;
  flex-shrink: 0;
  background: transparent;
  padding: 0;
  display: flex;
  align-items: center;
  justify-content: center;
}
.brandmark img {
  width: 100%;
  height: 100%;
  object-fit: contain;
  display: block;
  background: transparent;
}
.brand-titles {
  display: flex;
  flex-direction: column;
  justify-content: center;
}
.brand-name, .brand-titles strong {
  display: block;
  font-family: var(--font-sans), 'Inter', sans-serif;
  font-size: 1.24rem;
  font-weight: 800;
  letter-spacing: 0.04em;
  color: #FFFFFF;
  line-height: 1.05;
  white-space: nowrap;
}
.brand-name span, .brand-titles strong span {
  color: var(--gold);
}
.brand-subname {
  display: block;
  font-family: var(--font-sans), 'Inter', sans-serif;
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.11em;
  text-transform: uppercase;
  color: #DFBA6B;
  line-height: 1.15;
  margin-top: 3px;
  white-space: nowrap;
}

.nav-menu {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 4px;
  flex: 1 1 auto;
}
.navlink-item {
  color: #E2EEE8;
  font-family: var(--font-sans), 'Inter', sans-serif;
  font-size: 0.84rem;
  font-weight: 600;
  padding: 7px 12px;
  border-radius: var(--radius-pill);
  transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
  white-space: nowrap;
  display: inline-flex;
  align-items: center;
  line-height: 1.2;
  text-decoration: none;
}
.navlink-item:hover {
  background: rgba(255, 255, 255, 0.09);
  color: #FFFFFF;
  transform: translateY(-1px);
}
.navlink-item.active {
  background: var(--gold);
  color: var(--primary-dark) !important;
  font-weight: 700;
  box-shadow: 0 2px 8px rgba(201, 163, 90, 0.3);
}

.nav-actions {
  display: flex;
  align-items: center;
  gap: 10px;
  flex-shrink: 0;
}
.nav-actions .taqwa-coin-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  background: rgba(201, 163, 90, 0.12);
  border: 1px solid rgba(201, 163, 90, 0.45);
  color: #F7E7B4;
  padding: 6px 12px;
  border-radius: var(--radius-pill);
  font-size: 0.8rem;
  font-weight: 700;
  white-space: nowrap;
  line-height: 1;
}
.nav-btn {
  padding: 8px 18px !important;
  font-size: 0.82rem !important;
  font-weight: 700 !important;
  white-space: nowrap !important;
  height: 38px !important;
  line-height: 1 !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  text-decoration: none !important;
}

.nav-toggle-btn {
  display: none;
  width: 40px;
  height: 40px;
  border-radius: var(--radius-sm);
  border: 1.5px solid var(--gold);
  background: rgba(201, 163, 90, 0.1);
  cursor: pointer;
  padding: 0;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  gap: 5px;
  transition: all 0.2s ease;
}
.nav-toggle-btn:hover {
  background: rgba(201, 163, 90, 0.2);
}
.toggle-bar {
  width: 20px;
  height: 2px;
  background: var(--gold);
  border-radius: 2px;
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.nav-toggle-btn.open .toggle-bar:nth-child(1) {
  transform: translateY(7px) rotate(45deg);
}
.nav-toggle-btn.open .toggle-bar:nth-child(2) {
  opacity: 0;
  transform: scaleX(0);
}
.nav-toggle-btn.open .toggle-bar:nth-child(3) {
  transform: translateY(-7px) rotate(-45deg);
}

.nav-mobile-drawer {
  display: none;
  background: var(--primary-dark);
  border-bottom: 2px solid var(--gold);
  box-shadow: 0 16px 36px rgba(0, 0, 0, 0.45);
  overflow: hidden;
  max-height: 0;
  transition: max-height 0.35s ease-out;
}
.nav-mobile-drawer.open {
  display: block;
  max-height: 520px;
}
.mobile-drawer-inner {
  width: min(1200px, 92%);
  margin: 0 auto;
  padding: 18px 0 24px;
}
.mobile-nav-links {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 18px;
}
.mobile-navlink {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #E2EEE8;
  font-size: 0.94rem;
  font-weight: 600;
  padding: 10px 14px;
  border-radius: var(--radius-sm);
  background: rgba(255, 255, 255, 0.03);
  border-left: 2px solid transparent;
  transition: all 0.2s ease;
  text-decoration: none;
}
.mobile-navlink:hover, .mobile-navlink:active {
  background: rgba(255, 255, 255, 0.08);
  color: #FFFFFF;
  border-left-color: var(--gold);
}
.mobile-navlink.active {
  background: rgba(201, 163, 90, 0.15);
  color: var(--gold-light);
  border-left-color: var(--gold);
  font-weight: 700;
}
.mobile-navlink .nav-bullet {
  color: var(--gold);
  font-size: 0.8rem;
}
.mobile-drawer-footer {
  padding-top: 16px;
  border-top: 1px solid rgba(201, 163, 90, 0.2);
}
.mobile-coin-box {
  display: flex;
  align-items: center;
  justify-content: center;
  background: rgba(201, 163, 90, 0.12);
  border: 1px solid rgba(201, 163, 90, 0.3);
  padding: 8px 14px;
  border-radius: var(--radius-pill);
  color: #F7E7B4;
  font-size: 0.85rem;
  margin-bottom: 12px;
}
.mobile-btn-grid {
  display: flex;
  gap: 10px;
}

.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 10px 22px;
  border-radius: var(--radius-pill);
  font-size: 0.88rem;
  font-weight: 700;
  transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}
.btn-gold {
  background: linear-gradient(135deg, var(--gold) 0%, var(--gold-light) 100%);
  color: var(--primary-dark) !important;
  box-shadow: 0 4px 14px rgba(201, 163, 90, 0.35);
}
.btn-gold:hover {
  background: linear-gradient(135deg, var(--gold-light) 0%, #EBD08C 100%);
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(201, 163, 90, 0.45);
}
.btn-green {
  background: var(--primary);
  color: #FFFFFF !important;
  box-shadow: 0 4px 14px rgba(6, 61, 46, 0.25);
}
.btn-green:hover {
  background: var(--primary-light);
  transform: translateY(-2px);
  box-shadow: 0 6px 18px rgba(6, 61, 46, 0.35);
}
.btn-outline-gold {
  border: 1.5px solid var(--gold);
  color: var(--gold) !important;
  background: transparent;
}
.btn-outline-gold:hover {
  background: var(--gold);
  color: var(--primary-dark) !important;
  transform: translateY(-2px);
}
.btn-outline-green {
  border: 1.5px solid var(--primary);
  color: var(--primary) !important;
  background: transparent;
}
.btn-outline-green:hover {
  background: var(--primary);
  color: #FFFFFF !important;
  transform: translateY(-2px);
}

/* ----------------- Subheroes & Pageviews ----------------- */
.pageview { display: none; }
.pageview.active { display: block; animation: fadeIn 0.3s ease-out; }
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(6px); }
  to { opacity: 1; transform: translateY(0); }
}

.subhero {
  background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 65%, var(--primary-light) 100%);
  color: #FFFFFF;
  padding: 60px 0 54px;
  position: relative;
  border-bottom: 3px solid var(--gold);
  overflow: hidden;
}
.subhero::after {
  content: "";
  position: absolute;
  inset: 0;
  background-image: radial-gradient(rgba(201, 163, 90, 0.15) 1px, transparent 1px);
  background-size: 24px 24px;
  pointer-events: none;
}
.subhero-eyebrow {
  display: inline-block;
  font-size: 0.75rem;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: var(--gold);
  font-weight: 800;
  margin-bottom: 8px;
}
.subhero h1 {
  font-family: var(--font-serif);
  font-size: clamp(2rem, 3.5vw, 3rem);
  font-weight: 700;
  line-height: 1.2;
  margin-bottom: 12px;
  color: #FFFFFF;
}
.subhero p {
  color: #D3E6DC;
  font-size: 1.05rem;
  max-width: 720px;
  line-height: 1.6;
}
.page-content {
  padding: 56px 0 80px;
}

/* ----------------- Home Hero ----------------- */
.hero {
  background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 55%, #0B4F3B 100%);
  color: #FFFFFF;
  position: relative;
  overflow: hidden;
  padding: 80px 0 90px;
  border-bottom: 3px solid var(--gold);
}
.hero::after {
  content: "";
  position: absolute;
  inset: 0;
  background-image: radial-gradient(rgba(201, 163, 90, 0.18) 1px, transparent 1px);
  background-size: 26px 26px;
  pointer-events: none;
}
.hero-grid {
  display: grid;
  grid-template-columns: 1fr;
  max-width: 860px;
  margin-inline: auto;
  text-align: center;
  align-items: center;
  gap: 32px;
  position: relative;
  z-index: 2;
}
.bismillah-watermark {
  font-family: var(--font-arabic);
  font-size: 2.2rem;
  color: var(--gold);
  line-height: 1;
  margin-bottom: 14px;
  text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}
.hero-tag {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(201, 163, 90, 0.15);
  border: 1px solid rgba(201, 163, 90, 0.35);
  color: #F8E8C9;
  padding: 5px 14px;
  border-radius: var(--radius-pill);
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  margin-bottom: 16px;
}
.hero h1 {
  font-family: var(--font-serif);
  font-size: clamp(2.3rem, 4.4vw, 3.8rem);
  line-height: 1.12;
  font-weight: 700;
  margin-bottom: 18px;
  letter-spacing: -0.01em;
}
.hero h1 em {
  font-style: normal;
  color: var(--gold);
}
.hero p {
  color: #D7ECE3;
  font-size: 1.12rem;
  line-height: 1.65;
  max-width: 660px;
  margin: 0 auto 30px;
}
.hero-actions {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 14px;
  flex-wrap: wrap;
  margin-bottom: 36px;
}
.hero-trust {
  display: flex;
  justify-content: center;
  gap: 22px;
  flex-wrap: wrap;
  color: #BDDDD0;
  font-size: 0.82rem;
  font-weight: 600;
}
.hero-trust span {
  display: inline-flex;
  align-items: center;
  gap: 6px;
}
.hero-trust span::before {
  content: "✦";
  color: var(--gold);
}

.hero-visual {
  position: relative;
  display: flex;
  justify-content: center;
}
.hero-arch-card {
  width: min(420px, 100%);
  background: linear-gradient(160deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0.02) 100%);
  border: 2px solid rgba(201, 163, 90, 0.45);
  border-radius: 210px 210px var(--radius-lg) var(--radius-lg);
  padding: 40px 28px 32px;
  text-align: center;
  box-shadow: inset 0 0 0 8px rgba(201, 163, 90, 0.08), 0 20px 50px rgba(0, 0, 0, 0.35);
  backdrop-filter: blur(8px);
  position: relative;
}
.hero-arch-card img {
  width: 140px;
  height: 140px;
  border-radius: 28px;
  margin: 0 auto 16px;
  box-shadow: 0 12px 30px rgba(0, 0, 0, 0.4);
  border: 2px solid var(--gold);
}
.hero-arch-card h3 {
  font-family: var(--font-serif);
  font-size: 1.7rem;
  color: #FFFFFF;
  margin-bottom: 6px;
}
.hero-arch-card p {
  font-size: 0.75rem;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: var(--gold);
  font-weight: 700;
  margin-bottom: 20px;
}
.hero-floating-badge {
  position: absolute;
  background: #FFFFFF;
  color: var(--primary-dark);
  padding: 10px 16px;
  border-radius: var(--radius-md);
  box-shadow: var(--shadow-lg);
  font-size: 0.78rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 8px;
  border: 1px solid var(--border);
}
.hero-floating-badge b {
  display: block;
  font-size: 0.95rem;
  color: var(--primary);
  line-height: 1.1;
}
.badge-top-left { top: 28px; left: -20px; }
.badge-bottom-right { bottom: 18px; right: -15px; }

/* ----------------- Stats Banner ----------------- */
.stats-banner {
  background: #FFFFFF;
  border-bottom: 1px solid var(--border);
  box-shadow: var(--shadow-sm);
}
.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
}
.stat-box {
  padding: 24px 18px;
  text-align: center;
  border-right: 1px solid var(--border);
}
.stat-box:last-child { border-right: none; }
.stat-box strong {
  display: block;
  font-family: var(--font-serif);
  font-size: 2.1rem;
  font-weight: 700;
  color: var(--primary);
  line-height: 1.1;
  margin-bottom: 4px;
}
.stat-box span {
  font-size: 0.8rem;
  color: var(--muted);
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

/* ----------------- Section Header ----------------- */
.section { padding: 76px 0; }
.section-head {
  text-align: center;
  max-width: 680px;
  margin: 0 auto 44px;
}
.section-head .eyebrow {
  color: var(--gold-dark);
  font-size: 0.75rem;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  font-weight: 800;
  margin-bottom: 8px;
}
.section-head h2 {
  font-family: var(--font-serif);
  font-size: clamp(1.9rem, 3.2vw, 2.7rem);
  font-weight: 700;
  color: var(--primary-dark);
  line-height: 1.22;
  margin-bottom: 12px;
}
.section-head p {
  color: var(--muted);
  font-size: 1rem;
  line-height: 1.6;
}

/* ----------------- Category Quick Pathways ----------------- */
.pathway-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  margin-bottom: 48px;
}
.pathway-card {
  background: #FFFFFF;
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 24px 20px;
  box-shadow: var(--shadow-sm);
  transition: all 0.25s ease;
  display: flex;
  flex-direction: column;
  cursor: pointer;
  position: relative;
  overflow: hidden;
}
.pathway-card:hover {
  transform: translateY(-4px);
  border-color: var(--gold);
  box-shadow: var(--shadow-md);
}
.is-scroll-reveal {
  opacity: 0;
  transform: translateY(32px);
  transition: opacity 0.6s ease, transform 0.6s cubic-bezier(0.2, 0.7, 0.2, 1);
}
.is-scroll-reveal.is-visible {
  opacity: 1;
  transform: translateY(0);
}
.is-scroll-reveal.is-visible:hover {
  transform: translateY(-4px);
}
.is-scroll-reveal:nth-child(2) { transition-delay: 0.08s; }
.is-scroll-reveal:nth-child(3) { transition-delay: 0.16s; }
.is-scroll-reveal:nth-child(4) { transition-delay: 0.24s; }
@media (prefers-reduced-motion: reduce) {
  .is-scroll-reveal {
    opacity: 1;
    transform: none;
    transition: none;
  }
}
.pathway-icon {
  width: 52px;
  height: 52px;
  border-radius: var(--radius-md);
  background: var(--primary-surface);
  color: var(--primary);
  display: grid;
  place-items: center;
  font-size: 1.6rem;
  margin-bottom: 16px;
}
.pathway-card h3 {
  font-family: var(--font-serif);
  font-size: 1.25rem;
  color: var(--primary-dark);
  margin-bottom: 6px;
}
.pathway-card p {
  font-size: 0.84rem;
  color: var(--muted);
  line-height: 1.5;
  margin-bottom: 14px;
  flex: 1;
}
.pathway-meta {
  font-size: 0.75rem;
  font-weight: 700;
  color: var(--gold-dark);
  display: flex;
  align-items: center;
  gap: 4px;
}

/* ----------------- Course Cards ----------------- */
.cards {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}
.course-card {
  background: #FFFFFF;
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  overflow: hidden;
  box-shadow: var(--shadow-sm);
  display: flex;
  flex-direction: column;
  transition: all 0.28s cubic-bezier(0.16, 1, 0.3, 1);
  position: relative;
}
.course-card:hover {
  transform: translateY(-6px);
  box-shadow: var(--shadow-lg);
  border-color: rgba(201, 163, 90, 0.6);
}
.course-top-banner {
  height: 195px;
  background-size: cover;
  background-position: center;
  position: relative;
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  padding: 14px;
  border-bottom: 2px solid rgba(201, 163, 90, 0.35);
}
.course-top-banner::after {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(3, 37, 28, 0.4) 0%, rgba(3, 37, 28, 0.05) 45%, rgba(3, 37, 28, 0.85) 100%);
  pointer-events: none;
}
.course-icon-badge {
  position: relative;
  z-index: 2;
  font-size: 1.6rem;
  filter: drop-shadow(0 2px 5px rgba(0,0,0,0.7));
}
.course-badges-wrap {
  position: relative;
  z-index: 2;
  display: flex;
  gap: 6px;
  flex-wrap: wrap;
  justify-content: flex-end;
}
.course-pill {
  font-size: 0.68rem;
  font-weight: 800;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  padding: 4px 10px;
  border-radius: var(--radius-pill);
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
}
.pill-cat {
  background: rgba(6, 61, 46, 0.88);
  color: #FFFFFF;
  backdrop-filter: blur(4px);
  border: 1px solid rgba(255, 255, 255, 0.3);
}
.pill-free {
  background: #14644A;
  color: #FFFFFF;
}
.pill-sub {
  background: #063D2E;
  color: #FFFFFF;
  border: 1px solid rgba(255, 255, 255, 0.3);
}
.pill-refundable {
  background: var(--gold);
  color: var(--primary-dark);
}

.course-body {
  padding: 22px;
  display: flex;
  flex-direction: column;
  flex: 1;
}
.course-track-label {
  font-size: 0.72rem;
  font-weight: 800;
  letter-spacing: 0.1em;
  text-transform: uppercase;
  color: var(--gold-dark);
  margin-bottom: 4px;
}
.course-title {
  font-family: var(--font-serif);
  font-size: 1.25rem;
  line-height: 1.3;
  color: var(--primary-dark);
  margin-bottom: 8px;
  min-height: 50px;
}
.course-desc {
  font-size: 0.86rem;
  color: var(--muted);
  line-height: 1.55;
  margin-bottom: 18px;
  flex: 1;
}

.course-specs {
  background: var(--cream-alt);
  border-radius: var(--radius-sm);
  padding: 10px 14px;
  margin-bottom: 18px;
  font-size: 0.78rem;
  display: flex;
  flex-direction: column;
  gap: 6px;
  border: 1px solid rgba(0,0,0,0.04);
}
.specs-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.specs-row b {
  color: var(--ink);
  font-weight: 600;
}
.course-price-highlight {
  font-size: 0.95rem;
  font-weight: 800;
  color: var(--primary);
}
.sisters-badge {
  color: #B3261E;
  font-weight: 700;
  font-size: 0.76rem;
}

.course-foot {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 14px;
  border-top: 1px solid var(--border);
  gap: 10px;
}
.btn-details {
  font-size: 0.84rem;
  font-weight: 700;
  color: var(--primary);
  display: inline-flex;
  align-items: center;
  gap: 4px;
}
.btn-details:hover {
  color: var(--gold-dark);
}

/* ----------------- Sliders (Home) ----------------- */
.slider-container {
  position: relative;
  padding: 0 32px;
}
.slider-track {
  display: flex;
  gap: 24px;
  overflow-x: auto;
  scroll-snap-type: x mandatory;
  scroll-behavior: smooth;
  padding: 12px 4px 28px;
  scrollbar-width: none;
}
.slider-track::-webkit-scrollbar { display: none; }
.slider-track > * {
  flex: 0 0 calc((100% - 48px) / 3);
  scroll-snap-align: start;
  min-width: 0;
}
#homeCourses.slider-track > * {
  flex: 0 0 calc((100% - 72px) / 4);
}
.unified-course-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08) !important;
}
.slider-btn {
  position: absolute;
  top: calc(50% - 24px);
  width: 48px;
  height: 48px;
  border-radius: 50%;
  border: 2px solid var(--gold);
  background: var(--primary);
  color: var(--gold);
  font-size: 1.6rem;
  display: grid;
  place-items: center;
  box-shadow: 0 8px 24px rgba(6, 61, 46, 0.3);
  z-index: 10;
  cursor: pointer;
  transition: all 0.2s ease;
}
.slider-btn.prev { left: -8px; }
.slider-btn.next { right: -8px; }
.slider-btn:hover { background: var(--primary-light); color: #FFFFFF; transform: scale(1.05); }
.slider-btn[disabled] { opacity: 0.3; cursor: default; }
.slider-dots {
  display: flex;
  justify-content: center;
  gap: 8px;
  margin-top: 6px;
}
.slider-dots button {
  width: 10px;
  height: 10px;
  border-radius: 99px;
  background: rgba(6, 61, 46, 0.2);
  transition: all 0.25s ease;
  cursor: pointer;
}
.slider-dots button.on {
  width: 28px;
  background: var(--gold);
}

/* ----------------- Filter Chips ----------------- */
.filter-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 28px;
}
.filter-chip {
  border: 1.5px solid var(--border);
  background: #FFFFFF;
  color: var(--ink-soft);
  border-radius: var(--radius-pill);
  padding: 8px 18px;
  font-weight: 700;
  font-size: 0.85rem;
  transition: all 0.2s ease;
}
.filter-chip:hover {
  border-color: var(--primary);
  color: var(--primary);
}
.filter-chip.on {
  background: var(--primary);
  color: #FFFFFF;
  border-color: var(--primary);
}

.search-field {
  max-width: 480px;
  position: relative;
  margin-bottom: 28px;
}
.search-field input {
  width: 100%;
  padding: 13px 18px;
  border-radius: var(--radius-pill);
  border: 1.5px solid var(--border);
  background: #FFFFFF;
  color: var(--ink);
  font-size: 0.92rem;
  outline: none;
  transition: all 0.2s ease;
}
.search-field input:focus {
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(6, 61, 46, 0.1);
}

/* ----------------- Faculty / Scholars Cards ----------------- */
.teachers-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 28px;
}
.teacher-card {
  background: #FFFFFF;
  border: 1px solid rgba(201, 163, 90, 0.28);
  border-radius: 18px;
  overflow: hidden;
  box-shadow: 0 8px 24px rgba(6, 61, 46, 0.05);
  display: flex;
  flex-direction: column;
  transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
  position: relative;
}
.teacher-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 18px 40px rgba(6, 61, 46, 0.12);
  border-color: var(--gold);
}
#homeTeachers .teacher-card.is-faculty-reveal,
#tGrid .teacher-card.is-faculty-reveal {
  opacity: 0;
  transform: translateX(36px) scale(0.96);
  transition: opacity 0.65s ease, transform 0.65s cubic-bezier(0.2, 0.7, 0.2, 1);
}
#homeTeachers .teacher-card.is-faculty-reveal:nth-child(even),
#tGrid .teacher-card.is-faculty-reveal:nth-child(even) {
  transform: translateX(-36px) scale(0.96);
}
#homeTeachers .teacher-card.is-faculty-reveal.is-faculty-visible,
#tGrid .teacher-card.is-faculty-reveal.is-faculty-visible {
  opacity: 1;
  transform: translateX(0) scale(1);
}
#homeTeachers .teacher-card.is-faculty-reveal.is-faculty-visible:hover,
#tGrid .teacher-card.is-faculty-reveal.is-faculty-visible:hover {
  transform: translateY(-6px) scale(1);
}
@media (prefers-reduced-motion: reduce) {
  #homeTeachers .teacher-card.is-faculty-reveal,
  #tGrid .teacher-card.is-faculty-reveal {
    opacity: 1;
    transform: none;
    transition: none;
  }
}
.teacher-card-accent-bar {
  height: 5px;
  background: linear-gradient(90deg, #063D2E 0%, #C9A35A 50%, #063D2E 100%);
  width: 100%;
}
.teacher-card-content {
  padding: 24px 22px;
  display: flex;
  flex-direction: column;
  flex: 1;
}
.teacher-header {
  display: flex;
  gap: 16px;
  align-items: flex-start;
  margin-bottom: 16px;
}
.teacher-avatar-wrapper {
  position: relative;
  flex-shrink: 0;
}
.teacher-avatar-medallion {
  width: 72px;
  height: 72px;
  border-radius: 50%;
  background: linear-gradient(135deg, #021C15 0%, #063D2E 50%, #0B5742 100%);
  border: 2.5px solid var(--gold);
  color: #FFFFFF;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  box-shadow: 0 6px 16px rgba(6, 61, 46, 0.25);
  position: relative;
}
.teacher-avatar-initials {
  font-family: var(--font-serif);
  font-size: 1.45rem;
  font-weight: 700;
  color: var(--gold);
  line-height: 1;
  letter-spacing: 0.5px;
}
.teacher-avatar-symbol {
  font-size: 0.7rem;
  color: #C9A35A;
  opacity: 0.85;
  margin-top: 2px;
}
.teacher-badge-verified {
  position: absolute;
  bottom: -2px;
  right: -2px;
  width: 22px;
  height: 22px;
  background: var(--gold);
  color: var(--primary-dark);
  border-radius: 50%;
  display: grid;
  place-items: center;
  font-size: 11px;
  font-weight: 900;
  border: 2px solid #FFFFFF;
  box-shadow: 0 2px 6px rgba(0,0,0,0.2);
}
.teacher-header-info {
  flex: 1;
  min-width: 0;
}
.teacher-tag-row {
  display: flex;
  align-items: center;
  gap: 6px;
  margin-bottom: 6px;
  flex-wrap: wrap;
}
.teacher-specialty-pill {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  padding: 3px 9px;
  border-radius: 9999px;
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.4px;
  text-transform: uppercase;
  background: rgba(201, 163, 90, 0.12);
  color: #8C6A23;
  border: 1px solid rgba(201, 163, 90, 0.35);
}
.teacher-specialty-pill.sisters {
  background: #FDF2F8;
  color: #9D174D;
  border-color: #FBCFE8;
}
.teacher-card h3 {
  font-family: var(--font-serif);
  font-size: 1.25rem;
  font-weight: 700;
  color: var(--primary-dark);
  line-height: 1.25;
  margin-bottom: 4px;
}
.teacher-role-title {
  font-size: 0.82rem;
  font-weight: 600;
  color: var(--primary);
  display: block;
  letter-spacing: 0.2px;
}

/* Metadata Stats Panel */
.teacher-stats-box {
  background: #FAF9F5;
  border: 1px solid #ECE7DE;
  border-radius: 12px;
  padding: 10px 14px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 8px 12px;
  margin-bottom: 14px;
}
.teacher-stat-item {
  display: flex;
  flex-direction: column;
  overflow: hidden;
}
.teacher-stat-label {
  font-size: 0.66rem;
  text-transform: uppercase;
  letter-spacing: 0.5px;
  color: var(--muted);
  font-weight: 600;
  display: flex;
  align-items: center;
  gap: 4px;
}
.teacher-stat-val {
  font-size: 0.78rem;
  font-weight: 700;
  color: var(--primary-dark);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* Bio Box */
.teacher-bio-box {
  position: relative;
  border-left: 3px solid var(--gold);
  padding: 4px 0 4px 12px;
  margin-bottom: 14px;
  flex: 1;
}
.teacher-bio-text {
  font-size: 0.84rem;
  color: #4A5568;
  line-height: 1.55;
  margin: 0;
}

/* Courses Assigned */
.teacher-courses-section {
  margin-bottom: 18px;
}
.teacher-courses-heading {
  font-size: 0.7rem;
  font-weight: 800;
  letter-spacing: 0.6px;
  text-transform: uppercase;
  color: var(--primary);
  margin-bottom: 6px;
  display: flex;
  align-items: center;
  gap: 5px;
}
.teacher-courses-pills {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
}
.teacher-course-pill {
  background: #F0FDF4;
  color: #166534;
  border: 1px solid #BBF7D0;
  font-size: 0.72rem;
  font-weight: 600;
  padding: 4px 10px;
  border-radius: 6px;
  transition: all 0.2s ease;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 3px;
}
.teacher-course-pill:hover {
  background: var(--primary);
  color: #FFFFFF;
  border-color: var(--primary);
}

/* Card Action Footer */
.teacher-card-footer {
  margin-top: auto;
  padding-top: 14px;
  border-top: 1px solid #ECE7DE;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
}
.teacher-card-footer .btn-enquire {
  flex: 1;
  background: var(--primary);
  color: #FFFFFF;
  border: 1.5px solid var(--primary);
  padding: 9px 14px;
  border-radius: 8px;
  font-size: 0.82rem;
  font-weight: 700;
  text-align: center;
  cursor: pointer;
  transition: all 0.2s ease;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
}
.teacher-card-footer .btn-enquire:hover {
  background: var(--primary-light);
  border-color: var(--primary-light);
  transform: translateY(-1px);
  box-shadow: 0 4px 12px rgba(6, 61, 46, 0.25);
}
.teacher-card-footer .btn-detail-link {
  font-size: 0.78rem;
  font-weight: 700;
  color: var(--gold-dark);
  text-decoration: none;
  padding: 9px 12px;
  border-radius: 8px;
  background: rgba(201, 163, 90, 0.1);
  border: 1px solid rgba(201, 163, 90, 0.3);
  cursor: pointer;
  white-space: nowrap;
  transition: all 0.2s ease;
}
.teacher-card-footer .btn-detail-link:hover {
  background: var(--gold);
  color: #FFFFFF;
}

/* ----------------- The 3 Pillars / Ethos Section ----------------- */
.pillars-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}
.pillar-card {
  background: #FFFFFF;
  border: 1px solid var(--border);
  border-top: 3px solid var(--gold);
  border-radius: var(--radius-lg);
  padding: 28px 24px;
  text-align: center;
  box-shadow: var(--shadow-sm);
  transition: all 0.25s ease;
  position: relative;
}
.pillar-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-md);
  border-color: var(--gold);
}
.pillar-arabic {
  font-family: var(--font-arabic);
  font-size: 2.8rem;
  color: var(--primary);
  line-height: 1;
  margin-bottom: 10px;
}
.pillar-card h3 {
  font-family: var(--font-serif);
  font-size: 1.5rem;
  color: var(--primary-dark);
  margin-bottom: 4px;
}
.pillar-subtitle {
  font-size: 0.8rem;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--gold-dark);
  font-weight: 800;
  margin-bottom: 14px;
}
.pillar-card p {
  font-size: 0.88rem;
  color: var(--muted);
  line-height: 1.6;
}

/* ----------------- How It Works (Steps) ----------------- */
.steps-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
}
.step-card {
  background: #FFFFFF;
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 32px 24px;
  box-shadow: var(--shadow-sm);
  position: relative;
}
.step-number {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  background: var(--primary-surface);
  color: var(--primary);
  font-weight: 800;
  font-size: 1.1rem;
  display: grid;
  place-items: center;
  margin-bottom: 20px;
  border: 1px solid rgba(6, 61, 46, 0.15);
}
.step-card h3 {
  font-family: var(--font-serif);
  font-size: 1.35rem;
  color: var(--primary-dark);
  margin-bottom: 8px;
}
.step-card p {
  font-size: 0.88rem;
  color: var(--muted);
  line-height: 1.6;
}

/* ----------------- FAQ Accordion ----------------- */
.faq-wrap {
  max-width: 820px;
  margin: 0 auto;
}
.faq-item {
  border-bottom: 1px solid var(--border);
  background: #FFFFFF;
  border-radius: var(--radius-md);
  margin-bottom: 12px;
  border: 1px solid var(--border);
  overflow: hidden;
}
.faq-q {
  width: 100%;
  padding: 20px 24px;
  text-align: left;
  font-weight: 700;
  font-size: 1.05rem;
  color: var(--primary-dark);
  display: flex;
  justify-content: space-between;
  align-items: center;
}
.faq-q span {
  font-size: 1.4rem;
  color: var(--gold-dark);
}
.faq-a {
  display: none;
  padding: 0 24px 22px;
  color: var(--muted);
  font-size: 0.92rem;
  line-height: 1.65;
}
.faq-item.open .faq-a { display: block; }
.faq-item.open { border-color: var(--gold); }
#homeFaq .faq-item.is-faq-reveal {
  opacity: 0;
  transform: translateY(-28px);
  transition: opacity 0.55s ease, transform 0.55s cubic-bezier(0.2, 0.7, 0.2, 1);
}
#homeFaq .faq-item.is-faq-reveal.is-faq-visible {
  opacity: 1;
  transform: translateY(0);
}
#homeFaq .faq-item:nth-child(2).is-faq-reveal { transition-delay: 0.06s; }
#homeFaq .faq-item:nth-child(3).is-faq-reveal { transition-delay: 0.12s; }
#homeFaq .faq-item:nth-child(4).is-faq-reveal { transition-delay: 0.18s; }
@media (prefers-reduced-motion: reduce) {
  #homeFaq .faq-item.is-faq-reveal {
    opacity: 1;
    transform: none;
    transition: none;
  }
}

/* ----------------- Forms & Boxes ----------------- */
.split-layout {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 48px;
  align-items: start;
}
.contact-grid {
  display: grid;
  grid-template-columns: 0.8fr 1.2fr;
  gap: 40px;
}
#enquiry-section .contact-grid > div.is-enquiry-reveal {
  opacity: 0;
  transition: opacity 0.65s ease, transform 0.65s cubic-bezier(0.2, 0.7, 0.2, 1);
}
#enquiry-section .contact-grid > div:first-child.is-enquiry-reveal {
  transform: translateX(-36px);
}
#enquiry-section .contact-grid > div:last-child.is-enquiry-reveal {
  transform: translateX(36px);
  transition-delay: 0.1s;
}
#enquiry-section .contact-grid > div.is-enquiry-reveal.is-enquiry-visible {
  opacity: 1;
  transform: translateX(0);
}
@media (prefers-reduced-motion: reduce) {
  #enquiry-section .contact-grid > div.is-enquiry-reveal {
    opacity: 1;
    transform: none;
    transition: none;
  }
}
.form-box {
  background: #FFFFFF;
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 36px 30px;
  box-shadow: var(--shadow-md);
}
.form-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
}
.form-field {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 14px;
}
.form-field.full {
  grid-column: 1 / -1;
}
.form-field label {
  font-size: 0.8rem;
  font-weight: 700;
  color: var(--primary-dark);
  text-transform: uppercase;
  letter-spacing: 0.04em;
}
.form-field input, .form-field select, .form-field textarea {
  width: 100%;
  border: 1.5px solid var(--border);
  border-radius: var(--radius-sm);
  padding: 12px 14px;
  background: #FFFFFF;
  color: var(--ink);
  font-size: 0.92rem;
  outline: none;
  transition: all 0.2s ease;
}
.form-field input:focus, .form-field select:focus, .form-field textarea:focus {
  border-color: var(--primary);
  box-shadow: 0 0 0 3px rgba(6, 61, 46, 0.1);
}

.info-card {
  background: linear-gradient(145deg, var(--primary) 0%, var(--primary-dark) 100%);
  color: #FFFFFF;
  border-radius: var(--radius-lg);
  padding: 34px 28px;
  box-shadow: var(--shadow-md);
  border: 1px solid rgba(201, 163, 90, 0.3);
}
#about .split-layout > .info-card.is-commitment-reveal {
  opacity: 0;
  transform: translateX(36px);
  transition: opacity 0.65s ease, transform 0.65s cubic-bezier(0.2, 0.7, 0.2, 1);
}
#about .split-layout > .info-card.is-commitment-reveal.is-commitment-visible {
  opacity: 1;
  transform: translateX(0);
}
@media (prefers-reduced-motion: reduce) {
  #about .split-layout > .info-card.is-commitment-reveal {
    opacity: 1;
    transform: none;
    transition: none;
  }
}
.info-card h3 {
  font-family: var(--font-serif);
  font-size: 1.6rem;
  color: #FFFFFF;
  margin-bottom: 12px;
}
.info-card p {
  color: #D3E6DC;
  font-size: 0.9rem;
  line-height: 1.6;
  margin-bottom: 22px;
}
.info-list-item {
  display: flex;
  gap: 12px;
  align-items: flex-start;
  padding: 12px 0;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  font-size: 0.86rem;
}
.info-list-item:last-child { border-bottom: none; }
.info-list-item i,
.info-list-icon {
  color: var(--gold);
  font-size: 1.1rem;
  margin-top: 2px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

/* ----------------- Course Detail Modal / Page ----------------- */
.course-detail-container {
  max-width: 980px;
  margin: 0 auto;
  background: #FFFFFF;
  border: 1px solid var(--border);
  border-radius: var(--radius-lg);
  padding: 36px 32px;
  box-shadow: var(--shadow-lg);
}
.detail-banner-wrap {
  position: relative;
  border-radius: var(--radius-md);
  overflow: hidden;
  margin-bottom: 24px;
  box-shadow: var(--shadow-md);
  border: 1px solid var(--border);
}
.detail-banner-wrap img {
  width: 100%;
  aspect-ratio: 16 / 9;
  object-fit: cover;
}

/* ----------------- Footer ----------------- */
.footer {
  background: var(--primary-dark);
  color: #CBDCD4;
  padding: 60px 0 24px;
  border-top: 3px solid var(--gold);
}
.footer-grid {
  display: grid;
  grid-template-columns: 1.4fr 1fr 1fr 1fr;
  gap: 36px;
  margin-bottom: 40px;
}
.footer-col h4 {
  color: #FFFFFF;
  font-size: 0.88rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  margin-bottom: 18px;
  border-left: 3px solid var(--gold);
  padding-left: 8px;
}
.footer-col a {
  display: block;
  font-size: 0.84rem;
  color: #A9C2B7;
  margin-bottom: 10px;
}
.footer-col a:hover {
  color: var(--gold);
  transform: translateX(3px);
}
.footer-bottom {
  border-top: 1px solid rgba(255, 255, 255, 0.12);
  padding-top: 22px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 12px;
  font-size: 0.78rem;
  color: #8CA99D;
}

/* ----------------- Toast Notification ----------------- */
.toast-msg {
  position: fixed;
  bottom: 24px;
  left: 50%;
  transform: translate(-50%, 40px);
  opacity: 0;
  pointer-events: none;
  background: #064E3B;
  color: #FFFFFF;
  border: 2px solid var(--gold-light);
  padding: 14px 22px;
  border-radius: var(--radius-pill);
  box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
  font-size: 0.9rem;
  font-weight: 600;
  z-index: 99999;
  transition: all 0.28s ease;
}
.toast-msg.show {
  transform: translate(-50%, 0);
  opacity: 1;
}

/* ----------------- Responsive Breakpoints ----------------- */
@media (max-width: 992px) {
  .hero-grid { grid-template-columns: 1fr; text-align: center; }
  .hero p { margin-inline: auto; }
  .hero-actions { justify-content: center; }
  .hero-trust { justify-content: center; }
  .cards, .teachers-grid, .pillars-grid { grid-template-columns: repeat(2, 1fr); }
  .pathway-grid { grid-template-columns: repeat(2, 1fr); }
  .footer-grid { grid-template-columns: 1fr 1fr; }
  .split-layout, .contact-grid { grid-template-columns: 1fr; }
  .slider-track > * { flex-basis: calc((100% - 24px) / 2); }
  #homeCourses.slider-track > * { flex-basis: calc((100% - 24px) / 2); }
}

@media (max-width: 1240px) and (min-width: 1121px) {
  .navlink-item {
    font-size: 0.8rem !important;
    padding: 6px 10px !important;
  }
  .nav-btn {
    font-size: 0.8rem !important;
    padding: 6px 14px !important;
    height: 36px !important;
  }
  .nav-menu {
    gap: 3px !important;
  }
}

@media (max-width: 1120px) {
  .nav-menu {
    display: none !important;
  }
  .nav-actions .nav-btn,
  .nav-actions .taqwa-coin-badge {
    display: none !important;
  }
  .nav-toggle-btn {
    display: flex !important;
  }
}

@media (max-width: 768px) {
  .cards, .teachers-grid, .steps-grid, .pillars-grid, .pathway-grid { grid-template-columns: 1fr; }
  .stats-grid { grid-template-columns: 1fr 1fr; }
  .stat-box:nth-child(2) { border-right: none; }
  .stat-box { border-bottom: 1px solid var(--border); }
  .form-grid { grid-template-columns: 1fr; }
  .footer-grid { grid-template-columns: 1fr; }
  .slider-track > * { flex-basis: 90%; }
  #homeCourses.slider-track > * { flex-basis: 88%; }
  .slider-container { padding: 0; }
  .slider-btn { display: none; }
}

@media (max-width: 480px) {
  .navin {
    height: 70px !important;
  }
  .brandmark {
    width: 48px !important;
    height: 48px !important;
  }
  .brand-name {
    font-size: 1.06rem !important;
  }
  .brand-subname {
    font-size: 0.65rem !important;
    letter-spacing: 0.055em !important;
  }
}

@media (max-width: 540px) {
  .hero-actions {
    flex-direction: column;
    width: 100%;
  }
  .hero-actions .btn {
    width: 100%;
    justify-content: center;
  }
}

@media (max-width: 768px) {
  body.has-mobile-bottom-nav {
    padding-bottom: calc(72px + env(safe-area-inset-bottom, 0px)) !important;
  }
}
</style>
</head>
<body class="{{ Auth::check() ? 'has-mobile-bottom-nav' : '' }}">

<!-- ==========================================
     PRIMARY 3-ZONE NAVIGATION HEADER
     ========================================== -->
<header class="nav-header">
  <div class="wrap navin">
    <!-- ZONE 1: BRAND IDENTITY -->
    <a class="brand" href="#home" data-page="home" title="AL-TAQWA Institute of Islamic Studies">
      <div class="brandmark">
        <img src="{{ asset('assets/images/altaqwa-logo-transparent.png') }}" onerror="this.src='{{ asset('assets/images/altaqwa-logo.png') }}'" alt="AL-TAQWA Emblem">
      </div>
      <div class="brand-titles">
        <strong class="brand-name">AL-TAQWA</strong>
        <span class="brand-subname">Institute of Islamic Studies</span>
      </div>
    </a>

    <!-- ZONE 2: PRIMARY NAVIGATION LINKS -->
    <nav class="nav-menu" id="navMenu" aria-label="Main Navigation">
      <a href="#home" class="navlink-item active" data-page="home">Home</a>
      <a href="{{ route('storefront.courses') }}" class="navlink-item">Courses</a>
      <a href="{{ route('storefront.departments') }}" class="navlink-item">Departments</a>
      <a href="{{ route('storefront.zikr_durood') }}" class="navlink-item">Zikr &amp; Durood</a>
      <a href="{{ route('storefront.verify_certificate') }}" class="navlink-item">Verify Sanad&nbsp;↗</a>
      <a href="#teachers" class="navlink-item" data-page="teachers">Scholars</a>
      <a href="#about" class="navlink-item" data-page="about">About &amp; Admissions</a>
    </nav>

    <!-- ZONE 3: ACTIONS & UTILITIES -->
    <div class="nav-actions">
      @auth
        <a class="btn btn-gold nav-btn" href="{{ route('dashboard') }}">
          {{ \App\Helpers\Qs::userIsStudent() ? 'Student Hub' : 'Academic Dashboard' }}&nbsp;↗
        </a>
      @else
        <a class="btn btn-outline-gold nav-btn" href="{{ route('login') }}">Login</a>
        <a class="btn btn-gold nav-btn" href="{{ route('register') }}">Sign Up</a>
      @endauth

      <!-- Mobile Hamburger Toggle Button -->
      <button class="nav-toggle-btn" id="navToggleBtn" aria-label="Toggle Navigation Menu" aria-expanded="false">
        <span class="toggle-bar"></span>
        <span class="toggle-bar"></span>
        <span class="toggle-bar"></span>
      </button>
    </div>
  </div>

  <!-- RESPONSIVE MOBILE DRAWER (Below 1024px) -->
  <div class="nav-mobile-drawer" id="navMobileDrawer">
    <div class="mobile-drawer-inner">
      <div class="mobile-nav-links">
        <a href="#home" class="mobile-navlink active" data-page="home">
          <span class="nav-bullet">✦</span> Home
        </a>
        <a href="{{ route('storefront.courses') }}" class="mobile-navlink">
          <span class="nav-bullet">✦</span> Courses &amp; Programs
        </a>
        <a href="{{ route('storefront.departments') }}" class="mobile-navlink">
          <span class="nav-bullet">✦</span> Academic Departments
        </a>
        <a href="{{ route('storefront.zikr_durood') }}" class="mobile-navlink">
          <span class="nav-bullet">✦</span> Zikr &amp; Durood Sanctuary
        </a>
        <a href="{{ route('storefront.verify_certificate') }}" class="mobile-navlink">
          <span class="nav-bullet">✦</span> Verify Sanad Certificate&nbsp;↗
        </a>
        <a href="#teachers" class="mobile-navlink" data-page="teachers">
          <span class="nav-bullet">✦</span> Meet Our Scholars
        </a>
        <a href="#about" class="mobile-navlink" data-page="about">
          <span class="nav-bullet">✦</span> About &amp; Admissions
        </a>
      </div>
      <div class="mobile-drawer-footer">
        @auth
          <a class="btn btn-gold" href="{{ route('dashboard') }}" style="width: 100%; justify-content: center;">
            {{ \App\Helpers\Qs::userIsStudent() ? 'Student Hub' : 'Academic Dashboard' }}&nbsp;↗
          </a>
        @else
          <div class="mobile-btn-grid">
            <a class="btn btn-outline-gold" href="{{ route('login') }}" style="flex: 1; justify-content: center; text-align: center;">Login</a>
            <a class="btn btn-gold" href="{{ route('register') }}" style="flex: 1; justify-content: center; text-align: center;">Sign Up</a>
          </div>
        @endauth
      </div>
    </div>
  </div>
</header>

@include('partials.announcement_slider')
@include('partials.prayer_widget')

<main>
  <!-- ==========================================
       PAGEVIEW 1: HOME
       ========================================== -->
  <div id="home" class="pageview active">
    <!-- Hero Section -->
    <section class="hero">
      <div class="wrap hero-grid">
        <div>
          <div class="bismillah-watermark">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</div>
          <div class="hero-tag">TALEEM • TARBIYAH • TAZKIYAH</div>
          <h1>Cultivate Sacred Knowledge.<br><em>Rooted in Sunnah, Designed for Life.</em></h1>
          <p>Connect your heart with the Noble Qur’an, Islamic jurisprudence, classical Arabic, and Prophetic character through structured live online programs under qualified scholars.</p>
          <div class="hero-actions">
            <a class="btn btn-gold" href="{{ route('storefront.courses') }}">Explore All 12 Courses ↗</a>
            <a class="btn btn-outline-gold" href="#admissions" data-page="admissions">Apply for Admission ↗</a>
          </div>
          <div class="hero-trust">
            <span>Live Interactive Sessions</span>
            <span>Brothers & Sisters Batches</span>
            <span>Worldwide Online Access</span>
            <span>Verified Sanad & Certificates</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Metrics Ribbon -->
    <section class="stats-banner">
      <div class="wrap stats-grid">
        <div class="stat-box">
          <strong>12</strong>
          <span>Certified Courses</span>
        </div>
        <div class="stat-box">
          <strong>4</strong>
          <span>Academic Disciplines</span>
        </div>
        <div class="stat-box">
          <strong>Live Online</strong>
          <span>Interactive Classrooms</span>
        </div>
        <div class="stat-box">
          <strong>All Learners</strong>
          <span>Brothers & Sisters</span>
        </div>
      </div>
    </section>

    <!-- Core Academic Pathways -->
    <section class="section" style="background: #FFFFFF;">
      <div class="wrap">
        <div class="section-head">
          <div class="eyebrow">Academic Curriculum</div>
          <h2>Structured Learning Pathways</h2>
          <p>Discover our 4 core academic departments designed to provide balanced, traditional Islamic education.</p>
        </div>

        <div class="pathway-grid">
          <div class="pathway-card" data-cat-url="{{ route('storefront.courses', ['category' => 'QT']) }}">
            <div class="pathway-icon" aria-hidden="true">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#044E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
            </div>
            <h3>Qur'an & Tajweed</h3>
            <p>Master verse-by-verse Tafseer, precise pronunciation rules (Makharij & Sifaat), and intensive 4-year Hifz memorization.</p>
            <div class="pathway-meta">3 Certified Programs →</div>
          </div>

          <div class="pathway-card" data-cat-url="{{ route('storefront.courses', ['category' => 'IS']) }}">
            <div class="pathway-icon" aria-hidden="true">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#044E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2c2.5 2.4 5 4.9 5 8v2H7v-2c0-3.1 2.5-5.6 5-8z"/><path d="M4 12h16v9H4z"/><path d="M9 21v-4a3 3 0 0 1 6 0v4"/><line x1="12" y1="2" x2="12" y2="1"/></svg>
            </div>
            <h3>Islamic Studies</h3>
            <p>From the sublime Seerah of Prophet Muhammad ﷺ to Tawheed, Fiqh of Salah, and the comprehensive 4-Year Alima Course.</p>
            <div class="pathway-meta">4 Certified Programs →</div>
          </div>

          <div class="pathway-card" data-cat-url="{{ route('storefront.courses', ['category' => 'AU']) }}">
            <div class="pathway-icon" aria-hidden="true">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#044E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="13" y2="17"/></svg>
            </div>
            <h3>Arabic & Urdu</h3>
            <p>Direct Quranic Arabic grammar (Nahw & Sarf), conversational Arabic, Noorani Qaida phonetics, and Urdu reading & writing.</p>
            <div class="pathway-meta">3 Certified Programs →</div>
          </div>

          <div class="pathway-card" data-cat-url="{{ route('storefront.courses', ['category' => 'WS']) }}">
            <div class="pathway-icon" aria-hidden="true">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#044E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/><line x1="8" y1="23" x2="16" y2="23"/></svg>
            </div>
            <h3>Workshops & Short Courses</h3>
            <p>Practical intensive workshops including word-by-word Namaz translation for Khushoo and Islamic Public Speaking & Content Creation.</p>
            <div class="pathway-meta">2 Certified Programs →</div>
          </div>
        </div>

        <div class="text-center" style="margin-top: 28px;">
          <a class="btn btn-outline-green" href="{{ route('storefront.departments') }}">
            Explore All 7 Academic Departments &amp; 57 Syllabus Tracks &rarr;
          </a>
        </div>
      </div>
    </section>

    <!-- Featured Courses Slider -->
    <section class="section" id="featuredSection" style="background: var(--cream);">
      <div class="wrap">
        <div class="section-head">
          <div class="eyebrow">Official Programs</div>
          <h2>Featured Academic Courses</h2>
          <p>Every course features the official AL-TAQWA Institute of Islamic Studies syllabus, dedicated scholars, live classes, and digital certification.</p>
        </div>

        <div class="slider-container" data-slider>
          <button class="slider-btn prev" aria-label="Previous Courses">‹</button>
          <div class="slider-track" id="homeCourses">
            @foreach($featuredCourses as $course)
              @include('partials.course_card', ['course' => $course, 'userEnrolledCourseIds' => $userEnrolledCourseIds ?? []])
            @endforeach
          </div>
          <button class="slider-btn next" aria-label="Next Courses">›</button>
          <div class="slider-dots"></div>
        </div>

        <div style="text-align: center; margin-top: 36px;">
          <a class="btn btn-green" href="{{ route('storefront.courses') }}">Browse All 12 Courses & Schedules ↗</a>
        </div>
      </div>
    </section>

    <!-- The 3 Pillars Section -->
    <section class="section" style="background: #FFFFFF;">
      <div class="wrap">
        <div class="section-head">
          <div class="eyebrow">Our Guiding Ethos</div>
          <h2>The Three Pillars of <span style="white-space: nowrap; display: inline-block;">AL-TAQWA</span></h2>
          <p>Sacred Islamic knowledge is not merely academic data — it transforms intellect, character, and spirit.</p>
        </div>

        <div class="pillars-grid">
          <div class="pillar-card">
            <h3>Taleem</h3>
            <div class="pillar-subtitle">Sacred Knowledge</div>
            <p>Systematic, authentic Islamic scholarship grounded in the Holy Qur’an and authentic Sunnah according to the understanding of Ahlus Sunnah Wal Jama’ah.</p>
          </div>

          <div class="pillar-card">
            <h3>Tarbiyah</h3>
            <div class="pillar-subtitle">Moral Cultivation</div>
            <p>Nurturing sublime character, etiquette (Adab), and practical application of the Sunnah in everyday family, social, and professional life.</p>
          </div>

          <div class="pillar-card">
            <h3>Tazkiyah</h3>
            <div class="pillar-subtitle">Spiritual Purity</div>
            <p>Cleansing the heart from spiritual ailments, cultivating sincere devotion (Ikhlas), deep prayer Khushu, and living in constant remembrance of Allah.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Faculty Preview Section -->
    <section class="section" style="background: var(--primary-surface);">
      <div class="wrap">
        <div class="section-head">
          <div class="eyebrow">✦ Traditional Sanad & Authentic Pedagogy</div>
          <h2>Meet Our Scholars & Ustadhs</h2>
          <p>Learn directly from formally certified Qaris, Huffaz, Mufassireen, and Alimaat who combine traditional Islamic mastery with patient, student-centered online instruction.</p>
        </div>

        <div class="slider-container" data-slider>
          <button class="slider-btn prev" aria-label="Previous Teachers">‹</button>
          <div class="slider-track" id="homeTeachers"></div>
          <button class="slider-btn next" aria-label="Next Teachers">›</button>
          <div class="slider-dots"></div>
        </div>

        <div style="text-align: center; margin-top: 36px;">
          <a class="btn btn-green" href="#teachers" data-page="teachers">View All Faculty Profiles ↗</a>
        </div>
      </div>
    </section>

    <!-- Enrollment Steps -->
    <section class="section" style="background: #FFFFFF;">
      <div class="wrap">
        <div class="section-head">
          <div class="eyebrow">Simple & Clear</div>
          <h2>Your 3-Step Enrollment Path</h2>
          <p>Joining AL-TAQWA Institute of Islamic Studies is straightforward and supported by our admissions advisors at every step.</p>
        </div>

        <div class="steps-grid">
          <div class="step-card">
            <div class="step-number">01</div>
            <h3>Select Your Course</h3>
            <p>Browse our 12 certified courses. Review syllabus details, schedules, and batch options to find your ideal fit.</p>
          </div>

          <div class="step-card">
            <div class="step-number">02</div>
            <h3>Submit Enquiry</h3>
            <p>Send your admission request with your preferred timing. Our academic team will confirm your placement and ustadh.</p>
          </div>

          <div class="step-card">
            <div class="step-number">03</div>
            <h3>Begin Your Classes</h3>
            <p>Receive your official student credentials and live classroom link to start your journey of sacred knowledge.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Frequently Asked Questions -->
    <section class="section" style="background: var(--cream);">
      <div class="wrap">
        <div class="section-head">
          <div class="eyebrow">Clear Answers</div>
          <h2>Frequently Asked Questions</h2>
          <p>Everything you need to know about class timings, global accessibility, and student certification.</p>
        </div>

        <div class="faq-wrap" id="homeFaq"></div>
      </div>
    </section>

    <!-- Call to Action Banner -->
    <section style="background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary) 100%); color: #FFFFFF; padding: 60px 0; border-top: 3px solid var(--gold);">
      <div class="wrap" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 24px;">
        <div>
          <h2 style="font-family: var(--font-serif); font-size: 2.2rem; color: #FFFFFF; margin-bottom: 8px;">Begin Your Sacred Knowledge Journey</h2>
          <p style="color: #D3E6DC; font-size: 1.05rem; margin: 0;">Speak with our admissions team to find the best course batch for your schedule.</p>
        </div>
        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <a class="btn btn-gold" href="#admissions" data-page="admissions">Apply for Admission ↗</a>
          <a class="btn btn-outline-gold" href="#contact" data-page="contact">Speak to an Advisor ↗</a>
        </div>
      </div>
    </section>
  </div>

  <!-- ==========================================
       PAGEVIEW 2: COURSE DETAIL VIEW
       ========================================== -->
  <div id="courseDetail" class="pageview">
    <section class="subhero">
      <div class="wrap">
        <span class="subhero-eyebrow" id="detailCatBadge">Course Overview</span>
        <h1 id="detailTitle">Course Title</h1>
        <p id="detailDesc"></p>
      </div>
    </section>

    <section class="page-content">
      <div class="wrap">
        <div class="course-detail-container">
          <div id="detailLong"></div>
          <div style="display: flex; gap: 14px; flex-wrap: wrap; margin-top: 28px; padding-top: 22px; border-top: 1px solid var(--border);">
            <button class="btn btn-green" id="detailEnquire">Apply / Enquire for this Course ↗</button>
            <a class="btn btn-outline-green" href="{{ route('storefront.courses') }}">Back to All Courses</a>
          </div>
        </div>
      </div>
    </section>
  </div>

  <!-- ==========================================
       PAGEVIEW 4: FACULTY / TEACHERS (UNIFIED DIRECTORY)
       ========================================== -->
  <div id="teachers" class="pageview">
    <section class="subhero">
      <div class="wrap">
        <span class="subhero-eyebrow">✦ Academic Faculty & Scholars</span>
        <h1>Meet Our Scholars & Ustadhs</h1>
        <p>Every instructor at AL-TAQWA Institute of Islamic Studies is formally qualified with authenticated Sanad, Ijazah, or specialized Islamic scholarship degrees. Experience direct mentorship, interactive live halqas, and authentic Islamic education under qualified scholars.</p>
      </div>
    </section>

    <section class="page-content">
      <div class="wrap">
        <div class="teachers-grid" id="tGrid"></div>
        <p style="margin-top: 36px; font-size: 0.86rem; color: var(--muted); text-align: center;">
          Teacher availability and individual batch assignments are finalized during the admissions placement process.
        </p>
      </div>
    </section>
  </div>

  <!-- Faculty Full Profile Modal -->
  <div id="facultyProfileModal" style="display: none; position: fixed; inset: 0; background: rgba(2, 28, 21, 0.78); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); z-index: 999999; align-items: center; justify-content: center; padding: 18px; box-sizing: border-box;">
    <div style="background: #FFFFFF; width: 100%; max-width: 660px; max-height: 90vh; overflow-y: auto; border-radius: 18px; border: 1.5px solid rgba(212, 175, 55, 0.55); box-shadow: 0 25px 60px rgba(0,0,0,0.4); position: relative; animation: modalPop 0.22s ease-out;">
      <!-- Modal Header -->
      <div style="background: linear-gradient(135deg, #063D2E 0%, #0F5A44 100%); padding: 22px 24px; color: #FFFFFF; border-bottom: 2.5px solid #D4AF37; display: flex; align-items: center; justify-content: space-between; border-radius: 16px 16px 0 0;">
        <div style="display: flex; align-items: center; gap: 16px;">
          <div style="width: 66px; height: 66px; border-radius: 50%; overflow: hidden; border: 2.5px solid #D4AF37; background: #021C15; flex-shrink: 0; box-shadow: 0 4px 12px rgba(0,0,0,0.35);">
            <img id="fModalPhoto" src="" alt="" style="width: 100%; height: 100%; object-fit: cover;">
          </div>
          <div>
            <span id="fModalDesignation" style="display: inline-block; background: #D4AF37; color: #063D2E; font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; padding: 2.5px 9px; border-radius: 4px; margin-bottom: 4px;"></span>
            <h3 id="fModalName" style="margin: 0; font-family: var(--font-serif); font-size: 1.35rem; color: #FFFFFF; font-weight: 700; line-height: 1.25;"></h3>
            <span id="fModalDept" style="font-size: 0.82rem; color: #E5E7EB; opacity: 0.95; display: block; margin-top: 3px;"></span>
          </div>
        </div>
        <button type="button" onclick="closeFacultyModal()" aria-label="Close" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.25); color: #FFFFFF; width: 34px; height: 34px; border-radius: 50%; display: grid; place-items: center; font-size: 22px; cursor: pointer; transition: all 0.2s; line-height: 1;">&times;</button>
      </div>

      <!-- Modal Content -->
      <div style="padding: 24px;">
        <!-- Credentials / Specs Row -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 10px; margin-bottom: 20px; background: #FAF9F5; border: 1px solid #ECE7DE; border-radius: 12px; padding: 12px 16px;">
          <div>
            <div style="font-size: 0.68rem; text-transform: uppercase; color: var(--muted); font-weight: 700; display:flex; align-items:center; gap:5px;">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#044E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
              Credentials
            </div>
            <div id="fModalCreds" style="font-size: 0.82rem; font-weight: 700; color: #063D2E; margin-top: 2px;"></div>
          </div>
          <div>
            <div style="font-size: 0.68rem; text-transform: uppercase; color: var(--muted); font-weight: 700; display:flex; align-items:center; gap:5px;">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#044E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 2h14M5 22h14M6 2v5l6 5 6-5V2M6 22v-5l6-5 6 5v5"/></svg>
              Experience
            </div>
            <div id="fModalExp" style="font-size: 0.82rem; font-weight: 700; color: #063D2E; margin-top: 2px;"></div>
          </div>
          <div>
            <div style="font-size: 0.68rem; text-transform: uppercase; color: var(--muted); font-weight: 700; display:flex; align-items:center; gap:5px;">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#044E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
              Languages
            </div>
            <div id="fModalLang" style="font-size: 0.82rem; font-weight: 700; color: #063D2E; margin-top: 2px;"></div>
          </div>
          <div>
            <div style="font-size: 0.68rem; text-transform: uppercase; color: var(--muted); font-weight: 700; display:flex; align-items:center; gap:5px;">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#044E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              Cohort
            </div>
            <div id="fModalCohort" style="font-size: 0.82rem; font-weight: 700; color: #063D2E; margin-top: 2px;"></div>
          </div>
        </div>

        <!-- Specialization Box -->
        <div style="margin-bottom: 18px; background: rgba(201, 163, 90, 0.1); border-left: 3.5px solid #D4AF37; padding: 10px 14px; border-radius: 8px;">
          <span style="font-size: 0.72rem; text-transform: uppercase; font-weight: 800; color: #8C6A23; letter-spacing: 0.5px; display: block; margin-bottom: 2px;">✦ Specialization</span>
          <div id="fModalSpec" style="font-size: 0.9rem; font-weight: 600; color: #063D2E;"></div>
        </div>

        <!-- Biography Section -->
        <div style="margin-bottom: 20px;">
          <h5 style="font-size: 0.85rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #063D2E; margin-bottom: 6px;">Biography &amp; Pedagogy</h5>
          <p id="fModalBio" style="font-size: 0.88rem; color: #4A5568; line-height: 1.6; margin: 0;"></p>
        </div>

        <!-- Additional Responsibilities List -->
        <div id="fModalRespWrapper" style="margin-bottom: 20px;">
          <h5 style="font-size: 0.85rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #063D2E; margin-bottom: 8px;">Academic Responsibilities</h5>
          <ul id="fModalRespList" style="margin: 0; padding-left: 20px; font-size: 0.86rem; color: #4A5568; line-height: 1.6;"></ul>
        </div>

        <!-- Assigned Programs -->
        <div style="margin-bottom: 24px;">
          <h5 style="font-size: 0.85rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #063D2E; margin-bottom: 8px;">Assigned Programs &amp; Batches</h5>
          <div id="fModalCourses" style="display: flex; flex-wrap: wrap; gap: 8px;"></div>
        </div>

        <!-- Footer Buttons -->
        <div style="display: flex; gap: 12px; border-top: 1px solid #ECE7DE; padding-top: 18px;">
          <a id="fModalWaBtn" href="" target="_blank" rel="noopener" style="flex: 2; background: #25D366; color: #FFFFFF; font-weight: 700; font-size: 0.9rem; text-decoration: none; padding: 12px 20px; border-radius: 10px; display: flex; align-items: center; justify-content: center; gap: 8px; box-shadow: 0 4px 12px rgba(37,211,102,0.3); transition: all 0.2s;">
            <i class="fab fa-whatsapp" style="font-size: 1.15rem;"></i> Enquire for Batch (+91 90769 99639)
          </a>
          <button type="button" onclick="closeFacultyModal()" style="flex: 1; background: #F3F4F6; color: #374151; font-weight: 600; font-size: 0.9rem; border: 1px solid #D1D5DB; padding: 12px 18px; border-radius: 10px; cursor: pointer;">
            Close
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- ==========================================
       PAGEVIEW 5: ABOUT US, ADMISSIONS & CONTACT (UNIFIED)
       ========================================== -->
  <div id="about" class="pageview">
    <div id="admissions" style="position: relative; top: -80px; visibility: hidden;"></div>
    <div id="contact" style="position: relative; top: -80px; visibility: hidden;"></div>

    <section class="subhero">
      <div class="wrap">
        <span class="subhero-eyebrow">Institutional Sanctuary & Admissions</span>
        <h1>About AL-TAQWA Institute of Islamic Studies & Global Admissions</h1>
        <p>An international online sanctuary for traditional Islamic scholarship, dedicated sisters' education, and global student admissions.</p>
      </div>
    </section>

    <!-- SECTION A: Institutional Profile & Commitments -->
    <section class="page-content" style="padding-bottom: 24px;">
      <div class="wrap split-layout">
        <div>
          <div class="subhero-eyebrow" style="color: var(--primary);">Our Purpose & Vision</div>
          <h2 style="font-family: var(--font-serif); font-size: 2.2rem; color: var(--primary-dark); margin-bottom: 16px;">
            Making Sacred Knowledge Accessible, Meaningful & Consistent.
          </h2>
          <p style="color: var(--muted); line-height: 1.7; margin-bottom: 16px;">
            Modern life often prevents sincere seekers from traveling to residential seminaries or attending in-person madrasas. AL-TAQWA Institute of Islamic Studies was founded to bridge this gap, bringing authentic Islamic scholarship directly into homes across India, the UK, the United States, the Gulf, and worldwide.
          </p>
          <p style="color: var(--muted); line-height: 1.7; margin-bottom: 24px;">
            We maintain the authentic rigor of traditional Islamic education (Dars-e-Nizami, Sanad-based Tajweed, and Hadith transmission) while using modern online classrooms, live interactive video sessions, and individual student progress tracking.
          </p>

          <div style="background: var(--cream-alt); border-left: 4px solid var(--gold); padding: 18px 22px; border-radius: 0 var(--radius-sm) var(--radius-sm) 0; margin-bottom: 24px;">
            <strong style="color: var(--primary-dark); display: block; font-size: 1.1rem; margin-bottom: 4px;">Our Core Motto</strong>
            <span style="color: var(--gold-dark); font-weight: 700; font-size: 1.05rem;">Taleem • Tarbiyah • Tazkiyah</span>
            <p style="font-size: 0.86rem; color: var(--muted); margin-top: 6px;">Knowledge without character is empty; learning without spiritual purification cannot guide the soul.</p>
          </div>
        </div>

        <div class="info-card">
          <h3>Our Commitments to Every Student</h3>
          <p>We are dedicated to providing a transparent, nurturing, and spiritually uplifting educational sanctuary.</p>

          <div class="info-list-item">
            <i>✓</i>
            <div>
              <strong style="color:#FFFFFF; display:block; margin-bottom:2px;">Authentic Ahlus Sunnah Curriculum</strong>
              <span style="color:#D3E6DC; font-size:0.84rem;">Rooted in recognized classical texts, authenticated Tafseer, and verified Hadith collections.</span>
            </div>
          </div>

          <div class="info-list-item">
            <i>✓</i>
            <div>
              <strong style="color:#FFFFFF; display:block; margin-bottom:2px;">Dedicated Sisters’ Faculty</strong>
              <span style="color:#D3E6DC; font-size:0.84rem;">Complete 4-Year Alima Course and private sister cohorts taught exclusively by qualified female scholars (Alimaat).</span>
            </div>
          </div>

          <div class="info-list-item">
            <i>✓</i>
            <div>
              <strong style="color:#FFFFFF; display:block; margin-bottom:2px;">Live Interactive Classrooms</strong>
              <span style="color:#D3E6DC; font-size:0.84rem;">Small batch sizes allowing live recitation correction, interactive Q&A, and direct ustadh feedback.</span>
            </div>
          </div>

          <div class="info-list-item">
            <i>✓</i>
            <div>
              <strong style="color:#FFFFFF; display:block; margin-bottom:2px;">Student Hub & Digital Sanad</strong>
              <span style="color:#D3E6DC; font-size:0.84rem;">Track attendance, listen to session recordings, complete weekly assessments, and receive verifiable certificates.</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION B: Admissions Overview & Pillars -->
    <section style="background: var(--cream-alt); padding: 50px 0; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border); margin: 30px 0 50px;">
      <div class="wrap">
        <div style="text-align: center; max-width: 680px; margin: 0 auto 36px;">
          <span class="subhero-eyebrow" style="color: var(--primary);">Global Admissions Pathway</span>
          <h2 style="font-family: var(--font-serif); font-size: 2rem; color: var(--primary-dark); margin-bottom: 10px;">
            How Our Academy Welcomes Students Worldwide
          </h2>
          <p style="color: var(--muted); font-size: 0.95rem;">
            Whether you are beginning foundational Tajweed or pursuing an advanced Alimiyyah degree, our academic admissions process is simple, structured, and personal.
          </p>
        </div>

        <div id="admissionsHighlights" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px;">
          <div style="background: #FFFFFF; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-sm); border-top: 3px solid var(--gold);">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: #ECFDF5; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#044E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
            </div>
            <strong style="display: block; font-size: 1.05rem; color: var(--primary-dark); margin-bottom: 6px;">Global Flexibility</strong>
            <p style="font-size: 0.85rem; color: var(--muted); line-height: 1.6; margin: 0;">Morning, evening, and weekend batches synchronized across IST, BST/GMT, GST, and EST/CST.</p>
          </div>

          <div style="background: #FFFFFF; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-sm); border-top: 3px solid var(--gold);">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: #ECFDF5; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#044E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </div>
            <strong style="display: block; font-size: 1.05rem; color: var(--primary-dark); margin-bottom: 6px;">Separate Classrooms</strong>
            <p style="font-size: 0.85rem; color: var(--muted); line-height: 1.6; margin: 0;">Brothers & Sisters study in independent, respectful online environments with dedicated female faculty for sisters.</p>
          </div>

          <div style="background: #FFFFFF; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-sm); border-top: 3px solid var(--gold);">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: #ECFDF5; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#044E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
            </div>
            <strong style="display: block; font-size: 1.05rem; color: var(--primary-dark); margin-bottom: 6px;">Need-Based Aid</strong>
            <p style="font-size: 0.85rem; color: var(--muted); line-height: 1.6; margin: 0;">Dedicated scholarship fund available for sincere seekers of knowledge enrolling in the 4-Year Alima Course.</p>
          </div>

          <div style="background: #FFFFFF; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 24px; box-shadow: var(--shadow-sm); border-top: 3px solid var(--gold);">
            <div style="width: 44px; height: 44px; border-radius: 12px; background: #ECFDF5; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 12px;" aria-hidden="true">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#044E3B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
            </div>
            <strong style="display: block; font-size: 1.05rem; color: var(--primary-dark); margin-bottom: 6px;">100% Refundable</strong>
            <p style="font-size: 0.85rem; color: var(--muted); line-height: 1.6; margin: 0;">Foundational workshops (like the Namaz Translation Workshop) refund 100% of the deposit upon passing evaluation.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION C: Academic Directory & Unified Application / Contact Form -->
    <section class="page-content" id="enquiry-section" style="padding-top: 0; padding-bottom: 80px;">
      <div class="wrap contact-grid">
        <!-- Directory Card -->
        <div>
          <div class="info-card" style="margin-bottom: 24px;">
            <h3>Academic Directory & Helpdesk</h3>
            <p>Connect directly with our administration and admissions counselors for any program, teacher consultation, or student verification support.</p>

            <div class="info-list-item">
              <span class="info-list-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
              </span>
              <div>
                <strong style="color:#FFFFFF; display:block;">Official Phone &amp; WhatsApp</strong>
                <div style="display:flex; flex-wrap:wrap; align-items:center; gap:10px; margin-top:2px;">
                  <a href="tel:+919076999639" style="color:var(--gold); font-weight: 700;">+91 90769 99639</a>
                  <a href="https://wa.me/919076999639" target="_blank" rel="noopener" style="color:#86EFAC; font-size:0.78rem; font-weight:700; text-decoration:underline;">WhatsApp Admissions ↗</a>
                </div>
              </div>
            </div>

            <div class="info-list-item">
              <span class="info-list-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
              </span>
              <div>
                <strong style="color:#FFFFFF; display:block;">Official Admissions Email</strong>
                <div style="display:flex; flex-direction:column; gap:2px; margin-top:2px;">
                  <a href="mailto:officialaltaqwa@gmail.com" style="color:var(--gold); font-weight: 600;">officialaltaqwa@gmail.com</a>
                  <a href="mailto:admissions@altaqwauniversity.com" style="color:#D3E6DC; font-size:0.82rem; font-weight: 600;">admissions@altaqwauniversity.com</a>
                </div>
              </div>
            </div>

            <div class="info-list-item">
              <span class="info-list-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
              </span>
              <div>
                <strong style="color:#FFFFFF; display:block;">Official Academy Website</strong>
                <span style="color:#D3E6DC;">www.altaqwauniversity.com</span>
              </div>
            </div>

            <div class="info-list-item">
              <span class="info-list-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
              </span>
              <div>
                <strong style="color:#FFFFFF; display:block;">Admissions Support Hours</strong>
                <span style="color:#D3E6DC;">Monday – Saturday · Support across IST, BST, EST, and GST</span>
              </div>
            </div>

            <div class="info-list-item">
              <span class="info-list-icon" aria-hidden="true">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#D4AF37" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
              </span>
              <div>
                <strong style="color:#FFFFFF; display:block;">Certificate Verification</strong>
                <a href="{{ route('storefront.verify_certificate') }}" style="color:var(--gold); font-weight: 600;">Verify Online Sanad ↗</a>
              </div>
            </div>
          </div>

          <div style="background: #FFFFFF; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 22px; box-shadow: var(--shadow-sm);">
            <strong style="color: var(--primary-dark); display: block; font-size: 1.05rem; margin-bottom: 6px;">Need Placement Guidance?</strong>
            <p style="font-size: 0.86rem; color: var(--muted); line-height: 1.6; margin-bottom: 12px;">
              Not sure which level of Arabic or Tajweed is right for you? Submit your enquiry, and an academic advisor will schedule a brief placement assessment or trial halqa.
            </p>
            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
              <span style="font-size: 0.78rem; background: var(--primary-surface); color: var(--primary-dark); padding: 4px 10px; border-radius: var(--radius-pill); font-weight: 600;">✓ Free Trial Halqas</span>
              <span style="font-size: 0.78rem; background: var(--primary-surface); color: var(--primary-dark); padding: 4px 10px; border-radius: var(--radius-pill); font-weight: 600;">✓ 1-on-1 Guidance</span>
            </div>
          </div>
        </div>

        <!-- Form Box -->
        <div class="form-box">
          <div style="margin-bottom: 20px;">
            <span class="subhero-eyebrow" style="color: var(--gold-dark); margin-bottom: 4px;">Fast Application & Enquiry</span>
            <h3 style="font-family: var(--font-serif); font-size: 1.7rem; color: var(--primary-dark); margin-bottom: 6px;">Admissions Application & Enquiry</h3>
            <p style="font-size: 0.88rem; color: var(--muted);">Fill out the form below to apply for admission, request batch schedules, or send an enquiry to our academic office.</p>
          </div>

          <form id="admissionForm">
            <div class="form-grid">
              <div class="form-field">
                <label for="adName">Full Name *</label>
                <input id="adName" name="name" required placeholder="e.g. Abdullah Khan / Fatima Zahra">
              </div>

              <div class="form-field">
                <label for="adEmail">Email Address *</label>
                <input id="adEmail" name="email" type="email" required maxlength="255" placeholder="you@gmail.com">
              </div>

              <div class="form-field">
                <label for="adPhone">WhatsApp / Phone *</label>
                <input id="adPhone" name="phone" type="tel" required inputmode="tel" maxlength="18" oninput="this.value=this.value.replace(/[^0-9+\s\-()]/g,'')" placeholder="e.g. +91 90769 99639">
              </div>

              <div class="form-field">
                <label for="adCountry">Country of Residence *</label>
                <input id="adCountry" name="country" required placeholder="e.g. India, UK, USA, UAE">
              </div>

              <div class="form-field">
                <label for="adSubject">Purpose of Enquiry *</label>
                <select id="adSubject" name="subject" required>
                  <option value="Course Admission Application">Course Admission Application</option>
                  <option value="Batch Timings & Schedule Inquiry">Batch Timings & Schedule Inquiry</option>
                  <option value="Scholarship & Fee Support Request">Scholarship & Fee Support Request</option>
                  <option value="Sister's Cohort / Alima Course Details">Sister's Cohort / Alima Course Details</option>
                  <option value="Student Records & Certificate Support">Student Records & Certificate Support</option>
                  <option value="General Academic Enquiry">General Academic Enquiry</option>
                </select>
              </div>

              <div class="form-field">
                <label for="adTime">Preferred Timing / Time Zone</label>
                <input id="adTime" name="time" placeholder="e.g. Weekend morning (IST) / Evening (GMT)">
              </div>

              <div class="form-field full">
                <label for="adCourse">Select Course of Interest *</label>
                <select id="adCourse" name="course" required>
                  <option value="">-- Choose from our 12 certified programs --</option>
                  <optgroup label="Qur'an & Tajweed">
                    <option value="Tafseer-ul-Qur’an — Weekend Program">Tafseer-ul-Qur’an — Weekend Program</option>
                    <option value="Diploma in Tajweed-e-Quran">Diploma in Tajweed-e-Quran</option>
                    <option value="Hifz-ul-Qur’an Program (Advanced Diploma)">Hifz-ul-Qur’an Program (Advanced Diploma)</option>
                  </optgroup>
                  <optgroup label="Islamic Studies">
                    <option value="Seerat-un-Nabi ﷺ Program">Seerat-un-Nabi ﷺ Program</option>
                    <option value="Certificate in Basic Islamic Beliefs (Tawheed & Aqeedah)">Certificate in Basic Islamic Beliefs (Tawheed & Aqeedah)</option>
                    <option value="Certificate in Salah, Duas & Sunnah Lifestyle">Certificate in Salah, Duas & Sunnah Lifestyle</option>
                    <option value="Alima Course (Advanced Diploma in Islamic Studies)">Alima Course (Advanced Diploma in Islamic Studies)</option>
                  </optgroup>
                  <optgroup label="Arabic & Urdu">
                    <option value="Diploma in Arabic Language">Diploma in Arabic Language</option>
                    <option value="Certificate in Basic Arabic Reading (Noorani Qaida)">Certificate in Basic Arabic Reading (Noorani Qaida)</option>
                    <option value="Certificate in Urdu Reading & Writing">Certificate in Urdu Reading & Writing</option>
                  </optgroup>
                  <optgroup label="Workshops & Short Courses">
                    <option value="Free Namaz Translation Workshop">Free Namaz Translation Workshop</option>
                    <option value="Certificate in Islamic Public Speaking & Content Creation">Certificate in Islamic Public Speaking & Content Creation</option>
                  </optgroup>
                  <optgroup label="Other">
                    <option value="General Academic Inquiry (Multiple Courses)">General Academic Inquiry (Multiple Courses)</option>
                  </optgroup>
                </select>
              </div>

              <div class="form-field full">
                <label for="adMessage">Questions or Notes for Academic Advisors</label>
                <textarea id="adMessage" name="message" rows="3" placeholder="Tell us about your learning background, previous Islamic studies, or specific questions."></textarea>
              </div>
            </div>

            <button class="btn btn-green" type="submit" style="width: 100%; padding: 14px; font-size: 0.96rem; margin-top: 10px;">
              Submit Application & Enquiry ↗
            </button>
            <p style="font-size: 0.78rem; color: var(--muted); text-align: center; margin-top: 12px; line-height: 1.4;">
              Submitting opens an official email draft to <strong>officialaltaqwa@gmail.com</strong> with your details formatted.
            </p>
          </form>
        </div>
      </div>
    </section>
  </div>
</main>

<!-- ==========================================
     FOOTER
     ========================================== -->
<footer class="footer">
  <div class="wrap">
    <div class="footer-grid">
      <div class="footer-col">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 14px;">
          <img src="{{ asset('assets/images/altaqwa-logo-transparent.png') }}" onerror="this.src='{{ asset('assets/images/altaqwa-logo.png') }}'" alt="AL-TAQWA" style="width: 52px; height: 52px; object-fit: contain; background: transparent; border: none; border-radius: 0; box-shadow: none;">
          <div>
            <strong style="color: #FFFFFF; font-size: 1.15rem; display: block; line-height: 1.1;">AL-TAQWA</strong>
            <small style="color: #BED8CC; font-size: 0.68rem; letter-spacing: 0.12em; text-transform: uppercase;">Institute of Islamic Studies</small>
          </div>
        </div>
        <p style="font-size: 0.84rem; line-height: 1.6; color: #A9C2B7; margin-bottom: 16px;">
          Dedicated to cultivating authentic, balanced Islamic scholarship and moral refinement (Taleem, Tarbiyah, and Tazkiyah) across the globe through structured online live classrooms.
        </p>
        <p style="font-size: 0.84rem; color: var(--gold);">
          Email: officialaltaqwa@gmail.com<br>
          Website: altaqwauniversity.com
        </p>
      </div>

      <div class="footer-col">
        <h4>Explore</h4>
        <a href="#home" data-page="home">Home</a>
        <a href="{{ route('storefront.courses') }}">All 12 Programs</a>
        <a href="#teachers" data-page="teachers">Faculty & Scholars</a>
        <a href="#about" data-page="about">About & Admissions</a>
        <a href="{{ route('storefront.verify_certificate') }}">Verify Certificate Online ↗</a>
      </div>

      <div class="footer-col">
        <h4>Academic Pathways</h4>
        @forelse($featuredCourses->take(6) as $fc)
          <a href="{{ route('storefront.course_detail', $fc->slug) }}">{{ \Illuminate\Support\Str::limit($fc->name, 36) }}</a>
        @empty
          <a href="{{ route('storefront.courses') }}">Explore All Courses</a>
        @endforelse
      </div>

      <div class="footer-col">
        <h4>Account & Legal</h4>
        <a href="{{ route('login') }}" style="color: var(--gold); font-weight: 700;">Student / Teacher Login ↗</a>
        <a href="{{ route('storefront.verify_certificate') }}" style="color: var(--gold); font-weight: 700;">Verify Certificate Online ↗</a>
        <a href="{{ route('privacy_policy') }}">Privacy Policy</a>
        <a href="{{ route('terms_of_use') }}">Terms of Service</a>
      </div>
    </div>

    <div class="footer-bottom">
      <span>© <span id="year"></span> AL-TAQWA Institute of Islamic Studies. All Rights Reserved.</span>
      <span>Centered around Taleem · Tarbiyah · Tazkiyah</span>
    </div>
  </div>
</footer>

<div class="toast-msg" id="toastMsg" role="status" aria-live="polite"></div>

<!-- ==========================================
     CORE JAVASCRIPT & DATA CONTROLLER
     ========================================== -->
<script>
/* 1. Official 12 Courses Database */
const courses = [
  {
    id: 1,
    name: "Tafseer-ul-Qur’an — Weekend Program",
    category: "Qur'an & Tajweed",
    catCode: "QT",
    fee: "₹99 / month",
    feeFull: "₹99 / month (Monthly Subscription)",
    feeBadge: "₹99 / mo",
    feeBadgeColor: "#063D2E",
    duration: "2 Years",
    schedule: "Saturday & Sunday",
    eligibility: "Brothers & Sisters",
    icon: "book",
    image: "{{ asset('assets/images/courses/tafseer-ul-quran.jpg') }}",
    short: "Verse-by-verse Qur’anic explanation, context of revelation (Asbab al-Nuzul), and practical daily lessons.",
    long: "Connect your heart with the divine words of Allah SWT. This 2-year weekend program provides deep verse-by-verse commentary, historical context, linguistic nuances, and actionable life lessons based on authentic classical Tafseer (Ibn Kathir, Ma'ariful Qur'an, and Jalalayn). Open to brothers and sisters globally with flexible weekend timings.",
    slug: "tafseer-ul-quran-weekend-program"
  },
  {
    id: 2,
    name: "Seerat-un-Nabi ﷺ Program",
    category: "Islamic Studies",
    catCode: "IS",
    fee: "₹0 (Free)",
    feeFull: "₹0 (Completely Free — Community Initiative)",
    feeBadge: "100% FREE",
    feeBadgeColor: "#14644A",
    duration: "6 Months",
    schedule: "Saturday & Sunday",
    eligibility: "Brothers & Sisters",
    icon: "mosque",
    image: "{{ asset('assets/images/courses/seerat-un-nabi.jpg') }}",
    short: "Complete biography of Prophet Muhammad ﷺ from Makkah to Madinah with life lessons and contemporary relevance.",
    long: "A blessed 100% free community initiative walking through the sublime character, prophetic leadership, and milestones of the Beloved Messenger of Allah ﷺ. Covers the Meccan era, persecution, Hijrah, Madinan state-building, treaties, family life, and universal moral teachings for youth and adults.",
    slug: "seerat-un-nabi-program"
  },
  {
    id: 3,
    name: "Free Namaz Translation Workshop",
    category: "Workshops & Short Courses",
    catCode: "WS",
    fee: "₹99 / month",
    feeFull: "₹99 / month (100% Refundable on ≥ 75% exam score)",
    feeBadge: "100% Refundable",
    feeBadgeColor: "#C9A35A",
    duration: "3 Days",
    schedule: "Weekend Workshop",
    eligibility: "Brothers & Sisters",
    icon: "hands",
    image: "{{ asset('assets/images/courses/namaz-workshop.jpg') }}",
    short: "Word-for-word translation of Surah Al-Fatihah, Surahs, Tashahhud, and Salah Duas to attain true Khushu.",
    long: "Transform your daily Salah from physical motions into an intimate conversation with your Creator. In 3 intensive weekend sessions, master the word-by-word meaning of every recitation in Salah: Sana, Fatihah, Ruku/Sujud Adhkar, Tashahhud, Durood Ibrahim, and Qunoot. Registration fee is 100% refunded upon completing the final assessment with ≥75% score.",
    slug: "free-namaz-translation-workshop"
  },
  {
    id: 4,
    name: "Diploma in Tajweed-e-Quran",
    category: "Qur'an & Tajweed",
    catCode: "QT",
    fee: "₹499 / month",
    feeFull: "₹499 / month (Monthly Subscription)",
    feeBadge: "₹499 / mo",
    feeBadgeColor: "#063D2E",
    duration: "12 Months",
    schedule: "Saturday to Thursday",
    eligibility: "Brothers & Sisters",
    icon: "book",
    image: "{{ asset('assets/images/courses/tajweed-e-quran.jpg') }}",
    short: "Makharij (articulation points), Sifaat, Noon/Meem Sakinah, Madd rules, and live recitation correction.",
    long: "Attain excellence in Quranic recitation according to the narration of Hafs 'an 'Asim. Learn the exact anatomical points of articulation (Makharij), essential and conditional characteristics (Sifaat al-Huroof), rules of Noon Sakinah & Tanween, Meem Sakinah, Mudood (prolongations), Waqf and Ibtida with daily live correction from certified Qaris.",
    slug: "diploma-in-tajweed-e-quran"
  },
  {
    id: 5,
    name: "Certificate in Urdu Reading & Writing",
    category: "Arabic & Urdu",
    catCode: "AU",
    fee: "₹499 / month",
    feeFull: "₹499 / month (Monthly Subscription)",
    feeBadge: "₹499 / mo",
    feeBadgeColor: "#063D2E",
    duration: "5 Months",
    schedule: "Saturday & Sunday",
    eligibility: "Brothers & Sisters",
    icon: "pen",
    image: "{{ asset('assets/images/courses/urdu-reading-writing.jpg') }}",
    short: "Urdu alphabet (Huroof-e-Tahajji), letter joining, reading fluency, and writing practice for Islamic books.",
    long: "Specially structured for diaspora learners, beginners, and students of Islamic knowledge seeking direct access to classical Urdu Islamic texts, Tafseer commentaries, and Seerah collections. Progress from Huroof-e-Tahajji and ligature joining rules to fluid paragraph comprehension and graceful Nastaliq handwriting.",
    slug: "certificate-in-urdu-reading-and-writing"
  },
  {
    id: 6,
    name: "Certificate in Basic Arabic Reading (Noorani Qaida)",
    category: "Arabic & Urdu",
    catCode: "AU",
    fee: "₹499 / month",
    feeFull: "₹499 / month (Monthly Subscription)",
    feeBadge: "₹499 / mo",
    feeBadgeColor: "#063D2E",
    duration: "6 Months",
    schedule: "Saturday to Thursday",
    eligibility: "Brothers & Sisters",
    icon: "book",
    image: "{{ asset('assets/images/courses/noorani-qaida.jpg') }}",
    short: "Beginner Qur’anic reading from Arabic letters and Harakat to Tanween, Sukoon, and Tashdeed.",
    long: "A proven, phonetics-based curriculum designed to take zero-level beginners to independent, accurate Qur'anic reading. Covers Arabic letters, short vowels (Harakat), Madd letters, Tanween, Sukoon, Tashdeed (Shaddah), and compound words with individual attention and gentle pacing for children, youth, and adult learners.",
    slug: "certificate-in-basic-arabic-reading-noorani-qaida"
  },
  {
    id: 7,
    name: "Certificate in Islamic Public Speaking & Content Creation",
    category: "Workshops & Short Courses",
    catCode: "WS",
    fee: "₹999 / month",
    feeFull: "₹999 / month",
    feeBadge: "₹999 / mo",
    feeBadgeColor: "#C9A35A",
    duration: "3 Months",
    schedule: "Saturday & Sunday",
    eligibility: "Brothers & Sisters",
    icon: "mic",
    image: "{{ asset('assets/images/courses/public-speaking.jpg') }}",
    short: "Stage/camera confidence, Islamic storytelling, Dawah Reels/short-form videos, and vocal delivery.",
    long: "Empowering the next generation of Muslim creators and communicators. Learn how to craft inspiring talks, deliver impactful Jummah or community speeches, speak confidently on camera, script ethical Dawah Reels and podcasts, and use social media tools to present Islam with wisdom and beautiful preachings (Hikmah).",
    slug: "certificate-in-islamic-public-speaking-and-content-creation"
  },
  {
    id: 8,
    name: "Certificate in Basic Islamic Beliefs (Tawheed & Aqeedah)",
    category: "Islamic Studies",
    catCode: "IS",
    fee: "₹499 / month",
    feeFull: "₹499 / month (100% Refundable on ≥ 80% exam score)",
    feeBadge: "100% Refundable",
    feeBadgeColor: "#C9A35A",
    duration: "3 Months",
    schedule: "Saturday & Sunday",
    eligibility: "Brothers & Sisters",
    icon: "scale",
    image: "{{ asset('assets/images/courses/tawheed-aqeedah.jpg') }}",
    short: "Core foundations of Tawheed, Risalat, Akhirah, Imaan, and clearing common modern misconceptions.",
    long: "Anchor your faith upon unshakeable rational and scriptural foundations. Explore the categories of Tawheed (Rububiyyah, Uluhiyyah, Asma wa Sifaat), belief in Angels, Revealed Books, Messengers, Day of Judgement, and Divine Decree (Qadr). Clears doubts, atheist arguments, and ideological confusions facing contemporary Muslims. 100% refundable upon scoring ≥80% on the final exam.",
    slug: "certificate-in-basic-islamic-beliefs-tawheed-and-aqeedah"
  },
  {
    id: 9,
    name: "Certificate in Salah, Duas & Sunnah Lifestyle",
    category: "Islamic Studies",
    catCode: "IS",
    fee: "₹499 / month",
    feeFull: "₹499 / month",
    feeBadge: "₹499 / mo",
    feeBadgeColor: "#063D2E",
    duration: "3 Months",
    schedule: "Saturday & Sunday",
    eligibility: "Brothers & Sisters",
    icon: "star",
    image: "{{ asset('assets/images/courses/salah-sunnah-lifestyle.jpg') }}",
    short: "Step-by-step Wudu & Salah purification rules, common prayer mistakes, daily Masnoon Duas, and Sunnah habits.",
    long: "A practical guide to living the Sunnah from waking to sleeping. Covers the Fiqh of Taharah (Wudu, Ghusl, Tayammum, impure substances), detailed prayer postures and conditions, Sajdah Sahw, travelers' prayer (Qasr), and memorization of daily Masnoon morning/evening Duas for spiritual protection and peace of mind.",
    slug: "certificate-in-salah-duas-and-sunnah-lifestyle"
  },
  {
    id: 10,
    name: "Diploma in Arabic Language",
    category: "Arabic & Urdu",
    catCode: "AU",
    fee: "₹699 / month",
    feeFull: "₹699 / month (Monthly Subscription)",
    feeBadge: "₹699 / mo",
    feeBadgeColor: "#063D2E",
    duration: "12 Months",
    schedule: "Saturday to Thursday",
    eligibility: "Brothers & Sisters",
    icon: "scroll",
    image: "{{ asset('assets/images/courses/arabic-language.jpg') }}",
    short: "Arabic grammar (Nahw), morphology (Sarf), vocabulary building, and direct Qur’anic text comprehension.",
    long: "Unlock the language of the Noble Qur'an and Islamic tradition. Based on the renowned Madinah Arabic and classical Dars-e-Nizami introductory texts. Master grammatical rules (Nahw), verb roots and conjugation patterns (Sarf), Quranic idioms, and conversational drills to understand the Quran directly without relying on translations.",
    slug: "diploma-in-arabic-language"
  },
  {
    id: 11,
    name: "Hifz-ul-Qur’an Program (Advanced Diploma)",
    category: "Qur'an & Tajweed",
    catCode: "QT",
    fee: "₹1,500 / month",
    feeFull: "₹1,500 / month (Monthly Subscription)",
    feeBadge: "₹1,500 / mo",
    feeBadgeColor: "#063D2E",
    duration: "4 Years",
    schedule: "Saturday to Thursday",
    eligibility: "Brothers & Sisters",
    icon: "book",
    image: "{{ asset('assets/images/courses/hifz-ul-quran.jpg') }}",
    short: "Complete Qur’an memorization following the structured Sabaq, Sabqi & Manzil daily listening system.",
    long: "An intensive online memorization sanctuary for dedicated seekers of the Qur'an. Students memorize under full-time certified Huffaz following the traditional three-tier discipline: Sabaq (new daily memorization), Sabqi (recent revision), and Manzil (continuous retention of old Juz). Includes individualized pacing, regular retention exams, and Sanad upon completion.",
    slug: "hifz-ul-quran-program-advanced-diploma"
  },
  {
    id: 12,
    name: "Alima Course (Advanced Diploma in Islamic Studies)",
    category: "Islamic Studies",
    catCode: "IS",
    fee: "₹599 / month",
    feeFull: "₹599 / month (Monthly Subscription)",
    feeBadge: "₹599 / mo",
    feeBadgeColor: "#063D2E",
    duration: "4 Years",
    schedule: "Saturday to Thursday",
    eligibility: "Sisters Only (Scholarships Available)",
    icon: "star",
    image: "{{ asset('assets/images/courses/alima-course.jpg') }}",
    short: "Comprehensive 4-year curriculum covering Qur’an, Tafseer, Hadith, Fiqh, Usul, Arabic, Seerah, and Dawah training.",
    long: "A premier 4-year traditional Islamic scholarship journey exclusively for sisters delivered online by qualified female scholars (Alimat). The rigorous syllabus covers Tafseer (Jalalayn & Baydawi), Hadith (Mishkat & Sihah Sittah selections), Hanafi Fiqh (Quduri & Hidayah), Usul-ul-Fiqh, Arabic Nahw & Sarf, Mantiq, Balaghah, Seerah, and contemporary Dawah. Includes Half-Yearly & Yearly formal examinations with authenticated Alimiyyah certification upon graduation.",
    slug: "alima-course-advanced-diploma-in-islamic-studies"
  }
];

@php
  $liveCoursesSync = $featuredCourses->map(function ($fc) {
      $p = (float) $fc->selling_price;
      $isFree = ($fc->fee_type === 'free' || $p == 0);
      $isOneTime = in_array($fc->fee_type, ['one_time', 'refundable_deposit'], true);
      if ($isFree) {
          $feeLabel = '₹0 (Free)';
          $feeFullLabel = '₹0 (Completely Free — Community Initiative)';
          $badge = '100% FREE';
      } elseif ($fc->fee_type === 'refundable_deposit') {
          $feeLabel = '₹' . number_format($p, 0) . ' One-Time';
          $feeFullLabel = '₹' . number_format($p, 0) . ' One-Time (100% Refundable)';
          $badge = '100% Refundable';
      } elseif ($isOneTime) {
          $feeLabel = '₹' . number_format($p, 0) . ' One-Time';
          $feeFullLabel = '₹' . number_format($p, 0) . ' (One-Time Course Fee)';
          $badge = '₹' . number_format($p, 0) . ' One-Time';
      } else {
          $feeLabel = '₹' . number_format($p, 0) . ' / month';
          $feeFullLabel = '₹' . number_format($p, 0) . ' / month (Monthly Subscription)';
          $badge = '₹' . number_format($p, 0) . ' / mo';
      }
      return [
          'id' => $fc->id,
          'name' => $fc->name,
          'slug' => $fc->slug,
          'fee' => $feeLabel,
          'feeFull' => $feeFullLabel,
          'feeBadge' => $badge,
          'duration' => $fc->duration_label ?: '',
          'schedule' => $fc->class_days ?: '',
      ];
  })->values();
@endphp
const liveCoursesSync = @json($liveCoursesSync);
liveCoursesSync.forEach(function (lc) {
  const target = courses.find(function (c) { return c.id === lc.id || c.slug === lc.slug; });
  if (target) {
    target.name = lc.name;
    target.slug = lc.slug;
    target.fee = lc.fee;
    target.feeFull = lc.feeFull;
    target.feeBadge = lc.feeBadge;
    if (lc.duration) target.duration = lc.duration;
    if (lc.schedule) target.schedule = lc.schedule;
  }
});

/* 2. Faculty / Teachers Database (Unified 7 Scholars) */
const teachers = [
  {
    name: "Ustadha Ayesha Khan",
    slug: "ayesha-khan",
    photo: "{{ asset('assets/images/faculty/ayesha-khan.png') }}",
    initials: "AK",
    designation: "Principal",
    department: "Islamic Studies & Academic Leadership",
    credentials: "Alimiyyah Degree · Senior Islamic Scholar",
    experience: "12+ Years Experience",
    languages: "Urdu · English · Arabic",
    cohort: "Sisters Only",
    specialization: "Tafseer, Curriculum Oversight & Advanced Islamic Studies",
    biography: "Leads the academic framework of AL-Taqwa Institute of Islamic Studies, overseeing curriculum quality, faculty development and structured Islamic education. Dedicated to maintaining authentic scholarship and academic excellence.",
    responsibilities: [
      "Overall academic supervision",
      "Curriculum and syllabus monitoring",
      "Faculty coordination and supervision",
      "Examination and assessment oversight",
      "Academic quality assurance",
      "Student academic progress monitoring"
    ],
    courses: [
      "Alima Course (Advanced Diploma in Islamic Studies)",
      "Tafseer-ul-Qur'an — Weekend Program"
    ]
  },
  {
    name: "Ustadha Shama Turk",
    slug: "shama-turk",
    photo: "{{ asset('assets/images/faculty/shama-turk.png') }}",
    initials: "ST",
    designation: "Senior Faculty",
    department: "Seerah & Islamic Studies",
    credentials: "Graduate in Islamic Studies & Seerah",
    experience: "8+ Years Experience",
    languages: "Urdu · English",
    cohort: "Sisters Only",
    specialization: "Seerat-un-Nabi ﷺ, Sunnah Lifestyle & Character Development",
    biography: "Focuses on connecting students with the life, character and teachings of Prophet Muhammad ﷺ through structured lessons and practical Islamic guidance. Encourages students to implement Prophetic teachings in their daily lives.",
    responsibilities: [
      "Teaching the life and teachings of Prophet Muhammad ﷺ",
      "Explaining Prophetic character and Sunnah",
      "Practical Islamic guidance",
      "Student learning and assessments"
    ],
    courses: [
      "Seerat-un-Nabi ﷺ Program",
      "Certificate in Salah, Duas & Sunnah Lifestyle"
    ]
  },
  {
    name: "Ustadha Afifa Fatima",
    slug: "afifa-fatima",
    photo: "{{ asset('assets/images/faculty/afifa-fatima.png') }}",
    initials: "AF",
    designation: "Faculty Member",
    department: "Qur'an Foundation & Tajweed",
    credentials: "Ijazah in Tajweed & Qur'an Phonetics",
    experience: "6+ Years Experience",
    languages: "Urdu · English",
    cohort: "Sisters & Children",
    specialization: "Makharij, Sifaat & Foundation Recitation",
    biography: "Dedicated to building strong Qur'anic reading foundations through structured instruction, correct pronunciation and guided recitation. Helps students develop confidence and accuracy in Qur'an reading.",
    responsibilities: [
      "Arabic letter recognition and pronunciation",
      "Makharij and Sifaat",
      "Basic Qur'anic recitation",
      "Tajweed rules and practical application",
      "Recitation correction and assessments"
    ],
    courses: [
      "Certificate in Basic Arabic Reading (Noorani Qaida)",
      "Diploma in Tajweed-e-Quran"
    ]
  },
  {
    name: "Ustadh Md Yousuf",
    slug: "md-yousuf",
    photo: "{{ asset('assets/images/faculty/md-yousuf.png') }}",
    initials: "MY",
    designation: "Faculty Lead",
    department: "Islamic Studies, Aqeedah & Arabic",
    credentials: "Fazil in Islamic Sciences · Classical Arabic",
    experience: "10+ Years Experience",
    languages: "Urdu · Arabic · English",
    cohort: "Brothers & Sisters",
    specialization: "Classical Arabic Grammar, Tawheed & Islamic Theology",
    biography: "Supports faculty coordination and academic delivery while focusing on Islamic beliefs, foundational Islamic knowledge and Arabic language education. Committed to maintaining structured learning and consistent academic standards.",
    responsibilities: [
      "Faculty coordination",
      "Academic scheduling",
      "Teaching quality monitoring",
      "Student progress coordination",
      "Coordination with the Principal",
      "Academic delivery management"
    ],
    courses: [
      "Certificate in Basic Islamic Beliefs (Tawheed & Aqeedah)",
      "Diploma in Arabic Language"
    ]
  },
  {
    name: "Qari Farhan",
    slug: "qari-farhan",
    photo: "{{ asset('assets/images/faculty/qari-farhan.png') }}",
    initials: "QF",
    designation: "Faculty Member",
    department: "Qur'an Memorization & Recitation",
    credentials: "Hafiz-ul-Qur'an · Sanad in Hafs 'an 'Asim",
    experience: "9+ Years Experience",
    languages: "Urdu · Arabic · Hindi",
    cohort: "Brothers & Sisters",
    specialization: "Hifz Retention Cycles, Tajweed Mastery & Recitation",
    biography: "Focuses on systematic Qur'an memorization, accurate recitation and consistent revision through structured learning methods. Encourages students to develop a strong and lasting connection with the Noble Qur'an.",
    responsibilities: [
      "Sabaq, Sabqi and Manzil management",
      "Daily memorization targets",
      "Revision and retention monitoring",
      "Qur'anic recitation correction",
      "Student memorization progress"
    ],
    courses: [
      "Hifz-ul-Qur’an Program (Advanced Diploma)",
      "Diploma in Tajweed-e-Quran"
    ]
  },
  {
    name: "Ustadha Abida",
    slug: "ustadha-abida",
    photo: "{{ asset('assets/images/faculty/ustadha-abida.png') }}",
    initials: "UA",
    designation: "Faculty Member",
    department: "Qur'anic Foundation & Women's Islamic Education",
    credentials: "Specialist in Urdu Pedagogy & Masnoon Duas",
    experience: "7+ Years Experience",
    languages: "Urdu · Hindi",
    cohort: "Sisters & Children",
    specialization: "Urdu Literacy, Practical Salah & Daily Masnoon Duas",
    biography: "Dedicated to making essential Islamic knowledge accessible through foundational language education and practical learning of daily worship. Focuses on helping students develop confidence in their everyday Islamic practices.",
    responsibilities: [
      "Urdu reading and writing instruction",
      "Practical Salah education",
      "Daily Masnoon Duas",
      "Basic Islamic learning",
      "Student practice and assessments"
    ],
    courses: [
      "Certificate in Urdu Reading & Writing",
      "Certificate in Salah, Duas & Sunnah Lifestyle"
    ]
  },
  {
    name: "Saba",
    slug: "saba",
    photo: "{{ asset('assets/images/faculty/saba.png') }}",
    initials: "SB",
    designation: "Faculty Member",
    department: "Islamic Education & Communication",
    credentials: "Islamic Communication & Dawah Presentation",
    experience: "5+ Years Experience",
    languages: "English · Urdu · Hindi",
    cohort: "Sisters & Youth",
    specialization: "Public Speaking, Content Creation & Prayer Translation",
    biography: "Encourages students to develop effective communication skills and a deeper understanding of Islamic teachings through interactive and practical learning. Focuses on building confidence in Islamic communication and presentation.",
    responsibilities: [
      "Islamic public speaking fundamentals",
      "Presentation and communication skills",
      "Islamic content creation",
      "Salah translation and understanding",
      "Student confidence development"
    ],
    courses: [
      "Free Namaz Translation Workshop",
      "Certificate in Islamic Public Speaking & Content Creation"
    ]
  }
];

/* 3. Frequently Asked Questions */
const faqs = [
  ["Are classes available for students outside India?", "Yes! AL-TAQWA Institute of Islamic Studies offers structured online live learning for students worldwide across UK, USA, Gulf/Middle East, and Asia with flexible timing."],
  ["How do I enrol in a course?", "Send an admission enquiry with your preferred course. Our admissions team will confirm available batch timings, fee structures, and ustadh placement."],
  ["Can I ask about course fees and schedules first?", "Yes. Use the admissions form to ask about fees, batch timings, course duration, teacher profiles, and trial sessions."],
  ["Are class recordings or study notes provided?", "Yes! All live interactive classes are recorded so students can review past sessions and download authentic study notes from their student dashboard."],
  ["Is there a separate batch for sisters?", "Yes, absolutely! The 4-year Alima Course and sister batches are taught exclusively by qualified female scholars (Alimaat) in a dedicated, respectful environment."],
  ["How does the 100% refundable deposit work?", "For subsidized courses such as the Free Namaz Workshop and Aqeedah certificate, the deposit confirms genuine commitment. Upon attending classes and scoring ≥75% on the assessment, 100% of your deposit is credited back!"]
];

/* 4. Render Components */
function storefrontSvg(kind, color = "#D4AF37", size = 14) {
  const icons = {
    book: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>`,
    mosque: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2c2.5 2.4 5 4.9 5 8v2H7v-2c0-3.1 2.5-5.6 5-8z"/><path d="M4 12h16v9H4z"/><path d="M9 21v-4a3 3 0 0 1 6 0v4"/></svg>`,
    scroll: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/></svg>`,
    mic: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/></svg>`,
    pen: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>`,
    star: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>`,
    scale: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>`,
    hands: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>`,
    calendar: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>`,
    clock: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>`,
    users: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`,
    cap: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>`,
    hourglass: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 2h14M5 22h14M6 2v5l6 5 6-5V2M6 22v-5l6-5 6 5v5"/></svg>`,
    globe: `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>`
  };
  return icons[kind] || icons.book;
}

function courseCard(c) {
  const isSisters = c.eligibility.toLowerCase().includes("sisters only");
  const isFree = c.fee.includes("0") || c.fee.toLowerCase().includes("free");
  const isRefundable = c.fee.toLowerCase().includes("refundable");
  const feePillClass = isFree ? "pill-free" : (isRefundable ? "pill-refundable" : "pill-sub");

  return `
    <article class="course-card">
      <div class="course-top-banner" style="background-image: url('${c.image}');">
        <span class="course-icon-badge" style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:10px;background:rgba(4,78,59,0.85);border:1px solid rgba(212,175,55,0.6);">${storefrontSvg(c.icon, '#D4AF37', 18)}</span>
        <div class="course-badges-wrap">
          <span class="course-pill pill-cat">${c.category}</span>
          <span class="course-pill ${feePillClass}">${c.feeBadge}</span>
        </div>
      </div>
      <div class="course-body">
        <span class="course-track-label">${c.category}</span>
        <h3 class="course-title">${c.name}</h3>
        <p class="course-desc">${c.short}</p>

        <div class="course-specs">
          <div class="specs-row">
            <span style="display:inline-flex;align-items:center;gap:4px;">${storefrontSvg('clock', '#044E3B', 13)} Duration: <b>${c.duration}</b></span>
            <span class="course-price-highlight">${c.fee}</span>
          </div>
          <div class="specs-row">
            <span style="display:inline-flex;align-items:center;gap:4px;">${storefrontSvg('calendar', '#044E3B', 13)} ${c.schedule}</span>
            <span class="${isSisters ? 'sisters-badge' : ''}" style="display:inline-flex;align-items:center;gap:4px;">${storefrontSvg('users', '#044E3B', 13)} ${isSisters ? 'Sisters Only' : 'Brothers & Sisters'}</span>
          </div>
        </div>

        <div class="course-foot">
          <button class="btn-details" data-detail="${c.name}">Details ↗</button>
          <button class="btn btn-green" style="padding: 7px 16px; font-size: 0.8rem;" data-enquire="${c.name}">Enquire / Enroll</button>
        </div>
      </div>
    </article>
  `;
}

function teacherCard(t) {
  const isSisters = t.cohort && t.cohort.toLowerCase().includes("sisters");
  const cohortPillClass = isSisters ? "teacher-specialty-pill sisters" : "teacher-specialty-pill";
  const firstCourse = t.courses && t.courses.length > 0 ? t.courses[0] : "";
  const waUrl = "https://wa.me/919076999639?text=" + encodeURIComponent("Assalamu Alaikum, I would like to enquire about classes and batch timings with " + t.name + " at AL-TAQWA Institute.");

  return `
    <article class="teacher-card">
      <div class="teacher-card-accent-bar"></div>
      <div class="teacher-card-content">
        <!-- Top Profile Row -->
        <div class="teacher-header">
          <div class="teacher-avatar-wrapper">
            <div class="teacher-avatar-medallion">
              <img src="${t.photo}" alt="${t.name}" class="teacher-avatar-img" onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
              <div class="teacher-avatar-fallback" style="display:none;width:100%;height:100%;align-items:center;justify-content:center;flex-direction:column;">
                <span class="teacher-avatar-initials">${t.initials}</span>
                <span class="teacher-avatar-symbol">۞</span>
              </div>
            </div>
            <div class="teacher-badge-verified" title="Certified & Formally Verified Scholar">✓</div>
          </div>
          <div class="teacher-header-info">
            <div class="teacher-tag-row">
              <span class="${cohortPillClass}">${t.designation}</span>
            </div>
            <h3>${t.name}</h3>
            <span class="teacher-role-title" style="font-size: 0.76rem; color: var(--muted);"><i class="fas fa-university" style="color:var(--gold);"></i> ${t.department}</span>
          </div>
        </div>

        <!-- Academic Credentials Panel -->
        <div class="teacher-stats-box">
          <div class="teacher-stat-item">
            <span class="teacher-stat-label" style="display:inline-flex;align-items:center;gap:4px;">${storefrontSvg('cap', '#044E3B', 12)} Credentials</span>
            <span class="teacher-stat-val" title="${t.credentials}">${t.credentials}</span>
          </div>
          <div class="teacher-stat-item">
            <span class="teacher-stat-label" style="display:inline-flex;align-items:center;gap:4px;">${storefrontSvg('hourglass', '#044E3B', 12)} Experience</span>
            <span class="teacher-stat-val">${t.experience}</span>
          </div>
          <div class="teacher-stat-item">
            <span class="teacher-stat-label" style="display:inline-flex;align-items:center;gap:4px;">${storefrontSvg('globe', '#044E3B', 12)} Languages</span>
            <span class="teacher-stat-val">${t.languages}</span>
          </div>
          <div class="teacher-stat-item">
            <span class="teacher-stat-label" style="display:inline-flex;align-items:center;gap:4px;">${storefrontSvg('users', '#044E3B', 12)} Cohort</span>
            <span class="teacher-stat-val">${t.cohort}</span>
          </div>
        </div>

        <!-- Specialization Note -->
        <div style="background: rgba(201, 163, 90, 0.08); border-left: 2.5px solid var(--gold); border-radius: 6px; padding: 6px 10px; margin-bottom: 12px; font-size: 0.78rem;">
          <strong style="color: var(--primary-dark); font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.4px; display: block; margin-bottom: 2px;">Specialization</strong>
          <span style="color: #2D3748; font-weight: 500;">${t.specialization}</span>
        </div>

        <!-- Bio / Pedagogy -->
        <div class="teacher-bio-box">
          <p class="teacher-bio-text">${t.biography}</p>
        </div>

        <!-- Courses Assigned -->
        <div class="teacher-courses-section">
          <div class="teacher-courses-heading">
            <span style="display:inline-flex;align-items:center;gap:5px;">${storefrontSvg('book', '#044E3B', 13)} Assigned Programs</span>
          </div>
          <div class="teacher-courses-pills">
            ${t.courses.map(c => {
              const shortName = c.split("—")[0].split("(")[0].trim();
              return `<span class="teacher-course-pill" data-detail="${c}" title="Click to view details for ${c}" style="display:inline-flex;align-items:center;gap:4px;">${storefrontSvg('book', '#044E3B', 12)} ${shortName}</span>`;
            }).join("")}
          </div>
        </div>

        <!-- Card Action Footer -->
        <div class="teacher-card-footer">
          <button type="button" class="btn-detail-link" onclick="openFacultyModal('${t.slug}')" style="flex: 1; text-align: center;">
            <span>View Full Profile</span> ↗
          </button>
          <a class="btn-enquire" href="${waUrl}" target="_blank" rel="noopener" style="flex: 1; text-decoration: none;">
            <i class="fab fa-whatsapp"></i> <span>Enquire for Batch</span> ↗
          </a>
        </div>
      </div>
    </article>
  `;
}

/* 5. Course Cards now rendered server-side via partials.course_card matching /courses */
function renderCourses() {
  // Handled by Blade partial partials.course_card for unified UI across / and /courses
}

let tFilter = "All";
function renderTeachers() {
  const tFiltersElem = document.getElementById("tFilters");
  if (tFiltersElem) {
    const tCats = ["All", "Qur'an & Tajweed", "Islamic Studies", "Arabic & Urdu", "Workshops & Short Courses"];
    tFiltersElem.innerHTML = tCats.map(n => {
      const count = n === "All" ? teachers.length : teachers.filter(t => t.department.toLowerCase().includes(n.toLowerCase()) || t.courses.some(c => c.toLowerCase().includes(n.toLowerCase()))).length;
      return `<button class="filter-chip${n === tFilter ? " on" : ""}" data-tf="${n}">${n} (${count})</button>`;
    }).join("");
  }
  const tGridElem = document.getElementById("tGrid");
  if (tGridElem) {
    tGridElem.innerHTML = teachers.map(teacherCard).join("");
  }
  const homeTeachersElem = document.getElementById("homeTeachers");
  if (homeTeachersElem) {
    homeTeachersElem.innerHTML = teachers.map(teacherCard).join("");
  }
}

/* Faculty Full Profile Modal Functions */
function openFacultyModal(slug) {
  const t = teachers.find(x => x.slug === slug || x.name === slug);
  if (!t) return;

  const photoElem = document.getElementById("fModalPhoto");
  if (photoElem) {
    photoElem.src = t.photo;
    photoElem.alt = t.name;
  }
  const nameElem = document.getElementById("fModalName");
  if (nameElem) nameElem.textContent = t.name;
  const desigElem = document.getElementById("fModalDesignation");
  if (desigElem) desigElem.textContent = t.designation;
  const deptElem = document.getElementById("fModalDept");
  if (deptElem) deptElem.innerHTML = `<i class="fas fa-university" style="color:var(--gold);"></i> ${t.department}`;
  const credsElem = document.getElementById("fModalCreds");
  if (credsElem) credsElem.textContent = t.credentials;
  const expElem = document.getElementById("fModalExp");
  if (expElem) expElem.textContent = t.experience;
  const langElem = document.getElementById("fModalLang");
  if (langElem) langElem.textContent = t.languages;
  const cohortElem = document.getElementById("fModalCohort");
  if (cohortElem) cohortElem.textContent = t.cohort;
  const specElem = document.getElementById("fModalSpec");
  if (specElem) specElem.textContent = t.specialization;
  const bioElem = document.getElementById("fModalBio");
  if (bioElem) bioElem.textContent = t.biography;

  // Responsibilities
  const respList = document.getElementById("fModalRespList");
  const respWrap = document.getElementById("fModalRespWrapper");
  if (respList && respWrap) {
    if (t.responsibilities && t.responsibilities.length) {
      respList.innerHTML = t.responsibilities.map(r => `<li>${r}</li>`).join("");
      respWrap.style.display = "block";
    } else {
      respWrap.style.display = "none";
    }
  }

  // Assigned Courses
  const coursesWrap = document.getElementById("fModalCourses");
  if (coursesWrap) {
    coursesWrap.innerHTML = t.courses.map(c => `
      <span class="teacher-course-pill" style="padding: 6px 14px; font-size: 0.8rem; display:inline-flex; align-items:center; gap:5px;" data-detail="${c}" onclick="closeFacultyModal();">
        ${storefrontSvg('book', '#044E3B', 13)} ${c}
      </span>
    `).join("");
  }

  // WhatsApp Link
  const waBtn = document.getElementById("fModalWaBtn");
  if (waBtn) {
    waBtn.href = "https://wa.me/919076999639?text=" + encodeURIComponent("Assalamu Alaikum, I would like to enquire about classes and batch admissions with " + t.name + " (" + t.designation + ") at AL-TAQWA Institute.");
  }

  const modal = document.getElementById("facultyProfileModal");
  if (modal) {
    modal.style.display = "flex";
    document.body.style.overflow = "hidden";
  }
}

function closeFacultyModal() {
  const modal = document.getElementById("facultyProfileModal");
  if (modal) {
    modal.style.display = "none";
    document.body.style.overflow = "";
  }
}

// Close on backdrop click
document.addEventListener("click", function(e) {
  const modal = document.getElementById("facultyProfileModal");
  if (modal && e.target === modal) {
    closeFacultyModal();
  }
});

// Close on Escape key
document.addEventListener("keydown", function(e) {
  if (e.key === "Escape") {
    closeFacultyModal();
  }
});

/* 6. Course Detail Redirect / Modal View */
const unifiedCourseUrls = @json($featuredCourses->mapWithKeys(function ($c) { return [strtolower(trim($c->name)) => route('storefront.course_detail', $c->slug)]; }));

function detail(name) {
  const target = (name || '').toLowerCase().trim();
  if (unifiedCourseUrls[target]) {
    window.location.href = unifiedCourseUrls[target];
    return;
  }
  const fuzzyKey = Object.keys(unifiedCourseUrls).find(k => k.indexOf(target.split('—')[0].split('(')[0].trim()) !== -1);
  if (fuzzyKey) {
    window.location.href = unifiedCourseUrls[fuzzyKey];
    return;
  }
  const c = courses.find(x => x.name === name);
  if (!c) return;
  const isSisters = c.eligibility.toLowerCase().includes("sisters only");

  document.getElementById("detailTitle").textContent = c.name;
  document.getElementById("detailDesc").textContent = `${c.category} · ${c.feeFull} · ${c.duration} (${c.schedule})`;
  document.getElementById("detailCatBadge").textContent = c.category;

  let html = `
    <div style="background: #FCFBF8; border: 1.5px solid #E5E0D5; border-radius: 16px; padding: 20px; margin-bottom: 22px;">
      <div style="display: flex; flex-wrap: wrap; gap: 20px; align-items: stretch;">
        ${isSisters ? `<div style="width: 195px; border-radius: 12px; overflow: hidden; flex-shrink: 0; border: 1.5px solid rgba(201, 163, 90, 0.45);"><img src="{{ asset('assets/images/sisters-course-study.jpg') }}" alt="${c.name}" style="width: 100%; height: 100%; object-fit: cover; display: block;"></div>` : ''}
        <div style="flex: 1; min-width: 220px; display: flex; flex-direction: column; justify-content: center; gap: 10px; font-size: 0.9rem;">
          <div><b>Fee:</b> <span style="background: #064E3B; color: #fff; font-weight: 700; padding: 3px 12px; border-radius: 999px;">${c.feeFull}</span></div>
          <div><b>Duration:</b> ${c.duration}</div>
          <div><b>Classes:</b> ${c.schedule}</div>
          <div><b>Mode:</b> Live Classes + Recordings</div>
          <div><b>Eligibility:</b> ${isSisters ? '<span style="background:#064E3B;color:#fff;padding:2px 12px;border-radius:999px;font-weight:700;">Sisters Only</span>' : c.eligibility}</div>
          <div><b>Certification:</b> Official Sanad Certificate upon Completion</div>
        </div>
      </div>
    </div>

    <div style="margin-bottom: 20px;">
      <span style="display: inline-block; background: #064E3B; color: #FFFFFF; font-weight: 700; font-size: 0.92rem; padding: 8px 18px; border-radius: 999px; margin-bottom: 12px;">
        Course Overview
      </span>
      <div style="background: #FFFFFF; border: 1.5px solid #E5E0D5; border-radius: 14px; padding: 18px 20px; font-size: 0.96rem; line-height: 1.75; color: var(--ink-soft);">
        ${c.long}
      </div>
    </div>

    <div style="background: linear-gradient(90deg, #FAF1DB 0%, #FFFFFF 55%, #F6E6BC 100%); border: 1px solid #E2CFA0; border-radius: 14px; padding: 14px 20px; font-size: 0.92rem; color: #063D2E; font-weight: 600;">
      <strong>Official Sanad Certificate</strong> upon Successful Completion
    </div>
  `;

  document.getElementById("detailLong").innerHTML = html;
  document.getElementById("detailEnquire").onclick = () => {
    showPage("admissions");
    document.getElementById("adCourse").value = c.name;
  };

  showPage("courseDetail");
}

/* 7. Sliders Controller */
function initSlider(root) {
  const track = root.querySelector(".slider-track");
  const prev = root.querySelector(".prev");
  const next = root.querySelector(".next");
  const dots = root.querySelector(".slider-dots");
  let timer = null;

  const step = () => {
    const f = track.children[0];
    return f ? f.getBoundingClientRect().width + 24 : 1;
  };
  const pages = () => {
    const per = Math.max(1, Math.round(track.clientWidth / step()));
    return Math.max(1, track.children.length - per + 1);
  };

  function buildDots() {
    dots.innerHTML = "";
    for (let i = 0; i < pages(); i++) {
      const b = document.createElement("button");
      b.setAttribute("aria-label", "Go to slide " + (i + 1));
      b.onclick = () => {
        track.scrollTo({ left: i * step() });
        restart();
      };
      dots.appendChild(b);
    }
    update();
  }

  function update() {
    const i = Math.min(pages() - 1, Math.round(track.scrollLeft / step()));
    [...dots.children].forEach((d, k) => d.classList.toggle("on", k === i));
    prev.disabled = track.scrollLeft < 4;
    next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
  }

  function go(d) {
    const end = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
    if (d > 0 && end) track.scrollTo({ left: 0 });
    else track.scrollBy({ left: d * step() });
  }

  prev.onclick = () => { go(-1); restart(); };
  next.onclick = () => { go(1); restart(); };
  track.addEventListener("scroll", () => requestAnimationFrame(update), { passive: true });

  function start() {
    if (matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    stop();
    timer = setInterval(() => {
      if (document.getElementById("home").classList.contains("active")) go(1);
    }, 6000);
  }

  function stop() { clearInterval(timer); }
  function restart() { stop(); start(); }

  root.addEventListener("mouseenter", stop);
  root.addEventListener("mouseleave", start);
  window.addEventListener("resize", buildDots);
  buildDots();
  start();
}

/* 8. Toast Notification */
let toastTimer;
function toast(msg) {
  const el = document.getElementById("toastMsg");
  el.textContent = msg;
  el.classList.add("show");
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => el.classList.remove("show"), 3600);
}

/* 9. Pageview Navigation System */
function showPage(id) {
  if (id === "courses") {
    window.location.href = "{{ route('storefront.courses') }}";
    return;
  }
  let targetId = id;
  const isEnquiryJump = (id === "admissions" || id === "contact");
  if (isEnquiryJump) {
    targetId = "about";
  }

  document.querySelectorAll(".pageview").forEach(p => p.classList.remove("active"));
  const page = document.getElementById(targetId) || document.getElementById("home");
  page.classList.add("active");
  const mobileDrawer = document.getElementById("navMobileDrawer");
  if (mobileDrawer) mobileDrawer.classList.remove("open");
  const navToggleBtn = document.getElementById("navToggleBtn");
  if (navToggleBtn) {
    navToggleBtn.classList.remove("open");
    navToggleBtn.setAttribute("aria-expanded", "false");
  }

  if (isEnquiryJump) {
    const formSection = document.getElementById("enquiry-section");
    if (formSection) {
      setTimeout(() => {
        formSection.scrollIntoView({ behavior: "smooth" });
      }, 80);
    }
  } else {
    window.scrollTo({ top: 0, behavior: "smooth" });
  }

  document.querySelectorAll(".navlink-item[data-page], .mobile-navlink[data-page]").forEach(a => {
    const pageVal = a.dataset.page;
    const isActive = pageVal === targetId || (targetId === "courses" && id === "courseDetail");
    a.classList.toggle("active", isActive);
  });
}

/* 10. Global Event Handlers */
document.addEventListener("click", e => {
  // Category nav card click on home -> unified /courses?category=
  const pway = e.target.closest("[data-cat-url]");
  if (pway && pway.dataset.catUrl) {
    window.location.href = pway.dataset.catUrl;
    return;
  }

  // Teacher filter click
  const tf = e.target.closest("[data-tf]");
  if (tf) {
    tFilter = tf.dataset.tf;
    renderTeachers();
    return;
  }

  // Pageview navigation link
  const p = e.target.closest("[data-page]");
  if (p) {
    e.preventDefault();
    showPage(p.dataset.page);
    return;
  }

  // Course details click
  const d = e.target.closest("[data-detail]");
  if (d) {
    detail(d.dataset.detail);
    return;
  }

  // Enquire button click
  const en = e.target.closest("[data-enquire]");
  if (en) {
    showPage("admissions");
    const courseSel = document.getElementById("adCourse");
    if (courseSel) {
      courseSel.value = en.dataset.enquire;
    }
    const subjSel = document.getElementById("adSubject");
    if (subjSel) {
      subjSel.value = "Course Admission Application";
    }
    return;
  }

  // FAQ accordion toggle
  const fq = e.target.closest(".faq-q");
  if (fq) {
    const item = fq.parentElement;
    item.classList.toggle("open");
    fq.querySelector("span").textContent = item.classList.contains("open") ? "−" : "＋";
  }
});

// Mobile menu toggle & drawer
const navToggleBtn = document.getElementById("navToggleBtn");
const navDrawer = document.getElementById("navMobileDrawer");
if (navToggleBtn && navDrawer) {
  navToggleBtn.addEventListener("click", () => {
    const isOpen = navDrawer.classList.toggle("open");
    navToggleBtn.classList.toggle("open", isOpen);
    navToggleBtn.setAttribute("aria-expanded", isOpen ? "true" : "false");
  });

  navDrawer.querySelectorAll("a").forEach(link => {
    link.addEventListener("click", () => {
      navDrawer.classList.remove("open");
      navToggleBtn.classList.remove("open");
      navToggleBtn.setAttribute("aria-expanded", "false");
    });
  });
}

// Admission & Enquiry Form Submit (Auto-saved to Enquiries & Leads database with strict validation)
document.getElementById("admissionForm")?.addEventListener("submit", function(e) {
  e.preventDefault();
  const formEl = e.target;
  const f = new FormData(formEl);
  const name = (f.get("name") || "").trim();
  const email = (f.get("email") || "").trim();
  const phone = (f.get("phone") || "").trim();
  const subject = f.get("subject") || "Admission Enquiry";
  const course = f.get("course") || "General Program";
  const rawMsg = f.get("message") || "Interested in learning more about this course.";
  const fullMessage = `Course: ${course} | Purpose: ${subject} | Preferred Timing: ${f.get("time") || "Flexible"} | Country: ${f.get("country") || "India"}\nNotes: ${rawMsg}`;

  const digits = phone.replace(/\D/g, "");
  const domain = (email.split("@")[1] || "");
  const emailValid = /^[a-zA-Z0-9._%+\-]+@(?:[a-zA-Z0-9-]+\.)+[a-zA-Z]{2,10}$/.test(email)
    && !/^(gmail|yahoo|outlook|hotmail|icloud|protonmail)\.[a-z]{2,4}\.[a-z]{2,4}$/i.test(domain);

  if (name.length < 2) {
    toast("Please enter your full name.");
    return;
  }
  if (!emailValid) {
    toast("Please enter a valid email address (e.g. name@gmail.com).");
    return;
  }
  if (!/^\+?[0-9][0-9\s\-()]{8,19}$/.test(phone) || digits.length < 10 || digits.length > 15) {
    toast("Please enter a valid 10 to 15 digit WhatsApp / phone number.");
    return;
  }

  const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";

  // Store in Enquiries CRM table
  fetch("/api/enquiry/submit", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
      "Accept": "application/json",
      "X-CSRF-TOKEN": csrf
    },
    body: JSON.stringify({
      name: name,
      email: email,
      phone: phone,
      message: fullMessage
    })
  })
  .then(async res => {
    const data = await res.json().catch(() => ({}));
    if (!res.ok || data.success === false) {
      const firstErr = data.errors ? Object.values(data.errors).flat()[0] : null;
      toast(firstErr || data.message || "Please check your email and phone number and try again.");
      return;
    }
    toast(data.message || "Jazakallahu Khair! Your enquiry has been received.");
    formEl.reset();

    // Only log lead after enquiry validation succeeds
    fetch("/api/leads/log", {
      method: "POST",
      headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": csrf
      },
      body: JSON.stringify({
        name: name,
        email: email,
        phone: phone,
        course_name: course,
        source: "web_enquiry",
        notes: subject
      })
    }).catch(() => {});
  })
  .catch(() => {
    toast("Network error while submitting enquiry. Please check your connection and try again.");
  });
});

/* 11. Initial Startup */
const scrollRevealCards = document.querySelectorAll(
  ".pathway-card, .pillar-card, #admissionsHighlights > div"
);
const prefersReducedMotion = window.matchMedia &&
  window.matchMedia("(prefers-reduced-motion: reduce)").matches;

if (scrollRevealCards.length && !prefersReducedMotion && "IntersectionObserver" in window) {
  const scrollRevealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      entry.target.classList.toggle("is-visible", entry.isIntersecting);
    });
  }, { threshold: 0.15 });

  scrollRevealCards.forEach(card => {
    card.classList.add("is-scroll-reveal");
    scrollRevealObserver.observe(card);
  });
}

document.getElementById("year").textContent = new Date().getFullYear();
document.getElementById("homeFaq").innerHTML = faqs.map(f => `
  <div class="faq-item">
    <button class="faq-q">${f[0]} <span>＋</span></button>
    <div class="faq-a">${f[1]}</div>
  </div>
`).join("");

const faqItems = document.querySelectorAll("#homeFaq .faq-item");
if (faqItems.length && !prefersReducedMotion && "IntersectionObserver" in window) {
  const faqRevealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      entry.target.classList.toggle("is-faq-visible", entry.isIntersecting);
    });
  }, { threshold: 0.12 });

  faqItems.forEach(item => {
    item.classList.add("is-faq-reveal");
    faqRevealObserver.observe(item);
  });
}

document.getElementById("homeTeachers").innerHTML = teachers.map(teacherCard).join("");
renderCourses();
renderTeachers();
document.querySelectorAll("[data-slider]").forEach(initSlider);

const facultyCards = document.querySelectorAll("#homeTeachers .teacher-card, #tGrid .teacher-card");
if (facultyCards.length && !prefersReducedMotion && "IntersectionObserver" in window) {
  const facultyRevealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      entry.target.classList.toggle("is-faculty-visible", entry.isIntersecting);
    });
  }, { threshold: 0.15 });

  facultyCards.forEach(card => {
    card.classList.add("is-faculty-reveal");
    facultyRevealObserver.observe(card);
  });
}

const enquiryPanels = document.querySelectorAll("#enquiry-section .contact-grid > div");
if (enquiryPanels.length && !prefersReducedMotion && "IntersectionObserver" in window) {
  const enquiryRevealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      entry.target.classList.toggle("is-enquiry-visible", entry.isIntersecting);
    });
  }, { threshold: 0.1 });

  enquiryPanels.forEach(panel => {
    panel.classList.add("is-enquiry-reveal");
    enquiryRevealObserver.observe(panel);
  });
}

const commitmentCard = document.querySelector("#about .split-layout > .info-card");
if (commitmentCard && !prefersReducedMotion && "IntersectionObserver" in window) {
  const commitmentRevealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      entry.target.classList.toggle("is-commitment-visible", entry.isIntersecting);
    });
  }, { threshold: 0.1 });

  commitmentCard.classList.add("is-commitment-reveal");
  commitmentRevealObserver.observe(commitmentCard);
}

// Deep linking hash support (initial load & live hash changes)
function handleHashRoute() {
  if (location.hash === "#courses") {
    window.location.replace("{{ route('storefront.courses') }}");
  } else if (location.hash && ["#teachers", "#about", "#admissions", "#contact"].includes(location.hash)) {
    showPage(location.hash.slice(1));
  } else {
    showPage("home");
  }
}
handleHashRoute();
window.addEventListener("hashchange", handleHashRoute);
</script>
@auth
  @include('partials.mobile_bottom_nav')
@endauth
@guest
  @include('partials.quick_auth_modal')
@endguest
@include('partials.floating_whatsapp')
@include('partials.pwa_scripts')
</body>
</html>
