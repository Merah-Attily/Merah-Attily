<!-Merah(20240497) - Layan(20240171) - Lana(20240136)->
<?php
    session_start();
    require 'db.php';

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $Email=$_POST['user_email'];
        $Password=$_POST['user_pass'];

        $stmt = $pdo->prepare("SELECT UserId, Email, Name, Password FROM users WHERE Email = :Email");
        $stmt->execute(['Email' => $Email]);
        $users = $stmt->fetch();

        if ($users && password_verify($Password, $users['Password'])) {
            $_SESSION['user_id'] = $users['UserId'];
            $_SESSION['user_email'] = $users['Email'];
            $_SESSION['Name'] = $users['Name'];
            header('Location: dashboard.php');
            exit;
        } else {
        echo "Invalid username or password.";
        }

        $pdo=null;
    }
?> 
<!DOCTYPE html>
<html>
<head>
    <title>Log in</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background: #f6f2ee;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }
    /* HEADER */
    header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 30px;
        background: #e8e0db; 
        position: sticky;
        top: 0px;
    }
    /* LOGO */
    .logo {
        display: flex;
        align-items: center;
        background: #f2b6c1;
        padding: 8px 12px;
        border-radius: 10px;
    }
    .icon {
        width: 35px;
        height: 35px;
        margin-right: 10px;
    }
    .ltext h2 {
        margin: 0;
        font-size: 15px;
    }
    .ltext span {
        font-size: 11px;
        color: #5a1f33;
    }
    /* NAVIGATION */
    .menu {
        list-style: none;
        display: flex;
        gap: 30px;
        margin: 0;
        padding: 0;
    }
    .menu a {
        text-decoration: none;
        color: #A8516E;
        font-size: 14px;
        transition: 0.3s;
    }
    .menu a:hover {
        color: #7a354d;
    }
    .menu a.active {
        color: #5a1f33;
        font-weight: bold;
    }
    .form {
        background: white;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        width: 350px;
        margin: 50px auto;
    }
    form {
        display: flex;
        flex-direction: column;
    }
    label {
        display: block;
        margin-top: 10px;
        margin-bottom: 5px;
        font-weight: bold;
    }
    input {
        width: 100%;
        padding: 8px;
        margin-bottom: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box; 
    }
    button {
        width: 100%;
        padding: 10px;
        background: #5a1f33;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        margin-top: 10px;
        box-sizing: border-box;
    }
    button:hover {
        background: #5a1f33;
    }
    .register_link {
        text-align: center;
        margin-top: 20px;
    }
    .register_link a {
        color: #5a1f33;
        text-decoration: none;
    }
    .register_link a:hover {
        text-decoration: underline;
    }
    @media (max-width: 900px) {
        header {
            flex-direction: column;
            gap: 15px;
            text-align: center;
        }
        .menu {
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
        }
        .form {
            width: 80%;
        }
    }
    @media (max-width: 600px) {
        header {
            padding: 15px;
        }
        .menu {
            flex-direction: column;
            align-items: center;
            gap: 10px;
        }
        .form {
            width: 90%;
            padding: 20px;
            margin: 30px auto;
        }
        h1 {
            font-size: 24px;
            text-align: center;
        }
        input, button {
            font-size: 14px;
        }
    }
    </style>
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
            <li><a href="login.php" class="active">Log in</a></li>
        </ul>
    </nav>
    </header>

    <div class="form">
    <h1>Login Form</h1> 

    <form method="post" action="">
        <label>Email: </label>
        <input type="email" name="user_email" pattern="[^@\s]+@[^@\s]+\.[^@\s]+" required><br>

        <label>Password: </label>
        <input type="password" name="user_pass" pattern="\w{4,}[-#@].+" required><br>

        <button type="submit" value="Submit">Login</button>
    </form>
    <div class="register_link">
            Don't have an account? <a href="register.php">Register here</a>
    </div>
    </div>
</body>
</html>