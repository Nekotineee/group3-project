<!-- Footer -->
<div class="container-fluid">
  <div class="row justify-content-center bg-dark text-white p-3">
    <div class="col-md-12 p-4">
      <h3 class="text-center h-font fw-bold fs-3">InfoLogic HOTEL</h3>
      <p class="text-center">
      InfoLogicHOTEL.com is part of Booking Holdings Inc., the world leader in online travel and related services. Copyright © 2025 InfoLogicHOTEL.com™. All rights reserved.
      <h6 class="text-center text-white">Designed and Developed by InfoLogicDevs</h6>
      </p>
    </div>
  </div>
</div>

<!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

  <script>
  function setActive()
  {
    let navbar = document.getElementById('nav-bar');
    let a_tags = navbar.getElementsByTagName('a');
    
    for(i=0;i<a_tags.length;i++)
      {
        let file = a_tags[i].href.split('/').pop();
        let file_name = file.split('?')[0];

        if(document.location.href.indexOf(file_name) >=0){
          a_tags[i].classList.add('active');
      }
    }
  }
</script>