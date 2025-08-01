<?php
include('header.php');
include('conn.php');



if (isset($_POST['submitBtn'])) {


  $firstname = $_POST['firstname'];
  $lastname = $_POST['lastname'];
  $email = $_POST['email'];
  $phone = $_POST['phone'];
  $paragrapgh = $_POST['paragrapgh'];


  $contactsql = "INSERT INTO `contact_us`(`firstname`, `lastname`, `email`, `phone`, `paragrapgh`) VALUES ('$firstname','$lastname','$email','$phone','$paragrapgh')";
  $contactresult = mysqli_query($conn, $contactsql);
}
?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Full Screen Carousel with Contact Form & Sections</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
  <!-- Custom CSS -->
  <link rel="stylesheet" href="./css/style.css">
  <!-- Optional Font -->
  <link href="https://fonts.googleapis.com/css2?family=Rufina:wght@400;700&display=swap" rel="stylesheet">
  <!-- Add this in <head> -->
  <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@300&display=swap" rel="stylesheet">
</head>

<body>
  <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">
    <div class="carousel-inner">

      <!-- Slide 1 -->
      <div class="carousel-item active">
        <div class="custom-slider-wrapper">
          <img src="img/db72d440-a3c7-43c0-846b-6fe1f796f828.avif" class="d-block w-100" alt="Slide 1" />
          <div class="custom-slider-overlay"></div>
          <div class="custom-slider-caption">
            <h1 class="pm-page-heading">contact </h1>
          </div>
        </div>
      </div>

      <!-- Slide 2 -->
      <div class="carousel-item">
        <div class="custom-slider-wrapper">
          <img src="img/image15.avif" class="d-block w-100" alt="Slide 2" />
          <div class="custom-slider-overlay"></div>
          <div class="custom-slider-caption">
            <h1 class="pm-page-heading">contact</h1>
          </div>
        </div>
      </div>

      <!-- Slide 3 -->
      <div class="carousel-item">
        <div class="custom-slider-wrapper">
          <img src="img/0884ed46-fd10-46cb-8b55-48058003165a.avif" class="d-block w-100" alt="Slide 3" />
          <div class="custom-slider-overlay"></div>
          <div class="custom-slider-caption">
            <h1 class="pm-page-heading">contact</h1>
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
  <!-- === Fullscreen Carousel End === -->
  <!-- Decorative Divider / Border -->
  <div id="scale-border"></div>

  <section class="bg_menuimg" id="bml-section" style="background-color: #f8efed;background-image: url('img/decor-left.png'), url('img/movie15.png'); background-size: 700px, 780px;background-attachment: fixed; background-repeat: no-repeat, no-repeat;background-position-x: -50vw, 90vw;background-position-y: 600px, -100px;min-height: 100vh;display: flex;flex-direction: column;align-items: center;justify-content: center;text-align: center;padding: 90px 20px 90px 20px;">

    <div class="bml-form-wrapper">
      <h2 class="bml-title">Contact Us</h2>
      <p class="bml-subtitle">We will get back to you as soon as possible!</p>

      <form method="post" id="contactForm" novalidate>

        <div class="form-group">
          <input type="text" name="firstname" id="firstname" required>
          <label for="firstname">First Name</label>
          <div class="error-message" style="text-align: left;">First name is required.</div>
        </div>

        <div class="form-group">
          <input type="text" name="lastname" id="lastname" required>
          <label for="lastname">Last Name</label>
          <div class="error-message" style="text-align: left;">Last name is required.</div>
        </div>

        <div class="form-group">
          <input type="email" name="email" id="email" required>
          <label for="email">Email</label>
          <div class="error-message" style="text-align: left;">Valid email is required.</div>
        </div>

        <div class="form-group">
          <input type="text" name="phone" id="phone" required>
          <label for="phone">Phone</label>
          <div class="error-message" style="text-align: left;">Phone number is required.</div>
        </div>

        <div class="form-group">
          <textarea name="paragrapgh" id="paragrapgh" rows="4" required></textarea>
          <label for="paragrapgh">Paragraph</label>
          <div class="error-message" style="text-align: left;">Message is required.</div>
        </div>

        <div class="d-grid">
          <button type="submit" name="submitBtn" class="btn btn-brown">Submit</button>
        </div>

      </form>
      <style>
        /* Default hide error message */
        .error-message {
          display: none;
          color: red;
          font-size: 13px;
          margin-top: 4px;
        }

        /* Only show red border and message after validation */
        .was-validated input:invalid,
        .was-validated textarea:invalid {
          border: 2px solid red !important;
        }

        .was-validated input:invalid~.error-message,
        .was-validated textarea:invalid~.error-message {
          display: block;
        }
      </style>
      <script>
        const form = document.getElementById("contactForm");

        form.addEventListener("submit", function(e) {
          if (!form.checkValidity()) {
            e.preventDefault();
            form.classList.add("was-validated");
          }
        });
      </script>
    </div>
  </section>



  <!-- Bootstrap Bundle JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>

<?php
include('footer.php');
?>