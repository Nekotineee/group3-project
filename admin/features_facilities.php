<?php
require('hnf/essentials.php');
require('hnf/db_config.php');
adminLogin();

// Handle POST actions safely
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $frm_data = filteration($_POST);

    // MARK AS READ
    if (isset($frm_data['seen'])) {
        if ($frm_data['seen'] === 'all') {
            $query = "UPDATE `user_queries` SET `seen`=?";
            $values = [1];
            update($query, $values, 'i');
        } else {
            $query = "UPDATE `user_queries` SET `seen`=? WHERE `sr_no`=?";
            $values = [1, $frm_data['seen']];
            update($query, $values, 'ii');
        }
    }

    // DELETE
    if (isset($frm_data['del'])) {
        if ($frm_data['del'] === 'all') {
            $query = "DELETE FROM `user_queries`";
            delete($query); // no parameters needed
        } else {
            $query = "DELETE FROM `user_queries` WHERE `sr_no`=?";
            $values = [$frm_data['del']];
            delete($query, $values, 'i');
        }
    }

    // Redirect after POST to prevent resubmission
    header("Location: queries.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Facilities</title>
    <?php require('hnf/links.php'); ?>

    <style>
/* Overall body background */
body {
    background-color: #f3ece2; /* warm beige */
    font-family: 'Domine', serif;
}

/* Table container */
.table-responsive-md {
    padding: 10px;
    background: #efe5da; /* soft light wood tone */
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

/* Table styles */
.table {
    border-collapse: separate;
    border-spacing: 0 12px; /* space between rows */
    background-color: transparent;
}

.table thead th {
    background-color: #6b4f4f; /* dark coffee brown */
    color: #f3e6e1;
    border: none;
    font-size: 0.95rem;
    letter-spacing: 0.5px;
}

.table tbody tr {
    background-color: #fff8f0; /* cream card */
    border-radius: 12px;
    transition: transform 0.2s, background-color 0.3s;
    box-shadow: 0 3px 8px rgba(0,0,0,0.08);
}

.table tbody tr.unread {
    background-color: #f0e1d8; /* slightly darker for unread */
}

.table tbody tr:hover {
    transform: translateY(-3px);
    background-color: #e6d4c9;
}

.table td, .table th {
    vertical-align: middle;
    border: none;
    padding: 12px 15px;
}

/* Buttons */
.btn-primary {
    background-color: #a9745b;
    border-color: #a9745b;
    transition: all 0.2s;
}
.btn-primary:hover {
    background-color: #8b5e45;
    border-color: #8b5e45;
}

.btn-danger {
    background-color: #d65a4a;
    border-color: #d65a4a;
}
.btn-danger:hover {
    background-color: #b74a3d;
    border-color: #b74a3d;
}

.btn-info {
    background-color: #c48f6a;
    border-color: #c48f6a;
    color: #fff;
}
.btn-info:hover {
    background-color: #a97550;
    border-color: #a97550;
    color: #fff;
}

/* Modal */
.modal-content {
    background-color: #fff8f0;
    border-radius: 12px;
    border: 1px solid #c48f6a;
}
.modal-header {
    background-color: #a9745b;
    color: #fff;
    border-bottom: 1px solid #c48f6a;
}
.modal-footer {
    border-top: 1px solid #c48f6a;
}

/* Alerts */
.custom-alert {
    background-color: #f3e6e1;
    border-color: #a9745b;
    color: #6b4f4f;
}

/* Scrollbar styling */
.table-responsive-md::-webkit-scrollbar {
    width: 8px;
}
.table-responsive-md::-webkit-scrollbar-thumb {
    background-color: #c48f6a;
    border-radius: 4px;
}
.table-responsive-md::-webkit-scrollbar-track {
    background-color: #efe5da;
}
    </style>

</head>



<body class="bg-light">

<?php require('hnf/header.php'); ?>

<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">Feature & Facilities</h3>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">

                <div class="d-flex align-items-center justify-content-between mb-3">
                  <h5 class="card-title">Features</h5>

                  <!-- ADD BUTTON ON TOP -->
                  <button type="button" class="btn btn-dark shadow-none btn-sm" 
                          data-bs-toggle="modal" data-bs-target="#feature-s">
                      <i class="bi bi-plus-square"></i> Add
                  </button>
              </div>

              <!-- Table starts AFTER the add button -->
              <div class="table-responsive-md" style="height: 450px; overflow-y: scroll;">
                  <table class="table table-hover border">
                      <thead class="sticky-top">
                          <tr class="bg-dark text-light">
                              <th>#</th>
                              <th>Name</th>
                              <th>Email</th>
                              <th>Subject</th>
                              <th>Message</th>
                              <th>Date</th>
                              <th>Action</th>
                          </tr>
                      </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM `user_queries` ORDER BY `sr_no` DESC";
                                $data = mysqli_query($con, $query);
                                $i = 1;

                                while ($row = mysqli_fetch_assoc($data)) {
                                    $actionBtns = "";

                                    // Mark as Read button
                                    if ($row['seen'] != 1) {
                                        $actionBtns .= <<<btn
                                        <form method="post" class="d-inline mb-1">
                                            <input type="hidden" name="seen" value="{$row['sr_no']}">
                                            <button type="submit" class="btn btn-sm btn-primary rounded-pill">Mark as read</button>
                                        </form>
                                        btn;
                                    }

                                    // View message modal button
                                    $messageEscaped = htmlspecialchars($row['message'], ENT_QUOTES);
                                    $actionBtns .= <<<btn
                                    <button class="btn btn-sm btn-info rounded-pill mb-1 viewMessageBtn" 
                                        data-message="{$messageEscaped}" 
                                        data-bs-toggle="modal" data-bs-target="#viewMessageModal">View</button>
                                    btn;

                                    // Delete button
                                    $actionBtns .= <<<btn
                                    <form method="post" class="d-inline" onsubmit="return confirm('Delete this message?');">
                                        <input type="hidden" name="del" value="{$row['sr_no']}">
                                        <button type="submit" class="btn btn-sm btn-danger rounded-pill">Delete</button>
                                    </form>
                                    btn;

                                    echo <<<row
                                    <tr>
                                        <td>{$i}</td>
                                        <td>{$row['name']}</td>
                                        <td>{$row['email']}</td>
                                        <td>{$row['subject']}</td>
                                        <td>{$row['message']}</td>
                                        <td>{$row['date']}</td>
                                        <td>{$actionBtns}</td>
                                    </tr>
                                    row;
                                    $i++;
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Feature Modal -->
<div class="modal fade" id="feature-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form id="feature_s_form">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Add Feature</h5>
          </div>
          <div class="modal-body">
            <div class="mb-3">
                <label class="form-label fw-bold">Name</label>
                <input type="text" name="feature_name" class="form-control shadow-none">
            </div>
          </div>
          <div class="modal-footer">
            <button type="reset" class="btn btn-secondary shadow-none" data-bs-dismiss="modal">CANCEL</button>
            <button type="button" class="btn btn-primary">SUBMIT</button>
          </div>
        </div>

    </form>
  </div>
</div>



<!-- Modal -->
<div class="modal fade" id="viewMessageModal" tabindex="-1" aria-labelledby="viewMessageLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Message</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalMessageContent">
                <!-- Message content will be injected here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>



<?php require("hnf/scripts.php"); ?>

<script>
    // Show message in modal
    document.querySelectorAll('.viewMessageBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            const message = this.getAttribute('data-message');
            document.getElementById('modalMessageContent').textContent = message;
        });
    });

    let feature_s_form = document.getElementById('feature_s_form');


</script>

</body>
</html>
