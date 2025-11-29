<?php

 require('hnf/essentials.php');

 session_start();
 session_destroy();
 redirect('index.php');


?>