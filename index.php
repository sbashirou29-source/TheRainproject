<?php 
require_once 'confi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <meta name="description" content="TheRain Estate - Find Homes, Sell, Rent in Cameroon">
    <meta name="theme-color" content="#0ea5e9">
    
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
<link rel="stylesheet" href="style.css">
  
<style>
/* 1. Global Reset & Variables */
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
    margin: 0;
}

main {
    width: 100%;
    margin: 0;
    padding: 0;
}

/* 2. Header & Navigation */
header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    z-index: 1000;
    background: var(--sky);
    color: white;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.header-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 20px;
    gap: 16px;
}

.brand { display: flex; align-items: center; gap: 12px; }
.brand img { width: 44px; height: 44px; border-radius: 8px; object-fit: cover; }
.brand-name { font-weight: 800; color: var(--bg); }
.brand-tagline { font-size: 13px; color: var(--bg); }

.nav { display: flex; gap: 18px; align-items: center; }
.nav a {
    color: var(--bg);
    text-decoration: none;
    font-weight: 600;
    padding: 8px 6px;
    position: relative;
    border-radius: 4px;
}

.nav a.active::after {
    content: '';
    position: absolute;
    left: 6px;
    right: 6px;
    bottom: 6px;
    height: 3px;
    background: var(--bg);
    opacity: 0.18;
    border-radius: 3px;
}

/* Hidden on desktop by default */
.menu-toggle {
    display: none;
    background: transparent;
    border: none;
    cursor: pointer;
    color: var(--bg);
}

/* 3. Hero Section & Slideshow */
.hero-section {
    position: relative;
    width: 100%;
    min-height: 100vh;
    display: flex;
    align-items: center;
    overflow: hidden;
}

.heroBackground { position: absolute; inset: 0; z-index: 0; }
.heroSlide { 
  position: absolute; inset: 0; background-size: cover; background-position: center; 
  opacity: 0; transition: opacity 1.2s ease-in-out; 
}
.heroSlide.active { opacity: 1; }
.heroOverlay { 
  position: absolute; inset: 0; 
  background: linear-gradient(to right, rgba(15,23,42,0.9), rgba(15,23,42,0.3)); 
  z-index: 1; 
}

.heroSlide {
    background-size: cover;
    background-position: center;
    opacity: 0;
    animation: heroFade 28s ease-in-out infinite;
}

@keyframes heroFade {
    0%, 14.285%, 100% { opacity: 1; }
    14.286%, 99.999% { opacity: 0; }
}

/* 4. Grid Layouts (Categories, Services, Search) */
.categories, .services { display: grid; gap: 16px; margin: 28px 0; }
.categories { grid-template-columns: repeat(1, 1fr); }
.services { grid-template-columns: repeat(1, 1fr); }

.search-main-row { display: flex; gap: 12px; flex-wrap: wrap; align-items: stretch; }
.input-group { flex: 1; min-width: 150px; display: flex; align-items: center; gap: 8px; }

.card, .service, .listing {
    background: var(--card);
    padding: 18px;
    border-radius: 12px;
    box-shadow: 0 6px 18px rgba(16,24,40,0.06);
}

.hero-grid {
    display: grid;
    grid-template-columns: 1.2fr 0.8fr;
    gap: 30px;
    max-width: 1200px;
    width: 100%;
    margin: 0 auto;
    padding: 0 20px;
    z-index: 3;
    box-sizing: border-box;
}

/* 5. Listing Card & Slider Logic */
.listing { overflow: hidden; padding: 0; min-width: 300px; }
.listing img { width: 100%; height: 180px; object-fit: cover; }

.card-slider { position: relative; height: 200px; overflow: hidden; background: var(--bg); }
.slides-container, .slides-track { display: flex; transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
.slides-container img, .slides-track img { min-width: 100%; object-fit: cover; }

.slider-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.9);
    border: none;
    border-radius: 50%;
    width: 36px;
    height: 36px;
    cursor: pointer;
    z-index: 10;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: opacity 0.3s;
}

.listing-card:hover .slider-btn, .listing:hover .slider-btn { opacity: 1; }
.btn-prev { left: 10px; }
.btn-next { right: 10px; }

/* 6. UI Components (Badges, Buttons) */
.cta-btn {
    background: var(--accent);
    color: var(--card);
    padding: 10px 20px;
    border-radius: 25px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: transform 0.2s;
}

.cta-btn:hover { transform: translateY(-3px); }

.badge { padding: 4px 10px; border-radius: 6px; font-weight: 800; font-size: 10px; }
.badge-green { background: var(--accent); color: var(--bg); }
.badge-orange { background: var(--rainbow-orange); color: var(--bg); }

/* 7. Responsive Media Queries - MOBILE FIRST APPROACH */

/* Extra Small Devices (320px - 479px) */
@media (max-width: 479px) {
    body { padding-top: 70px; }
    .header-inner { padding: 10px 12px; gap: 10px; }
    .brand img { width: 36px; height: 36px; }
    .brand-name { font-size: 14px; }
    .brand-tagline { font-size: 11px; }
    
    .hero-section { min-height: 50vh; }
    .hero-grid { gap: 15px; padding: 15px 10px; }
    .hero-title { font-size: 20px !important; margin-bottom: 10px !important; line-height: 1.2; }
    .hero-subtitle { font-size: 13px !important; margin-bottom: 15px !important; }
    .hero-content { z-index: 5; }
    .hero-image-container { display: none; }
    
    .search-card { padding: 15px; }
    .search-main-row { display: flex; gap: 10px; }
    .input-group { min-width: 100%; }
    .input-group input, select { font-size: 16px; padding: 10px; }
    .search-btn { width: 100%; font-size: 14px; }
    .search-filters { flex-direction: column; gap: 10px; }
    .search-filters select { width: 100%; }
    
    .categories { grid-template-columns: 1fr; }
    .services { grid-template-columns: 1fr; }
    .card, .service { padding: 12px; margin: 0; }
    .card img { height: 120px; }
    
    h1 { font-size: 18px; }
    h2 { font-size: 18px; margin: 15px 0; }
    h3 { font-size: 16px; }
    h4 { font-size: 14px; }
    h5 { font-size: 13px; }
    
    .container { padding: 15px 10px !important; margin: 0 !important; }
    .about { padding: 15px 10px !important; gap: 15px !important; flex-direction: column; }
    
    .cta-btn { padding: 8px 14px; font-size: 13px; min-width: 0; }
    .badge { font-size: 9px; padding: 3px 8px; }
   
    #contact { margin: 15px 10px; padding: 15px; max-width: none; }
    #formContainer form { padding: 0; }
    form input, form select, form textarea { width: 100%; padding: 10px; font-size: 16px; }
    
    .table-responsive { font-size: 12px; }
    table td, table th { padding: 8px 5px; }
    
    footer { padding: 20px 10px; }
    .footer-container { padding: 15px 10px; }
    .footer-container > div { grid-template-columns: 1fr; gap: 15px; }
    .footer-container h4 { font-size: 14px; }
}

/* Small Devices (480px - 767px) */
@media (min-width: 480px) and (max-width: 767px) {
    body { padding-top: 75px; }
    .header-inner { padding: 12px 15px; }
    
    .hero-section { min-height: 60vh; }
    .hero-grid { gap: 20px; padding: 15px 12px; }
    .hero-title { font-size: 24px !important; margin-bottom: 10px !important; }
    .hero-subtitle { font-size: 14px !important; margin-bottom: 20px !important; }
    .hero-image-container { display: none; }
    
    .search-main-row { flex-direction: column; gap: 10px; }
    .input-group, select { width: 100%; }
    .search-btn { width: 100%; }
    .search-filters { flex-direction: column; gap: 10px; }
    .search-filters select { width: 100%; }
    
    .categories { grid-template-columns: repeat(2, 1fr); gap: 12px; }
    .services { grid-template-columns: repeat(2, 1fr); gap: 15px; }
    .card, .service { padding: 15px; }
    
    .container { padding: 25px 15px !important; }
    .about { padding: 25px 15px !important; gap: 20px !important; flex-direction: column; }
    .footer-container { padding: 25px 15px; }
    .footer-container > div { grid-template-columns: repeat(1, 1fr); gap: 20px; }
    
    h2 { font-size: 22px; }
    h3 { font-size: 18px; }
    
    #contact { margin: 25px 15px; padding: 20px; }
    form input, form select, form textarea { font-size: 16px; }
    
    .testimonial { min-width: 95%; }
}

/* Medium Devices (768px - 991px) */
@media (min-width: 768px) and (max-width: 991px) {
    body { padding-top: 80px; }
    
    .hero-section { min-height: 70vh; }
    .hero-grid { gap: 25px; padding: 20px 15px; grid-template-columns: 1fr; }
    .hero-title { font-size: 32px !important; }
    .hero-subtitle { font-size: 16px !important; }
    .hero-image-container { display: block; max-width: 100%; }
    
    .search-main-row { flex-direction: row; gap: 12px; }
    .input-group { min-width: auto; flex: 1; }
    .search-btn { flex: 0.8; }
    .search-filters { gap: 10px; }
    
    .categories { grid-template-columns: repeat(2, 1fr); }
    .services { grid-template-columns: repeat(2, 1fr); gap: 25px; }
    
    .container { padding: 40px 20px; }
    .about { padding: 35px 20px !important; gap: 30px !important; flex-direction: row; }
    .about > div { flex: 1; }
    
    .footer-container > div { grid-template-columns: repeat(2, 1fr); gap: 25px; }
    
    #contact { margin: 35px 20px; }
    .contact-form-wrapper { grid-template-columns: 1fr; gap: 20px; }
    .contact-sidebar { width: 100%; }
}

/* Tablets & Desktop (992px and up) */
@media (min-width: 992px) {
    .categories { grid-template-columns: repeat(4, 1fr); }
    .services { grid-template-columns: repeat(4, 1fr); }
    .hero-grid { grid-template-columns: 1.2fr 0.8fr; }
    .hero-image-container { display: flex; }
    .about { flex-direction: row; gap: 40px; }
    .footer-container > div { grid-template-columns: 1fr 1fr 1.5fr; }
    .contact-form-wrapper { grid-template-columns: 1fr 360px; }
}

/* Desktop (1200px and up) */
@media (min-width: 1200px) {
    .services { grid-template-columns: repeat(4, 1fr); }
    .hero-grid { gap: 30px; }
    .container { max-width: 1200px; margin: 0 auto; }
}

/* Mobile Navigation (max-width: 992px) */
@media (max-width: 992px) {
    .hero-grid { grid-template-columns: 1fr !important; }
    .about { grid-template-columns: 1fr !important; flex-direction: column; }
    .footer-container > div { grid-template-columns: 1fr !important; }
    .hero-image-container { display: none; }
    
    .nav {
        position: fixed;
        left: -100%;
        top: 0;
        width: min(300px, 85vw);
        height: 100vh;
        background: var(--indigo);
        flex-direction: column;
        padding: 80px 24px 20px;
        z-index: 10001;
        transition: left 0.4s ease;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .nav.open { left: 0; box-shadow: -5px 0 15px rgba(0,0,0,0.3); }

    .menu-toggle { 
        display: inline-flex !important; 
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        width: 44px;
        height: 44px;
        padding: 0;
        z-index: 10002;
        margin-left: auto;
        border: none;
    }
    
    .nav a { 
        padding: 15px 10px; 
        font-size: 16px; 
        width: 100%; 
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .nav .cta-btn { width: 100%; justify-content: center; margin-top: 20px; }
    
    .close-btn { display: block !important; }
}

/* Additional Responsive Styles for All Sections */
.testimonial-track { 
    overflow-x: auto; 
    scroll-behavior: smooth; 
    padding-bottom: 10px;
    -webkit-overflow-scrolling: touch;
}
.testimonial { flex-shrink: 0; min-width: 90%; scroll-snap-align: start; }

.contact-form-wrapper { display: grid; gap: 24px; align-items: start; }

/* Responsive Banner Section */
section[style*="background-color: var(--brand)"] {
    padding: 40px 20px !important;
}

@media (max-width: 767px) {
    section[style*="background-color: var(--brand)"] {
        min-height: auto !important;
        padding: 25px 15px !important;
        gap: 15px !important;
    }
    section[style*="background-color: var(--brand)"] > div {
        min-width: 100% !important;
    }
}

/* Footer Responsiveness */
.footer-container { padding: 30px 20px; }

/* Form Input Responsiveness */
input[type="text"], 
input[type="email"], 
input[type="number"], 
input[type="tel"],
input[type="password"],
select, 
textarea {
    width: 100%;
    box-sizing: border-box;
    max-width: 100%;
}

/* Table Responsiveness */
.table-responsive { 
    overflow-x: auto; 
    -webkit-overflow-scrolling: touch;
    border-radius: 8px;
}

/* Image Responsiveness */
img { max-width: 100%; height: auto; }

/* Button Responsiveness */
button, .btn, .cta-btn { 
    min-height: 44px; 
    min-width: 44px;
    cursor: pointer;
    touch-action: manipulation;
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


/* Mobile Responsive Styling */
@media (max-width: 768px) {
    /* 1. Reset Containers */
    .container {
        padding: 40px 15px !important;
    }

    /* 2. Categories Grid: 2 columns on mobile instead of 1 for better use of space */
    .categories {
        display: grid !important;
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 15px !important;
    }
    
    .categories .card img {
        height: 100px !important; /* Smaller images for mobile */
    }

    /* 3. Services Grid: Stack 1 per row */
    .services {
        grid-template-columns: 1fr !important;
        gap: 20px !important;
    }

    /* 4. About Section: Stack image/text and align center */
    .about {
        flex-direction: column !important;
        text-align: center;
    }

    .about div {
        min-width: 100% !important;
    }

    .about ul {
        display: inline-block;
        text-align: left;
    }

    /* 5. Buttons: Make them full width for easier tapping */
    .about .cta-btn {
        display: block !important;
        margin: 10px 0 !important;
        width: 100%;
        box-sizing: border-box;
    }

    /* 6. Adjust Font Sizes */
    h2 {
        font-size: 28px !important;
    }
    
    #servicesTitle {
        font-size: 26px !important;
    }
}

/* Extra small screens (Phones) */
@media (max-width: 480px) {
    .categories {
        grid-template-columns: 1fr !important; /* Stack categories on very small phones */
    }
}

@media (max-width: 768px) {
    /* 1. Reduce section padding for smaller screens */
    #services {
        padding: 40px 15px !important;
    }

    /* 2. Scale down the main heading */
    #servicesTitle {
        font-size: 26px !important;
        margin-bottom: 8px !important;
    }

    /* 3. Adjust lead paragraph spacing */
    #services p.small {
        margin-bottom: 30px !important;
        font-size: 15px !important;
    }

    /* 4. Force grid to a single column stack */
    .services {
        grid-template-columns: 1fr !important;
        gap: 15px !important; /* Tighter gap for mobile */
    }

    /* 5. Optimize service cards for vertical flow */
    .service {
        padding: 20px !important; /* Slightly less padding to save space */
    }

    /* 6. Slightly smaller icons and headers for mobile balance */
    .service i {
        font-size: 28px !important;
        margin-bottom: 10px !important;
    }

    .service h3 {
        font-size: 18px !important;
        margin: 5px 0 !important;
    }
}
@media (max-width: 768px) {
    /* 1. Stack the text and the stats card vertically */
    #about {
        flex-direction: column !important;
        gap: 30px !important;
        padding: 40px 15px !important;
    }

    /* 2. Adjust heading size and center text for better mobile balance */
    #aboutTitle {
        font-size: 28px !important;
        text-align: center;
    }

    #about p {
        text-align: center;
        font-size: 15px !important;
    }

    /* 3. Center the list items */
    #about ul {
        display: table;
        margin: 20px auto 0 !important;
    }

    /* 4. Make CTA buttons stack and take full width */
    #about .cta-btn {
        display: block !important;
        width: 100%;
        text-align: center;
        margin-bottom: 12px !important;
        padding: 16px 20px !important; /* Larger touch target */
        box-sizing: border-box;
    }

    /* 5. Ensure the stats card takes full width */
    #about div[style*="flex: 1"] {
        min-width: 100% !important;
        padding: 20px !important; /* Slightly tighter padding */
    }

    /* 6. Adjust the Quick Stats grid for very small screens */
    #about .stats-grid {
        grid-template-columns: 1fr !important; /* Optional: stack stats if they look cramped */
    }
}
@media (max-width: 768px) {
    /* 1. Request Property Section */
    #request-property-section { /* Suggest adding this ID to that section */
        flex-direction: column !important;
        margin: 20px 0 !important;
        min-height: auto !important;
    }

    #request-property-section div:first-child {
        padding: 40px 20px !important;
        text-align: center;
        order: 1; /* Text first */
    }

    #request-property-section div:last-child {
        min-height: 250px;
        order: 2; /* Image second */
    }

    #request-property-section h2 {
        font-size: 28px !important;
    }

    #request-property-section a.tell {
        width: 100%;
        justify-content: center;
        box-sizing: border-box;
    }

    /* 2. Testimonial Section */
    #testimonials {
        padding: 40px 15px !important;
    }

    #testTitle {
        font-size: 22px !important; /* Scaled down for mobile screens */
        width: 90% !important;
        padding: 12px 15px !important;
        line-height: 1.3;
    }

    /* 3. Horizontal Scroll Behavior */
    .testimonial-track {
        display: flex !important;
        overflow-x: auto !important;
        scroll-snap-type: x mandatory;
        gap: 15px !important;
        padding-bottom: 15px;
        -webkit-overflow-scrolling: touch; /* Smooth scrolling on iOS */
    }

    .testimonial {
        flex: 0 0 85% !important; /* Shows a peek of the next card */
        scroll-snap-align: center;
        padding: 20px !important;
    }

    .testimonial p {
        font-size: 14px !important;
        line-height: 1.5;
    }

    /* Hide the "Swipe" instruction on desktop, show on mobile */
    .swipe-hint {
        display: block !important;
        font-size: 14px !important;
    }
}
@media (max-width: 768px) {
    /* 1. Contact Section Layout */
    #contact {
        padding: 40px 15px !important;
        margin: 20px auto !important;
    }

    #contact h2 {
        font-size: 26px !important;
    }

    /* Stack form and sidebar vertically */
    #contact > div:last-of-type {
        grid-template-columns: 1fr !important;
        gap: 30px !important;
    }

    /* 2. Form Adjustments */
    #contactForm {
        max-width: 100% !important;
    }

    #contactForm div[style*="display:flex"] {
        flex-direction: column !important;
        align-items: stretch !important;
        text-align: center;
    }

    #contactForm button {
        width: 100%;
        padding: 16px !important; /* Larger touch target */
    }

    /* 3. Sidebar/Map Adjustments */
    aside {
        order: 2; /* Move office info below form */
    }

    #map {
        height: 180px !important;
    }

    /* 4. Banner Section */
    section[style*="background: linear-gradient"] h2 {
        font-size: 24px !important;
        line-height: 1.3;
    }

    section[style*="background: linear-gradient"] a {
        display: block !important;
        width: 100%;
        box-sizing: border-box;
    }

    /* 5. Latest News Grid */
    section[style*="background-color: var(--bg)"] h2 {
        font-size: 28px !important;
    }

    section[style*="background-color: var(--bg)"] > div:last-of-type {
        grid-template-columns: 1fr !important; /* Stack news cards */
        gap: 20px !important;
    }

    /* 6. Footer Section */
    .footer-container > div {
        grid-template-columns: 1fr !important; /* Stack all footer columns */
        gap: 30px !important;
        text-align: center;
    }

    .footer-container div[style*="display: flex"] {
        justify-content: center;
    }

    .footer-container ul {
        display: inline-block;
        text-align: left;
    }
}


/* Testimonials - horizontally scrollable, professional look */
.testimonials{background:linear-gradient(180deg,#fff 0%, #362d38 100%);padding:36px;border-radius:12px;margin:32px 0}
.testimonial-track{display:flex;gap:16px;overflow:auto;padding:12px 6px;-webkit-overflow-scrolling:touch;scroll-snap-type:x mandatory}
.testimonial{flex:0 0 320px;background:#fff;border-radius:12px;padding:18px;box-shadow:0 6px 20px rgba(16,24,40,0.06);scroll-snap-align:start}
.testimonial p{color:#374151;font-size:15px;margin:0 0 12px}
.testimonial .meta{display:flex;gap:12px;align-items:center}
.testimonial .meta img{width:56px;height:56px;border-radius:9999px;object-fit:cover}
.testimonial .who{font-weight:700}
.testimonial .role{font-size:13px;color:var(--muted)}

</style>

</head>
<body>
<header class="header" style="background-color: #0ea5e9;">
<div class="header-inner">
<div class="brand">
<img src="img/logo1.jpg" alt="Apex Digital Homefinders">
<div>
<div style="font-weight:800; color: var(--indigo);">TheRain-<span style="color: var(--bg);">Estate</span></div>
<div style="font-size:13px;color: var(--bg);">Find Homes • Sell • Rent</div>
</div>
</div>
<button class="menu-toggle" id="menuToggle" aria-expanded="false" aria-controls="mainNav">
<i class="fas fa-bars"></i>
</button>
<nav id="mainNav" class="nav" role="navigation">
<button class="close-btn" id="closeBtn" aria-label="Close menu">
<i class="fas fa-times"></i>
</button>
<a href="#" aria-current="page" id="servicesLink"><i class="fas fa-home me-1"></i>Home</a>
<a href="listed.php">Listings</a>
<a href="#services" >Services</a>
<a href="about.php">About</a>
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
<main>
<section class="hero-section" style="border-bottom:solid 10px #0ea5e9;" aria-label="Hero" >
<!-- Background slides -->
<div class="heroBackground" aria-hidden="true">
<div class="heroSlide" style="background-image:url('http://localhost/Inventory%20system/wp-content/uploads/2025/11/1-3.jpg');"></div>
<div class="heroSlide" style="background-image:url('http://localhost/Inventory%20system/wp-content/uploads/2025/11/1-3.jpg');"></div>
<div class="heroSlide" style="background-image:url('img/ph-10139.jpg');"></div>
<div class="heroSlide" style="background-image:url('img/ph-10131_2\ -\ Copy.jpg');"></div>
<div class="heroSlide" style="background-image:url('img/ph-10163.jpg');"></div>
<div class="heroSlide" style="background-image:url('img/1-5.jpg');"></div>
<div class="heroSlide" style="background-image:url('img/3-4.jpg');"></div>
<!-- Add more slides as needed -->
<div class="heroOverlay"></div>
</div>
<div class="hero-grid">
<div class="hero-content">
<h1 class="hero-title" style="color: var(--bg); font-size:40px; margin:0 0 14px;">Discover Stunning Homes in Vibrant Locations</h1>
<p class="hero-subtitle" style="color: rgba(var(--bg-rgb),0.85); margin:0 0 18px;">We turn the promise of your perfect home in Cameroon into reality — expert knowledge, digital convenience, and a dedicated local team.</p>
<div class="search-card" role="search" aria-label="Property search">
<form id="searchForm" style="display: flex; flex-direction: column; background: rgba(255, 255, 255, 0.15); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); padding: 20px; border-radius: 16px; box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2); border: 1px solid rgba(255, 255, 255, 0.2); max-width: 900px; margin: 0 auto; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
  
  <!-- Main Search Row -->
  <div class="search-main-row" style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
    
    <div class="input-group" style="position: relative; flex: 2; min-width: 250px;">
      <i class="fas fa-map-marker-alt" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #64748b;"></i>
      <input type="text" id="searchAddress" placeholder="Address, City, ZIP" style="width: 100%; padding: 14px 16px 14px 40px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 15px; outline: none; background: white; box-sizing: border-box;">
    </div>

    <select id="searchType" style="flex: 1; min-width: 150px; padding: 14px 16px; border: 1px solid #e2e8f0; border-radius: 10px; font-size: 15px; outline: none; background: white; cursor: pointer; box-sizing: border-box;">
      <option value="">Any type</option>
      <option>Apartment</option>
      <option>House</option>
      <option>Condo</option>
      <option>Office</option>
    </select>

    <button class="search-btn" type="submit" style="background-color: #0ea5e9; color: white; padding: 14px 28px; border: none; border-radius: 10px; font-weight: 600; cursor: pointer; display: flex; align-items: center; gap: 8px; font-size: 15px; transition: filter 0.2s;">
      <i class="fas fa-search"></i> Search
    </button>
  </div>

  <!-- Filters Row -->
  <div class="search-filters" style="display: flex; gap: 10px; margin-top: 15px; flex-wrap: wrap;">
    <select id="minPrice" style="flex: 1; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; background: rgba(255, 255, 255, 0.9); outline: none; cursor: pointer;">
      <option value="">Min price</option>
      <option>50,000Fr</option>
      <option>150,000Fr</option>
    </select>
    
    <select id="maxPrice" style="flex: 1; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; background: rgba(255, 255, 255, 0.9); outline: none; cursor: pointer;">
      <option value="">Max price</option>
      <option>500,000Fr</option>
      <option>2,000,000Fr</option>
    </select>
    
    <select id="beds" style="flex: 1; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 13px; background: rgba(255, 255, 255, 0.9); outline: none; cursor: pointer;">
      <option value="">Beds</option>
      <option>1+</option>
      <option>2+</option>
      <option>3+</option>
    </select>
  </div>
</form>

<!-- Auto-search helper area -->
<div id="searchResults" style="margin-top:12px;"></div>
</div>
</div>
<div class="hero-image-container" style="display:flex; flex-direction:column; align-items:flex-end;">
<img src="img/1-3.jpg" alt="Modern Home" class="hero-img" style="width:100%; border-radius:12px; border:4px solid rgba(var(--bg-rgb),0.12);  height: 60vh; ">
<div style="margin-top:12px; background:rgba(var(--bg-rgb),0.06); color:#fff; padding:8px 12px; border-radius:8px; font-weight:700;">10+ Years Experience</div>
</div>
</div>
</section>
<!-- Categories -->
<section class="container" id="categories" aria-label="categories" style="padding:25px 20px;">
<h2 style="text-align:center; margin:0 0 8px; font-size:24px; font-weight:800; color: var(--sky);" class="md:text-3xl lg:text-4xl">Real Estate Categories</h2>
<p class="small" style="text-align:center; margin:0 auto 24px; max-width:700px; color: var(--muted);">Explore popular property groups we handle.</p>
<div class="categories" role="list" style="grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
<div class="card" role="listitem" style="text-align:center;">
<img src="img/ph-10119.jpg" alt="Residential property" style="width:100%; height:140px; object-fit:cover; border-radius:12px; margin-bottom:12px;">
<strong style="display:block; font-size:18px; font-weight:700; color: var(--indigo);">Residential</strong>
<div class="small" style="color: var(--muted);">Houses, apartments, hostels</div>
</div>
<div class="card" role="listitem" style="text-align:center;">
<img src="img/ph-10124.jpg" alt="Commercial property" style="width:100%; height:140px; object-fit:cover; border-radius:12px; margin-bottom:12px;">
<strong style="display:block; font-size:18px; font-weight:700; color:var(--indigo);">Commercial</strong>
<div class="small" style="color:#64748b;">Offices & retail spaces</div>
</div>
<div class="card" role="listitem" style="text-align:center;">
<img src="img/ph-10137.jpg" alt="Industrial property" style="width:100%; height:140px; object-fit:cover; border-radius:12px; margin-bottom:12px;">
<strong style="display:block; font-size:18px; font-weight:700; color:var(--indigo);">Industrial</strong>
<div class="small" style="color:#64748b;">Warehouses & industrial land</div>
</div>
<div class="card" role="listitem" style="text-align:center;">
<img src="img/ph-10163.jpg" alt="Land" style="width:100%; height:140px; object-fit:cover; border-radius:12px; margin-bottom:12px;">
<strong style="display:block; font-size:18px; font-weight:700; color:var(--indigo);">Land</strong>
<div class="small" style="color:#64748b;">Plots and development land</div>
</div>
</div>
</section>
<!-- NEW Services Section -->
<section class="container" id="services" aria-labelledby="servicesTitle" style="padding: 35px 20px; margin-bottom: 0px; margin-top: 0px;">
<h2 id="servicesTitle" style="text-align: center; margin: 0 0 12px; font-size: 32px; font-weight: 800; color: var(--indigo);">Our Services</h2>
<p class="small" style="text-align: center; margin: 0 auto 40px; font-size: 16px; font-weight: 500; color: var(--muted); max-width: 600px;">
Comprehensive real estate services tailored to your needs across Cameroon.
</p>
<div class="services" role="list" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 30px; text-align: center;">
<div class="service" role="listitem" style="padding: 30px; background: var(--card); border-radius: 20px; border: 1px solid #e2e8f0; transition: transform 0.3s ease;">
<i class="fas fa-search-location" aria-hidden="true" style="font-size: 32px; color: var(--indigo); margin-bottom: 15px;"></i>
<h3 style="margin: 10px 0 10px; font-size: 20px; font-weight: 700; color:var(--indigo);">Property Search</h3>
<p class="small" style="margin: 0; color: var(--muted); line-height: 1.6; font-weight: 400;">We find properties that match your budget and preferences across Cameroon.</p>
</div>
<div class="service" role="listitem" style="padding: 30px; background: var(--card); border-radius: 20px; border: 1px solid #e2e8f0; transition: transform 0.3s ease;">
<i class="fas fa-handshake" aria-hidden="true" style="font-size: 32px; color: var(--indigo); margin-bottom: 15px;"></i>
<h3 style="margin: 10px 0 10px; font-size: 20px; font-weight: 700; color:var(--indigo);">Buy & Sell Assistance</h3>
<p class="small" style="margin: 0; color: var(--muted); line-height: 1.6; font-weight: 400;">End-to-end support for buying or selling, including negotiations and documentation.</p>
</div>
<div class="service" role="listitem" style="padding: 30px; background: var(--card); border-radius: 20px; border: 1px solid #e2e8f0; transition: transform 0.3s ease;">
<i class="fas fa-building" aria-hidden="true" style="font-size: 32px; color: var(--indigo); margin-bottom: 15px;"></i>
<h3 style="margin: 10px 0 10px; font-size: 20px; font-weight: 700; color: var(--indigo);">Commercial Leasing</h3>
<p class="small" style="margin: 0; color: var(--muted); line-height: 1.6; font-weight: 400;">Office and retail space sourcing, lease negotiation and management.</p>
</div>
<div class="service" role="listitem" style="padding: 30px; background: var(--card); border-radius: 20px; border: 1px solid #e2e8f0; transition: transform 0.3s ease;">
<i class="fas fa-globe" aria-hidden="true" style="font-size: 32px; color: var(--indigo); margin-bottom: 15px;"></i>
<h3 style="margin: 10px 0 10px; font-size: 20px; font-weight: 700; color: var(--indigo);">Relocation Support</h3>
<p class="small" style="margin: 0; color: var(--muted); line-height: 1.6; font-weight: 400;">Local guidance for individuals and corporate teams relocating to new cities.</p>
</div>
</div>
</section>
<!-- END Services Section -->


<!-- RECENT LISTINGS SECTION: BAMENDA 6-CARD GRID -->
<section class="max-w-7xl mx-auto px-4 py-8" id="listings" style="margin-top: 0px;">
   <!-- This loads the section from your subfolder -->
<?php include 'listing.php'; ?>
</section>

<!-- /Who Are We-->
<section class="container about" id="about" aria-labelledby="aboutTitle" style="display: flex; gap: 40px; flex-wrap: wrap; align-items: flex-start; padding: 35px 20px;">
<div style="flex: 1; min-width: 300px;">
<h2 id="aboutTitle" style="font-size: 36px; font-weight: 800; color: var(--sky); margin-bottom: 16px;">Who Are We?</h2>
<p style="color:var(--muted); font-size: 16px; line-height: 1.6;">TheRain Estate is a local team of expert homefinders offering full-service experience across Cameroon. We combine local knowledge with modern digital tools to make your property search fast and secure.</p>
<ul style="margin-top:20px; color:var(--muted); list-style: none; padding: 0;">
<li style="margin-bottom: 8px;"><i class="fas fa-check-circle" style="color: var(--brand); margin-right: 8px;"></i> 5+ years experience in property management</li>
<li style="margin-bottom: 8px;"><i class="fas fa-check-circle" style="color: var(--brand); margin-right: 8px;"></i> 16 dedicated local experts</li>
<li style="margin-bottom: 8px;"><i class="fas fa-check-circle" style="color: var(--brand); margin-right: 8px;"></i> Buy • Sell • Rent • Consult</li>
</ul>
<div style="margin-top:24px">
<a class="cta-btn" href="#contact" title="Available 24/7 for viewings and consultations"
onmouseover="this.style.backgroundColor='var(--sky)'; this.style.transform='translateY(-2px)'"
onmouseout="this.style.backgroundColor='var(--accent)'; this.style.transform='translateY(0)'"
style="display: inline-block; padding: 14px 28px; text-decoration: none; border-radius: 10px; background-color: var(--accent); color: var(--bg); font-size: 18px; font-weight: 700; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(33,141,48,0.2);">
<i class="fas fa-phone" style="margin-right: 8px;"></i> Contact Us
</a>
<a class="cta-btn" href="requested_agent.php" title="Available 24/7 for viewings and consultations"
onmouseover="this.style.backgroundColor='var(--sky)'; this.style.transform='translateY(-2px)'"
onmouseout="this.style.backgroundColor='var(--accent)'; this.style.transform='translateY(0)'"`
style="display: inline-block; padding: 14px 28px; text-decoration: none; border-radius: 10px; background-color: var(--accent); color: var(--bg); font-size: 18px; font-weight: 700; transition: all 0.3s ease; box-shadow: 0 4px 12px rgba(33,141,48,0.2);">
<i class="fas fa-user-tie" style="margin-right: 8px;"></i> request to register as an Agent
</a>
</div>
</div>
<div style="flex: 1; min-width: 300px; background:var(--card); padding:24px; border-radius:16px; box-shadow:0 10px 30px rgba(16,24,40,0.08); border: 1px solid #f1f5f9;">
<h4 style="margin:0 0 16px; font-size: 20px; font-weight: 700; color: var(--indigo);">Quick Stats</h4>
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
<div style="background: var(--bg); padding: 12px; border-radius: 8px;">
<span style="display: block; font-size: 12px; color: var(--muted); text-transform: uppercase;">Active Listings</span>
<span style="font-size: 22px; font-weight: 800; color: var(--rainbow-orange);">1,240+</span>
</div>
<div style="background: var(--bg); padding: 12px; border-radius: 8px;">
<span style="display: block; font-size: 12px; color: var(--muted); text-transform: uppercase;">Happy Clients</span>
<span style="font-size: 22px; font-weight: 800; color: var(--indigo); margin-bottom: 8px;">3,500+</span>
<div style="height: 40px; width: 100%; border-radius: 4px; overflow: hidden;">
<img src="img/mark1.jpg" alt="NW Symbol" style="width: 100%; height: 100%; object-fit: cover; opacity: 0.8;">
</div>
</div>
</div>
<div style="position: relative; height: 200px; display: flex; justify-content: center; align-items: center; background: var(--bg); border-radius: 12px; border: 1px solid rgba(var(--muted-rgb),0.18); overflow: hidden;">
<canvas id="statChart" aria-label="Bamenda Region View" role="img" style="max-width: 95%; max-height: 90%;"></canvas>
</div>
<div style="margin-top:10px; font-size:12px; color: var(--muted); text-align: center;">Monthly Property Interest - Bamenda Region</div>
</div>
</section>
<!-- requesting property -->
<section style="display: flex; flex-wrap: wrap; background-color: var(--brand); color: var(--indigo); border-radius: 16px; overflow: hidden; margin: 25px 0; min-height: 350px; font-family: sans-serif;">
<div style="flex: 1; min-width: 300px; padding: 60px 40px; display: flex; flex-direction: column; justify-content: center;">
<h2 style="font-size: 36px; font-weight: 800; margin: 0 0 20px 0; line-height: 1.2;">
Request a Property?
</h2>
<p style="font-size: 16px; color: var(--bg); line-height: 1.6; margin-bottom: 30px; opacity: 0.9;">
Need help in getting your dream home? Let us guide you with confidence to the heart of your community. Just a call and a dream comes true.
</p>
<div style="display: inline-block;">
<a href="tel:+237674274377" class="tell"  style="display: inline-flex; align-items: center; background-color: var(--bg); color: var(--indigo);  padding: 14px 24px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: 18px;transition: all 0.3s ease;box-shadow: 0 4px 15px rgba(0,0,0,0.1); ">
<i class="fas fa-phone-alt" style="margin-right: 12px; color: var(--brand);"></i>
+237 674-274-377
</a>
</div>
</div>
<div style="flex: 1; min-width: 300px; position: relative; background: rgba(var(--card),0.65);">
<img src="img/africa.jpg" alt="Modern Living Room" style="width: 100%; height: 100%; object-fit: cover; display: block;">
</div>
</section>

<!-- testimonial section -->
<section class="container " id="testimonials" aria-labelledby="testTitle" style="padding: 60px 20px; width: 100%; background-color: #f8fafc; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;">
  
  <h2 id="testTitle" style="text-align: center; font-size: 32px; font-weight: 800; color: var(--indigo); margin: 0 auto 40px auto; width: fit-content; background: #ffffff; border-radius: 50px; padding: 12px 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); border: 1px solid #e2e8f0;"> 
    What Our Customers Say 
  </h2>

  <div class="testimonial-track" role="list" aria-label="Testimonials carousel" style="display: flex; gap: 25px; overflow-x: auto; padding: 20px 10px; scroll-behavior: smooth; -ms-overflow-style: none; scrollbar-width: none; width: 100%;">
    
    <!-- Testimonial 1 -->
    <figure class="testimonial" role="listitem" style="min-width: 320px; max-width: 320px; background: #ffffff; border-radius: 20px; padding: 30px; margin: 0; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; display: flex; flex-direction: column; justify-content: space-between; transition: transform 0.3s ease;">
      <p style="font-style: italic; color: #475569; line-height: 1.6; margin-bottom: 25px; font-size: 15px;">"Working with TheRain Estate was a game changer. From the first consultation they understood what home meant to us. We couldn't be happier."</p>
      <div class="meta" style="display: flex; align-items: center; gap: 15px;">
        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=60" alt="Usman" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #0ea5e9;">
        <div>
          <div class="who" style="font-weight: 700; color: #1e293b; font-size: 16px;">Usman Haman</div>
          <div class="role" style="color: #64748b; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Business man</div>
        </div>
      </div>
    </figure>

    <!-- Testimonial 2 -->
    <figure class="testimonial" role="listitem" style="min-width: 320px; max-width: 320px; background: #ffffff; border-radius: 20px; padding: 30px; margin: 0; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; display: flex; flex-direction: column; justify-content: space-between;">
      <p style="font-style: italic; color: #475569; line-height: 1.6; margin-bottom: 25px; font-size: 15px;">"Relocating felt daunting but TheRain Estate made it seamless. Their local expertise helped me find a safe, spacious home."</p>
      <div class="meta" style="display: flex; align-items: center; gap: 15px;">
        <img src="img/ducas.jpg" alt="Dorcas" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #0ea5e9;">
        <div>
          <div class="who" style="font-weight: 700; color: #1e293b; font-size: 16px;">Kinyang Dorcas</div>
          <div class="role" style="color: #64748b; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Student</div>
        </div>
      </div>
    </figure>

    <!-- Testimonial 3 -->
    <figure class="testimonial" role="listitem" style="min-width: 320px; max-width: 320px; background: #ffffff; border-radius: 20px; padding: 30px; margin: 0; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #f1f5f9; display: flex; flex-direction: column; justify-content: space-between;">
      <p style="font-style: italic; color: #475569; line-height: 1.6; margin-bottom: 25px; font-size: 15px;">"The transparency TheRain Estate provides is rare. No hidden fees, just honest service and great properties."</p>
      <div class="meta" style="display: flex; align-items: center; gap: 15px;">
        <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=200&q=60" alt="Usman" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #0ea5e9;">
        <div>
          <div class="who" style="font-weight: 700; color: #1e293b; font-size: 16px;">Usman Haman</div>
          <div class="role" style="color: #64748b; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Executive</div>
        </div>
      </div>
    </figure>

    <!-- Testimonial 4 -->
<figure class="testimonial" role="listitem" style="min-width: 350px; background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 24px; padding: 40px; margin: 0; box-shadow: 0 15px 35px rgba(0,0,0,0.07); border: 1px solid rgba(255,255,255,0.6); display: flex; flex-direction: column; justify-content: space-between;">
  <p style="font-style: italic; color: #334155; line-height: 1.8; margin-bottom: 30px; font-size: 16px;">"The legal guidance provided by TheRain Estate was invaluable. They handled all the land documentation in Douala perfectly, giving me total peace of mind."</p>
  <div class="meta" style="display: flex; align-items: center; gap: 15px;">
    <img src="https://unsplash.com" alt="Samuel" style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover; border: 3px solid #0ea5e9; box-shadow: 0 4px 10px rgba(14, 165, 233, 0.2);">
    <div>
      <div class="who" style="font-weight: 800; color: #0f172a; font-size: 17px;">Samuel Eto'o</div>
      <div class="role" style="color: #64748b; font-size: 12px; text-transform: uppercase; font-weight: 600; letter-spacing: 1px;">Lawyer</div>
    </div>
  </div>
</figure>

<!-- Testimonial 5 -->
<figure class="testimonial" role="listitem" style="min-width: 350px; background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 24px; padding: 40px; margin: 0; box-shadow: 0 15px 35px rgba(0,0,0,0.07); border: 1px solid rgba(255,255,255,0.6); display: flex; flex-direction: column; justify-content: space-between;">
  <p style="font-style: italic; color: #334155; line-height: 1.8; margin-bottom: 30px; font-size: 16px;">"As an expat, finding a reliable agency was hard until I found them. Their virtual tours allowed me to pick my apartment before I even landed."</p>
  <div class="meta" style="display: flex; align-items: center; gap: 15px;">
    <img src="https://unsplash.com" alt="Sarah" style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover; border: 3px solid #0ea5e9; box-shadow: 0 4px 10px rgba(14, 165, 233, 0.2);">
    <div>
      <div class="who" style="font-weight: 800; color: #0f172a; font-size: 17px;">Sarah Jenkins</div>
      <div class="role" style="color: #64748b; font-size: 12px; text-transform: uppercase; font-weight: 600; letter-spacing: 1px;">IT Consultant</div>
    </div>
  </div>
</figure>

<!-- Testimonial 6 -->
<figure class="testimonial" role="listitem" style="min-width: 350px; background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 24px; padding: 40px; margin: 0; box-shadow: 0 15px 35px rgba(0,0,0,0.07); border: 1px solid rgba(255,255,255,0.6); display: flex; flex-direction: column; justify-content: space-between;">
  <p style="font-style: italic; color: #334155; line-height: 1.8; margin-bottom: 30px; font-size: 16px;">"I've worked with many realtors in Bamenda, but TheRain Estate stands out for their honesty. They never push—they just listen and deliver."</p>
  <div class="meta" style="display: flex; align-items: center; gap: 15px;">
    <img src="https://unsplash.com" alt="Benson" style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover; border: 3px solid #0ea5e9; box-shadow: 0 4px 10px rgba(14, 165, 233, 0.2);">
    <div>
      <div class="who" style="font-weight: 800; color: #0f172a; font-size: 17px;">Benson Njie</div>
      <div class="role" style="color: #64748b; font-size: 12px; text-transform: uppercase; font-weight: 600; letter-spacing: 1px;">Engineer</div>
    </div>
  </div>
</figure>

<!-- Testimonial 7 -->
<figure class="testimonial" role="listitem" style="min-width: 350px; background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 24px; padding: 40px; margin: 0; box-shadow: 0 15px 35px rgba(0,0,0,0.07); border: 1px solid rgba(255,255,255,0.6); display: flex; flex-direction: column; justify-content: space-between;">
  <p style="font-style: italic; color: #334155; line-height: 1.8; margin-bottom: 30px; font-size: 16px;">"Managing properties from abroad used to be a nightmare. Now, with their property management team, my rentals are always full and well-maintained."</p>
  <div class="meta" style="display: flex; align-items: center; gap: 15px;">
    <img src="https://unsplash.com" alt="Grace" style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover; border: 3px solid #0ea5e9; box-shadow: 0 4px 10px rgba(14, 165, 233, 0.2);">
    <div>
      <div class="who" style="font-weight: 800; color: #0f172a; font-size: 17px;">Grace Foncha</div>
      <div class="role" style="color: #64748b; font-size: 12px; text-transform: uppercase; font-weight: 600; letter-spacing: 1px;">Investor</div>
    </div>
  </div>
</figure>

<!-- Testimonial 8 -->
<figure class="testimonial" role="listitem" style="min-width: 350px; background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-radius: 24px; padding: 40px; margin: 0; box-shadow: 0 15px 35px rgba(0,0,0,0.07); border: 1px solid rgba(255,255,255,0.6); display: flex; flex-direction: column; justify-content: space-between;">
  <p style="font-style: italic; color: #334155; line-height: 1.8; margin-bottom: 30px; font-size: 16px;">"Fast, efficient, and friendly! I found a perfect office space for my start-up within a week. Highly recommended for business owners."</p>
  <div class="meta" style="display: flex; align-items: center; gap: 15px;">
    <img src="https://unsplash.com" alt="David" style="width: 55px; height: 55px; border-radius: 50%; object-fit: cover; border: 3px solid #0ea5e9; box-shadow: 0 4px 10px rgba(14, 165, 233, 0.2);">
    <div>
      <div class="who" style="font-weight: 800; color: #0f172a; font-size: 17px;">David Taku</div>
      <div class="role" style="color: #64748b; font-size: 12px; text-transform: uppercase; font-weight: 600; letter-spacing: 1px;">Entrepreneur</div>
    </div>
  </div>
</figure>

  </div>

  <div style="margin-top:30px; font-size:14px; color:#94a3b8; text-align: center; width: 100%; display: flex; align-items: center; justify-content: center; gap: 10px;">
    <i class="fas fa-arrows-alt-h"></i> 
    <span>Swipe horizontally to see more stories</span>
  </div>
</section>


<section class="container" id="contact" style="margin:25px auto; max-width: 1200px;">
    <div style="text-align: center; margin-bottom: 30px;">
        <h2 style="font-size: 36px; color:var(--indigo); font-weight: 800; margin: 0;">Request a Property or Callback</h2>
        <p class="small" style="font-size: 18px; color: #666;">Tell us your requirements and one of our agents will contact you shortly.</p>
    </div>

    <div style="display:grid; grid-template-columns:1fr 360px; gap:24px; align-items:start">
        <div id="formContainer">
          <!-- Submit to the PHP file containing the processing logic -->
<form id="contactForm" action="demand-request.php" method="POST" style="display:grid; gap:10px; max-width:680px">
    
    <input type="text" name="name" id="userName" placeholder="Your name" required
        style="padding:12px; border-radius:8px; border:1px solid var(--muted); font-size: 16px;">
    
    <!-- Required by PHP: property_type -->
    <select name="property_type" required style="padding:12px; border-radius:8px; border:1px solid var(--muted); font-size: 16px;">
        <option value="" disabled selected>Select Property Type</option>
        <option value="Apartment">Apartment</option>
        <option value="House">House</option>
        <option value="Land">Land</option>
    </select>

    <!-- Required by PHP: budget -->
    <input type="number" name="budget" placeholder="Your Budget (Frs)" required
        style="padding:12px; border-radius:8px; border:1px solid var(--muted); font-size: 16px;">

    <!-- Required by PHP: location -->
    <input type="text" name="location" placeholder="Preferred Location" required
        style="padding:12px; border-radius:8px; border:1px solid var(--muted); font-size: 16px;">
    
    <input type="tel" name="phone" id="userPhone" placeholder="+237-..." required
        style="padding:12px; border-radius:8px; border:1px solid var(--muted); font-size: 16px;">
    
    <textarea name="message" rows="4" placeholder="What are you looking for?" required 
        style="padding:12px; border-radius:8px; border:1px solid var(--muted); font-size: 16px;"></textarea>
    
    <div style="display:flex; gap:15px; align-items:center; margin-top: 10px;">
        <button type="submit" style="padding: 12px 24px; background-color: var(--brand); color: var(--bg); border: none; border-radius: 8px; font-weight: 700; cursor: pointer; transition: 0.3s;">
            Send Request
        </button>
        <div class="small" style="color:var(--muted)">Or call us: <strong>+237-674-574-377</strong></div>
    </div>
</form>

        </div>

        <!-- Sidebar Info -->
        <aside style="background:var(--card); padding:20px; border-radius:12px; box-shadow:0 10px 30px rgba(16,24,40,0.06); border: 1px solid #f0f0f0;">
            <h4 style="margin:0 0 8px; font-size: 20px;">Office</h4>
            <div class="small" style="font-size: 15px;">Cameroon, Bamenda, Commercial Avenue</div>
            <div style="margin-top:15px"><strong style="font-size: 16px;">Hours</strong>
                <div class="small" style="margin-top:6px; line-height: 1.5; color: var(--muted);">
                    Mon Closed <br> Tue–Sat 07:00–20:00 <br> Sun 08:00–18:00
                </div>
            </div>
            <div style="margin-top:15px">
                <div id="map" style="height:220px; border-radius:8px; overflow:hidden; background: var(--card);">
                    <!-- Map Placeholder -->
                </div>
            </div>
        </aside>
    </div>
</section>

<!-- Banner Section -->

     <section style="background: linear-gradient(rgba(var(--brand-rgb), 0.8), rgba(var(--brand-rgb), 0.8)), url('img/5-1.jpg'); background-size: cover; background-position: center; padding: 35px 20px; text-align: center; color: var(--card);">
<h2 style="font-size: 32px; font-weight: 800; margin-bottom: 20px; color: var(--indigo);">We're here to help! Call Us Today!</h2>
<a href="tel:+237674574377" style="display: inline-block; background: var(--bg); color: var(--indigo); padding: 12px 30px; border-radius: 5px; text-decoration: none; font-weight: bold; font-size: 18px; transition: 0.3s;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)';">
+237-674-574-377 &rarr;
</a>
</section>
<!-- Latest News Section -->
<section style="background-color: var(--bg); padding: 35px 20px; text-align: center; font-family: sans-serif;">
<div style="margin-bottom: 40px;">
<h3 style="color: var(--brand); font-size: 20px; font-weight: 700; text-transform: uppercase; margin: 0;">Latest News</h3>
<h2 style="font-size: 36px; font-weight: 800; color: var(--indigo); margin: 10px 0;">Articles On Real Estate</h2>
</div>
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 25px; max-width: 1200px; margin: 0 auto;">
<div style="background: var(--card); padding: 40px 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: left;">
<h4 style="font-size: 24px; font-weight: 800; margin: 0 0 15px 0; color: rgb(var(--indigo));">Hello World!!</h4>
<p style="color: var(--muted); font-size: 15px; line-height: 1.6; margin-bottom: 30px;">
Welcome to Best Digital Housing. This is your first post. Edit or delete it, then start writing!
</p>
<div style="color: var(--rainbow-orange); font-weight: 700; font-size: 14px;">Nov 13, 2025</div>
</div>
<div style="background: var(--card); padding: 40px 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: left;">
<h4 style="font-size: 24px; font-weight: 800; margin: 0 0 15px 0; color: var(--muted);">Hello Cameroon!!</h4>
<p style="color: var(--muted); font-size: 15px; line-height: 1.6; margin-bottom: 30px;">
Welcome to WordPress. This is your first post. Edit or delete it, then start writing!
</p>
<div style="color: var(--rainbow-orange); font-weight: 700; font-size: 14px;">Nov 13, 2025</div>
</div>
<div style="background: var(--card); padding: 40px 30px; border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); text-align: left;">
<h4 style="font-size: 24px; font-weight: 800; margin: 0 0 15px 0; color: var(--muted);">Hello Bamenda!!</h4>
<p style="color: var(--muted); font-size: 15px; line-height: 1.6; margin-bottom: 30px;">
Welcome to WordPress. This is your first post. Edit or delete it, then start writing!
</p>
<div style="color: var(--rainbow-orange); font-weight: 700; font-size: 14px;">Nov 13, 2025</div>
</div>
</div>
</section>
<section class="footer-container" style="background:var(--bg); padding: 40px 20px; font-family: sans-serif; border-top: 1px solid #eee;">
<div style="max-width: 1200px; margin: 0 auto; display: grid; grid-template-columns: 1fr 1fr 1.5fr; gap: 40px; align-items: start;">
<div>
<h2 style="font-size: 24px; margin: 0 0 15px 0; color: var(--muted);">TheRain<br>Estate</h2>
<p style="font-size: 14px; line-height: 1.6; color: var(--muted); margin-bottom: 25px;">
At ADH, we bring your dream home within reach—smarter, faster and tailored just for you. Whether you’re buying, selling or exploring, your future home awaits and we’re here to guide you every step of the way.
</p>
<div style="font-size: 14px; color: var(--muted);">
<strong>Call Us</strong><br>
<span style="color: var(--muted);">+237-674-574-377 / +237-677-801-638</span>
</div>
</div>
<div>
<h3 style="font-size: 18px; margin: 0 0 20px 0; color: var(--muted);">Business Hours</h3>
<ul style="list-style: none; padding: 0; margin: 0; font-size: 14px; line-height: 2; color: var(--muted);">
<li>Monday : <span style="color:var(--muted)">Closed</span></li>
<li>Tuesday : 07:00 am – 08:00 pm</li>
<li>Wednesday : 07:00 am – 08:00 pm</li>
<li>Thursday : 07:00 am – 08:00 pm</li>
<li>Friday : 08:00 am – 8:00 pm</li>
<li>Saturday : 08:00 am – 07:00 pm</li>
<li>Sunday : 08:00 am – 06:00 pm</li>
</ul>
<div style="margin-top: 25px; display: flex; gap: 15px;">
<span style="width: 24px; height: 24px; background: var(--rainbow-orange); border-radius: 50%; display: inline-block;"></span>
<span style="width: 24px; height: 24px; background: var(--rainbow-orange); border-radius: 50%; display: inline-block;"></span>
<span style="width: 24px; height: 24px; background: var(--rainbow-orange); border-radius: 50%; display: inline-block;"></span>
</div>
</div>
<div style="border-radius: 12px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.1); background: #fff; border: 1px solid #eee; height: 100%;">
<div style="background: var(--rainbow-orange); color: #fff; padding: 15px; text-align: center; font-weight: 800; font-size: 18px;">
OFFICE SCHEDULE
</div>
<div style="padding: 20px;">
<table style="width: 100%; border-collapse: collapse; font-size: 14px; color: #333;">
<tr style="border-bottom: 1px solid #f0f0f0;">
<td style="padding: 10px 0; font-weight: 600;">Monday</td>
<td style="padding: 10px 0; text-align: right; color: var(--rainbow-orange); font-weight: 700;">CLOSED</td>
</tr>
<tr style="border-bottom: 1px solid #f0f0f0;">
<td style="padding: 10px 0; font-weight: 600;">Tue - Thu</td>
<td style="padding: 10px 0; text-align: right;">07:00 am – 08:00 pm</td>
</tr>
<tr style="border-bottom: 1px solid #f0f0f0;">
<td style="padding: 10px 0; font-weight: 600;">Friday</td>
<td style="padding: 10px 0; text-align: right;">08:00 am – 08:00 pm</td>
</tr>
<tr style="border-bottom: 1px solid #f0f0f0;">
<td style="padding: 10px 0; font-weight: 600;">Saturday</td>
<td style="padding: 10px 0; text-align: right;">08:00 am – 07:00 pm</td>
</tr>
<tr>
<td style="padding: 10px 0; font-weight: 600;">Sunday</td>
<td style="padding: 10px 0; text-align: right;">08:00 am – 06:00 pm</td>
</tr>
</table>
</div>
<div style="height: 60px; background: linear-gradient(to bottom, var(--bg), var(--bg)); border-top: 1px solid #eee; display: flex; align-items: center; justify-content: center;">
<span style="font-size: 12px; color: var(--muted); letter-spacing: 1px;">APEX DIGITAL HOMEFINDERS</span>
</div>
</div>
</div>
</section>
</main>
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
 * UI INITIALIZATION & NAVIGATION
 */
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');
    const closeBtn = document.getElementById('closeBtn');
    const overlay = document.getElementById('overlay');
    const servicesLink = document.getElementById('servicesLink');

    function openMenu() {
        mainNav.classList.add('open');
        if(overlay) overlay.classList.add('active');
        menuToggle.setAttribute('aria-expanded', 'true');
    }

    function closeMenu() {
        mainNav.classList.remove('open');
        if(overlay) overlay.classList.remove('active');
        menuToggle.setAttribute('aria-expanded', 'false');
    }

    if(menuToggle) menuToggle.addEventListener('click', () => {
        mainNav.classList.contains('open') ? closeMenu() : openMenu();
    });
    
    if(closeBtn) closeBtn.addEventListener('click', closeMenu);
    if(overlay) overlay.addEventListener('click', closeMenu);

    // Close menu on link click (mobile) and handle hash active states
    mainNav.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => { if (window.innerWidth <= 900) closeMenu(); });
    });

    const updateActiveState = () => {
        if (window.location.hash === '#services') servicesLink?.classList.add('active');
        else servicesLink?.classList.remove('active');
    };
    window.addEventListener('hashchange', updateActiveState);
    updateActiveState();
});

/**
 * LISTING SLIDER LOGIC
 * Fixed to prevent event bubbling (clicking arrows won't trigger the card link)
 */
function moveSlider(button, direction) {
    const card = button.closest('.listing-card');
    const track = card.querySelector('.slides-track');
    const totalImages = track.querySelectorAll('img').length;
    
    let currentIndex = parseInt(track.getAttribute('data-pos')) || 0;
    currentIndex += direction;

    if (currentIndex >= totalImages) currentIndex = 0;
    if (currentIndex < 0) currentIndex = totalImages - 1;

    track.style.transform = `translateX(-${currentIndex * 100}%)`;
    track.setAttribute('data-pos', currentIndex);
}

/**
 * SORTING ENGINE
 * Reorders cards based on data-price or data-date attributes
 */
function sortListings() {
    const grid = document.getElementById('listingGrid');
    const cards = Array.from(grid.getElementsByClassName('listing-card'));
    const sortVal = document.getElementById('priceSort').value;

    cards.sort((a, b) => {
        const priceA = parseInt(a.getAttribute('data-price'));
        const priceB = parseInt(b.getAttribute('data-price'));
        const dateA = new Date(a.getAttribute('data-date'));
        const dateB = new Date(b.getAttribute('data-date'));

        if (sortVal === 'low') return priceA - priceB;
        if (sortVal === 'high') return priceB - priceA;
        if (sortVal === 'newest') return dateB - dateA;
        return 0;
    });

    grid.innerHTML = '';
    cards.forEach(card => grid.appendChild(card));
}

/**
 * FORM HANDLING (AJAX)
 */
const contactForm = document.getElementById('contactForm');
if(contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const name = document.getElementById('userName')?.value || "Guest";
        const phone = document.getElementById('userPhone')?.value || "";
        const formContainer = document.getElementById('formContainer');

        fetch('demand-request.php', { method: 'POST', body: formData })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                formContainer.innerHTML = `
                    <div style="padding: 20px; border-radius: 8px; background-color: var(--card); border: 1px solid rgba(var(--muted-rgb),0.25); color: var(--indigo);">
                        <h3 style="margin-top: 0; color: var(--accent);">✓ Request Received!</h3>
                        <p>Thank you <strong>${name}</strong>, an agent will call you at <strong>${phone}</strong> shortly.</p>
                        <p style="font-size: 14px; color: var(--muted); margin-top: 10px;">Expected callback within 2-4 hours.</p>
                    </div>`;
                contactForm.style.display = 'none';
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(err => {
            console.error('Error:', err);
            alert('Something went wrong. Please try again or call us directly.');
        });
    });
}

/**
 * UTILITIES (Hero Rotation & Map)
 */
let currentHero = 0;
const heroSlides = document.querySelectorAll('.heroSlide');
setInterval(() => {
    if(!heroSlides.length) return;
    heroSlides.forEach(s => s.classList.remove('active'));
    currentHero = (currentHero + 1) % heroSlides.length;
    heroSlides[currentHero].classList.add('active');
}, 5000);

// Load fallback Map iframe
window.addEventListener('DOMContentLoaded', function() {
    const mapDiv = document.getElementById('map-container');
    if(mapDiv){
        const iframe = document.createElement('iframe');
        iframe.src = "https://google.com";
        iframe.width = iframe.height = "100%";
        iframe.style.border = "0";
        iframe.loading = "lazy";
        mapDiv.appendChild(iframe);
    }
});
</script>

</body>
</html>
