<?php
require_once 'confi.php';

// --- 1. SEARCH & SORT LOGIC ---
$search = isset($_GET['search']) ? "%{$_GET['search']}%" : "%";
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

$orderBy = "id DESC";
if($sort == 'low') $orderBy = "price_fr ASC";
if($sort == 'high') $orderBy = "price_fr DESC";

$stmt = $pdo->prepare("SELECT * FROM property WHERE (title LIKE ? OR town LIKE ? OR region LIKE ?) AND status = 'available' ORDER BY $orderBy");
$stmt->execute([$search, $search, $search]);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
<meta charset="utf-8" />
<meta name="viewport" content="width=device-width,initial-scale=1" />
<title>Apex Digital Homefinders — Demo</title>

<!-- External Resources -->
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet"href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<!-- Ensure you have FontAwesome in your <head> for the icons to show -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com">
<!-- Icons Library -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Load Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cloudflare.com">
  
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

/* Image Slider Styles */
.slides-track {
    display: flex;
    transition: transform 0.3s ease;
}
.slides-track img {
    min-width: 100%;
    height: 100%;
    object-fit: cover;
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
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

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

    <style>
/* Slider Track Smoothness */
.slides-track {
    display: flex;
    transition: transform 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
    will-change: transform;
}

/* Ensure images don't shrink and stay uniform */
.slides-track img {
    flex: 0 0 100%;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Slide Button Hover Effect */
.slide-btn {
    z-index: 20; /* Stay above the card link */
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.slide-btn:hover {
    background-color: white !important;
    transform: scale(1.1);
}

/* Ensure the card link doesn't interfere with button clicks */
.listing-card .slide-btn {
    pointer-events: auto;
}
</style>

</head>
<body class="bg-white">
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
<a href="#" class="nav-link"><i class="fas fa-list-ul"></i> Listing</a>
<a href="index.php#Home">Home</a>
<a href="about.php"> About Us</a>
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
</header>


<section class="max-w-7xl mx-auto px-4 py-12" id="listings">
    <!-- Header & Search -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">Find Your Place</h1>
            <p class="text-gray-500 text-sm">Real Estate in Bamenda</p>
        </div>
        <form action="listed.php#listings" method="GET" class="flex gap-2 w-full md:w-auto">
            <div class="relative flex-1 md:w-64">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                <input type="text" name="search" placeholder="Search Quarter..."
                       value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>"
                       class="w-full border p-2 pl-10 rounded-lg text-sm focus:ring-2 focus:ring-[#DD183B] outline-none">
            </div>
            <button type="submit"  style="background-color: #0ea5e9;" class="bg-[#DD183B] text-white px-6 py-2 rounded-lg text-sm font-bold">Find</button>
        </form>
    </div>

    <!-- Sorting -->
    <div class="flex flex-wrap justify-between items-center mb-10 pb-6 border-b border-gray-100 gap-6">
        <h2 class="text-xl font-bold text-slate-800">Most Recent Listings</h2>
        <div class="flex items-center gap-4">
            <span class="text-xs font-bold text-gray-400 uppercase">Sort by</span>
            <select id="priceSort" onchange="sortListings()" class="bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm font-bold outline-none cursor-pointer">
                <option value="newest" <?= $sort == 'newest' ? 'selected' : '' ?>>Newest first</option>
                <option value="low" <?= $sort == 'low' ? 'selected' : '' ?>>Lowest price</option>
                <option value="high" <?= $sort == 'high' ? 'selected' : '' ?>>Highest price</option>
            </select>
        </div>
    </div>

    <!-- Grid -->
<div id="listingGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
    <?php while($row = $stmt->fetch()): ?>
    <article class="listing-card relative group">
        
        <!-- Slider Navigation Arrows (Visible on Hover) -->
        <!-- Left Arrow -->
        <button onclick="moveSlide(event, this, -1)" 
                class="slide-btn absolute left-3 top-32 -translate-y-1/2 z-30 bg-white/90 p-3 rounded-full shadow-lg hover:bg-white text-slate-800 opacity-0 group-hover:opacity-100 transition-all duration-300 transform hover:scale-110">
            <i class="fas fa-chevron-left text-sm"></i>
        </button>

        <!-- Right Arrow -->
        <button onclick="moveSlide(event, this, 1)" 
                class="slide-btn absolute right-3 top-32 -translate-y-1/2 z-30 bg-white/90 p-3 rounded-full shadow-lg hover:bg-white text-slate-800 opacity-0 group-hover:opacity-100 transition-all duration-300 transform hover:scale-110">
            <i class="fas fa-chevron-right text-sm"></i>
        </button>

        <!-- Main Card Link -->
        <a href="details.php?id=<?= $row['id'] ?>" class="block bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden transition-all hover:shadow-xl hover:-translate-y-1">
            
            <!-- Image Slider Viewport -->
            <div class="relative h-64 overflow-hidden bg-gray-100">
                <div class="slides-track flex h-full transition-transform duration-500 ease-out" data-index="0">
                    <?php 
                    $hasImages = false;
                    for($i=1; $i<=7; $i++):
                        $imgName = $row['img'.$i];
                        if(!empty($imgName)): 
                            $hasImages = true; ?>
                            <img src="uploads/<?= htmlspecialchars($imgName) ?>" 
                                 class="min-w-full h-full object-cover flex-shrink-0" 
                                 alt="Listing Image <?= $i ?>">
                    <?php endif; endfor; 
                    
                    if(!$hasImages): ?>
                        <img src="assets/placeholder.jpg" class="min-w-full h-full object-cover" alt="No image available">
                    <?php endif; ?>
                </div>

                <!-- Badges -->
                <div class="absolute top-3 left-3 z-10 bg-[#4ADE80] text-white text-[10px] font-black px-2 py-1 rounded shadow-sm">
                    JUST LISTED
                </div>
                <div class="absolute top-3 right-3 z-10 bg-orange-500 text-white text-[10px] font-bold px-2 py-1 rounded uppercase shadow-sm">
                    FEATURED
                </div>
            </div>

            <!-- Card Details -->
            <div class="p-6">
                <h3 class="text-lg font-bold text-slate-900 mb-1 truncate">
                    <?= htmlspecialchars($row['title']) ?>
                </h3>
                <p class="text-sm text-gray-500 mb-4">
                    <i class="fas fa-map-marker-alt text-[#DD183B] mr-2"></i>
                    <?= htmlspecialchars($row['quarter']) ?>, <?= htmlspecialchars($row['town']) ?>
                </p>
                
                <div class="flex justify-between items-center border-t pt-4">
                    <div>
                        <p class="text-2xl font-black text-[#DD183B]">
                            <?= number_format($row['price_fr']) ?> <span class="text-xs">Frs</span>
                        </p>
                    </div>
                    <span class="text-[10px] font-bold text-slate-500 border px-2 py-1 rounded bg-gray-50 uppercase">
                        <?php if($row['category'] == 'Land'): ?>
                            <i class="fas fa-ruler-combined mr-1"></i> <?= htmlspecialchars($row['land_unit'] ?? 'sqm') ?>
                        <?php else: ?>
                            <i class="fas fa-bed mr-1"></i> <?= htmlspecialchars($row['bedrooms'] ?? '0') ?> Beds
                        <?php endif; ?>
                    </span>
                </div>
            </div>
        </a>
    </article>
    <?php endwhile; ?>
</div>

</section>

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

<script>
/**
 * Sorting logic for listings
 */
function sortListings() {
    const sortVal = document.getElementById('priceSort').value;
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sortVal);
    url.hash = 'listings';
    window.location.href = url.toString();
}

/**
 * Main Slider logic for listing cards
 */
function moveSlide(e, btn, dir) {
    // Stop the link from opening the details page
    e.preventDefault();
    e.stopPropagation();

    const card = btn.closest('.listing-card');
    const track = card.querySelector('.slides-track');
    const images = track.querySelectorAll('img');
    const total = images.length;

    if (total <= 1) return;

    let currentIndex = parseInt(track.getAttribute('data-index') || 0);
    currentIndex += dir;

    // Loop around if out of bounds
    if (currentIndex < 0) currentIndex = total - 1;
    if (currentIndex >= total) currentIndex = 0;

    // Calculate transition
    track.style.transform = `translateX(-${currentIndex * 100}%)`;
    track.setAttribute('data-index', currentIndex);
}

/**
 * Alternative slider controls for cards using dots
 */
function changeListingImage(btn, step) {
    const slider = btn.closest('.card-slider');
    if (!slider) return;

    const wrapper = slider.querySelector('.slides-container');
    const dots = slider.querySelectorAll('.dot');
    const imgs = wrapper.querySelectorAll('img');
    const total = imgs.length;

    let index = parseInt(wrapper.getAttribute('data-index')) || 0;
    index = (index + step + total) % total;

    wrapper.style.transform = `translateX(-${index * 100}%)`;
    wrapper.setAttribute('data-index', index);

    // Update dots
    dots.forEach((dot, i) => {
        dot.classList.toggle('active', i === index);
    });
}

/**
 * Mobile Navigation and UI Initialization
 */
document.addEventListener('DOMContentLoaded', function() {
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

<script>
function moveSlide(event, btn, direction) {
    // 1. Prevent the card's details link from opening
    event.preventDefault();
    event.stopPropagation();

    // 2. Locate the specific card and its slider track
    const card = btn.closest('.listing-card');
    const track = card.querySelector('.slides-track');
    const slides = track.querySelectorAll('img');
    const totalSlides = slides.length;

    if (totalSlides <= 1) return; // No need to slide if only 1 image

    // 3. Get and update the current index
    let currentIndex = parseInt(track.getAttribute('data-index')) || 0;
    currentIndex += direction;

    // 4. Handle Looping (End to Start / Start to End)
    if (currentIndex >= totalSlides) {
        currentIndex = 0;
    } else if (currentIndex < 0) {
        currentIndex = totalSlides - 1;
    }

    // 5. Apply the slide transition
    const offset = currentIndex * 100;
    track.style.transform = `translateX(-${offset}%)`;
    
    // 6. Save the new index back to the attribute
    track.setAttribute('data-index', currentIndex);
}
</script>


</body>
</html>
