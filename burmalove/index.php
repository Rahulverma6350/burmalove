<?php
include('header.php');
include('conn.php');


// 2. Select slider data
$sliderQuery = "SELECT * FROM `home_slider` LIMIT 1";
$sliderResulttt = mysqli_query($conn, $sliderQuery);
$sliderRow = mysqli_fetch_assoc($sliderResulttt);


$aboutsql = "SELECT * FROM `home_about`";
$resultabout = mysqli_query($conn, $aboutsql);
// $aboutbrand = mysqli_fetch_assoc($resultabout);

$sqlHome = "SELECT * FROM `home_about`";
$StoryRetule = mysqli_query($conn, $sqlHome);
$loveRetule = mysqli_fetch_assoc($StoryRetule);



if (isset($_POST['submitBtn'])) {

  $Location = $_POST['Location'];
  $search = $_POST['search'];
  $review = $_POST['review'];
  $email = $_POST['email'];


  // 1. Insert form data
  $sqlform = "INSERT INTO `index_form`(`Location`, `search`, `review`, `email`) VALUES ('$Location','$search','$review','$email')";
  $formResulttt = mysqli_query($conn, $sqlform);
}
?>


<section class="video-header-section">
  <!-- ✅ Video from database -->
  <video autoplay muted loop playsinline class="background-video">
    <source src="admin/video/<?php echo $sliderRow['video']; ?>" type="video/mp4">

  </video>
  <div class="video-overlay text-white">
    <!-- Arrows -->
    <button class="arrow arrow-left" onclick="console.log('Left Clicked')">&#8592;</button>

    <div class="text-content text-center">
      <h1 class="display-4"><?php echo $sliderRow['title']; ?></h1>
      <p class="lead"><?php echo $sliderRow['paragrapgh']; ?></p>
    </div>

    <button class="arrow arrow-right" onclick="console.log('Right Clicked')">&#8594;</button>
  </div>
</section>


<!-- <section id="scale-border" class="pm-custom-section pm-custom-section-text-box_section fr-view jss157 jss160 jss156 jss159 jss158 jss161" tabindex="-1">
  <div>
    <div class="jss157 jss160">
      <div class="MuiGrid-root MuiGrid-container jss162 pm-custom-section-wrapper">
        <wbr style="display:none"><wbr style="display:none">
        <div class="MuiGrid-root MuiGrid-item pm-text-box-section-wrapper MuiGrid-grid-xs-12">
          <div class="pm-about-section jss165 jss168" style="padding:0px 0px;text-align:left">
            <div class="jss169 jss170">
              <div class="jss178 pm-about-section-content-container"><wbr style="display:none"></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section> -->

<section id="home-top" class="text-center jss188 pm-custom-section">
  <div class="container">
    <div class="pm-about-section jss165 jss167">
      <div class="jss178 pm-about-section-content-container">

        <h2 class="jss174 pm-AH pm-h3"><?php echo $loveRetule ['title']; ?></h2>
        <div class="fr-view">
          <section>
            <img
              src="https://popmenucloud.com/cdn-cgi/image/width=300,height=300,fit=scale-down,format=auto,quality=60/acpnyldu/79228b9a-38be-4048-bdfa-343ba2ea05b9.png" alt="decorative scales" style="display: block; margin: 5px auto; width:130px; height:70px;">
            <hr>
            <p id="isPasted"> <?php echo $loveRetule['paragraph'];?> </p>
          </section>
        </div>
      </div>
    </div>
  </div>
</section>

<section id="home-multi">
  <div class="container-fluid bg-color">
    <div id="home-banner">
      <h2 class="jss174 pm-AH pm-h3" style="color: rgb(255, 255, 255); text-align: center;">
     <?php echo $loveRetule ['maintitle']; ?>
      </h2>
    </div>
    <div class="container py-5">
      <div class="row row-cols-1 row-cols-md-2 g-4">

        <?php while ($aboutbrand = mysqli_fetch_assoc($resultabout)) { ?>
          <!-- Section Card (Repeats from DB) -->
          <div class="col-md-4">
            <div class="custom-card">
              <!-- Image: if from DB -->
        <img src="./image/<?php echo $aboutbrand['img']; ?>" alt="Image" style="width: 100%; height: 180px; object-fit: cover;">


              <h2 class="jss475 jss481 jss465 MuiTypography-alignCenter">
                <?php echo $aboutbrand['mainsubtitle']; ?>
              </h2>

              <p class="MuiTypography-root">
                <?php echo $aboutbrand['mainparagrapgh']; ?>
              </p>

              <a href="#" class="btn pm-button MuiButton-root">View Location + Info</a>
            </div>
          </div>
        <?php } ?>

      </div>
    </div>
  </div>
</section>


<!-- image section start-->

<style>
  .custom-gallery-container {
    display: flex;
    gap: 10px;
    padding: 10px;
    margin-top: 10px;
  }

  .custom-gallery-left,
  .custom-gallery-right {
    flex: 1;
  }

  .custom-gallery-right {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .custom-gallery-left img,
  .custom-gallery-right img {
    width: 100%;
    cursor: pointer;
    border-radius: 10px;
    transition: 0.3s;
  }

  /* Modal Styles */
  #customGalleryModal {
    display: none;
    position: fixed;
    z-index: 999;
    padding-top: 50px;
    left: 0;
    top: 70px;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.9);
  }

  #customGalleryModal img {
    margin: auto;
    display: block;
    max-width: 90%;
    max-height: 80%;
  }

  .custom-gallery-close {
    position: absolute;
    top: 30px;
    right: 40px;
    color: #fff;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
  }

  .custom-gallery-close:hover {
    color: #ccc;
  }

  .custom-gallery-prev,
  .custom-gallery-next {
    cursor: pointer;
    position: fixed;
    top: 50%;
    width: auto;
    margin-top: -30px;
    padding: 16px;
    color: white;
    font-weight: bold;
    font-size: 30px;
    user-select: none;
    border-radius: 0 3px 3px 0;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 1000;
  }

  .custom-gallery-next {
    right: 20px;
    border-radius: 3px 0 0 3px;
  }

  .custom-gallery-prev {
    left: 20px;
  }

  .custom-gallery-prev:hover,
  .custom-gallery-next:hover {
    background-color: rgba(0, 0, 0, 0.8);
  }

  @media (max-width: 768px) {
    .custom-gallery-container {
      flex-direction: column;
    }
  }

  .custom-gallery-close {
    position: absolute;
    top: 30px;
    right: 40px;
    color: #fff;
    font-size: 40px;
    font-weight: bold;
    cursor: pointer;
  }

  .custom-gallery-close:hover {
    color: #ccc;

  }
</style>

<section>
  <span class="custom-gallery-close" onclick="closeGallery()">&times;</span>

  <div class="custom-gallery-container">
    <!-- Left Image -->
    <div class="custom-gallery-left">
      <img src="img/image5.avif" alt="Left Image" class="custom-gallery-img" style="height: 600px;object-fit: cover;">
    </div>

    <!-- Right Images -->
    <div class="custom-gallery-right">
      <div>
        <img src="img/image4.avif" alt="Top Right" class="custom-gallery-img" style="height: 300px;object-fit: cover;">
      </div>
      <div>
        <img src="img/image3.avif" alt="Bottom Right" class="custom-gallery-img" style="height: 300px;object-fit: cover;">
      </div>
    </div>
  </div>
</section>

<!-- Modal -->
<div id="customGalleryModal">
  <span class="custom-gallery-close" onclick="closeGallery()">&times;</span>
  <a class="custom-gallery-prev" onclick="changeImage(-1)">&#10094;</a>
  <a class="custom-gallery-next" onclick="changeImage(1)">&#10095;</a>
  <img id="customGalleryImg">
</div>

<!-- Script -->
<script>
  const images = Array.from(document.querySelectorAll('.custom-gallery-img'));
  const modal = document.getElementById('customGalleryModal');
  const modalImg = document.getElementById('customGalleryImg');
  let currentIndex = 0;

  images.forEach((img, index) => {
    img.addEventListener('click', () => {
      openGallery(index);
    });
  });

  function openGallery(index) {
    currentIndex = index;
    modal.style.display = 'block';
    modalImg.src = images[currentIndex].src;
  }

  function closeGallery() {
    modal.style.display = 'none';
  }

  function changeImage(direction) {
    currentIndex += direction;
    if (currentIndex < 0) currentIndex = images.length - 1;
    if (currentIndex >= images.length) currentIndex = 0;
    modalImg.src = images[currentIndex].src;
  }


  function closeGallery() {
    modal.style.display = 'none';
  }
</script>

<!-- image section end -->

<section class="py-3" style="background: #f8f8f8;">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
      <!-- 4 small images -->
      <img src="img/image4.avif" class="rounded small-img" alt="img1">
      <img src="img/image5.avif" class="rounded small-img" alt="img2">
      <img src="img/image7.avif" class="rounded small-img" alt="img3">
      <img src="img/image8.avif" class="rounded small-img" alt="img4">

      <!-- 1 big image -->
      <img src="img/image8.avif" class="rounded big-img" alt="img5">
    </div>
  </div>
</section>

<style>
  .small-img {
    width: 184px;
    height: 300px;
    object-fit: cover;
  }

  .big-img {
    width: 300px;
    height: 300px;
    object-fit: cover;
  }

  .small-img:hover {
    opacity: 0.6;
    transition: 200ms;
    transform: scale(1.01);

  }

  .big-img:hover {
    opacity: 0.6;
    transition: 200ms;
    transform: scale(1.01);

  }



  @media (max-width: 576px) {
    .small-img {
      width: 60px;
      height: 60px;
    }

    .big-img {
      width: 100px;
      height: 100px;
    }
  }
</style>

<section class="testimonial-section">
  <div class="container">
    <div class="row gy-4 gx-4 align-items-center">
      <!-- Testimonial Column -->
      <div class="col-md-6 d-flex justify-content-center">
        <div class="testimonial-box position-relative">
          <button class="arrow arrow-left" onclick="changeTestimonial('prev')">&#8592;</button>
          <button class="arrow arrow-right" onclick="changeTestimonial('next')">&#8594;</button>

          <div class="testimonial active">
            <p>"“The salad was really good! The textures came well together and it was pleasant. I also tried the Eggplant with Garlic Sauce with Jasmine rice. It was amazing.”"</p>
            <div class="testimonial-footer">
              <img src="img/user_03.avif" alt="Ravi Kumar">
              <span class="name">Mahimabhat81</span>
            </div>
          </div>

          <div class="testimonial">
            <p>"“Holy cow - the flavors in this dish are so full bodied and rich while still being incredibly palatable. Truly one of my favorite dishes in all of San Francisco. Serving sizes are grand and the quality is A+!”"</p>
            <div class="testimonial-footer">
              <img src="img/user_03.avif" alt="Anita Sharma">
              <span class="name">Brycebadura</span>

            </div>
          </div>

          <div class="testimonial">
            <p>“order this dish thinking it was a veggie friendly tofu dish. Did not expect to get a lot of chicken. This should definitely be included in the description. I couldn't eat it, and I ordered it close to closing, so couldn't call and get a remake. Now I'm sad, hungry and have had a bad experience. email me at fchartrand@gmail.com if you can make it better.”</p>
            <div class="testimonial-footer">
              <img src="img/user_03.avif" alt="Frank">
              <span class="name">Frank</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Form Column -->
      <div class="col-md-6">
        <div class="form-section  pm-raves-form">
          <img src="img/form.avif" alt="Top" class="top-image" style=" width: 140px; height: 140px;">

          <form method="post" id="reviewForm" enctype="multipart/form-data" novalidate>
            <div class="form-group">
              <select required class="form-select" name="Location" id="location">
                <option value="" selected disabled hidden></option>
                <option>Delhi</option>
                <option>Mumbai</option>
                <option>Bangalore</option>
              </select>
              <label for="location">Location</label>
              <div class="invalid-feedback" style="text-align: left;">Please select a location.</div>
            </div>

            <div class="form-group">
              <input type="text" name="search" id="search" placeholder=" " required>
              <label for="search">Search</label>
              <div class="invalid-feedback" style="text-align: left;">Search cannot be empty or contain numbers.</div>
            </div>

            <div class="form-group">
              <textarea id="review" name="review" rows="4" placeholder=" " required></textarea>
              <label for="review">Your Review</label>
              <div class="invalid-feedback" style="text-align: left;">Please write a review.</div>
            </div>

            <div class="form-group">
              <input type="email" name="email" id="email" placeholder=" " required>
              <label for="email">Email Address</label>
              <div class="invalid-feedback" style="text-align: left;">Please enter a valid email.</div>
            </div>

            <div class="d-grid">
              <button type="submit" name="submitBtn" class="btn btn-brown">Submit Review</button>
            </div>
          </form>
          <style>
            .invalid-feedback {
              display: none;
              color: red;
              font-size: 0.85rem;
            }

            .was-validated .form-select:invalid,
            .was-validated input:invalid,
            .was-validated textarea:invalid {
              border: 2px solid red;
            }

            .was-validated .form-select:invalid~.invalid-feedback,
            .was-validated input:invalid~.invalid-feedback,
            .was-validated textarea:invalid~.invalid-feedback {
              display: block;
            }
          </style>
          <script>
            // Allow only letters in search
            document.getElementById("search").addEventListener("input", function() {
              this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
            });

            // Validate only on submit
            document.getElementById("reviewForm").addEventListener("submit", function(e) {
              const form = this;
              if (!form.checkValidity()) {
                e.preventDefault();
                form.classList.add("was-validated");
              }
            });
          </script>

        </div>
      </div>
    </div>
  </div>
</section>

<!-- SLIDER JS -->

<script>
  document.addEventListener("DOMContentLoaded", function() {
    let current = 0;
    const testimonials = document.querySelectorAll(".testimonial");

    function changeTestimonial(direction) {
      testimonials[current].classList.remove("active");
      if (direction === "next") {
        current = (current + 1) % testimonials.length;
      } else {
        current = (current - 1 + testimonials.length) % testimonials.length;
      }
      testimonials[current].classList.add("active");
    }

    // Make it globally accessible for button clicks
    window.changeTestimonial = changeTestimonial;

    // ✅ Auto-slide every 5 seconds
    setInterval(() => {
      changeTestimonial("next");
    }, 5000); // Change every 5000 ms (5 seconds)
  });
</script>

<style>
  .testimonial {
    display: none;
    transition: opacity 0.5s ease-in-out;
    opacity: 0;
  }

  .testimonial.active {
    display: block;
    opacity: 1;
  }


  .testimonial-box {
    position: relative;
    min-height: 280px;
    /* ya jitna bhi content ka max height ho */
    overflow: hidden;
  }

  .testimonial {
    display: none;
    flex-direction: column;
    justify-content: space-between;
    height: 100%;
    opacity: 0;
    transition: opacity 0.3s ease;
  }

  .testimonial.active {
    display: flex;
    opacity: 1;
  }

  .testimonial p {
    margin-bottom: 20px;
    overflow: auto;
    max-height: 180px;
    /* scrollable area for long text */
  }

  .testimonial-footer {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: #B87C4B;
    color: white;
    border: none;
    padding: 8px 12px;
    border-radius: 50%;
    font-size: 18px;
    z-index: 1;
    cursor: pointer;
  }
</style>



<?php
include('footer.php');
?>