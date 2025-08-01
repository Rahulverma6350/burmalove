<?php
include('header.php');
?>

<!-- === Fullscreen Carousel Start === -->
<div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">
        <!-- Slide 1 -->
        <div class="carousel-item active">
            <img src="img/0884ed46-fd10-46cb-8b55-48058003165a.avif" class="d-block w-100" alt="Slide 1" />
            <div class="carousel-caption-custom page-header">
                <h1 class="pm-page-heading">PRESS </h1>
            </div>
        </div>
        <!-- Slide 2 -->
        <div class="carousel-item">
            <img src="img/0884ed46-fd10-46cb-8b55-48058003165a.avif" class="d-block w-100" alt="Slide 2" />
            <div class="carousel-caption-custom page-header">
                <h1 class="pm-page-heading">PRESS</h1>
            </div>
        </div>
        <!-- Slide 3 -->
        <div class="carousel-item">
            <img src="img/0884ed46-fd10-46cb-8b55-48058003165a.avif" class="d-block w-100" alt="Slide 3" />
            <div class="carousel-caption-custom page-header">
                <h1 class="pm-page-heading">PRESS</h1>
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




<section id="scale-border" class="pm-custom-section pm-custom-section-text-box_section fr-view jss157 jss160 jss156 jss159 jss158 jss161" tabindex="-1">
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
</section>


<style>
    .image-card::before {
        content: "";
        display: block;
        height: 1px;
        background-color: #ccc;
        width: 50%;
        margin: 0 auto 20px auto;
    }

    .image-card {
        position: relative;
        overflow: hidden;
        transition: transform 0.3s;
    }

    .image-card img {
        width: 100%;
        display: block;
        margin-top: 50px;
    }

    .image-info {
        text-align: center;
        margin-top: 10px;
    }

    .image-info span {
        display: block;
        color: #7f7e7e;
        font-weight: 500;
    }

    .image-info h5 {
        margin-top: 5px;
        font-size: 24px;
        color: rgb(75 71 67);
        letter-spacing: 2px;
    }
    .card-margin{
        margin-top:70px;
    }
</style>


<section class="pink_color">
    <div class="container py-5">
        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-md-4">
                <div class="image-card">
                    <img src="img/press1.avif" alt="Image 1">

                </div>
                <div class="image-info">
                    <span>June 20, 2025</span>
                    <h5>The Bay Area Legacy Of The Burma Superstar Restaurant Family</h5>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-4">
                <div class="image-card">
                    <img src="img/press2.avif" alt="Image 2">

                </div>
                <div class="image-info">
                    <span>June 20, 2025</span>
                    <h5>IT'S ALWAYS BUMPIN' AT BURMA SUPERSTAR</h5>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-4">
                <div class="image-card">
                    <img src="img/press2.avif" alt="Image 2">

                </div>
                <div class="image-info">
                    <span>June 20, 2025</span>
                    <h5>BURMESE FOOD COULD BE THE NEXT GLOBAL CULINARY PHENOMENON</h5>
                </div>
            </div>

            <div class="row" style="display: flex;justify-content: center;">
                <!-- Card 4 -->
                <div class="col-md-4">
                    <div class="image-card card-margin">
                        <img src="img/press2.avif" alt="Image 2">

                    </div>
                    <div class="image-info">
                        <span>June 20, 2025</span>
                        <h5>Desmond Tan Has a Fermented Tea Leaf Guy</h5>
                    </div>
                </div>
                <!-- Card 5 -->
                <div class="col-md-4">
                    <div class="image-card card-margin">
                        <img src="img/press2.avif" alt="Image 2">

                    </div>
                    <div class="image-info">
                        <span>June 20, 2025</span>
                        <h5>TAKE A SPIN THROUGH BURMA LOVE, BURMA SUPERSTAR'S MISSION SPINOFF</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<style>
    .logo-section {
      padding: 65px 0;
      background-color: #f9f9f9;
    }
    .logo-wrapper {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      align-items: center;
    }
    .logo-wrapper img {
      max-height: 60px;
      width: 120px;
      transition: transform 0.3s;
      opacity: 0.7;
    }
</style>

<section class="logo-section">
  <div class="container-fluid">
    <div class="logo-wrapper">
      <img src="img/pressbrand1.avif" alt="Logo 1">
      <img src="img/pressbrand2.avif" alt="Logo 2">
      <img src="img/pressbrand3.avif" alt="Logo 3">
      <img src="img/pressbrand4.avif" alt="Logo 4">
      <img src="img/pressbrand5.avif" alt="Logo 5">
      <img src="img/pressbrand6.avif" alt="Logo 6">
      <img src="img/pressbrand7.avif" alt="Logo 7">
    </div>
  </div>
</section>




<?php
include('footer.php');
?>