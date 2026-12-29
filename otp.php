<?php
session_start();

// Save data
if(isset($_POST['booking_id'])){
    $_SESSION['booking_id'] = $_POST['booking_id'];
    $_SESSION['amount'] = $_POST['amount'];
}

// Dummy bank + mobile
$bank_name = "State Bank of India"; // you can change dynamically
$mobile = "9876543210";
$masked_mobile = "XXXXXX" . substr($mobile, -4);

// OTP VERIFY
if(isset($_POST['verify_otp'])){

    $entered_otp = $_POST['otp'];

    // Fake OTP check
    if(trim($entered_otp) !== "123456"){
        $error = "Invalid OTP!";
    } else {

        $conn = mysqli_connect("127.0.0.1", "root", "", "airline_reservation", 3307);

        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        if(!isset($_SESSION['booking_id'])){
    die("Session expired!");
}

        $booking_id = $_SESSION['booking_id']; 
        $amount = $_SESSION['amount'];
        $flight_id = $_SESSION['flight_id'];
        $from_city = $_SESSION['from_city'];
        $to_city = $_SESSION['to_city'];
        $passenger_name = $_SESSION['passenger_name'];

        $user_id = 1;
        $date = date("Y-m-d H:i:s");

        // Insert booking
        $stmt = $conn->prepare("INSERT INTO bookings 
        (user_id, flight_id, booking_date, status, booking_id, passenger_name, from_city, to_city, total_amount) 
        VALUES (?, ?, ?, 'success', ?, ?, ?, ?, ?)");

        $stmt->bind_param("iisssssi",
            $user_id,
            $flight_id,
            $date,
            $booking_id,
            $passenger_name,
            $from_city,
            $to_city,
            $amount
        );

        if(!$stmt->execute()){
    die("Booking Insert Error: " . $stmt->error);
}

        // Insert payment
        $pay = $conn->prepare("INSERT INTO payments 
        (booking_id, amount, payment_method, payment_status, payment_date)
        VALUES (?, ?, 'netbanking', 'paid', ?)");

        $pay->bind_param("sis", $booking_id, $amount, $date);
        $pay->execute();

       $_SESSION['redirect_to_success'] = true;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Bank OTP</title>
<style>
body {
    font-family: Arial;
    background: #f4f6f9;
    text-align: center;
}
.container {
    background: white;
    padding: 30px;
    margin: 100px auto;
    width: 350px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
button {
    padding: 10px 20px;
    background: #0745ed;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
.timer {
    color: red;
    margin-top: 10px;
}
.resend {
    margin-top: 10px;
    color: blue;
    cursor: pointer;
}
.hidden {
    display: none;
}
</style>
</head>

<body>

<div class="container">

<h2>🏦 <?php echo $bank_name; ?></h2>

<p>OTP sent to mobile</p>
<p><b><?php echo $masked_mobile; ?></b></p>

<form method="POST" onsubmit="return showLoader()">

<input type="text" name="otp" placeholder="Enter OTP" required style="padding:10px; width:80%;"><br><br>

<button type="submit" name="verify_otp">
    Verify OTP
</button>

</form>

<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

<p class="timer">OTP expires in <span id="countdown">30</span> sec</p>

<p class="resend" onclick="resendOTP()">Resend OTP</p>

<p style="font-size:12px; color:gray;">Demo OTP: 123456</p>

</div>
<div id="loadingScreen" class="hidden fixed inset-0 bg-white flex flex-col items-center justify-center z-50">
    
    <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-primary mb-4"></div>
    
    <p class="text-sm font-semibold text-slate-600">
        Processing your payment...
    </p>

</div>
<script>
let time = 30;

let timer = setInterval(function(){
    time--;
    document.getElementById("countdown").innerText = time;

    if(time <= 0){
        clearInterval(timer);
        document.getElementById("countdown").innerText = "Expired";
    }
}, 1000);
<?php if(isset($_SESSION['redirect_to_success'])): ?>
    showLoader();

    setTimeout(function(){
        window.location.href = "success.php";
    }, 2000); // 2 seconds delay
<?php unset($_SESSION['redirect_to_success']); endif; ?>

function resendOTP(){
    alert("New OTP sent!");
    time = 30;
}
function showLoader() {
    document.getElementById("loadingScreen").classList.remove("hidden");
    document.querySelector("#loadingScreen p").innerText = "Verifying OTP...";
    return true;
}
</script>

</body>
</html>