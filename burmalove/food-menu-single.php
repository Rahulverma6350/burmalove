<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Product Modal with Back & Photo</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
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
}

.left-side img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Back Button */
.back-btn {
    position: absolute;
    top: 20px;
    left: 20px;
    background: rgba(0,0,0,0.7);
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
    background: rgba(0,0,0,0.9);
}

/* Photo Button */
.photo-link {
    position: absolute;
    top: 20px;
    right: 20px;
    background: rgba(0,0,0,0.7);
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
    background: rgba(0,0,0,0.9);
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
    background: rgba(0,0,0,0.9);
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
</head>

<body>

<!-- Lightbox for Full Image -->
<div id="lightbox" class="lightbox">
  <a href="#" class="lightbox-close">&times;</a>
  <img src="img/image18.avif" alt="Full View">
</div>

<!-- Button to Open Modal -->
<div class="text-center mt-5">
    <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#productModal">
        Open Product
    </button>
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
</body>
</html>
