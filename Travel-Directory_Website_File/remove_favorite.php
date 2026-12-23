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

$sql = "DELETE FROM favorites 
        WHERE userID = :userID AND placeID = :placeID";

$stmt = $pdo->prepare($sql);
$stmt->execute(['userID' => $userID, 'placeID' => $placeID]);

header("Location: dashboard.php");
exit();
?>