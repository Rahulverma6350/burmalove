<?php
include('header.php');
include("conn.php");

$menuData = []; // Prevent undefined variable warning

if (isset($_GET['id_location'])) {
  $id_location = $_GET['id_location'];

  $sql = "SELECT 
            food_menu_list.food_name,
            food_menu_list.food_title,
            food_menu_list.price,
            food_menu_list.img,
            category.category_name
        FROM 
            food_menu_list
        LEFT JOIN 
            category ON category.id = food_menu_list.category_name
        WHERE 
            food_menu_list.id_location = '$id_location'
        ORDER BY 
            category.category_name ASC";


  $result = mysqli_query($conn, $sql);

  if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
      $cat = $row['food_name'];
      $menuData[$cat][] = $row;
    }
  }
}
?>





<style>
  /* Section Styling */
  .custom-section {
    padding: 15px 0;
    /* background-color: #fefefe; */
  }

  .border-section {
    border: 3px solid #B87C4B;
    /* Brown border */
    border-radius: 10px;
    padding: 0px;
  }

  /* Left Side Image as Background */
  .image-area {
    position: relative;
    min-height: 400px;
  }



  .bg-image {
    background-image: url('img/single_food_1.png');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    width: 100%;
    height: 100%;
    min-height: 550px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
  }

  .logo-image {
    max-width: 150px;
    height: auto;
  }

  /* Text Styling */
  .section-title {
    font-size: 42px;
    font-weight: 700;
    color: #222;
    margin-bottom: 15px;
  }

  .section-subtitle {
    font-size: 18px;
    color: #666;
    margin-bottom: 30px;
  }

  /* Anchor Buttons Styling */
  .link-buttons a {
    display: block;
    width: 250px;
    padding: 14px 25px;
    color: #fff;
    text-decoration: none;
    border-radius: 25px;
    margin-bottom: 15px;
    font-weight: 600;
    letter-spacing: 1px;
    transition: all 0.3s ease;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
  }

  /* Different Backgrounds for Anchors */
  .link-buttons .btn-one {
    background-color: #eda86c;
  }


  /* Hover Effects */
  .link-buttons a:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
    opacity: 0.9;
  }

  /* Responsive */
  @media(max-width: 768px) {
    .bg-image {
      min-height: 300px;
    }

    .logo-image {
      max-width: 120px;
    }

    .section-title {
      font-size: 32px;
    }
  }

  .border-section {
    border: 3px solid #B87C4B;
    border-radius: 10px;
    background: #ffffff;
    /* <-- Added background */
  }







  /* Modal Full Screen */
  .modal-dialog {
    max-width: 100%;
    margin: 0;
  }

  .modal-content {
    border: none;
    border-radius: 0;
    height: 100vh;
  }

  /* Layout */
  .container-flex {
    display: flex;
    height: 100%;
    width: 100%;
  }

  .left-side {
    width: 60%;
    height: 100%;
    overflow: hidden;
    position: relative;
    text-align: center;
  }

  .left-side img {
    width: 90%;
    height: 100%;
    object-fit: cover;
  }

  /* Back Button */
  .back-btn {
    position: absolute;
    top: 20px;
    left: 44px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 14px;
    cursor: pointer;
    text-decoration: none;
    transition: 0.3s;
    z-index: 10;
  }

  .back-btn:hover {
    background: rgba(0, 0, 0, 0.9);
  }

  /* Photo Button */
  .photo-link {
    position: absolute;
    top: 20px;
    right: 44px;
    background: rgba(0, 0, 0, 0.7);
    color: white;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 14px;
    cursor: pointer;
    text-decoration: none;
    transition: 0.3s;
    z-index: 10;
  }

  .photo-link:hover {
    background: rgba(0, 0, 0, 0.9);
  }

  /* Right Side */
  .right-side {
    width: 40%;
    height: 100%;
    overflow-y: auto;
    background-color: #fff;
    padding: 40px;
  }

  .product-title {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 10px;
    color: rgb(179 85 24);
    text-align: center;
  }

  .product-price {
    font-size: 22px;
    color: #B87C4B;
    margin-bottom: 20px;
    text-align: center;
  }

  .product-desc {
    font-size: 16px;
    color: #000;
    margin-bottom: 30px;
    text-align: center;
  }

  .location-review {
    margin-bottom: 30px;
    text-align: center;
  }

  .location-review select {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-top: 10px;
  }

  .review-stars {
    margin-bottom: 20px;
    font-size: 18px;
    color: #ffb703;
    text-align: center;
  }

  textarea {
    width: 100%;
    height: 120px;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    resize: none;
    margin-bottom: 20px;
  }

  .submit-btn {
    background-color: #B87C4B;
    color: #fff;
    border: none;
    padding: 10px 25px;
    border-radius: 6px;
    transition: 0.3s;
  }

  .submit-btn:hover {
    background-color: #945f38;
  }

  /* Lightbox */
  .lightbox {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.9);
    justify-content: center;
    align-items: center;
  }

  .lightbox img {
    max-width: 90%;
    max-height: 90%;
    border-radius: 10px;
  }

  .lightbox:target {
    display: flex;
  }

  .lightbox-close {
    position: absolute;
    top: 20px;
    right: 30px;
    color: white;
    font-size: 30px;
    text-decoration: none;
  }

  /* Scrollbar */
  .right-side::-webkit-scrollbar {
    width: 6px;
  }

  .right-side::-webkit-scrollbar-track {
    background: #f1f1f1;
  }

  .right-side::-webkit-scrollbar-thumb {
    background: #B87C4B;
    border-radius: 10px;
  }

  /* Responsive */
  @media(max-width: 768px) {
    .container-flex {
      flex-direction: column;
    }

    .left-side {
      width: 100%;
      height: 300px;
    }

    .right-side {
      width: 100%;
      height: calc(100vh - 300px);
    }
  }
</style>

<section class="custom-section light_yellow">
  <div class="container-fluid">
    <div class="row align-items-center border-section" style="background:#f8efed;">
      <!-- Left Side Image as Background with Logo -->
      <div class="col-lg-6 col-md-6 image-area" style="padding: 0px;">
        <div class="bg-image">
          <img src="https://popmenucloud.com/cdn-cgi/image/width=150,height=150,format=auto,fit=scale-down/acpnyldu/dce660f9-a12d-4683-8d68-c3ce7f7e02f5.png" alt="Logo" class="logo-image">
        </div>
      </div>

      <!-- Right Side Text -->
      <div class="col-lg-6 col-md-6 text-center">
        <h2 class="section-title">Discover Our Locations</h2>
        <p class="section-subtitle">Find the perfect spot for your next meal or event.</p>

        <div class="link-buttons" style="justify-content: center; display: grid">
          <a href="#" class="btn-one">OUR MENU</a>
          <a href="#" class="btn-one">Reserve a Table</a>
          <a href="#" class="btn-one">Catering</a>
          <a href="#" class="btn-one">Private Events</a>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="jss171 pm-custom-section">

  <p>
    Located just steps away from the bustling Mission District of San Francisco - Burma<br> Love on Valencia Street is where it all began. Boasting a warm, vibrant, and inviting <br> space with meticulously crafted cocktails, and cravable Burmese specialties <br>
  </p>

</section>


<section id="all-locations" class="light_pnik">
  <div class="container">
    <div class="pm-location-search-list">
      <div class="row">
        <!-- Single Location Card -->
        <div class="col-md-4 col-xs-12 pm-location">
          <section>
            <h2>Downtown SF</h2>
            <!-- Address -->
            <p class="para">
              <a href="#">
                <span>8 Mint Plaza</span>
                <span style="display: block; color: #4B4743;font-size: 14px;">San Francisco, CA 94103</span>
              </a>
            </p>
            <!-- Distance -->
            <p class="para">7815.5 miles away</p>
            <!-- Phone Number -->

            <!-- Location Details Button -->

            <!-- Business Hours -->
            <div class="hours">
              <div class="hours-entry">
                <span class="hours-day">Monday - Thursday:</span>
                <span class="hours-time" aria-label="11:30 am to 9:30 pm">11:30 am - 9:30&nbsp;pm</span>
              </div>
              <div class="hours-entry">
                <span class="hours-day">Friday - Saturday:</span>
                <span class="hours-time" aria-label="11:30 am to 10 pm">11:30 am - 10:00&nbsp;pm</span>
              </div>
              <div class="hours-entry">
                <span class="hours-day">Sunday:</span>
                <span class="hours-time" aria-label="11:30 am to 9:30 pm">11:30 am - 9:30&nbsp;pm</span>
              </div>
            </div>
            <!-- Hours End -->
            <!-- === Instagram Social Icon === -->
            <div class="social">
              <a class="social-icon"
                aria-label="Find on Instagram, opens in a new window"
                href="https://www.instagram.com/burmalove/"
                rel="noopener"
                target="_blank">
                <svg viewBox="0 0 16 16" fill="none" stroke-linecap="round" stroke-linejoin="round" class="pop-icon" aria-hidden="true">
                  <g clip-path="url(#instagram_svg__clip0)">
                    <path d="M11.333 1.333H4.667a3.333 3.333 0 00-3.334 3.334v6.667a3.333 3.333 0 003.334 3.333h6.666a3.333 3.333 0 003.334-3.333V4.667a3.333 3.333 0 00-3.334-3.333z" stroke="currentColor" />
                    <path d="M10.667 7.58a2.667 2.667 0 11-5.276.783 2.667 2.667 0 015.276-.783zm1-3.247h.006" stroke="currentColor" />
                  </g>
                  <defs>
                    <clipPath id="instagram_svg__clip0">
                      <path fill="currentColor" d="M0 0h16v16H0z" />
                    </clipPath>
                  </defs>
                </svg>
              </a>
            </div>
          </section>
        </div>
        <div class="col-md-4 col-xs-12 pm-location">
          <section>
            <h2>Valencia St.</h2>
            <!-- Address -->
            <p class="para">
              <a href="#">
                <span>8 Mint Plaza</span>
                <span style="display: block;">San Francisco, CA 94103</span>
              </a>
            </p>
            <!-- Distance -->
            <p class="para">7815.5 miles away</p>
            <!-- Phone Number -->

            <!-- Location Details Button -->

            <!-- Business Hours -->
            <div class="hours">
              <div class="hours-entry">
                <span class="hours-day">Monday - Thursday:</span>
                <span class="hours-time" aria-label="11:30 am to 9:30 pm">11:30 am - 9:30&nbsp;pm</span>
              </div>
              <div class="hours-entry">
                <span class="hours-day">Friday - Saturday:</span>
                <span class="hours-time" aria-label="11:30 am to 10 pm">11:30 am - 10:00&nbsp;pm</span>
              </div>
              <div class="hours-entry">
                <span class="hours-day">Sunday:</span>
                <span class="hours-time" aria-label="11:30 am to 9:30 pm">11:30 am - 9:30&nbsp;pm</span>
              </div>
            </div>
            <!-- Hours End -->
            <!-- === Instagram Social Icon === -->
            <div class="social">
              <a class="social-icon"
                aria-label="Find on Instagram, opens in a new window"
                href="https://www.instagram.com/burmalove/"
                rel="noopener"
                target="_blank">
                <svg viewBox="0 0 16 16" fill="none" stroke-linecap="round" stroke-linejoin="round" class="pop-icon" aria-hidden="true">
                  <g clip-path="url(#instagram_svg__clip0)">
                    <path d="M11.333 1.333H4.667a3.333 3.333 0 00-3.334 3.334v6.667a3.333 3.333 0 003.334 3.333h6.666a3.333 3.333 0 003.334-3.333V4.667a3.333 3.333 0 00-3.334-3.333z" stroke="currentColor" />
                    <path d="M10.667 7.58a2.667 2.667 0 11-5.276.783 2.667 2.667 0 015.276-.783zm1-3.247h.006" stroke="currentColor" />
                  </g>
                  <defs>
                    <clipPath id="instagram_svg__clip0">
                      <path fill="currentColor" d="M0 0h16v16H0z" />
                    </clipPath>
                  </defs>
                </svg>
              </a>
            </div>
          </section>
        </div>
        <div class="col-md-4 col-xs-12 pm-location">
          <section>
            <h2>Hours</h2>


            <!-- Location Details Button -->

            <!-- Business Hours -->
            <div class="hours">
              <div class="hours-entry">
                <span class="hours-day">Monday - Thursday:</span>
                <span class="hours-time" aria-label="11:30 am to 9:30 pm">11:30 am - 9:30&nbsp;pm</span>
              </div>
              <div class="hours-entry">
                <span class="hours-day">Friday - Saturday:</span>
                <span class="hours-time" aria-label="11:30 am to 10 pm">11:30 am - 10:00&nbsp;pm</span>
              </div>
              <div class="hours-entry">
                <span class="hours-day">Sunday:</span>
                <span class="hours-time" aria-label="11:30 am to 9:30 pm">11:30 am - 9:30&nbsp;pm</span>
              </div>
            </div>
            <!-- Hours End -->
            <!-- === Instagram Social Icon === -->
            <div class="social">
              <a class="social-icon"
                aria-label="Find on Instagram, opens in a new window"
                href="https://www.instagram.com/burmalove/"
                rel="noopener"
                target="_blank">
                <svg viewBox="0 0 16 16" fill="none" stroke-linecap="round" stroke-linejoin="round" class="pop-icon" aria-hidden="true">
                  <g clip-path="url(#instagram_svg__clip0)">
                    <path d="M11.333 1.333H4.667a3.333 3.333 0 00-3.334 3.334v6.667a3.333 3.333 0 003.334 3.333h6.666a3.333 3.333 0 003.334-3.333V4.667a3.333 3.333 0 00-3.334-3.333z" stroke="currentColor" />
                    <path d="M10.667 7.58a2.667 2.667 0 11-5.276.783 2.667 2.667 0 015.276-.783zm1-3.247h.006" stroke="currentColor" />
                  </g>
                  <defs>
                    <clipPath id="instagram_svg__clip0">
                      <path fill="currentColor" d="M0 0h16v16H0z" />
                    </clipPath>
                  </defs>
                </svg>
              </a>
            </div>
          </section>
        </div>
        <!-- Single Location Card End -->
      </div>
    </div>
  </div>
</section>



<style>
  body {
    background-color: #f9f9f9;
  }

  .food_menu {
    padding: 60px 0;
  }

  .section_tittle p {
    color: #FF6F61;
    font-weight: 500;
    margin-bottom: 5px;
  }

  .section_tittle h2 {
    font-weight: 700;
    font-size: 30px;
    margin-bottom: 20px;
  }

  /* Main Category */
  .food_menu_nav a {
    display: block;
    padding: 12px 20px;
    color: #333;
    background: #fff;
    margin-bottom: 10px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
    transition: 0.3s;
    border: 1px solid #ddd;
  }

  .food_menu_nav a.active,
  .food_menu_nav a:hover {
    background: #FF6F61;
    color: #fff;
    border-color: #FF6F61;
  }

  /* Sub Category */
  .sub_menu_nav a {
    margin-right: 10px;
    background: #fff;
    color: #333;
    border: 1px solid #ddd;
    padding: 6px 15px;
    border-radius: 8px;
    text-decoration: none;
    transition: 0.3s;
    font-weight: 500;
  }

  .sub_menu_nav a.active,
  .sub_menu_nav a:hover {
    background: #FF6F61;
    color: #fff;
    border-color: #FF6F61;
  }

  /* Food Box */
  .single_food_item {
    background: #fff;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    transition: 0.3s;
    margin-bottom: 20px;
  }

  .single_food_item:hover {
    transform: translateY(-5px);
  }

  .single_food_item img {
    width: 90px;
    height: 90px;
    object-fit: cover;
    margin-right: 15px;
    border-radius: 8px;
  }

  .single_food_item .content h3 {
    font-size: 18px;
    margin-bottom: 5px;
    font-weight: 600;
  }

  .single_food_item .content p {
    font-size: 14px;
    color: #666;
    margin-bottom: 8px;
  }

  .single_food_item .content h5 {
    color: #FF6F61;
    font-weight: 600;
  }


  @media(min-width: 320px) {
    .content {
      padding: 0px 22px;
    }
  }
</style>

<style>
  /* Hide sidebar nav in mobile */
  @media (max-width: 767px) {
    .food_menu_nav {
      display: none;
    }
  }

  /* Food Items */
  .single_food_item {
    display: flex;
    align-items: center;
    gap: 15px;
    background-color: #fff;
    border-radius: 10px;
    padding: 15px;
    margin-bottom: 20px;
  }

  .single_food_item img {
    width: 100%;
    height: auto;
    border-radius: 8px;
    display: block;
  }

  .single_food_item .img-box {
    width: 28%;
    flex-shrink: 0;
  }

  .single_food_item .content {
    width: 72%;
  }

  .single_food_item h3 {
    margin: 0;
    font-size: 20px;
    color: #333;
  }

  .single_food_item p {
    margin: 5px 0;
    color: #666;
  }

  .single_food_item h5 {
    color: #B87C4B;
    font-weight: 600;
  }

  /* Mobile Responsive */
  @media (max-width: 767px) {
    .single_food_item {
      flex-direction: column;
      text-align: center;
    }

    .single_food_item .img-box {
      width: 100%;
    }

    .single_food_item .content {
      width: 100%;
    }
  }

  .form-select:focus {
    box-shadow: none;

  }
</style>


<section class="food_menu">
  <div class="container">
    <!-- Mobile Dropdown Sticky -->
    <div class="d-lg-none mb-4 select-sticky">
      <select class="form-select" id="categorySelect" onchange="changeTab(this.value)">
        <option value="#Special" selected>Special</option>
        <option value="#Breakfast">Breakfast</option>
        <option value="#Lunch">Lunch</option>
        <option value="#Dinner">Dinner</option>
        <option value="#Snacks">Snacks</option>
      </select>
    </div>

    <div class="row">
      <!-- Category Sidebar -->
      <div class="col-lg-3 mb-4 mb-lg-0">
        <h4 class="mb-3">🍽️ Food Categories</h4>
        <div class="nav flex-column nav-tabs food_menu_nav d-none d-lg-flex" id="mainTab" role="tablist" style="border-bottom: none;">
          <?php
          $first = true;
          foreach ($menuData as $category => $items): ?>
            <a class="nav-link <?= $first ? 'active' : '' ?>" data-bs-toggle="tab" href="#<?= strtolower(str_replace(' ', '-', $category)) ?>" role="tab">
              <?= htmlspecialchars($category) ?>
            </a>
            <?php $first = false; ?>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Food Items Display -->
      <div class="col-lg-9">
        <div class="tab-content">
          <?php
          $first = true;
          foreach ($menuData as $category => $items): ?>
            <div class="tab-pane fade <?= $first ? 'show active' : '' ?>" id="<?= strtolower(str_replace(' ', '-', $category)) ?>">
              <div class="row">
                <?php foreach ($items as $item): ?>
                  <div class="col-md-6 mb-4">
                    <div class="food-box p-3 bg-light">
                      <?php if (!empty($item['img']) && file_exists("admin/uploads/food/" . $item['img'])): ?>
                        <img src="./admin/uploads/food/<?= htmlspecialchars($item['img']) ?>" class="img-fluid food-img mb-3 w-100" alt="<?= htmlspecialchars($item['food_name']) ?>">
                      <?php else: ?>
                        <img src="./assets/img/default-food.png" class="img-fluid food-img mb-3 w-100" alt="Default food image">
                      <?php endif; ?>

                      <h5><?= htmlspecialchars($item['category_name']) ?></h5>
                      <p><?= htmlspecialchars($item['food_title']) ?></p>
                      <strong>₹<?= htmlspecialchars($item['price']) ?></strong>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
          <?php
            $first = false;
          endforeach; ?>
        </div>
      </div>
    </div>

  </div>

  </div>
</section>


<style>
  .select-sticky {
    position: sticky;
    top: 90px;
    /* Header ke height ke hisab se adjust kar lo */
    z-index: 99;
    background: white;
    padding: 5px 0;
  }

  .select-sticky select {
    border-color: #eda86d;
    padding: 8px 12px;
    border-radius: 6px;
    color: #000;
    border-radius: 6px;
    /* background: #ff6f61; */
  }

  .form-select:focus {
    border-color: #eda86d;
  }
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
  function changeTab(tabId) {
    var triggerEl = document.querySelector('[href="' + tabId + '"]');
    bootstrap.Tab.getOrCreateInstance(triggerEl).show();
  }
</script>








<section>
  <div class="container-fluid">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.871641881674!2d-122.4221012!3d37.76960779999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808f7e2045038b95%3A0x2eebc4547174a5d7!2s211%20Valencia%20St%2C%20San%20Francisco%2C%20CA%2094103%2C%20USA!5e0!3m2!1sen!2sin!4v1750939164990!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
  </div>
</section>




<!-- Lightbox for Full Image -->
<div id="lightbox" class="lightbox">
  <a href="#" class="lightbox-close">&times;</a>
  <img src="img/image18.avif" alt="Full View">
</div>

<!-- Modal -->
<div class="modal fade" id="productModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="container-flex">
        <!-- Left Side Image -->
        <div class="left-side">
          <a href="#" class="back-btn" data-bs-dismiss="modal">← Back</a>
          <a href="#lightbox" class="photo-link">Photo</a>
          <img src="img/image18.avif" alt="Product Image">
        </div>

        <!-- Right Side Content -->
        <div class="right-side">
          <div class="product-title">Homemade Yellow Bean Tofu</div>
          <div class="product-price">₹999.00</div>
          <div class="product-desc">
            Our homemade tofu made from roasted yellow<br>
            beans. Crispy on the outside, soft on the inside. <br>
            Served with a sweet and spicy soy dressing.
          </div>
          <span style="display:block; text-align:center;">(Vegan)</span>

          <div class="location-review">
            <div class="product-title">Have you tried this item?</div>
            <div class="product-desc">
              Add your review below to help others know what to expect.
            </div>
            <select id="location">
              <option value="" disabled selected>Select Location</option>
              <option>Delhi</option>
              <option>Mumbai</option>
              <option>Hyderabad</option>
              <option>Chennai</option>
              <option>Bangalore</option>
            </select>
          </div>

          <div class="review-stars">
            ★★★★☆ (4.5 Reviews)
          </div>

          <div>
            <label for="review">Write a Review</label>
            <textarea id="review" placeholder="Enter your review..."></textarea>
            <button class="submit-btn">Submit</button>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<?php
include('footer.php');
?>