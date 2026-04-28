<?php
require_once 'confi.php';

// --- 1. SEARCH & SORT LOGIC ---
$search = isset($_GET['search']) ? "%{$_GET['search']}%" : "%";
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

$orderBy = "id DESC";
if($sort == 'low') $orderBy = "price_fr ASC";
if($sort == 'high') $orderBy = "price_fr DESC";

$stmt = $pdo->prepare("SELECT * FROM properties WHERE (title LIKE ? OR town LIKE ? OR region LIKE ?) AND status = 'available' ORDER BY $orderBy");
$stmt->execute([$search, $search, $search]);
?>

</head>
<body class="bg-white">

<section class="max-w-7xl mx-auto px-4 py-12" id="listings">
    <!-- Header & Search -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-slate-900">Find Your Place</h1>
            <p class="text-gray-500 text-sm">Real Estate in Bamenda</p>
        </div>
        <form action="listing.php#listings" method="GET" class="flex gap-2 w-full md:w-auto">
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



<script>
function sortListings() {
    const sortVal = document.getElementById('priceSort').value;
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sortVal);
    url.hash = 'listings';
    window.location.href = url.toString();
}

function moveSlide(e, btn, dir) {
    e.preventDefault();
    e.stopPropagation();
    const card = btn.closest('.listing-card');
    const track = card.querySelector('.slides-track');
    const slides = track.querySelectorAll('img');
    const totalSlides = slides.length;
    if (totalSlides <= 1) return;

    let idx = parseInt(track.getAttribute('data-index')) + dir;
    if(idx < 0) idx = totalSlides - 1;
    if(idx >= totalSlides) idx = 0;

    track.style.transform = `translateX(-${idx * 100}%)`;
    track.setAttribute('data-index', idx);
}
</script>
<script>
// Sorting logic
function sortListings() {
    const sortVal = document.getElementById('priceSort').value;
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sortVal);
    url.hash = 'listings';
    window.location.href = url.toString();
}

// Dynamic Slider logic for up to 7 images
function moveSlide(e, btn, dir) {
    e.preventDefault();
    e.stopPropagation();
    const card = btn.closest('.listing-card');
    const track = card.querySelector('.slides-track');
    const slides = track.querySelectorAll('img');
    const totalSlides = slides.length;

    if (totalSlides <= 1) return;

    let idx = parseInt(track.getAttribute('data-index')) + dir;

    // Loop around logic
    if(idx < 0) idx = totalSlides - 1;
    if(idx >= totalSlides) idx = 0;

    track.style.transform = `translateX(-${idx * 100}%)`;
    track.setAttribute('data-index', idx);
}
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