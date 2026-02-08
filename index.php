<?php 
// 1. Establish Database Connection
include 'connect.php'; 

// 2. Include Header (Navigation & Meta)
include 'header.php'; 

// --- SEARCH & CATEGORY LOGIC ---
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$cat = isset($_GET['cat']) ? mysqli_real_escape_string($conn, $_GET['cat']) : '';

if (!empty($search)) {
    $sql = "SELECT * FROM products WHERE name LIKE '%$search%' ORDER BY id DESC";
} elseif (!empty($cat)) {
    $sql = "SELECT * FROM products WHERE category = '$cat' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM products ORDER BY id DESC";
}
$result = mysqli_query($conn, $sql);
?>

<div class="search-container" style="text-align: center; margin: 30px 0; position: relative; max-width: 400px; margin-left: auto; margin-right: auto; padding: 0 15px;">
    <form action="index.php" method="GET" style="display: flex; gap: 10px;">
        <input type="text" id="live_search" name="search" placeholder="Search for products..." autocomplete="off" value="<?php echo htmlspecialchars($search); ?>"
               style="padding: 12px; width: 100%; background: #111; border: 1px solid #d4af37; color: #fff; outline: none;">
        <button type="submit" style="background: #d4af37; color: #000; padding: 10px 25px; border: none; font-weight: bold; cursor: pointer;">SEARCH</button>
    </form>
    <div id="search_result" style="position: absolute; width: calc(100% - 30px); background: #111; z-index: 999; text-align: left; border: 1px solid #333; display: none; max-height: 250px; overflow-y: auto; box-shadow: 0px 5px 15px rgba(0,0,0,0.5);"></div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

<section class="hero-slider-container">
    <div class="swiper luxurySlider">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="slide-content" style="background-image: url('assets/slide1.jpg');">
                    <div class="overlay"></div>
                    <div class="text-box">
                        <span>ESTABLISHED 2026</span>
                        <h1>THE GENTLEMAN'S CODE</h1>
                        <p>PREMIUM FASHION COLLECTION</p>
                        <a href="#collection" class="btn-gold">EXPLORE NOW</a>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="slide-content" style="background-image: url('assets/slide2.jpg');">
                    <div class="overlay"></div>
                    <div class="text-box">
                        <span>EXCLUSIVE ACCESS</span>
                        <h1>MODERN LUXURY WEAR</h1>
                        <p>DEFINING ELEGANCE & STYLE</p>
                        <a href="#collection" class="btn-gold">VIEW COLLECTION</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="swiper-pagination"></div>
    </div>
</section>

<main class="luxury-container" id="collection">
    <header class="content-header" style="text-align: center; margin: 50px 0;">
        <h2 class="display-title" style="color:#d4af37; font-family:'Cinzel', serif;">
            <?php echo !empty($search) ? "SEARCH RESULTS" : (!empty($cat) ? strtoupper($cat) : "PRODUCT CONTENT"); ?>
        </h2>
        <div class="filter-bar" style="color:#888; font-size:12px; margin-top:10px;">
            <span>Total Items: <?php echo mysqli_num_rows($result); ?></span>
        </div>
    </header>

    <div class="premium-grid">
        <?php
        if (mysqli_num_rows($result) > 0) {
            while($item = mysqli_fetch_assoc($result)) {
                $wa_message = "https://wa.me/917994994051?text=Hello, I want to buy: " . urlencode($item['name']);
        ?>
        <article class="luxury-card">
            <div class="card-media">
                <a href="product_details.php?id=<?php echo $item['id']; ?>">
                    <img src="admin/uploads/<?php echo $item['image']; ?>" alt="<?php echo $item['name']; ?>" loading="lazy">
                </a>
                <div class="card-badge">NEW</div>
            </div>
            <div class="card-body">
                <h3 class="product-title" style="text-decoration: none;"><?php echo $item['name']; ?></h3>
                <div class="price-wrapper">
                    <span class="amount">₹<?php echo number_format($item['discount_price']); ?></span>
                </div>
                <div class="card-footer">
                    <a href="<?php echo $wa_message; ?>" class="buy-whatsapp-btn">
                        <i class="fab fa-whatsapp"></i> ORDER NOW
                    </a>
                </div>
            </div>
        </article>
        <?php 
            }
        } else {
            echo "<p style='text-align:center; color:#888; grid-column: 1/-1;'>No products found.</p>";
        }
        ?>
    </div>
</main>

<section class="insta-section">
    <div class="insta-branding" style="text-align: center; margin-bottom: 40px;">
        <span style="color:#d4af37; letter-spacing:5px; font-size:10px;">EXPLORE OUR LIFESTYLE</span>
        <h2 style="font-family:'Cinzel', serif; margin-top:10px;">FOLLOW US ON INSTAGRAM</h2>
        <a href="https://instagram.com/EnteKadaiii_Official" target="_blank" style="color:#d4af37; text-decoration:none;">@EnteKadaiii_Official</a>
    </div>
    <div class="instagram-grid">
        <div class="insta-box"><img src="https://images.unsplash.com/photo-1617137968427-85924c800a22?w=500" alt="Style 1"></div>
        <div class="insta-box"><img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=500" alt="Style 2"></div>
        <div class="insta-box"><img src="https://images.unsplash.com/photo-1441984904996-e0b6ba687e04?w=500" alt="Style 3"></div>
        <div class="insta-box"><img src="https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=500" alt="Style 4"></div>
    </div>
</section>

<section class="category-showcase">
    <div class="luxury-container">
        <div class="section-title-wrapper" style="text-align: center; margin-bottom: 40px;">
            <span class="sub-title" style="color: #d4af37; letter-spacing: 5px; font-size: 12px;">SELECT YOUR STYLE</span>
            <h2 class="display-title" style="font-family: 'Cinzel', serif; margin-top: 10px;">SHOP BY CATEGORY</h2>
        </div>
        <div class="category-grid">
            <div class="category-item">
                <div class="category-img-box">
                    <img src="assets/images/premium-wear.jpg" alt="Premium Wear">
                    <div class="cat-overlay">
                        <h3>PREMIUM WEAR</h3>
                        <a href="index.php?cat=Premium" class="cat-link">VIEW ALL</a>
                    </div>
                </div>
            </div>
            <div class="category-item">
                <div class="category-img-box">
                    <img src="https://images.unsplash.com/photo-1614613535308-eb5fbd3d2c17?q=80&w=800&auto=format&fit=crop" alt="Accessories">
                    <div class="cat-overlay">
                        <h3>ACCESSORIES</h3>
                        <a href="index.php?cat=Accessories" class="cat-link">VIEW ALL</a>
                    </div>
                </div>
            </div>
            <div class="category-item">
                <div class="category-img-box">
                    <img src="https://images.unsplash.com/photo-1507679799987-c73779587ccf?q=80&w=800&auto=format&fit=crop" alt="Golden Series">
                    <div class="cat-overlay">
                        <h3>GOLDEN SERIES</h3>
                        <a href="index.php?cat=Golden" class="cat-link">VIEW ALL</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
  // Hero Slider Initialization
  const swiper = new Swiper('.luxurySlider', {
    loop: true,
    autoplay: { delay: 4500, disableOnInteraction: false },
    pagination: { el: '.swiper-pagination', clickable: true },
    effect: 'fade',
    fadeEffect: { crossFade: true }
  });

  // Live Search Logic
  $(document).ready(function(){
    $("#live_search").keyup(function(){
        var input = $(this).val();
        if(input != ""){
            $.ajax({
                url: "fetch_search.php",
                method: "POST",
                data: {input: input},
                success: function(data){
                    $("#search_result").html(data);
                    $("#search_result").css("display", "block");
                }
            });
        } else {
            $("#search_result").css("display", "none");
        }
    });

    // സെർച്ച് ബോക്സിന് പുറത്ത് ക്ലിക്ക് ചെയ്താൽ ലിസ്റ്റ് മറയ്ക്കാൻ
    $(document).mouseup(function(e){
        var container = $(".search-container");
        if (!container.is(e.target) && container.has(e.target).length === 0){
            $("#search_result").hide();
        }
    });
  });
</script>

<?php include 'footer.php'; ?>
