<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Risesite – Professional Web Development & Design Services</title>
  <meta name="description" content="Affordable websites, web applications, and digital solutions. PHP, JavaScript, Next.js, and eCommerce development."/>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root{
      --bg: #0a0e17;
      --muted: #0f1525;
      --card: #131d32;
      --text: #e8eef5;
      --sub: #9fb3c8;
      --brand: #4f46e5;
      --brand2: #7c3aed;
      --accent: #06b6d4;
      --danger: #f87171;
      --warn: #fbbf24;
      --ok: #34d399;
      --ring: 0 0 0 3px rgba(79, 70, 229, 0.25);
      --gradient: linear-gradient(135deg, var(--brand), var(--brand2));
    }
    *{box-sizing:border-box; margin:0; padding:0;}
    html,body{font-family:'Poppins', sans-serif; background:var(--bg); color:var(--text); line-height:1.6; scroll-behavior:smooth;}
    .container{max-width:1200px; margin:0 auto; padding:0 20px;}
    
    /* Header & Navigation */
    header{position:sticky; top:0; background:rgba(10,14,23,0.95); backdrop-filter:blur(10px); z-index:100; border-bottom:1px solid rgba(255,255,255,0.05);}
    nav{display:flex; align-items:center; justify-content:space-between; padding:16px 0;}
    .brand{display: flex; align-items: center; gap: 10px; font-weight:800; letter-spacing:1px; font-size:28px; background:var(--gradient); -webkit-background-clip:text; background-clip:text; color:transparent;}
    .logo { width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-weight: 800; background: var(--gradient); color: white; border-radius: 8px; }
    .navlinks{display:flex; gap:20px;}
    .btn{display:inline-flex; align-items:center; gap:8px; padding:12px 24px; border-radius:12px; background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1); color:var(--text); transition:all 0.3s ease; font-weight:500;}
    .btn:hover{transform:translateY(-2px); background:rgba(255,255,255,0.1); box-shadow:0 10px 25px rgba(0,0,0,0.2);}
    .btn.primary{background:var(--gradient); border:none; color:white; font-weight:600; box-shadow:0 4px 15px rgba(79, 70, 229, 0.3);}
    .btn.primary:hover{box-shadow:0 8px 25px rgba(79, 70, 229, 0.4); transform:translateY(-2px);}

    /* Mobile menu */
    .mobile-menu-btn { display: none; background: none; border: none; color: var(--text); font-size: 24px; cursor: pointer; }
    .mobile-nav { display: none; position: fixed; top: 0; right: 0; height: 100vh; width: 70%; max-width: 300px; background: var(--muted); z-index: 1000; padding: 80px 30px 30px; transform: translateX(100%); transition: transform 0.3s ease; box-shadow: -5px 0 25px rgba(0,0,0,0.2); }
    .mobile-nav.active { transform: translateX(0); }
    .mobile-nav .navlinks { flex-direction: column; gap: 15px; }
    .mobile-nav .btn { width: 100%; justify-content: center; }
    .close-menu { position: absolute; top: 20px; right: 20px; background: none; border: none; color: var(--text); font-size: 24px; cursor: pointer; }
    .overlay { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.7); z-index: 999; }

    /* Hero Section */
    .hero{padding:100px 0 60px; position:relative; overflow:hidden;}
    .hero::before{content:''; position:absolute; top:-50%; right:-20%; width:600px; height:600px; background:radial-gradient(rgba(79, 70, 229, 0.15), transparent 70%); border-radius:50%; z-index:-1;}
    .hero .grid{display:grid; grid-template-columns:1.2fr .8fr; gap:40px; align-items:center;}
    .badge{display:inline-flex; align-items:center; gap:8px; padding:8px 16px; border-radius:100px; color:var(--accent); background:rgba(6, 182, 212, 0.1); font-size:14px; font-weight:500; margin-bottom:20px;}
    h1{font-size:52px; line-height:1.1; margin:16px 0 20px; font-weight:800;}
    .lead{color:var(--sub); font-size:18px; margin-bottom:30px; max-width:90%;}
    .hero-btns{display:flex; gap:16px; margin-top:30px; flex-wrap:wrap;}
    
    /* Cards */
    .cards{display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:24px; margin:40px 0;}
    .card{background:var(--card); border:1px solid rgba(255,255,255,0.08); border-radius:20px; padding:30px; transition:transform 0.3s ease, box-shadow 0.3s ease; position:relative; overflow:hidden;}
    .card::before{content:''; position:absolute; top:0; left:0; width:100%; height:4px; background:var(--gradient);}
    .card:hover{transform:translateY(-5px); box-shadow:0 15px 30px rgba(0,0,0,0.2);}
    .card h3{font-size:22px; margin:0 0 15px; font-weight:700;}
    .price{font-size:32px; font-weight:800; margin:15px 0; background:var(--gradient); -webkit-background-clip:text; background-clip:text; color:transparent;}
    .features{color:#b8c9db; font-size:15px; line-height:1.6; list-style:none;}
    .features li{margin-bottom:10px; position:relative; padding-left:24px;}
    .features li::before{content:'✓'; color:var(--brand); position:absolute; left:0; font-weight:bold;}
    
    /* Sections */
    .section{padding:80px 0; position:relative;}
    .section-title{font-size:36px; text-align:center; margin-bottom:20px; font-weight:800;}
    .section-subtitle{color:var(--sub); text-align:center; max-width:700px; margin:0 auto 50px; font-size:18px;}
    
    /* KPIs */
    .kpis{display:grid; grid-template-columns:repeat(4, 1fr); gap:20px; margin-top:40px;}
    .kpi{background:var(--card); border:1px solid rgba(255,255,255,0.08); border-radius:16px; padding:25px; text-align:center; transition:transform 0.3s ease;}
    .kpi:hover{transform:translateY(-3px);}
    .kpi .n{font-size:36px; font-weight:800; margin-bottom:10px; background:var(--gradient); -webkit-background-clip:text; background-clip:text; color:transparent;}
    
    /* Portfolio */
    .portfolio{display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:20px;}
    .shot{aspect-ratio:16/10; background:#101828; border:1px solid rgba(255,255,255,0.1); border-radius:14px; display:flex; align-items:center; justify-content:center; color:#7ea0bd; overflow:hidden; position:relative;}
    .shot::before{content:''; position:absolute; width:100%; height:100%; background:var(--gradient); opacity:0; transition:opacity 0.3s ease; z-index:1;}
    .shot:hover::before{opacity:0.2;}
    .shot i{font-size:40px; z-index:2;}
    
    /* Services */
    .services-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; margin-top: 40px; }
    .service-card { background: var(--card); border-radius: 16px; padding: 30px; border: 1px solid rgba(255,255,255,0.08); transition: all 0.3s ease; }
    .service-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
    .service-card h3 { font-size: 22px; margin-bottom: 15px; display: flex; align-items: center; gap: 10px; }
    .service-icon { width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; background: var(--gradient); border-radius: 12px; margin-bottom: 15px; }
    
    /* Work Showcase */
    .showcase { margin-top: 60px; }
    .showcase-item { background: var(--card); border-radius: 16px; overflow: hidden; margin-bottom: 30px; border: 1px solid rgba(255,255,255,0.08); }
    .showcase-header { padding: 20px; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; justify-content: space-between; align-items: center; }
    .showcase-content { display: grid; grid-template-columns: 1fr 1fr; gap: 0; }
    .showcase-image { height: 300px; overflow: hidden; position: relative; }
    .showcase-image img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
    .showcase-image:hover img { transform: scale(1.05); }
    .showcase-details { padding: 25px; }
    .tech-badge { display: inline-block; padding: 5px 12px; background: rgba(79, 70, 229, 0.2); color: var(--brand); border-radius: 20px; font-size: 12px; margin-right: 8px; margin-bottom: 8px; }
    .visit-btn { display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background: var(--gradient); color: white; border-radius: 8px; text-decoration: none; font-weight: 500; margin-top: 15px; transition: all 0.3s ease; }
    .visit-btn:hover { transform: translateY(-2px); box-shadow: 0 5px 15px rgba(79, 70, 229, 0.4); }
    
    /* Form */
    form{display:grid; gap:20px; background:var(--card); padding:40px; border-radius:20px; border:1px solid rgba(255,255,255,0.08);}
    input,select,textarea{width:100%; padding:16px 18px; background:rgba(0,0,0,0.2); border:1px solid rgba(255,255,255,0.1); border-radius:12px; color:var(--text); font-family:inherit; font-size:16px; transition:all 0.3s ease;}
    input:focus,select:focus,textarea:focus{outline:none; box-shadow:var(--ring); border-color:var(--brand); background:rgba(0,0,0,0.3);}
    .row{display:grid; grid-template-columns:1fr 1fr; gap:20px;}
    label{display:block; margin-bottom:8px; font-weight:500;}
    .alert{padding:16px 18px; border-radius:12px; border:1px solid transparent; margin-bottom:20px; font-weight:500;}
    .alert.success{background:rgba(52, 211, 153, 0.1); border-color:rgba(52, 211, 153, 0.3); color:#a7f3d0;}
    .alert.error{background:rgba(248, 113, 113, 0.1); border-color:rgba(248, 113, 113, 0.3); color:#fecaca;}
    .alert.warning{background:rgba(251, 191, 36, 0.1); border-color:rgba(251, 191, 36, 0.3); color:#fef3c7;}
    
    /* Footer */
    footer{padding:60px 0 30px; color:#85a2bb; background:var(--muted);}
    .foot{display:flex; justify-content:space-between; gap:30px; flex-wrap:wrap;}
    .social-links{display:flex; gap:15px; margin-top:20px;}
    .social-links a{display:flex; align-items:center; justify-content:center; width:40px; height:40px; border-radius:50%; background:rgba(255,255,255,0.05); transition:all 0.3s ease;}
    .social-links a:hover{background:var(--gradient); transform:translateY(-3px);}
    
    /* Animations */
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .fade-in{animation: fadeIn 0.8s ease forwards;}
    
    /* Responsive */
    @media (max-width: 1024px){
      h1{font-size:42px;}
      .hero .grid{grid-template-columns:1fr; gap:50px;}
      .kpis{grid-template-columns:repeat(2, 1fr);}
      .showcase-content { grid-template-columns: 1fr; }
      .foot { flex-direction: column; gap: 40px; }
    }
    @media (max-width: 768px){
      h1{font-size:36px;}
      .navlinks{display:none;}
      .mobile-menu-btn { display: block; }
      .row{grid-template-columns:1fr;}
      .cards, .portfolio, .services-grid{grid-template-columns:1fr;}
      .kpis{grid-template-columns:1fr;}
      .section-title{font-size:30px;}
      .hero { padding: 80px 0 40px; }
      .section { padding: 60px 0; }
      .hero-btns { flex-direction: column; }
      .hero-btns .btn { width: 100%; justify-content: center; }
      .showcase-header { flex-direction: column; align-items: flex-start; gap: 15px; }
      .showcase-details { padding: 20px; }
      form { padding: 25px; }
      .lead { max-width: 100%; }
      footer { padding: 40px 0 20px; }
    }
    @media (max-width: 480px){
      h1{font-size:32px;}
      .section-title { font-size: 26px; }
      .section-subtitle { font-size: 16px; }
      .badge { font-size: 12px; }
      .card, .service-card { padding: 20px; }
      .kpi { padding: 20px; }
      .kpi .n { font-size: 28px; }
      .service-icon { width: 40px; height: 40px; }
      .brand { font-size: 22px; }
      .logo { width: 35px; height: 35px; }
      .hero::before { width: 300px; height: 300px; top: -30%; right: -50%; }
    }
  </style>
</head>
<body>
  <div class="overlay" id="overlay"></div>
  <header>
    <div class="container">
      <nav>
        <div >
          <div >
            <img src="image/logo.png" style="width:250px; height:65px;" alt="Risesite Logo" />
          </div>
          <!-- <span>Risesite</span> -->
        </div>
        <div class="navlinks">
          <a class="btn" href="#services"><i class="fas fa-code"></i> Services</a>
          <a class="btn" href="#work"><i class="fas fa-briefcase"></i> Work</a>
          <a class="btn" href="#contact"><i class="fas fa-envelope"></i> Contact</a>
          <a class="btn primary" href="#contact"><i class="fas fa-paper-plane"></i> Get a Quote</a>
        </div>
        <button class="mobile-menu-btn" id="menuBtn">
          <i class="fas fa-bars"></i>
        </button>
      </nav>
    </div>
  </header>

  <div class="mobile-nav" id="mobileNav">
    <button class="close-menu" id="closeMenu">
      <i class="fas fa-times"></i>
    </button>
    <div class="navlinks">
      <a class="btn" href="#services" onclick="closeMobileMenu()"><i class="fas fa-code"></i> Services</a>
      <a class="btn" href="#work" onclick="closeMobileMenu()"><i class="fas fa-briefcase"></i> Work</a>
      <a class="btn" href="#contact" onclick="closeMobileMenu()"><i class="fas fa-envelope"></i> Contact</a>
      <a class="btn primary" href="#contact" onclick="closeMobileMenu()"><i class="fas fa-paper-plane"></i> Get a Quote</a>
    </div>
  </div>

  <section class="hero">
    <div class="container">
      <div class="grid">
        <div>
          <span class="badge"><i class="fas fa-bolt"></i> Fast • Affordable • Professional</span>
          <h1>Smart Websites & Web Apps</h1>
          <p class="lead">Professional web development services with a focus on quality, performance, and client satisfaction. From simple static sites to complex eCommerce solutions.</p>
          <div class="hero-btns">
            <a class="btn primary" href="#contact"><i class="fas fa-calendar-check"></i> Start Your Project</a>
            <a class="btn" href="#work"><i class="fas fa-briefcase"></i> View My Work</a>
          </div>
        </div>
        <div>
          <div class="kpis">
            <div class="kpi fade-in"><div class="n">50+</div><div>Projects Completed</div></div>
            <div class="kpi fade-in"><div class="n">100%</div><div>Client Satisfaction</div></div>
            <div class="kpi fade-in"><div class="n">24h</div><div>Support Response</div></div>
            <div class="kpi fade-in"><div class="n">5+</div><div>Years Experience</div></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="services">
    <div class="container">
      <h2 class="section-title">My Services</h2>
      <p class="section-subtitle">Comprehensive web development solutions tailored to your needs and budget</p>
      
      <div class="services-grid">
        <div class="service-card fade-in">
          <div class="service-icon">
            <i class="fas fa-file-code"></i>
          </div>
          <h3>Static Website</h3>
          <div class="price">₹1,000</div>
          <ul class="features">
            <li>HTML, CSS & JavaScript</li>
            <li>Fully Responsive Design</li>
            <li>Contact Form with PHP Mail</li>
            <li>Basic SEO Optimization</li>
            <li>Fast Loading & Performance</li>
            <li>Delivery in 3-5 days</li>
          </ul>
        </div>
        
        <div class="service-card fade-in">
          <div class="service-icon">
            <i class="fas fa-cogs"></i>
          </div>
          <h3>Dynamic Website</h3>
          <div class="price">₹3,000</div>
          <ul class="features">
            <li>Custom Admin Panel</li>
            <li>Dynamic Blog/News Section</li>
            <li>Content Management System</li>
            <li>User Authentication</li>
            <li>Database Integration</li>
            <li>Advanced SEO Setup</li>
          </ul>
        </div>
        
        <div class="service-card fade-in">
          <div class="service-icon">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <h3>eCommerce Website</h3>
          <div class="price">₹10,000</div>
          <ul class="features">
            <li>Product Catalog & Categories</li>
            <li>Shopping Cart Functionality</li>
            <li>Payment Gateway Integration</li>
            <li>Order Management System</li>
            <li>Admin Dashboard</li>
            <li>Inventory Management</li>
          </ul>
        </div>
        
        <div class="service-card fade-in">
          <div class="service-icon">
            <i class="fab fa-react"></i>
          </div>
          <h3>Next.js Website</h3>
          <div class="price">₹4,000</div>
          <ul class="features">
            <li>Modern React Framework</li>
            <li>Server-Side Rendering</li>
            <li>Excellent SEO Performance</li>
            <li>Fast Page Load Times</li>
            <li>API Routes</li>
            <li>Modern Development Practices</li>
          </ul>
        </div>
        
        <div class="service-card fade-in">
          <div class="service-icon">
            <i class="fas fa-bug"></i>
          </div>
          <h3>Error Fixing & Maintenance</h3>
          <div class="price">₹500/hour</div>
          <ul class="features">
            <li>Bug Fixing & Troubleshooting</li>
            <li>Performance Optimization</li>
            <li>Security Updates</li>
            <li>Feature Additions</li>
            <li>Code Review & Refactoring</li>
            <li>Ongoing Support</li>
          </ul>
        </div>
        
        <div class="service-card fade-in">
          <div class="service-icon">
            <i class="fas fa-mobile-alt"></i>
          </div>
          <h3>Website Redesign</h3>
          <div class="price">₹2,500</div>
          <ul class="features">
            <li>Modern UI/UX Design</li>
            <li>Mobile Responsive Improvement</li>
            <li>Content Reorganization</li>
            <li>Performance Enhancement</li>
            <li>Brand Consistency</li>
            <li>SEO Improvements</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="work">
    <div class="container">
      <h2 class="section-title">My Portfolio</h2>
      <p class="section-subtitle">Check out some of my recent projects across different technologies and industries</p>
      
      <div class="showcase">
        <!-- Second Sight Foundation -->
        <div class="showcase-item fade-in">
          <div class="showcase-header">
            <h3>Second Sight Foundation</h3>
            <div>
              <span class="tech-badge">PHP</span>
              <span class="tech-badge">MySQL</span>
              <span class="tech-badge">eCommerce</span>
            </div>
          </div>
          <div class="showcase-content">
            <div class="showcase-image">
              <img src="image/1.png" alt="Second Sight Foundation">
            </div>
            <div class="showcase-details">
              <p>A complete eCommerce platform for a foundation offering spiritual courses and resources.</p>
              <p><strong>Features:</strong> Product catalog, shopping cart, user accounts, payment processing, course management system.</p>
              <a href="https://secondsightfoundation.com/" target="_blank" class="visit-btn">
                <i class="fas fa-external-link-alt"></i> Visit Website
              </a>
            </div>
          </div>
        </div>
        
        <!-- Breaking News LLC -->
        <div class="showcase-item fade-in">
          <div class="showcase-header">
            <h3>Breaking News LLC</h3>
            <div>
              <span class="tech-badge">Next.js</span>
              <span class="tech-badge">React</span>
              <span class="tech-badge">News API</span>
            </div>
          </div>
          <div class="showcase-content">
            <div class="showcase-image">
              <img src="image/2.png" alt="Breaking News LLC">
            </div>
            <div class="showcase-details">
              <p>A modern news portal with real-time updates, category filtering, and responsive design.</p>
              <p><strong>Features:</strong> Dynamic content loading, category filters, search functionality, admin panel for content management.</p>
              <a href="https://breakingnews.llc/" target="_blank" class="visit-btn">
                <i class="fas fa-external-link-alt"></i> Visit Website
              </a>
            </div>
          </div>
        </div>
        
        <!-- Best Movies 4U -->
        <div class="showcase-item fade-in">
          <div class="showcase-header">
            <h3>Best Movies 4U</h3>
            <div>
              <span class="tech-badge">PHP</span>
              <span class="tech-badge">JavaScript</span>
              <span class="tech-badge">Movie DB API</span>
            </div>
          </div>
          <div class="showcase-content">
            <div class="showcase-image">
              <img src="image/3.png" alt="Best Movies 4U">
            </div>
            <div class="showcase-details">
              <p>A movie database and review platform with user ratings and recommendations.</p>
              <p><strong>Features:</strong> Movie catalog, user reviews, rating system, search and filter options, responsive design.</p>
              <a href="http://bestmovies4u.net/" target="_blank" class="visit-btn">
                <i class="fas fa-external-link-alt"></i> Visit Website
              </a>
            </div>
          </div>
        </div>
        
        <!-- Flighys.io -->
        <div class="showcase-item fade-in">
          <div class="showcase-header">
            <h3>Flighys.io</h3>
            <div>
              <span class="tech-badge">React</span>
              <span class="tech-badge">Node.js</span>
              <span class="tech-badge">Travel API</span>
            </div>
          </div>
          <div class="showcase-content">
            <div class="showcase-image">
              <img src="image/4.png" alt="Flighys.io">
            </div>
            <div class="showcase-details">
              <p>A flight booking platform with real-time pricing, seat selection, and booking management.</p>
              <p><strong>Features:</strong> Flight search, booking system, user accounts, payment processing, email notifications.</p>
              <a href="https://flighys.io/" target="_blank" class="visit-btn">
                <i class="fas fa-external-link-alt"></i> Visit Website
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="contact">
    <div class="container">
      <h2 class="section-title">Get In Touch</h2>
      <p class="section-subtitle">Interested in working together? Let's discuss your project requirements</p>

      <form id="quoteForm" method="post" action="#contact" novalidate>
        <input type="text" name="website" autocomplete="off" style="display:none" tabindex="-1" aria-hidden="true" />
        <div class="row">
          <div>
            <label for="name">Full Name</label>
            <input id="name" name="name" placeholder="Your name" required />
          </div>
          <div>
            <label for="email">Email Address</label>
            <input id="email" name="email" type="email" placeholder="you@email.com" required />
          </div>
        </div>
        <div class="row">
          <div>
            <label for="phone">Phone Number</label>
            <input id="phone" name="phone" placeholder="Your phone number" />
          </div>
          <div>
            <label for="service">Service Needed</label>
            <select id="service" name="service">
              <option>Static Website (₹1,000)</option>
              <option>Dynamic Website (₹3,000)</option>
              <option>eCommerce Website (₹10,000)</option>
              <option>Next.js Website (₹4,000)</option>
              <option>Error Fixing & Maintenance</option>
              <option>Website Redesign (₹2,500)</option>
              <option>Other</option>
            </select>
          </div>
        </div>
        <div>
          <label for="message">Project Details</label>
          <textarea id="message" name="message" rows="5" placeholder="Tell us about your project requirements and goals..." required></textarea>
        </div>
        <button class="btn primary" type="submit"><i class="fas fa-paper-plane"></i> Send Message</button>
      </form>
    </div>
  </section>

  <footer>
    <div class="container">
      <div class="foot">
        <div>
          <div >
            <div >
              <img src="image/logo.png" style="width:250px; height:95px;" alt="Risesite Logo" />
            </div>
            <!-- <span>Risesite</span> -->
          </div>
          <p>Professional web design and development services to help your business grow online.</p>
          <div class="social-links">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
        <div>
          <h3>Contact Info</h3>
          <p><i class="fas fa-envelope"></i> info@risesite.com</p>
          <p><i class="fas fa-phone"></i> +91 1234567890</p>
          <p><i class="fas fa-map-marker-alt"></i> India</p>
        </div>
        <div>
          <h3>Services</h3>
          <p>Static Websites</p>
          <p>Dynamic Websites</p>
          <p>eCommerce Solutions</p>
          <p>Next.js Development</p>
        </div>
      </div>
      <div style="text-align:center; margin-top:40px; padding-top:20px; border-top:1px solid rgba(255,255,255,0.1);">
        &copy; 2023 Risesite. All rights reserved. • <a href="#" style="color:var(--accent);">Privacy Policy</a>
      </div>
    </div>
  </footer>

  <script>
    // Mobile menu functionality
    const menuBtn = document.getElementById('menuBtn');
    const closeMenu = document.getElementById('closeMenu');
    const mobileNav = document.getElementById('mobileNav');
    const overlay = document.getElementById('overlay');
    
    function openMobileMenu() {
      mobileNav.classList.add('active');
      overlay.style.display = 'block';
      document.body.style.overflow = 'hidden';
    }
    
    function closeMobileMenu() {
      mobileNav.classList.remove('active');
      overlay.style.display = 'none';
      document.body.style.overflow = 'auto';
    }
    
    menuBtn.addEventListener('click', openMobileMenu);
    closeMenu.addEventListener('click', closeMobileMenu);
    overlay.addEventListener('click', closeMobileMenu);
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(a=>{
      a.addEventListener('click',e=>{
        const id = a.getAttribute('href');
        const el = document.querySelector(id);
        if(el && id !== '#'){ 
          e.preventDefault(); 
          closeMobileMenu();
          el.scrollIntoView({behavior:'smooth'}); 
        }
      });
    });

    // Basic client-side validation
    const f = document.getElementById('quoteForm');
    f?.addEventListener('submit', (e)=>{
      const name = f.name.value.trim();
      const email = f.email.value.trim();
      const message = f.message.value.trim();
      if(!name || !email || !message){
        e.preventDefault();
        alert('Please fill in all required fields: Name, Email and Message.');
      }
    });

    // Add fade-in animation to elements when they enter viewport
    const observerOptions = {
      root: null,
      rootMargin: '0px',
      threshold: 0.1
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('fade-in');
        }
      });
    }, observerOptions);

    document.querySelectorAll('.service-card, .kpi, .showcase-item').forEach(el => {
      observer.observe(el);
    });
  </script>
</body>
</html>