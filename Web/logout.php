<!-Merah(20240497) - Layan(20240171) - Lana(20240136)->
<?php

    session_start();
    if(isset($_SESSION['user_id'])){
        session_unset();
        session_destroy();
    }

    header("Location: login.php");
    exit();

?>