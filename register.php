<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Check if email exists
    $checkQuery = "SELECT id FROM users WHERE email='$email'";
    $checkResult = mysqli_query($conn, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        $error = "Email already registered!";
    } else {

        $sql = "INSERT INTO users (name, email, password) 
                VALUES ('$name', '$email', '$hashed_password')";

        if (mysqli_query($conn, $sql)) {

            // 🔥 AUTO LOGIN AFTER REGISTER
            $_SESSION['user_name'] = $name;
            $_SESSION['user_email'] = $email;

            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Registration Successful!',
                    text: 'Welcome to Aviora ✈',
                    confirmButtonColor: '#3d5cb8'
                }).then(() => {
                    window.location = 'index.php';
                });
            </script>";

            exit();
        } else {
            $error = "Registration failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register - Aviora</title>
    <link rel="stylesheet" href="styles.css">
    <?php if(isset($error)) { ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Oops...',
    text: '<?php echo $error; ?>',
    confirmButtonColor: '#3d5cb8'
});
</script>
<?php } ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="auth__body">

<div class="auth__overlay">
    <div class="auth__container">

        <!-- Logo -->
        <img src="images/logo.png" alt="Aviora Logo" class="auth__logo">

        <h2>Create Account</h2>

        <?php if(isset($error)) { ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php } ?>

        <form method="POST">

            <div class="form__group">
                <input type="text" name="name" required placeholder=" " />
                <label>Full Name</label>
            </div>

            <div class="form__group">
                <input type="email" name="email" required placeholder=" " />
                <label>Email</label>
            </div>

            <div class="form__group">
                <input type="password" name="password" required placeholder=" " />
                <label>Password</label>
            </div>

            <button type="submit" class="btn">Sign Up</button>

        </form>

        <p class="auth__switch">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>
</div>

</body>
</html>
