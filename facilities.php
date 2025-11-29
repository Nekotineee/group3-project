<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InfoLogic - FACILIIES</title>
    <?php require("hnf/links.php"); ?>
    <style>
      .pop:hover{
        border-top-color: brown !important;
        transform: scale(1.03);
        transition: all 0.3s;
      }

      /* Page Background */
body {
    background: linear-gradient(to bottom, #f3ece2 0%, #f3ece2 100%);
    font-family: 'Domine', serif;
    color: #4b3f3f;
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

/* Facility Cards */
.pop {
    background-color: rgba(255,248,240,0.95);
    border-radius: 15px;
    padding: 25px;
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-top-color 0.3s;
    border-top: 4px solid #a9745b;
}

.pop:hover {
    transform: translateY(-5px) scale(1.03);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
    border-top-color: #8b5e45;
}

/* Facility Icon & Title */
.pop img {
    width: 45px;
    height: 45px;
}

.pop h5 {
    color: #6b4f4f;
    font-weight: bold;
}

/* Facility Description */
.pop p {
    color: #4b3f3f;
    margin-top: 10px;
    font-size: 0.95rem;
}

/* Responsive adjustments */
@media screen and (max-width: 768px) {
    .pop {
        padding: 20px;
    }
    .pop img {
        width: 40px;
        height: 40px;
    }
}

/* Fade-in Animation */
.fade-in {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.8s ease-out, transform 0.8s ease-out;
}

.fade-in.visible {
    opacity: 1;
    transform: translateY(0);
}
    </style>
</head>
<body class = "bg-light">

    <?php require("hnf/header.php"); ?>

    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">OUR FACILITIES</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-3">
          Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quos dolor velit delectus, ad deserunt obcaecati? <br> Recusandae porro sit modi, facilis placeat aspernatur unde alias quae nulla. Exercitationem, beatae. Possimus, dicta?
        </p>
    </div>

    <!-- FACILITIES -->
    <div class="container">
      <div class="row">
        <div class="col-lg-4 col-md-6 mb-5 px-4">
          <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
            <div class="d-flex align-items-center mb-2">
              <img src="images/png/wifi.png" width="40px">
              <h5 class="m-0 ms-3">Wifi</h5>
            </div>
            <p>
              Lorem ipsum dolor sit amet consectetur adipisicing elit. Optio nobis at praesentium quo harum tempora molestias debitis ab voluptates nemo aliquam unde, maxime qui nihil id recusandae labore consectetur sequi?
            </p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-5 px-4">
          <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
            <div class="d-flex align-items-center mb-2">
              <img src="images/png/aircon.png" width="40px">
              <h5 class="m-0 ms-3">AC</h5>
            </div>
            <p>
              Lorem ipsum dolor sit amet consectetur adipisicing elit. Optio nobis at praesentium quo harum tempora molestias debitis ab voluptates nemo aliquam unde, maxime qui nihil id recusandae labore consectetur sequi?
            </p>
          </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-5 px-4">
          <div class="bg-white rounded shadow p-4 border-top border-4 border-dark pop">
            <div class="d-flex align-items-center mb-2">
              <img src="images/png/bed.svg" width="40px">
              <h5 class="m-0 ms-3">Beds</h5>
            </div>
            <p>
              Lorem ipsum dolor sit amet consectetur adipisicing elit. Optio nobis at praesentium quo harum tempora molestias debitis ab voluptates nemo aliquam unde, maxime qui nihil id recusandae labore consectetur sequi?
            </p>
          </div>
        </div>
      </div>
    </div>


    <?php require("hnf/footer.php"); ?>

    <script>
// Animate elements when they enter viewport
const faders = document.querySelectorAll('.pop');

const appearOptions = {
    threshold: 0.2, // 20% of card visible
    rootMargin: "0px 0px -50px 0px"
};

const appearOnScroll = new IntersectionObserver(function(entries, observer) {
    entries.forEach(entry => {
        if(entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target); // animate once
        }
    });
}, appearOptions);

faders.forEach(fader => {
    fader.classList.add('fade-in'); // add base class
    appearOnScroll.observe(fader);
});
</script>


</body>
</html>