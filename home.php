<?php
require_once __DIR__ . '/includes/bootstrap.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Lebaladna — Empowering Communities Through Digital Surveys</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;900&family=DM+Sans:wght@300;400;500;600&family=Syne:wght@700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg:        #080f1a;
      --bg2:       #0d1824;
      --bg3:       #111f2e;
      --cyan:      #00d4e8;
      --cyan2:     #00b5c8;
      --green:     #00e676;
      --green2:    #00c45e;
      --gold:      #f0c060;
      --white:     #f0f4f8;
      --muted:     #7a8fa6;
      --border:    rgba(0,212,232,0.15);
      --glass:     rgba(13,24,36,0.85);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--bg);
      color: var(--white);
      overflow-x: hidden;
      line-height: 1.7;
    }
    a { text-decoration: none; color: inherit; }
    img { display: block; max-width: 100%; }

    .navbar {
      position: fixed;
      top: 0; left: 0; right: 0;
      z-index: 999;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 18px 48px;
      transition: all 0.4s ease;
    }

    .navbar.scrolled {
      background: rgba(8,15,26,0.92);
      backdrop-filter: blur(20px);
      padding: 12px 48px;
      border-bottom: 1px solid var(--border);
    }

    .nav-logo {
      display: flex;
      align-items: center;
      gap: 12px;
      font-family: 'Syne', sans-serif;
      font-weight: 800;
      font-size: 20px;
      letter-spacing: 0.06em;
      color: var(--cyan);
    }

    .nav-logo-icon {
      width: 40px; height: 40px;
      background: linear-gradient(135deg, var(--cyan), var(--green));
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 20px;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 36px;
      list-style: none;
    }

    .nav-links a {
      font-size: 14px;
      font-weight: 500;
      color: rgba(240,244,248,0.75);
      transition: color 0.3s;
      letter-spacing: 0.03em;
    }
    .nav-links a:hover { color: var(--cyan); }

    .nav-cta {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .btn-nav-outline {
      padding: 9px 22px;
      border: 1px solid var(--border);
      border-radius: 8px;
      font-size: 14px;
      font-weight: 600;
      color: var(--white);
      transition: all 0.3s;
      font-family: 'DM Sans', sans-serif;
    }
    .btn-nav-outline:hover { border-color: var(--cyan); color: var(--cyan); }

    .btn-nav-primary {
      padding: 9px 22px;
      background: linear-gradient(135deg, var(--cyan), var(--cyan2));
      border: none;
      border-radius: 8px;
      font-size: 14px;
      font-weight: 700;
      color: #080f1a;
      cursor: pointer;
      transition: all 0.3s;
      font-family: 'DM Sans', sans-serif;
    }
    .btn-nav-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,212,232,0.3); }

    .hamburger-btn {
      display: none;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      background: none;
      border: none;
      padding: 6px;
    }
    .hamburger-btn span {
      display: block; width: 24px; height: 2px;
      background: var(--white); border-radius: 2px;
      transition: all 0.3s;
    }

    .hero {
      position: relative;
      height: 100vh;
      min-height: 680px;
      overflow: hidden;
    }

    .slides {
      position: absolute;
      inset: 0;
      display: flex;
      transition: none;
    }

    .slide {
      position: absolute;
      inset: 0;
      opacity: 0;
      transition: opacity 1.2s ease;
    }

    .slide.active { opacity: 1; }

    .slide img {
      width: 100%; height: 100%;
      object-fit: cover;
      filter: brightness(0.38) saturate(0.9);
      transform: scale(1.05);
      transition: transform 6s ease;
    }

    .slide.active img { transform: scale(1); }

    .slide::after {
      content: '';
      position: absolute;
      inset: 0;
      background:
        linear-gradient(to right, rgba(8,15,26,0.85) 40%, transparent 100%),
        linear-gradient(to top, rgba(8,15,26,0.7) 0%, transparent 50%);
    }

    .hero-content {
      position: absolute;
      inset: 0;
      z-index: 10;
      display: flex;
      flex-direction: column;
      justify-content: center;
      padding: 0 8% 0 8%;
      max-width: 860px;
    }

    .hero-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      background: rgba(0,212,232,0.1);
      border: 1px solid var(--border);
      border-radius: 99px;
      padding: 6px 16px;
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--cyan);
      margin-bottom: 28px;
      width: fit-content;
      animation: fadeUp 0.8s ease 0.2s both;
    }

    .hero-eyebrow::before {
      content: '';
      width: 8px; height: 8px;
      border-radius: 50%;
      background: var(--green);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0%,100% { opacity: 1; transform: scale(1); }
      50%      { opacity: 0.5; transform: scale(1.4); }
    }

    .hero-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(42px, 6vw, 80px);
      font-weight: 900;
      line-height: 1.08;
      margin-bottom: 24px;
      animation: fadeUp 0.8s ease 0.4s both;
    }

    .hero-title .line-accent { color: var(--cyan); }
    .hero-title .line-gold   { color: var(--gold); }

    .hero-subtitle {
      font-size: 18px;
      font-weight: 400;
      color: rgba(240,244,248,0.75);
      max-width: 520px;
      margin-bottom: 44px;
      line-height: 1.7;
      animation: fadeUp 0.8s ease 0.6s both;
    }

    .hero-actions {
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
      animation: fadeUp 0.8s ease 0.8s both;
    }

    .btn-hero-primary {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 15px 34px;
      background: linear-gradient(135deg, var(--cyan), var(--green));
      border-radius: 10px;
      font-size: 16px;
      font-weight: 700;
      color: #080f1a;
      transition: all 0.3s;
      font-family: 'DM Sans', sans-serif;
    }
    .btn-hero-primary:hover { transform: translateY(-3px); box-shadow: 0 12px 40px rgba(0,212,232,0.4); }

    .btn-hero-outline {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 15px 34px;
      border: 1.5px solid rgba(240,244,248,0.3);
      border-radius: 10px;
      font-size: 16px;
      font-weight: 600;
      color: var(--white);
      transition: all 0.3s;
      font-family: 'DM Sans', sans-serif;
    }
    .btn-hero-outline:hover { border-color: var(--cyan); color: var(--cyan); }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(30px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .slide-indicators {
      position: absolute;
      bottom: 48px;
      left: 8%;
      z-index: 10;
      display: flex;
      gap: 10px;
      animation: fadeUp 0.8s ease 1s both;
    }

    .dot {
      width: 8px; height: 8px;
      border-radius: 99px;
      background: rgba(240,244,248,0.3);
      cursor: pointer;
      transition: all 0.4s ease;
      border: none;
    }
    .dot.active {
      background: var(--cyan);
      width: 28px;
    }

    .slide-counter {
      position: absolute;
      bottom: 52px;
      right: 8%;
      z-index: 10;
      font-size: 13px;
      color: rgba(240,244,248,0.5);
      font-weight: 600;
      letter-spacing: 0.08em;
    }
    .slide-counter span { color: var(--cyan); font-size: 20px; }

    .slide-arrow {
      position: absolute;
      top: 50%;
      transform: translateY(-50%);
      z-index: 10;
      width: 50px; height: 50px;
      background: rgba(0,212,232,0.1);
      border: 1px solid var(--border);
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      cursor: pointer;
      transition: all 0.3s;
      font-size: 18px;
      color: var(--white);
      backdrop-filter: blur(10px);
    }
    .slide-arrow:hover { background: rgba(0,212,232,0.25); }
    .slide-arrow.prev { left: 3%; }
    .slide-arrow.next { right: 3%; }

    .scroll-hint {
      position: absolute;
      bottom: 28px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 10;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      font-size: 11px;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: rgba(240,244,248,0.35);
    }

    .scroll-mouse {
      width: 22px; height: 34px;
      border: 1.5px solid rgba(240,244,248,0.25);
      border-radius: 11px;
      position: relative;
    }
    .scroll-mouse::after {
      content: '';
      position: absolute;
      top: 6px; left: 50%;
      transform: translateX(-50%);
      width: 3px; height: 6px;
      background: var(--cyan);
      border-radius: 2px;
      animation: scrollDown 2s infinite;
    }
    @keyframes scrollDown {
      0%   { opacity: 1; top: 6px; }
      100% { opacity: 0; top: 18px; }
    }

    .stats-bar {
      background: var(--bg2);
      border-top: 1px solid var(--border);
      border-bottom: 1px solid var(--border);
      padding: 28px 0;
    }

    .stats-bar-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 48px;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 0;
    }

    .stat-item {
      text-align: center;
      padding: 12px 24px;
      position: relative;
    }

    .stat-item:not(:last-child)::after {
      content: '';
      position: absolute;
      right: 0; top: 20%; bottom: 20%;
      width: 1px;
      background: var(--border);
    }

    .stat-num {
      font-family: 'Syne', sans-serif;
      font-size: 36px;
      font-weight: 800;
      background: linear-gradient(135deg, var(--cyan), var(--green));
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      line-height: 1.1;
    }

    .stat-lbl {
      font-size: 13px;
      color: var(--muted);
      margin-top: 4px;
      font-weight: 500;
    }

    section { padding: 100px 0; }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 48px;
    }

    .section-tag {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--cyan);
      margin-bottom: 16px;
    }
    .section-tag::before { content: ''; width: 24px; height: 2px; background: var(--cyan); }

    .section-title {
      font-family: 'Playfair Display', serif;
      font-size: clamp(32px, 4vw, 52px);
      font-weight: 700;
      line-height: 1.15;
      margin-bottom: 18px;
    }

    .section-title .accent { color: var(--cyan); }

    .section-subtitle {
      font-size: 16px;
      color: var(--muted);
      max-width: 560px;
      line-height: 1.8;
    }

    .about-section { background: var(--bg); }

    .about-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      align-items: center;
    }

    .about-images {
      position: relative;
      height: 520px;
    }

    .about-img-main {
      position: absolute;
      top: 0; left: 0;
      width: 75%;
      height: 78%;
      object-fit: cover;
      border-radius: 16px;
      box-shadow: 0 24px 64px rgba(0,0,0,0.5);
    }

    .about-img-sub {
      position: absolute;
      bottom: 0; right: 0;
      width: 58%;
      height: 52%;
      object-fit: cover;
      border-radius: 16px;
      border: 4px solid var(--bg);
      box-shadow: 0 16px 48px rgba(0,0,0,0.5);
    }

    .about-badge {
      position: absolute;
      top: 48%;
      right: 28%;
      background: linear-gradient(135deg, var(--cyan), var(--green));
      color: #080f1a;
      border-radius: 12px;
      padding: 16px 20px;
      text-align: center;
      font-weight: 700;
      box-shadow: 0 8px 32px rgba(0,212,232,0.4);
      z-index: 10;
    }

    .about-badge-num { font-family: 'Syne', sans-serif; font-size: 28px; font-weight: 800; line-height: 1; }
    .about-badge-lbl { font-size: 11px; font-weight: 600; margin-top: 4px; }

    .about-text .section-tag { margin-top: 0; }

    .about-text p {
      font-size: 16px;
      color: rgba(240,244,248,0.75);
      margin-bottom: 20px;
      line-height: 1.8;
    }

    .about-features {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-top: 36px;
    }

    .about-feature {
      display: flex;
      align-items: flex-start;
      gap: 14px;
      padding: 18px;
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: 12px;
      transition: all 0.3s;
    }

    .about-feature:hover {
      border-color: rgba(0,212,232,0.35);
      transform: translateY(-2px);
    }

    .feature-icon {
      width: 40px; height: 40px;
      background: rgba(0,212,232,0.1);
      border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 18px;
      flex-shrink: 0;
    }

    .feature-title { font-size: 14px; font-weight: 700; margin-bottom: 4px; }
    .feature-desc  { font-size: 12px; color: var(--muted); line-height: 1.5; }

    .how-section {
      background: var(--bg2);
      position: relative;
      overflow: hidden;
    }

    .how-section::before {
      content: '';
      position: absolute;
      top: -200px; right: -200px;
      width: 600px; height: 600px;
      background: radial-gradient(circle, rgba(0,212,232,0.06) 0%, transparent 70%);
      pointer-events: none;
    }

    .how-header { text-align: center; margin-bottom: 72px; }
    .how-header .section-subtitle { margin: 0 auto; }

    .steps-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 2px;
      position: relative;
    }

    .steps-grid::before {
      content: '';
      position: absolute;
      top: 52px;
      left: calc(16.66% + 28px);
      right: calc(16.66% + 28px);
      height: 2px;
      background: linear-gradient(90deg, var(--cyan), var(--green), var(--cyan));
      z-index: 0;
    }

    .step-card {
      background: var(--bg3);
      border: 1px solid var(--border);
      border-radius: 16px;
      padding: 36px 28px;
      text-align: center;
      position: relative;
      z-index: 1;
      transition: all 0.3s;
      margin: 0 12px;
    }

    .step-card:hover {
      border-color: rgba(0,212,232,0.4);
      transform: translateY(-6px);
      box-shadow: 0 16px 48px rgba(0,0,0,0.4);
    }

    .step-num {
      width: 60px; height: 60px;
      background: linear-gradient(135deg, var(--cyan), var(--green));
      border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
      font-family: 'Syne', sans-serif;
      font-size: 22px;
      font-weight: 800;
      color: #080f1a;
      margin: 0 auto 24px;
      box-shadow: 0 8px 24px rgba(0,212,232,0.3);
    }

    .step-title {
      font-family: 'Playfair Display', serif;
      font-size: 20px;
      font-weight: 700;
      margin-bottom: 12px;
    }

    .step-desc {
      font-size: 14px;
      color: var(--muted);
      line-height: 1.7;
    }

    .roles-section { background: var(--bg); }

    .roles-header { text-align: center; margin-bottom: 64px; }
    .roles-header .section-subtitle { margin: 0 auto; }

    .roles-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .role-card {
      background: var(--bg2);
      border: 1px solid var(--border);
      border-radius: 20px;
      padding: 44px 36px;
      position: relative;
      overflow: hidden;
      transition: all 0.35s;
    }

    .role-card::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--cyan), var(--green));
      transform: scaleX(0);
      transition: transform 0.4s ease;
      transform-origin: left;
    }

    .role-card:hover { transform: translateY(-8px); border-color: rgba(0,212,232,0.3); box-shadow: 0 24px 64px rgba(0,0,0,0.5); }
    .role-card:hover::before { transform: scaleX(1); }

    .role-icon {
      width: 70px; height: 70px;
      border-radius: 18px;
      display: flex; align-items: center; justify-content: center;
      font-size: 30px;
      margin-bottom: 28px;
    }

    .role-icon.admin   { background: rgba(0,212,232,0.12); }
    .role-icon.member  { background: rgba(0,230,118,0.12); }
    .role-icon.analyst { background: rgba(240,192,96,0.12); }

    .role-title {
      font-family: 'Syne', sans-serif;
      font-size: 22px;
      font-weight: 800;
      margin-bottom: 8px;
    }

    .role-tag {
      display: inline-block;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      padding: 3px 10px;
      border-radius: 99px;
      margin-bottom: 18px;
    }

    .role-tag.admin   { background: rgba(0,212,232,0.12); color: var(--cyan); }
    .role-tag.member  { background: rgba(0,230,118,0.12); color: var(--green); }
    .role-tag.analyst { background: rgba(240,192,96,0.12); color: var(--gold); }

    .role-desc {
      font-size: 14px;
      color: var(--muted);
      line-height: 1.75;
      margin-bottom: 28px;
    }

    .role-perms {
      list-style: none;
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .role-perms li {
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 13px;
      color: rgba(240,244,248,0.8);
    }

    .perm-dot {
      width: 6px; height: 6px;
      border-radius: 50%;
      flex-shrink: 0;
    }

    .admin .perm-dot   { background: var(--cyan); }
    .member .perm-dot  { background: var(--green); }
    .analyst .perm-dot { background: var(--gold); }

    .mission-section {
      background: var(--bg2);
      position: relative;
      overflow: hidden;
    }

    .mission-section::after {
      content: '';
      position: absolute;
      bottom: -150px; left: -150px;
      width: 500px; height: 500px;
      background: radial-gradient(circle, rgba(0,230,118,0.05) 0%, transparent 70%);
    }

    .mission-inner {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 80px;
      align-items: center;
    }

    .mission-img-wrap {
      position: relative;
      border-radius: 20px;
      overflow: hidden;
      height: 460px;
    }

    .mission-img-wrap img {
      width: 100%; height: 100%;
      object-fit: cover;
      filter: brightness(0.7) saturate(0.85);
      transition: transform 0.6s ease;
    }
    .mission-img-wrap:hover img { transform: scale(1.04); }

    .mission-img-wrap::after {
      content: '';
      position: absolute;
      inset: 0;
      background: linear-gradient(to top, rgba(8,15,26,0.7) 0%, transparent 60%);
    }

    .mission-quote {
      position: absolute;
      bottom: 28px; left: 28px; right: 28px;
      z-index: 10;
      font-family: 'Playfair Display', serif;
      font-size: 18px;
      font-style: italic;
      color: rgba(240,244,248,0.9);
      line-height: 1.6;
    }

    .mission-quote::before { content: '"'; font-size: 48px; color: var(--cyan); line-height: 0; vertical-align: -20px; margin-right: 6px; }

    .mission-content p {
      font-size: 16px;
      color: rgba(240,244,248,0.72);
      line-height: 1.85;
      margin-bottom: 20px;
    }

    .values-list {
      margin-top: 36px;
      display: flex;
      flex-direction: column;
      gap: 14px;
    }

    .value-item {
      display: flex;
      align-items: center;
      gap: 16px;
      padding: 16px 20px;
      background: var(--bg3);
      border-radius: 12px;
      border-left: 3px solid var(--cyan);
      transition: all 0.3s;
    }
    .value-item:hover { background: rgba(0,212,232,0.06); }

    .value-emoji { font-size: 22px; flex-shrink: 0; }
    .value-name  { font-weight: 700; font-size: 14px; margin-bottom: 2px; }
    .value-text  { font-size: 12px; color: var(--muted); }

    .cta-section {
      background: var(--bg);
      padding: 80px 0;
    }

    .cta-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 48px;
    }

    .cta-card {
      background: linear-gradient(135deg, rgba(0,212,232,0.08) 0%, rgba(0,230,118,0.06) 100%);
      border: 1px solid var(--border);
      border-radius: 28px;
      padding: 72px 80px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }

    .cta-card::before {
      content: '';
      position: absolute;
      top: -80px; left: 50%;
      transform: translateX(-50%);
      width: 400px; height: 400px;
      background: radial-gradient(circle, rgba(0,212,232,0.08) 0%, transparent 70%);
    }

    .cta-card h2 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(28px, 4vw, 48px);
      font-weight: 800;
      margin-bottom: 16px;
      position: relative;
    }

    .cta-card p {
      font-size: 16px;
      color: var(--muted);
      max-width: 480px;
      margin: 0 auto 44px;
      line-height: 1.8;
      position: relative;
    }

    .cta-buttons {
      display: flex;
      gap: 16px;
      justify-content: center;
      flex-wrap: wrap;
      position: relative;
    }

    .btn-cta-primary {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 16px 40px;
      background: linear-gradient(135deg, var(--cyan), var(--green));
      border-radius: 12px;
      font-size: 16px;
      font-weight: 700;
      color: #080f1a;
      font-family: 'DM Sans', sans-serif;
      transition: all 0.3s;
    }
    .btn-cta-primary:hover { transform: translateY(-3px); box-shadow: 0 12px 40px rgba(0,212,232,0.35); }

    .btn-cta-outline {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 16px 40px;
      border: 1.5px solid rgba(240,244,248,0.25);
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      color: var(--white);
      font-family: 'DM Sans', sans-serif;
      transition: all 0.3s;
    }
    .btn-cta-outline:hover { border-color: var(--cyan); color: var(--cyan); }

    footer {
      background: var(--bg2);
      border-top: 1px solid var(--border);
      padding: 60px 0 28px;
    }

    .footer-inner {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 48px;
    }

    .footer-grid {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr;
      gap: 48px;
      margin-bottom: 48px;
    }

    .footer-brand .nav-logo { margin-bottom: 16px; font-size: 18px; }
    .footer-brand p { font-size: 14px; color: var(--muted); line-height: 1.75; max-width: 260px; }

    .footer-col h4 {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--white);
      margin-bottom: 20px;
    }

    .footer-links {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .footer-links a {
      font-size: 14px;
      color: var(--muted);
      transition: color 0.2s;
    }
    .footer-links a:hover { color: var(--cyan); }

    .footer-bottom {
      padding-top: 24px;
      border-top: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 12px;
    }

    .footer-bottom p { font-size: 13px; color: var(--muted); }
    .footer-bottom span { color: var(--cyan); }

    .mobile-menu {
      display: none;
      position: fixed;
      inset: 0;
      z-index: 998;
      background: rgba(8,15,26,0.97);
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 32px;
      backdrop-filter: blur(20px);
    }

    .mobile-menu.open { display: flex; }

    .mobile-menu a {
      font-family: 'Playfair Display', serif;
      font-size: 28px;
      font-weight: 700;
      color: var(--white);
      transition: color 0.3s;
    }
    .mobile-menu a:hover { color: var(--cyan); }

    .mobile-close {
      position: absolute;
      top: 24px; right: 24px;
      background: none; border: none;
      color: var(--white); font-size: 28px;
      cursor: pointer;
    }

    .reveal {
      opacity: 0;
      transform: translateY(40px);
      transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.visible {
      opacity: 1;
      transform: translateY(0);
    }
    .reveal-delay-1 { transition-delay: 0.1s; }
    .reveal-delay-2 { transition-delay: 0.2s; }
    .reveal-delay-3 { transition-delay: 0.3s; }
    .reveal-delay-4 { transition-delay: 0.4s; }

    @media (max-width: 1024px) {
      .about-grid, .mission-inner { grid-template-columns: 1fr; gap: 48px; }
      .about-images { height: 380px; }
      .roles-grid, .steps-grid { grid-template-columns: 1fr; gap: 24px; }
      .steps-grid::before { display: none; }
      .footer-grid { grid-template-columns: 1fr 1fr; }
    }

    @media (max-width: 768px) {
      .navbar { padding: 16px 24px; }
      .navbar.scrolled { padding: 12px 24px; }
      .nav-links, .nav-cta { display: none; }
      .hamburger-btn { display: flex; }
      .container { padding: 0 24px; }
      .stats-bar-inner { grid-template-columns: 1fr 1fr; padding: 0 24px; }
      .stat-item:nth-child(2)::after, .stat-item:nth-child(4)::after { display: none; }
      .cta-card { padding: 48px 28px; }
      .footer-grid { grid-template-columns: 1fr; gap: 32px; }
      section { padding: 72px 0; }
      .slide-arrow { display: none; }
      .about-features { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

<nav class="navbar" id="navbar">
  <a href="index.php" class="nav-logo">
    <div class="nav-logo-icon">⚡</div>
    LEBALADNA
  </a>
  <ul class="nav-links">
    <li><a href="#about">About</a></li>
    <li><a href="#how-it-works">How It Works</a></li>
    <li><a href="#roles">Our Roles</a></li>
    <li><a href="#mission">Our Mission</a></li>
  </ul>
  <div class="nav-cta">
    <a href="login.php"    class="btn-nav-outline">Sign In</a>
    <a href="register.php" class="btn-nav-primary">Get Started</a>
  </div>
  <button class="hamburger-btn" onclick="openMobileMenu()" aria-label="Menu">
    <span></span><span></span><span></span>
  </button>
</nav>

<div class="mobile-menu" id="mobileMenu">
  <button class="mobile-close" onclick="closeMobileMenu()">✕</button>
  <a href="#about"        onclick="closeMobileMenu()">About</a>
  <a href="#how-it-works" onclick="closeMobileMenu()">How It Works</a>
  <a href="#roles"        onclick="closeMobileMenu()">Roles</a>
  <a href="#mission"      onclick="closeMobileMenu()">Mission</a>
  <a href="login.php"    style="color:var(--cyan)"   >Sign In</a>
  <a href="register.php" style="color:var(--green)"  >Get Started</a>
</div>

<section class="hero">
  <div class="slides" id="slides">

    <div class="slide active" id="slide-0">
      <img
        src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=1600&q=80"
        alt="Children receiving help from charity"
        loading="eager"
      >
    </div>

    <div class="slide" id="slide-1">
      <img
        src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=1600&q=80"
        alt="Community volunteers working together"
        loading="lazy"
      >
    </div>

    <div class="slide" id="slide-2">
      <img
        src="https://images.unsplash.com/photo-1542810634-71277d95dcbb?w=1600&q=80"
        alt="Food distribution charity event"
        loading="lazy"
      >
    </div>

    <div class="slide" id="slide-3">
      <img
        src="https://images.unsplash.com/photo-1532629345422-7515f3d16bb6?w=1600&q=80"
        alt="Hands together in community support"
        loading="lazy"
      >
    </div>

    <div class="slide" id="slide-4">
      <img
        src="https://images.unsplash.com/photo-1509099836639-18ba1795216d?w=1600&q=80"
        alt="Volunteers in the field helping families"
        loading="lazy"
      >
    </div>
  </div>

  <div class="hero-content">
    <div class="hero-eyebrow">Charity Survey Platform</div>
    <h1 class="hero-title">
      <span class="line-accent">Empowering</span><br>
      Communities<br>
      <span class="line-gold">Through Data</span>
    </h1>
    <p class="hero-subtitle">
      Lebaladna replaces paper-based charity surveys with a smart digital platform —
      helping us serve our communities better through accurate data and real-time insights.
    </p>
    <div class="hero-actions">
      <a href="register.php" class="btn-hero-primary">
        ✦ Join the Platform
      </a>
      <a href="login.php" class="btn-hero-outline">
        Sign In →
      </a>
    </div>
  </div>

  <button class="slide-arrow prev" onclick="changeSlide(-1)" aria-label="Previous slide">‹</button>
  <button class="slide-arrow next" onclick="changeSlide(1)"  aria-label="Next slide">›</button>

  <div class="slide-indicators" id="indicators">
    <button class="dot active" onclick="goToSlide(0)"></button>
    <button class="dot"        onclick="goToSlide(1)"></button>
    <button class="dot"        onclick="goToSlide(2)"></button>
    <button class="dot"        onclick="goToSlide(3)"></button>
    <button class="dot"        onclick="goToSlide(4)"></button>
  </div>

  <div class="slide-counter">
    <span id="slideNum">1</span> / 5
  </div>

  <div class="scroll-hint">
    <div class="scroll-mouse"></div>
    Scroll
  </div>
</section>

<div class="stats-bar">
  <div class="stats-bar-inner">
    <div class="stat-item reveal">
      <div class="stat-num" data-target="42850" data-suffix="">42,850</div>
      <div class="stat-lbl">Survey Entries Collected</div>
    </div>
    <div class="stat-item reveal reveal-delay-1">
      <div class="stat-num">92.4%</div>
      <div class="stat-lbl">Completion Rate</div>
    </div>
    <div class="stat-item reveal reveal-delay-2">
      <div class="stat-num">3</div>
      <div class="stat-lbl">User Roles Supported</div>
    </div>
    <div class="stat-item reveal reveal-delay-3">
      <div class="stat-num">100%</div>
      <div class="stat-lbl">Paper-Free Operations</div>
    </div>
  </div>
</div>

<section class="about-section" id="about">
  <div class="container">
    <div class="about-grid">

      <div class="about-images reveal">
        <img
          class="about-img-main"
          src="https://images.unsplash.com/photo-1600880292203-757bb62b4baf?w=800&q=80"
          alt="Lebaladna team members conducting a community survey"
        >
        <img
          class="about-img-sub"
          src="https://images.unsplash.com/photo-1593113616828-6f22bca04804?w=600&q=80"
          alt="Community members filling digital survey"
        >
        <div class="about-badge">
          <div class="about-badge-num">10+</div>
          <div class="about-badge-lbl">Years Serving</div>
        </div>
      </div>

      <div class="about-text reveal reveal-delay-2">
        <div class="section-tag">About Lebaladna</div>
        <h2 class="section-title">
          A Charity Built on <span class="accent">Listening</span> to Communities
        </h2>
        <p>
          Lebaladna is a non-profit charity organization dedicated to improving the lives
          of community members across Egypt. For over a decade, we have delivered food,
          healthcare, education, and employment support programs directly to those in need.
        </p>
        <p>
          Our Survey Helper platform digitizes the way we collect community data —
          replacing slow, error-prone paper forms with a fast, secure, and intelligent
          digital survey system accessible from any device.
        </p>

        <div class="about-features">
          <div class="about-feature">
            <div class="feature-icon">📋</div>
            <div>
              <div class="feature-title">Digital Surveys</div>
              <div class="feature-desc">7 question types, drag-and-drop builder</div>
            </div>
          </div>
          <div class="about-feature">
            <div class="feature-icon">📊</div>
            <div>
              <div class="feature-title">Live Analytics</div>
              <div class="feature-desc">Real-time charts and completion stats</div>
            </div>
          </div>
          <div class="about-feature">
            <div class="feature-icon">🔒</div>
            <div>
              <div class="feature-title">Secure & Private</div>
              <div class="feature-desc">Role-based access, encrypted passwords</div>
            </div>
          </div>
          <div class="about-feature">
            <div class="feature-icon">📱</div>
            <div>
              <div class="feature-title">Mobile-Friendly</div>
              <div class="feature-desc">Works on any phone, tablet, or desktop</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="how-section" id="how-it-works">
  <div class="container">
    <div class="how-header reveal">
      <div class="section-tag">How It Works</div>
      <h2 class="section-title">Three Simple Steps to <span class="accent">Better Data</span></h2>
      <p class="section-subtitle">
        From creating a survey to exporting the final report — the entire process takes minutes, not days.
      </p>
    </div>
    <div class="steps-grid">
      <div class="step-card reveal">
        <div class="step-num">1</div>
        <h3 class="step-title">Admin Creates a Survey</h3>
        <p class="step-desc">
          The Admin builds a digital survey using our drag-and-drop question builder.
          Surveys can include multiple question types, required fields, and are assigned
          directly to specific community members.
        </p>
      </div>
      <div class="step-card reveal reveal-delay-2">
        <div class="step-num">2</div>
        <h3 class="step-title">Members Fill It In</h3>
        <p class="step-desc">
          Assigned members receive their surveys on any device. A guided multi-step wizard
          walks them through each question. Drafts are automatically saved so no progress
          is ever lost.
        </p>
      </div>
      <div class="step-card reveal reveal-delay-4">
        <div class="step-num">3</div>
        <h3 class="step-title">Analysts Review & Export</h3>
        <p class="step-desc">
          Data Analysts view beautiful interactive charts showing response distributions,
          completion rates, and trends. Reports can be exported as CSV or PDF with a
          single click.
        </p>
      </div>
    </div>
  </div>
</section>

<section class="roles-section" id="roles">
  <div class="container">
    <div class="roles-header reveal">
      <div class="section-tag">User Roles</div>
      <h2 class="section-title">One Platform, <span class="accent">Three Roles</span></h2>
      <p class="section-subtitle">
        Every user gets a personalized experience tailored to their responsibilities within Lebaladna.
      </p>
    </div>
    <div class="roles-grid">

      <div class="role-card reveal">
        <div class="role-icon admin">👨‍💼</div>
        <h3 class="role-title">Administrator</h3>
        <span class="role-tag admin">Full Control</span>
        <p class="role-desc">
          Admins manage the entire platform — creating surveys, assigning them to members,
          managing user accounts, and monitoring all system activity through detailed logs.
        </p>
        <ul class="role-perms admin">
          <li><span class="perm-dot"></span> Create, edit & publish surveys</li>
          <li><span class="perm-dot"></span> Manage user accounts & roles</li>
          <li><span class="perm-dot"></span> View activity audit logs</li>
          <li><span class="perm-dot"></span> Assign surveys to members</li>
          <li><span class="perm-dot"></span> Open & close survey windows</li>
        </ul>
      </div>

      <div class="role-card reveal reveal-delay-2">
        <div class="role-icon member">🤝</div>
        <h3 class="role-title">Community Member</h3>
        <span class="role-tag member">Survey Participant</span>
        <p class="role-desc">
          Members are community participants who receive and complete assigned surveys.
          The simple wizard interface requires no technical knowledge — accessible from
          any mobile phone or computer.
        </p>
        <ul class="role-perms member">
          <li><span class="perm-dot"></span> View assigned surveys</li>
          <li><span class="perm-dot"></span> Fill surveys step-by-step</li>
          <li><span class="perm-dot"></span> Auto-save drafts anytime</li>
          <li><span class="perm-dot"></span> Track completion progress</li>
          <li><span class="perm-dot"></span> Submit responses securely</li>
        </ul>
      </div>

      <div class="role-card reveal reveal-delay-4">
        <div class="role-icon analyst">📊</div>
        <h3 class="role-title">Data Analyst</h3>
        <span class="role-tag analyst">Insights & Reports</span>
        <p class="role-desc">
          Analysts transform raw survey data into actionable insights using interactive
          charts and detailed reports. Export data in CSV or PDF format to share with
          decision makers.
        </p>
        <ul class="role-perms analyst">
          <li><span class="perm-dot"></span> View interactive analytics</li>
          <li><span class="perm-dot"></span> Bar, pie & doughnut charts</li>
          <li><span class="perm-dot"></span> Filter & compare responses</li>
          <li><span class="perm-dot"></span> Export to CSV & PDF</li>
          <li><span class="perm-dot"></span> Monitor completion rates</li>
        </ul>
      </div>

    </div>
  </div>
</section>

<section class="mission-section" id="mission">
  <div class="container">
    <div class="mission-inner">

      <div class="mission-img-wrap reveal">
        <img
          src="https://images.unsplash.com/photo-1521791136064-7986c2920216?w=900&q=80"
          alt="Lebaladna volunteers working with community"
        >
        <div class="mission-quote">
          Every survey response is a voice from the community — our job is to listen.
        </div>
      </div>

      <div class="mission-content reveal reveal-delay-2">
        <div class="section-tag">Our Mission</div>
        <h2 class="section-title">
          Technology in <span class="accent">Service</span> of Humanity
        </h2>
        <p>
          At Lebaladna, we believe that data is the foundation of effective charity work.
          When we understand the real needs of our community, we can allocate resources
          more effectively and make a deeper, more lasting impact.
        </p>
        <p>
          Our survey platform was built with one goal: to make it as easy as possible
          for every community member to have their voice heard — regardless of their
          technical background or device.
        </p>

        <div class="values-list">
          <div class="value-item">
            <div class="value-emoji">❤️</div>
            <div>
              <div class="value-name">Compassion First</div>
              <div class="value-text">Every feature is designed with community members in mind</div>
            </div>
          </div>
          <div class="value-item">
            <div class="value-emoji">🔒</div>
            <div>
              <div class="value-name">Privacy & Security</div>
              <div class="value-text">All data is encrypted and protected with industry standards</div>
            </div>
          </div>
          <div class="value-item">
            <div class="value-emoji">📈</div>
            <div>
              <div class="value-name">Data-Driven Impact</div>
              <div class="value-text">Real-time analytics help us make better decisions faster</div>
            </div>
          </div>
          <div class="value-item">
            <div class="value-emoji">🌍</div>
            <div>
              <div class="value-name">Inclusive Access</div>
              <div class="value-text">Mobile-first design ensures everyone can participate</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="cta-inner">
    <div class="cta-card reveal">
      <h2>Ready to Make a <span style="color:var(--cyan)">Difference?</span></h2>
      <p>
        Join the Lebaladna Survey Helper platform and help us collect the community data
        that drives real, positive change.
      </p>
      <div class="cta-buttons">
        <a href="register.php" class="btn-cta-primary">✦ Create Your Account</a>
        <a href="login.php"    class="btn-cta-outline">Sign In to Dashboard →</a>
      </div>
    </div>
  </div>
</section>

<footer>
  <div class="footer-inner">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="nav-logo">
          <div class="nav-logo-icon" style="width:34px;height:34px;font-size:16px">⚡</div>
          LEBALADNA
        </div>
        <p>A digital survey management platform for Lebaladna charity organization — turning community voices into actionable data.</p>
      </div>
      <div class="footer-col">
        <h4>Platform</h4>
        <div class="footer-links">
          <a href="#about">About</a>
          <a href="#how-it-works">How It Works</a>
          <a href="#roles">User Roles</a>
          <a href="#mission">Our Mission</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Access</h4>
        <div class="footer-links">
          <a href="login.php">Sign In</a>
          <a href="register.php">Register</a>
          <a href="forgot-password.php">Reset Password</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Dashboards</h4>
        <div class="footer-links">
          <a href="admin/dashboard.php">Admin Panel</a>
          <a href="member/dashboard.php">Member Portal</a>
          <a href="analyst/dashboard.php">Analytics</a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2026 <span>Lebaladna</span>. Built for CS244 — MSA University.</p>
      <p>Made with <span>❤</span> to serve the community.</p>
    </div>
  </div>
</footer>

<script>
  const navbar = document.getElementById('navbar');
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 60);
  });

  let currentSlide  = 0;
  const totalSlides = 5;
  let autoplayTimer;

  function goToSlide(n) {
    document.getElementById(`slide-${currentSlide}`).classList.remove('active');
    document.querySelectorAll('.dot')[currentSlide].classList.remove('active');
    currentSlide = (n + totalSlides) % totalSlides;
    document.getElementById(`slide-${currentSlide}`).classList.add('active');
    document.querySelectorAll('.dot')[currentSlide].classList.add('active');
    document.getElementById('slideNum').textContent = currentSlide + 1;
  }

  function changeSlide(dir) {
    clearInterval(autoplayTimer);
    goToSlide(currentSlide + dir);
    startAutoplay();
  }

  function startAutoplay() {
    autoplayTimer = setInterval(() => goToSlide(currentSlide + 1), 5500);
  }

  startAutoplay();

  document.querySelector('.hero').addEventListener('mouseenter', () => clearInterval(autoplayTimer));
  document.querySelector('.hero').addEventListener('mouseleave', startAutoplay);

  document.addEventListener('keydown', e => {
    if (e.key === 'ArrowLeft')  changeSlide(-1);
    if (e.key === 'ArrowRight') changeSlide(1);
  });

  let touchStartX = 0;
  document.querySelector('.hero').addEventListener('touchstart', e => { touchStartX = e.touches[0].clientX; });
  document.querySelector('.hero').addEventListener('touchend', e => {
    const diff = touchStartX - e.changedTouches[0].clientX;
    if (Math.abs(diff) > 50) changeSlide(diff > 0 ? 1 : -1);
  });

  function openMobileMenu()  { document.getElementById('mobileMenu').classList.add('open'); document.body.style.overflow='hidden'; }
  function closeMobileMenu() { document.getElementById('mobileMenu').classList.remove('open'); document.body.style.overflow=''; }

  const observer = new IntersectionObserver(entries => {
    entries.forEach(el => {
      if (el.isIntersecting) { el.target.classList.add('visible'); observer.unobserve(el.target); }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
</script>
</body>
</html>
