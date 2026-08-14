<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $siteSettings['site_name'] ?? 'Web Smartnation Corp' }} — Digital Agency</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap');

  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  :root {
    --bg: #0a0a0a;
    --bg-alt: #111111;
    --surface: #1a1a1a;
    --text: #ffffff;
    --text-muted: #888888;
    --accent: #6366f1;
    --accent-glow: rgba(99, 102, 241, 0.3);
    --border: rgba(255, 255, 255, 0.06);
    --radius: 12px;
    --container: 1280px;
  }

  html {
    scroll-behavior: smooth;
  }

  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background: var(--bg);
    color: var(--text);
    line-height: 1.6;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }

  .nav {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 100;
    padding: 0 40px;
    height: 72px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    background: rgba(10, 10, 10, 0.75);
    border-bottom: 1px solid var(--border);
  }

  .nav-logo {
    font-size: 20px;
    font-weight: 800;
    letter-spacing: -0.5px;
    color: var(--text);
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .nav-logo-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--accent);
    box-shadow: 0 0 12px var(--accent-glow);
  }

  .nav-links {
    display: flex;
    gap: 36px;
    list-style: none;
  }

  .nav-links a {
    color: var(--text-muted);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: color 0.2s;
    letter-spacing: -0.2px;
  }

  .nav-links a:hover {
    color: var(--text);
  }

  .nav-cta {
    background: var(--accent);
    color: var(--text);
    border: none;
    padding: 10px 24px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: box-shadow 0.3s, transform 0.2s;
  }

  .nav-cta:hover {
    box-shadow: 0 0 24px var(--accent-glow);
    transform: translateY(-1px);
  }

  .hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    padding: 120px 40px 80px;
    position: relative;
    overflow: hidden;
  }

  .hero::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -25%;
    width: 100%;
    height: 100%;
    background: radial-gradient(ellipse, var(--accent-glow), transparent 70%);
    opacity: 0.15;
    pointer-events: none;
  }

  .hero-grid {
    max-width: var(--container);
    margin: 0 auto;
    width: 100%;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: center;
    position: relative;
    z-index: 1;
  }

  .hero-tag {
    display: inline-block;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: var(--accent);
    margin-bottom: 24px;
    padding: 6px 16px;
    border-radius: 100px;
    background: rgba(99, 102, 241, 0.1);
    border: 1px solid rgba(99, 102, 241, 0.2);
  }

  .hero h1 {
    font-size: clamp(48px, 6vw, 80px);
    font-weight: 800;
    line-height: 1.05;
    letter-spacing: -2px;
    margin-bottom: 24px;
  }

  .hero h1 span {
    background: linear-gradient(135deg, var(--accent), #a78bfa, #f472b6);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .hero p {
    font-size: 18px;
    color: var(--text-muted);
    max-width: 480px;
    line-height: 1.7;
    margin-bottom: 40px;
  }

  .hero-buttons {
    display: flex;
    gap: 16px;
    align-items: center;
  }

  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 32px;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
    text-decoration: none;
    cursor: pointer;
    border: none;
    transition: all 0.3s;
  }

  .btn-primary {
    background: var(--accent);
    color: var(--text);
  }

  .btn-primary:hover {
    box-shadow: 0 8px 32px var(--accent-glow);
    transform: translateY(-2px);
  }

  .btn-ghost {
    background: transparent;
    color: var(--text);
    border: 1px solid rgba(255, 255, 255, 0.15);
  }

  .btn-ghost:hover {
    border-color: rgba(255, 255, 255, 0.4);
    background: rgba(255, 255, 255, 0.04);
  }

  .hero-visual {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .hero-card {
    width: 100%;
    aspect-ratio: 4/3;
    background: linear-gradient(135deg, var(--surface), #141420);
    border-radius: 24px;
    border: 1px solid var(--border);
    overflow: hidden;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .hero-card-pattern {
    position: absolute;
    inset: 0;
    background:
      radial-gradient(circle at 20% 30%, rgba(99, 102, 241, 0.12), transparent 50%),
      radial-gradient(circle at 80% 70%, rgba(167, 139, 250, 0.08), transparent 50%);
  }

  .hero-card-content {
    position: relative;
    z-index: 1;
    text-align: center;
    padding: 40px;
  }

  .hero-card-stat {
    font-size: 64px;
    font-weight: 900;
    letter-spacing: -3px;
    line-height: 1;
    margin-bottom: 8px;
    background: linear-gradient(180deg, var(--text), rgba(255, 255, 255, 0.5));
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .hero-card-label {
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: var(--text-muted);
  }

  .section {
    padding: 120px 40px;
  }

  .section-container {
    max-width: var(--container);
    margin: 0 auto;
    width: 100%;
  }

  .section-badge {
    display: inline-block;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: var(--accent);
    margin-bottom: 16px;
    padding: 6px 14px;
    border-radius: 6px;
    background: rgba(99, 102, 241, 0.08);
    border: 1px solid rgba(99, 102, 241, 0.15);
  }

  .section-title {
    font-size: clamp(36px, 5vw, 56px);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -1.5px;
    margin-bottom: 16px;
  }

  .section-subtitle {
    font-size: 17px;
    color: var(--text-muted);
    max-width: 560px;
    line-height: 1.7;
    margin-bottom: 60px;
  }

  .about {
    background: var(--bg-alt);
  }

  .about-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: start;
  }

  .about-text p {
    color: var(--text-muted);
    font-size: 16px;
    line-height: 1.8;
    margin-bottom: 20px;
  }

  .about-stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 32px;
    margin-top: 40px;
  }

  .about-stat {
    padding: 28px;
    background: var(--surface);
    border-radius: var(--radius);
    border: 1px solid var(--border);
  }

  .about-stat-num {
    font-size: 40px;
    font-weight: 800;
    letter-spacing: -1.5px;
    line-height: 1;
    margin-bottom: 6px;
    color: var(--accent);
  }

  .about-stat-label {
    font-size: 14px;
    color: var(--text-muted);
  }

  .about-image {
    aspect-ratio: 4/5;
    background: linear-gradient(135deg, var(--surface), #141420);
    border-radius: 24px;
    border: 1px solid var(--border);
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .about-image::before {
    content: '';
    position: absolute;
    inset: -1px;
    border-radius: 24px;
    padding: 1px;
    background: linear-gradient(135deg, rgba(99, 102, 241, 0.4), transparent 60%);
    -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
    -webkit-mask-composite: xor;
    mask-composite: exclude;
    pointer-events: none;
  }

  .about-image-text {
    font-size: 14px;
    text-transform: uppercase;
    letter-spacing: 3px;
    color: var(--text-muted);
    font-weight: 600;
  }

  .services-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 24px;
  }

  .service-card {
    padding: 36px 28px;
    background: var(--surface);
    border-radius: var(--radius);
    border: 1px solid var(--border);
    transition: border-color 0.3s, transform 0.3s;
  }

  .service-card:hover {
    border-color: rgba(99, 102, 241, 0.3);
    transform: translateY(-4px);
  }

  .service-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: rgba(99, 102, 241, 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    font-size: 22px;
  }

  .service-card h3 {
    font-size: 18px;
    font-weight: 700;
    letter-spacing: -0.3px;
    margin-bottom: 10px;
  }

  .service-card p {
    font-size: 14px;
    color: var(--text-muted);
    line-height: 1.7;
    margin-bottom: 20px;
  }

  .service-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .service-list li {
    font-size: 13px;
    color: var(--text-muted);
    padding-left: 16px;
    position: relative;
  }

  .service-list li::before {
    content: '';
    position: absolute;
    left: 0;
    top: 7px;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--accent);
  }

  .portfolio {
    background: var(--bg-alt);
  }

  .portfolio-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    margin-bottom: 60px;
    flex-wrap: wrap;
    gap: 24px;
  }

  .portfolio-header .section-subtitle {
    margin-bottom: 0;
  }

  .portfolio-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }

  .portfolio-item {
    position: relative;
    aspect-ratio: 1;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid var(--border);
    background: var(--surface);
    cursor: pointer;
    transition: border-color 0.3s;
  }

  .portfolio-item:hover {
    border-color: rgba(99, 102, 241, 0.4);
  }

  .portfolio-item-image {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #141420, #1a1a2e);
    position: relative;
  }

  .portfolio-item-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .portfolio-item-image::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 50%, rgba(0, 0, 0, 0.8) 100%);
  }

  .portfolio-item-info {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 28px;
    z-index: 2;
  }

  .portfolio-item-info span {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: var(--accent);
    font-weight: 700;
    display: block;
    margin-bottom: 6px;
  }

  .portfolio-item-info h4 {
    font-size: 20px;
    font-weight: 700;
    letter-spacing: -0.3px;
  }

  .portfolio-featured {
    grid-column: span 2;
    aspect-ratio: auto;
  }

  .testimonials-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }

  .testimonial-card {
    padding: 36px;
    background: var(--surface);
    border-radius: var(--radius);
    border: 1px solid var(--border);
  }

  .testimonial-card .stars {
    color: #f59e0b;
    font-size: 16px;
    letter-spacing: 2px;
    margin-bottom: 20px;
  }

  .testimonial-card blockquote {
    font-size: 15px;
    line-height: 1.7;
    color: var(--text);
    margin-bottom: 24px;
  }

  .testimonial-author {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .testimonial-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent), #a78bfa);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 14px;
  }

  .testimonial-author div strong {
    display: block;
    font-size: 14px;
    font-weight: 600;
  }

  .testimonial-author div small {
    font-size: 12px;
    color: var(--text-muted);
  }

  .stats-banner {
    padding: 80px 40px;
    background: linear-gradient(135deg, var(--surface), #141420);
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
  }

  .stats-banner-grid {
    max-width: var(--container);
    margin: 0 auto;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 40px;
    text-align: center;
  }

  .stats-banner-item .num {
    font-size: clamp(40px, 5vw, 56px);
    font-weight: 900;
    letter-spacing: -2px;
    line-height: 1;
    margin-bottom: 8px;
    background: linear-gradient(135deg, var(--accent), #a78bfa);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  .stats-banner-item .label {
    font-size: 14px;
    color: var(--text-muted);
    font-weight: 500;
  }

  .blog-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }

  .blog-card {
    border-radius: var(--radius);
    overflow: hidden;
    background: var(--surface);
    border: 1px solid var(--border);
    transition: border-color 0.3s, transform 0.3s;
  }

  .blog-card:hover {
    border-color: rgba(99, 102, 241, 0.3);
    transform: translateY(-4px);
  }

  .blog-card-image {
    aspect-ratio: 16/10;
    background: linear-gradient(135deg, #141420, #1a1a2e);
  }

  .blog-card-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .blog-card-body {
    padding: 24px;
  }

  .blog-card-tag {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: var(--accent);
    font-weight: 700;
    margin-bottom: 10px;
    display: block;
  }

  .blog-card h4 {
    font-size: 17px;
    font-weight: 700;
    letter-spacing: -0.3px;
    margin-bottom: 8px;
    line-height: 1.4;
  }

  .blog-card p {
    font-size: 14px;
    color: var(--text-muted);
    line-height: 1.6;
    margin-bottom: 16px;
  }

  .blog-card-date {
    font-size: 12px;
    color: var(--text-muted);
  }

  .cta {
    padding: 120px 40px;
    text-align: center;
    position: relative;
    overflow: hidden;
  }

  .cta::before {
    content: '';
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 600px;
    height: 600px;
    background: radial-gradient(circle, var(--accent-glow), transparent 70%);
    opacity: 0.2;
    pointer-events: none;
  }

  .cta-title {
    font-size: clamp(36px, 5vw, 56px);
    font-weight: 800;
    letter-spacing: -1.5px;
    line-height: 1.1;
    margin-bottom: 16px;
    position: relative;
    z-index: 1;
  }

  .cta p {
    font-size: 17px;
    color: var(--text-muted);
    margin-bottom: 36px;
    position: relative;
    z-index: 1;
  }

  .cta .btn {
    position: relative;
    z-index: 1;
  }

  .footer {
    padding: 80px 40px 40px;
    background: var(--bg-alt);
    border-top: 1px solid var(--border);
  }

  .footer-grid {
    max-width: var(--container);
    margin: 0 auto;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 60px;
    margin-bottom: 60px;
  }

  .footer-brand .nav-logo {
    margin-bottom: 16px;
  }

  .footer-brand p {
    color: var(--text-muted);
    font-size: 14px;
    line-height: 1.7;
    margin-bottom: 24px;
  }

  .footer-socials {
    display: flex;
    gap: 12px;
  }

  .footer-socials a {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    border: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--text-muted);
    text-decoration: none;
    font-size: 14px;
    transition: all 0.2s;
  }

  .footer-socials a:hover {
    border-color: rgba(255, 255, 255, 0.3);
    color: var(--text);
    background: rgba(255, 255, 255, 0.04);
  }

  .footer-col h4 {
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin-bottom: 20px;
    color: var(--text);
    font-weight: 700;
  }

  .footer-links {
    list-style: none;
  }

  .footer-links li {
    margin-bottom: 10px;
  }

  .footer-links a {
    color: var(--text-muted);
    text-decoration: none;
    font-size: 14px;
    transition: color 0.2s;
  }

  .footer-links a:hover {
    color: var(--text);
  }

  .footer-bottom {
    max-width: var(--container);
    margin: 0 auto;
    padding-top: 24px;
    border-top: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
  }

  .footer-bottom p {
    font-size: 13px;
    color: var(--text-muted);
  }

  .footer-bottom-links {
    display: flex;
    gap: 24px;
  }

  .footer-bottom-links a {
    font-size: 13px;
    color: var(--text-muted);
    text-decoration: none;
    transition: color 0.2s;
  }

  .footer-bottom-links a:hover {
    color: var(--text);
  }

  @media (max-width: 1024px) {
    .hero-grid,
    .about-grid {
      grid-template-columns: 1fr;
      gap: 48px;
    }
    .services-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .portfolio-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .portfolio-featured {
      grid-column: span 1;
    }
    .testimonials-grid {
      grid-template-columns: 1fr;
    }
    .blog-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .footer-grid {
      grid-template-columns: 1fr 1fr;
    }
    .stats-banner-grid {
      grid-template-columns: repeat(2, 1fr);
    }
    .nav-links {
      display: none;
    }
  }

  @media (max-width: 640px) {
    .nav {
      padding: 0 20px;
    }
    .hero,
    .section,
    .cta {
      padding: 120px 20px 60px;
    }
    .services-grid {
      grid-template-columns: 1fr;
    }
    .portfolio-grid {
      grid-template-columns: 1fr;
    }
    .blog-grid {
      grid-template-columns: 1fr;
    }
    .footer-grid {
      grid-template-columns: 1fr;
      gap: 40px;
    }
    .stats-banner-grid {
      grid-template-columns: 1fr;
    }
    .hero-buttons {
      flex-direction: column;
      align-items: stretch;
    }
    .hero-buttons .btn {
      justify-content: center;
    }
    .portfolio-header {
      flex-direction: column;
      align-items: flex-start;
    }
  }
</style>
</head>
<body>

  <nav class="nav">
    <a href="#" class="nav-logo">
      <span class="nav-logo-dot"></span>
      {{ $siteSettings['site_name_short'] ?? 'Smartnation' }}
    </a>
    <ul class="nav-links">
      <li><a href="#about">About</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#work">Work</a></li>
      <li><a href="#blog">Blog</a></li>
      <li><a href="#contact">Contact</a></li>
    </ul>
    <button class="nav-cta">Get Started</button>
  </nav>

  <section class="hero">
    <div class="hero-grid">
      <div class="hero-content">
        <div class="hero-tag">Digital Agency</div>
        <h1>{!! $siteSettings['hero_title'] ?? 'We build <span>world-class</span> digital solutions' !!}</h1>
        <p>{{ $siteSettings['hero_description'] ?? 'We help ambitious businesses evolve, scale, and reach the top through strategy, design, and technology.' }}</p>
        <div class="hero-buttons">
          <a href="#work" class="btn btn-primary">View Our Work</a>
          <a href="#contact" class="btn btn-ghost">Let's Talk</a>
        </div>
      </div>
      <div class="hero-visual">
        <div class="hero-card">
          <div class="hero-card-pattern"></div>
          <div class="hero-card-content">
            <div class="hero-card-stat">{{ $siteSettings['hero_stat_value'] ?? '12+' }}</div>
            <div class="hero-card-label">{{ $siteSettings['hero_stat_label'] ?? 'Years of Excellence' }}</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="about section" id="about">
    <div class="section-container">
      <div class="about-grid">
        <div>
          <div class="section-badge">About Us</div>
          <h2 class="section-title">{{ $siteSettings['about_title'] ?? 'We are a team of creators, strategists, and technologists.' }}</h2>
          <div class="about-stats">
            @forelse ($statsBanner as $stat)
              <div class="about-stat">
                <div class="about-stat-num">{{ $stat['value'] }}</div>
                <div class="about-stat-label">{{ $stat['label'] }}</div>
              </div>
            @empty
              <div class="about-stat">
                <div class="about-stat-num">150+</div>
                <div class="about-stat-label">Projects Delivered</div>
              </div>
              <div class="about-stat">
                <div class="about-stat-num">40+</div>
                <div class="about-stat-label">Team Members</div>
              </div>
              <div class="about-stat">
                <div class="about-stat-num">98%</div>
                <div class="about-stat-label">Client Satisfaction</div>
              </div>
              <div class="about-stat">
                <div class="about-stat-num">20+</div>
                <div class="about-stat-label">Countries Reached</div>
              </div>
            @endforelse
          </div>
        </div>
        <div>
          <div class="about-image">
            <span class="about-image-text">Studio Image</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="services">
    <div class="section-container">
      <div class="section-badge">What We Do</div>
      <h2 class="section-title">Areas of expertise</h2>
      <p class="section-subtitle">We offer a full spectrum of digital services to help your business grow and thrive in the modern landscape.</p>

      <div class="services-grid">
        @forelse ($services as $service)
          <div class="service-card">
            <div class="service-icon">{!! $service['icon'] ?? '&#9670;' !!}</div>
            <h3>{{ $service['title'] }}</h3>
            <p>{{ $service['description'] }}</p>
            @if (!empty($service['items']))
              <ul class="service-list">
                @foreach ($service['items'] as $item)
                  <li>{{ $item['name'] }}</li>
                @endforeach
              </ul>
            @endif
          </div>
        @empty
          <div class="service-card">
            <div class="service-icon">&#9670;</div>
            <h3>Strategy</h3>
            <p>We define roadmaps that align your digital presence with your business goals.</p>
            <ul class="service-list">
              <li>Brand Strategy</li>
              <li>Digital Consulting</li>
              <li>Market Research</li>
              <li>Growth Planning</li>
            </ul>
          </div>
          <div class="service-card">
            <div class="service-icon">&#9632;</div>
            <h3>Design</h3>
            <p>We craft beautiful, functional interfaces that delight users and convert visitors.</p>
            <ul class="service-list">
              <li>UI/UX Design</li>
              <li>Brand Identity</li>
              <li>Prototyping</li>
              <li>Design Systems</li>
            </ul>
          </div>
          <div class="service-card">
            <div class="service-icon">&#9650;</div>
            <h3>Development</h3>
            <p>We build robust, scalable web applications using modern technology stacks.</p>
            <ul class="service-list">
              <li>Web Development</li>
              <li>Mobile Apps</li>
              <li>E-Commerce</li>
              <li>API Development</li>
            </ul>
          </div>
          <div class="service-card">
            <div class="service-icon">&#9679;</div>
            <h3>Marketing</h3>
            <p>We drive traffic, generate leads, and grow your revenue with data-driven marketing.</p>
            <ul class="service-list">
              <li>SEO Services</li>
              <li>Paid Media</li>
              <li>Content Marketing</li>
              <li>Analytics</li>
            </ul>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <section class="portfolio section" id="work">
    <div class="section-container">
      <div class="portfolio-header">
        <div>
          <div class="section-badge">Our Work</div>
          <h2 class="section-title">Selected projects</h2>
        </div>
        <p class="section-subtitle">A showcase of our recent work across industries and platforms.</p>
      </div>

      <div class="portfolio-grid">
        @forelse ($portfolios as $portfolio)
          <div class="portfolio-item {{ $portfolio['is_featured'] ? 'portfolio-featured' : '' }}">
            <div class="portfolio-item-image">
              @if (!empty($portfolio['image']))
                <img src="{{ asset('assets/uploads/' . $portfolio['image']) }}" alt="{{ $portfolio['title'] }}">
              @endif
            </div>
            <div class="portfolio-item-info">
              <span>{{ $portfolio['category'] }}</span>
              <h4>{{ $portfolio['title'] }}</h4>
            </div>
          </div>
        @empty
          <div class="portfolio-item portfolio-featured">
            <div class="portfolio-item-image"></div>
            <div class="portfolio-item-info">
              <span>Web Development</span>
              <h4>Fintech Dashboard Redesign</h4>
            </div>
          </div>
          <div class="portfolio-item">
            <div class="portfolio-item-image"></div>
            <div class="portfolio-item-info">
              <span>Brand Identity</span>
              <h4>HealthTech Rebrand</h4>
            </div>
          </div>
          <div class="portfolio-item">
            <div class="portfolio-item-image"></div>
            <div class="portfolio-item-info">
              <span>E-Commerce</span>
              <h4>Luxury Fashion Platform</h4>
            </div>
          </div>
          <div class="portfolio-item">
            <div class="portfolio-item-image"></div>
            <div class="portfolio-item-info">
              <span>Mobile App</span>
              <h4>Fitness Tracking Suite</h4>
            </div>
          </div>
          <div class="portfolio-item">
            <div class="portfolio-item-image"></div>
            <div class="portfolio-item-info">
              <span>SEO & Content</span>
              <h4>SaaS Growth Campaign</h4>
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <div class="stats-banner">
    <div class="stats-banner-grid">
      @forelse ($statsBottom as $stat)
        <div class="stats-banner-item">
          <div class="num">{{ $stat['value'] }}</div>
          <div class="label">{{ $stat['label'] }}</div>
        </div>
      @empty
        <div class="stats-banner-item">
          <div class="num">12+</div>
          <div class="label">Years in Business</div>
        </div>
        <div class="stats-banner-item">
          <div class="num">150+</div>
          <div class="label">Happy Clients</div>
        </div>
        <div class="stats-banner-item">
          <div class="num">200+</div>
          <div class="label">Projects Done</div>
        </div>
        <div class="stats-banner-item">
          <div class="num">40+</div>
          <div class="label">Team Members</div>
        </div>
      @endforelse
    </div>
  </div>

  <section class="section" id="testimonials">
    <div class="section-container">
      <div class="section-badge">Testimonials</div>
      <h2 class="section-title">What our clients say</h2>
      <p class="section-subtitle">We are trusted by over 100 organizations in more than 20 countries.</p>

      <div class="testimonials-grid">
        @forelse ($testimonials as $testimonial)
          <div class="testimonial-card">
            <div class="stars">@for ($i = 0; $i < ($testimonial['rating'] ?? 5); $i++)&#9733;@endfor</div>
            <blockquote>&ldquo;{{ $testimonial['quote'] }}&rdquo;</blockquote>
            <div class="testimonial-author">
              <div class="testimonial-avatar">{{ $testimonial['avatar_initials'] }}</div>
              <div>
                <strong>{{ $testimonial['client_name'] }}</strong>
                <small>{{ $testimonial['client_title'] }}{{ !empty($testimonial['client_company']) ? ', ' . $testimonial['client_company'] : '' }}</small>
              </div>
            </div>
          </div>
        @empty
          <div class="testimonial-card">
            <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <blockquote>&ldquo;Smartnation transformed our digital presence completely. The team understood our vision and executed flawlessly.&rdquo;</blockquote>
            <div class="testimonial-author">
              <div class="testimonial-avatar">JD</div>
              <div>
                <strong>James Delaney</strong>
                <small>CEO, TechVista Inc.</small>
              </div>
            </div>
          </div>
          <div class="testimonial-card">
            <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <blockquote>&ldquo;Their design thinking approach elevated our product beyond what we thought possible. True professionals.&rdquo;</blockquote>
            <div class="testimonial-author">
              <div class="testimonial-avatar">MR</div>
              <div>
                <strong>Maria Reyes</strong>
                <small>Founder, Bloom Health</small>
              </div>
            </div>
          </div>
          <div class="testimonial-card">
            <div class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</div>
            <blockquote>&ldquo;Working with Smartnation felt like an extension of our own team. They delivered on time and on budget.&rdquo;</blockquote>
            <div class="testimonial-author">
              <div class="testimonial-avatar">AK</div>
              <div>
                <strong>Alex Kim</strong>
                <small>CTO, Nova Finance</small>
              </div>
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <section class="section" id="blog" style="background: var(--bg-alt);">
    <div class="section-container">
      <div class="section-badge">Our Blog</div>
      <h2 class="section-title">News &amp; Insights</h2>
      <p class="section-subtitle">Stay updated with the latest trends and ideas in digital strategy.</p>

      <div class="blog-grid">
        @forelse ($blogs as $blog)
          <div class="blog-card">
            <div class="blog-card-image">
              @if (!empty($blog['image']))
                <img src="{{ asset('assets/uploads/' . $blog['image']) }}" alt="{{ $blog['title'] }}">
              @endif
            </div>
            <div class="blog-card-body">
              <span class="blog-card-tag">{{ $blog['tag'] }}</span>
              <h4>{{ $blog['title'] }}</h4>
              <p>{{ $blog['excerpt'] }}</p>
              <span class="blog-card-date">{{ \Carbon\Carbon::parse($blog['published_at'])->format('M d, Y') }}</span>
            </div>
          </div>
        @empty
          <div class="blog-card">
            <div class="blog-card-image"></div>
            <div class="blog-card-body">
              <span class="blog-card-tag">Strategy</span>
              <h4>The future of digital transformation in 2026</h4>
              <p>Exploring how AI and automation are reshaping the way businesses operate.</p>
              <span class="blog-card-date">Jun 15, 2026</span>
            </div>
          </div>
          <div class="blog-card">
            <div class="blog-card-image"></div>
            <div class="blog-card-body">
              <span class="blog-card-tag">Design</span>
              <h4>Why design systems matter more than ever</h4>
              <p>Consistency, speed, and scalability through systematic design thinking.</p>
              <span class="blog-card-date">Jun 8, 2026</span>
            </div>
          </div>
          <div class="blog-card">
            <div class="blog-card-image"></div>
            <div class="blog-card-body">
              <span class="blog-card-tag">Development</span>
              <h4>Building performant web apps at scale</h4>
              <p>Lessons learned from shipping high-traffic applications worldwide.</p>
              <span class="blog-card-date">May 26, 2026</span>
            </div>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <section class="cta" id="contact">
    <h2 class="cta-title">Ready to take action?</h2>
    <p>Let's build something extraordinary together.</p>
    <a href="#" class="btn btn-primary">Get In Touch</a>
  </section>

  <footer class="footer">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="#" class="nav-logo">
          <span class="nav-logo-dot"></span>
          {{ $siteSettings['site_name_short'] ?? 'Smartnation' }}
        </a>
        <p>{{ $siteSettings['footer_description'] ?? 'We build world-class digital solutions that help ambitious businesses evolve, scale, and reach the top.' }}</p>
        <div class="footer-socials">
          <a href="#" aria-label="Twitter">T</a>
          <a href="#" aria-label="LinkedIn">L</a>
          <a href="#" aria-label="Instagram">I</a>
          <a href="#" aria-label="GitHub">G</a>
        </div>
      </div>
      <div class="footer-col">
        <h4>Services</h4>
        <ul class="footer-links">
          @if (!empty($services))
            @foreach ($services as $service)
              <li><a href="#">{{ $service['title'] }}</a></li>
            @endforeach
          @else
            <li><a href="#">Strategy</a></li>
            <li><a href="#">Design</a></li>
            <li><a href="#">Development</a></li>
            <li><a href="#">Marketing</a></li>
          @endif
        </ul>
      </div>
      <div class="footer-col">
        <h4>Company</h4>
        <ul class="footer-links">
          <li><a href="#">About</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Blog</a></li>
          <li><a href="#">Contact</a></li>
          <li><a href="#">Partners</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Contact</h4>
        <ul class="footer-links">
          <li><a href="#">{{ $siteSettings['contact_email'] ?? 'hello@smartnation.corp' }}</a></li>
          <li><a href="#">{{ $siteSettings['contact_phone'] ?? '+1 800 123 4567' }}</a></li>
          <li><a href="#">{{ $siteSettings['contact_address_line1'] ?? '1234 Innovation Blvd.' }}</a></li>
          <li><a href="#">{{ $siteSettings['contact_address_line2'] ?? 'Suite 1500' }}</a></li>
          <li><a href="#">{{ $siteSettings['contact_address_line3'] ?? 'San Francisco, CA 94107' }}</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; Copyright {{ date('Y') }}. {{ $siteSettings['site_name'] ?? 'Web Smartnation Corp' }}. All Rights Reserved.</p>
      <div class="footer-bottom-links">
        <a href="#">Privacy Policy</a>
        <a href="#">Terms of Service</a>
        <a href="#">Cookie Policy</a>
      </div>
    </div>
  </footer>

</body>
</html>
