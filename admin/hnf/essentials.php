<?php

function adminLogin()
{
    session_start();
    if(!(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin']==true)){
        echo "<script>window.location.href = 'index.php';</script>";
    }
    session_regenerate_id(true);
}

function redirect($url){
    echo "<script>window.location.href='$url';</script>";
}

function alert($type, $msg){
    $bs_class = ($type == "success") ? "alert-success" : "alert-danger";

    echo <<<alert
        <div class="alert $bs_class alert-warning alert-dismissible fade show custom-alert" role="alert">
            <strong class="me-3">$msg</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    alert;
}

// INSERT
function insert($query, $values, $datatypes)
{
    $con = $GLOBALS['con'];

    $stmt = mysqli_prepare($con, $query);
    mysqli_stmt_bind_param($stmt, $datatypes, ...$values);

    if(mysqli_stmt_execute($stmt)){
        return 1;
    }
    return 0;
}

// UPDATE
function update($query, $values, $datatypes)
{
    $con = $GLOBALS['con'];

    if(!$stmt = mysqli_prepare($con, $query)){
        return false;
    }

    mysqli_stmt_bind_param($stmt, $datatypes, ...$values);

    return mysqli_stmt_execute($stmt);
}

// DELETE
function delete($query, $values = [], $datatypes = '')
{
    $con = $GLOBALS['con'];

    $stmt = mysqli_prepare($con, $query);
    if(!$stmt) return false;

    // Only bind params if there are any
    if(!empty($values) && !empty($datatypes)){
        mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
    }

    return mysqli_stmt_execute($stmt);
}

?>
