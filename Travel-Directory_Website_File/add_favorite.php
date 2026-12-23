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
             WHERE userID = :userID AND placeID = :placeID";

$checkStmt = $pdo->prepare($checkSql);
$checkStmt->execute(['userID' => $userID, 'placeID' => $placeID]);
$checkResult = $checkStmt;

if ($checkResult->rowCount() == 0) {
    $sql = "INSERT INTO favorites (userID, placeID)
            VALUES (:userID, :placeID)";

    $insertStmt = $pdo->prepare($sql);
    $insertStmt->execute(['userID' => $userID, 'placeID' => $placeID]);
}

header("Location: dashboard.php");
exit();
?>