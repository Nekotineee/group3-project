<?php
require('../hnf/essentials.php');
require('../hnf/db_config.php');

if (isset($_POST['add_feature'])) {
    $frm = filteration($_POST);
    $query = "INSERT INTO `features` (`name`) VALUES (?)";
    $values = [$frm['name']];

    $res = insert($query, $values, 's');
    echo $res ? 1 : 0;
    exit;
}

if (isset($_POST['get_features'])) {
    $res = selectAll("SELECT * FROM `features` ORDER BY `id` DESC");

    $data = "";
    $i = 1;
    while ($row = mysqli_fetch_assoc($res)) {

        $status = ($row['status'] == 1)
            ? "<button class='btn btn-success btn-sm shadow-none toggle_status' data-id='{$row['id']}' data-value='0'>Active</button>"
            : "<button class='btn btn-warning btn-sm shadow-none toggle_status' data-id='{$row['id']}' data-value='1'>Inactive</button>";

        $data .= "
            <tr>
                <td>$i</td>
                <td>{$row['name']}</td>
                <td>{$status}</td>
                <td>
                    <button class='btn btn-danger btn-sm shadow-none delete_feature' data-id='{$row['id']}'>
                        Delete
                    </button>
                </td>
            </tr>
        ";
        $i++;
    }

    echo $data;
    exit;
}

if (isset($_POST['toggle_status'])) {
    $query = "UPDATE `features` SET `status`=? WHERE `id`=?";
    $values = [$_POST['value'], $_POST['id']];
    $res = update($query, $values, 'ii');

    echo $res ? 1 : 0;
    exit;
}

if (isset($_POST['delete_feature'])) {
    $query = "DELETE FROM `features` WHERE `id`=?";
    $values = [$_POST['id']];
    $res = delete($query, $values, 'i');

    echo $res ? 1 : 0;
    exit;
}