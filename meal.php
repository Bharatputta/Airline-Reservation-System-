<?php
session_start();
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

$finalPrice = $_GET['price'] ?? $flight['price'];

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
<title>Aviora - Meal Selection</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/><script src="https://cdn.tailwindcss.com?plugins=forms,typography"></script>
<script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        primary: "#0745ed",
                        "background-light": "#F3F4F6",
                        "background-dark": "#111827",
                    },
                    fontFamily: {
                        display: ["Plus Jakarta Sans", "sans-serif"],
                    },
                    borderRadius: {
                        DEFAULT: "8px",
                    },
                },
            },
        };
    </script>
<style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
.material-symbols-outlined {
  font-variation-settings:
    'FILL' 1,
    'wght' 400,
    'GRAD' 0,
    'opsz' 24;
}
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-slate-100 min-h-screen transition-colors duration-200">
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
                <span class="material-symbols-outlined text-slate-400 mx-2 text-sm">flight</span>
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
    ₹<?php echo number_format($finalPrice); ?>
</span>
</div>
<div class="flex justify-between items-center">
<span class="text-slate-500 flex items-center gap-1">
Add-ons <span class="material-symbols-outlined text-xs">expand_more</span>
</span>
<span id="addonPrice" class="font-medium text-slate-900 dark:text-white">
₹0
</span>
</div>

<div class="flex justify-between">
<span class="text-slate-500">Selected Seats</span>
<span id="seatDisplay" class="font-medium text-slate-900 dark:text-white">
<?php 
if (isset($_SESSION['selected_seat'])) {
    echo $_SESSION['selected_seat'] . " - ₹" . ($_SESSION['seat_price'] ?? 0);
} else {
    echo "None";
}
?>
</span>
</div>
<div class="flex justify-between">
<span class="text-slate-500">Taxes &amp; Fees</span>
<?php
$tax = $finalPrice * 0.05; // 5% tax
?>

<span class="font-medium text-slate-900 dark:text-white">
    ₹<?php echo number_format($tax); ?>
</span>
</div>
<div class="pt-4 border-t border-slate-100 dark:border-slate-700 flex justify-between items-center">
<span class="font-bold text-base">Total Amount</span>
<?php
$total = $finalPrice + $tax;
?>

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
<a href="seat.php?id=<?php echo $id; ?>&title=<?php echo urlencode($title); ?>&first_name=<?php echo urlencode($first_name); ?>&last_name=<?php echo urlencode($last_name); ?>&fare_type=<?php echo urlencode($fare_type); ?>" 
class="px-6 py-4 text-sm font-medium text-slate-500 hover:text-primary transition-colors">
    seat
</a>
<button class="px-6 py-4 text-sm font-semibold text-primary border-b-2 border-primary">Meal</button>
<div class="flex-1 flex justify-end items-center">
<button type="button" onclick="alert('Please complete add-ons first')"
class="text-primary text-sm font-bold">
</div>
</div>
<form method="POST" action="save_meal.php">
  
<input type="hidden" name="selected_meals" id="selectedMealsInput">
<input type="hidden" name="meal_total" id="mealTotalInput">
<div class="p-6">
<div class="flex gap-2 mb-6 overflow-x-auto pb-2 hide-scrollbar">
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-primary text-white text-sm font-medium">All Meals</button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-sm font-medium hover:bg-slate-200 dark:hover:bg-slate-700">Vegetarian</button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-sm font-medium hover:bg-slate-200 dark:hover:bg-slate-700">Non-Vegetarian</button>
<button class="whitespace-nowrap px-4 py-2 rounded-full bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-400 text-sm font-medium hover:bg-slate-200 dark:hover:bg-slate-700">Snacks &amp; Beverages</button>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
<div class="group border rounded-2xl overflow-hidden">

    <div class="relative h-44">
        <img alt="Veg Sandwich" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCS7CPGB0magsDTB-iRP9kigGDzeBwmoet9EuvuQ8TB--ke1T6D63DVdeWOXR8vvLhAoSedmjYmyMPyNgdTCJtsRfV2-cx7LT3pbdugOS6kvasCkMx0ZrcBHI51n1OZCC0z4Do-UtFULeesIhJo7tF0XK95mepXSKw6snh-ZcDG7EMOg6AHYBKsLQG7OiBIY0DsCskMq3bUI9KYWU5_16fs59H4jP81zoNiXyi0ZU11nAyol-JGkP4M_M71VMrCmwrmhx9KmBqNTPm0"/>
    </div>

    <div class="p-4">
        <button type="button"
            class="addMealBtn w-full py-2.5 border-2 border-primary text-primary font-bold rounded-xl"
            data-name="Classic Veg Sandwich"
            data-price="450">
            Add to Cart
        </button>
    </div>

</div>
<div class="group border rounded-2xl overflow-hidden">

    <div class="relative h-44">
        <img alt="Chicken Biryani" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCI3kL8AAZVj_uKR0-yoLhE5R6zjKESW1zUr8i1u_xSAYuxRvP5Z5cHy5NX-X4el0NaB1RETbhcU9udqH5BD8VdCNG4ffHvU9hyF4T9d8J-nWDgSjqzOxLUIitXX1wpTPt6IJ6oWmWDVZgsBOLH3IJDQh2Q-fbXqFL9XI_3EUHoWdbpHpLAWrbDct3Fx0pLCfK0doifvXUJkI9m7_oewirlFO0-uEw5KaZnLpjfOHflk7kl61Jduyw62PoVDpfwgpCVMiom6_YAtszb"/>

    </div>

    <div class="p-4">
        <button type="button" 
            class="addMealBtn w-full py-2.5 border-2 border-primary text-primary font-bold rounded-xl"
            data-name="Hyderabadi Chicken Biryani"
            data-price="650">
            Add to Cart
        </button>
    </div>

</div>
<div class="group border rounded-2xl overflow-hidden">

    <div class="relative h-44">
        <img alt="Greek Salad" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuBcRlJLrVfjskMKlSRG6cdJIMqPr_OFMQEjHq0UQH0Xh8cgN5v-Z-TRZf6IpbYKi0Hh7cpDeDDU7aho-KBcs3tj3KDmKpFot2KqmVW6zZgHcsM8VvvHM-t6FeRniTp6mMqjBJEVCP9Ztyg_2aVGtrhjtMDwI-pwhkNCtNY5IW0h1DypmP0ZL2Nf5LJPWP9nvsC2LZ_vultT6J_zUtVK0FpbrTQrRVTnyaEVWEffo-Gvq_Q-Mag38tcKIY5fDSzNr-nIGQRAa0kOkA7c"/>
    </div>

    <div class="p-4">
        <button type="button"
            class="addMealBtn w-full py-2.5 border-2 border-primary text-primary font-bold rounded-xl"
            data-name="Greek Salad"
            data-price="350">
            Add to Cart
        </button>
    </div>

</div>
<div class="group border rounded-2xl overflow-hidden">

    <div class="relative h-44">
        <img alt="Paneer Tikka" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDQtvSwHlw3tfsJzavDzT0bcbYVnjLkTkL0IgnpDbcYC3Un-l5CzhesNo8BQdGYNzi_aJZ7i0O5gZMPALTma9jR07sz8YhrU8A8G0I_KPLLIK6KWqw1OYLDhTNBuhQ2JhVvxCL5xDWd2nrTwEUNTDuv80sc1xsk_oMkLIzbaD6oCUxCHfshrBaWe9SY2b4D-5ZnaBvQRhy3jV9AoFmJwuuTJQ0qeSiERFregxlWA_ToWRGMxvBC__qOHd5VZat2dOWpTv_Za_8LsX3H"/>

    </div>

    <div class="p-4">
        <button type="button"
            class="addMealBtn w-full py-2.5 border-2 border-primary text-primary font-bold rounded-xl"
            data-name="Paneer Tikka Masala"
            data-price="750">
            Add to Cart
        </button>
    </div>

</div>
<div class="group border rounded-2xl overflow-hidden">

    <div class="relative h-44">
        <img alt="Fruit Platter" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuDg20JvpR6gxxHuxmAyWl1eQ0Af5Y1-os6Pvcb4eCWRvkN5_cYONEoKkU51At-48853z077RHMzYbb-049689nOiP-8pw_10mWAvzDlYRkXdLEkgXDxR5x0H1Y4IvwpM6tncacxr5JetH1aTij7LOuS47QW3COLPr9ysWuzUzCu8gnloUPtS47KcKpoISJxG0HFC3s2ZobK3w6LUDMvDneSsWUbDPX3t3MrSFBlU25lpgAXn26HKQ9HfwOTmMumzZ-uqJltvmfHPoft"/>
    </div>

    <div class="p-4">
        <button type="button"
            class="addMealBtn w-full py-2.5 border-2 border-primary text-primary font-bold rounded-xl"
            data-name="Fruit Platter"
            data-price="450">
            Add to Cart
        </button>
    </div>

</div>
<div class="group border rounded-2xl overflow-hidden">

    <div class="relative h-44">
        <img alt="Egg Sandwich" class="w-full h-full object-cover" src="https://lh3.googleusercontent.com/aida-public/AB6AXuCGwr8Jw4zz3GU2t2aVLx9BOBaT_c_KIwdcn1ZB1jZrwB24nV1YDXEpM2HjpOEfcUk_yYitIli1hzAyTv-V0XpJnDJihJ01PfiHSVL2UW3n4898zVSPB5Vaztrn8_7mxggDn2Ksk9Q2xcHFAiPCMbqYa3aLBWaAQngSCmUAwluKrOzA9rWy3FojKMp92KzoEu_iCRDUhGwRxH6MMSATb31ihx78aU8Wh6scQCSayle7gF52NxCCjyTPQ2cbNtrIA-Czn6wgFCZDeHbM"/>
    </div>

    <div class="p-4">
        <button type="button" 
            class="addMealBtn w-full py-2.5 border-2 border-primary text-primary font-bold rounded-xl"
            data-name="Creamy Egg Sandwich"
            data-price="650">
            Add to Cart
        </button>
    </div>

</div>
</div>
<div class="px-6 py-4 bg-slate-50 dark:bg-slate-800/50 border-t">
    <div id="mealList" class="flex flex-wrap gap-2">
        <!-- Meals will appear here -->
    </div>
</div>
<div class="bg-white dark:bg-slate-900 rounded-2xl shadow-lg border border-slate-100 dark:border-slate-800 p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
<div class="flex items-center gap-4">
<div class="flex flex-col">
<span class="text-sm font-semibold text-slate-900 dark:text-white text-2xl">₹<?php echo number_format($total); ?></span>
</div>
<div class="h-8 w-px bg-slate-200 dark:bg-slate-800"></div>
</div>
<div class="flex gap-4 w-full sm:w-auto">
<button type="submit" class="bg-primary text-white px-6 py-3 rounded-lg">
Proceed to Payment
</button>
</div>
</div>
</div>
</main>
<div class="fixed bottom-6 left-6 z-[60]">
<button class="w-12 h-12 bg-white dark:bg-slate-800 shadow-xl rounded-full flex items-center justify-center border border-slate-200 dark:border-slate-700 hover:scale-110 transition-transform" onclick="document.documentElement.classList.toggle('dark')">
<span class="material-icons-outlined text-slate-600 dark:text-amber-400">dark_mode</span>
</button>
</div>
<script>
let selectedMeals = {};
let mealTotal = 0;

const passengerName = "<?php echo $_SESSION['passenger_name']; ?>";
const mealContainer = document.querySelector(".flex.flex-wrap.gap-2");

document.querySelectorAll('.addMealBtn').forEach(btn => {

    btn.addEventListener('click', function() {

        let name = this.dataset.name;
        let price = parseInt(this.dataset.price);

        // ❌ If already added → ignore
        if (selectedMeals[name]) {
            alert("Meal already added!");
            return;
        }

        // ✅ Add only once
        selectedMeals[name] = price;
        mealTotal += price;

        updateUI();
    });

});

function updateUI() {

    // Clear UI
    mealContainer.innerHTML = "";

    // Loop meals
    Object.keys(selectedMeals).forEach(name => {

        let price = selectedMeals[name];

        let div = document.createElement("div");
        div.className = "inline-flex items-center gap-2 bg-white dark:bg-slate-900 border border-blue-200 dark:border-blue-800 px-3 py-1.5 rounded-lg";

        div.innerHTML = `
            <span class="text-xs font-medium text-primary">
                ${passengerName}: ${name} • ₹${price}
            </span>
            <button class="removeMeal text-sm text-red-500">✖</button>
        `;

        // REMOVE BUTTON
        div.querySelector(".removeMeal").addEventListener("click", function() {
            delete selectedMeals[name];
            mealTotal -= price;
            updateUI();
        });

        mealContainer.appendChild(div);
    });

    // Update hidden inputs
    document.getElementById("selectedMealsInput").value = JSON.stringify(selectedMeals);
    document.getElementById("mealTotalInput").value = mealTotal;

    // Update Add-ons price
document.getElementById("addonPrice").innerText = "₹" + mealTotal.toLocaleString();

// Update total price
let currentTotal = <?php echo $total; ?> + mealTotal;
document.getElementById("totalPrice").innerText = "₹" + currentTotal.toLocaleString();

        fetch('store_meal_session.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'meals=' + encodeURIComponent(JSON.stringify(selectedMeals)) +
              '&meal_total=' + mealTotal
    });

}
</script>
</body>
</html>