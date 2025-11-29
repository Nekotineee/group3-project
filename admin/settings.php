<?php
    require('hnf/essentials.php');
    adminLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Settings</title>
    <?php require('hnf/links.php'); ?>
</head>
<body class="bg-light">

    <?php require('hnf/header.php'); ?>


<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">SETTINGS</h3>

            <!-- Settings content goes here -->

            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="card-title">General Set</h5>
                    <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#general-s">
                        edit
                    </button>
                </div>
                <h6 class="card-subtitle mb-1 fw-bold">Site Title</h6>
                <p class="card-text">Content</p>
            </div>
            <!-- Contact -->
            <div class="card border-0 shadow-sm mb-4">
              <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between mb-3">
                  <h5 class="card-title m-0">Contact Us</h5>
                  <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#general-s">
                    edit
                  </button>
                </div>
                <h6 class="card-subtitle mb-1 fw-bold">Site Title</h6>
                <p class="card-text">Content</p>
              </div>
            </div>




        </div>
        </div>
    </div>
</div>

<!-- Sett Modal -->
<div class="modal fade" id="general-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form>
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">General Settings</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="col-md-6">
                <label class="form-label">Site Title</label>
                <input type="text" class="form-control shadow-none">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
            <button type="button" class="btn btn-primary">SUBMIT</button>
          </div>
        </div>

    </form>
  </div>
</div>


    
    <?php require("hnf/scripts.php");?>
</body>
</html>