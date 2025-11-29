<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>InfoLogic - Contact Us</title>
<?php require("hnf/links.php"); ?>

<style>
/* Gradient background for the contact section */
.contact-section {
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

/* Contact cards */
.bg-white.rounded.shadow {
    background-color: #fff;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    padding: 30px;
    transition: transform 0.3s ease;
}

.bg-white.rounded.shadow:hover {
    transform: scale(1.02);
}

/* Form inputs */
form input,
form textarea {
    border: 1px solid #c48f6a;
    border-radius: 8px;
    padding: 10px;
    width: 100%;
    margin-bottom: 15px;
    transition: border-color 0.3s;
}

form input:focus,
form textarea:focus {
    border-color: #a9745b;
    box-shadow: 0 0 5px rgba(167,116,91,0.5);
}

/* Buttons */
.btn-dark.shadow-non {
    background-color: #a9745b;
    border: none;
    color: #fff;
    padding: 12px 20px;
    border-radius: 8px;
    font-weight: bold;
    transition: background-color 0.3s, transform 0.2s;
}

.btn-dark.shadow-non:hover {
    background-color: #8b5e45;
    transform: scale(1.05);
}

/* Map styling */
iframe {
    border-radius: 15px;
    width: 100%;
    height: 320px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* Social icons */
.bi {
    font-size: 1.3rem;
    margin-right: 10px;
    transition: transform 0.2s;
}
.bi:hover {
    transform: scale(1.2);
}

/* Responsive */
@media (max-width: 768px) {
    .bg-white.rounded.shadow {
        padding: 20px;
    }
    iframe {
        height: 250px;
    }
}
</style>
</head>

<body>
<?php require("hnf/header.php"); ?>

<div class="contact-section">
    <div class="my-5 px-4">
        <h2 class="fw-bold h-font text-center">CONTACT US</h2>
        <div class="h-line bg-dark"></div>
        <p class="text-center mt-3">
          Tell us more and we'll find the best solution for you
        </p>
    </div>

    <div class="container">
        <div class="row">
            <!-- Map & Info -->
            <div class="col-lg-6 col-md-6 mb-5 px-4 fade-in pop">
                <div class="bg-white rounded shadow p-4">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31043.23273712706!2d123.35154387431639!3d13.449170000000002!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33a1977769b9b403%3A0x4f1fdfeb6e0d3aaf!2sBaao%20Community%20College!5e0!3m2!1sen!2sph!4v1764337123554!5m2!1sen!2sph" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    <h5 class="mt-3">Address</h5>   
                    <a href="https://maps.app.goo.gl/mSAbyKBA3sSCx8HXA" target="_blank" class="d-inline-block text-decoration-none text-dark mb-2">
                        <i class="bi bi-geo-alt-fill"></i> C9WR+QCG, Baao, Camarines Sur
                    </a>
                    <h5 class="mt-4">Follow us and tell us what you think</h5>
                    <i class="bi bi-facebook me-2"></i>
                    <i class="bi bi-tiktok me-2"></i>
                    <i class="bi bi-instagram me-2"></i>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="col-lg-6 col-md-6 px-4 fade-in pop">
                <div class="bg-white rounded shadow p-4">
                    <form method="POST">
                        <h5>Send a message</h5>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Name</label>
                            <input name="name" required type="text" class="form-control shadow-none">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Email</label>
                            <input name="email" required type="email" class="form-control shadow-none">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Subject</label>
                            <input name="subject" required type="text" class="form-control shadow-none">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-medium">Message</label>
                            <textarea name="message" required class="form-control shadow-none" rows="5" style="resize: none;"></textarea>
                        </div>
                        <button type="submit" name="send" class="btn btn-dark shadow-non">SEND</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_POST['send']))
{
    $frm_data = filteration($_POST);

    $q = "INSERT INTO `user_queries`(`name`, `email`, `subject`, `message`) VALUES (?,?,?,?)";
    $values = [$frm_data['name'],$frm_data['email'],$frm_data['subject'],$frm_data['message']];

    $res = insert($q,$values,'ssss');
    if($res==1){
        alert('success', 'Mail sent!');
    }
    else{
        alert('error', 'Server Down! Try again later.');
    }
}
?>

<?php require("hnf/footer.php"); ?>

<!-- Scroll animation -->
<script>
const faders = document.querySelectorAll('.pop');
const appearOptions = { threshold: 0.2, rootMargin: "0px 0px -50px 0px" };
const appearOnScroll = new IntersectionObserver(function(entries, observer) {
    entries.forEach(entry => {
        if(entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    });
}, appearOptions);
faders.forEach(fader => {
    fader.classList.add('fade-in');
    appearOnScroll.observe(fader);
});
</script>

</body>
</html>
