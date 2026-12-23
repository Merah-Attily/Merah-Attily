<!-Merah(20240497) - Layan(20240171) - Lana(20240136)->
<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION["user_id"];
$placeID = $_POST["placeID"];
$review = $_POST["review"];

if ($review != "") {
    $sql = "INSERT INTO reviews (userID, PlaceID, review)
            VALUES ('$userID', '$placeID', '$review')";

    mysqli_query($conn, $sql);
}

header("Location: dashboard.php");
exit();
?>