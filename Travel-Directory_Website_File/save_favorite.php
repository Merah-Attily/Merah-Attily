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

$checkSql = "SELECT * FROM favorites 
             WHERE userID = '$userID' AND PlaceID = '$placeID'";

$checkResult = mysqli_query($conn, $checkSql);

if (mysqli_num_rows($checkResult) == 0) {
    $sql = "INSERT INTO favorites (userID, PlaceID)
            VALUES ('$userID', '$placeID')";

    mysqli_query($conn, $sql);
}

header("Location: dashboard.php");
exit();
?>