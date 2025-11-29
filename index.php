<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>InfoLogic Hotel - HOME</title>
    <?php require('hnf/links.php'); ?>

    <style>
      
      /* Firefox */
      input[type=number] {
        -moz-appearance: textfield;
      }

/* Global */
body {
    font-family: 'Domine', serif;
    background-color: #f3ece2; /* warm cream background */
    color: #4b3f3f; /* dark coffee text */
}

/* Carousel */
.swiper {
    height: 450px;
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

.swiper-slide img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s;
}

.swiper-slide img:hover {
    transform: scale(1.05);
}

/* Availability Form */
.availability-form {
    margin-top: -75px;
    position: relative;
    z-index: 1000;
}

.availability-form .bg-white {
    background-color: #fff8f0;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    padding: 25px;
}

.availability-form h5 {
    color: #6b4f4f;
    font-weight: bold;
    margin-bottom: 20px;
}

.availability-form .form-control,
.availability-form .form-select {
    border-radius: 10px;
    border: 1px solid #c48f6a;
    padding: 10px;
    box-shadow: none;
    transition: border-color 0.3s, box-shadow 0.3s;
}

.availability-form .form-control:focus,
.availability-form .form-select:focus {
    border-color: #a9745b;
    box-shadow: 0 0 5px rgba(167,116,91,0.3);
}

.availability-form button {
    background-color: #a9745b;
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 10px;
    width: 100%;
    font-weight: bold;
    transition: background-color 0.3s, transform 0.2s;
}

.availability-form button:hover {
    background-color: #8b5e45;
    transform: scale(1.05);
}

/* Ratings Section */
h2.h-font {
    color: #6b4f4f;
    margin-bottom: 30px;
}

.swiper-ratings .swiper-slide {
    background-color: #fff8f0;
    border-radius: 15px;
    padding: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: transform 0.3s, box-shadow 0.3s;
}

.swiper-ratings .swiper-slide:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

.swiper-ratings .profile i {
    color: #a9745b;
    margin-bottom: 5px;
}

.swiper-ratings .profile h6 {
    margin-top: 5px;
    font-weight: bold;
    color: #4b3f3f;
}

.swiper-ratings p {
    font-style: italic;
    font-size: 0.9rem;
    text-align: center;
    margin-top: 10px;
}

/* Stars */
.swiper-ratings .text-warning {
    color: #d65a4a;
}

/* Navigation buttons */
.swiper-ratings-button-prev,
.swiper-ratings-button-next {
    color: #a9745b;
    font-size: 28px;
    top: 50%;
    transform: translateY(-50%);
}

.swiper-ratings-button-prev:hover,
.swiper-ratings-button-next:hover {
    color: #8b5e45;
}

/* Responsive */
@media screen and (max-width: 768px) {
    .availability-form {
        margin-top: 20px;
    }
}

      

    </style>
  </head>

  <body>

  <?php require('hnf/header.php'); ?>

    <!-- Carousel -->
    <div class="container-fluid px-lg-4 mt-4">
      <div class="swiper mySwiper">
        <div class="swiper-wrapper">
          <div class="swiper-slide"><img src="images/carousel/1.jpg" alt="Slide 1"></div>
          <div class="swiper-slide"><img src="images/carousel/2.jpg" alt="Slide 2"></div>
          <div class="swiper-slide"><img src="images/carousel/3.jpg" alt="Slide 3"></div>
          <div class="swiper-slide"><img src="images/carousel/4.jpg" alt="Slide 4"></div>
          <div class="swiper-slide"><img src="images/carousel/5.jpg" alt="Slide 5"></div>
          <div class="swiper-slide"><img src="images/carousel/6.jpg" alt="Slide 6"></div>
        </div>

        <!-- Pagination -->
        <div class="swiper-pagination"></div>
      </div>
    </div>

    <!-- Check Availability form -->
     <div class="container availability-form">
      <div class="row align-items-center justify-content-end">
        <div class="col-lg-12 bg-white shadow p-4 rounded">
          <h5 class="mb-4">Check Availability</h5>
          <form>
            <div class="row align-items-end">
              <div class="col-lg-3 mb-3">
                <label class="form-label">Check-in</label>
                <input type="date" class="form-control shadow-none">
              </div>
              <div class="col-lg-3 mb-3">
                <label class="form-label">Check-out</label>
                <input type="date" class="form-control shadow-none">
              </div>
              <div class="col-lg-3 mb-3">
                <label class="form-label">Adult</label>
                <select class="form-select" aria-label="Default select example">
                  <option value="1">One</option>
                  <option value="2">Two</option>
                  <option value="3">Three</option>
                </select> 
              </div>
              <div class="col-lg-2 mb-3">
                <label class="form-label">Children</label>
                <select class="form-select" aria-label="Default select example">
                  <option value="1">One</option>
                  <option value="2">Two</option>
                  <option value="3">Three</option>
                </select> 
              </div>
              <div class="col-sm-1 mb-3">
                <button type="submit" class="btn btn-dark shadow-none custom-bg">Submit</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>


<!-- Ratings -->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">RATINGS</h2>
<div class="container">
  <div class="swiper swiper-ratings">

    <div class="swiper-wrapper mb-5">

      <!-- Slide 1 -->
      <div class="swiper-slide text-center p-4 bg-white shadow rounded">
        <div class="profile mb-2">
          <i class="bi bi-people-fill" style="font-size:40px;"></i>
          <h6 class="mt-1">User 1</h6>
          <div class="mb-1">
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-half text-warning"></i>
        </div>
        </div>
        <p>"Great place to stay! Very comfortable and friendly staff."</p>
      </div>

      <!-- Slide 2 -->
      <div class="swiper-slide text-center p-4 bg-white shadow rounded">
        <div class="profile mb-2">
          <i class="bi bi-people-fill" style="font-size:40px;"></i>
          <h6 class="mt-1">User 2</h6>
          <div class="mb-3">
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
        </div>
        </div>
        <p>"Amazing service and clean rooms. Highly recommended!"</p>
      </div>

      <!-- Slide 3 -->
      <div class="swiper-slide text-center p-4 bg-white shadow rounded">
        <div class="profile mb-2">
          <i class="bi bi-people-fill" style="font-size:40px;"></i>
          <h6 class="mt-1">User 3</h6>
          <div class="mb-3">
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
        </div>
        </div>
        <p>"Best hotel experience! Will definitely come back."</p>
      </div>

      <!-- Slide 4 -->
      <div class="swiper-slide text-center p-4 bg-white shadow rounded">
        <div class="profile mb-2">
          <i class="bi bi-people-fill" style="font-size:40px;"></i>
          <h6 class="mt-1">User 4</h6>
          <div class="mb-4">
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
          <i class="bi bi-star-fill text-warning"></i>
        </div>
        </div>
        <p>"Excellent staff and great amenities!"</p>
      </div>

    </div>

    <!-- Navigation Buttons -->
    <div class="swiper-ratings-button-prev swiper-button-prev"></div>
    <div class="swiper-ratings-button-next swiper-button-next"></div>

  </div>
</div>

<?php require('hnf/footer.php'); ?>

<br><br><br>
<br><br><br>          

  <!-- Swiper -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js"></script>

<script>
// Main Swiper
const swiper = new Swiper(".mySwiper", {
  loop: true,
  spaceBetween: 30,
  autoplay: {
    delay: 2500,
    disableOnInteraction: false,
  },
  pagination: {
    el: ".swiper-pagination",
    type: "progressbar",
  },
});

// Ratings Swiper
var ratingSwiper = new Swiper(".swiper-ratings", {
  slidesPerView: 3,
  spaceBetween: 20,
  loop: true,
  autoplay: {
    delay: 2500,
    disableOnInteraction: false,
  },
  navigation: {
    nextEl: ".swiper-ratings-button-next",
    prevEl: ".swiper-ratings-button-prev",
  },
  breakpoints: {
    0: { slidesPerView: 1 },
    576: { slidesPerView: 2 },
    992: { slidesPerView: 3 }
  }
});
</script>

  </body>
</html>