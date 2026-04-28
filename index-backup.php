<?php require_once 'confi.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Apex Digital Homefinders — Demo</title>
    
    <!-- External Resources -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --brand: #DD183B;
            --accent: #218D30;
            --muted: #6B7280;
            --card: #ffffff;
            --bg: #fff7f7;
            --nav-bg: #1a1a1a; /* Dark background for the nav */
        }

        /* Full Width Layout Fix */
        body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            overflow-x: hidden;
            background: var(--bg);
        }

        /* Header Styling */
        .header {
            background: var(--brand);
            color: white;
            padding: 1rem;
            position: sticky;
            font-size:  18px;
            top: 0;
            z-index: 1000;
            width: 100%;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .header-inner {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            max-width: 100%; /* Ensures it fills laptop screens */
            margin: 0 auto;
            padding: 0 20px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand img {
            height: 45px;
        }

        /* Desktop Navigation */
        .nav {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: opacity 0.3s;
        }

        .nav a:hover {
            opacity: 1;
            /* border-bottom: solid 2px white; */
        }

          /* Underline Logic */
        .nav a.nav-link {
            color: white;
            text-decoration: none;
            font-weight: 500;
            position: relative;
            padding: 10px 0;
            transition: 0.3s ease;
        }

        .nav a.nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: 0;
            left: 0;
            background-color: white; 
            transition: width 0.3s ease;
        }

        /* Chosen link shows white underline, active click shows accent */
        .nav a.nav-link.active::after {
            width: 100%;
            background-color: var(--accent); /* Changes to green when selected */
        }

        .nav a.nav-link:hover::after {
            width: 100%;
        }

        .cta-btn {
          background: white;
            color: var(--brand) !important;
            padding: 10px 22px;
            border-radius: 10px;
            font-weight: bold;
            transition: transform 0.2s;
        }
        .cta-btn:hover{
            background: #f0f0f0;
            color: var(--nav-bg) !important;
        }

        /* Mobile Specifics */
        .menu-toggle, .close-btn {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        @media (max-width: 1024px) {
            .menu-toggle {
                display: block;
            }

            /* Sidebar style for mobile */
            .nav {
                position: fixed;
                top: 0;
                right: -100%; /* Hidden by default */
                height: 100vh;
                width: 280px;
                background: var(--nav-bg);
                flex-direction: column;
                align-items: flex-start;
                padding: 80px 30px;
                transition: 0.4s ease-in-out;
                z-index: 1001;
                box-shadow: -5px 0 15px rgba(0,0,0,0.3);
            }

            .nav.active {
                right: 0; /* Slide in */
            }

            .nav a {
                padding: 15px 0;
                font-size: 1.2rem;
                width: 100%;
                border-bottom: 1px solid #333;
            }

            .close-btn {
                display: block;
                position: absolute;
                top: 20px;
                right: 20px;
            }

            /* Overlay effect */
            .overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 1000;
            }

            .overlay.active {
                display: block;
            }
        }



        
    </style>
</head>
<body>

<header class="header">
    <div class="header-inner">
        <div class="brand">
            <img src="img/Logo.png" alt="Logo">
            <div>
                <div style="font-weight:800; line-height:1.2;">Apex Digital Homefinders</div>
                <div style="font-size:13px; color:#fff7f7">Find Homes • Sell • Rent</div>
            </div>
        </div>

        <button class="menu-toggle" id="menuToggle">
            <i class="fas fa-bars"></i>
        </button>

        <nav id="mainNav" class="nav">
            <button class="close-btn" id="closeBtn">
                <i class="fas fa-times"></i>
            </button>
            <a href="#"><i class="fas fa-home me-1" class="nav-link"></i> Home</a>
            <a href="listing.php" class="nav-link">Listings</a>
            <a href="#services" class="nav-link">Services</a>
            <a href="#about" class="nav-link">About</a>
            <a href="#testimonials" class="nav-link">Testimonials</a>
            <a href="#video" class="nav-link">Videos</a>
            <a href="#contact" class="nav-link">Contact</a>
            <a class="cta-btn" href="login.php">
                <i class="fas fa-user-shield me-2"></i> Admin Portal
            </a>
        </nav>

        <div class="overlay" id="overlay"></div>
    </div>
</header>

<main class="w-full">
    <!-- Your main content goes here -->
</main>

<script>
    const menuToggle = document.getElementById('menuToggle');
    const closeBtn = document.getElementById('closeBtn');
    const mainNav = document.getElementById('mainNav');
    const overlay = document.getElementById('overlay');

    // Function to Open Menu
    menuToggle.addEventListener('click', () => {
        mainNav.classList.add('active');
        overlay.classList.add('active');
    });

    // Function to Close Menu
    const closeMenu = () => {
        mainNav.classList.remove('active');
        overlay.classList.remove('active');
    };

    closeBtn.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);

    // Close menu when a link is clicked (useful for mobile)
    document.querySelectorAll('.nav a').forEach(link => {
        link.addEventListener('click', closeMenu);
    });
</script>
</body>
</html>

