
<?php
require_once 'confi.php';

// Database connection
$conn = new mysqli('localhost', 'root', '', 'hfinder');
if ($conn->connect_error) die('Connection failed: ' . $conn->connect_error);



// Fetch property details based on ID
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$p = $result->fetch_assoc();

if (!$p) {
    die("Property not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($p['title']) ?> | Bamenda Estates</title>
    <script src="https://tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cloudflare.com">
     <script src="https://tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cloudflare.com">
     <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero-gallery {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 8px;
            height: 500px;
        }
        .hero-gallery .main-image {
            grid-row: span 2;
        }
        .hero-gallery .side-images {
            display: grid;
            grid-template-rows: 1fr 1fr;
            gap: 8px;
        }
        @media (max-width: 768px) {
            .hero-gallery {
                grid-template-columns: 1fr;
                height: auto;
            }
            .hero-gallery .main-image {
                grid-row: span 1;
                height: 300px;
            }
            .hero-gallery .side-images {
                display: none;
            }
        }
    </style>
    <style>
        :root {
            --apex-red: #DD183B;
            --apex-green: #4ADE80;
        }

        /* Hero Gallery Grid Logic from PDF Page 1 & 2 */
        .hero-gallery {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 12px;
            height: 550px;
        }
        .main-image-container { grid-row: span 2; position: relative; }
        .side-images-container { display: grid; grid-template-rows: 1fr 1fr; gap: 12px; }

        @media (max-width: 768px) {
            .hero-gallery { grid-template-columns: 1fr; height: 350px; }
            .side-images-container { display: none; }
        }

        .gallery-img { width: 100%; height: 100%; object-fit: cover; border-radius: 12px; cursor: pointer; transition: 0.3s; }
        .gallery-img:hover { opacity: 0.9; transform: scale(1.01); }

        /* Lightbox Overlay */
        #lightbox {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.95);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            flex-direction: column;
        }
        
        .sticky-form { position: sticky; top: 100px; }
        input:focus { border-color: var(--apex-red) !important; outline: none; box-shadow: 0 0 0 3px rgba(221, 24, 59, 0.1); }
    </style>
    <style>
        :root { --apex-red: #DD183B; --apex-green: #4ADE80; }
        .hero-gallery {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 12px;
            height: auto; /* Allow height to adjust */
        }
        .image-container {
            width: 100%;
            max-height: 600px;
            overflow: hidden;
            aspect-ratio: 16/9;
        }
        .image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 12px;
            cursor: pointer;
            transition: 0.3s;
        }
        .image-container img:hover {
            opacity: 0.9;
            transform: scale(1.01);
        }
        .main-image-container {
            grid-row: span 2;
            position: relative;
        }
        .side-images-container {
            display: grid;
            grid-template-rows: 1fr 1fr;
            gap: 12px;
        }
        @media (max-width: 768px) {
            .hero-gallery {
                grid-template-columns: 1fr;
                height: auto;
            }
            .main-image-container {
                grid-row: span 1;
            }
            .side-images-container {
                display: none;
            }
        }
        @media (max-width: 768px) { .hero-gallery { grid-template-columns: 1fr; height: 350px; } .side-images-container { display: none; } }
    </style>
    <style>
        #lightbox { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.9); z-index: 100; justify-content: center; align-items: center; flex-direction: column; }
        .hero-gallery { display: grid; grid-template-columns: 2fr 1fr; gap: 10px; height: 500px; }
        .gallery-img { width: 100%; height: 100%; object-fit: cover; border-radius: 12px; cursor: pointer; transition: 0.3s; }
        .gallery-img:hover { opacity: 0.9; }
        .main-image-container { position: relative; }
        .side-images-container { display: grid; grid-template-rows: 1fr 1fr; gap: 10px; }
    </style>
    <style>
        :root { --apex-red: #DD183B; --apex-green: #4ADE80; }
        .hero-gallery { display: grid; grid-template-columns: 2fr 1fr; gap: 12px; height: 550px; }
        .main-image-container { grid-row: span 2; position: relative; }
        .side-images-container { display: grid; grid-template-rows: 1fr 1fr; gap: 12px; }
        @media (max-width: 768px) {
            .hero-gallery { grid-template-columns: 1fr; height: 350px; }
            .side-images-container { display: none; }
        }
        .gallery-img { width: 100%; height: 100%; object-fit: cover; border-radius: 12px; cursor: pointer; transition: 0.3s; }
        .gallery-img:hover { opacity: 0.9; transform: scale(1.01); }
        #lightbox { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 1000; align-items: center; justify-content: center; flex-direction: column; }
        .sticky-form { position: sticky; top: 100px; }
    </style>
    <style>
        :root { --apex-red: #DD183B; --apex-green: #4ADE80; }
        .hero-gallery { display: grid; grid-template-columns: 2fr 1fr; gap: 12px; height: 550px; }
        .main-image-container { grid-row: span 2; position: relative; }
        .side-images-container { display: grid; grid-template-rows: 1fr 1fr; gap: 12px; }
        @media (max-width: 768px) {
            .hero-gallery { grid-template-columns: 1fr; height: 350px; }
            .side-images-container { display: none; }
        }
        .gallery-img { width: 100%; height: 100%; object-fit: cover; border-radius: 12px; cursor: pointer; transition: 0.3s; }
        .gallery-img:hover { opacity: 0.9; transform: scale(1.01); }
        #lightbox { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 1000; align-items: center; justify-content: center; flex-direction: column; }
        .sticky-form { position: sticky; top: 100px; }
        input:focus { border-color: var(--apex-red) !important; outline: none; box-shadow: 0 0 0 3px rgba(221, 24, 59, 0.1); }
    </style>
</head>
<body class="bg-slate-50 text-slate-900">

<header class="bg-white border-b border-slate-200 sticky top-0 z-50">
    <div class="container mx-auto px-4 py-4 flex justify-between items-center">
        <h1 class="text-2xl font-black tracking-tighter">BAMENDA<span class="text-[#DD183B]">ESTATES</span></h1>
        <a href="listed.php" class="text-slate-500 font-bold hover:text-[#DD183B] transition-all">
            <i class="fas fa-arrow-left mr-2"></i>Back to listings
        </a>
    </div>
</header>

<section class="container mx-auto px-4 py-8">
    <div class="hero-gallery">
        <?php
        $images = [];
        for ($i = 1; $i <= 7; $i++) {
            if (!empty($p['img' . $i])) {
                $images[] = $p['img' . $i];
            }
        }
        if (!empty($images)):
        ?>
        <div class="main-image-container image-container">
            <img src="uploads/<?php echo htmlspecialchars($images[0]); ?>" onclick="openLightbox(0)">
            <button onclick="openLightbox(0)" class="absolute bottom-6 right-6 bg-white/95 px-6 py-3 rounded-xl font-bold text-sm shadow-xl hover:bg-white">
                <i class="fas fa-images mr-2 text-[#DD183B]"></i>View All Photos
            </button>
        </div>
        <div class="side-images-container">
            <div class="image-container">
                <img src="uploads/<?php echo htmlspecialchars($images[1] ?? $images[0]); ?>" onclick="openLightbox(1)">
            </div>
            <div class="image-container relative cursor-pointer" onclick="openLightbox(2)">
                <img src="uploads/<?php echo htmlspecialchars($images[2] ?? $images[0]); ?>">
                <div class="absolute inset-0 bg-black/40 rounded-xl flex items-center justify-center">
                    <span class="text-white font-bold text-lg">+ More Photos</span>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div class="main-image-container image-container">
            <img src="default.jpg">
        </div>
        <?php endif; ?>
    </div>
</section>

<section class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-12">
        <div class="lg:col-span-3">
            <div class="flex items-center gap-3 mb-4">
                <span class="bg-[#4ADE80] text-white text-[10px] font-black px-3 py-1 rounded-full uppercase">Verified Listing</span>
                <span class="text-slate-400 font-bold text-xs uppercase tracking-widest"><?= htmlspecialchars($p['type'] ?? 'Property') ?></span>
            </div>
            <h1 class="text-5xl font-black text-slate-900 mb-6 uppercase tracking-tight"><?= htmlspecialchars($p['title']) ?></h1>
            
            <div class="flex gap-10 py-8 border-y border-slate-200 mb-8">
                <div>
                    <p class="text-3xl font-black text-[#DD183B]"><?= number_format($p['price_fr']) ?> <span class="text-sm">Frs</span></p>
                    <p class="text-xs font-bold text-slate-400 uppercase">Price</p>
                </div>
                <div>
                    <p class="text-3xl font-black">N/A</p>
                    <p class="text-xs font-bold text-slate-400 uppercase">Bedrooms</p>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
                <div class="flex items-center gap-2">
                    <i class="fas fa-map-marker-alt text-[#DD183B]"></i>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase">Location</p>
                        <p class="text-sm font-semibold"><?php echo htmlspecialchars($p['location'] ?? 'N/A'); ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-globe text-[#DD183B]"></i>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase">Region</p>
                        <p class="text-sm font-semibold"><?php echo htmlspecialchars($p['region'] ?? 'N/A'); ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-city text-[#DD183B]"></i>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase">Town</p>
                        <p class="text-sm font-semibold"><?php echo htmlspecialchars($p['town'] ?? 'N/A'); ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-home text-[#DD183B]"></i>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase">Category</p>
                        <p class="text-sm font-semibold"><?php echo htmlspecialchars($p['category'] ?? 'N/A'); ?></p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-ruler-combined text-[#DD183B]"></i>
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase">Land Unit</p>
                        <p class="text-sm font-semibold"><?php echo htmlspecialchars($p['land_unit'] ?: 'N/A'); ?></p>
                    </div>
                </div>
            </div>
                
            </div>
                <!-- Metadata Icons -->
           

            <h3 class="text-2xl font-bold mb-4">Overview</h3>
            <p class="text-lg text-slate-600 leading-relaxed mb-8">
                <?php echo htmlspecialchars($p['description'] ?? 'No description available.'); ?>
            </p>

          

            <h2 class="text-2xl font-bold text-gray-900 mb-6">Amenities & Features</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-12">
                <div class="flex items-center"><i class="fas fa-shield-alt text-[#DD183B] mr-3"></i><span>Secure Environment</span></div>
                <div class="flex items-center"><i class="fas fa-car text-[#DD183B] mr-3"></i><span>Ample Parking</span></div>
                <div class="flex items-center"><i class="fas fa-tint text-[#DD183B] mr-3"></i><span>Constant Water</span></div>
                <div class="flex items-center"><i class="fas fa-bolt text-[#DD183B] mr-3"></i><span>Stable Power</span></div>
                <div class="flex items-center"><i class="fas fa-road text-[#DD183B] mr-3"></i><span>Easy Access</span></div>
                <div class="flex items-center"><i class="fas fa-eye text-[#DD183B] mr-3"></i><span>Modern Design</span></div>
            </div>
        </div>

        

        <!-- Sticky Sidebar Form -->
        <div class="lg:col-span-2">
            <div class="sticky-form bg-white border border-slate-200 rounded-3xl p-8 shadow-2xl">
                <h3 class="text-2xl font-black text-slate-900 mb-2">Request Visit</h3>
                <p class="text-slate-400 text-sm mb-8">Submit your details and an agent will contact you immediately to schedule a viewing.</p>
                
                <!-- Success Message Container (Hidden by default) -->
<div id="successMessage" class="hidden mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-xl text-center">
    <p class="font-bold text-lg">Thank you, <span id="userName"></span>!</p>
    <p>Our agent will call you soon at <span class="font-bold">674 321 486</span>.</p>
</div>

<!-- Added id="propertyForm" -->
<form id="propertyForm" action="requested_properties.php" method="POST" class="space-y-5">
    <input type="hidden" name="property_id" value="<?= $p['id'] ?>">
    <input type="hidden" name="property_title" value="<?= htmlspecialchars($p['title']) ?>">
    
    <!-- This uses '0' if 'price' is missing in the database result -->
<input type="hidden" name="price" value="<?= $p['price'] ?? '0' ?>">


    <div class="space-y-2">
        <label class="text-xs font-bold text-slate-400 uppercase">Full Name</label>
        <input type="text" id="custName" name="custName" placeholder="Enter your name" required class="w-full bg-slate-50 border border-slate-200 p-4 rounded-xl">
    </div>

    <div class="space-y-2">
        <label class="text-xs font-bold text-slate-400 uppercase">Phone Number</label>
        <div class="flex">
            <span class="bg-slate-100 border border-r-0 border-slate-200 p-4 rounded-l-xl font-bold text-slate-400">+237</span>
            <input type="tel" name="custPhone" placeholder="6XX XXX XXX" required class="flex-1 bg-slate-50 border border-slate-200 p-4 rounded-r-xl">
        </div>
    </div>

    <div class="space-y-2">
        <label class="block text-sm font-medium text-gray-700">Preferred Move-in Date</label>
        <input type="date" name="moveInDate" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
    </div>

    <button type="submit" id="submitBtn" class="w-full bg-[#DD183B] text-white font-black py-5 rounded-2xl shadow-xl hover:bg-red-700 transition-all uppercase tracking-wider">
        Send Request
    </button>
</form>



                <div class="mt-6 pt-6 border-t border-gray-200">
                    <a href="https://wa.me" target="_blank" class="flex items-center justify-center gap-3 w-full py-4 bg-green-500 text-white rounded-2xl font-bold text-sm hover:bg-green-600 transition-all">
                        <i class="fab fa-whatsapp text-xl"></i> CHAT ON WHATSAPP
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Lightbox -->
<div id="lightbox">
    <button onclick="closeLightbox()" class="absolute top-10 right-10 text-white text-4xl"><i class="fas fa-times"></i></button>
    <img id="lightboxImg" src="" class="max-w-[90%] max-h-[80vh] rounded-xl border-4 border-white">
    <div class="flex gap-4 mt-8">
        <button onclick="changeLImg(-1)" class="bg-white/20 text-white p-4 rounded-full hover:bg-white/40"><i class="fas fa-chevron-left"></i></button>
        <button onclick="changeLImg(1)" class="bg-white/20 text-white p-4 rounded-full hover:bg-white/40"><i class="fas fa-chevron-right"></i></button>
    </div>
</div>

<script>
    const images = [
    <?php
    for ($i = 1; $i <= 7; $i++) {
        if (!empty($p['img' . $i])) {
            echo '"uploads/' . htmlspecialchars($p['img' . $i]) . '",';
        }
    }
    ?>
].filter(src => src && !src.endsWith('/'));

let lIdx = 0;
function openLightbox(idx) {
    lIdx = idx;
    document.getElementById('lightboxImg').src = images[lIdx];
    document.getElementById('lightbox').style.display = 'flex';
}
function closeLightbox() {
    document.getElementById('lightbox').style.display = 'none';
}
function changeLImg(dir) {
    lIdx = (lIdx + dir + images.length) % images.length;
    document.getElementById('lightboxImg').src = images[lIdx];
}


document.getElementById('propertyForm').addEventListener('submit', function(e) {
    e.preventDefault(); // Stop page from reloading

    const form = this;
    const submitBtn = document.getElementById('submitBtn');
    const successBox = document.getElementById('successMessage');
    const userNameSpan = document.getElementById('userName');
    const nameInput = document.getElementById('custName').value;

    // Change button state
    submitBtn.disabled = true;
    submitBtn.innerText = "Sending...";

    // Collect form data
    const formData = new FormData(form);

    // Send data to PHP via AJAX
    fetch(form.action, {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (response.ok) {
            // Show Success Message
            userNameSpan.innerText = nameInput;
            successBox.classList.remove('hidden');
            
            // Hide the form
            form.classList.add('hidden');
            
            // Optional: Scroll to top of message
            successBox.scrollIntoView({ behavior: 'smooth' });
        } else {
            alert("Something went wrong. Please try again.");
            submitBtn.disabled = false;
            submitBtn.innerText = "Send Request";
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert("Connection error. Please check your internet.");
        submitBtn.disabled = false;
        submitBtn.innerText = "Send Request";
    });
});

</script>
</body>
</html>
