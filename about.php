<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>InfoLogic - About</title>
<?php require("hnf/links.php"); ?>

<style>
/* Gradient background for About section */
.about-section {
    background: linear-gradient(to right, #fff8f0, #f5e6dc);
    padding: 60px 0;
}

/* Section Title */
h2.h-font {
    font-weight: bold;
    text-align: center;
}
.h-line {
    width: 60px;
    height: 3px;
    background-color: #a9745b;
    margin: 10px auto 20px auto;
    border-radius: 5px;
}

/* About content cards */
.about-card {
    background-color: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    padding: 30px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.about-card:hover {
    transform: scale(1.02);
    box-shadow: 0 15px 35px rgba(0,0,0,0.15);
}

/* Headings */
h3 {
    font-weight: 600;
    margin-bottom: 15px;
}

/* Paragraph */
p {
    font-size: 1rem;
    line-height: 1.6;
}

/* Image styling */
.about-img {
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* Fade-in animation */
.fade-in {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.8s ease-out, transform 0.8s ease-out;
}

.fade-in.visible {
    opacity: 1;
    transform: translateY(0);
}

/* Responsive */
@media (max-width: 768px) {
    .about-section {
        padding: 40px 15px;
    }
    .about-card {
        padding: 20px;
    }
}
</style>
</head>

<body>
<?php require("hnf/header.php"); ?>

<div class="about-section">
    <div class="my-5 px-4 fade-in">
        <h2 class="fw-bold h-font text-center">ABOUT US</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-3">
          Lorem ipsum, dolor sit amet consectetur adipisicing elit. Quos dolor velit delectus, ad deserunt obcaecati? <br> Recusandae porro sit modi, facilis placeat aspernatur unde alias quae nulla. Exercitationem, beatae. Possimus, dicta?
        </p>
    </div>

    <div class="container">
        <div class="row justify-content-between align-items-center">
            <div class="col-lg-6 col-md-6 mb-4 order-md-1 order-2 fade-in about-card">
                <h3 class="mb-3">InfoLogic HOTEL.</h3>
                <p>
                    Lorem ipsum dolor sit amet consectetur adipisicing elit. Quia amet ratione culpa ipsum? Unde quae repudiandae commodi harum laborum voluptates voluptate sunt dignissimos vel et! Consectetur delectus repudiandae provident optio?
                </p>
            </div>
            <div class="col-lg-5 col-md-5 mb-4 order-md-2 order-1 fade-in">
                <img src="images/aboutus.png" class="w-100 about-img">
            </div>
        </div>
    </div>
</div>

<?php require("hnf/footer.php"); ?>

<!-- Scroll animation -->
<script>
const faders = document.querySelectorAll('.fade-in');
const appearOptions = { threshold: 0.2, rootMargin: "0px 0px -50px 0px" };
const appearOnScroll = new IntersectionObserver(function(entries, observer) {
    entries.forEach(entry => {
        if(entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    });
}, appearOptions);
faders.forEach(fader => appearOnScroll.observe(fader));
</script>

</body>
</html>
