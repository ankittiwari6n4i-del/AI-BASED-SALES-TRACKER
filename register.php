<?php
include 'includes/db.php';

$message = "";

if(isset($_POST['register'])){

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $mobile = trim($_POST['mobile']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Check if passwords match
    if($password != $confirm_password){
        $message = "Passwords do not match!";
    } else {

        // Check if email already exists
        $checkEmail = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

        if(mysqli_num_rows($checkEmail) > 0){
            $message = "Email already registered!";
        } else {

            // Encrypt Password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // Insert User
            $sql = "INSERT INTO users(full_name,email,mobile,password)
                    VALUES('$full_name','$email','$mobile','$hashedPassword')";

            if(mysqli_query($conn,$sql)){
                echo "<script>
                        alert('Registration Successful!');
                        window.location='login.php';
                      </script>";
                exit();
            } else {
                $message = "Registration Failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Sales Tracker</title>
    <link rel="stylesheet" href="css/auth.css">
</head>

<body>

<div class="auth-container">

    <h2>Create Account</h2>

    <?php
    if($message != ""){
        echo "<p class='error'>$message</p>";
    }
    ?>

    <form method="POST" onsubmit="return validateRegisterForm()">

        <input type="text"
               name="full_name"
               id="full_name"
               placeholder="Full Name"
               required>

        <input type="email"
               name="email"
               id="email"
               placeholder="Email Address"
               required>

        <input type="text"
               name="mobile"
               id="mobile"
               placeholder="Mobile Number"
               required>

        <input type="password"
               name="password"
               id="password"
               placeholder="Password"
               required>

        <input type="password"
               name="confirm_password"
               id="confirm_password"
               placeholder="Confirm Password"
               required>

        <button type="submit" name="register">
            Register
        </button>

    </form>

    <p>
        Already have an account?
        <a href="login.php">Login</a>
    </p>

</div>

<script src="js/validation.js"></script>

</body>
</html>