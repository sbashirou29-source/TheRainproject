<?php
require_once 'confi.php';

// Fetch all hotels
$stmt = $pdo->query("SELECT * FROM hotels ORDER BY created_at DESC");
$hotels = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TheRain Hotel Booking - Bamenda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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


        /* Overlay for mobile menu */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 10000;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.4s ease, visibility 0.4s ease;
        }

        .overlay.active {
            opacity: 1;
            visibility: visible;
        }


        .hotel-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 30px;
        }

        .hotel-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .image-slider {
            position: relative;
            height: 250px;
            overflow: hidden;
        }

        .slider-container {
            display: flex;
            height: 100%;
            transition: transform 0.5s ease;
        }

        .slider-image {
            min-width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .slider-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            opacity: 0;
        }

        .hotel-card:hover .slider-nav {
            opacity: 1;
        }

        .slider-nav:hover {
            background: white;
            transform: translateY(-50%) scale(1.1);
        }

        .slider-nav.prev {
            left: 10px;
        }

        .slider-nav.next {
            right: 10px;
        }

        .hotel-info {
            padding: 20px;
        }

        .hotel-name {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--indigo);
            margin-bottom: 10px;
        }

        .hotel-location {
            color: var(--muted);
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .price-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .price-item {
            text-align: center;
            flex: 1;
        }

        .price-label {
            font-size: 0.8rem;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .price-value {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--brand);
        }

        .book-btn {
            width: 100%;
            background: var(--brand);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            transition: background 0.3s ease;
        }

        .book-btn:hover {
            background: var(--sky);
        }

        .modal-content {
            border-radius: 15px;
            border: none;
        }

        .modal-header {
            background: var(--brand);
            color: white;
            border-radius: 15px 15px 0 0;
            border-bottom: none;
        }

        .form-control {
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        .form-control:focus {
            border-color: var(--brand);
            box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.25);
        }

        .btn-primary {
            background: var(--brand);
            border: none;
            border-radius: 8px;
        }

        .btn-primary:hover {
            background: var(--sky);
        }

        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #c3e6cb;
            margin-top: 20px;
        }

    </style>
</head>
<body>

<header class="header">
    <div class="header-inner">
        <div class="brand">
            <img src="img/logo1.jpg" alt="TheRain Estate">
            <div>
                <div style="font-weight:800; color: var(--indigo);">TheRain-<span style="color: var(--bg);">Estate</span></div>
                <div style="font-size:13px;color: var(--bg);">Find Homes • Sell • Rent</div>
            </div>
        </div>
        <button class="menu-toggle" id="mobileToggle" aria-expanded="false" aria-controls="navbar">
            <i class="fas fa-bars"></i>
        </button>
        <nav id="navbar" class="nav hidden" role="navigation">
            <button class="close-btn" id="closeBtn" aria-label="Close menu">
                <i class="fas fa-times"></i>
            </button>
             <a href="#" style="display: flex; align-items: center; gap:5px" class="active">
            <i class="fas fa-hotel"></i> Hotel booking</a>
            <a href="index.php"> Home</a>
            <a href="listed.php">Listings</a>
            <a href="index.php#services">Services</a>
            <a href="about.php">About</a>
            <a href="video.php">Video</a>
            <a href="index.php#contact">Contact</a>
            <a class="cta-btn" href="login.php">
                <i class="fas fa-user-shield"></i> Admin Portal
            </a>
        </nav>
        <div class="overlay" id="overlay"></div>
    </div>
</header>
    <div class="container py-5">
        <div class="text-center mb-5">
            <h1 class="display-4 fw-bold" style="color: var(--indigo); margin-top: 70px;">TheRain Hotel Booking</h1>
            <p class="lead" style="color: var(--muted);">Find and book the perfect hotel in Bamenda, Cameroon</p>
        </div>

        <div class="row">
            <?php foreach ($hotels as $hotel): ?>
            <div class="col-lg-4 col-md-6">
                <div class="hotel-card">
                    <div class="image-slider">
                        <div class="slider-container" id="slider-<?= $hotel['id'] ?>">
                            <?php 
                            $hasImages = false;
                            for ($i = 1; $i <= 4; $i++): 
                                $imgName = $hotel['img'.$i];
                                if (!empty($imgName) && file_exists('uploads/hotels/' . $imgName)): 
                                    $hasImages = true; ?>
                                    <img src="uploads/hotels/<?= htmlspecialchars($imgName) ?>" alt="<?= htmlspecialchars($hotel['name']) ?> Image <?= $i ?>" class="slider-image">
                            <?php endif; endfor; 
                            
                            if (!$hasImages): ?>
                                <img src="img/Logo.png" alt="No image available" class="slider-image">
                            <?php endif; ?>
                        </div>
                        <button class="slider-nav prev" onclick="moveSlide(<?= $hotel['id'] ?>, -1)">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="slider-nav next" onclick="moveSlide(<?= $hotel['id'] ?>, 1)">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>

                    <div class="hotel-info">
                        <h3 class="hotel-name"><?= htmlspecialchars($hotel['name']) ?></h3>
                        <p class="hotel-location"><i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($hotel['location']) ?></p>

                        <div class="price-section">
                            <div class="price-item">
                                <div class="price-label">Per Night</div>
                                <div class="price-value">FCFA <?= number_format($hotel['price_night'], 0) ?></div>
                            </div>
                            <div class="price-item">
                                <div class="price-label">Per Day</div>
                                <div class="price-value">FCFA <?= number_format($hotel['price_day'], 0) ?></div>
                            </div>
                        </div>

                        <button class="book-btn" onclick="openBookingModal(<?= $hotel['id'] ?>, '<?= htmlspecialchars($hotel['name']) ?>')">
                            <i class="fas fa-calendar-check me-2"></i>Book Now
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Booking Modal -->
    <div class="modal fade" id="bookingModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Book Hotel - <span id="modalHotelName"></span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="bookingForm" enctype="multipart/form-data" method="POST" action="listing-hotel.php">
                        <input type="hidden" id="hotelId" name="hotel_id">
                        <input type="hidden" id="hotelName" name="hotel_name">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="userName" class="form-label">Full Name *</label>
                                <input type="text" class="form-control" id="userName" name="user_name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Phone Number *</label>
                                <input type="tel" class="form-control" id="phone" name="phone" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="whatsapp" class="form-label">WhatsApp Number</label>
                                <input type="tel" class="form-control" id="whatsapp" name="whatsapp">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email Address *</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="gender" class="form-label">Gender *</label>
                                <select class="form-control" id="gender" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="bookingType" class="form-label">Booking Type *</label>
                                <select class="form-control" id="bookingType" name="booking_type" required>
                                    <option value="">Select Type</option>
                                    <option value="per_night">Per Night</option>
                                    <option value="per_day">Per Day</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="userImage" class="form-label">Upload Your Photo *</label>
                            <input type="file" class="form-control" id="userImage" name="user_image" accept="image/*" required>
                        </div>

                        <div id="successMessage" class="success-message" style="display: none;"></div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="bookingForm" class="btn btn-primary">Submit Booking</button>
                </div>
            </div>
        </div>
    </div>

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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>    
<script>
        let currentSlides = {};

        function moveSlide(hotelId, direction) {
            const slider = document.getElementById(`slider-${hotelId}`);
            const images = slider.querySelectorAll('.slider-image');
            if (images.length === 0) return;

            if (!currentSlides[hotelId]) currentSlides[hotelId] = 0;

            currentSlides[hotelId] += direction;

            if (currentSlides[hotelId] < 0) currentSlides[hotelId] = images.length - 1;
            if (currentSlides[hotelId] >= images.length) currentSlides[hotelId] = 0;

            slider.style.transform = `translateX(-${currentSlides[hotelId] * 100}%)`;
        }

        function openBookingModal(hotelId, hotelName) {
            document.getElementById('hotelId').value = hotelId;
            document.getElementById('hotelName').value = hotelName;
            document.getElementById('modalHotelName').textContent = hotelName;
            document.getElementById('successMessage').style.display = 'none';
            document.getElementById('bookingForm').reset();

            const modal = new bootstrap.Modal(document.getElementById('bookingModal'));
            modal.show();
        }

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