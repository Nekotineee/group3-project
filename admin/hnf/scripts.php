<!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<script>
function setActive() {
    let links = document.querySelectorAll("#menuList .nav-link");
    let indicator = document.getElementById("indicator");
    let activeSet = false;

    function moveIndicator(target) {
        indicator.style.top = target.offsetTop + "px";
    }

    // 1️⃣ On page load: highlight based on URL
    links.forEach(link => {
        let file = link.href.split('/').pop().split('?')[0];
        if (location.href.includes(file)) {
            links.forEach(l => l.classList.remove("active")); // clear all
            link.classList.add("active");
            moveIndicator(link);
            activeSet = true;
        }
    });

    // 2️⃣ If no URL match found, default to first item
    if (!activeSet && links.length > 0) {
        links[0].classList.add("active");
        moveIndicator(links[0]);
    }

    // 3️⃣ On click: temporarily highlight, but final highlight still depends on URL after reload
    links.forEach(link => {
        link.addEventListener("click", function () {
            links.forEach(l => l.classList.remove("active"));
            this.classList.add("active");
            moveIndicator(this);
        });
    });
}

document.querySelectorAll('.viewMessageBtn').forEach(btn=>{
    btn.addEventListener('click', ()=>{
        document.getElementById('modalMessageContent').innerText = btn.dataset.message;
    });
});


</script>



