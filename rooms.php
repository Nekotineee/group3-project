<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InfoLogic - ROOMS</title>
    <?php require("hnf/links.php"); ?>

    <style>
/* Global Background like HOME */
body {
    font-family: 'Domine', serif;
    background: linear-gradient(to bottom, #f3ece2 0%, #f3ece2 100%);
    color: #4b3f3f;
    min-height: 100vh;
}

/* Page Header */
.h-font {
    color: #6b4f4f;
}

.h-line {
    width: 70px;
    height: 4px;
    background-color: #a9745b;
    margin: 10px auto;
    border-radius: 5px;
}

/* Navbar Filters */
.navbar.bg-light {
    background-color: rgba(255, 248, 240, 0.95) !important; /* slightly transparent */
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    padding: 15px;
}

.navbar h4 {
    color: #6b4f4f;
    font-weight: bold;
}

.navbar .form-label {
    color: #4b3f3f;
    font-weight: 500;
}

.navbar input.form-control,
.navbar input[type="number"] {
    border-radius: 10px;
    border: 1px solid #c48f6a;
    padding: 8px;
    box-shadow: none;
    transition: border-color 0.3s, box-shadow 0.3s;
}

.navbar input.form-control:focus,
.navbar input[type="number"]:focus {
    border-color: #a9745b;
    box-shadow: 0 0 5px rgba(167,116,91,0.3);
}

.navbar .form-check-input {
    accent-color: #a9745b;
}

/* Room Cards */
.card {
    border-radius: 15px;
    overflow: hidden;
    transition: transform 0.3s, box-shadow 0.3s;
    background-color: rgba(255,248,240,0.9); /* slightly transparent cream */
    position: relative;
}

/* Hover Zoom on Images */
.card img {
    border-radius: 12px;
    object-fit: cover;
    transition: transform 0.4s ease, filter 0.4s ease;
}

.card:hover img {
    transform: scale(1.05);
    filter: brightness(0.9);
}

/* Card Shadow and Lift */
.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
}

/* Card Text */
.card h5 {
    color: #6b4f4f;
    font-weight: bold;
}

.card .features h6,
.card .facilities h6,
.card .guests h6 {
    font-size: 0.95rem;
    color: #4b3f3f;
    margin-bottom: 5px;
}

.card .badge {
    background-color: #fff8f0;
    color: #4b3f3f;
    border: 1px solid #c48f6a;
    margin-right: 5px;
    margin-bottom: 5px;
    font-size: 0.8rem;
}

/* Buttons */
.card .btn-dark {
    background-color: #a9745b;
    border-color: #a9745b;
    color: #fff;
    border-radius: 10px;
    transition: background-color 0.3s, transform 0.2s;
}

.card .btn-dark:hover {
    background-color: #8b5e45;
    transform: scale(1.05);
}

.card .btn-outline-dark {
    border-color: #a9745b;
    color: #6b4f4f;
    border-radius: 10px;
    transition: background-color 0.3s, color 0.3s;
}

.card .btn-outline-dark:hover {
    background-color: #a9745b;
    color: #fff;
}

/* Responsive Adjustments */
@media screen and (max-width: 992px) {
    .navbar {
        margin-bottom: 20px;
    }
}

@media screen and (max-width: 768px) {
    .card .col-md-5,
    .card .col-md-2 {
        margin-top: 15px;
    }
}
</style>


</head>
<body class = "bg-light">

    <?php require("hnf/header.php"); ?>

    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">OUR ROOMS</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-3">Discover our exquisite rooms designed for comfort and luxury.
        </p>
    </div>

    <div class="container">
        <div class="row">

            <div class="col-lg-3 col-md-12 mb-lg-0 mb-4 px-lg-0">
              <nav class="navbar navbar-expand-lg vavbar-light bg-light rounded shadow">
                <div class="container-fluid flex-lg-column align-items-stretch">
                  <h4 class = "mt-2">FILTERS</h4>
                  <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#filterDropdown" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                  </button>
                  <div class="collapse navbar-collapse flex-column align-items-stretch mt-2" id="filterDropdown">
                    <div class="border bg-light p-3 rounded mb-3">
                      <h5 class="mb-3" style="font-size: 18px;">CHECK AVAILABILITY</h5>
                      <label class="form-label">Check-in</label>
                      <input type="date" class="form-control shadow-none mb-3">
                      <label class="form-label">Check-out</label>
                      <input type="date" class="form-control shadow-none">
                    </div>
                    <div class="border bg-light p-3 rounded mb-3">
                      <h5 class="mb-3" style="font-size: 18px;">FACILITIES</h5>
                      <div class = "mb-2">
                          <input type ="checkbox" id ="f1" class="form-check-input shadow-none me-1">
                          <label class="form-check-label" for="f1">Facility one</label>
                      </div>
                      <div class = "mb-2">
                          <input type ="checkbox" id ="f2" class="form-check-input shadow-none me-1">
                          <label class="form-check-label" for="f2">Facility two</label>
                      </div>
                      <div class = "mb-2">
                          <input type ="checkbox" id ="f3" class="form-check-input shadow-none me-1">
                          <label class="form-check-label" for="f3">Facility three</label>
                      </div>
                    </div>
                    <div class="border bg-light p-3 rounded mb-3">
                      <h5 class="mb-3" style="font-size: 18px;">GUESTS</h5>
                      <div class="d-flex">
                          <div class="me-3">
                            <label class="form-label">Adults</label>
                            <input type="number" class="form-control shadow-none">
                          </div>
                          <div>
                            <label class="form-label">Childrens</label>
                            <input type="number" class="form-control shadow-none">
                          </div>
                      </div>
                    </div>
                  </div>
                </div>
              </nav>
            </div>

            <div class="col-lg-9 col-md-12 px-4">

                <!-- room 1 -->
                <div class="card mb-4 border-0 shadow" >
                    <div class="row g-0 p-3 align-items-center">
                        <div class="col-md-4 mb-lg-0 mb-md-0 mb-3">
                            <img src="images/carousel/1.jpg" class="img-fluid roundeded">
                        </div>
                        <div class="col-md-5 px-lg-3 px-md-3 px-0">
                            <h5 class="mb-3">Manila</h5>
                            <div class="features mb-3">
                                <h6 class="mb-1">Features</h6>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">1 Room/2 Person</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">1 Bathroom</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">1 Balcony</span>
                            </div>
                            <div class="facilities mb-3">
                                <h6 class="mb-1">Facilities</h6>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">Wi-Fi</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">Television</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">AC</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">Room Heater</span>
                            </div>
                            <div class="guests">
                                <h6 class="mb-1">Guests</h6>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">
                                    2 Adults
                                </span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">
                                    2 Childrens
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 text-center">
                            <h6 class="mb-4"> ₱1,199 per night</h6>
                            <a href="#" class="btn btn-sm w-100 btn-dark shadow-none mb-2">Book Now</a>
                            <a href="#" class="btn btn-sm w-100 btn-outline-dark shadow-none">More details</a>
                        </div>
                    </div>
                </div>

                <!-- Room2 -->
                <div class="card mb-4 border-0 shadow" >
                    <div class="row g-0 p-3 align-items-center">
                        <div class="col-md-4 mb-lg-0 mb-md-0 mb-4">
                            <img src="images/carousel/2.jpg" class="img-fluid roundeded">
                        </div>
                        <div class="col-md-5 px-lg-3 px-md-3 px-0">
                            <h5 class="mb-3">Cebu</h5>
                            <div class="features mb-3">
                                <h6 class="mb-1">Features</h6>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">1 Room/2 Person</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">1 Bathroom</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">1 Balcony</span>
                            </div>
                            <div class="facilities mb-3">
                                <h6 class="mb-1">Facilities</h6>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">Wi-Fi</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">Television</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">AC</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">Dining Set</span>
                            </div>
                            <div class="guests">
                                <h6 class="mb-1">Guests</h6>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">
                                    2 Adults
                                </span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">
                                    2 Childrens
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 text-center">
                            <h6 class="mb-4"> ₱5,999 per night</h6>
                            <a href="#" class="btn btn-sm w-100 btn-dark shadow-none mb-2">Book Now</a>
                            <a href="#" class="btn btn-sm w-100 btn-outline-dark shadow-none">More details</a>
                        </div>
                    </div>
                </div>

                <!-- Room3 -->
                <div class="card mb-4 border-0 shadow" >
                    <div class="row g-0 p-3 align-items-center">
                        <div class="col-md-4 mb-lg-0 mb-md-0 mb-4">
                            <img src="images/carousel/3.jpg" class="img-fluid roundeded">
                        </div>
                        <div class="col-md-5 px-lg-3 px-md-3 px-0">
                            <h5 class="mb-3">Naga City</h5>
                            <div class="features mb-3">
                                <h6 class="mb-1">Features</h6>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">1 Room/2 Person</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">1 Bathroom</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">1 Balcony</span>
                            </div>
                            <div class="facilities mb-3">
                                <h6 class="mb-1">Facilities</h6>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">Wi-Fi</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">Television</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">AC</span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">Room Kitchen</span>
                            </div>
                            <div class="guests">
                                <h6 class="mb-1">Guests</h6>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">
                                    2 Adults
                                </span>
                                <span class="badge rounded-pill bg-light text-dark text-wrap">
                                    2 Childrens
                                </span>
                            </div>
                        </div>
                        <div class="col-md-2 mt-lg-0 mt-md-0 mt-4 text-center">
                            <h6 class="mb-4"> ₱12,999 per night</h6>
                            <a href="#" class="btn btn-sm w-100 btn-dark shadow-none mb-2">Book Now</a>
                            <a href="#" class="btn btn-sm w-100 btn-outline-dark shadow-none">More details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <?php require("hnf/footer.php"); ?>

</body>
</html>