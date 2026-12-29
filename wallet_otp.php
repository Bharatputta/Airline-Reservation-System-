<?php
session_start();

// Generate OTP
if(!isset($_SESSION['otp'])){
    $_SESSION['otp'] = rand(100000, 999999);
}

// VERIFY OTP
if(isset($_POST['verify_otp'])){

    if($_POST['otp'] == $_SESSION['otp']){

        // DB CONNECTION
        $conn = mysqli_connect("127.0.0.1", "root", "", "airline_reservation", 3307);

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        // SESSION DATA
        $user_id = 1;
        $booking_id = $_SESSION['booking_id'];
        $flight_id = $_SESSION['flight_id'];
        $from_city = $_SESSION['from_city'];
        $to_city = $_SESSION['to_city'];
        $passenger_name = $_SESSION['passenger_name'];
        $total_amount = ($_SESSION['total_amount'] ?? 0) + 200;

        $booking_date = date("Y-m-d H:i:s");
        $status = "success";

        // INSERT BOOKING
        $stmt = $conn->prepare("INSERT INTO bookings 
        (user_id, flight_id, booking_date, status, booking_id, passenger_name, from_city, to_city, total_amount) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param("iissssssi", 
            $user_id,
            $flight_id,
            $booking_date,
            $status,
            $booking_id,
            $passenger_name,
            $from_city,
            $to_city,
            $total_amount
        );

        if(!$stmt->execute()){
            die("Booking Error: " . $stmt->error);
        }

        // INSERT PAYMENT
        $payment_stmt = $conn->prepare("INSERT INTO payments 
        (booking_id, amount, payment_method, payment_status, payment_date)
        VALUES (?, ?, ?, ?, ?)");

        $payment_method = "wallet";
        $payment_status = "paid";
        $payment_date = date("Y-m-d H:i:s");

        $payment_stmt->bind_param("sisss",
            $booking_id,
            $total_amount,
            $payment_method,
            $payment_status,
            $payment_date
        );

        if(!$payment_stmt->execute()){
            die("Payment Error: " . $payment_stmt->error);
        }

        unset($_SESSION['otp']);

        header("Location: success.php");
        exit();

    } else {
        $error = "Invalid OTP!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Wallet OTP</title>
<style>
body { font-family: Arial; text-align: center; padding-top: 50px; }
.otp-box { width: 40px; height: 40px; text-align: center; font-size: 18px; }
button { padding: 10px 20px; }
</style>
</head>

<body>

<h2>Enter OTP</h2>

<p style="color:green;">
Demo OTP: <?php echo $_SESSION['otp']; ?>
</p>

<form method="POST" onsubmit="showLoader()">

<div style="display:flex; justify-content:center; gap:10px;">
    <input type="text" maxlength="1" class="otp-box">
    <input type="text" maxlength="1" class="otp-box">
    <input type="text" maxlength="1" class="otp-box">
    <input type="text" maxlength="1" class="otp-box">
    <input type="text" maxlength="1" class="otp-box">
    <input type="text" maxlength="1" class="otp-box">
</div>

<input type="hidden" name="otp" id="finalOtp">

<br>

<button type="submit" name="verify_otp">Verify & Pay</button>

</form>

<br>

<button id="resendBtn" disabled>Resend OTP (30s)</button>

<?php if(!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<!-- LOADER -->
<div id="loader" style="display:none;">
    <p>Processing Payment...</p>
</div>

<script>
const inputs = document.querySelectorAll(".otp-box");

// AUTO MOVE
inputs.forEach((input, index) => {
    input.addEventListener("input", () => {
        if (input.value.length === 1 && index < inputs.length - 1) {
            inputs[index + 1].focus();
        }
        updateOTP();
    });

    input.addEventListener("keydown", (e) => {
        if (e.key === "Backspace" && input.value === "" && index > 0) {
            inputs[index - 1].focus();
        }
    });
});

// COMBINE OTP
function updateOTP() {
    let otp = "";
    inputs.forEach(input => otp += input.value);
    document.getElementById("finalOtp").value = otp;
}

// TIMER
let timeLeft = 30;
const btn = document.getElementById("resendBtn");

const timer = setInterval(() => {
    timeLeft--;
    btn.innerText = "Resend OTP (" + timeLeft + "s)";
    
    if (timeLeft <= 0) {
        clearInterval(timer);
        btn.disabled = false;
        btn.innerText = "Resend OTP";
    }
}, 1000);

// LOADER
function showLoader(){
    document.getElementById("loader").style.display = "block";
}
</script>

</body>
</html>