<?php
include('header.php');
include("conn.php");

?>



<!-- === Fullscreen Carousel Start === -->
<div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
  <div class="carousel-inner">
    <!-- Slide 1 -->
    <div class="carousel-item active">
      <img src="img/0884ed46-fd10-46cb-8b55-48058003165a.avif" class="d-block w-100" alt="Slide 1" />
      <div class="carousel-caption-custom page-header">
        <h1 class="pm-page-heading">Our Locations</h1>
      </div>
    </div>
    <!-- Slide 2 -->
    <div class="carousel-item">
      <img src="img/0ce83423-70d3-4240-b435-f10eefe2535e.jpg.avif" class="d-block w-100" alt="Slide 2" />
      <div class="carousel-caption-custom page-header">
        <h1 class="pm-page-heading">Our Locations</h1>
      </div>
    </div>
    <!-- Slide 3 -->
    <div class="carousel-item">
      <img src="img/0884ed46-fd10-46cb-8b55-48058003165a.avif" class="d-block w-100" alt="Slide 3" />
      <div class="carousel-caption-custom page-header">
        <h1 class="pm-page-heading">Our Locations</h1>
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
<!-- Decorative Divider / Border -->
<div id="scale-border"></div>
<!-- === Google Map Embed Section === -->
<div class="light_pnik">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="map-container">
          <iframe
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.020088415457!2d-122.42067968468123!3d37.77851987975869!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8085809cabc1e8d5%3A0x6a3a3e3a3e2b7f2b!2sTwitter%20HQ!5e0!3m2!1sen!2sus!4v1600000000000!5m2!1sen!2sus"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade">
          </iframe>
        </div>
      </div>
    </div>
  </div>
  <!-- === Google Map End === -->
  <!-- === Location Section Start === -->
 <section id="all-locations" class="light_pnik">
  <div class="container">
    <div class="pm-location-search-list">
      <div class="row">

        <?php
        include("conn.php");

        // Fetch all locations
        $locedsql = mysqli_query($conn, "SELECT * FROM location");

        while ($locationResult = mysqli_fetch_assoc($locedsql)) {
          $locName   = htmlspecialchars($locationResult['location_name']);
          $address   = htmlspecialchars($locationResult['address'] ?? '8 Mint Plaza');
          $city      = htmlspecialchars($locationResult['city'] ?? 'San Francisco, CA 94103');
          $phone     = htmlspecialchars($locationResult['phone'] ?? '(415) 764-4965');
          $email     = htmlspecialchars($locationResult['email'] ?? 'info@example.com');
          $link      = htmlspecialchars($locationResult['link'] ?? '#');
          $instaLink = htmlspecialchars($locationResult['instagram_link'] ?? '#');
          $fbLink    = htmlspecialchars($locationResult['facebook_link'] ?? '#');
        ?>
          <div class="col-md-4 col-xs-12 pm-location">
            <section>
              <h2><?= $locName ?></h2>

              <p class="para">
                <a href="#">
                  <span><?= $address ?></span>
                  <span style="display: block; color: #4B4743;font-size: 14px;"><?= $city ?></span>
                </a>
              </p>

              <p class="para"><?= $email ?></p>
              <p><a class="para" href="tel:<?= $phone ?>"><?= $phone ?></a></p>

              <!-- ✅ Fixed Location Button -->
              <a class="MuiButtonBase-root MuiButton-root jss5 MuiButton-text jss424 location-links pm-button MuiButton-textSizeSmall MuiButton-sizeSmall"
                href="food-menu-valencia.php?id_location=<?= $locationResult['id_location']; ?>" target="_self">
                <span class="MuiButton-label jss6 jss436">📍 Location Details</span>
                <span class="MuiTouchRipple-root"></span>
              </a>

              <div class="hours mt-3">
                <div class="hours-entry">
                  <span class="hours-day">Monday - Thursday:</span>
                  <span class="hours-time">11:30 am - 9:30&nbsp;pm</span>
                </div>
                <div class="hours-entry">
                  <span class="hours-day">Friday - Saturday:</span>
                  <span class="hours-time">11:30 am - 10:00&nbsp;pm</span>
                </div>
                <div class="hours-entry">
                  <span class="hours-day">Sunday:</span>
                  <span class="hours-time">11:30 am - 9:30&nbsp;pm</span>
                </div>
              </div>

              <div class="social d-flex gap-3 justify-content-center mt-3">
                <?php if (!empty($instaLink)) : ?>
                  <a class="social-icon instagram" href="<?= $instaLink ?>" target="_blank" aria-label="Instagram" rel="noopener">
                    <svg viewBox="0 0 16 16" fill="none" stroke-linecap="round" stroke-linejoin="round" class="pop-icon" color="inherit" font-size="inherit" aria-hidden="true" width="24" height="24">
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
                <?php endif; ?>

                <?php if (!empty($fbLink)) : ?>
                  <a class="social-icon facebook" href="<?= $fbLink ?>" target="_blank" aria-label="Facebook" rel="noopener">
                    <svg viewBox="0 0 320 512" fill="currentColor" width="24" height="24" aria-hidden="true">
                      <path d="M279.14 288l14.22-92.66h-88.91V127.13c0-25.35 12.42-50.06 52.24-50.06H293V6.26S273.15 0 248.44 0c-73.22 0-121 44.38-121 124.72V195.3H89.09V288h38.35v224h92.2V288z" />
                    </svg>
                  </a>
                <?php endif; ?>
              </div>

            </section>
          </div>
        <?php } ?>

        <style>
          .social-icon svg {
            color: #444;
            font-size: 22px;
            transition: color 0.3s, transform 0.3s;
          }

          .social-icon:hover svg {
            transform: scale(1.2);
          }

          .social-icon.instagram:hover svg {
            color: #E1306C;
          }

          .social-icon.facebook:hover svg {
            color: #1877f2;
          }
        </style>

      </div>
    </div>
  </div>
</section>

</div>
<!-- === Location Section End === -->
<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>


<?php
include('footer.php');
?>