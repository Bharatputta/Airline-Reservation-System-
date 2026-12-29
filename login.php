<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {

            // Create session
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];
            $_SESSION['user_photo'] = $row['profile_photo']; 

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Invalid Password!";
        }

    } else {
        $error = "Email not found!";
    }
}
?>
<?php include "db.php"; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Login - Aviora</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body class="auth__body">

  <div class="auth__overlay">
    <div class="auth__container">
      
      <img src="images/logo.png" alt="Aviora Logo" class="auth__logo">

      <form action="login.php" method="POST">
        <div class="form__group">
          <input type="email" name="email" required placeholder=" " />
          <label>Email</label>
        </div>

        <div class="form__group">
          <input type="password" name="password" required placeholder=" " />
          <label>Password</label>
        </div>

        <button type="submit" class="btn">Login</button>
      </form>

      <p class="auth__switch">
        Don't have an account? <a href="register.php">Sign Up</a>
      </p>
      <?php if(isset($error)) { ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: 'error',
    title: 'Login Failed',
    text: '<?php echo $error; ?>',
    confirmButtonColor: '#3d5cb8'
});
</script>
<?php } ?>

    </div>
  </div>

</body>

</html>
