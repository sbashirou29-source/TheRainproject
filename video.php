<?php
require_once 'confi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Hub - TheRain Estate</title>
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
            position: fixed;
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

        .header-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 20px;
            width: 100%;
            gap: 16px;
        }

        @media (min-width: 769px) {
            .header-inner {
                padding: 12px 40px;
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
            transform: translateY(-3px);
        }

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

        /* Mobile responsive nav */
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

        /* Main content */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .section {
            margin: 60px 0;
            padding: 40px 0;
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

        /* Video Hub */
        .video-player-wrapper {
            width: 100%;
            max-width: 100%;
            margin: 0 auto 30px;
            background: #000;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }

        .video-player {
            width: 100%;
            aspect-ratio: 16 / 9;
            border: none;
        }

        .social-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 40px;
        }

        .video-btn {
            padding: 15px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .video-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        }

        .video-btn.facebook {
            background: #1877F2;
            color: white;
        }

        .video-btn.youtube {
            background: #FF0000;
            color: white;
        }

        .video-btn.tiktok {
            background: #000;
            color: white;
        }

        .video-btn.instagram {
            background: linear-gradient(45deg, #F58529, #DD2A7B, #8134AF);
            color: white;
        }

        .video-btn.x {
            background: #000;
            color: white;
        }

        .video-btn.active {
            border: 3px solid var(--brand);
            box-shadow: 0 0 15px rgba(0, 191, 255, 0.5);
        }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            border-top: 4px solid var(--brand);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .card h3 {
            font-size: 1.5rem;
            color: var(--indigo);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card i {
            color: var(--brand);
            font-size: 1.8rem;
        }

        .card p {
            color: var(--muted);
            font-size: 0.95rem;
            line-height: 1.8;
            margin-bottom: 10px;
        }

        .card ul {
            list-style: none;
            margin: 15px 0;
        }

        .card ul li {
            padding: 8px 0;
            color: var(--muted);
            border-bottom: 1px solid #f0f0f0;
        }

        .card ul li:last-child {
            border-bottom: none;
        }

        .card ul li::before {
            content: '✓ ';
            color: var(--accent);
            font-weight: bold;
            margin-right: 10px;
        }

        /* Trust and Business Logic Section */
        .trust-section {
            background: linear-gradient(135deg, var(--card), var(--sky));
            color: white;
            padding: 50px 30px;
            border-radius: 12px;
            margin: 40px 0;
        }

        .trust-section h3 {
            font-size: 1.5rem;
            margin-bottom: 15px;
        }

        .trust-section p {
            margin-bottom: 15px;
            line-height: 1.8;
        }

        .trust-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .trust-card {
            background: rgba(255, 255, 255, 0.15);
            padding: 25px;
            border-radius: 8px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .trust-card h4 {
            font-size: 1.1rem;
            margin-bottom: 10px;
            color: var(--blog-text, white);
        }

        .trust-card p {
            font-size: 0.95rem;
            margin: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            body {
                padding-top: 70px;
            }

            header {
                padding: 15px;
            }

            .section {
                margin: 40px 0;
                padding: 30px 0;
            }

            .section h2 {
                font-size: 1.5rem;
                margin-bottom: 20px;
            }

            .social-buttons {
                grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
                gap: 10px;
            }

            .video-btn {
                padding: 12px 15px;
                font-size: 14px;
            }

            .content-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .card {
                padding: 20px;
            }

            .trust-section {
                padding: 30px 20px;
            }

            .trust-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Footer */
        footer {
            background: var(--indigo);
            color: var(--bg);
            padding: 40px 20px;
            text-align: center;
            margin-top: 60px;
        }

        footer a {
            color: var(--rainbow-orange);
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<!-- Header with Navigation -->
<header class="header">
    <div class="header-inner">
        <div class="brand">
            <img src="img/logo1.jpg" alt="TheRain Estate">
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
             <a href="video.php" style="align-items: center; gap:5px" class="active"><i class="fas fa-video"></i> Videos</a>
            <a href="index.php"> Home</a>
            <a href="listed.php">Listings</a>
            <a href="index.php#services">Services</a>
            <a href="about.php">About</a>
            <a href="hotel.php">Hotel booking</a>
            <a class="cta-btn" href="login.php">
                <i class="fas fa-user-shield"></i> Admin Portal
            </a>
        </nav>
        <div class="overlay" id="overlay"></div>
    </div>
</header>

<main class="container">

    <!-- Video Hub Section -->
    <section class="section" id="video-hub">
        <h2>Video Hub</h2>
        <p style="text-align: center; color: var(--muted); margin-bottom: 20px;">Explore tutorials and guides for using TheRain Estate. Select a platform to watch:</p>

        <div class="video-player-wrapper">
            <iframe class="video-player" id="videoPlayer" src="" title="TheRain Estate Video" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>

        <div class="social-buttons">
            <button class="video-btn facebook active" data-platform="facebook">
                <i class="fab fa-facebook"></i> Facebook
            </button>
            <button class="video-btn youtube" data-platform="youtube">
                <i class="fab fa-youtube"></i> YouTube
            </button>
            <button class="video-btn tiktok" data-platform="tiktok">
                <i class="fab fa-tiktok"></i> TikTok
            </button>
            <button class="video-btn instagram" data-platform="instagram">
                <i class="fab fa-instagram"></i> Instagram
            </button>
            <button class="video-btn x" data-platform="x">
                <i class="fab fa-x"></i> X
            </button>
        </div>
    </section>

    <!-- Educational Content -->
    <section class="section">
        <h2>How to Use TheRain Estate</h2>
        <div class="content-grid">
            <div class="card">
                <h3><i class="fas fa-compass"></i> Navigation & Search</h3>
                <p>Learn how to navigate our platform and search for properties efficiently:</p>
                <ul>
                    <li>Use the search bar to find properties by location or type</li>
                    <li>Filter by price range, bedrooms, and amenities</li>
                    <li>Save your favorite properties for later</li>
                    <li>Set up alerts for new listings in your area</li>
                </ul>
            </div>

            <div class="card">
                <h3><i class="fas fa-file-alt"></i> Property Details</h3>
                <p>How to view detailed information and express interest:</p>
                <ul>
                    <li>View full property photos and 360-degree tours</li>
                    <li>Read comprehensive property descriptions</li>
                    <li>Check location maps and neighborhood info</li>
                    <li>Fill out the interest form to contact our agents</li>
                </ul>
            </div>

            <div class="card">
                <h3><i class="fas fa-hand-paper"></i> Property Demand</h3>
                <p>Can't find what you're looking for? Post a property request:</p>
                <ul>
                    <li>Tell us your exact requirements</li>
                    <li>Set your budget and preferred location</li>
                    <li>Our agents will search and notify you</li>
                    <li>Get personalized recommendations</li>
                </ul>
            </div>

            <div class="card">
                <h3><i class="fas fa-map-marker-alt"></i> Location & Contact</h3>
                <p>Find our office and connect with our team:</p>
                <ul>
                    <li>Visit us at Commercial Avenue, Bamenda</li>
                    <li>Call +237-674-574-377 for inquiries</li>
                    <li>Schedule office viewings</li>
                    <li>Get personalized consultation</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="section">
        <h2>Our Services & Real Estate Categories</h2>
        <div class="content-grid">
            <div class="card">
                <h3><i class="fas fa-home"></i> Residential</h3>
                <p>Find your dream home from our extensive collection of residential properties across Cameroon. Whether you're a first-time buyer or upgrading, we've got options for every budget.</p>
            </div>

            <div class="card">
                <h3><i class="fas fa-building"></i> Commercial</h3>
                <p>Discover prime commercial spaces perfect for your business. From offices to retail spaces, we connect you with opportunities for growth.</p>
            </div>

            <div class="card">
                <h3><i class="fas fa-industry"></i> Industrial</h3>
                <p>Industrial properties and warehouses for manufacturing and logistics. Strategically located for optimal business operations.</p>
            </div>

            <div class="card">
                <h3><i class="fas fa-map"></i> Land & Development</h3>
                <p>Promising land plots available for development projects. Perfect for investors looking for long-term growth opportunities.</p>
            </div>
        </div>
    </section>

    <!-- Trust & Business Logic Section -->
    <section class="section">
        <div class="trust-section">
            <h2 style="color: white; border: none;">Why TheRain Estate?</h2>
            <p>TheRain Estate was created with one mission: to bring transparency, trust, and convenience to real estate in Cameroon.</p>
            
            <div class="trust-grid">
                <div class="trust-card">
                    <h4><i class="fas fa-percent"></i> Fair Fees</h4>
                    <p>We charge <strong>5%</strong> commission on transactions. No hidden charges, no surprises. Complete transparency in all dealings.</p>
                </div>

                <div class="trust-card">
                    <h4><i class="fas fa-check-circle"></i> Verified Listings</h4>
                    <p>Every property is verified by our team. You're buying/renting with confidence knowing all information is accurate and up-to-date.</p>
                </div>

                <div class="trust-card">
                    <h4><i class="fas fa-shield-alt"></i> Secure Transactions</h4>
                    <p>Our platform employs industry-standard security protocols to protect your personal and financial information at all times.</p>
                </div>

                <div class="trust-card">
                    <h4><i class="fas fa-headset"></i> Expert Support</h4>
                    <p>Our team of 16+ dedicated professionals is available to assist you throughout your real estate journey.</p>
                </div>

                <div class="trust-card">
                    <h4><i class="fas fa-globe"></i> Local Expertise</h4>
                    <p>We know Cameroon's real estate market inside and out. Benefit from deep local knowledge and connections.</p>
                </div>

                <div class="trust-card">
                    <h4><i class="fas fa-rocket"></i> Fast & Easy</h4>
                    <p>From search to closing, we make the process swift and straightforward. Your dream property is just a few clicks away.</p>
                </div>
            </div>

            <h3 style="margin-top: 40px; color: white;">Our Mission</h3>
            <p>To revolutionize the real estate sector in Cameroon by combining:</p>
            <ul style="margin-left: 20px; color: white;">
                <li><strong>Digital Innovation</strong> - Modern technology for seamless transactions</li>
                <li><strong>Local Knowledge</strong> - Understanding every community and region</li>
                <li><strong>Transparency</strong> - Clear communication and fair practices</li>
                <li><strong>Community Value</strong> - Supporting homeowners, renters, and investors</li>
            </ul>
        </div>
    </section>

</main>

<!-- Footer -->
<footer>
    <div class="container">
        <p>&copy; 2026 TheRain Estate | <a href="index.php#contact">Contact Us</a> | <a href="about.php">About</a> | <a href="video.php">Videos</a></p>
        <p style="margin-top: 10px; font-size: 0.9rem; color: var(--muted);">Commercial Avenue, Bamenda • +237-674-574-377</p>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // === VIDEO PLAYER LOGIC ===
    const videoURLs = {
        facebook: 'https://www.facebook.com/plugins/video.php?href=https%3A%2F%2Fwww.facebook.com%2Fyourvideo&show_text=false&width=500',
        youtube: 'https://youtu.be/EOy5_iHXyhc?si=Xn_lPfWsDc8H22oi',
        tiktok: 'https://www.tiktok.com/embed/v2/7123456789',
        instagram: 'https://www.instagram.com/p/YOUR_POST_ID/embed',
        x: 'https://x.com/your_video_link'
    };

    const videoPlayer = document.getElementById('videoPlayer');
    const videoButtons = document.querySelectorAll('.video-btn');

    // Set default video (Facebook)
    videoPlayer.src = videoURLs.facebook;

    // Add click listeners to video buttons
    videoButtons.forEach(button => {
        button.addEventListener('click', function() {
            const platform = this.getAttribute('data-platform');
            videoPlayer.src = videoURLs[platform];
            
            // Update active button styling
            videoButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // === MOBILE NAV TOGGLE ===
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
    }

    if (toggle) {
        toggle.addEventListener('click', toggleMobileMenu);
    }

    if (closeBtn) {
        closeBtn.addEventListener('click', function() {
            if (!mobileMenu || !toggle) return;
            mobileMenu.classList.add('hidden');
            mobileMenu.classList.remove('active');
            if (overlay) overlay.classList.remove('active');
            toggle.setAttribute('aria-expanded', 'false');
        });
    }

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
