<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login Panel</title>
<?php require('hnf/links.php'); ?>
<?php
    require('hnf/essentials.php');
    require('hnf/db_config.php');

    session_start();
        if((isset($_SESSION['adminLogin']) && $_SESSION['adminLogin']==true)){
            redirect('dashboard.php');
        }
?>
<style>
     .login-form {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    width: 400px;
    background-color: #fff8f0; /* light coffee cream */
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    padding: 30px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.login-form:hover {
    transform: translate(-50%, -50%) scale(1.02);
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
}

/* Header */
.login-form h4 {
    background-color: #a9745b; /* dark coffee brown */
    color: #fff;
    padding: 15px 0;
    border-radius: 10px 10px 0 0;
    margin-bottom: 20px;
    font-size: 1.3rem;
    letter-spacing: 1px;
}

/* Inputs */
.login-form input {
    border: 1px solid #c48f6a;
    border-radius: 8px;
    padding: 10px;
    transition: border-color 0.3s;
}

.login-form input:focus {
    border-color: #a9745b;
    box-shadow: 0 0 5px rgba(167, 116, 91, 0.5);
}

/* Button */
.login-form button {
    width: 100%;
    background-color: #a9745b;
    border: none;
    color: #fff;
    padding: 12px;
    border-radius: 8px;
    font-weight: bold;
    transition: background-color 0.3s, transform 0.2s;
}

.login-form button:hover {
    background-color: #8b5e45;
    transform: scale(1.05);
}

/* Alert Styling */
.custom-alert {
    position: fixed;
    top: 25px;
    right: 25px;
    z-index: 1100;
    font-weight: bold;
}

/* Responsive */
@media screen and (max-width: 500px) {
    .login-form {
        width: 90%;
        padding: 20px;
    }
    .login-form h4 {
        font-size: 1.1rem;
        padding: 10px 0;
    }
}
</style>
</head>
<body class="bg-light">
    
    <div class="login-form text-center bg-white shadow rounded p-4">
        <form method="POST">
            <h4 class="bg-dark text-white py-3">ADMIN LOGIN PANEL</h4>
            <div>
                <div class="mb-3">
                    <input name="admin.name" required type="text" class="form-control shadow-none text-center" placeholder="Username">
                </div>
                <div class="mb-4">
                    <input name="admin.pass" required type="password" class="form-control shadow-none text-center" placeholder="Password">
                </div>
                <button name="login" type="submit" class="btn btn-dark shadow-none custom-bg">LOGIN</button>
            </div>
        </form>
    </div>



    <?php 
    
        if(isset($_POST['login']))
        {
           $frm_data = filteration($_POST);
            
           $query = "SELECT * FROM `admin_cred` WHERE `admin_name`=? AND `admin_pass`=?";
           $values = [$frm_data['admin_name'], $frm_data['admin_pass']];

           $res = select($query, $values, "ss");
           if($res->num_rows==1){
               $row = mysqli_fetch_assoc($res);
               $_SESSION["adminLogin"] = true;
               $_SESSION["adminId"] = $row['sr_no'];
               redirect('dashboard.php');
           }
           else{
               alert("error", "Login Failed - Invalid Credentials!");
           }
        }
    
    ?>


</body>
</html>