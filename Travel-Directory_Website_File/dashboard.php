<!-Merah(20240497) - Layan(20240171) - Lana(20240136)->
<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION["user_id"];

if(isset($_POST['updateReview'])){
    $reviewID = $_POST['reviewID'];
    $updatedReview = trim($_POST['updatedReview']);
    
    if(!empty($updatedReview)){
        $stmt = $pdo->prepare("UPDATE reviews 
                               SET review = :review 
                               WHERE ReviewID = :id 
                               AND UserID = :userID");
        $stmt->execute([
            ':review' => $updatedReview,
            ':id' => $reviewID,
            ':userID' => $userID
        ]);
    }
    header("Location: dashboard.php");
    exit();
}

if(isset($_POST['delete_review'])){
    $reviewID = $_POST['reviewID'];
    
    $sql = "DELETE FROM reviews WHERE ReviewID = :id AND UserID = :userID";
    $stmt = $pdo->prepare($sql);
    
    try{
        $stmt->execute([
            ':id' => $reviewID,
            ':userID' => $userID
        ]);
        header("Location: dashboard.php");
        exit();
    } catch(PDOException $e){
        echo "Error: " . $e->getMessage();
    }
}

$placesSql = "SELECT * FROM places";
$places = $pdo->query($placesSql);

$favoritesSql = "SELECT places.*
                 FROM favorites
                 JOIN places ON favorites.placeID = places.placeID
                 WHERE favorites.UserID = :userID";

$stmt = $pdo->prepare($favoritesSql);
$stmt->execute(['userID' => $userID]);
$favoritesArray = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>

<html>
<head>
    <title>Tokyo Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="dashboard.css">
    
</head>

<body>
<header>
    <div class="logo">
        <img src="JapanLogo.png" alt="Tokyo logo" class="icon">
        <div class="ltext">
            <h2>東京 Tokyo</h2>
            <span>CITY GUIDE</span>
        </div>
    </div>
    
    <nav>
        <ul class="menu">
            <li><a href="Index.html">Home</a></li>
            <li><a href="Places.html">Places</a></li>
            <li><a href="placedetails.html">Places-Details</a></li>
            <li><a href="Discover.html">Discover</a></li>
            <li><a href="contact.html">Contact</a></li>
            <li><a href="dashboard.php" class="active">Dashboard</a></li>
            <li><a href="logout.php">Log out</a></li>
        </ul>
    </nav>
</header>

<h1>Welcome, <?php echo $_SESSION["Name"]; ?> 🌸</h1>
<p class="intro">Explore Tokyo places, save your favorites, and share your reviews.</p>
<div class="favorites-btn-container">
    <button class="favorites-btn" onclick="scrollToFavorites()">
        My Favorites List
    </button>
</div>

<h2>Available Places</h2>

<div class="cards">

<?php while ($place = $places->fetch(PDO::FETCH_ASSOC)) { ?>

    <div class="card">
        <img src="<?php echo $place["image"]; ?>" alt="<?php echo $place["placeName"]; ?>">

        <h3><?php echo $place["placeName"]; ?></h3>

        <p><?php echo $place["description"]; ?></p>

        <form method="POST" action="add_favorite.php">
            <input type="hidden" name="placeID" value="<?php echo $place["placeID"]; ?>">
            <button type="submit">Add to Favorites</button>
        </form>

        <h4>Add Review</h4>

        <form method="POST" action="add_review.php">
            <input type="hidden" name="placeID" value="<?php echo $place["placeID"]; ?>">
            <textarea name="review" placeholder="Write your review..." required></textarea>
            <button type="submit">Submit Review</button>
        </form>

        <h4>Reviews</h4>

        <?php
        $placeID = $place["placeID"];

        $reviewsSql = "SELECT reviews.review, users.Name as username, reviews.ReviewID
                       FROM reviews
                       JOIN users ON reviews.UserID = users.UserID
                       WHERE reviews.PlaceID = :placeID
                       ORDER BY reviews.review DESC";

        $reviewStmt = $pdo->prepare($reviewsSql);
        $reviewStmt->execute(['placeID' => $placeID]);
        $reviews = $reviewStmt;
        ?>

        <?php if ($reviews->rowCount() > 0) { ?>

            <?php while ($review = $reviews->fetch(PDO::FETCH_ASSOC)) { ?>
                <div class="review">
                    <strong><?php echo $review["username"]; ?></strong>
                    <p><?php echo $review["review"]; ?></p>

                    <?php if ($review["username"] == $_SESSION['Name']) { ?>
                    <form method="POST">
                        <input type="hidden" name="reviewID" value="<?php echo $review['ReviewID']; ?>">
                        <textarea name="updatedReview" rows="2" cols="40"><?php echo htmlspecialchars($review["review"]); ?></textarea><br>
                        <button type="submit" name="updateReview">Update Review</button>
                    </form>
                    <form method="POST">
                        <input type="hidden" name="reviewID" value="<?php echo $review['ReviewID']; ?>">
                        <button type="submit" name="delete_review">Delete</button>
                    </form>
                
                    <?php } ?>

                </div>
            <?php } ?>

        <?php } else { ?>

            <p class="no-review">No reviews yet.</p>

        <?php } ?>

    </div>

<?php } ?>

</div>

<div id="favorites-section">
    <div id="favorites-root"></div>
</div>

<script>
    function scrollToFavorites() {
        document.getElementById("favorites-section").scrollIntoView({ behavior: "smooth" });
    }
     const favoritesData = <?php echo json_encode($favoritesArray ?? []); ?>;
</script>

<script src="https://unpkg.com/react@18/umd/react.development.js"></script>
<script src="https://unpkg.com/react-dom@18/umd/react-dom.development.js"></script>
<script src="https://unpkg.com/@babel/standalone/babel.min.js"></script>

<script type="text/babel">

    function FavoriteCard(props) {
        return (
            <div className="fav-card">
                <img src={props.image} alt={props.name} />
                <h3>{props.name}</h3>
                <a href={"placedetails.html?id=" + props.placeID}>View Details</a>
                <form method="POST" action="remove_favorite.php">
                    <input type="hidden" name="placeID" value={props.placeID} />
                    <button type="submit">Remove</button>
                </form>
            </div>
        );
    }

    function FavoritesTitle(props) {
        return <h2>My Favorite Places ({props.count})</h2>;
    }

    function FavoritesList(props) {
        const favorites = props.initialData;
        return (
            <div className="fav-grid">
                {favorites.length === 0 ? (
                    <p className="empty-msg">No favorites yet</p>
                ) : (
                    favorites.map(place => (
                        <FavoriteCard
                            key={place.placeID}
                            placeID={place.placeID}
                            name={place.placeName}
                            image={place.image}
                        />
                    ))
                )}
            </div>
        );
    }

const root = ReactDOM.createRoot(document.getElementById("favorites-root"));
root.render(
    <>
        <FavoritesTitle count={favoritesData.length} />
        <FavoritesList initialData={favoritesData} />
    </>
);

</script>

</body>
</html>