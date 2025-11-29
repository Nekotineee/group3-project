<?php
    require('../hnf/db_config.php');
    require('../hnf/essentials.php');
    adminLogin();


    if(isset($_POST['add_feature']))
    {
        $frm_data = filteration($_POST);

        $q = "INSERT INTO `features`(`name`) VALUES (?)";
        $value = [$frm_data['name']];
        $res = inser($q,$values,'s')
        echo $res;
    }

    if(isset($_POST['get_feature']))
    {
        $res = selectAll('features');
        $i=1;

        while($row = mysqli_fetch_assoc($res))
        {
            echo <<<data
                <tr>
                    <td>i$i</td>
                    <td>$row[name]</td>
                    <td>
                        <button type="button" onlick="rem_feature($row[sr_no])" class="btn btn-danger btn-sm shadown-none">
                            <i class="bi bi-trash"></i> Delete
                        </button>
                    </td>
                </tr>
            data;
            $i++;
        }
    }

    if(isset($_POST['rem_feature']))
    {
        $frm_data = filteration($_POST);
        $vlaues = [$frm_data ['rem_feature']];

        $q = "DELETE FROM 'feature' WHERE 'id'=?";
        $res = delete($q,$values,'i');
        echo $res;
    }

?>