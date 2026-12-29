<?php
session_start();

$airline = $_SESSION['airline'] ?? 'Aviora Airlines';
$flight_no = $_SESSION['flight_no'] ?? '';
$passenger_name = $_SESSION['passenger_name'] ?? 'Guest';

// Receive data from flight selection page
if(isset($_POST['fare'])){
    $_SESSION['total_amount'] = $_POST['fare'];
    $_SESSION['flight_id'] = $_POST['flight_id'] ?? 0;
    $_SESSION['from_city'] = $_POST['from_city'] ?? '';
    $_SESSION['to_city'] = $_POST['to_city'] ?? '';
}

// ❗ ADD THIS CHECK (VERY IMPORTANT)
if(empty($_SESSION['from_city']) || empty($_SESSION['to_city'])){
    die("Error: Flight data missing. Please go back and select flight again.");
}

// DB Connection
$conn = mysqli_connect("127.0.0.1", "root", "", "airline_reservation", 3307);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Data
$base_amount = $_SESSION['total_amount'] ?? 0;
$convenience_fee = 200;
$total_amount = $base_amount + $convenience_fee;

$flight_id = $_SESSION['flight_id'] ?? 0;
$from_city = $_SESSION['from_city'] ?? '';
$to_city = $_SESSION['to_city'] ?? '';

$user_name = $_SESSION['user_name'] ?? null;

// Generate booking ID ONLY ONCE
if(empty($_SESSION['booking_id'])){
    $_SESSION['booking_id'] = "AV" . time() . rand(100,999);
}
$booking_id = $_SESSION['booking_id'];


// PAYMENT CLICK
if(isset($_POST['pay_now'])){

    $passenger_name = $_SESSION['passenger_name'] ?? 'Guest';

    $user_id = 1;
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

    if($stmt->execute()){

        // INSERT PAYMENT
        $payment_date = date("Y-m-d H:i:s");

        $payment_method = "netbanking";
        $payment_status = "paid";

$payment_stmt = $conn->prepare("INSERT INTO payments 
(booking_id, amount, payment_method, payment_status, payment_date)
VALUES (?, ?, ?, ?, ?)");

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

       sleep(2); // 2 seconds delay
       header("Location: success.php");
       exit();

    } else {
        die("Booking Error: " . $stmt->error);
    }
}
?>
<!DOCTYPE html>

<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Aviora | Net Banking Payment</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200;300;400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#0745ed",
                        "background-light": "#f5f6f8",
                        "background-dark": "#0f1523",
                    },
                    fontFamily: {
                        "display": ["Manrope", "sans-serif"]
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
<style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        body {
            font-family: 'Manrope', sans-serif;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 font-display">
<div class="relative flex min-h-screen flex-col">
<header class="sticky top-0 z-50 bg-white/80 dark:bg-background-dark/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="flex items-center justify-between h-16">
<div class="flex items-center gap-2">
<img src="images/logo.png" alt="Aviora Logo" class="h-10">
</div>
<nav class="hidden md:flex items-center gap-8">
<a class="text-sm font-semibold hover:text-primary transition-colors" href="#">Home</a>
<a class="text-sm font-semibold hover:text-primary transition-colors" href="#">My Bookings</a>
<a class="text-sm font-semibold hover:text-primary transition-colors" href="#">Support</a>
<a class="text-sm font-semibold hover:text-primary transition-colors" href="#">Flight Status</a>
</nav>
<?php include "header.php"; ?>
</header>
<main class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-8">
<div class="mb-10">
<div class="flex items-center justify-between mb-4 px-2">
<span class="text-sm font-bold uppercase tracking-wider text-slate-500">Flight Selection</span>
<span class="text-sm font-bold uppercase tracking-wider text-slate-500">Review</span>
<span class="text-sm font-bold uppercase tracking-wider text-slate-500">Add-ons</span>
<span class="text-sm font-bold uppercase tracking-wider text-primary">Payment</span>
</div>
<div class="relative h-2 w-full bg-slate-200 dark:bg-slate-800 rounded-full overflow-hidden">
<div class="absolute top-0 left-0 h-full bg-primary rounded-full" style="width: 100%;"></div>
</div>
<div class="mt-2 text-right">
<span class="text-xs font-semibold text-primary">Step 4 of 4: Secure Checkout</span>
</div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
<div class="lg:col-span-2 space-y-6">
<div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
<div class="p-6 border-b border-slate-100 dark:border-slate-800">
<h2 class="text-xl font-bold flex items-center gap-2">
<span class="material-symbols-outlined text-primary">lock</span>
                                Payment Options
                            </h2>
</div>
<div class="flex overflow-x-auto border-b border-slate-100 dark:border-slate-800">

<!-- CARD -->
<a href="payment.php"
class="flex-1 flex flex-col items-center gap-2 p-4 border-b-2 border-transparent text-slate-500 hover:bg-slate-50">
<span class="material-symbols-outlined">credit_card</span>
<span class="text-xs font-bold whitespace-nowrap">Credit/Debit Card</span>
</a>

<!-- NET BANKING -->
<a href="netbanking.php"
class="flex-1 flex flex-col items-center gap-2 p-4 border-b-2 border-primary bg-primary/5">
<span class="material-symbols-outlined text-primary">account_balance</span>
<span class="text-xs font-bold whitespace-nowrap">Net Banking</span>
</a>

<!-- WALLETS -->
<a href="wallet.php"
class="flex-1 flex flex-col items-center gap-2 p-4 border-b-2 border-transparent text-slate-500 hover:bg-slate-50">
<span class="material-symbols-outlined">account_balance_wallet</span>
<span class="text-xs font-bold whitespace-nowrap">Wallets</span>
</a>

</div>
<div class="p-8">
<div class="mb-8">
<h3 class="text-sm font-bold text-slate-600 dark:text-slate-400 uppercase tracking-wider mb-4">Popular Banks</h3>
<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
<button type="button" onclick="selectBank('SBI')" class="group p-4 border border-slate-200 dark:border-slate-700 rounded-xl hover:border-primary hover:bg-primary/5 transition-all flex flex-col items-center gap-3">
<div class="h-10 w-10 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center">
<span class="material-symbols-outlined text-slate-400 group-hover:text-primary transition-colors">account_balance</span>
</div>
<span class="text-xs font-bold text-slate-700 dark:text-slate-300 group-hover:text-primary transition-colors">SBI</span>
</button>
<button type="button" onclick="selectBank('HDFC')" class="group p-4 border border-slate-200 dark:border-slate-700 rounded-xl hover:border-primary hover:bg-primary/5 transition-all flex flex-col items-center gap-3">
<div class="h-10 w-10 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center">
<span class="material-symbols-outlined text-slate-400 group-hover:text-primary transition-colors">account_balance</span>
</div>
<span class="text-xs font-bold text-slate-700 dark:text-slate-300 group-hover:text-primary transition-colors">HDFC Bank</span>
</button>
<button type="button" onclick="selectBank('ICICI')" class="group p-4 border border-slate-200 dark:border-slate-700 rounded-xl hover:border-primary hover:bg-primary/5 transition-all flex flex-col items-center gap-3">
<div class="h-10 w-10 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center">
<span class="material-symbols-outlined text-slate-400 group-hover:text-primary transition-colors">account_balance</span>
</div>
<span class="text-xs font-bold text-slate-700 dark:text-slate-300 group-hover:text-primary transition-colors">ICICI Bank</span>
</button>
<button type="button" onclick="selectBank('AXIS')" class="group p-4 border border-slate-200 dark:border-slate-700 rounded-xl hover:border-primary hover:bg-primary/5 transition-all flex flex-col items-center gap-3">
<div class="h-10 w-10 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center">
<span class="material-symbols-outlined text-slate-400 group-hover:text-primary transition-colors">account_balance</span>
</div>
<span class="text-xs font-bold text-slate-700 dark:text-slate-300 group-hover:text-primary transition-colors">Axis Bank</span>
</button>
<button type="button" onclick="selectBank('KOTAK')" class="group p-4 border border-slate-200 dark:border-slate-700 rounded-xl hover:border-primary hover:bg-primary/5 transition-all flex flex-col items-center gap-3">
<div class="h-10 w-10 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center">
<span class="material-symbols-outlined text-slate-400 group-hover:text-primary transition-colors">account_balance</span>
</div>
<span class="text-xs font-bold text-slate-700 dark:text-slate-300 group-hover:text-primary transition-colors">Kotak</span>
</button>
<button type="button" onclick="selectBank('PNB')" class="group p-4 border border-slate-200 dark:border-slate-700 rounded-xl hover:border-primary hover:bg-primary/5 transition-all flex flex-col items-center gap-3">
<div class="h-10 w-10 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center">
<span class="material-symbols-outlined text-slate-400 group-hover:text-primary transition-colors">account_balance</span>
</div>
<span class="text-xs font-bold text-slate-700 dark:text-slate-300 group-hover:text-primary transition-colors">PNB</span>
</button>
</div>
</div>
<div class="relative mb-8">
<label class="block text-sm font-semibold mb-2 text-slate-600 dark:text-slate-400">Search for other banks</label>
<div class="relative">
<input class="w-full h-12 rounded-lg border-slate-200 dark:border-slate-700 bg-transparent focus:ring-primary focus:border-primary pl-10 pr-4" placeholder="Type bank name..." type="text"/>
<div class="absolute left-3 top-1/2 -translate-y-1/2">
<span class="material-symbols-outlined text-slate-400">search</span>
</div>
</div>
</div>
<form method="POST" action="otp.php">
<input type="hidden" name="bank_name" id="bank_name">
<input type="hidden" name="booking_id" value="<?php echo $booking_id; ?>">
<input type="hidden" name="amount" value="<?php echo $total_amount; ?>">

<!-- ADD THIS -->
<input type="hidden" name="bank_name" id="bank_name">

<button type="submit" onclick="return checkBank()" class="w-full bg-primary text-white py-4 rounded-xl">
        Proceed to Bank
</button>

</form>
<p class="text-[10px] text-center mt-4 text-slate-500">You will be redirected to your bank's website to securely complete the transaction.</p>
</div>
</div>
<div class="flex flex-wrap items-center justify-center gap-8 py-4 grayscale opacity-60">
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-slate-600">verified_user</span>
<span class="text-xs font-bold">PCI DSS COMPLIANT</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-slate-600">encrypted</span>
<span class="text-xs font-bold">256-BIT SSL SECURE</span>
</div>
<div class="flex items-center gap-2">
<span class="material-symbols-outlined text-slate-600">security</span>
<span class="text-xs font-bold">VISA SECURE</span>
</div>
</div>
</div>
<div class="lg:col-span-1">
<div class="sticky top-24 space-y-4">
<div class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
<div class="p-6 bg-primary/5 border-b border-slate-100 dark:border-slate-800">
<h3 class="font-bold text-lg">Fare Summary</h3>
<p class="text-xs text-slate-500">
Booking ID: <span class="font-bold text-primary"><?php echo $booking_id; ?></span>
</p>
</div>
<div class="p-6 space-y-4">
<div class="flex justify-between items-center text-sm">
<span class="text-slate-600 dark:text-slate-400">Base Fare</span>
<span class="font-semibold">₹ <?php echo $total_amount; ?></span>
</div>
<div class="flex justify-between items-center text-sm">
<span class="text-slate-600 dark:text-slate-400">Taxes &amp; Surcharges</span>
<span class="font-semibold">₹ <?php echo $convenience_fee; ?></span>
</div>
<div class="flex justify-between items-center text-sm">
<span class="text-slate-600 dark:text-slate-400">Convenience Fee</span>
<span class="font-semibold">₹ <?php echo $convenience_fee; ?></span>
</div>
<div class="border-t border-dashed border-slate-200 dark:border-slate-700 pt-4 mt-4 flex justify-between items-end">
<div>
<p class="text-xs font-bold text-primary uppercase tracking-wider">Total Amount</p>
<p class="text-2xl font-black text-slate-900 dark:text-white">
₹ <?php echo $total_amount; ?>
</p></div>
<div class="text-right text-xs text-slate-400">
                                    Includes GST
                                </div>
</div>
</div>
</div>
<div class="bg-primary/10 rounded-xl p-4 border border-primary/20">
<div class="flex gap-3">
<span class="material-symbols-outlined text-primary">info</span>
<div>
<p class="text-xs font-bold text-primary mb-1">Cancellation Policy</p>
<p class="text-[10px] leading-relaxed text-slate-600 dark:text-slate-400">
                                    Please review our flight cancellation policies for this booking before completing payment.
                                </p>
</div>
</div>
</div>
<div class="bg-white dark:bg-slate-900 rounded-xl p-4 border border-slate-200 dark:border-slate-800">

    <!-- Route -->
    <div class="flex justify-between items-center mb-4">
        <div class="flex items-center gap-2">

            <span class="font-bold">
            <?php echo !empty($from_city) ? strtoupper(substr($from_city,0,3)) : "N/A"; ?>            </span>

            <span class="material-symbols-outlined text-primary text-sm">trending_flat</span>

            <span class="font-bold">
                <?php echo !empty($from_city) ? strtoupper(substr($to_city,0,3)) : "N/A"; ?>
            </span>

        </div>

        <span class="text-[10px] font-bold bg-slate-100 dark:bg-slate-800 px-2 py-1 rounded">
            <?php echo $_SESSION['depart_date'] ?? date("d M Y"); ?>
        </span>
    </div>

    <!-- Airline + Passenger -->
    <div class="flex items-center gap-3">

        <?php
          $logo_name = strtolower(str_replace(' ', '_', $airline));
          $logo_path = "assests/logos/" . $logo_name . ".png";

          if(!file_exists($logo_path)){
          $logo_path = "assests/logos/default.png";
          }
        ?>

        <img src="<?php echo $logo_path; ?>" 
         class="h-8 w-8 object-contain">

          <div class="text-[10px]">
        <p class="font-bold">
          <?php echo $airline . " " . $flight_no; ?>
        </p>

        <p class="text-slate-500">
           Passenger: <?php echo $passenger_name; ?>
        </p>

        <p class="text-slate-500">
            Economy Class • Non-stop
        </p>
    </div>
  </div>

</div>
</div>
</div>
</main>
<footer class="mt-auto py-8 border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900">
<div class="max-w-7xl mx-auto px-4 text-center">
<div class="flex justify-center gap-4 mb-4">
<div class="h-8 w-12 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center">
<img alt="Visa" class="h-3" data-alt="Visa payment network logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCPuuCoWwJKKg_hOwA3UNIPb4aFu0Ikw1j2kgr-eNfXXp5AkPq39UUMcsmJSq-R5DKTsuqQZfw6wpkqh-cpIKBJ1gHlv51C9Wek95ALVLrxw_GjHtmug7ytZ52UThnYsWz9pvvDb_7_icRufng_HoRFZaDphgfOU9HGBgwK9gTQ8fJMd5zsNCEcAiymp64Z7f3s9CZ-1HiZtvJ_SBJvi7ZaqpLkx6JUrIWaztUgiiY8SLUllADgNJBi_td0uNBuS-99Jlnwr40vyseV"/>
</div>
<div class="h-8 w-12 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center">
<img alt="Mastercard" class="h-5" data-alt="Mastercard payment network logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBVZeKwgGhP_-RJoMsAsP94wZi-f22ipRzrh0Ho7aSxjHYhhDnnzczSok0xlZpaPZRpx9rFN3Ldt8b-N4wzpaZX_uGess_x7eMxRHcdDPA3i2X5Qp5oK7Sd8vD0-c_OLE1ZscYaryEG0nlcKuglJazRP9fwfn0ljW7y920YxOQNiKvZS9H5onfOo2TNM9xHDBiVF7Ar_oPkvy3kz7tPKiH7YJI-Ar7UOCn9Q16J-pv6bPpJVcG4NNCKGHLd_3X7p7PI2LrxKOJmKrKI"/>
</div>
<div class="h-8 w-12 bg-slate-100 dark:bg-slate-800 rounded flex items-center justify-center">
<img alt="UPI" class="h-4" data-alt="UPI payment system logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAoJ0HspwvSuTCajdfygEuMlrSSow8ePunm5GH_JkKZoooTQ5OCvA9GdieW0Cu5FY-qOwvmkMESBjDhyMYtrRlnqK8dVzylFstKF51OqqlSA1fVvci82WSHShkUXPQfzOobdT7gd0khwLIqR8H03zrbi4XvCTxgc9oMex7uT78yWixzNXqtJls4EWea4AvkTwnXzntvGIiFCAN3RAZ4GDQsx-RlNCz_lJG471zbIQWxrCuDzKJ5LbikDWEjHjvCSfTAHKYCHWkLX_zx"/>
</div>
</div>
<p class="text-xs text-slate-500">© 2023 Aviora Airlines. All payments are securely processed. Your privacy is our priority.</p>
</div>
</footer>
</div>
<script>
function checkBank() {
    if(document.getElementById("bank_name").value === "") {
        alert("Please select a bank");
        return false;
    }
    return true;
}

    function selectBank(bank) {
    document.getElementById("bank_name").value = bank;

    // Optional: highlight selected
    document.querySelectorAll("button").forEach(btn => {
        btn.classList.remove("border-primary", "bg-primary/10");
    });

    event.currentTarget.classList.add("border-primary", "bg-primary/10");
}
document.querySelector("form").addEventListener("submit", function() {
    document.getElementById("paymentLoader").classList.remove("hidden");
});
</script>
</body></html>