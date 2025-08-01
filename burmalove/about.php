<?php
include('header.php');
include('conn.php');

?>



     <!-- === Fullscreen Carousel Start === -->
  <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
      <!-- Slide 1 -->
      <div class="carousel-item active">
        <img src="img/imgae22.avif" class="d-block w-100" alt="Slide 1" />
        <div class="carousel-caption-custom page-header">
          <h1 class="pm-page-heading">About Us</h1>
        </div>
      </div>
      <!-- Slide 2 -->
      <div class="carousel-item">
        <img src="img/image23.avif" class="d-block w-100" alt="Slide 2" />
        <div class="carousel-caption-custom page-header">
          <h1 class="pm-page-heading">About Us</h1>
        </div>
      </div>
      
    </div>
    <!-- Custom Previous Button -->
    <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev" aria-label="Previous" style="background: none; border: none;">
      <svg viewBox="0 0 16 16" fill="none" stroke-linecap="round" stroke-linejoin="round" class="pop-icon" width="20" height="40">
        <path d="M12.667 8H3.333M8 12.667L3.333 8 8 3.333" stroke="currentColor"></path>
      </svg>
    </button>
    <!-- Custom Next Button -->
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next" aria-label="Next" style="background: none; border: none;">
      <svg viewBox="0 0 16 16" fill="none" stroke-linecap="round" stroke-linejoin="round" class="pop-icon" width="20" height="40">
        <path d="M3.333 8h9.334M8 3.333L12.667 8 8 12.667" stroke="currentColor"></path>
      </svg>
    </button>
  </div>
  <!-- === Fullscreen Carousel End === -->
    <div id="scale-border"></div>
    <section>
        <div class="container-fluid">

            <div class="row">
                <div class="col-md-5">
                    <img src="img\about2.avif" class="image1" alt="">
                </div>
                <div class="col-md-7">
                    <h2 class="headline">
                        Bringing the Flavors of Burma to the Bay Area and Beyond
                    </h2>
                    <div class="maincont">

                        <div class="pea">
                            <img src="images\f13214dc-0e44-4006-b3ce-ed0cc7aa74cc.avif" alt="" class="peacock">
                            <hr>

                            <p class="main">
                                Welcome to Burma Love, the vibrant and contemporary younger sibling of Burma Superstar.
                            </p>
                            <p class="main">
                                Since opening in 2014, Burma Love has aimed to expand the legacy of bringing authentic
                                Burmese cuisine to a wider audience. We are on a mission to unite cultures through the
                                universal language of food, introducing diners to the rich flavors, traditions, and
                                culture of Burma.
                            </p>
                            <p class="main">
                                Our menu features dishes deeply rooted in tradition, each artfully prepared to showcase
                                the diverse and vibrant flavors of Burma. At Burma Love restaurants, we strive to share
                                Burmese culture and cuisine by sparking curiosity, celebrating flavor exploration, and
                                spreading love the Burma way: through the simple goodness of food.
                            </p>
                            <p class="main">
                                With every dish we serve, and every person we connect with, we are reminded of the
                                transformative power of food. Join us in celebrating the joy of Burmese cuisine and
                                embracing the diversity that enriches our world, one bite at a time. Discover the
                                essence of Burma Love – where tradition meets adventure, and every meal is a
                                celebration.
                            </p>
                        </div>
                    </div>
                    <div class="button1">
                        <a href="#" class="buttonouter">OUR LOCATION</a>

                    </div>
                </div>
            </div>
        </div>
    </section>


    <section>
        <div class="container-fluid"> <!-- Fixed 'container-fulid' typo -->

            <div class="row">
                <!-- Text Column First -->
                <div class="col-md-7">
                    <h2 class="headline">
                        Passion & Authenticity
                    </h2>

                    <div class="maincont">
                        <div class="pea">
                            <img src="https://popmenucloud.com/cdn-cgi/image/width=150,height=150,format=auto,fit=scale-down/acpnyldu/dce660f9-a12d-4683-8d68-c3ce7f7e02f5.png" alt="Logo" alt="Peacock Icon"
                                class="peacock">
                                <hr>

                            <p class="main">
                                For more than two decades, the long queues continue as the Burma Superstar family of
                                restaurants strives to set and uphold the highest standards of Burmese culinary
                                excellence and cultural diversity. Through the expansion of our restaurants, cookbook,
                                workshops, community investment, and consumer food products, our greater mission of
                                bringing Burmese food and culture to world prominence continues to grow.
                            </p>
                            
                        </div>
                    </div>

                    <div class="button1">
                        <a href="#" class="buttonouter" role="button">INQUIRE NOW</a>
                    </div>
                </div>

                <!-- Image Column Second -->
                <div class="col-md-5">
                    <img src="img\image25.avif" class="image1"
                        alt="Burma Love Restaurant Interior">
                </div>
            </div>
        </div>
    </section>

 <section class="imgback">
  <div class="outer-container">
    <div class="image-container" id="gallery">
      <img src="img/AbtGallery1.avif" alt="Image 1">
      <img src="img/AbtGallery2.avif" alt="Image 2">
      <img src="img/AbtGallery3.avif" alt="Image 3">
      <img src="img/AbtGallery4.avif" alt="Image 4">
      <img src="img/AbtGallery5.avif" alt="Image 5">
    </div>
  </div>
</section>

<!-- Lightbox -->
<div class="lightbox" id="lightbox">
  <div class="lightbox-content" id="lightbox-content">
    <span class="close" onclick="closeLightbox()">&times;</span>
    <img id="lightbox-img" src="" alt="Full Image">
    <div class="arrow-controls">
      <button onclick="prevImage()">&#8592;</button>
      <button onclick="nextImage()">&#8594;</button>
    </div>
    <div class="zoom-controls">
      <button onclick="zoomIn()">+</button>
      <button onclick="zoomOut()">−</button>
      <button onclick="resetZoom()">Reset</button>
    </div>
  </div>
</div>

<script>
  let scale = 1;
  let startX = 0, startY = 0, isDragging = false;
  let translateX = 0, translateY = 0;
  const lightbox = document.getElementById('lightbox');
  const lightboxImg = document.getElementById('lightbox-img');
  const images = Array.from(document.querySelectorAll('.image-container img'));
  let currentIndex = 0;

  images.forEach((img, index) => {
    img.addEventListener('click', () => openLightbox(index));
  });

  function openLightbox(index) {
    currentIndex = index;
    lightboxImg.src = images[index].src;
    lightbox.classList.add('open');
    resetZoom(true);
  }

  function closeLightbox() {
    lightbox.classList.remove('open');
  }

  function nextImage() {
    currentIndex = (currentIndex + 1) % images.length;
    openLightbox(currentIndex);
  }

  function prevImage() {
    currentIndex = (currentIndex - 1 + images.length) % images.length;
    openLightbox(currentIndex);
  }

  function zoomIn() {
    scale += 0.1;
    updateTransform();
  }

  function zoomOut() {
    scale = Math.max(0.1, scale - 0.1);
    updateTransform();
  }

  function resetZoom(resetOnly = false) {
    scale = 1;
    translateX = 0;
    translateY = 0;
    updateTransform();
    if (!resetOnly) {
      lightboxImg.style.cursor = 'grab';
    }
  }

  function updateTransform() {
    lightboxImg.style.transform = `scale(${scale}) translate(${translateX}px, ${translateY}px)`;
  }

  // Drag to Pan
  lightboxImg.addEventListener('mousedown', (e) => {
    isDragging = true;
    startX = e.clientX - translateX;
    startY = e.clientY - translateY;
    lightboxImg.style.cursor = 'grabbing';
  });

  document.addEventListener('mouseup', () => {
    isDragging = false;
    lightboxImg.style.cursor = 'grab';
  });

  document.addEventListener('mousemove', (e) => {
    if (isDragging && scale > 1) {
      translateX = e.clientX - startX;
      translateY = e.clientY - startY;
      updateTransform();
    }
  });

  lightbox.addEventListener('click', (e) => {
    if (e.target === lightbox) {
      closeLightbox();
    }
  });
</script>


<?php
include('footer.php');
?>