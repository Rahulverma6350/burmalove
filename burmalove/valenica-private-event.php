<?php 
include('header.php');
?>

<div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
  <div class="carousel-inner">
    
    <!-- Slide 1 -->
    <div class="carousel-item active">
      <div class="custom-slider-wrapper">
        <img src="img/db72d440-a3c7-43c0-846b-6fe1f796f828.avif" class="d-block w-100" alt="Slide 1" />
        <div class="custom-slider-overlay"></div>
        <div class="custom-slider-caption">
          <h1 class="pm-page-heading">Group Dining</h1>
        </div>
      </div>
    </div>

    <!-- Slide 2 -->
    <div class="carousel-item">
      <div class="custom-slider-wrapper">
        <img src="img/image15.avif" class="d-block w-100" alt="Slide 2" />
        <div class="custom-slider-overlay"></div>
        <div class="custom-slider-caption">
          <h1 class="pm-page-heading">Group Dining</h1>
        </div>
      </div>
    </div>

    <!-- Slide 3 -->
    <div class="carousel-item">
      <div class="custom-slider-wrapper">
        <img src="img/0884ed46-fd10-46cb-8b55-48058003165a.avif" class="d-block w-100" alt="Slide 3" />
        <div class="custom-slider-overlay"></div>
        <div class="custom-slider-caption">
          <h1 class="pm-page-heading">Group Dining</h1>
        </div>
      </div>
    </div>

  </div>

  <!-- Custom SVG Prev Button -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev" aria-label="Previous" style="background: none; border: none;">
    <svg viewBox="0 0 16 16" fill="none" stroke-linecap="round" stroke-linejoin="round" class="jss107 jss466 pop-icon" color="inherit" aria-hidden="true" width="20" height="40">
      <path d="M12.667 8H3.333M8 12.667L3.333 8 8 3.333" stroke="currentColor"></path>
    </svg>
  </button>

  <!-- Custom SVG Next Button -->
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next" aria-label="Next" style="background: none; border: none;">
    <svg viewBox="0 0 16 16" fill="none" stroke-linecap="round" stroke-linejoin="round" class="jss107 jss466 pop-icon" color="inherit" aria-hidden="true" width="20" height="40">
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


<section class="bml-info-section">
  <h2 class="pm-h2">Events</h2>
  <p class="bml-info-description">
    We would love for you to consider hosting your next event at Burma Love Valencia.  Please fill out the form below, and someone will get back with you as soon as possible.
  </p>
</section>



<section class="bg_menuimg" id="bml-section" style="background-color: #f8efed;background-image: url('img/decor-left.png'), url('img/movie15.png'); background-size: 700px, 780px;background-attachment: fixed; background-repeat: no-repeat, no-repeat;background-position-x: -50vw, 90vw;background-position-y: 600px, -100px;min-height: 100vh;display: flex;flex-direction: column;align-items: center;justify-content: center;text-align: center;padding: 130px 20px 121px 20px;">

  <div class="bml-form-wrapper">
    <h2 class="bml-title">Group Dining at Burma Love Valencia</h2>
    <p class="bml-subtitle">Contact us for more information about hosting your next event with us.</p>

    <form>
      <div class="bml-input-box">
        <input type="text" id="bml-fname" class="bml-input-field" placeholder=" " required>
        <label for="bml-fname" class="bml-input-label">First Name</label>
      </div>

      <div class="bml-input-box">
        <input type="text" id="bml-lname" class="bml-input-field" placeholder=" " required>
        <label for="bml-lname" class="bml-input-label">Last Name</label>
      </div>

      <div class="bml-input-box">
        <input type="email" id="bml-email" class="bml-input-field" placeholder=" " required>
        <label for="bml-email" class="bml-input-label">Email Address</label>
      </div>

      <div class="bml-input-box">
        <input type="text" id="bml-phone" class="bml-input-field" placeholder=" " required>
        <label for="bml-phone" class="bml-input-label">Phone Number</label>
      </div>

      <div class="bml-input-box">
        <input type="text" id="bml-event" class="bml-input-field" placeholder=" " required>
        <label for="bml-event" class="bml-input-label">Type of Event</label>
      </div>

      <div class="bml-input-box">
        <input type="date" id="bml-start-date" class="bml-input-field" required>
        <label for="bml-start-date" class="bml-input-label">Start Date</label>
      </div>

      <div class="bml-input-box">
        <input type="time" id="bml-start-time" class="bml-input-field" required>
        <label for="bml-start-time" class="bml-input-label">Start Time</label>
      </div>

      <div class="bml-input-box">
        <input type="text" id="bml-duration" class="bml-input-field" placeholder=" " required>
        <label for="bml-duration" class="bml-input-label">Time Required</label>
      </div>

      <div class="bml-input-box">
        <input type="text" id="bml-party" class="bml-input-field" placeholder=" " required>
        <label for="bml-party" class="bml-input-label">Size of Party</label>
      </div>

      <!-- ✅ Textarea exactly like input -->
      <div class="bml-input-box">
        <textarea id="bml-message" rows="4" class="bml-input-field" placeholder=" " required></textarea>
        <label for="bml-message" class="bml-input-label">Additional Message</label>
      </div>



      <div>
        <button type="submit" class="bml-submit-btn">Submit</button>
      </div>
    </form>
  </div>

</section>

<?php 
include('footer.php');
?>
