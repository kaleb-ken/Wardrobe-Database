<?php
require __DIR__ ."/../src/db.php";
require __DIR__ ."/../src/auth.php";

start_session();
$error = null;

if($_SERVER['REQUEST_METHOD'] === "POST"){
    csrf_check();

    if(login_attempt($pdo, $_POST["username"], $_POST["password"])){
        header("Location: /index.php");
        exit;
    }
    $error = "Invalid Credentials";
}
?>

<?php include  __DIR__ . '/inc/header.inc'?>
    <body>
        <style>

            .login_error {
                padding: 12px;  
                margin-bottom: 32px;
                text-align: center;
                font-weight: 400;
                background-color: #ffb34f;
                border: 1px solid #ff8c00;
                border-radius: 8px;
            }

        </style>
        <h1>Welcome Back</h1>
        <p class="login_subtitle">Sign in to your GreenGrid account</p>

        <?php
            if ($error != null) {

                echo '<section class="login_error">';
                echo '<h3>Login Failed</h3>';
                echo '<p>' . $error . '</p>';
                echo '</section>';

            }
        ?>

        <form method="POST" novalidate="novalidate">
            <!-- Username -->
            <div class="input_container">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username">
            </div>

            <!-- Password -->
            <div class="input_container">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password">
            </div>

            <!-- Submit -->
            <button class="login_btn" type="submit" value="Submit">Login</button>
        </form>

    </body>
</html>