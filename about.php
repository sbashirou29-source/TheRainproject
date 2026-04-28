<?php
require_once 'confi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Apex Digital Homefinders</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --brand: #00BFFF;
            --accent: #218D30;
            --muted: #6B7280;
            --card: #87CEEB;
            --bg: #fff7f7;
            --sky: #0ea5e9;
            --violet: #70369D;
            --indigo: #4B369D;
            --rainbow-orange: #FFA500;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg);
            color: #333;
            line-height: 1.6;
             padding-top: 80px; 
        }

        /* Header */
       header {
    position: fixed; /* Changed from sticky to fixed */
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
    background: var(--sky);
    color: white;
    padding: 20px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}


/* Header Container */

.header-inner {
display: flex;
align-items: center;
justify-content: space-between;
padding: 12px 20px;
width: 100%;
gap: 16px;
}
/* Ensure full width on all screen sizes */
@media (min-width: 769px) {
.header-inner {
padding: 12px 40px; /* More padding on larger screens */
}
.nav.hidden {
  display: flex !important;
  position: static !important;
  left: auto !important;
  top: auto !important;
  width: auto !important;
  height: auto !important;
  background: transparent !important;
  padding: 0 !important;
  gap: 18px !important;
  box-shadow: none !important;
  border-right: none !important;
}
}
/* Brand */
.brand { display: flex; align-items: center; gap: 12px; }
.brand img { width: 44px; height: 44px; border-radius: 8px; object-fit: cover; }
.brand-name { font-weight: 800; color: var(--bg); }
.brand-tagline { font-size: 13px; color: var(--bg); }
/* Nav */
.nav { display: flex; gap: 18px; align-items: center; }
.nav a {
color: var(--bg);
text-decoration: none;
font-weight: 600;
padding: 8px 6px;
position: relative;
border-radius: 4px;
}
.nav a:hover { color: var(--bg); opacity: 0.95; }
.nav a.active::after {
content: '';
position: absolute;
left: 6px;
right: 6px;
bottom: -6px;
height: 3px;
background: var(--bg);
opacity: 0.18;
border-radius: 3px;
box-shadow: 0 2px 8px rgba(0,0,0,0.08);
}
/* CTA Button */
.cta-btn {
background: var(--accent);
color: var(--card);
padding: 10px 20px;
border-radius: 25px;
font-weight: 800;
text-decoration: none;
display: flex;
align-items: center;
gap: 8px;
font-size: 14px;
transition: transform .2s, box-shadow .2s;
box-shadow: 0 4px 10px rgba(0,0,0,0.1);
}
.cta-btn:hover {
transform: translateY(-3px); }
/* Mobile Toggle */
.menu-toggle {
display: none;
background: none;
border: none;
color: white;
font-size: 1.5rem;
cursor: pointer;
}
.hidden {
display: none !important;
}
.active {
display: flex !important;
}
/* ===== RESPONSIVE: MOBILE (<= 768px) ===== */
@media (max-width: 768px) {
.menu-toggle {
display: inline-flex !important;
align-items: center;
gap: 8px;
}

.nav {
position: fixed !important;
left: -100% !important;
top: 0 !important;
width: 300px !important;
max-width: 85vw !important;
height: 100vh !important;
background: var(--indigo) !important;
flex-direction: column !important;
padding: 80px 24px 20px !important;
gap: 12px !important;
z-index: 10001 !important;
transition: left 0.4s cubic-bezier(0.4, 0, 0.2, 1) !important;
box-shadow: 4px 0 20px rgba(0, 0, 0, 0.4) !important;
overflow-y: auto !important;
backdrop-filter: blur(10px) !important;
border-right: 1px solid rgba(255, 255, 255, 0.1) !important;
}

.nav.active {
left: 0 !important;
display: flex !important;
z-index: 10002 !important;
}

.nav.hidden {
left: -100% !important;
display: none !important;
}

.nav a {
padding: 14px 16px !important;
border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
border-radius: 8px !important;
margin-bottom: 4px !important;
font-size: 16px !important;
display: block !important;
width: 100% !important;
text-align: left !important;
}

.nav a:hover {
background: rgba(var(--bg-rgb), 0.1) !important;
}

.nav a.active {
background: rgba(var(--bg-rgb), 0.15) !important;
border-left: 3px solid var(--bg) !important;
}

.nav a.active::after {
display: none !important;
}

.close-btn {
display: flex !important;
align-items: center;
justify-content: center;
}
}
.overlay {
display: none;
position: fixed;
top: 0;
left: 0;
width: 100%;
height: 100%;
background: rgba(0,0,0,0.5);
opacity: 0;
pointer-events: none;
transition: opacity 0.25s ease;
z-index: 1000;
}
.overlay.active {
display: block;
opacity: 1;
pointer-events: auto;
}
.close-btn {
position: absolute;
top: 20px;
right: 20px;
background: none;
border: none;
color: white;
font-size: 24px;
cursor: pointer;
}


        header h1 {
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        header p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Section */
        .section {
            margin: 60px 0;
            padding: 40px 0;
            border-bottom: 2px solid var(--card);
        }

        .section h2 {
            font-size: 2rem;
            color: var(--indigo);
            margin-bottom: 30px;
            text-align: center;
            position: relative;
            padding-bottom: 15px;
        }

        .section h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: var(--brand);
        }

        /* Team Grid */
        .team-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 30px;
            margin-top: 30px;
        }
        @media(min-width:768px){ .team-grid{grid-template-columns: repeat(2, 1fr)} }
        @media(min-width:1024px){ .team-grid{grid-template-columns: repeat(auto-fit, minmax(280px, 1fr))} }

        .team-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-top: 4px solid var(--brand);
        }

        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        



    .team-card-image {
    width: 100%;
    height: 250px;
    background: linear-gradient(135deg, var(--card), var(--sky));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 60px;
    color: white;
    overflow: hidden; /* Ensures nothing spills out */
}

    .team-card-image img {
    width: 100%;
    height: 100%;
    /* 'cover' crops the image to fill the box */
    object-fit: cover; 
    /* 'top' ensures the head/face isn't cut off in vertical phone shots */
    object-position: top center; 
}

        .team-card-content {
            padding: 20px;
        }

        .team-card h3 {
            font-size: 1.3rem;
            color: var(--indigo);
            margin-bottom: 8px;
        }

        .team-card p {
            color: var(--muted);
            font-size: 0.95rem;
            margin-bottom: 15px;
        }

        .team-skills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .skill-badge {
            background: var(--brand);
            color: white;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        /* Office Schedule Table */
        .schedule-table {
            width: 100%;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-top: 30px;
        }

        .schedule-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .schedule-table thead {
            background: var(--indigo);
            color: white;
        }

        .schedule-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
        }

        .schedule-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }

        .schedule-table tbody tr:hover {
            background: #f9f9f9;
        }

        .status-open {
            color: var(--accent);
            font-weight: 600;
        }

        .status-closed {
            color: #e74c3c;
            font-weight: 600;
        }

        /* Map Container */
        .map-container {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            margin-top: 30px;
            min-height: 500px;
        }

        #map {
            width: 100%;
            height: 500px;
            border-radius: 12px;
        }

        .map-info {
            padding: 20px;
            background: var(--card);
            color: white;
            text-align: center;
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 768px) {
            header h1 {
                font-size: 1.8rem;
            }

            .team-grid {
                grid-template-columns: 1fr;
            }

            .section h2 {
                font-size: 1.5rem;
            }

            #map {
                height: 300px;
            }

            .schedule-table td,
            .schedule-table th {
                padding: 10px;
                font-size: 0.9rem;
            }
        }

        /* Footer */
        footer {
            background: var(--indigo);
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<!-- Header -->
<header class="header">
<div class="header-inner">
<div class="brand">
<img src="img/logo1.jpg" alt="Apex Digital Homefinders">
<div>
<div style="font-weight:800; color: var(--indigo);">TheRain-<span style="color: var(--bg);">Estate</span></div>
<div style="font-size:13px;color: var(--bg);">Find Homes • Sell • Rent</div>
</div>
</div>
<button class="menu-toggle" id="menu-toggle" aria-expanded="false" aria-controls="mobile-menu">
<i class="fas fa-bars"></i>
</button>
<nav id="mobile-menu" class="nav hidden" role="navigation">
<button class="close-btn" id="closeBtn" aria-label="Close menu">
<i class="fas fa-times"></i>
</button>
<a href="about.php" class="nav-link"><i class="fas fa-info-circle"></i> About Us</a>
<a href="index.php#Home">Home</a>
<a href="listed.php">Listings</a>
<a href="index.php#services" >Services</a>
<a href="video.php">Videos</a>
<a href="hotel.php">Hotel booking</a>
<!-- CTA Button -->
<a class="cta-btn" href="login.php" onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 6px 15px rgba(0,0,0,0.15)';" onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 4px 10px rgba(0,0,0,0.1)';">
<i class="fas fa-user-shield me-2"></i> Admin Portal
</a>
</nav>
<div class="overlay" id="overlay"></div>
</div>

    <h1>About TheRain Estate</h1>
    <p>Professional Real Estate Solutions Across Cameroon</p>
</header>

<main class="container">

    <!-- Our Team Section -->
    <section class="section" style="margin-top: 90px;" id="team">
        <h2>Our Team</h2>
        <div class="team-grid">
            <div class="team-card">
                <div class="team-card-image"><img src="img/sayid2.jpg" alt="sayid"></div>
                <div class="team-card-content">
                    <h3>Sayid Usman</h3>
                    <p><strong>Founder & CEO</strong></p>
                    <p>Leading the digital transformation of real estate with 10+ years of expertise.</p>
                    <div class="team-skills">
                        <span class="skill-badge">Leadership</span>
                        <span class="skill-badge">Strategy</span>
                    </div>
                </div>
            </div>

            <div class="team-card">
                <div class="team-card-image"><img src="img/sir dame.jpg" alt="sir dame"></div>
                <div class="team-card-content">
                    <h3>Sir Dame</h3>
                    <p><strong>Operations Manager</strong></p>
                    <p>Ensuring smooth operations and excellent customer service delivery.</p>
                    <div class="team-skills">
                        <span class="skill-badge">Operations</span>
                        <span class="skill-badge">Customer Care</span>
                    </div>
                </div>
            </div>

            <div class="team-card">
                <div class="team-card-image"><img src="img/bash1.jpg" alt="el bashire"></div>
                <div class="team-card-content">
                    <h3>el bashire</h3>
                    <p><strong>Tech Lead</strong></p>
                    <p>Architecting cutting-edge solutions for the real estate industry.</p>
                    <div class="team-skills">
                        <span class="skill-badge">Full-Stack</span>
                        <span class="skill-badge">Architecture</span>
                    </div>
                </div>
            </div>

            <div class="team-card">
                <div class="team-card-image"><img src="img/promise (2).jpg" alt="Nbah Promise"></div>
                <div class="team-card-content">
                    <h3>Nbah Promise</h3>
                    <p><strong>Tech Lead</strong></p>
                    <p>Architecting cutting-edge solutions for the real estate industry.</p>
                    <div class="team-skills">
                        <span class="skill-badge">Full-Stack</span>
                        <span class="skill-badge">Architecture</span>
                    </div>
                </div>
            </div>

            <div class="team-card">
    <div class="team-card-image"><img src="img/ducas.jpg" alt="Nbah Promise"></div>
    <div class="team-card-content">
        <h3>Nbah Promise</h3>
        <p><strong>Graphic Designer</strong></p>
        <p>Crafting compelling visual identities and high-impact digital designs.</p>
        <div class="team-skills">
            <span class="skill-badge">Branding</span>
            <span class="skill-badge">UI/UX Design</span>
        </div>
    </div>
</div>
        </div>
    </section>

    <!-- Our Trusted Agents Section -->
    <section class="section" id="agents">
        <h2>Our Trusted Agents</h2>
        <div class="team-grid">
            <div class="team-card">
                <div class="team-card-image"><img src="img/haman.jpg" alt=""></div>
                <div class="team-card-content">
                    <h3>Agent Network Bamenda</h3>
                    <p>✅ 150+ Properties Listed</p>
                    <p>Expert local knowledge and proven track record in Bamenda region.</p>
                    <div class="team-skills">
                        <span class="skill-badge">Bamenda</span>
                        <span class="skill-badge">Residential</span>
                    </div>
                </div>
            </div>

            <div class="team-card">
                <div class="team-card-image"><img src="img/africa.jpg" alt=""></div>
                <div class="team-card-content">
                    <h3>Commercial Specialists</h3>
                    <p>✅ 80+ Commercial Deals</p>
                    <p>Specialized in office, retail, and commercial property transactions.</p>
                    <div class="team-skills">
                        <span class="skill-badge">Commercial</span>
                        <span class="skill-badge">Enterprise</span>
                    </div>
                </div>
            </div>

            <div class="team-card">
                <div class="team-card-image"><img src="img/a2.jpg" alt=""></div>
                <div class="team-card-content">
                    <h3>Luxury Property Team</h3>
                    <p>✅ 50+ Premium Listings</p>
                    <p>Handling high-end properties and exclusive real estate opportunities.</p>
                    <div class="team-skills">
                        <span class="skill-badge">Luxury</span>
                        <span class="skill-badge">Premium</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Engineers Section -->
    <section class="section" id="engineers">
        <h2>Our Engineering Team</h2>
        <div class="team-grid">
            <div class="team-card">
                <div class="team-card-image"><img src="img/sir dame.jpg" alt=""></div>
                <div class="team-card-content">
                    <h3>Backend Engineers</h3>
                    <p>Building robust APIs and database systems</p>
                    <p>PHP, MySQL, RESTful APIs, Cloud Infrastructure</p>
                    <div class="team-skills">
                        <span class="skill-badge">PHP</span>
                        <span class="skill-badge">MySQL</span>
                    </div>
                </div>
            </div>

            <div class="team-card">
                <div class="team-card-image"><img src="img/sayid2.jpg" alt=""></div>
                <div class="team-card-content">
                    <h3>Frontend Developers</h3>
                    <p>Creating beautiful, responsive interfaces</p>
                    <p>HTML5, CSS3, JavaScript, Responsive Design</p>
                    <div class="team-skills">
                        <span class="skill-badge">JavaScript</span>
                        <span class="skill-badge">CSS</span>
                    </div>
                </div>
            </div>

            <div class="team-card">
                <div class="team-card-image"><img src="img/bash1.jpg" alt=""></div>
                <div class="team-card-content">
                    <h3>Security Specialists</h3>
                    <p>Protecting data and ensuring compliance</p>
                    <p>Data Protection, Encryption, Security Audits</p>
                    <div class="team-skills">
                        <span class="skill-badge">Security</span>
                        <span class="skill-badge">Compliance</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Office Schedule Section -->
    <section class="section" id="schedule">
        <h2>Office Schedule</h2>
        <div class="schedule-table">
            <table>
                <thead>
                    <tr>
                        <th>Day</th>
                        <th>Status</th>
                        <th>Hours</th>
                        <th>Location</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><strong>Monday</strong></td>
                        <td><span class="status-closed">CLOSED</span></td>
                        <td>-</td>
                        <td>Commercial Avenue, Bamenda</td>
                    </tr>
                    <tr>
                        <td><strong>Tuesday</strong></td>
                        <td><span class="status-open">OPEN</span></td>
                        <td>9:00 AM - 5:00 PM</td>
                        <td>Commercial Avenue, Bamenda</td>
                    </tr>
                    <tr>
                        <td><strong>Wednesday</strong></td>
                        <td><span class="status-open">OPEN</span></td>
                        <td>9:00 AM - 5:00 PM</td>
                        <td>Commercial Avenue, Bamenda</td>
                    </tr>
                    <tr>
                        <td><strong>Thursday</strong></td>
                        <td><span class="status-open">OPEN</span></td>
                        <td>9:00 AM - 5:00 PM</td>
                        <td>Commercial Avenue, Bamenda</td>
                    </tr>
                    <tr>
                        <td><strong>Friday</strong></td>
                        <td><span class="status-open">OPEN</span></td>
                        <td>9:00 AM - 5:00 PM</td>
                        <td>Commercial Avenue, Bamenda</td>
                    </tr>
                    <tr>
                        <td><strong>Saturday</strong></td>
                        <td><span class="status-open">OPEN</span></td>
                        <td>9:00 AM - 3:00 PM</td>
                        <td>Commercial Avenue, Bamenda</td>
                    </tr>
                    <tr>
                        <td><strong>Sunday</strong></td>
                        <td><span class="status-open">OPEN</span></td>
                        <td>10:00 AM - 2:00 PM</td>
                        <td>Commercial Avenue, Bamenda</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Live Map Section -->
    <section class="section" id="map-section">
        <h2>Our Location</h2>
        <div class="map-container">
            <div id="map"></div>
            <div class="map-info">
                📍 TheRain Estate - Commercial Avenue, Bamenda, North West Region, Cameroon
            </div>
        </div>
    </section>

</main>

<!-- Footer -->
<footer style="background: var(--indigo); color: var(--bg); padding: 60px 20px 20px 20px; font-family: 'Segoe UI', sans-serif;">
<div style="max-width: 1200px; margin: 0 auto;">
<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; border-bottom: 1px solid #333; padding-bottom: 30px; margin-bottom: 40px; gap: 20px;">
<div style="font-size: 28px; font-weight: 800; color: var(--bg);">TheRain Estate</div>
<nav style="display: flex; gap: 20px; flex-wrap: wrap;">
<a href="#home" style="color: var(--bg); text-decoration: none; font-size: 15px; font-weight: 600;">Home</a>
<a href="#listings" style="color: var(--bg); text-decoration: none; font-size: 15px; font-weight: 600;">Listings</a>
<a href="#services" style="color: var(--bg); text-decoration: none; font-size: 15px; font-weight: 600;">Services</a>
<a href="#about" style="color: var(--bg); text-decoration: none; font-size: 15px; font-weight: 600;">About</a>
<a href="#testimonials" style="color: var(--bg); text-decoration: none; font-size: 15px; font-weight: 600;">Testimonials</a>
<a href="#contact" style="color: var(--bg); text-decoration: none; font-size: 15px; font-weight: 600;">Contact</a>
</nav>
</div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 40px;">
<div>
<h4 style="color: var(--rainbow-orange); text-transform: uppercase; margin-bottom: 20px;">Contact Us</h4>
<p style="color: var(--bg); line-height: 1.6; font-size: 16px;">
<i class="fas fa-map-marker-alt" style="color: var(--rainbow-orange);"></i> Commercial Avenue, Bamenda<br>
<i class="fas fa-envelope" style="color: var(--rainbow-orange);"></i> <a href="mailto:sbashirou29@gmail.com" style="color: var(--bg); text-decoration: none;">sbashirou29@gmail.com</a><br>
<i class="fas fa-phone" style="color: var(--rainbow-orange);"></i> +237 674-321-486
</p>
<p style="margin-top: 20px;">
<a href="https://wa.me" target="_blank" style="background:var(--accent); color:white; padding:10px 14px; border-radius:5px; text-decoration:none; margin-top:20px"><i class="fab fa-whatsapp"></i></a>
<a href="https://www.tiktok.com" target="_blank" style="background:#000; color:white; padding:10px 14px; border-radius:5px; border:1px solid #333; text-decoration:none;"><i class="fab fa-tiktok"></i></a>
<a href="mailto:sbashirou29@gmail.com" style="background:var(--rainbow-orange); color:white; padding:10px 14px; border-radius:5px; text-decoration:none;"><i class="fas fa-envelope"></i></a>
</p>

</div>
<div>
<h4 style="color: var(--rainbow-orange); text-transform: uppercase; margin-bottom: 20px;">Working Hours</h4>
<div style="color: var(--bg); font-size: 15px; line-height: 2;">
Tue – Sat: 07:00 am – 08:00 pm<br>
Sunday: 08:00 am – 06:00 pm<br>
<span style="color: var(--rainbow-orange); font-weight: bold;">Monday: CLOSED</span>
</div>
</div>
<div>
<h4 style="color: var(--rainbow-orange); text-transform: uppercase; margin-bottom: 20px;">Find Our Office</h4>
<div id="map-container" style="width: 100%; height: 180px; background: var(--indigo); border-radius: 10px; overflow: hidden; border: 1px solid #333;">
</div>
</div>
</div>
<div style="text-align: center; margin-top: 50px; padding-top: 20px; border-top: 1px solid #333; color: var(--#000); font-size: 13px;">
&copy; 2026 TheRain Estate. All Rights Reserved.
</div>
</div>
</footer>

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    // Initialize map with Commercial Avenue, Bamenda coordinates
    const map = L.map('map').setView([5.9614, 10.2608], 15);

    // Add tile layer
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    // Add marker for office location
    const marker = L.marker([5.9614, 10.2608]).addTo(map);
    
    marker.bindPopup(`
        <div style="text-align: center; font-weight: bold;">
            <p style="margin: 10px 0; color: var(--brand);">Apex Digital Homefinders</p>
            <p style="margin: 0; font-size: 0.9rem;">Commercial Avenue, Bamenda</p>
            <p style="margin: 5px 0; font-size: 0.9rem;">📞 +237-674-574-377</p>
        </div>
    `).openPopup();

    // Add custom icon styling
    marker.setIcon(L.icon({
        iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-0ea5e9.png',
        shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
        iconSize: [25, 41],
        iconAnchor: [12, 41],
        popupAnchor: [1, -34]
    }));
</script>
<script>
    
document.addEventListener('DOMContentLoaded', function() {
    /* Mobile nav toggle */
    const toggle = document.getElementById('menu-toggle');
    const mobileMenu = document.getElementById('mobile-menu');
    const closeBtn = document.getElementById('closeBtn');
    const overlay = document.getElementById('overlay');

    function toggleMobileMenu() {
        if (!mobileMenu || !toggle) return;
        const isOpen = mobileMenu.classList.contains('active');
        if (isOpen) {
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('active');
            if (overlay) overlay.classList.remove('active');
        } else {
            mobileMenu.classList.remove('hidden');
            mobileMenu.classList.add('active');
            if (overlay) overlay.classList.add('active');
        }
        toggle.setAttribute('aria-expanded', String(!isOpen));
        console.log('Menu toggled:', !isOpen);
    }

    if (toggle) {
        toggle.addEventListener('click', toggleMobileMenu);
        console.log('Toggle button found');
    } else {
        console.log('Toggle button not found');
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            if (!mobileMenu || !toggle) return;
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('active');
            if (overlay) overlay.classList.remove('active');
            toggle.setAttribute('aria-expanded', 'false');
            console.log('Menu closed');
        });
    }

    // Close menu when clicking overlay
    if (overlay) {
        overlay.addEventListener('click', function() {
            if (!mobileMenu || !toggle) return;
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('active');
            overlay.classList.remove('active');
            toggle.setAttribute('aria-expanded', 'false');
        });
    }
});

</script>
</body>
</html>
