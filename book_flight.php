<?php
include "db.php";

session_start();

$passengers = $_SESSION['passengers'] ?? 1;

if(!isset($_GET['id'])){
    die("Flight not selected.");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM flights WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$flight = $stmt->get_result()->fetch_assoc();


if(!$flight){
    die("Flight not found.");
}
$search_date = isset($_GET['depart_date']) 
    ? $_GET['depart_date'] 
    : $flight['flight_date'];

//  AUTO FLIGHT DURATION LOGIC 

$departure = strtotime($flight['flight_date'] . ' ' . $flight['departure_time']);
$arrival   = strtotime($flight['flight_date'] . ' ' . $flight['arrival_time']);

// Handle next-day arrival 
if ($arrival < $departure) {
    $arrival += 86400; // add 24 hours
}

$duration_seconds = $arrival - $departure;

$hours = floor($duration_seconds / 3600);
$minutes = floor(($duration_seconds % 3600) / 60);

$flight_duration = $hours . "h " . $minutes . "m";

// AIRPORT FULL NAME MAP       
$airports = [
    'DEL' => 'Indira Gandhi International Airport',
    'BOM' => 'Chhatrapati Shivaji Maharaj International Airport',
    'BLR' => 'Kempegowda International Airport',
    'MAA' => 'Chennai International Airport',
    'HYD' => 'Rajiv Gandhi International Airport',
    'DXB' => 'Dubai International Airport',
    'SIN' => 'Singapore Changi Airport',
    'LHR' => 'Heathrow Airport, London',
    'JFK' => 'John F. Kennedy International Airport',
    'DOH' => 'Hamad International Airport',
    'FRA' => 'Frankfurt International Airport'
];

$from_airport_full = $airports[$flight['from_city']] ?? $flight['from_city'];
$to_airport_full   = $airports[$flight['to_city']] ?? $flight['to_city'];

$base_fare = $flight['price'];
$tax = round($base_fare * 0.12); // 12% tax
$convenience_fee = 299;

$total_amount = ($base_fare * $passengers) 
              + ($tax * $passengers) 
              + $convenience_fee;
?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>Aviora - Review and Traveller Details</title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&amp;display=swap" rel="stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
<script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary": "#137fec",
                        "secondary": "#f97316",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans"]
                    },
                    borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
                },
            },
        }
    </script>
<style type="text/tailwindcss">
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-slate-900 dark:text-slate-100 antialiased">
<header class="sticky top-0 z-50 bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-800">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="flex justify-between items-center h-16">
<div class="flex items-center gap-8">
<div class="flex items-center gap-2">
<img src="images/logo.png" 
     alt="Logo" 
     class="h-10 w-auto object-contain">
</div>
<nav class="hidden md:flex items-center gap-6">
<a class="text-sm font-medium hover:text-primary transition-colors" href="#">Flights</a>
</nav>
</div>
<?php include "header.php"; ?>
</header>
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
<nav class="flex items-center gap-2 text-sm text-slate-500 dark:text-slate-400 mb-6">
<a class="hover:text-primary" href="#">Home</a>
<span class="material-symbols-outlined text-xs">chevron_right</span>
<a class="hover:text-primary" href="#">Search Results</a>
<span class="material-symbols-outlined text-xs">chevron_right</span>
<span class="text-slate-900 dark:text-slate-100 font-medium">Review &amp; Traveller Details</span>
</nav>
<div class="max-w-4xl mx-auto space-y-6">
<div class="space-y-6">
<section class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
<div class="bg-slate-900 text-white p-6">
<div class="flex justify-between items-center">
<h2 class="text-xl font-bold flex items-center gap-2">
<span class="material-symbols-outlined text-primary">flight</span>

<?php echo $flight['from_city']; ?> → <?php echo $flight['to_city']; ?>
                        </h2>
<span class="bg-primary/20 text-primary text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Confirmed Rates</span>
</div>
<?php echo date("D, d M", strtotime($search_date)); ?>
• <?php echo $flight['cabin_class']; ?>
</div>
<div class="p-6">
<div class="flex flex-col md:flex-row justify-between items-start gap-6">
<div class="flex-1 space-y-6 w-full">
<div class="flex items-center gap-4">
<?php
$logo_name = strtolower(str_replace(' ', '_', $flight['airline']));
$logo_path = "assests/logos/" . $logo_name . ".png";

if(!file_exists($logo_path)){
    $logo_path = "assests/logos/default.png";
}
?>

<img 
    src="<?php echo $logo_path; ?>" 
    alt="<?php echo htmlspecialchars($flight['airline']); ?>"
    class="h-10 w-auto object-contain"
/>
<div>
<?php echo $flight['airline']; ?> | <?php echo $flight['flight_no']; ?>
</div>
</div>
<div class="flex items-center justify-between relative py-2">
<div class="z-10 bg-white dark:bg-slate-900">
<p class="text-xs text-slate-500 mb-1">
<?php echo date("D, d M", strtotime($flight['flight_date'])); ?>
</p><?php echo date("H:i", strtotime($flight['departure_time'])); ?>
<p class="font-bold text-sm mt-1">
<?php echo $flight['from_city']; ?>
</p>
<p class="text-xs text-slate-400">
    <?php echo $from_airport_full; ?>
</p>
<p class="text-xs text-slate-400">
        Terminal <?php echo $flight['departure_terminal']; ?>
    </p>
</div>
<div class="flex-1 flex flex-col items-center px-4">
<p class="text-xs text-slate-400 mb-2">
    <?php echo $flight_duration; ?>
</p>
<div class="w-full h-[1px] bg-slate-200 dark:bg-slate-800 relative">
<div class="absolute left-0 top-1/2 -translate-y-1/2 size-1.5 rounded-full bg-slate-300 dark:bg-slate-700"></div>
<div class="absolute right-0 top-1/2 -translate-y-1/2 size-1.5 rounded-full bg-slate-300 dark:bg-slate-700"></div>
</div>
</div>
<div class="z-10 bg-white dark:bg-slate-900 text-right">
<p class="text-xs text-slate-500 mb-1">
    <?php echo date("D, d M", strtotime($flight['flight_date'])); ?>
</p><?php echo date("H:i", strtotime($flight['arrival_time'])); ?>
<p class="font-bold text-sm mt-1">
<?php echo $flight['to_city']; ?>
</p>
<p class="text-xs text-slate-400">
    <?php echo $to_airport_full; ?>
</p>
<p class="text-xs text-slate-400">
        Terminal <?php echo $flight['arrival_terminal']; ?>
    </p>
</div>
</div>
</div>
<div class="w-full md:w-64 space-y-4 pt-2">
<p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Baggage</p>
<div class="space-y-3">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-slate-400 text-xl">backpack</span>
<div>
<p class="text-sm font-semibold">Cabin: 1 piece per adult</p>
</div>
</div>
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-slate-400 text-xl">luggage</span>
<div>
<p class="text-sm font-semibold">Check-in: 2 pieces per adult</p>
</div>
</div>
</div>
</div>
</div>
<div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-4 border-t border-slate-100 dark:border-slate-800 pt-4">
<div class="flex items-center gap-2 text-xs text-slate-500">
<span class="material-symbols-outlined text-base">airplanemode_active</span>
<span>Airbus A350-1000</span>
</div>
<div class="flex items-center gap-2 text-xs text-slate-500">
<span class="material-symbols-outlined text-base">airline_seat_recline_normal</span>
<span>Standard seat</span>
</div>
<div class="flex items-center gap-2 text-xs text-slate-500">
<span class="material-symbols-outlined text-base">wifi</span>
<span>Wi-Fi</span>
</div>
<div class="flex items-center gap-2 text-xs text-slate-500">
<span class="material-symbols-outlined text-base">power</span>
<span>Power</span>
</div>
<div class="flex items-center gap-2 text-xs text-slate-500">
<span class="material-symbols-outlined text-base">play_circle</span>
<span>Entertainment</span>
</div>
</div>
</div>
</section>
<section class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 p-6">
<div class="flex items-center justify-between mb-6">
<h2 class="text-xl font-bold flex items-center gap-2">
<span class="material-symbols-outlined text-secondary">event_repeat</span>
                        Cancellations &amp; Date Change Policy
                    </h2>
<span class="text-xs font-semibold text-slate-400 uppercase tracking-widest">Policy ID: AV-4421</span>
</div>
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
<div class="border rounded-lg border-slate-100 dark:border-slate-800 overflow-hidden">
<div class="bg-slate-50 dark:bg-slate-800/50 px-4 py-2 border-b border-slate-100 dark:border-slate-800">
<p class="text-xs font-bold uppercase text-slate-500">Cancellation Charges</p>
</div>
<div class="p-4 space-y-3">
<div class="flex justify-between items-center text-sm">
<span class="text-slate-600 dark:text-slate-400">Before 24 hours</span>
<span class="font-bold text-green-600">₹3,000 Refundable</span>
</div>
<div class="flex justify-between items-center text-sm">
<span class="text-slate-600 dark:text-slate-400">Within 24 hours</span>
<span class="font-bold text-secondary">Non-Refundable</span>
</div>
</div>
</div>
<div class="border rounded-lg border-slate-100 dark:border-slate-800 overflow-hidden">
<div class="bg-slate-50 dark:bg-slate-800/50 px-4 py-2 border-b border-slate-100 dark:border-slate-800">
<p class="text-xs font-bold uppercase text-slate-500">Date Change Fees</p>
</div>
<div class="p-4 space-y-3">
<div class="flex justify-between items-center text-sm">
<span class="text-slate-600 dark:text-slate-400">Before 24 hours</span>
<span class="font-bold">₹2,250 + Fare Diff</span>
</div>
<div class="flex justify-between items-center text-sm">
<span class="text-slate-600 dark:text-slate-400">Within 24 hours</span>
<span class="font-bold text-red-500">Not Allowed</span>
</div>
</div>
</div>
</div>
</section>
<form action="seat.php" method="GET">
<input type="hidden" name="passengers" value="<?php echo $passengers; ?>">
<section class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 p-6">
<div class="flex items-center justify-between mb-6">
<h2 class="text-xl font-bold flex items-center gap-2">
<span class="material-symbols-outlined text-primary">person</span>
<?php
$international_routes = ['DXB','SIN','LHR','JFK','DOH','FRA'];

$is_international = in_array($flight['from_city'], $international_routes) 
                    || in_array($flight['to_city'], $international_routes);
?>
                        Traveller Details
                    </h2>                   

</div>
<div class="space-y-6">
<div class="grid grid-cols-1 md:grid-cols-4 gap-4">

<!-- Title -->
<div>
<label class="block text-sm font-semibold mb-2">Title</label>
<select name="title" required
class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:ring-primary focus:border-primary">
<option value="">Select</option>
<option value="Mr">Mr</option>
<option value="Mrs">Mrs</option>
<option value="Ms">Ms</option>
<option value="Miss">Miss</option>
<option value="Dr">Dr</option>
</select>
</div>

<!-- First Name -->
<div>
<label class="block text-sm font-semibold mb-2">
First & Middle Name
</label>
<input type="text"
name="first_name"
required
placeholder="As per passport/ID"
class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:ring-primary focus:border-primary">
</div>

<!-- Last Name -->
<div>
<label class="block text-sm font-semibold mb-2">
Last Name
</label>
<input type="text"
name="last_name"
required
placeholder="As per passport/ID"
class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:ring-primary focus:border-primary">
</div>

<!-- Nationality -->
<div>
<label class="block text-sm font-semibold mb-2">
Nationality
</label>
<select name="nationality"
required
class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:ring-primary focus:border-primary">
<option value="">Select Nationality</option>
<option value="Indian">Indian</option>
<option value="UAE">UAE</option>
<option value="Singaporean">Singaporean</option>
<option value="British">British</option>
<option value="American">American</option>
<option value="Qatari">Qatari</option>
<option value="German">German</option>
</select>
</div>

</div>
<div class="md:col-span-1">
 <?php if($is_international): ?>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">

<div>
<label class="block text-sm font-semibold mb-2">
Passport Number
</label>
<input type="text"
name="passport_no"
required
class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:ring-primary focus:border-primary">
</div>

<div>
<label class="block text-sm font-semibold mb-2">
Passport Issue Date
</label>
<input type="date"
name="passport_issue"
required
class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:ring-primary focus:border-primary">
</div>

<div>
<label class="block text-sm font-semibold mb-2">
Passport Expiry Date
</label>
<input type="date"
name="passport_expiry"
required
class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:ring-primary focus:border-primary">
</div>

</div>
<?php endif; ?>
</div>
</div>
</div>
<div class="p-4 bg-primary/5 border border-primary/10 rounded-lg flex gap-3">
<span class="material-symbols-outlined text-primary">info</span>
<p class="text-sm text-slate-600 dark:text-slate-400">Please ensure that the names you enter match your government-issued photo ID exactly. This is required for airport security and boarding.</p>
</div>
</div>
</section>
<section class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 p-6">
    <h2 class="text-xl font-bold mb-6 flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">contact_mail</span>
        Contact Information
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Mobile -->
        <div>
            <label class="block text-sm font-semibold mb-2 text-slate-700 dark:text-slate-300">
                Mobile Number
            </label>

            <div class="flex">
                <span class="inline-flex items-center px-3 rounded-l-lg border border-r-0 border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-slate-500 text-sm">
                    +91
                </span>

                <input
                    type="tel"
                    placeholder="Mobile Number"
                    class="w-full rounded-r-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:ring-primary focus:border-primary"
                />
            </div>
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm font-semibold mb-2 text-slate-700 dark:text-slate-300">
                Email ID
            </label>

            <input
                type="email"
                placeholder="Email Address"
                class="w-full rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 focus:ring-primary focus:border-primary"
            />
        </div>

    </div>

    <p class="mt-4 text-xs text-slate-500">
        Your booking details and ticket will be sent to this email and mobile number.
    </p>
</section>
<section class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 p-6">
<h2 class="text-xl font-bold mb-6 flex items-center gap-2">
<span class="material-symbols-outlined text-primary">gavel</span>
                    Important Information
                </h2>
<div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
<div class="flex gap-4">
<div class="size-8 rounded bg-slate-100 dark:bg-slate-800 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-sm text-slate-600 dark:text-slate-400">timer</span>
</div>
<div>
<p class="text-sm font-bold mb-1">Check-in Times</p>
<p class="text-xs text-slate-500 leading-relaxed">Check-in counters close 60 minutes prior to domestic departures. We recommend arriving 2 hours early.</p>
</div>
</div>
<div class="flex gap-4">
<div class="size-8 rounded bg-slate-100 dark:bg-slate-800 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-sm text-slate-600 dark:text-slate-400">badge</span>
</div>
<div>
<p class="text-sm font-bold mb-1">Mandatory Documents</p>
<p class="text-xs text-slate-500 leading-relaxed">A valid Govt. photo ID (Aadhar, PAN, Voter ID) is required for all passengers for airport entry.</p>
</div>
</div>
<div class="flex gap-4">
<div class="size-8 rounded bg-slate-100 dark:bg-slate-800 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-sm text-slate-600 dark:text-slate-400">warning</span>
</div>
<div>
<p class="text-sm font-bold mb-1">Baggage Restrictions</p>
<p class="text-xs text-slate-500 leading-relaxed">Dangerous goods like power banks and lighters are prohibited in check-in baggage; keep them in cabin luggage.</p>
</div>
</div>
<div class="flex gap-4">
<div class="size-8 rounded bg-slate-100 dark:bg-slate-800 flex items-center justify-center shrink-0">
<span class="material-symbols-outlined text-sm text-slate-600 dark:text-slate-400">health_and_safety</span>
</div>
<div>
<p class="text-sm font-bold mb-1">Travel Advisory</p>
<p class="text-xs text-slate-500 leading-relaxed">Review the latest state-wise COVID-19 guidelines and entry requirements before your journey starts.</p>
</div>
</div>
</div>
</section>
</div> 
<section class="bg-white dark:bg-slate-900 rounded-xl shadow-sm border border-slate-200 dark:border-slate-800 overflow-hidden">
<div class="p-5 border-b border-slate-100 dark:border-slate-800">
<h2 class="font-bold text-lg">Fare Summary</h2>
</div>
<div class="p-5 space-y-4">
<div class="flex justify-between items-center text-sm">
    <span class="text-slate-600 dark:text-slate-400">Base Fare (<?php echo $passengers; ?> Traveller<?php echo $passengers > 1 ? 's' : ''; ?>)</span>
    <span class="font-semibold">₹<?php echo number_format($base_fare * $passengers); ?></span>
</div>

<div class="flex justify-between items-center text-sm">
    <span class="text-slate-600 dark:text-slate-400">Taxes & Service Fees (12%)</span>
    <span class="font-semibold">
₹<?php echo number_format($tax * $passengers); ?>
</span>
</div>

<div class="flex justify-between items-center text-sm">
    <span class="text-slate-600 dark:text-slate-400">Convenience Fee</span>
    <span class="font-semibold">₹<?php echo number_format($convenience_fee); ?></span>
</div>

<div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex justify-between items-end">
    <div>
        <p class="text-xs text-slate-500 uppercase font-bold tracking-wider">Total Amount</p>
        <span class="text-xl font-bold text-primary">
            ₹<?php echo number_format($total_amount); ?>
        </span>
    </div>
</div>
<div class="bg-slate-50 dark:bg-slate-800/50 p-5">
<div class="flex gap-2">
<input class="flex-1 rounded-lg border-slate-300 dark:border-slate-700 dark:bg-slate-800 text-sm focus:ring-primary focus:border-primary" placeholder="Promo Code" type="text"/>
<button class="bg-primary text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-blue-600 transition-colors uppercase">Apply</button>
</div>
</div>
</section>
<div class="space-y-4">
    <input type="hidden" name="id" value="<?php echo $flight['id']; ?>">

    <button type="submit"
        class="w-full bg-primary text-white font-bold py-4 rounded-xl flex items-center justify-center gap-2 transition-all">
        Continue
        <span class="material-symbols-outlined">arrow_forward</span>
    </button>
</form>
<p class="text-[10px] text-center text-slate-500 px-4">By clicking "Proceed to Payment", you agree to Aviora's Terms of Service and Privacy Policy.</p>
</div>
<div class="bg-gradient-to-br from-secondary/5 to-secondary/10 border border-secondary/20 rounded-xl p-4 flex gap-4">
<div class="size-10 rounded-full bg-secondary/20 flex items-center justify-center text-secondary">
<span class="material-symbols-outlined">verified_user</span>
</div>
<div>
<p class="text-sm font-bold text-slate-800 dark:text-slate-200">Travel Secure</p>
<p class="text-xs text-slate-600 dark:text-slate-400">Insurance coverage up to ₹5,00,000 for just ₹199.</p>
</div>
</div>
</main>
<footer class="bg-white dark:bg-slate-900 border-t border-slate-200 dark:border-slate-800 mt-12 py-12">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="grid grid-cols-1 md:grid-cols-4 gap-8">
<div class="col-span-1">
<div class="flex items-center gap-2 mb-4">
<img src="images/logo.png" 
     alt="Logo" 
     class="h-8 w-auto object-contain">
</div>
<p class="text-sm text-slate-500">Your one-stop destination for seamless travel planning and booking.</p>
</div>
<div>
<h4 class="font-bold text-sm mb-4 uppercase tracking-widest text-slate-400">Booking</h4>
<ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400 font-medium">
<li><a class="hover:text-primary" href="#">Flight Status</a></li>
<li><a class="hover:text-primary" href="#">Web Check-in</a></li>
<li><a class="hover:text-primary" href="#">Cancellation Policy</a></li>
</ul>
</div>
<div>
<h4 class="font-bold text-sm mb-4 uppercase tracking-widest text-slate-400">Company</h4>
<ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400 font-medium">
<li><a class="hover:text-primary" href="#">About Us</a></li>
<li><a class="hover:text-primary" href="#">Careers</a></li>
<li><a class="hover:text-primary" href="#">Press</a></li>
</ul>
</div>
<div>
<h4 class="font-bold text-sm mb-4 uppercase tracking-widest text-slate-400">Support</h4>
<ul class="space-y-2 text-sm text-slate-600 dark:text-slate-400 font-medium">
<li><a class="hover:text-primary" href="#">Help Center</a></li>
<li><a class="hover:text-primary" href="#">Contact Us</a></li>
<li><a class="hover:text-primary" href="#">FAQs</a></li>
</ul>
</div>
</div>
<div class="mt-12 pt-8 border-t border-slate-100 dark:border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4">
<p class="text-xs text-slate-400">© 2026 Aviora Travel Pvt Ltd. All rights reserved.</p>
<div class="flex gap-6">
<span class="material-symbols-outlined text-slate-400">payments</span>
<span class="material-symbols-outlined text-slate-400">credit_card</span>
<span class="material-symbols-outlined text-slate-400">account_balance</span>
</div>
</div>
</div>
</footer>

</body></html>