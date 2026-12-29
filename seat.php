<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'db.php';

if (!isset($_GET['id'])) {
    die("No flight selected");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM flights WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Flight not found");
}

$flight = $result->fetch_assoc();

// GET data
$title      = $_GET['title'] ?? '';
$first_name = $_GET['first_name'] ?? '';
$last_name  = $_GET['last_name'] ?? '';
$fare_type  = $_GET['fare_type'] ?? 'Regular';


$_SESSION['airline'] = $flight['airline'];
$_SESSION['flight_no'] = $flight['flight_no'];
$_SESSION['from_city'] = $flight['from_city'];
$_SESSION['to_city'] = $flight['to_city'];
$_SESSION['flight_id'] = $flight['id'];

// ✅ SAVE TO SESSION
$_SESSION['passenger_name'] = trim($first_name . " " . $last_name);
?>
<!DOCTYPE html>
<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Aviora - Seat Selection</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,typography,container-queries"></script>
<link href="https://fonts.googleapis.com" rel="preconnect"/>
<link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<style type="text/tailwindcss">
        :root {
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
        }
        body { font-family: 'Inter', sans-serif; }
        .seat-map-container {
            mask-image: linear-gradient(to right, transparent, black 50px, black calc(100% - 50px), transparent);
        }
        .plane-nose {
            border-radius: 50% 10% 10% 50% / 50% 10% 10% 50%;
        }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
<script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#2563eb",
                        "background-light": "#F8FAFC",
                        "background-dark": "#0F172A",
                    },
                    fontFamily: {
                        display: ["Inter", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "0.5rem",
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen">
<header class="bg-white dark:bg-slate-800 border-b border-slate-200 dark:border-slate-700 sticky top-0 z-50">
<div class="max-w-7xl mx-auto px-4 h-16 flex items-center justify-between">

    <!-- LEFT SIDE -->
    <div class="flex items-center gap-6">

        <!-- LOGO -->
        <img src="images/logo.png" alt="Aviora Logo" class="h-10 w-auto">

        <!-- STEPS -->
        <div class="hidden md:flex items-center gap-4 text-sm font-medium">

            <div class="flex items-center text-primary">
                <span class="material-symbols-outlined text-base mr-1">check_circle</span>
                Flight Selection
            </div>

            <div class="h-px w-8 bg-slate-200"></div>

            <div class="flex items-center text-primary">
                <span class="material-symbols-outlined text-base mr-1">check_circle</span>
                Review
            </div>

            <div class="h-px w-8 bg-slate-200"></div>

            <div class="flex items-center text-primary">
                <div class="w-5 h-5 rounded-full border-2 border-primary flex items-center justify-center text-[10px] mr-1">3</div>
                Add-ons
            </div>

            <div class="h-px w-8 bg-slate-200"></div>

            <div class="flex items-center text-slate-400">
                <div class="w-5 h-5 rounded-full border-2 border-slate-300 flex items-center justify-center text-[10px] mr-1">4</div>
                Payment
            </div>

        </div>
    </div>

<?php include "header.php"; ?>
</header>
<main class="max-w-7xl mx-auto px-4 py-6 grid grid-cols-1 lg:grid-cols-12 gap-6">
<aside class="lg:col-span-3 space-y-6">
<section class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">

<div class="p-4 border-b border-slate-200 dark:border-slate-700 flex justify-between items-center">
    <h2 class="font-bold text-lg">Your Flight</h2>
    <span class="text-sm text-slate-400">One Way</span>
</div>

<div class="p-5">

    <!-- Date -->
    <div class="mb-4">
        <span class="bg-orange-100 text-orange-600 text-xs font-semibold px-3 py-1 rounded-md">
            <?php echo date("D, d M", strtotime($flight['flight_date'])); ?>
        </span>
    </div>

    <!-- Flight Row -->
    <div class="flex items-center justify-between">

        <!-- Departure -->
        <div>
            <div class="text-xl font-bold">
                <?php echo date("H:i", strtotime($flight['departure_time'])); ?>
            </div>
            <div class="text-sm text-slate-500">
                <?php echo $flight['from_city']; ?>
            </div>
        </div>

        <!-- Center Line -->
        <div class="flex flex-col items-center flex-1 px-4">

            <?php
            $dep = new DateTime($flight['flight_date'].' '.$flight['departure_time']);
            $arr = new DateTime($flight['flight_date'].' '.$flight['arrival_time']);
            if ($arr < $dep) $arr->modify('+1 day');
            $interval = $dep->diff($arr);
            ?>

            <div class="text-xs text-slate-500 mb-1">
                <?php echo $interval->h . "h " . $interval->i . "m"; ?>
            </div>

            <div class="w-full flex items-center">
                <div class="flex-1 border-t border-dashed border-slate-300"></div>
                <span class="material-symbols-outlined text-slate-400 mx-2 text-sm rotate-90">flight</span>
                <div class="flex-1 border-t border-dashed border-slate-300"></div>
            </div>

            <div class="text-xs text-slate-400 mt-1">
                Non-stop
            </div>

        </div>

        <!-- Arrival -->
        <div class="text-right">
            <div class="text-xl font-bold">
                <?php echo date("H:i", strtotime($flight['arrival_time'])); ?>
            </div>
            <div class="text-sm text-slate-500">
                <?php echo $flight['to_city']; ?>
            </div>
        </div>

    </div>

</div>
</section>
<section class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
<h2 class="font-bold mb-3">Travellers</h2>

<div class="flex items-center gap-2 text-sm">
    <span class="material-symbols-outlined text-base">person</span>
    <span class="font-bold text-base text-slate-900 dark:text-white">
        <?php echo htmlspecialchars($title . " " . $first_name . " " . $last_name); ?>
    </span>
</div>

</section>
<section class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
<div class="flex justify-between items-center mb-4">
<h2 class="font-bold">Fare Summary</h2>
<?php $travellers = 1; ?>
<span class="text-xs text-slate-400"><?php echo $travellers; ?> Traveller</span>
</div>
<div class="space-y-3 text-sm">
<div class="flex justify-between">
<span class="text-slate-500">Fare Type</span>
<span class="font-medium text-slate-900 dark:text-white">
    <?php echo htmlspecialchars($fare_type); ?>
</span>
</div>
<div class="flex justify-between">
<span class="text-slate-500">Base Fare</span>
<span class="font-medium text-slate-900 dark:text-white">
    ₹<?php echo number_format($flight['price']); ?>
</span>
</div>
<div class="flex justify-between items-center">
<span class="text-slate-500">Add-ons</span>
<span class="font-medium text-slate-900 dark:text-white">
<?php 
$mealTotal = $_SESSION['meal_total'] ?? 0;
echo "₹" . number_format($mealTotal);
?>
</span>
</div>

<div class="flex justify-between">
<span class="text-slate-500">Selected Seats</span>
<span id="seatDisplay" class="font-medium text-slate-900 dark:text-white">
None
</span>
</div>
<div class="flex justify-between">
<span class="text-slate-500">Taxes &amp; Fees</span>
<?php
$tax = $flight['price'] * 0.05; // 5% tax
?>

<span class="font-medium text-slate-900 dark:text-white">
    ₹<?php echo number_format($tax); ?>
</span>
</div>
<div class="pt-4 border-t border-slate-100 dark:border-slate-700 flex justify-between items-center">
<span class="font-bold text-base">Total Amount</span>
<?php
$mealTotal = $_SESSION['meal_total'] ?? 0;
$total = $flight['price'] + $tax + $mealTotal;?>

<span id="totalPrice" class="font-medium text-slate-900 dark:text-white">
    ₹<?php echo number_format($total); ?>
</span>
</div>
</div>
</section>
</aside>
<div class="lg:col-span-9">
<div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
<div class="flex border-b border-slate-200 dark:border-slate-700 px-6">
<button class="px-6 py-4 text-sm font-bold border-b-2 border-primary text-primary">Seat</button>
<a href="meal.php?id=<?php echo $id; ?>&title=<?php echo urlencode($title); ?>&first_name=<?php echo urlencode($first_name); ?>&last_name=<?php echo urlencode($last_name); ?>&fare_type=<?php echo urlencode($fare_type); ?>" 
class="px-6 py-4 text-sm font-medium text-slate-500 hover:text-primary transition-colors">
    Meal
</a>
<div class="flex-1 flex justify-end items-center">
<button class="text-primary text-sm font-bold flex items-center gap-1">
                        Skip to Payment <span class="material-symbols-outlined text-base">chevron_right</span>
</button>
</div>
</div>
<div class="p-6">
<div class="flex flex-wrap gap-6 mb-8 text-xs font-medium text-slate-500">
<div class="flex items-center gap-2">
<div class="w-4 h-4 rounded-sm border border-slate-300 bg-white dark:bg-slate-700"></div>
<span>Available</span>
</div>
<div class="flex items-center gap-2">
<div class="w-4 h-4 rounded-sm border border-blue-200 bg-blue-50 dark:bg-blue-900/30"></div>
<span>Preferred</span>
</div>
<div class="flex items-center gap-2">
<div class="w-4 h-4 rounded-sm border border-blue-400 bg-blue-100 dark:bg-blue-800/50"></div>
<span>Extra Legroom</span>
</div>
</div>
<div class="relative bg-slate-50 dark:bg-slate-900/50 rounded-2xl p-8 overflow-hidden min-h-[440px]">
<button class="absolute left-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white dark:bg-slate-800 shadow-md flex items-center justify-center text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined">chevron_left</span>
</button>
<button class="absolute right-4 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white dark:bg-slate-800 shadow-md flex items-center justify-center text-slate-400 hover:text-primary transition-colors">
<span class="material-symbols-outlined">chevron_right</span>
</button>
<div class="flex items-start h-full overflow-x-auto">

<div class="w-32 h-[320px] bg-slate-100 dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 plane-nose relative flex items-center justify-center">
<div class="text-slate-300 dark:text-slate-600 font-bold uppercase text-2xl rotate-270 -ml-8">FRONT</div>
<div class="absolute left-4 top-1/4 w-4 h-12 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
<div class="absolute left-4 bottom-1/4 w-4 h-12 bg-slate-200 dark:bg-slate-700 rounded-full"></div>
</div>
<?php
$bookedSeats = [];

$check = $conn->prepare("
    SELECT seat_number 
    FROM passenger_seats 
    WHERE flight_id = ?
");
$check->bind_param("i", $id);
$check->execute();
$res = $check->get_result();

while ($row = $res->fetch_assoc()) {
    $bookedSeats[] = $row['seat_number'];
}
?>
<div class="w-full overflow-x-auto">
    <div class="flex gap-8 p-6 bg-slate-100 dark:bg-slate-800 rounded-2xl min-w-[1400px]">

        <?php
        $rows = range(1, 20);
        function getSeatPrice($col) {
    if ($col == 'A' || $col == 'F') return 500; // Window
    if ($col == 'C' || $col == 'D') return 400; // Aisle
    return 200; // Middle
}
        $leftCols = ['A','B','C'];
        $rightCols = ['D','E','F'];

        foreach ($rows as $row) {

            echo '<div class="flex flex-col items-center gap-2 min-w-[70px]">';

            // Row number
            echo '<div class="text-xs font-bold text-slate-400">'.$row.'</div>';

            // LEFT SIDE
            foreach ($leftCols as $col) {
    $seatNo = $row.$col;
    $isBooked = in_array($seatNo, $bookedSeats);

    $price = getSeatPrice($col); // ✅ MUST BE HERE

    echo '<div class="seat w-10 h-10 border rounded-md flex flex-col items-center justify-center text-xs '
    . ($isBooked ? 'bg-gray-400 cursor-not-allowed opacity-60' : 'bg-white cursor-pointer hover:bg-primary/20')
    . '" data-seat="'.$seatNo.'" data-price="'.$price.'" '
    . ($isBooked ? 'data-booked="1"' : '')
    . '>
    '.$col.'
    </div>';
}

            echo '<div class="h-3"></div>'; // aisle gap

            // RIGHT SIDE
           foreach ($rightCols as $col) {
    $seatNo = $row.$col;
    $isBooked = in_array($seatNo, $bookedSeats);

    $price = getSeatPrice($col); //  MUST BE HERE

    echo '<div class="seat w-10 h-10 border rounded-md flex flex-col items-center justify-center text-xs '
    . ($isBooked ? 'bg-gray-400 cursor-not-allowed opacity-60' : 'bg-white cursor-pointer hover:bg-primary/20')
    . '" data-seat="'.$seatNo.'" data-price="'.$price.'" '
    . ($isBooked ? 'data-booked="1"' : '')
    . '>
    '.$col.'
    </div>';
} 

            echo '</div>';
        }
        ?>

    </div>
</div>
<style>
    .overflow-x-auto::-webkit-scrollbar {
        height: 8px;
    }
</style>
</div>
</div>
<div class="px-6 py-6 border-t border-slate-100 dark:border-slate-700 flex justify-between items-center bg-slate-50/50 dark:bg-slate-900/20">
<div class="flex items-baseline gap-2">
<span id="bottomTotalPrice" class="text-2xl font-extrabold text-primary">
    ₹<?php echo number_format($flight['price']); ?>
</span>
<span class="text-sm text-slate-300 line-through">₹0</span>
</div>
<form method="POST" action="save_seat.php">

<input type="hidden" name="flight_id" value="<?php echo $id; ?>">
<input type="hidden" name="selected_seats" id="selectedSeatsInput">
<input type="hidden" name="total_price" id="finalPriceInput">

<button type="submit" class="bg-primary text-white px-6 py-3 rounded-lg">
Continue to Payment
</button>

</form>
</div>
</div>
</div>
</main>
<div class="fixed bottom-6 right-6">
<button class="w-12 h-12 rounded-full bg-white dark:bg-slate-800 shadow-xl border border-slate-200 dark:border-slate-700 flex items-center justify-center text-slate-600 dark:text-blue-400 transition-colors" onclick="document.documentElement.classList.toggle('dark')">
<span class="material-symbols-outlined">dark_mode</span>
</button>
</div>
<script>
let basePrice = <?php echo $flight['price']; ?>;
let selectedSeats = [];
let totalSeatPrice = 0;
let maxSeats = 1; // 👈 change based on traveller count

document.querySelectorAll('.seat').forEach(seat => {

    if (seat.dataset.booked === "1") return;

    seat.addEventListener('click', function() {

        let seatNumber = this.dataset.seat;
        let seatPrice = parseInt(this.dataset.price);

        if (selectedSeats.includes(seatNumber)) {
            // remove
            selectedSeats = [];
            document.querySelectorAll('.seat').forEach(s => s.classList.remove('ring-2','ring-primary'));
            totalSeatPrice = 0;

        } else {

            if (selectedSeats.length >= maxSeats) {
                alert("Only 1 seat allowed per traveller");
                return;
            }

            selectedSeats = [seatNumber];
            document.querySelectorAll('.seat').forEach(s => s.classList.remove('ring-2','ring-primary'));

            this.classList.add('ring-2','ring-primary');
            totalSeatPrice = seatPrice;
        }

        let total = basePrice + totalSeatPrice;

        document.getElementById('totalPrice').innerText =
            "₹" + total.toLocaleString();

        document.getElementById('bottomTotalPrice').innerText =
            "₹" + total.toLocaleString();    

        document.getElementById("selectedSeatsInput").value =
            selectedSeats.join(",");

        document.getElementById("finalPriceInput").value =
            total;

        if (selectedSeats.length > 0) {
    let seat = selectedSeats[0];
    let price = totalSeatPrice;

    document.getElementById("seatDisplay").innerText =
        seat + " - ₹" + price;
} else {
    document.getElementById("seatDisplay").innerText = "None";
}

    fetch('store_seat_session.php', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/x-www-form-urlencoded'
    },
    body: 'seat=' + selectedSeats.join(",") +
          '&seat_price=' + totalSeatPrice

    });

    });

});
document.querySelector("form").addEventListener("submit", function(e) {

    if (selectedSeats.length === 0) {
        alert("Please select at least one seat.");
        e.preventDefault();
    }
});
console.log("JS Loaded");
</script>
</body></html>